<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateSessionOnAuth
{
    /**
     * Handle the event of login.
     */
    public function handle(Login $event): void
    {
        $user = $event->user;

        // get current session id
        if (config('session.driver') !== 'database'
            || ! Schema::hasColumns(config('session.table', 'sessions'), ['authenticatable_type', 'authenticatable_id'])) {
            return;
        }

        $sessionId = session()->getId();

        if (!$sessionId || !$user) {
            return;
        }

        DB::table(config('session.table', 'sessions'))
            ->where('id', $sessionId)
            ->update([
                'authenticatable_type' => get_class($user),
                'authenticatable_id' => $user->getAuthIdentifier(),
            ]);
    }

    /**
     * Optional: handle logout to clear the link
     */
    public function onLogout(Logout $event): void
    {
        if (config('session.driver') !== 'database'
            || ! Schema::hasColumns(config('session.table', 'sessions'), ['authenticatable_type', 'authenticatable_id'])) {
            return;
        }

        $sessionId = session()->getId();
        if (!$sessionId) {
            return;
        }

        DB::table(config('session.table', 'sessions'))
            ->where('id', $sessionId)
            ->update([
                'authenticatable_type' => null,
                'authenticatable_id' => null,
            ]);
    }
}
