<?php
require 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!empty($name) && !empty($email) && !empty($message)) {
        if (saveContactMessage($name, $email, $message)) {
            header("Location: index.php?success=1");
            exit;
        } else {
            header("Location: index.php?error=1");
            exit;
        }
    } else {
        echo "<p style='color:orange;'>⚠️ All fields are required.</p>";
    }
}
