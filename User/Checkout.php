<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Head.php");

// Check if user is logged in
if(!isset($_SESSION['uid'])) {
    echo "<script>alert('Please login first!'); window.location='../Guest/Login.php';</script>";
    exit;
}

// Check if cart has items using session data
if(!isset($_SESSION['cart_items']) || count($_SESSION['cart_items']) == 0) {
    echo "<script>alert('No products in cart!'); window.location='ViewProduct.php';</script>";
    exit;
}

// Get cart items from session
$cartItems = $_SESSION['cart_items'];
$totalAmount = $_SESSION['total_amount'];

// Fetch user details (for address)
$uid = $_SESSION['uid'];
$userQ = "SELECT * FROM tbl_user u 
          INNER JOIN tbl_place p ON u.place_id=p.place_id 
          INNER JOIN tbl_district d ON p.district_id=d.district_id 
          WHERE user_id='$uid'";
$userRes = $con->query($userQ);
$userRow = $userRes->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #e3f2fd, #f5f9ff);
    margin: 0;
}
.checkout-container {
    background: #fff;
    width: 90%;
    max-width: 1200px;
    margin: auto;
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
h2 {
    color: #1a237e;
    margin-bottom: 25px;
    text-align: center;
}
.products-section {
    margin-bottom: 30px;
}
.product-item {
    display: flex;
    align-items: center;
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 15px;
    background: #fafafa;
    transition: all 0.3s ease;
}
.product-item:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}
.product-image {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 10px;
    margin-right: 25px;
}
.product-details {
    flex: 1;
}
.product-details h4 {
    color: #0d47a1;
    font-size: 18px;
    margin-bottom: 8px;
}
.product-details p {
    color: #555;
    margin: 4px 0;
    font-size: 14px;
}
.product-price {
    font-weight: 600;
    color: #d32f2f;
    font-size: 16px;
}
.order-summary {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
}
.order-summary h4 {
    color: #1a237e;
    margin-bottom: 15px;
    border-bottom: 2px solid #e3f2fd;
    padding-bottom: 10px;
}
.summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}
.summary-total {
    display: flex;
    justify-content: space-between;
    font-size: 18px;
    font-weight: 600;
    color: #1a237e;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 2px solid #1a237e;
}
.address-section {
    margin-bottom: 30px;
    background: #f8f9fa;
    padding: 25px;
    border-radius: 10px;
}
.address-section h3 {
    color: #1a237e;
    margin-bottom: 15px;
}
.address-section p {
    font-size: 16px;
    line-height: 1.7;
    color: #333;
    margin: 8px 0;
}
textarea, input[type=text], select {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
}
.btn {
    background: #1976d2;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s;
    width: 100%;
    margin-top: 20px;
}
.btn:hover {
    background: #0d47a1;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(25, 118, 210, 0.3);
}
#newAddress {
    display: none;
    margin-top: 15px;
}
</style>
</head>
<body>

