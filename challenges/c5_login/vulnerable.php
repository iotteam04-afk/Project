<?php

function c5_member_login(PDO $conn,string $email,string $password): ? array
{
    $sql="SELECT id,username,passwword FROM data WHEE email= '" . $email ."'";

    try{
        $row=$conn->query($sql)->fetch(PDO::FETCH_ASSOC);
    }catch(PDOException $e){
        return null;
    }
    if($row && password_verify($password,$row['password'])){
        return ['id'=>$row['id'],'username'=>$row['username']];
    }
    return null;
}