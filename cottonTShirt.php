<?php
$user = 'Shawn';
$greet = 'Hello!';

if ($user != '') {
    $greet = 'Welcome back, ' . $user . '!';
}

$product = 'Cotton T-Shirt';
$cost = 10;
$totals = array();

for ($counter = 1; $counter <= 15; $counter++) {
    $subtotal = $cost * $counter;
    $discount = ($subtotal / 100) * ($counter * 4);
    $totals[$counter] = $subtotal - $discount;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N Style Clothing - Product</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php require 'includes/header.php'; ?>

    <main>
        <p><?= $greet ?></p>
        <h2><?= strtoupper($product) ?> DISCOUNTS!</h2>

        <table>
            <tr>
                <th>PACKS</th>
                <th>PRICE</th>
            </tr>
            <?php foreach ($totals as $quantity => $price) { ?>
                <tr>
                    <td><?= $quantity ?> <?= $quantity == 1 ? 'pack' : 'packs' ?></td>
                    <td>$<?= number_format($price, 2) ?></td>
                </tr>
            <?php } ?>
        </table>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
