<?php

namespace App\Enums;

enum CartStatus: string
{
    case Draft = 'Draft'; // Carrito iniciado
    case Active = 'Active'; // Activo con items
    case Completed = 'Completed'; // Compra completada
    case Abandoned = 'Abandoned'; // Carrito abandonado
    case Cancelled = 'Cancelled'; // Carrito cancelado
}
