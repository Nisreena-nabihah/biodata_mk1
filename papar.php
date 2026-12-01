<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Borang Biodata Pelajar</h2>

    Name:
    <?php echo $_SESSION['name']; ?><br><br>
    Matric Number:
    <?php echo $_SESSION['matric_number']; ?><br><br>
    Program:
    <?php echo $_SESSION['program']; ?><br><br>
    Age:
    <?php echo $_SESSION['age']; ?><br><br>
</body>
</html>