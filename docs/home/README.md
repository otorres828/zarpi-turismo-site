# Home de Zarpi Travel — turismo

Las rutas `/` y `/home` renderizan `App\Livewire\Home` con `layouts.home`. El Home general usa contenido de muestra local y no consulta la API general del CRM ni su base de datos.

## Secciones

1. [Header y navegación móvil](header.md).
2. [Hero y autocompletado](hero.md).
3. [Destinos](destinos.md).
4. [Categorías](categorias.md).
5. [Próximas programaciones](programaciones.md).
6. [Cómo elegir una experiencia](banner.md).
7. [Agencias](agencias.md).
8. [Footer](footer.md).

El Home general presenta el hero, el carrusel de destinos, los accesos a categorías y el carrusel de próximas programaciones, en ese orden. Los carruseles usan flechas laterales, teclado y gestos táctiles; la barra de desplazamiento visual queda oculta. Las tarjetas permiten cuatro elementos en escritorio, dos en tablet y una tarjeta con avance parcial en móvil.

La búsqueda del hero muestra hasta seis sugerencias de destinos, programaciones y agencias. Escribir no filtra ni oculta secciones. Elegir una sugerencia navega a su ancla o al Home de la agencia. Elegir una categoría abre su propia página de salidas y no altera el carrusel general.

## Agencia y API existente

`/agencias/{agencia_id}` permanece separado en `App\Livewire\Agencias\HomeAgencia` y consume exclusivamente `GET /api/v1/agencias/{id}/home` mediante `HomeService`. No se modificó el CRM ni se añadió `GET /api/v1/home`.

`CMS_URL` conserva la URL indicada por Oliver: `https://crm.zarpitravel.com/api/`. El contrato actual de agencia tiene `banner_home`, `proximos_viajes`, `banner_destacado` y `destinos_destacados`. No contiene identidad pública de agencia; se muestra el título genérico cuando falta.

Los destinos, categorías, agencias y programaciones del Home general siguen siendo datos de muestra definidos en `config/home-turismo.php`. Los identificadores de enlaces son de muestra; el sitio no confirma disponibilidad ni crea reservas.

## Verificación

- `php vendor/bin/phpunit --filter "HomeTurismoTest|ExampleTest" --do-not-cache-result`
- `node tests/Frontend/home-turismo.cjs`
- `npm run build`

Las pruebas del Home general bloquean solicitudes HTTP inesperadas. Las de agencia simulan el contrato actual sin datos de producción. La revisión visual cubre escritorio y móvil.

Fotografías y fuentes: [Créditos](creditos.md).
