<?php 
    session_start();

    unset($_SESSION);
    // blockchain logout log
include_once __DIR__ . '/../../blockchain.php';
$bc = new Blockchain();
$bc->new_transaction("Logout", $_SESSION['username'] ?? '', "User logged out");
$bc->new_block(1002);
session_destroy();

    $response = array('status' => 'success',
                     'message' => 'Logout successful');
    echo json_encode($response);

?>
