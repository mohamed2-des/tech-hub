<?php

namespace Tests\Feature\Web;

use App\Jobs\SendAdminNotification;
use App\Models\ContactUs\ContactUs;
use App\Models\Faq\Faq;
use Database\Seeders\FaqSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class StaticPagesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_is_saved_and_admins_are_notified(): void
    {
        Queue::fake();

        $this->postJson('/api/v1/static/contact-us', [
            'name' => 'Sara', 'email' => 'sara@example.com', 'subject' => 'Hello', 'message' => 'I love the site',
        ])->assertOk()->assertJsonPath('status', true);

        $this->assertDatabaseHas('contact_us', ['name' => 'Sara', 'subject' => 'Hello', 'is_read' => false]);
        $contact = ContactUs::first();
        Queue::assertPushed(SendAdminNotification::class, fn ($job) => $job->model === ContactUs::class
            && $job->actionUrl === url('/admin/contact-us/'.$contact->id));
    }

    public function test_contact_validation_speaks_arabic(): void
    {
        $this->withHeader('Accept-Language', 'ar')
            ->postJson('/api/v1/static/contact-us', ['name' => 'Sara'])
            ->assertStatus(422)
            ->assertJsonPath('message', 'اكتب رسالتك.');
    }

    public function test_contact_form_is_rate_limited(): void
    {
        Queue::fake();
        $body = ['name' => 'Sara', 'message' => 'Hi'];
        foreach (range(1, 5) as $i) {
            $this->postJson('/api/v1/static/contact-us', $body)->assertOk();
        }
        $this->postJson('/api/v1/static/contact-us', $body)->assertStatus(429);
    }

    public function test_faqs_are_listed_in_order_in_the_reader_language(): void
    {
        $this->seed(FaqSeeder::class);
        Faq::where('order', 2)->update(['is_active' => false]);

        $this->withHeader('Accept-Language', 'en')->getJson('/api/v1/static/faqs')
            ->assertOk()
            ->assertJsonCount(6, 'data')
            ->assertJsonPath('data.0.question', 'What is Tech Hub?')
            ->assertJsonPath('data.1.order', 3);

        $this->withHeader('Accept-Language', 'ar')->getJson('/api/v1/static/faqs')
            ->assertJsonPath('data.0.question', 'ما هو Tech Hub؟');
    }
}
