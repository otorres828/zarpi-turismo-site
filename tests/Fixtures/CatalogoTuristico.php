<?php

namespace Tests\Fixtures;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

trait CatalogoTuristico
{
    protected function prepararCatalogo(): void
    {
        $this->withoutVite();
        $this->travelTo(Carbon::parse('2027-01-01 10:00', 'America/Caracas'));
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:',
            'catalogo.conexion' => null, 'catalogo.media_url' => 'https://fotos.example.test']);
        DB::purge('sqlite');
        Http::preventStrayRequests();
        // Esquema de lectura reducido del CRM, exclusivamente en SQLite de pruebas.
        DB::unprepared(<<<'SQL'
            CREATE TABLE agencias (id INTEGER PRIMARY KEY, nombre TEXT, logo TEXT, telefono_publico TEXT, politicas TEXT, estatus INTEGER DEFAULT 1, bloqueada_por_cobranza_at TEXT);
            CREATE TABLE destinos (id INTEGER PRIMARY KEY, agencia_id INTEGER, nombre TEXT, estado TEXT, estatus INTEGER DEFAULT 1, foto_1 TEXT, foto_2 TEXT, foto_3 TEXT, foto_4 TEXT, foto_5 TEXT, foto_6 TEXT, foto_7 TEXT, foto_8 TEXT);
            CREATE TABLE paquete_categorias (id INTEGER PRIMARY KEY, nombre TEXT, slug TEXT);
            CREATE TABLE paquetes (id INTEGER PRIMARY KEY, agencia_id INTEGER, nombre TEXT, descripcion TEXT, personas_incluidas INTEGER, paquete_categoria_id INTEGER, dias INTEGER, noches INTEGER, estatus INTEGER DEFAULT 1, requisitos TEXT, recomendaciones TEXT, politicas TEXT, edad_minima_meses INTEGER, edad_maxima_meses INTEGER, permite_ninos INTEGER, permite_infantes INTEGER, permite_infante_gratis INTEGER, edad_maxima_infante_meses INTEGER, edad_maxima_nino_meses INTEGER, edad_maxima_gratis_meses INTEGER, max_infantes_gratis INTEGER, condiciones_infantes TEXT, extras_json TEXT, duracion_minutos INTEGER);
            CREATE TABLE programaciones (id INTEGER PRIMARY KEY, nombre TEXT, paquete_id INTEGER, destino_id INTEGER, salida_at TEXT, fin_at TEXT, estatus INTEGER DEFAULT 1, capacidad_personas INTEGER, instrucciones TEXT, encuentro_json TEXT);
            CREATE TABLE programacion_paquetes (id INTEGER PRIMARY KEY, programacion_id INTEGER, paquete_id INTEGER, estatus INTEGER DEFAULT 1, habilitar_ventas INTEGER NOT NULL DEFAULT 1, precio NUMERIC, minimo_reserva NUMERIC, imagen TEXT, imagen_banner TEXT);
            CREATE TABLE paquete_servicios (id INTEGER PRIMARY KEY, paquete_id INTEGER, orden INTEGER, nombre TEXT);
            CREATE TABLE reservas (id INTEGER PRIMARY KEY, programacion_id INTEGER, estado_pago INTEGER, fecha_expiracion TEXT, cupos_retenidos INTEGER);
            CREATE TABLE banner_tops (agencia_id INTEGER, principal INTEGER, estatus INTEGER, titulo TEXT, subtitulo TEXT, imagen TEXT);
            CREATE TABLE banners_destacados (agencia_id INTEGER, principal INTEGER, estatus INTEGER, titulo TEXT, titulo_resaltado TEXT, color_titulo_resaltado TEXT, subtitulo TEXT, precio NUMERIC, titulo_boton TEXT, link TEXT, programacion_paquete_id INTEGER, imagen TEXT);
            CREATE TABLE valoraciones (programacion_id INTEGER, puntuacion INTEGER);
            INSERT INTO agencias (id,nombre,logo,politicas) VALUES (2,'BeachCamp','logo.webp','Condiciones de la agencia');
            INSERT INTO destinos (id,agencia_id,nombre,estado,foto_1,foto_2) VALUES (9,2,'Mochima','Sucre','card.jpg','banner.jpg');
            INSERT INTO paquete_categorias VALUES (1,'Playa','playa'),(2,'Cultural','cultural');
            INSERT INTO paquetes (id,agencia_id,nombre,personas_incluidas,paquete_categoria_id,dias,noches) VALUES (4,2,'Individual',1,1,3,2),(5,2,'Pareja',2,2,3,2);
            INSERT INTO programaciones (id,nombre,paquete_id,destino_id,salida_at,fin_at,capacidad_personas) VALUES (7,'Mochima',4,9,'2027-01-03 08:30:00','2027-01-05 17:45:00',10);
            INSERT INTO programacion_paquetes (id,programacion_id,paquete_id,precio,imagen) VALUES (14,7,4,135,'individual.jpg'),(24,7,5,250,'pareja.jpg');
            INSERT INTO paquete_servicios VALUES (1,4,1,'Guía local');
            INSERT INTO banner_tops VALUES (2,1,1,'Escápate al mar','Vive Mochima','playa.webp');
            INSERT INTO valoraciones VALUES (7,5);
            SQL);
    }
}
