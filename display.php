<?php
require __DIR__ . '/connect.php';

//prepare the SQL statement to select all rows
$stmt = $pdo->query("SELECT snackID, snackName, price FROM exam_snacks");

//fetch all rows into an array
$snacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

//display each row as a card
foreach ($snacks as $snack) {
    echo '<div class="card">';
    echo 'Name: ' . htmlspecialchars($snack['snackName']) . '<br>';
    echo 'Price: ' . htmlspecialchars($snack['price']) . '<br>';
    echo '</div>';
}
?>