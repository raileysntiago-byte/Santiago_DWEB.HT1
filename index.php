<?php
$username = 'Shawn';
$pagbati = 'Hello, ' . $username . '!';

$offer = array('Cotton T-Shirt', 5, 10, 8);

$reg_price = $offer[1] * $offer[2];
$usual_price = $reg_price;
$offer_price = $offer[1] * $offer[3];
$saving = $usual_price - $offer_price;
$casual_price = $usual_price;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N Style Clothing - Home</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php require 'includes/header.php'; ?>

    <main>
        <div class="saving-circle">Save $<?= $saving ?></div>
        <h2>FRESH STYLES IN TOWN!</h2>
        <p><?= $pagbati ?></p>
        <p>Buy <?= $offer[1] ?> packs of <?= $offer[0] ?> for $<?= $offer_price ?></p>
        <p>(usual price: $<?= $casual_price ?>)</p>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
