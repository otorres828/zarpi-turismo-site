# Hero y búsqueda local

home.hero conserva la estructura de presentación del proyecto de referencia y utiliza una imagen de turismo sin autobuses. El Home general presenta Explora, Descubre, Vive Venezuela y una búsqueda por destino o agencia.

El formulario usa Alpine, x-model.debounce.200ms y el componente de script compartido home.filtro-script. Filtra únicamente los datos de la maqueta ya cargados, sin consultar la API. Enviar el formulario desplaza a Destinos; no genera una búsqueda de terminales o pasajes.

En un Home de agencia se reutiliza la presentación con su banner de API y filtro por paquete o programación.
