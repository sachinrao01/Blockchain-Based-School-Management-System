<?php
include('config.php');
$response = "";

if (isset($_POST['subjectId'])) {
    $subID = $_POST['subjectId'];

    // Use prepared statement to delete subject
    $sql = "DELETE FROM `subjects` WHERE `subject_id` = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $subID);

    if (mysqli_stmt_execute($stmt)) {
// blockchain log for DB write
include_once __DIR__ . '/../../blockchain.php';
$bc = new Blockchain();
$bc->new_transaction("DBWrite", $_SESSION['username'] ?? '', "Prepared statement executed");
$bc->new_block(3002);

        $response = "success";
    } else {
        $response = "Unable to delete subject";
    }

} else {
    $response = 'Something went wrong!';
}

echo $response;
?>
