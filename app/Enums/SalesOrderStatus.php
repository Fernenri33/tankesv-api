<?php

namespace App\Enums;

enum SalesOrderStatus: string
{
    case Draft = 'Draft'; // Orden en creación (se puede editar)
    case Confirmed = 'Confirmed'; // Orden confirmada y lista para procesar
    case Packed = 'Packed'; // Productos empacados
    case Shipped = 'Shipped'; // Enviada al cliente
    case Delivered = 'Delivered'; // Entregada al cliente
    case Cancelled = 'Cancelled'; // Orden cancelada
    case Closed = 'Closed'; // Proceso finalizado
}
