<?php
session_start();
include 'connection.php';

if (isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate inputs
    if (empty($email) || empty($password)) {
        header("Location: index.php?error=Please enter email and password");
        exit();
    }

    try {
        // Get user by email
        $stmt = $con->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Store session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: ./admin/dashboard.php");
            } else {
                header("Location: ./client/dashboard.php");
            }
            exit();

        } else {
            header("Location: index.php?error=Invalid email or password");
            exit();
        }

    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        header("Location: index.php?error=Server error, try again later");
        exit();
    }
}
?>
