<?php

function c3_load_order(PDO $conn, int $orderId, int $userId): ?array
{
    $stmt=$conn->prepare("SELECT * FROM `order` WHERE id=? AND user_id=?");
    $stmt->execute([$orderId,$userId]);
    $order=$stmt->fetch(PDO::FETCH_ASSOC);
    return $order ?: null;
}