<?php
session_start();
include "db.php";

if (!isset($_SESSION["uid"])) {
    header('Location: index.php');
    exit;
}

$user_id = intval($_SESSION["uid"]);

$f_name = mysqli_real_escape_string($con, $_POST["firstname"] ?? '');
$email = mysqli_real_escape_string($con, $_POST['email'] ?? '');
$address = mysqli_real_escape_string($con, $_POST['address'] ?? '');
$city = mysqli_real_escape_string($con, $_POST['city'] ?? '');
$state = mysqli_real_escape_string($con, $_POST['state'] ?? '');
$zip = mysqli_real_escape_string($con, $_POST['zip'] ?? '');
$cardname = mysqli_real_escape_string($con, $_POST['cardname'] ?? '');
$cardnumber = mysqli_real_escape_string($con, $_POST['cardNumber'] ?? '');
$expdate = mysqli_real_escape_string($con, $_POST['expdate'] ?? '');
$cvv = mysqli_real_escape_string($con, $_POST['cvv'] ?? '');
$total_count = intval($_POST['total_count'] ?? 0);
$prod_total = mysqli_real_escape_string($con, $_POST['total_price'] ?? '0');
    

if ($total_count < 1) {
    header('Location: cart.php');
    exit;
}

$sql0 = "SELECT MAX(order_id) AS max_val FROM `orders_info`";
$runquery1 = mysqli_query($con, $sql0) or die(mysqli_error($con));
$row = mysqli_fetch_assoc($runquery1);
$order_id = intval($row['max_val']) + 1;
if ($order_id < 1) {
    $order_id = 1;
}

$sql = "INSERT INTO `orders_info` 
    (`order_id`,`user_id`,`f_name`, `email`,`address`, `city`, `state`, `zip`, `cardname`,`cardnumber`,`expdate`,`prod_count`,`total_amt`,`cvv`) 
    VALUES ($order_id, '$user_id', '$f_name', '$email', '$address', '$city', '$state', '$zip', '$cardname', '$cardnumber', '$expdate', '$total_count', '$prod_total', '$cvv')";

if (!mysqli_query($con, $sql)) {
    die(mysqli_error($con));
}

for ($i = 1; $i <= $total_count; $i++) {
    $prod_id = intval($_POST['prod_id_' . $i] ?? 0);
    $prod_price = floatval($_POST['prod_price_' . $i] ?? 0);
    $prod_qty = intval($_POST['prod_qty_' . $i] ?? 0);
    $sub_total = $prod_price * $prod_qty;

    $sql1 = "INSERT INTO `order_products` (`order_pro_id`,`order_id`,`product_id`,`qty`,`amt`) VALUES (NULL, '$order_id', '$prod_id', '$prod_qty', '$sub_total')";
    if (!mysqli_query($con, $sql1)) {
        die(mysqli_error($con));
    }
}

$del_sql = "DELETE FROM cart WHERE user_id = $user_id";
if (!mysqli_query($con, $del_sql)) {
    die(mysqli_error($con));
}

header('Location: store.php');
exit;
?>
	




?>