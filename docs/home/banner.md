# Orientación y banners

`resources/views/components/home/journey.blade.php` presenta los tres pasos para descubrir un destino, conocer una agencia y elegir una experiencia. Su llamada final abre un correo a `contacto@zarpitravel.com` para publicar viajes; no envía una solicitud comercial ni inicia una compra.

El home de agencia recibe un banner principal desde `banner_tops` y un destacado desde `banners_destacados`, preparados por `HomeService::agencia()`. Cuando el destacado referencia una oferta, el servicio exige que siga publicada para la agencia. El enlace externo se conserva solo si es una URL HTTP/HTTPS válida.

`home.banner-destacado` muestra contenido cuando hay título. Estas secciones presentan información del catálogo; no crean reservas ni verifican pagos. La guía pública está en `/como-elegir-tu-viaje`.
