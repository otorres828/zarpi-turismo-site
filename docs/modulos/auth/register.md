# Registro de viajeros

App\Livewire\Auth\Register extiende Component y usa layouts.app. La vista está en livewire/auth/register y los componentes en components/register.

mount redirige al inicio a los usuarios autenticados. render presenta el registro. submit normaliza nombres, apellidos y correo, valida, crea User y abre sesión con el guard web.

## Campos

name y lastname: requeridos, máximo 120 caracteres. email: requerido, válido, normalizado en minúsculas, máximo 255 y único. password: entre 8 y 255 caracteres con letras y números, confirmado por password_confirmation. terms debe aceptarse.

Se utilizan las columnas actuales de users; el documento del demo no se guarda. User cifra la contraseña mediante su cast hashed. El alta asigna status activo explícitamente. No permite que el navegador elija estado ni privilegios.

## Protección

El limitador permite cinco solicitudes por minuto por IP. Los errores no crean usuarios. La restricción única de la base también se controla por si hay un alta simultánea del mismo correo.

En éxito se autentica al usuario, se regenera la sesión, se limpian ambas contraseñas y se redirige al home.

## Presentación

El registro conserva el hero del login, las pestañas de acceso, los campos simples, el switch para mostrar contraseñas y el botón naranja compartido. JustValidate valida el formulario antes de llamar submit. La validación PHP es independiente y obligatoria. El loader y el estado procesando evitan envíos repetidos. El validador se destruye al navegar.

## Verificación

tests/Feature/RegisterTest.php verifica alta real en SQLite aislado, estado activo, correo normalizado, contraseña cifrada, sesión autenticada, confirmación, rechazo de correo duplicado, términos, límite de intentos y redirección de usuarios autenticados.

## Registro iniciado desde un viaje

El enlace Regístrate del modal incluye tarifa en el querystring. Register conserva ese ID positivo en una propiedad Locked. Después de crear la cuenta, autentica al usuario y recarga el detalle de esa tarifa; el ingreso directo al registro vuelve al home. No acepta una URL externa de retorno ni crea reservas.

Las pruebas incluyen el retorno al viaje y el rechazo de un contexto inválido.