<?php

namespace Tests\Feature\Web;

use App\Enums\Shared\LangEnum;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\User\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_update_changes_name_language_and_avatar(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/api/v1/web/account/profile', [
            'name' => 'New Name',
            'lang' => LangEnum::ENGLISH->value,
            'avatar' => UploadedFile::fake()->image('me.jpg', 300, 300),
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('data.name', 'New Name')
            ->assertJsonPath('data.lang', LangEnum::ENGLISH->value);

        $this->assertNotNull($user->fresh()->avatar_url);

        $this->actingAs($user)->postJson('/api/v1/web/account/profile', ['remove_avatar' => true])
            ->assertOk()
            ->assertJsonPath('data.avatar', null);
    }

    public function test_profile_rejects_non_image_avatars(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())->post('/api/v1/web/account/profile', [
            'avatar' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertStatus(422);
    }

    public function test_interests_sync_and_reject_inactive_categories(): void
    {
        $user = User::factory()->create();
        $active = ArticleCategory::create(['name' => ['en' => 'AI'], 'slug' => 'ai']);
        $hidden = ArticleCategory::create(['name' => ['en' => 'Old'], 'slug' => 'old', 'is_active' => false]);

        $this->actingAs($user)->putJson('/api/v1/web/account/interests', ['interests' => [$active->id]])
            ->assertOk()
            ->assertJsonCount(1, 'data.interests');

        $this->actingAs($user)->putJson('/api/v1/web/account/interests', ['interests' => [$hidden->id]])->assertStatus(422);

        $this->actingAs($user)->putJson('/api/v1/web/account/interests', ['interests' => []])
            ->assertOk()
            ->assertJsonCount(0, 'data.interests');
    }

    public function test_delete_account_needs_the_password_and_frees_the_email(): void
    {
        $user = User::factory()->create(['email' => 'reader@example.com', 'password' => Hash::make('secret123')]);
        $user->createToken('web');

        $this->actingAs($user)->deleteJson('/api/v1/web/account', ['password' => 'wrong-pass1'])->assertStatus(422);
        $this->actingAs($user)->deleteJson('/api/v1/web/account', ['password' => 'secret123'])->assertOk();

        $this->assertSoftDeleted($user);
        $this->assertSame(0, $user->tokens()->count());
        $this->assertNull(User::where('email', 'reader@example.com')->first());
    }

    public function test_google_only_account_confirms_deletion_with_its_email(): void
    {
        $user = User::factory()->googleOnly()->create(['email' => 'g@gmail.com']);

        $this->actingAs($user)->deleteJson('/api/v1/web/account', ['confirm_email' => 'other@gmail.com'])->assertStatus(422);
        $this->actingAs($user)->deleteJson('/api/v1/web/account', ['confirm_email' => 'G@gmail.com'])->assertOk();
    }

    public function test_account_routes_require_sign_in(): void
    {
        $this->putJson('/api/v1/web/account/interests', ['interests' => []])->assertStatus(401);
    }
}
