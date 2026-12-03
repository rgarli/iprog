<?php
/*
 * Actividad RA2 · Informe de copias de seguridad nocturnas
 * Alumno/a:
 */
header("Content-Type: text/plain; charset=utf-8");

// ---- Constantes ----
define("LIMITE_RAPIDA", 30);                // minutos: por debajo, la copia es rápida
define("LIMITE_LENTA", 90);                 // minutos: desde aquí, la copia es lenta
define("SERVIDOR_PRUEBAS", "dns01");        // equipo de pruebas: no cuenta en el informe
define("PARAR_SI_FALLA_COMPLETA", true);    // modo urgente

// ---- Datos: resultado de las copias de seguridad de esta noche ----
// duracion en minutos, tamano en GB
$copias = [
    ["servidor" => "web01",    "tipo" => "incremental", "duracion" => 12,  "tamano" => 4,   "estado" => "ok"],
    ["servidor" => "db01",     "tipo" => "completa",    "duracion" => 95,  "tamano" => 120, "estado" => "ok"],
    ["servidor" => "mail01",   "tipo" => "incremental", "duracion" => 25,  "tamano" => 9,   "estado" => "aviso"],
    ["servidor" => "fs01",     "tipo" => "completa",    "duracion" => 140, "tamano" => 310, "estado" => "error"],
    ["servidor" => "web02",    "tipo" => "incremental", "duracion" => 30,  "tamano" => 5,   "estado" => "ok"],
    ["servidor" => "dns01",    "tipo" => "incremental", "duracion" => 3,   "tamano" => 1,   "estado" => "ok"],
    ["servidor" => "db02",     "tipo" => "diferencial", "duracion" => 60,  "tamano" => 45,  "estado" => "aviso"],
    ["servidor" => "backup01", "tipo" => "completa",    "duracion" => 90,  "tamano" => 200, "estado" => "ok"],
    ["servidor" => "vpn01",    "tipo" => "incremental", "duracion" => 0,   "tamano" => 0,   "estado" => "error"],
    ["servidor" => "print01",  "tipo" => "diferencial", "duracion" => 18,  "tamano" => 2,   "estado" => "ok"],
];
$criticos = ["db01", "fs01", "mail01"];   // servidores críticos

// ---- Tu código a partir de aquí ----
