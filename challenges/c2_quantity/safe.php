<?php
function c2_quantity(int $postedQty): ?int
{
    if ($postedQty < 1 || $postedQty > 99) {
        return null;
    }
    return $postedQty;
}
