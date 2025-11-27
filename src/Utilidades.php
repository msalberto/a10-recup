<?php

namespace Proyecto;

use Carbon\Carbon;

class Utilidades
{
    public static function obtenerMensaje()
    {
        $json = file_get_contents(__DIR__ . '/../data/mensaje.json');
        $data = json_decode($json, true);

        return $data['mensaje'] ?? "Mensaje no encontrado";
    }

    public static function fechaActual()
    {
        return Carbon::now()->format('d-m-Y H:i:s');
    }
}
