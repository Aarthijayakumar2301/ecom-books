<?php
session_start();

// Optional: Redirect if not logged in
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

include('inc/header.php');

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<div class="cart-page" style="padding: 20px;">
  <h2>Your Cart</h2>

  <?php if (empty($cart)): ?>
    <p>Your cart is empty. <a href="catalog.php">Start shopping</a></p>
  <?php else: ?>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
      <thead style="background-color: #f4f4f4;">
        <tr>
          <th>Title</th>
          <th>Price</th>
          <th>Qty</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cart as $item): 
          $subtotal = $item['qty'] * $item['price'];
          $total += $subtotal;
        ?>
        <tr>
          <td><?= htmlspecialchars($item['title']) ?></td>
          <td>₹<?= number_format($item['price'], 2) ?></td>
          <td><?= $item['qty'] ?></td>
          <td>₹<?= number_format($subtotal, 2) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div style="margin-top: 20px; text-align: right;">
      <strong style="font-size: 1.2em;">Total: ₹<?= number_format($total, 2) ?></strong>
    </div>

    <div style="text-align: right; margin-top: 10px;">
      <button onclick="alert('Checkout functionality not implemented yet')" style="padding: 10px 20px;">Checkout</button>
    </div>
  <?php endif; ?>
</div>

<?php include('inc/footer.php'); ?>
