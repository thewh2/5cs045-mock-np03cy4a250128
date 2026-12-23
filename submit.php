<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        //prepare the SQL statement with placeholders for the values
        $stmt = $pdo->prepare("INSERT INTO exam_snacks (snackName, price) VALUES (:snackName, :price)");

        //bind the parameters to the prepared statement
        $stmt->bindParam(':snackName', $_POST['snackName']);
        $stmt->bindParam(':price', $_POST['price']);

        // Execute the prepared statement
        $stmt->execute();

        //redirect back to index.php
        header('Location: index.php');
        exit();
    } catch (PDOException $e) {
        //handle any errors that occur during the insert time
        error_log($e->getMessage());
        echo "Error adding snack: " . $e->getMessage();
    }
}