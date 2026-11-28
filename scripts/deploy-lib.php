<?php

declare(strict_types=1);

/**
 * Shared helpers for the Hostinger GitHub deploy webhook.
 * Commands, branch, and remote are fixed here. Nothing from the HTTP body is executed.
 */

const DEPLOY_BRANCH = 'main';
const DEPLOY_REMOTE = 'origin';
const DEPLOY_REF = 'refs/heads/main';
const DEPLOY_MAX_BODY_BYTES = 2097152;

function deploy_root(): string
{
    return dirname(__DIR__);
}

function deploy_read_env(string $root): array
{
    $path = $root.DIRECTORY_SEPARATOR.'.env';
    if (! is_file($path)) {
        return [];
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
        return [];
    }

    $env = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (str_starts_with($line, 'export ')) {
            $line = trim(substr($line, 7));
        }

        $separator = strpos($line, '=');
        if ($separator === false) {
            continue;
        }

        $key = trim(substr($line, 0, $separator));
        $value = trim(substr($line, $separator + 1));
        if ($key === '') {
            continue;
        }

        if ($value !== '' && ($value[0] === '"' || $value[0] === "'")) {
            $quote = $value[0];
            if (strlen($value) >= 2 && str_ends_with($value, $quote)) {
                $value = substr($value, 1, -1);
            }
        }

        $env[$key] = $value;
    }

    return $env;
}

function deploy_env_bool(string $value, bool $default): bool
{
    $value = strtolower(trim($value));
    if ($value === '') {
        return $default;
    }

    return in_array($value, ['1', 'true', 'yes', 'on'], true);
}

function deploy_binary(string $value, string $default): string
{
    $value = trim($value);
    if ($value === '' || str_contains($value, '..')) {
        return $default;
    }

    if (! preg_match('/^[A-Za-z0-9_.\\/-]+$/', $value)) {
        return $default;
    }

    return $value;
}

function deploy_config(string $root): array
{
    $env = deploy_read_env($root);
    $cliPhp = PHP_BINARY !== '' ? PHP_BINARY : 'php';
    $php = deploy_binary($env['DEPLOY_PHP_BINARY'] ?? '', '');
    if ($php === '') {
        $php = PHP_SAPI === 'cli' ? $cliPhp : 'php';
    }

    return [
        'php' => $php,
        'git' => deploy_binary($env['DEPLOY_GIT_BINARY'] ?? '', 'git'),
        'composer' => deploy_resolve_composer($root, $env),
        'spawn_php' => $php,
        'dry_run' => deploy_env_bool($env['DEPLOY_DRY_RUN'] ?? '', false),
        'secret' => trim($env['GITHUB_WEBHOOK_SECRET'] ?? ''),
    ];
}

/**
 * Prefer an absolute composer path. Cron/web often has a tiny PATH without `composer`.
 */
function deploy_resolve_composer(string $root, array $env): string
{
    $configured = deploy_binary($env['DEPLOY_COMPOSER_BINARY'] ?? '', '');
    if ($configured !== '') {
        return $configured;
    }

    $candidates = [
        $root.DIRECTORY_SEPARATOR.'composer.phar',
        '/usr/local/bin/composer',
        '/usr/bin/composer',
        '/opt/cpanel/composer/bin/composer',
    ];

    $home = getenv('HOME');
    if (is_string($home) && $home !== '') {
        $candidates[] = $home.'/bin/composer';
        $candidates[] = $home.'/composer.phar';
    }

    foreach ($candidates as $candidate) {
        if (is_file($candidate) && is_readable($candidate)) {
            return $candidate;
        }
    }

    return 'composer';
}

function deploy_redact(string $text, string $secret): string
{
    if ($secret !== '') {
        $text = str_replace($secret, '[redacted]', $text);
    }

    $text = preg_replace('/ghp_[A-Za-z0-9_]+/', '[redacted]', $text) ?? $text;
    $text = preg_replace('/github_pat_[A-Za-z0-9_]+/', '[redacted]', $text) ?? $text;
    $text = preg_replace('/(x-access-token:)[^\\s@]+/i', '$1[redacted]', $text) ?? $text;
    $text = preg_replace('/(https?:\\/\\/)[^:\\s\\/@]+:[^@\\s\\/]+@/i', '$1[redacted]@', $text) ?? $text;

    return str_replace(["\r", "\n\n\n"], ["\n", "\n\n"], $text);
}

