<?php
session_start();
include '../conn_db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        
        $_SESSION['full_name'] = $user['full_name'];  // <– ADD THIS

        if ($user['role'] == 1) {
            header("Location: ../admin_related_(UI)/Dashboard.php");
        } else {
            header("Location: ../user_related_(UI)/welcome.php");
        }
        exit;
    } else {
        echo "Wrong password!";
    }
} else {
    echo "User not found!";
}

$stmt->close();
$conn->close();
?>
