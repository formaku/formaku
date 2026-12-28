<?php

namespace Tests\Feature;

use App\Models\User;
use Formaku\Cms\Services\AccountLanguage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

class AccountLanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_sign_in_page_stays_polish_until_another_language_is_chosen(): void
    {
        $this->withHeader('Accept-Language', 'en-GB,en')->get('/login')->assertOk()
            ->assertSee('<html lang="pl"', false)->assertSee('Zaloguj się')->assertSee('Otwórz swoją przestrzeń')
            ->assertSee('href="?lang=en"', false)->assertSee('English')
            ->assertCookieMissing(AccountLanguage::COOKIE);
    }

    public function test_chosen_language_is_remembered_on_the_account_pages(): void
    {
        config(['formaku.registration' => true]);
        $this->get('/login?lang=en')->assertOk()
            ->assertPlainCookie(AccountLanguage::COOKIE, 'en')
            ->assertSee('<html lang="en"', false)->assertSee('aria-label="Main menu"', false)
            ->assertSee('Sign in')->assertSee('Open your workspace')->assertSee('I forgot my password')
            ->assertSee('Create a customer account')->assertDontSee('Zaloguj się');

        $this->withUnencryptedCookie(AccountLanguage::COOKIE, 'en');
        $this->get('/login')->assertSee('Open your workspace')->assertSee('Polski');
        $this->get('/register')->assertSee('Create an account')->assertSee('At least 12 characters.');
        $this->get('/forgot-password')->assertSee('Set a new password')->assertSee('Send instructions');
        $this->get('/reset-password/token?email=anna%40example.com')->assertSee('Change password')
            ->assertSee('href="?lang=pl&amp;email=anna%40example.com"', false);
        $this->actingAs(User::factory()->unverified()->create())->get('/email/verify')
            ->assertSee('Confirm your email address')->assertSee('Log out');
        $this->get('/login?lang=pl')->assertPlainCookie(AccountLanguage::COOKIE, 'pl')->assertSee('Zaloguj się');
    }

    public function test_messages_use_the_chosen_language(): void
    {
        $wrong = ['email' => 'nobody@example.com', 'password' => 'wrong'];
        $this->post('/login', $wrong)->assertSessionHasErrors(['email' => 'Nieprawidłowe dane logowania.']);
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status', 'Jeśli konto istnieje, wysłaliśmy instrukcję.');

        $this->withUnencryptedCookie(AccountLanguage::COOKIE, 'en');
        $this->post('/login', $wrong)->assertSessionHasErrors(['email' => 'The email or password is incorrect.']);
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status', 'If the account exists, we have sent the instructions.');
    }

    public function test_unknown_languages_are_ignored(): void
    {
        foreach (['/login?lang=de', '/login?lang[]=en', '/login?lang='] as $address) {
            $this->get($address)->assertOk()->assertSee('Zaloguj się')->assertCookieMissing(AccountLanguage::COOKIE);
        }
        $this->withUnencryptedCookie(AccountLanguage::COOKIE, '../en')->get('/login')->assertOk()->assertSee('Zaloguj się');
    }

    public function test_both_languages_define_the_same_texts(): void
    {
        $texts = array_map(fn (string $language) => Arr::dot(trans('formaku::account', [], $language)), array_keys(AccountLanguage::NAMES));

        $this->assertSame(array_keys($texts[0]), array_keys($texts[1]));
        $this->assertNotContains('', [...array_values($texts[0]), ...array_values($texts[1])]);
    }
}
