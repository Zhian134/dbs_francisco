<?php

class database{
    function opencon() : PDO{
        return new PDO("mysql:host=localhost;
        dbname=francisco_lms",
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

function insertBorrowers($firstname, $lastname, $email, $phone_number, $member_since, $is_active){
    $con = $this->opencon();
try{
    $con->beginTransaction();
    $statement = $con->prepare("INSERT INTO Borrowers(borrower_firstname, borrower_lastname, borrower_email, borrower_phone_number, borrower_member_since, is_active) VALUES (?,?,?,?,?,?)");
    $statement->execute([$firstname, $lastname, $email, $phone_number, $member_since, $is_active]);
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

function insertBorrowerUsers($user_id, $borrower_id){

    $con = $this->opencon();
    try{
        $con->beginTransaction();
        $statement = $con->prepare("INSERT INTO BorrowerUser(user_id, borrower_id) VALUES (?,?)");
        $statement->execute([$user_id, $borrower_id]);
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