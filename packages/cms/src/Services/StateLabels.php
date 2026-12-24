<?php

namespace Formaku\Cms\Services;

final class StateLabels
{
    /** Keep in step with resources/admin/states.ts, which names the states in the panel. */
    private const LABELS = [
        'new' => 'Nowe',
        'in_progress' => 'W toku',
        'waiting' => 'Oczekuje',
        'accepted' => 'Zaakceptowane',
        'rejected' => 'Odrzucone',
        'done' => 'Gotowe',
        'closed' => 'Zamknięte',
        'cancelled' => 'Anulowane',
    ];

    /** A readable name of a workflow state. Names written by the project's author stay as they are. */
    public static function label(string $state): string
    {
        if (isset(self::LABELS[$state])) {
            return self::LABELS[$state];
        }

        return preg_match('/\A[a-z][a-z0-9_]*\z/', $state) ? ucfirst(str_replace('_', ' ', $state)) : $state;
    }

    /**
     * How many bars of the state mark are filled: one in the first state, three in the last one.
     *
     * @param  list<string>  $states
     */
    public static function step(string $state, array $states): int
    {
        $index = array_search($state, $states, true);
        if ($index === false || $index === 0) {
            return 1;
        }

        return $index === count($states) - 1 ? 3 : 2;
    }
}
