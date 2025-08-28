<?php
session_start();
include('inc/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int) $_POST['id'];
  $title = $_POST['title'];
  $price = (float) $_POST['price'];

  if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
  }

  $exists = false;
  foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $id) {
      $item['qty'] += 1;
      $exists = true;
      break;
    }
  }

  if (!$exists) {
    $_SESSION['cart'][] = [
      'id' => $id,
      'title' => $title,
      'price' => $price,
      'qty' => 1
    ];
  }

  echo json_encode(['status' => 'success']);
  exit;
}