<div class="checkout-container">
    <h2>Checkout</h2>

    <!-- Order Summary -->
    <div class="order-summary">
        <h4>Order Summary</h4>
        <div class="summary-item">
            <span>Number of Items:</span>
            <span><?php echo count($cartItems); ?></span>
        </div>
        <div class="summary-item">
            <span>Subtotal:</span>
            <span>₹<?php echo $totalAmount; ?></span>
        </div>
        <div class="summary-item">
            <span>Shipping:</span>
            <span>FREE</span>
        </div>
        <div class="summary-total">
            <span>Total Amount:</span>
            <span>₹<?php echo $totalAmount; ?></span>
        </div>
    </div>

    <!-- Products Section - Show All Products -->
    <div class="products-section">
        <h3 style="color: #1a237e; margin-bottom: 20px;">Your Products (<?php echo count($cartItems); ?> items)</h3>
        
        <?php
        foreach($cartItems as $item) {
            // Fetch product details for each item
            $productQ = "SELECT * FROM tbl_product WHERE product_id='".$item['product_id']."'";
            $productRes = $con->query($productQ);
            $product = $productRes->fetch_assoc();
            
            // Fetch size and color names
            $sizeName = "";
            if($item['size_id'] != 0) {
                $sizeQ = "SELECT size_name FROM tbl_size WHERE size_id='".$item['size_id']."'";
                $sizeRes = $con->query($sizeQ);
                $sizeRow = $sizeRes->fetch_assoc();
                $sizeName = $sizeRow['size_name'];
            }
            
            $colorName = "";
            if($item['color_id'] != 0) {
                $colorQ = "SELECT color_name FROM tbl_color WHERE color_id='".$item['color_id']."'";
                $colorRes = $con->query($colorQ);
                $colorRow = $colorRes->fetch_assoc();
                $colorName = $colorRow['color_name'];
            }
            
            $itemTotal = $item['cart_qty'] * $item['product_price'];
        ?>
        <div class="product-item">
            <img src="../Assets/Files/Product/<?php echo $product['product_photo']; ?>" 
                 alt="<?php echo $product['product_name']; ?>" class="product-image">
            <div class="product-details">
                <h4><?php echo $product['product_name']; ?></h4>
                <p><strong>Price:</strong> ₹<?php echo $item['product_price']; ?></p>
                <p><strong>Quantity:</strong> <?php echo $item['cart_qty']; ?></p>
                <?php if(!empty($sizeName)): ?>
                <p><strong>Size:</strong> <?php echo $sizeName; ?></p>
                <?php endif; ?>
                <?php if(!empty($colorName)): ?>
                <p><strong>Color:</strong> <?php echo $colorName; ?></p>
                <?php endif; ?>
                <p class="product-price"><strong>Item Total:</strong> ₹<?php echo $itemTotal; ?></p>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- Address Section -->
    <div class="address-section">
        <h3>Delivery Address</h3>
        <p><b>Name:</b> <?php echo $userRow['user_name']; ?></p>
        <p><b>Phone:</b> <?php echo $userRow['user_contact']; ?></p>
        <p><b>Address:</b> <?php echo $userRow['user_address']; ?>, <?php echo $userRow['place_name']; ?>, <?php echo $userRow['district_name']; ?></p>

        <label>
            <input type="checkbox" id="editAddress" onchange="toggleAddress()"> Deliver to another address
        </label>

        <div id="newAddress">
            <textarea name="altAddress" id="altAddress" rows="3" placeholder="Enter new delivery address..."></textarea>
        </div>
    </div>

    <!-- Payment + Proceed -->
    <form action="Payment.php" method="get">
        <!-- Pass first product details for backward compatibility -->
        <input type="hidden" name="pid" value="<?php echo $cartItems[0]['product_id']; ?>">
        <input type="hidden" name="sid" value="<?php echo $cartItems[0]['size_id']; ?>">
        <input type="hidden" name="cid" value="<?php echo $cartItems[0]['color_id']; ?>">
        <input type="hidden" name="qty" value="<?php echo $cartItems[0]['cart_qty']; ?>">
        <input type="hidden" name="amt" value="<?php echo $totalAmount; ?>">

        <label><b>Payment Method:</b></label>
        <select name="paymode" required style="margin-bottom: 20px;">
            <option value="">-- Select Payment Method --</option>
            <option value="UPI">UPI</option>
            <option value="Card">Credit/Debit Card</option>
            <option value="COD">Cash on Delivery</option>
        </select>

        <button type="submit" class="btn">Proceed to Payment - ₹<?php echo $totalAmount; ?></button>
    </form>
</div>

<script>
function toggleAddress() {
    let check = document.getElementById('editAddress');
    let addr = document.getElementById('newAddress');
    addr.style.display = check.checked ? 'block' : 'none';
}
</script>

</body>
</html>
<?php include("Foot.php"); ?>