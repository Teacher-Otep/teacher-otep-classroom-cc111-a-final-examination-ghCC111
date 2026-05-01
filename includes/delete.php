<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: ../public/index.php?status=deleted");
        exit();

    } catch (PDOException $e) {
        echo "Delete failed: " . $e->getMessage();
    }
}
?>