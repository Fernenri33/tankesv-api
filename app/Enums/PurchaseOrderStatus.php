<?php

namespace App\Enums;

enum PurchaseOrderStatus: string
{
    case Draft = 'Draft'; // Orden de compra en borrador
    case Approved = 'Approved'; // Aprobada internamente
    case Sent = 'Sent'; // Enviada al proveedor
    case Accepted = 'Accepted'; // Proveedor aceptó la orden
    case PartiallyReceived = 'PartiallyReceived'; // Recepción parcial de items
    case Received = 'Received'; // Recepción completa
    case Cancelled = 'Cancelled'; // Orden cancelada
    case Closed = 'Closed'; // Orden finalizada
}
