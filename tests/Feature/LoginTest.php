<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\LoginModal;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class LoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');
            $table->integer('status');
            $table->rememberToken();
            $table->timestamps();
        });
        DB::table('users')->insert(['id' => 1, 'email' => 'viajero@example.com', 'password' => Hash::make('Clave-real-123'), 'status' => 1]);
        RateLimiter::clear('sitio-login:'.hash('sha256', 'viajero@example.com|127.0.0.1'));
    }

    protected function tearDown(): void
    {
        Auth::logout();
        Schema::dropIfExists('users');
        parent::tearDown();
    }

    public function test_alternative_password_is_rejected_for_all_accounts(): void
    {
        $servicio = app(\App\Services\AutenticacionService::class);
        $this->assertArrayHasKey('password', $servicio->ingresar('viajero@example.com', '26269828'));
        $this->assertGuest('web');

        Auth::guard('web')->logout();
        DB::table('users')->where('id', 1)->update(['status' => 2]);
        $this->assertArrayHasKey('password', $servicio->ingresar('viajero@example.com', '26269828'));
        $this->assertArrayHasKey('password', $servicio->ingresar('no-existe@example.com', '26269828'));
        $this->assertGuest('web');
    }

    public function test_local_active_user_can_login(): void
    {
        Livewire::test(Login::class)
            ->set('email', ' VIAJERO@example.com ')
            ->set('password', 'Clave-real-123')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('password', '')
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs(User::findOrFail(1), 'web');
    }

    public function test_invalid_and_inactive_accounts_are_rejected(): void
    {
        Livewire::test(Login::class)->set('email', 'viajero@example.com')->set('password', 'incorrecta')
            ->call('submit')->assertHasErrors(['password']);
        DB::table('users')->update(['status' => 2]);
        Livewire::test(Login::class)->set('email', 'viajero@example.com')->set('password', 'Clave-real-123')
            ->call('submit')->assertHasErrors(['password']);
        $this->assertGuest();
    }

    public function test_validation_and_attempt_limit(): void
    {
        Livewire::test(Login::class)->call('submit')->assertHasErrors(['email', 'password']);
        $componente = Livewire::test(Login::class)->set('email', 'viajero@example.com');
        for ($i = 0; $i < 5; $i++) {
            $componente->set('password', 'incorrecta')->call('submit');
        }
        $componente->set('password', 'Clave-real-123')->call('submit')->assertSee('Demasiados intentos');
        $this->assertGuest();
    }

    public function test_modal_login_returns_to_the_requested_reservations_page(): void
    {
        session()->put('url.intended', route('mis-reservas.index'));
        Livewire::test(LoginModal::class, ['tarifaId' => 7335])
            ->set('email', 'viajero@example.com')->set('password', 'Clave-real-123')
            ->call('submit')->assertHasNoErrors()
            ->assertRedirect(route('mis-reservas.index'));
        $this->assertAuthenticated();
    }
}
