<?php
//Extract and safely display posted values
$name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : 'N/A';
$email  = isset($_POST['email'])  ? htmlspecialchars($_POST['email'])  : 'N/A';
$guests = isset($_POST['guests']) ? (int)$_POST['guests']            : 0;
$date   = isset($_POST['date'])   ? htmlspecialchars($_POST['date'])   : 'N/A';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <h1>Rohirrim Tour Booking Confirmation</h1>
    <p><strong>Name:</strong> <?= $name ?></p>
    <p><strong>E-mail:</strong> <?= $email ?></p>
    <p><strong>Guests:</strong> <?= $guests ?></p>
    <p><strong>Date:</strong> <?= $date ?></p>
</body>
</html>