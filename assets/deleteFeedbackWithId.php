<?php
include("config.php");
$response = array();

if (isset($_POST["feedbackid"])) {
    $feedbackid = (int) $_POST["feedbackid"];

    $sql = "DELETE FROM `feedback` WHERE `feedback`.`s_no` = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $feedbackid);
    if(mysqli_stmt_execute($stmt)){
// blockchain log for DB write
include_once __DIR__ . '/../../blockchain.php';
$bc = new Blockchain();
$bc->new_transaction("DBWrite", $_SESSION['username'] ?? '', "Prepared statement executed");
$bc->new_block(3002);

        $response['status'] = "success";
        $response['message'] = "Feedback deleted successfully!";
    }else{
        $response['status'] = "error";
        $response['message'] = "Unable to delete feedback!";
    }
} else {
    $response['status'] = "success";
    $response['message'] = "Invalid request!";
}

echo json_encode($response);