function deploy_log(string $root, string $message): void
{
    $dir = $root.DIRECTORY_SEPARATOR.'storage'.DIRECTORY_SEPARATOR.'logs';
    if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
        return;
    }

    $file = $dir.DIRECTORY_SEPARATOR.'deploy.log';
    if (is_file($file) && filesize($file) > 5 * 1024 * 1024) {
        @rename($file, $file.'.1');
    }

    $secret = deploy_config($root)['secret'];
    $line = '['.date('c').'] '.deploy_redact($message, $secret).PHP_EOL;
    file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
}

function deploy_safe_token(string $value, int $max = 80): string
{
    $value = str_replace(["\r", "\n", "\t"], '', $value);
    if (strlen($value) > $max) {
        $value = substr($value, 0, $max);
    }

    return $value;
}

function deploy_header(string $name): string
{
    $key = 'HTTP_'.strtoupper(str_replace('-', '_', $name));
    if (isset($_SERVER[$key]) && is_string($_SERVER[$key])) {
        return trim($_SERVER[$key]);
    }

    if (function_exists('getallheaders')) {
        foreach (getallheaders() as $header => $value) {
            if (is_string($header) && is_string($value) && strcasecmp($header, $name) === 0) {
                return trim($value);
            }
        }
    }

    return '';
}

function deploy_signature_valid(string $payload, string $signature, string $secret): bool
{
    if ($secret === '' || $signature === '' || ! str_starts_with($signature, 'sha256=')) {
        return false;
    }

    $expected = 'sha256='.hash_hmac('sha256', $payload, $secret);
    if (strlen($signature) !== strlen($expected)) {
        return false;
    }

    return hash_equals($expected, $signature);
}

function deploy_payload(string $body): ?array
{
    $trimmed = ltrim($body);
    $json = $body;

    if ($trimmed === '' || $trimmed[0] !== '{') {
        $parsed = [];
        parse_str($body, $parsed);
        if (! isset($parsed['payload']) || ! is_string($parsed['payload'])) {
            return null;
        }
        $json = $parsed['payload'];
    }

    try {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return null;
    }

    return is_array($data) ? $data : null;
}

function deploy_push_is_main(array $payload): bool
{
    if (! empty($payload['deleted'])) {
        return false;
    }

    return isset($payload['ref']) && is_string($payload['ref']) && $payload['ref'] === DEPLOY_REF;
}

function deploy_respond(int $status, array $body): void
{
    if (! headers_sent()) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');
        header('X-Robots-Tag: noindex, nofollow');
    }

    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    exit;
}

function deploy_framework_dir(string $root): string
{
    $dir = $root.DIRECTORY_SEPARATOR.'storage'.DIRECTORY_SEPARATOR.'framework';
    if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
        throw new RuntimeException('Storage framework directory is not writable.');
    }

    return $dir;
}

function deploy_lock_handle(string $root, string $name)
{
    if (! in_array($name, ['queue', 'run'], true)) {
        throw new RuntimeException('Unknown deploy lock.');
    }

    $path = deploy_framework_dir($root).DIRECTORY_SEPARATOR.'deploy-'.$name.'.lock';
    $handle = fopen($path, 'c');
    if ($handle === false) {
        throw new RuntimeException('Unable to open deploy lock.');
    }

    return $handle;
}

function deploy_request_path(string $root): string
{
    return deploy_framework_dir($root).DIRECTORY_SEPARATOR.'deploy-request.json';
}

function deploy_status_path(string $root): string
{
    return deploy_framework_dir($root).DIRECTORY_SEPARATOR.'deploy-status.json';
}

