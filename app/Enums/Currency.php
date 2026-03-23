<?php

namespace App\Enums;

enum Currency: string
{
    case USD = 'USD'; // Dólar estadounidense
    case MXN = 'MXN'; // Peso mexicano
    case COP = 'COP'; // Peso colombiano
    case PEN = 'PEN'; // Sol peruano
    case CLP = 'CLP'; // Peso chileno
    case ARS = 'ARS'; // Peso argentino
}
