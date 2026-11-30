<?php

namespace Tests\Feature\Web;

use App\Models\User\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGoogle(string $id, string $email, string $name = 'Google Reader'): void
    {
        $googleUser = (new GoogleUser)->map(['id' => $id, 'email' => $email, 'name' => $name, 'avatar' => null]);

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('stateless')->andReturnSelf();
        $provider->shouldReceive('user')->andReturn($googleUser);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    private function codeFrom(string $location): ?string
    {
        parse_str((string) parse_url($location, PHP_URL_QUERY), $query);

        return $query['code'] ?? null;
    }

    public function test_callback_creates_a_verified_reader_and_code_exchanges_once(): void
    {
        $this->fakeGoogle('g-1', 'New@Gmail.com');

        $response = $this->get('/api/v1/web/auth/google/callback');
        $response->assertRedirect();
        $this->assertStringStartsWith(config('app.frontend_url').'/auth/google/callback?code=', $response->headers->get('Location'));

        $user = User::firstOrFail();
        $this->assertSame('new@gmail.com', $user->email);
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertNull($user->password);

        $code = $this->codeFrom($response->headers->get('Location'));
        $this->postJson('/api/v1/web/auth/google/exchange', ['code' => $code])
            ->assertOk()
            ->assertJsonPath('data.is_new', true)
            ->assertJsonPath('data.user.has_password', false);

        // Single use
        $this->postJson('/api/v1/web/auth/google/exchange', ['code' => $code])->assertStatus(422);
    }

    public function test_callback_links_an_existing_email_account(): void
    {
        $existing = User::factory()->unverified()->create(['email' => 'reader@gmail.com']);
        $this->fakeGoogle('g-2', 'reader@gmail.com');

        $code = $this->codeFrom($this->get('/api/v1/web/auth/google/callback')->headers->get('Location'));

        $this->assertSame(1, User::count());
        $this->assertSame('g-2', $existing->fresh()->google_id);
        $this->assertTrue($existing->fresh()->hasVerifiedEmail());
        $this->postJson('/api/v1/web/auth/google/exchange', ['code' => $code])->assertOk()->assertJsonPath('data.is_new', false);
    }

    public function test_callback_sends_suspended_readers_back_with_an_error(): void
    {
        User::factory()->inactive()->create(['email' => 'off@gmail.com', 'google_id' => 'g-3']);
        $this->fakeGoogle('g-3', 'off@gmail.com');

        $this->assertStringEndsWith('error=account_suspended', $this->get('/api/v1/web/auth/google/callback')->headers->get('Location'));
    }

    public function test_unknown_code_is_rejected(): void
    {
        $this->postJson('/api/v1/web/auth/google/exchange', ['code' => str_repeat('a', 48)])->assertStatus(422);
    }
}
