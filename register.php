<?php
session_start();
include 'connection.php';

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $national_id = trim($_POST['national_id']);
    $role = isset($_POST['role']) ? $_POST['role'] : 'client'; // Optional role selection

    if (empty($name) || empty($email) || empty($password) || empty($national_id)) {
        header("Location: register_form.php?error=All fields are required");
        exit();
    }

    // Check if email already exists
    $stmt = $con->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        header("Location: register_form.php?error=Email already registered");
        exit();
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $con->prepare("INSERT INTO users (name, email, password, national_id, role) 
                           VALUES (:name, :email, :password, :national_id, :role)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashedPassword);
    $stmt->bindParam(':national_id', $national_id);
    $stmt->bindParam(':role', $role);
    $stmt->execute();

    header("Location: login_form.php?success=Account created successfully! Please log in.");
    exit();
}
?>
