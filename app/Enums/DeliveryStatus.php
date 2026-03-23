<?php

namespace App\Enums;

enum DeliveryStatus: string
{
    case Pending = 'Pending'; // Pedido creado
    case Confirmed = 'Confirmed'; // Confirmado por tienda
    case Packed = 'Packed'; // Empacado
    case Dispatched = 'Dispatched'; // Enviado al courier
    case InTransit = 'InTransit'; // En tránsito
    case OutForDelivery = 'OutForDelivery'; // En reparto
    case Delivered = 'Delivered'; // Entregado con éxito
    case Failed = 'Failed'; // Intento de entrega fallido
    case Returned = 'Returned'; // Retornado/Devuelto
    case Cancelled = 'Cancelled'; // Pedido cancelado
}