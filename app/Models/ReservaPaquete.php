<?php

namespace App\Models;

class ReservaPaquete extends ModelHelper
{
    protected $table = 'reserva_paquetes';

    public function getTotalAttribute(): string
    {
        return bcadd(bcsub($this->precio, $this->descuento, 2), $this->tasa_servicio, 2);
    }
}
