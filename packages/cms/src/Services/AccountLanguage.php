<?php

namespace Formaku\Cms\Services;

use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Cookie as BrowserCookie;

/** The language of the sign-in, registration and password pages. The panel shares it through the cookie. */
final class AccountLanguage
{
    /** Keep in step with resources/admin/locale.ts, which reads and writes the same cookie. */
    public const COOKIE = 'formaku_locale';

    public const NAMES = ['pl' => 'Polski', 'en' => 'English'];

    public static function current(): string
    {
        return self::requested() ?? self::known(request()->cookie(self::COOKIE)) ?? 'pl';
    }

    /** Keeps a language chosen on the page for the next visits. */
    public static function remember(): void
    {
        $language = self::requested();
        if ($language !== null) {
            // Without a domain, like the cookie written by the panel, so there is never a second one.
            Cookie::queue(new BrowserCookie(self::COOKIE, $language, now()->addYear(), secure: request()->isSecure(), httpOnly: false));
        }
    }

    public static function text(string $key): string
    {
        return trans('formaku::account.'.$key, [], self::current());
    }

    private static function requested(): ?string
    {
        return self::known(request()->query('lang'));
    }

    private static function known(mixed $language): ?string
    {
        return is_string($language) && isset(self::NAMES[$language]) ? $language : null;
    }
}
