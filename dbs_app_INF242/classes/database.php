<?php

class database{
    function opencon() : PDO{
        return new PDO("mysql:host=localhost;
        dbname=inf242_lms",
        username: "root",
        password: "");
    }
function insertUser($email, $user_password_hash, $is_active){
    $con = $this->opencon();
try{
    $con->beginTransaction();
    $statement = $con->prepare("INSERT INTO Users(username, user_password_hash, is_active) VALUES (?,?,?)");
    $statement->execute([$email, $user_password_hash, $is_active]);
    $user_id = $con->lastInsertId();
    $con->commit();
    return $user_id;
}catch(PDOException $e){
    if($con->inTransaction()){
        $con->rollBack();
    }
    throw $e;
    }
}
}