<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    case Draft = 'Draft'; // Borrador: factura generada pero no enviada
    case Sent = 'Sent'; // Factura enviada al cliente
    case Paid = 'Paid'; // Factura pagada
    case Overdue = 'Overdue'; // Vencida (fecha de pago superada)
    case Cancelled = 'Cancelled'; // Factura cancelada/anulada
}
