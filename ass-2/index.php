<?php
$freePrice = 0;
$proPrice = 22;
$premiumPrice = 32;

$proText = ($proPrice <= 30 && $proPrice > 20) ? "Pro" : "";
$premiumText = ($premiumPrice > 30) ? "Premium" : "";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pricing Plans</title>
</head>

<body>
    <div class="plans">
        <div class="plan">
            <p class="title">Free</p>
            <p class="price"><?= $freePrice === 0 ? "Free" : "$" . $freePrice; ?></p>
            <ul class="features">
                <li>Easy to use</li>
                <li>Use 30 days without charge</li>
                <li>1 Free Email</li>
                <li>Free trial</li>
            </ul>
            <button>Free trial</button>
        </div>

        <div class="plan">
            <p class="title"><?= $proText ?: "Pro" ?></p>
            <p class="price"><?= $proPrice === 0 ? "Free" : "$" . $proPrice; ?> / month</p>
            <ul class="features">
                <li>All Free features</li>
                <li>Priority support</li>
                <li>Unlimited Emails</li>
                <li>Custom domain</li>
            </ul>
            <button>Buy this</button>
        </div>

        <div class="plan">
            <p class="title"><?= $premiumText ?: "Premium" ?></p>
            <p class="price"><?= $premiumPrice === 0 ? "Free" : "$" . $premiumPrice; ?> / month</p>
            <ul class="features">
                <li>All Pro features</li>
                <li>Dedicated account manager</li>
                <li>Custom integrations</li>
                <li>24/7 Support</li>
            </ul>
            <button>Buy this</button>
        </div>
    </div>
</body>

</html>
