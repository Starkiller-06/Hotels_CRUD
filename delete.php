<?php

include('db_info.php');

try {
    $conn = new PDO(CONNECTION_STR, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo("Error connecting to database: " . $e->getMessage());
}

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $query = $conn->prepare(
            "delete from movies
                where id = :id;"
        );
        $query->bindParam(':id', $id);
        $query->execute();

        header("Location: index.php"); exit();
    } catch (PDOException $e) {
        echo("Error deleting movie: " . $e->getMessage());
    }
}
?>



