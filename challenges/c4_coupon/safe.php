<?php 

function c4_check_coupon(PDO $conn, string $code, int $user_id): ?array
{
    $stmt = $conn->prepare('SELECT id,amount FROM `coupons` WHERE code = ? FOR UPDATE');
    $stmt->execute([$code]);
    $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$coupon) {
        return null;
    }


    $stmt = $conn->prepare('SELECT COUNT(*) FROM coupon_uses WHERE coupon_id = ? AND user_id = ?');
    $stmt->execute([$coupon['id'], $user_id]);
    if ($stmt->fetchColumn() > 0) {
        return null;
    }

    return ['id' =>(int)$coupon['id'], 'amount' => (int)$coupon['amount'],'reused'=>false];
}