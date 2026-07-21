<?php
include 'session.php';
include 'conn.php';

header('Content-Type: application/json');

if(isset($_POST['id']) && is_numeric($_POST['id'])) {
    $query_id = mysqli_real_escape_string($conn, $_POST['id']);
    $sql = "UPDATE contact_query SET query_status = 1 WHERE query_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $query_id);
        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                echo json_encode(array("status" => "success"));
            } else {
                echo json_encode(array("status" => "error", "message" => "No rows updated"));
            }
        } else {
            echo json_encode(array("status" => "error", "message" => "Execution failed"));
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(array("status" => "error", "message" => "Prepare failed"));
    }
} else {
    echo json_encode(array("status" => "error", "message" => "Invalid input"));
}

mysqli_close($conn);
?>