<?php

namespace Tests\Feature\Web;

use App\Models\ArticleCategory\ArticleCategory;
use App\Models\User\User;
use App\Notifications\Reader\ResetReaderPassword;
use App\Notifications\Reader\VerifyReaderEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'secret123';

    public function test_register_creates_reader_with_interests_and_sends_verification(): void
    {
        Notification::fake();
        $category = ArticleCategory::create(['name' => ['ar' => 'برمجة', 'en' => 'Programming'], 'slug' => 'programming']);

        $response = $this->postJson('/api/v1/web/auth/register', [
            'name' => 'Sara',
            'email' => 'Sara@Example.com',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'interests' => [$category->id],
        ]);

        $response->assertOk()
            ->assertJsonPath('data.user.email', 'sara@example.com')
            ->assertJsonPath('data.user.email_verified', false)
            ->assertJsonPath('data.user.has_password', true)
            ->assertJsonPath('data.user.interests.0.slug', 'programming')
            ->assertJsonPath('data.is_new', true);
        $this->assertNotEmpty($response->json('data.token'));

        Notification::assertSentTo(User::firstOrFail(), VerifyReaderEmail::class);
    }

    public function test_register_succeeds_even_when_the_verification_mail_fails(): void
    {
        Event::listen(Registered::class, function () {
            throw new \RuntimeException('SMTP unreachable');
        });

        $this->postJson('/api/v1/web/auth/register', [
            'name' => 'Sara', 'email' => 'sara@example.com', 'password' => self::PASSWORD, 'password_confirmation' => self::PASSWORD,
        ])->assertOk()->assertJsonPath('data.user.email', 'sara@example.com');
    }

    public function test_register_rejects_taken_email_and_weak_password(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->postJson('/api/v1/web/auth/register', [
            'name' => 'Ali', 'email' => 'taken@example.com', 'password' => self::PASSWORD, 'password_confirmation' => self::PASSWORD,
        ])->assertStatus(422)->assertJsonPath('status', false);

        $this->postJson('/api/v1/web/auth/register', [
            'name' => 'Ali', 'email' => 'new@example.com', 'password' => 'short', 'password_confirmation' => 'short',
        ])->assertStatus(422);
    }

    public function test_login_returns_token_and_rejects_bad_credentials(): void
    {
        User::factory()->create(['email' => 'reader@example.com', 'password' => Hash::make(self::PASSWORD)]);

        $this->postJson('/api/v1/web/auth/login', ['email' => 'READER@example.com', 'password' => self::PASSWORD])
            ->assertOk()
            ->assertJsonPath('data.user.email', 'reader@example.com');

        $this->postJson('/api/v1/web/auth/login', ['email' => 'reader@example.com', 'password' => 'wrong-pass1'])
            ->assertStatus(422);
        $this->postJson('/api/v1/web/auth/login', ['email' => 'nobody@example.com', 'password' => self::PASSWORD])
            ->assertStatus(422);
    }

    public function test_login_rejects_google_only_and_suspended_accounts(): void
    {
        User::factory()->googleOnly()->create(['email' => 'google@example.com']);
        User::factory()->inactive()->create(['email' => 'off@example.com', 'password' => Hash::make(self::PASSWORD)]);

        $this->postJson('/api/v1/web/auth/login', ['email' => 'google@example.com', 'password' => self::PASSWORD])->assertStatus(422);
        $this->postJson('/api/v1/web/auth/login', ['email' => 'off@example.com', 'password' => self::PASSWORD])->assertStatus(422);
    }

    public function test_login_is_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/web/auth/login', ['email' => 'x@example.com', 'password' => 'wrong-pass1'])->assertStatus(422);
        }

        $this->postJson('/api/v1/web/auth/login', ['email' => 'x@example.com', 'password' => 'wrong-pass1'])->assertStatus(429);
    }

    public function test_me_and_logout_revoke_the_token(): void
    {
        User::factory()->create(['email' => 'reader@example.com', 'password' => Hash::make(self::PASSWORD)]);
        $token = $this->postJson('/api/v1/web/auth/login', ['email' => 'reader@example.com', 'password' => self::PASSWORD])->json('data.token');

        $this->withToken($token)->getJson('/api/v1/web/auth/me')->assertOk()->assertJsonPath('data.email', 'reader@example.com');
        $this->withToken($token)->postJson('/api/v1/web/auth/logout')->assertOk();

        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/v1/web/auth/me')->assertStatus(401);
    }

    public function test_verify_email_with_signed_link(): void
    {
        $user = User::factory()->unverified()->create();
        $url = URL::temporarySignedRoute('web.auth.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)], absolute: false);

        $this->postJson($url)->assertOk();
        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        // Already verified: still a success
        $this->postJson($url)->assertOk();
    }

    public function test_verify_email_rejects_tampered_links(): void
    {
        $user = User::factory()->unverified()->create();
        $url = URL::temporarySignedRoute('web.auth.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)], absolute: false);

        $this->postJson($url.'x')->assertStatus(403);
        $this->postJson(str_replace(sha1($user->email), sha1('other@example.com'), $url))->assertStatus(403);
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_resend_verification_is_throttled_and_skips_verified_readers(): void
    {
        Notification::fake();
        $unverified = User::factory()->unverified()->create();

        $this->actingAs($unverified)->postJson('/api/v1/web/auth/email/resend')->assertOk();
        $this->actingAs($unverified)->postJson('/api/v1/web/auth/email/resend')->assertOk();
        $this->actingAs($unverified)->postJson('/api/v1/web/auth/email/resend')->assertStatus(429);
        Notification::assertSentToTimes($unverified, VerifyReaderEmail::class, 2);

        $this->actingAs(User::factory()->create())->postJson('/api/v1/web/auth/email/resend')->assertStatus(422);
    }

    public function test_forgot_password_answers_the_same_for_unknown_emails(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'reader@example.com']);

        $known = $this->postJson('/api/v1/web/auth/forgot-password', ['email' => 'reader@example.com'])->assertOk()->json('message');
        $unknown = $this->postJson('/api/v1/web/auth/forgot-password', ['email' => 'nobody@example.com'])->assertOk()->json('message');

        $this->assertSame($known, $unknown);
        Notification::assertSentTo($user, ResetReaderPassword::class, fn ($n) => str_contains($n->toMail($user)->actionUrl, '/reset-password?token='));
    }

    public function test_reset_password_sets_new_password_and_revokes_tokens(): void
    {
        $user = User::factory()->create(['email' => 'reader@example.com']);
        $user->createToken('web');
        $token = app('auth.password.broker')->createToken($user);

        $this->postJson('/api/v1/web/auth/reset-password', [
            'token' => $token, 'email' => 'reader@example.com', 'password' => 'newpass123', 'password_confirmation' => 'newpass123',
        ])->assertOk();

        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
        $this->assertSame(0, $user->tokens()->count());

        $this->postJson('/api/v1/web/auth/reset-password', [
            'token' => 'bad-token', 'email' => 'reader@example.com', 'password' => 'other123', 'password_confirmation' => 'other123',
        ])->assertStatus(422);
    }

    public function test_verified_middleware_blocks_unverified_readers_with_403(): void
    {
        Route::middleware(['api', 'auth:sanctum', 'verified'])
            ->get('/api/test-verified-only', fn () => responseSuccess((object) []));

        $this->actingAs(User::factory()->unverified()->create())->getJson('/api/test-verified-only')
            ->assertStatus(403)
            ->assertJsonPath('message', getLogicLang('auth_email_not_verified'));
        $this->actingAs(User::factory()->create())->getJson('/api/test-verified-only')->assertOk();
    }

    public function test_verification_mail_links_to_the_frontend(): void
    {
        $user = User::factory()->unverified()->create();
        $mail = (new VerifyReaderEmail)->toMail($user);

        $this->assertStringStartsWith(config('app.frontend_url').'/verify-email?id='.$user->id, $mail->actionUrl);
        $this->assertStringContainsString('signature=', $mail->actionUrl);
    }
}
