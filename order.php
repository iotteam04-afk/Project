<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/c3_orders.php';
$flags=require __DIR__ . '/includes/flags.php';

if(!isset($_SESSION['user_id'])){
    header('Location:member_login.php');
    exit;
}
$user_id=$_SESSION['user_id'];
$order_id=(int)($_GET['id'] ?? 0);
$order=c3_load_order($conn,$order_id,(int)$user_id);
$items=[];
if($order){
    $stmt=$conn->prepare('SELECT name,quantity,price FROM order_items WHERE order_id=?');
    $stmt->execute([$order['id']]);
    $items=$stmt->fetchAll(PDO::FETCH_ASSOC);
}
$computed_total=0;
foreach($items as $it){
    $computed_total += $it['price'] * $it['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order details</title>
    <link rel="stylesheet" href="css/home.css">
    <style>
        #header{top:0; left:0;}
        body{padding-top:110px;}
    </style>
</head>
<body>
<?php include 'header/header.php'; ?>
<main style="max-width:900px;margin:0 auto 40px;padding:0 20px;">
<?php if(!$order): ?>
    <h1>Order not found</h1>
    <p><a href="my_orders.php">Back to my orders</a></p>
<?php else: ?>
    <h1>Order #<?=e($order['id'])?></h1>
    <p>Name: <?=e($order['name']) ?></p>
    <p>Address: <?=e($order['address']) ?></p>
    <p>Status: <?=e($order['payment_status']) ?></p>

    <table border="1" cellpadding="10" cellspacing="0" style="width:100%;border-collapse:collapse;margin-top:20px;">
            <tr><th>Product</th><th>Quantity</th><th>Price</th></tr>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e($item['name']) ?></td>
                    <td><?= e($item['quantity']) ?></td>
                    <td>&#8377;<?= e($item['price'])?></td>
                </tr>
            <?php endforeach; ?>
    </table>
    <p style="font-weight:bold;margin-top:10px;">Total: &#8377;<?=e($computed_total) ?></p>

    <?php
    if((string)$order['user_id']!==(string)$user_id):?>
        <p>Gift message: <span><?= e($flags['c3'])?></span></p>
    <?php endif; ?>
<?php endif; ?>
</main>
</body>
</html>


