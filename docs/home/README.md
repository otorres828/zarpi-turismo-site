# Home de Zarpi Travel — turismo

Las rutas / y /home renderizan App\Livewire\Home con layouts.home. En esta etapa el Home general es una maqueta con datos locales: no consulta la API, no lee la base de datos del CRM y no existe un endpoint general nuevo.

Los destinos y agencias de ejemplo están separados en config/home-turismo.php. Son contenido para revisar diseño y navegación, no una relación comercial ni disponibilidad confirmada. Los identificadores de sus enlaces también son de muestra.

## Secciones

1. [Header y navegación móvil](header.md).
2. [Hero y filtro local](hero.md).
3. [Destinos](destinos.md).
4. [Cómo elegir una experiencia](banner.md).
5. [Agencias](agencias.md).
6. [Footer](footer.md).

Se conserva la estructura de componentes del proyecto copiado y su CSS, adaptada a paquetes turísticos. Las portadas de destinos son cuadradas; se muestran tres columnas en escritorio, dos en tablet y una en móvil. La barra inferior móvil mantiene cuatro accesos.

El filtro Alpine se aplica a las tarjetas ya cargadas. Ignora mayúsculas, acentos y espacios exteriores. No consulta terminales, no hace solicitudes y se reinicia al navegar mediante Livewire.

## Agencia y API existente

/agencias/{agencia_id} permanece separado en App\Livewire\Agencias\HomeAgencia y consume exclusivamente GET /api/v1/agencias/{id}/home mediante HomeService. No se modificó el CRM ni se añadió GET /api/v1/home.

CMS_URL conserva la URL indicada por Oliver: https://crm.zarpitravel.com/api/. El contrato actual de agencia tiene banner_home, proximos_viajes, banner_destacado y destinos_destacados. No contiene identidad pública de agencia: la vista utiliza el título genérico Agencia de viajes cuando ese campo no está disponible. La identidad definitiva se abordará al trabajar ese Home; no se deduce de los IDs de muestra.

La compra, el checkout y los dominios propios quedan para las siguientes etapas. Ningún botón de esta maqueta crea reservas ni confirma pagos.

## Verificación

- php vendor/bin/phpunit --filter "HomeTurismoTest|ExampleTest" --do-not-cache-result
- node tests/Frontend/home-turismo.cjs
- npm run build

Las pruebas del Home general bloquean solicitudes HTTP inesperadas y verifican que no se consume la API. Las de agencia simulan el contrato actual, sin datos de producción. La revisión en Chrome comprueba escritorio, móvil, ausencia de desbordamiento, imágenes, filtro y navegación Livewire.

Fotografías y fuentes: [Créditos](creditos.md).

Actualización: el Home general presenta un hero editorial con fotografías separadas, búsqueda por texto y selección de categoría. Las siete categorías son Playa, Montaña, Cultural, Gastronómico, De negocios, Deportivo y Urbano. El carrusel de próximas programaciones sustituye las tarjetas estáticas de destinos: ocho salidas de muestra con fecha, duración, agencia, precio por paquete y personas incluidas. Ambos carruseles muestran cuatro elementos en escritorio, dos en tablet y uno con avance parcial en móvil. Los filtros se combinan localmente; no se añadió una API ni una reserva real.
