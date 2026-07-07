<?php
session_start();
include "db.php";

// Only admin can delete users
if(!isset($_SESSION['id']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        header("Location: admin.php");
        exit();
    }else{
        echo "Delete Failed!";
    }

    $stmt->close();
}else{
    header("Location: admin.php");
    exit();
}
?>