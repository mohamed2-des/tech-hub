<?php

declare(strict_types=1);

/**
 * CLI deployer for Hostinger. Run from cron, or let the webhook start it.
 * Usage: php scripts/deploy.php [--run]
 * --run executes the fixed deploy steps even when no webhook is queued.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Not Found';
    exit(1);
}

require __DIR__.DIRECTORY_SEPARATOR.'deploy-lib.php';

set_time_limit(0);

$arguments = array_slice($argv, 1);
foreach ($arguments as $argument) {
    if ($argument !== '--run') {
        fwrite(STDERR, "Unknown argument. Only --run is accepted.\n");
        exit(1);
    }
}

$force = in_array('--run', $arguments, true);
$root = deploy_root();
$runLock = deploy_lock_handle($root, 'run');

if (! flock($runLock, LOCK_EX | LOCK_NB)) {
    fclose($runLock);
    if ($force) {
        fwrite(STDERR, "A deployment is already running.\n");
        exit(1);
    }
    exit(0);
}

$exitCode = 0;

try {
    while (true) {
        $job = deploy_take_request($root);
        if ($job === null && ! $force) {
            break;
        }

        $force = false;
        $delivery = is_array($job) ? deploy_safe_token((string) ($job['delivery'] ?? 'manual')) : 'manual';
        deploy_log($root, 'Runner picked up delivery='.$delivery);

        if (! deploy_execute($root)) {
            $exitCode = 1;
            break;
        }
    }
} catch (Throwable $exception) {
    deploy_log($root, 'Runner error: '.$exception->getMessage());
    fwrite(STDERR, "Deployment failed. See storage/logs/deploy.log.\n");
    $exitCode = 1;
} finally {
    flock($runLock, LOCK_UN);
    fclose($runLock);
}

exit($exitCode);
