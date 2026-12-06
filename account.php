<?php
session_start();
require_once __DIR__ . '/config.php';


if(!isset($_SESSION['user_id'])){
    header('Location:member_login.php');
    exit;
}
$user_id=$_SESSION['user_id'];

$stmt=$conn->prepare('SELECT username,email,note FROM data WHERE id=?');
$stmt->execute([$user_id]);
$account=$stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account</title>
    <link rel="stylesheet" href="css/home.css">
    <style>
        #header{top:0; left:0;}
        body{padding-top:110px;}
    </style>
</head>
<body>
<?php include 'header/header.php'; ?>
<main style="max-width:700px;margin:0 auto 40px;padding:0 20px;">
    <h1>My Account</h1>

    <?php if(!$account): ?>
        <p>Account not found.</p>
    <?php else: ?>
        <p>Username:<span><?=e($account['username']) ?></span></p>
        <p>Email: <span><?=e($account['email']) ?></span></p>
        <p>Note: <span><?=e($account['note']) ?></span></p>
    <?php endif; ?>
    <p><a href="home.php">Back to home</a></p>
</main>
</body>
</html>


