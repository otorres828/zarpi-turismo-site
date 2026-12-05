# Políticas de la empresa

Clase: App\Livewire\PoliticasEmpresa.
Vista: livewire.politicas-empresa.
Ruta pública: /politicas/empresa/{empresa_id}, nombre politicas.empresa.
Layout: layouts.app.

mount consulta Empresa por el ID numérico recibido, seleccionando únicamente id, nombre y politicas. Una empresa inexistente responde 404. Conserva nombre y políticas como propiedades Locked; render devuelve solo la vista.

La página muestra el nombre y las políticas de embarque y desembarque guardadas por la empresa. Mantiene títulos, listas, enlaces HTTP/HTTPS y tablas; elimina scripts, controles, contenido activo y atributos no permitidos antes de imprimir HTML. Sin políticas muestra un mensaje informativo.

El modal del viaje abre esta página en una pestaña nueva usando cotizar.empresa.id. No necesita cotizar.link_politicas ni contenido de políticas en la cotización, ni requiere autenticación.

Pruebas: página pública, contenido formateado, empresa inexistente, ID no numérico, estado vacío y limpieza de HTML activo.
