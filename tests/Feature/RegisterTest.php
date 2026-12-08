<?php

namespace Tests\Feature;

use App\Livewire\Auth\Register;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('lastname');
            $table->string('email')->unique();
            $table->string('password');
            $table->integer('status');
            $table->rememberToken();
            $table->timestamps();
        });
        RateLimiter::clear('sitio-registro:'.hash('sha256', '127.0.0.1'));
    }

    protected function tearDown(): void
    {
        Auth::logout();
        Schema::dropIfExists('users');
        parent::tearDown();
    }

    public function test_registration_creates_an_active_user_and_logs_in(): void
    {
        Livewire::test(Register::class)
            ->set('name', ' Oliver ')
            ->set('lastname', ' Torres ')
            ->set('email', ' VIAJERO@example.com ')
            ->set('password', 'Clave-segura-123')
            ->set('password_confirmation', 'Clave-segura-123')
            ->set('terms', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('password', '')
            ->assertSet('password_confirmation', '')
            ->assertRedirect(route('home'));

        $usuario = User::firstOrFail();
        $this->assertSame('Oliver', $usuario->name);
        $this->assertSame('Torres', $usuario->lastname);
        $this->assertSame('viajero@example.com', $usuario->email);
        $this->assertSame(1, $usuario->status);
        $this->assertTrue(Hash::check('Clave-segura-123', $usuario->password));
        $this->assertAuthenticatedAs($usuario, 'web');
    }

    public function test_registration_returns_to_the_requested_profile_with_an_old_fare_link(): void
    {
        session()->put('url.intended', route('perfil'));
        Livewire::withQueryParams(['tarifa' => '7335'])->test(Register::class)
            ->assertSet('tarifaId', 7335)
            ->set('name', 'Oliver')
            ->set('lastname', 'Torres')
            ->set('email', 'viajero@example.com')
            ->set('password', 'Clave-segura-123')
            ->set('password_confirmation', 'Clave-segura-123')
            ->set('terms', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect(route('perfil'));

        $this->assertAuthenticated('web');
    }

    public function test_registration_ignores_invalid_return_context(): void
    {
        Livewire::withQueryParams(['tarifa' => 'https://example.com'])->test(Register::class)
            ->assertSet('tarifaId', null);
    }

    public function test_invalid_credentials_terms_and_duplicate_email_do_not_create_accounts(): void
    {
        DB::table('users')->insert(['name' => 'Existente', 'lastname' => 'Usuario', 'email' => 'viajero@example.com', 'password' => Hash::make('Clave-segura-123'), 'status' => 1]);

        Livewire::test(Register::class)
            ->set('name', 'Oliver')
            ->set('lastname', 'Torres')
            ->set('email', 'VIAJERO@example.com')
            ->set('password', 'abcdefghi')
            ->set('password_confirmation', 'otra')
            ->call('submit')
            ->assertHasErrors(['email', 'password', 'terms']);

        $this->assertSame(1, User::count());
        $this->assertGuest();
    }

    public function test_registration_attempts_are_limited_and_authenticated_visitors_redirect(): void
    {
        $componente = Livewire::test(Register::class);
        for ($intento = 0; $intento < 5; $intento++) {
            $componente->call('submit');
        }
        $componente->call('submit')->assertSee('Demasiados intentos');
        $this->assertSame(0, User::count());

        $usuario = User::create(['name' => 'Oliver', 'lastname' => 'Torres', 'email' => 'viajero@example.com', 'password' => 'Clave-segura-123', 'status' => 1]);
        $this->actingAs($usuario, 'web');
        Livewire::test(Register::class)->assertRedirect(route('home'));
    }
}
