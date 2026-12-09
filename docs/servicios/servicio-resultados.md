# Consulta vigente de resultados

`Viajes\Resultados` utiliza `OfertaPublica::searchStore()` y `OfertaCardResource`. La consulta turística se ejecuta en la base del entorno, con el contexto de agencia que resolvió el middleware.

Los nombres exactos de propiedades, filtros y parámetros están en [Resultados](../logica/resultados.md). Las tarjetas llevan a la ruta única `programaciones.show`, seleccionando una oferta con `opcion`.

## ResultadosService conservado

[ResultadosService.php](../../app/Services/ResultadosService.php) todavía contiene `obtenerResultados($origen, $destino, $fecha)`, validación del contrato de terminales y una llamada HTTP a `/v1/resultados`. También genera enlaces a la ruta antigua `trip`, que ya no está registrada.

El componente de resultados actual no utiliza ese servicio. No debe presentarse como el origen de datos del catálogo turístico ni usarse sin adaptar sus contratos. No existen las antiguas pruebas `ResultadosApiTest` o `ResultsDatabaseTest` en la suite actual.
