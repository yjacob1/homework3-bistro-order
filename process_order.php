<?php
require "./order_functions.php";
$orderSummary = order();
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Bistro Order Receipt</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <div class="page">
      <header>
         <h1>Order Receipt</h1>
         <p class="subtitle">Thanks for your order.</p>
      </header>

      <div class="receipt-card"><?= $orderSummary; ?></div>

      <div class="insight-card">
         <h3>Order feedback</h3>
         <p><?= htmlspecialchars(completionMessage()); ?></p>
         <p class="insight-note"><?= htmlspecialchars(pairingSuggestion()); ?></p>
      </div>

      <div class="insight-card pricing-grid">
         <div>
            <h3>Estimated total</h3>
            <p class="price-figure"><?= htmlspecialchars(formattedTotal()); ?></p>
         </div>
         <div>
            <h3>Order profile</h3>
            <p><?= htmlspecialchars(orderProfile()); ?></p>
         </div>
         <p class="insight-note full-width-note"><?= htmlspecialchars(pricingNote()); ?></p>
      </div>

      <div class="form-actions">
         <a href="index.php" class="link-button primary">Order Again</a>
         <a href="forget_order.php" class="link-button">Forget Order</a>
      </div>
   </div>
</body>
</html>
