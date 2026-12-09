# Registro de viajeros

`App\Livewire\Auth\Register` sirve `/registrarse`, nombre `register`, con `layouts.auth` y vista `livewire.auth.register`. El layout utiliza el header de solo logo; la identidad de agencia se toma del dominio cuando corresponde.

`submit()` normaliza nombres, apellidos y correo; valida, crea `User` con estado activo, abre sesión con el guard `web`, regenera la sesión y limpia las contraseñas.

| Campo | Regla principal |
| --- | --- |
| `name`, `lastname` | Requeridos, texto, máximo 120 |
| `email` | Correo válido, minúsculas, máximo 255 y único |
| `password` | Mínimo ocho, letras y números, máximo 255 y confirmación |
| `password_confirmation` | Requerido y coherente con la contraseña |
| `terms` | Aceptado |

El cast `hashed` de `User` almacena un hash de la contraseña. El servicio de registro limita solicitudes por IP y captura colisiones de la restricción única de correo. El navegador no asigna privilegios ni el estado de la cuenta.

`redirigir()` utiliza `redirectIntended(route('home'))`: si el usuario llegó desde un detalle, conserva programación y oferta; en otro caso vuelve al home. El parámetro heredado `tarifa` se conserva por compatibilidad, pero su rama requiere `Route::has('trip')`, que es falso con las rutas actuales.

La validación de JustValidate en el navegador complementa las reglas PHP. La suite actual comprueba el regreso a la oferta después del alta; no existe el antiguo archivo `RegisterTest.php` citado en versiones anteriores de la documentación.
