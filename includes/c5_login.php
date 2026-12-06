<?php

function c5_member_login(PDO $conn, string $email, string $password): ?array
{
    $stmt=$conn->prepare("SELECT id,username,password FROM data WHERE email=?");
    $stmt->execute([$email]);
    $row=$stmt->fetch(PDO::FETCH_ASSOC);
    
    if($row && password_verify($password,$row['password'])){
        return ['id'=>$row['id'],'username'=>$row['username']];
    }
    return null;
}