# HomeService

HomeService consume únicamente el Home de agencia disponible en el CRM: GET {CMS_URL}/v1/agencias/{id}/home. No consulta un endpoint para el Home general mientras esté en maquetación.

La consulta usa HTTP JSON, conexión de cinco segundos y espera máxima de quince segundos. La respuesta debe contener las cuatro secciones del contrato actual; la identidad de la agencia no es obligatoria. Valida la estructura, normaliza URLs relativas de imágenes respecto al CRM y descarta esquemas activos.

HomeAgencia consulta en mount y al reintentar; render no realiza solicitudes. Los errores de conexión, servidor o estructura muestran un mensaje recuperable sin inventar paquetes. Una respuesta HTTP 404 del CRM se conserva como 404. El endpoint actual puede devolver el banner predeterminado sin indicar existencia de agencia: no se deduce una validación que el CRM no proporciona.

No se envía JWT ni se consulta la base de datos del CRM. Las pruebas utilizan Http::fake y bloquean solicitudes inesperadas.
