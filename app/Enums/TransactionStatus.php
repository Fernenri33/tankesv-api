<?php

namespace App\Enums;

enum TransactionStatus: string
{
    case Draft = 'Draft'; // Transacción en construcción
    case Approved = 'Approved'; // Revisión/aprobación interna completada
    case Sent = 'Sent'; // Orden enviada al proveedor/cliente
    case Accepted = 'Accepted'; // Aceptada por contraparte
    case InProgress = 'InProgress'; // Proceso en curso
    case PartiallyReceived = 'PartiallyReceived'; // Recepción parcial
    case Received = 'Received'; // Recepción completa
    case Cancelled = 'Cancelled'; // Transacción cancelada
    case Closed = 'Closed'; // Transacción finalizada
}