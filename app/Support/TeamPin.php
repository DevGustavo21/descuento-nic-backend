<?php

namespace App\Support;

use App\Models\Business;
use App\Models\User;
use RuntimeException;

class TeamPin
{
    /**
     * A random 4-digit PIN that no other active collaborator of the business uses,
     * skipping trivially guessable sequences.
     */
    public static function generateFor(Business $business, ?User $except = null): string
    {
        $taken = $business->collaborators()
            ->when($except, fn ($q) => $q->whereKeyNot($except->getKey()))
            ->whereNotNull('pin_hash')
            ->get(['id', 'pin_hash']);

        for ($attempt = 0; $attempt < 200; $attempt++) {
            $pin = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

            if (static::isWeak($pin)) {
                continue;
            }

            if ($taken->contains(fn (User $user) => $user->pinMatches($pin))) {
                continue;
            }

            return $pin;
        }

        throw new RuntimeException('No se pudo generar un PIN único para este negocio.');
    }

    public static function isWeak(string $pin): bool
    {
        if (count(array_unique(str_split($pin))) === 1) {
            return true;
        }

        return in_array($pin, ['1234', '2345', '3456', '4567', '5678', '6789', '0123', '9876', '8765', '7654', '6543', '5432', '4321', '3210', '1212', '6969', '2580', '1122'], true);
    }

    /**
     * Find the collaborator of a business that owns this PIN.
     */
    public static function findCollaborator(Business $business, string $pin): ?User
    {
        return $business->collaborators()
            ->where('is_active', true)
            ->whereNotNull('pin_hash')
            ->get()
            ->first(fn (User $user) => $user->pinMatches($pin));
    }
}
