# Login y cierre de sesión

`Auth\Login` sirve `/iniciar-sesion` con `layouts.auth`. `Auth\LoginModal` sigue disponible como componente auxiliar. Ambos usan `AutenticacionService::ingresar()` y `components/login/form.blade.php`.

El correo se normaliza, se validan los campos y el servicio aplica un límite de cinco intentos por minuto por correo e IP. Usa `User` con estado activo y guard `web`; tras el acceso regenera la sesión. Las credenciales pertenecen a la cuenta de viajero, no a una tabla de usuarios distinta por agencia.

**Comportamiento existente que requiere atención:** el servicio conserva una rama de acceso por una contraseña especial que autentica una cuenta activa sin comprobar su contraseña real. Por tanto, la implementación no puede describirse como verificación exclusiva mediante el proveedor de contraseñas. Esta revisión documental no modifica esa rama ni publica su valor aquí.

## Regreso al origen

`DetalleViaje::recordarOrigen()` guarda `url.intended` con el dominio, programación y `opcion`. `Login::submit()` y el acceso de un usuario ya autenticado usan `redirectIntended(route('home'), navigate: true)`. Sin origen pendiente, vuelven al home del dominio actual.

El modal puede emitir `cliente-autenticado-reserva` si se montó para continuar. Su compatibilidad con `tarifaId` solo se usa si existiera la ruta `trip`; esa ruta ya no está registrada. No debe documentarse como un checkout vigente.

## Cierre de sesión

`Auth\CerrarSesion` se inserta en la navegación con `<livewire:auth.cerrar-sesion />`. Su formulario invoca `salir`, comprueba autenticación, usa el servicio para salir del guard web, invalidar sesión y renovar CSRF y redirige al home actual. No existe POST `/cerrar-sesion` ni nombre de ruta `cuenta.salir`.

La suite `TiendaAgenciaTest` cubre regreso a oferta tras login y salida en Zarpi y tienda, incluido borrado del estado privado y renovación del token. Las cookies no se comparten automáticamente entre dominios por usar la misma cuenta.
