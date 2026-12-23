<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Snacks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Exam Snacks</h1>

    <form action="submit.php" method="post">
        <label for="snackName">Snack Name:</label>
        <input type="text" id="snackName" name="snackName" required>
        <br>
        <label for="price">Price:</label>
        <input type="number" id="price" name="price" required step="0.01">
        <br>
        <button type="submit">Add Snack</button>
    </form>

    <div id="snack-list">
        <?php
        require __DIR__ . '/connect.php';
        require __DIR__ . '/display.php';
        ?>
    </div>

</body>
</html>