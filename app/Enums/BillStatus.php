<?php

namespace App\Enums;

enum BillStatus: string
{
    case Draft = 'Draft'; // Borrador: factura creada pero no enviada
    case Submitted = 'Submitted'; // Enviada para revisión/aprobación
    case Approved = 'Approved'; // Aprobada por finanzas
    case Paid = 'Paid'; // Pagada completamente
    case Cancelled = 'Cancelled'; // Anulada / cancelada
}
