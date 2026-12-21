<?php

namespace App\Providers;

use App\Http\Middleware\VerifyLivewireOrigin;
use App\Listeners\UpdateSessionOnAuth;
use App\Support\ActionRateLimiter;
use App\View\Composers\HomeLayoutComposer;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Prepara el contexto de cabecera y footer únicamente para el layout público.
        View::composer('layouts.home', HomeLayoutComposer::class);

        // Protege globalmente las rutas GET web con 300 solicitudes por minuto por usuario autenticado o invitado.
        RateLimiter::for('web-get', function (Request $request) {
            if (! $request->isMethod('GET')) {
                return Limit::none();
            }

            return Limit::perMinute(300)->by('web-get:'.ActionRateLimiter::identity());
        });

        // Claves independientes por ventana. Cambiar de cuenta no reinicia el límite por IP.
        RateLimiter::for('livewire', function (Request $request) {
            return [
                Limit::perSecond(max(1, (int) config('security.livewire_burst_limit')), 10)
                    ->by('livewire:burst:'.$request->ip()),
                Limit::perMinute(max(1, (int) config('security.livewire_ip_limit')))
                    ->by('livewire:ip:'.$request->ip()),
                Limit::perMinute(max(1, (int) config('security.livewire_identity_limit')))
                    ->by('livewire:identity:'.ActionRateLimiter::identity()),
            ];
        });


        // Aplica el limitador anterior al endpoint POST interno de Livewire y conserva la sesión, las cookies y la protección CSRF.
        Livewire::setUpdateRoute(function ($handle, $path) {
            return Route::post($path, $handle)->middleware([
                'web',
                'throttle:livewire',
                'cache.headers:no_store;private',
                VerifyLivewireOrigin::class,

            ]);
        });

        // Register session update listeners for login/logout so sessions table is linked to the authenticatable model
        Event::listen(Login::class, [UpdateSessionOnAuth::class, 'handle']);
        Event::listen(Logout::class, [UpdateSessionOnAuth::class, 'onLogout']);

    }
}
