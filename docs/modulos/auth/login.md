# Login local del sitio

Las clases App\Livewire\Auth\Login y LoginModal son independientes. Sus vistas están en livewire/auth. Comparten x-login.form y AutenticacionService.

El guard web autentica el modelo User existente por correo y contraseña, con status activo. Se normaliza el correo, se limita a cinco intentos por minuto, se verifica la contraseña con el proveedor Laravel y se regenera la sesión.

Login vuelve al home. LoginModal conserva tarifaId Locked y vuelve al detalle con recarga completa. Register mantiene su alta local y puede volver al viaje desde el que se inició.

No existe ClienteSesion ni login remoto pendiente. La sesión local identifica al usuario; únicamente al continuar la reserva se genera su JWT del lado del servidor para el Bearer del CRM. Véase ../../servicios/servicio-reserva.md para la configuración de firma.

El formulario mantiene JustValidate, errores PHP por campo, switch de contraseña, botones naranja y modal con animación.
