# Hero y autocompletado

`home.hero` conserva la estructura de presentación del proyecto de referencia y utiliza imágenes turísticas. El Home general presenta un hero editorial con Canaima y una vista de Mochima.

El formulario usa Alpine y el componente compartido `home.filtro-script`. Al escribir, propone hasta seis coincidencias de destinos, próximas salidas y agencias. No filtra ni oculta tarjetas del Home. Las sugerencias enlazan a la tarjeta correspondiente o al Home de la agencia. La búsqueda utiliza los datos locales de muestra y no consulta la API.

En el Home de agencia se reutiliza la presentación con su banner de API y la búsqueda existente por paquete o programación.
