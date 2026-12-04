<?php
session_start();
include('../Assets/Connection/Connection.php');
include('Head.php');

$uid = $_SESSION['uid'];

// ✅ Fetch user details
$userQry = "SELECT * FROM tbl_user u 
            INNER JOIN tbl_place p ON u.place_id=p.place_id 
            INNER JOIN tbl_district d ON p.district_id=d.district_id 
            WHERE user_id='$uid'";
$userRes = $con->query($userQry);
$user = $userRes->fetch_assoc();

// ✅ Initialize total
$total = 0;

// ✅ Fetch cart items
$cartQry = "SELECT c.*, p.product_name, p.product_photo, p.product_price, 
            sz.size_name, co.color_name
            FROM tbl_cart c 
            INNER JOIN tbl_product p ON p.product_id=c.product_id
            INNER JOIN tbl_size sz ON sz.size_id=c.size_id
            INNER JOIN tbl_color co ON co.color_id=c.color_id
            WHERE c.user_id='$uid'";
$cartRes = $con->query($cartQry);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Checkout</title>
<style>
.container {
    width: 90%;
    max-width: 1100px;
    margin: 30px auto;
    background: #fff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
h2 { color: #1a237e; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}
img {
    width: 80px;
    height: 80px;
    border-radius: 10px;
}
.summary {
    margin-top: 30px;
    text-align: right;
}
button {
    background: #1e88e5;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
}
button:hover { background: #1565c0; }
.address-box {
    background: #f1f8e9;
    padding: 15px;
    border-radius: 10px;
    margin-top: 20px;
}
</style>
</head>
<body>

<div class="container">
    <h2>Checkout</h2>

    <!-- ✅ Cart Products -->
    <table>
        <tr>
            <th>Photo</th>
            <th>Product</th>
            <th>Size</th>
            <th>Color</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Subtotal</th>
        </tr>
        <?php while($row = $cartRes->fetch_assoc()) {
            $subtotal = $row['product_price'] * $row['cart_qty'];
            $total += $subtotal;
        ?>
        <tr>
            <td><img src="../Assets/Files/Product/<?php echo $row['product_photo']; ?>"></td>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['size_name']; ?></td>
            <td><?php echo $row['color_name']; ?></td>
            <td><?php echo $row['cart_qty']; ?></td>
            <td>₹<?php echo $row['product_price']; ?></td>
            <td><strong>₹<?php echo $subtotal; ?></strong></td>
        </tr>
        <?php } ?>
    </table>

    <!-- ✅ Address Section -->
    <div class="address-box">
        <h3>Shipping Address</h3>
        <p>
            <?php echo $user['user_name']; ?><br>
            <?php echo $user['user_address']; ?><br>
            <?php echo $user['place_name'] . ", " . $user['district_name']; ?><br>
            Contact: <?php echo $user['user_contact']; ?>
        </p>
        <a href="EditAddress.php"><button>Change Address</button></a>
    </div>

    <!-- ✅ Summary -->
    <div class="summary">
        <h3>Total: ₹<?php echo number_format($total,2); ?></h3>
        <a href="Payment.php?amount=<?php echo $total; ?>"><button>Proceed to Payment</button></a>
    </div>
</div>

</body>
</html>

<?php include('Foot.php'); ?>
