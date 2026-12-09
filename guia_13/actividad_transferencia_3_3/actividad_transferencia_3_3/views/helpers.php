<?php

declare(strict_types=1);

namespace Views;

/**
 * Función helper para escapar caracteres especiales HTML y prevenir ataques XSS.
 */
function e(?string $value): string
{
    if ($value === null) {
        return '';
    }
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
