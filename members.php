<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt = $pdo->prepare("INSERT INTO members (firstName, lastName, email, phone) VALUES (?, ?, ?, ?)");
    $stmt->execute([$firstName, $lastName, $email, $phone]);
    header('Location: index.php');
}
?>