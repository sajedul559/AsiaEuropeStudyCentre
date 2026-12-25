<?php

namespace Tests\Feature;

use App\Mail\ContactUsMail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ContactSubmissionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
            'settings.contact_mail' => 'admin@example.com',
        ]);
        DB::purge('sqlite');

        Schema::connection('sqlite')->create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('mobile');
            $table->string('country');
            $table->string('intake');
            $table->string('preferred_course');
            $table->text('message');
            $table->timestamps();
        });
    }

    public function test_it_saves_the_enquiry_and_emails_the_admin_without_a_redirect(): void
    {
        Mail::fake();

        $response = $this->postJson(route('frontend.contact.store'), [
            'name' => 'Alex Student',
            'email' => 'alex@example.com',
            'mobile' => '+8801700000000',
            'country' => 'Germany',
            'intake' => 'Jan - March',
            'preferred_course' => 'Computer Science',
            'message' => 'Please send course information.',
        ]);

        $response->assertOk()
            ->assertJson(['message' => 'Your enquiry has been sent successfully.']);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Alex Student',
            'email' => 'alex@example.com',
            'mobile' => '+8801700000000',
            'country' => 'Germany',
            'intake' => 'Jan - March',
            'preferred_course' => 'Computer Science',
            'message' => 'Please send course information.',
        ], 'sqlite');

        Mail::assertSent(ContactUsMail::class, function (ContactUsMail $mail): bool {
            return $mail->hasTo('admin@example.com')
                && $mail->data['preferred_course'] === 'Computer Science';
        });
    }

    public function test_it_rejects_an_invalid_intake(): void
    {
        Mail::fake();

        $response = $this->postJson(route('frontend.contact.store'), [
            'name' => 'Alex Student',
            'email' => 'alex@example.com',
            'mobile' => '+8801700000000',
            'country' => 'Germany',
            'intake' => 'Winter',
            'preferred_course' => 'Computer Science',
            'message' => 'Please send course information.',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['intake']);

        $this->assertDatabaseCount('contact_messages', 0, 'sqlite');
        Mail::assertNothingSent();
    }
}