function deploy_enqueue(string $root, string $delivery): void
{
    $handle = deploy_lock_handle($root, 'queue');
    try {
        if (! flock($handle, LOCK_EX)) {
            throw new RuntimeException('Unable to lock the deploy queue.');
        }

        $written = file_put_contents(deploy_request_path($root), json_encode([
            'delivery' => $delivery,
            'queued_at' => date('c'),
            'branch' => DEPLOY_BRANCH,
        ], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));

        if ($written === false) {
            throw new RuntimeException('Unable to queue deployment.');
        }
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

function deploy_take_request(string $root): ?array
{
    $handle = deploy_lock_handle($root, 'queue');
    try {
        if (! flock($handle, LOCK_EX)) {
            throw new RuntimeException('Unable to lock the deploy queue.');
        }

        $path = deploy_request_path($root);
        if (! is_file($path)) {
            return null;
        }

        $raw = file_get_contents($path);
        unlink($path);
        if (! is_string($raw) || $raw === '') {
            return ['delivery' => 'unknown'];
        }

        $data = json_decode($raw, true);

        return is_array($data) ? $data : ['delivery' => 'unknown'];
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

function deploy_runner_is_busy(string $root): bool
{
    $handle = deploy_lock_handle($root, 'run');
    $busy = ! flock($handle, LOCK_EX | LOCK_NB);
    if (! $busy) {
        flock($handle, LOCK_UN);
    }
    fclose($handle);

    return $busy;
}

function deploy_child_env(): array
{
    $env = getenv();
    if (! is_array($env)) {
        $env = [];
    }

    unset($env['GITHUB_WEBHOOK_SECRET']);
    $env['GIT_TERMINAL_PROMPT'] = '0';
    $env['COMPOSER_NO_INTERACTION'] = '1';
    $env['COMPOSER_MEMORY_LIMIT'] = '-1';

    if (! isset($env['PATH']) || $env['PATH'] === '') {
        $env['PATH'] = '/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin';
    }

    if (! isset($env['HOME']) || $env['HOME'] === '') {
        $env['HOME'] = sys_get_temp_dir();
    }

    return $env;
}

function deploy_spawn(string $root, string $php): bool
{
    if (! function_exists('proc_open')) {
        deploy_log($root, 'proc_open is unavailable. Cron must run scripts/deploy.php.');

        return false;
    }

    $script = $root.DIRECTORY_SEPARATOR.'scripts'.DIRECTORY_SEPARATOR.'deploy.php';
    $inner = 'nohup '.escapeshellarg($php).' '.escapeshellarg($script).' > /dev/null 2>&1 &';

    $process = @proc_open(
        ['sh', '-c', $inner],
        [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ],
        $pipes,
        $root,
        deploy_child_env()
    );

    if (! is_resource($process)) {
        deploy_log($root, 'Unable to start deployer. Cron must run scripts/deploy.php.');

        return false;
    }

    foreach ($pipes as $pipe) {
        if (is_resource($pipe)) {
            fclose($pipe);
        }
    }
    proc_close($process);
    deploy_log($root, 'Deployer process started.');

    return true;
}

function deploy_queue_push(string $root, string $delivery): string
{
    deploy_enqueue($root, $delivery);

    if (deploy_runner_is_busy($root)) {
        deploy_log($root, 'Deployment already running. Follow-up queued for delivery='.$delivery);

        return 'busy';
    }

    $config = deploy_config($root);
    if (deploy_spawn($root, $config['spawn_php'])) {
        return 'spawned';
    }

    return 'cron';
}

function deploy_composer_command(array $config): array
{
    $arguments = ['install', '--no-dev', '--optimize-autoloader', '--no-interaction', '--no-ansi', '--no-progress'];
    $composer = $config['composer'];
    $php = $config['php'];

    // Always prefer "php composer.phar|composer" so Shared Hosting PATH issues are avoided.
    if (str_ends_with(strtolower($composer), '.phar')) {
        return array_merge([$php, $composer], $arguments);
    }

    if ($composer !== 'composer' && is_file($composer)) {
        return array_merge([$php, $composer], $arguments);
    }

    return array_merge([$composer], $arguments);
}

function deploy_clear_steps(string $php): array
{
    $steps = [];
    foreach (['config:clear', 'route:clear', 'view:clear', 'event:clear'] as $command) {
        $steps[] = [
            'name' => $command,
            'command' => [$php, 'artisan', $command, '--no-interaction'],
            'timeout' => 120,
            'optional' => true,
        ];
    }

    return $steps;
}

function deploy_steps(array $config): array
{
    $php = $config['php'];
    $git = $config['git'];

    // Shared hosting regenerates Filament assets under public/ on composer install.
    // Always fetch + hard-reset to origin/main so local server changes never block deploy.
    // Never use `git clean -fd` here: .env is untracked and must survive.
    return array_merge(
        [
            [
                'name' => 'git fetch origin main',
                'command' => [$git, 'fetch', '--prune', DEPLOY_REMOTE, DEPLOY_BRANCH],
                'timeout' => 180,
            ],
            [
                'name' => 'git checkout main',
                'command' => [$git, 'checkout', '-f', DEPLOY_BRANCH],
                'timeout' => 60,
            ],
            [
                'name' => 'git reset hard origin/main',
                'command' => [$git, 'reset', '--hard', DEPLOY_REMOTE.'/'.DEPLOY_BRANCH],
                'timeout' => 60,
            ],
        ],
        deploy_clear_steps($php),
        [
            [
                'name' => 'composer install',
                'command' => deploy_composer_command($config),
                'timeout' => 900,
            ],
            [
                'name' => 'migrate',
                'command' => [$php, 'artisan', 'migrate', '--force', '--no-interaction'],
                'timeout' => 300,
            ],
        ],
        deploy_clear_steps($php),
    );
}

function deploy_command(string $root, array $command, int $timeoutSeconds = 300): array
{
    $display = implode(' ', array_map(static fn (string $part): string => escapeshellarg($part), $command));
    deploy_log($root, 'RUN '.$display);

    $process = proc_open(
        $command,
        [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ],
        $pipes,
        $root,
        deploy_child_env()
    );

    if (! is_resource($process)) {
        $hint = 'proc_open failed for: '.$display
            .' — check DEPLOY_COMPOSER_BINARY / DEPLOY_PHP_BINARY in .env, or install composer.phar in the project root.';
        deploy_log($root, 'FAILED to start command. '.$hint);

        return ['exit' => 1, 'output' => $hint];
    }

    fclose($pipes[0]);
    stream_set_blocking($pipes[1], false);
    stream_set_blocking($pipes[2], false);

    $output = '';
    $started = time();
    $exitCode = 1;

    while (true) {
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        if (is_string($stdout)) {
            $output .= $stdout;
        }
        if (is_string($stderr)) {
            $output .= $stderr;
        }
        if (strlen($output) > 200000) {
            $output = substr($output, -160000);
        }

        $status = proc_get_status($process);
        if (! $status['running']) {
            $exitCode = (int) $status['exitcode'];
            break;
        }

        if ((time() - $started) >= $timeoutSeconds) {
            proc_terminate($process, 15);
            usleep(300000);
            $status = proc_get_status($process);
            if ($status['running']) {
                proc_terminate($process, 9);
            }
            $output .= "\nTIMEOUT after {$timeoutSeconds}s";
            $exitCode = 124;
            break;
        }

        usleep(200000);
    }

    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    if (is_string($stdout)) {
        $output .= $stdout;
    }
    if (is_string($stderr)) {
        $output .= $stderr;
    }

    fclose($pipes[1]);
    fclose($pipes[2]);
    $closeCode = proc_close($process);
    if ($exitCode < 0) {
        $exitCode = $closeCode;
    }

    $output = trim($output);
    if (strlen($output) > 16000) {
        $output = substr($output, -16000);
    }

    $secret = deploy_config($root)['secret'];
    if ($output !== '') {
        deploy_log($root, "OUTPUT exit={$exitCode}\n".deploy_redact($output, $secret));
    } else {
        deploy_log($root, "OUTPUT exit={$exitCode}");
    }

    return ['exit' => $exitCode, 'output' => deploy_redact($output, $secret)];
}

function deploy_storage_link(string $root, array $config): void
{
    $link = $root.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'storage';
    if (file_exists($link) || is_link($link)) {
        return;
    }

    $result = deploy_command($root, [$config['php'], 'artisan', 'storage:link', '--no-interaction'], 60);
    if ($result['exit'] !== 0) {
        deploy_log($root, 'WARNING: storage:link failed. Public media URLs will not work until the link exists.');
    }
}

function deploy_write_status(string $root, array $status): void
{
    $status = [
        'status' => $status['status'] ?? 'failed',
        'finished_at' => date('c'),
        'failed_step' => $status['failed_step'] ?? null,
        'head_before' => $status['head_before'] ?? null,
        'head_after' => $status['head_after'] ?? null,
    ];

    file_put_contents(
        deploy_status_path($root),
        json_encode($status, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL
    );
}

function deploy_execute(string $root): bool
{
    $config = deploy_config($root);
    $failedStep = null;
    $ok = true;
    $downOk = false;
    $headBefore = null;

    deploy_log($root, 'Deployment started for branch '.DEPLOY_BRANCH.'.');

    $before = deploy_command($root, [$config['git'], 'rev-parse', 'HEAD'], 30);
    if ($before['exit'] === 0 && preg_match('/[a-f0-9]{7,40}/i', $before['output'], $matches)) {
        $headBefore = strtolower($matches[0]);
        deploy_log($root, 'HEAD before deploy: '.$headBefore);
    }

    $down = deploy_command($root, [$config['php'], 'artisan', 'down', '--retry=60', '--no-interaction'], 60);
    $downOk = $down['exit'] === 0;
    if (! $downOk) {
        deploy_log($root, 'WARNING: artisan down failed. Deploy will continue without maintenance mode.');
    }

    try {
        foreach (deploy_steps($config) as $step) {
            $result = deploy_command($root, $step['command'], $step['timeout']);
            if ($result['exit'] !== 0) {
                if (! empty($step['optional'])) {
                    deploy_log($root, 'WARNING: optional step failed: '.$step['name']);
                    continue;
                }

                $ok = false;
                $failedStep = $step['name'];
                deploy_log($root, 'FAILED step: '.$step['name'].' (exit '.$result['exit'].')');
                break;
            }

            deploy_log($root, 'OK step: '.$step['name']);
        }

        if ($ok) {
            deploy_storage_link($root, $config);
        }
    } finally {
        if ($ok && $downOk) {
            $up = deploy_command($root, [$config['php'], 'artisan', 'up', '--no-interaction'], 60);
            if ($up['exit'] !== 0) {
                $ok = false;
                $failedStep = 'artisan up';
                deploy_log($root, 'FAILED to leave maintenance mode. Run: php artisan up');
            }
        } elseif (! $ok && $downOk) {
            deploy_log($root, 'Application left in maintenance mode. Fix the error, then run: php artisan up');
        }

        $headAfter = null;
        $after = deploy_command($root, [$config['git'], 'rev-parse', 'HEAD'], 30);
        if ($after['exit'] === 0 && preg_match('/[a-f0-9]{7,40}/i', $after['output'], $matches)) {
            $headAfter = strtolower($matches[0]);
        }

        deploy_write_status($root, [
            'status' => $ok ? 'success' : 'failed',
            'failed_step' => $failedStep,
            'head_before' => $headBefore,
            'head_after' => $headAfter,
        ]);
    }

    deploy_log($root, $ok ? 'Deployment finished successfully.' : 'Deployment failed.');

    return $ok;
}

function deploy_handle_http(): void
{
    try {
        deploy_handle_http_request();
    } catch (Throwable $exception) {
        deploy_log(deploy_root(), 'Webhook error: '.$exception->getMessage());
        if (! headers_sent()) {
            deploy_respond(500, ['ok' => false, 'error' => 'server_error']);
        }
        exit(1);
    }
}

function deploy_handle_http_request(): void
{
    $root = deploy_root();

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        deploy_respond(405, ['ok' => false, 'error' => 'method_not_allowed']);
    }

    $length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($length > DEPLOY_MAX_BODY_BYTES) {
        deploy_respond(413, ['ok' => false, 'error' => 'payload_too_large']);
    }

    $body = file_get_contents('php://input');
    if (! is_string($body) || strlen($body) > DEPLOY_MAX_BODY_BYTES) {
        deploy_respond(413, ['ok' => false, 'error' => 'payload_too_large']);
    }

    $config = deploy_config($root);
    if (strlen($config['secret']) < 16) {
        deploy_log($root, 'Rejected webhook because GITHUB_WEBHOOK_SECRET is missing or shorter than 16 characters.');
        deploy_respond(401, ['ok' => false, 'error' => 'webhook_not_configured']);
    }

    $signature = deploy_header('X-Hub-Signature-256');
    if ($signature === '') {
        deploy_log($root, 'Rejected webhook because the signature header is missing.');
        deploy_respond(401, ['ok' => false, 'error' => 'missing_signature']);
    }

    if (! deploy_signature_valid($body, $signature, $config['secret'])) {
        deploy_log($root, 'Rejected webhook because the signature is invalid.');
        deploy_respond(403, ['ok' => false, 'error' => 'invalid_signature']);
    }

    $delivery = deploy_safe_token(deploy_header('X-GitHub-Delivery'));
    if ($delivery === '') {
        $delivery = 'unknown';
    }

    $event = deploy_header('X-GitHub-Event');
    if ($event === 'ping') {
        deploy_log($root, 'Ping accepted delivery='.$delivery);
        deploy_respond(200, ['ok' => true, 'pong' => true]);
    }

    if ($event !== 'push') {
        deploy_log($root, 'Ignored event delivery='.$delivery.' event='.deploy_safe_token($event));
        deploy_respond(200, ['ok' => true, 'ignored' => true]);
    }

    $payload = deploy_payload($body);
    if ($payload === null) {
        deploy_log($root, 'Rejected push because the payload is not JSON. delivery='.$delivery);
        deploy_respond(400, ['ok' => false, 'error' => 'invalid_payload']);
    }

    if (! deploy_push_is_main($payload)) {
        deploy_log($root, 'Ignored push outside '.DEPLOY_REF.'. delivery='.$delivery);
        deploy_respond(200, ['ok' => true, 'ignored' => true]);
    }

    if ($config['dry_run']) {
        deploy_log($root, 'Dry run accepted push to main. No commands executed. delivery='.$delivery);
        deploy_respond(200, ['ok' => true, 'dry_run' => true]);
    }

    $runner = deploy_queue_push($root, $delivery);
    deploy_log($root, 'Queued deployment delivery='.$delivery.' runner='.$runner);
    deploy_respond(202, ['ok' => true, 'queued' => true, 'runner' => $runner]);
}
