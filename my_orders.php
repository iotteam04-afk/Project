<?php
session_start();
require_once __DIR__ . '/config.php';

if(!isset($_SESSION['user_id'])){
    header('Location:member_login.php');
    exit;
}
$user_id=$_SESSION['user_id'];
$stmt=$conn->prepare("SELECT id,total_products,total_price,payment_status FROM `order` WHERE user_id=? ORDER BY id DESC");
$stmt->execute([$user_id]);
$orders=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <link rel="stylesheet" href="css/home.css">
    <style>
        #header{top:0; left:0;}
        body{padding-top:110px;}
    </style>
</head>
<body>
<?php include 'header/header.php'; ?>

<main style="max-width:900px;margin:0 auto 40px;padding:0 20px;">
    <h1>My Orders</h1>
    <?php if(!$orders): ?>
        <p>You have no orders yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="10" cellspacing="0" style="width:100%;border-collapse:collapse;">
            <tr><th>Order</th><th>Items</th><th>Total</th><th>Status</th></tr>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><a href="order.php?id=<?= e($o['id']) ?>">#<?= e($o['id']) ?></a></td>
                    <td><?= e($o['total_products']) ?></td>
                    <td>&#8377;<?= e($o['total_price'])?></td>
                    <td><?= e($o['payment_status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</main>
</body>
</html>
