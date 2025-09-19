<?php
function saveContactMessage($name, $email, $message)
{
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=website;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("INSERT INTO inquiry (name, email, message, created_at) 
                       VALUES (:name, :email, :message, :created_at)");
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':message' => $message,
            ':created_at' => date("F j, Y"),
        ]);

        return true;
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}
