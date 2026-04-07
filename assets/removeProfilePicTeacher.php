<?php
    include("config.php");
    session_start();
    $response = "";

    if(isset($_SESSION['uid'])){
        $id = $_SESSION['uid'];
        $defaultImage = "1701517055user.png";

        $query = "UPDATE `teachers` SET `image` = ? WHERE `teachers`.`id` = ?;";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $defaultImage, $id);

        if(mysqli_stmt_execute($stmt)){
// blockchain log for DB write
include_once __DIR__ . '/../../blockchain.php';
$bc = new Blockchain();
$bc->new_transaction("DBWrite", $_SESSION['username'] ?? '', "Prepared statement executed");
$bc->new_block(3002);

            $response = "success";
        }else{
            $response = "Something went wrong!";
        }

    }else{
        $response = "Something went wrong!";
    }

echo  $response;

?>