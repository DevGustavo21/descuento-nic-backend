<?php

namespace App\Providers;

use App\Http\Responses\LogoutResponse;
use App\Models\User;
use Filament\Auth\Http\Responses\Contracts\LogoutResponse as LogoutResponseContract;
use Filament\Notifications\Livewire\DatabaseNotifications;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Avoid background Livewire polls that queue behind button clicks.
        DatabaseNotifications::pollingInterval(null);

        // Remember the collaborator's business at logout so we can send them back to its PIN screen.
        Event::listen(Logout::class, function (Logout $event): void {
            if ($event->user instanceof User && $event->user->isCollaborator()) {
                app()->instance('dn.logout.team_code', $event->user->business?->team_code);
            }
        });
    }
}
