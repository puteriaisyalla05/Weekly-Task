<?php
include "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $task_id = mysqli_real_escape_string($conn, $_POST['id']);
    
    $q = "UPDATE tasks SET is_done = 1 - is_done WHERE id = '$task_id'";
    
    if (mysqli_query($conn, $q)) {
        http_response_code(200);
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}

exit();
?>