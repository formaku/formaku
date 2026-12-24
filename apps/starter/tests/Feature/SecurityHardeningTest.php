<?php

namespace Tests\Feature;

use App\Models\User;
use Formaku\Cms\Models\Collection;
use Formaku\Cms\Services\RecordService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_clients_behind_the_configured_proxy_have_separate_login_limits_and_secure_cookies(): void
    {
        config(['trustedproxy.proxies' => '10.0.0.5']);
        $attempt = fn (string $client, string $proxy = '10.0.0.5') => $this->withServerVariables(['REMOTE_ADDR' => $proxy])
            ->withHeaders(['X-Forwarded-For' => $client, 'X-Forwarded-Proto' => 'https'])
            ->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong']);

        for ($i = 0; $i < 10; $i++) {
            $attempt('203.0.113.1')->assertRedirect();
        }
        $attempt('203.0.113.1')->assertTooManyRequests();
        $response = $attempt('203.0.113.2')->assertRedirect();
        $session = collect($response->headers->getCookies())->first(fn ($cookie) => $cookie->getName() === config('session.cookie'));
        $this->assertTrue($session->isSecure());

        // A direct client cannot choose its own address.
        for ($i = 0; $i < 10; $i++) {
            $attempt('198.51.100.'.$i, '192.0.2.9')->assertRedirect();
        }
        $attempt('198.51.100.99', '192.0.2.9')->assertTooManyRequests();
    }

    public function test_forwarded_host_is_ignored_and_reset_links_use_the_application_address(): void
    {
        Notification::fake();
        config(['app.url' => 'https://portal.example.com', 'trustedproxy.proxies' => '*']);
        $user = User::factory()->create();

        $this->withHeaders(['X-Forwarded-Host' => 'evil.example'])
            ->post('http://evil.example/forgot-password', ['email' => $user->email])->assertRedirect();

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $mail) use ($user): bool {
            $this->assertStringStartsWith('https://portal.example.com/reset-password/', $mail->toMail($user)->actionUrl);

            return true;
        });
    }

    public function test_limits_of_unrelated_forms_are_counted_separately(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertRedirect();
        }
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertTooManyRequests();
        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong'])->assertRedirect();
        }
        $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong'])->assertTooManyRequests();
    }

    public function test_password_reset_ends_other_sessions_and_the_assistant_connection(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $collection = Collection::create(['key' => 'pages', 'name' => 'Pages', 'kind' => 'content', 'version' => 1,
            'definition' => ['public' => true, 'fields' => [['key' => 'title', 'label' => 'Title', 'type' => 'text']]]]);
        DB::table('formaku_assistants')->insert([
            'user_id' => $user->id, 'connection_id' => fake()->uuid(), 'collection_id' => $collection->id, 'can_publish' => false,
            'token_hash' => hash('sha256', 'token'), 'expires_at' => now()->addDay(),
        ]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect();
        $this->getJson('/formaku/api/v1/assistant')->assertOk();
        $stolen = session()->all();

        auth()->logout();
        session()->flush();
        $this->post('/reset-password', [
            'token' => Password::createToken($user), 'email' => $user->email,
            'password' => 'a new long password', 'password_confirmation' => 'a new long password',
        ])->assertRedirect('/login');
        $this->assertDatabaseMissing('formaku_assistants', ['user_id' => $user->id]);

        auth()->forgetGuards();
        $this->withSession($stolen)->getJson('/formaku/api/v1/assistant')->assertUnauthorized();
    }

    public function test_portal_notifications_are_not_sent_to_an_unverified_address(): void
    {
        $owner = User::factory()->unverified()->create(['role' => 'client']);
        $collection = Collection::create(['key' => 'requests', 'name' => 'Requests', 'kind' => 'data', 'version' => 1,
            'definition' => ['fields' => [['key' => 'title', 'label' => 'Title', 'type' => 'text']]]]);
        $record = app(RecordService::class)->save($collection, null, ['title' => 'Hi'], 0, $owner->id);

        $this->artisan('formaku:notify')->assertSuccessful();

        $this->assertCount(0, Mail::mailer('array')->getSymfonyTransport()->messages());
        $this->assertNotNull(DB::table('formaku_events')->where('record_id', $record->id)->value('notified_at'));
    }
}
