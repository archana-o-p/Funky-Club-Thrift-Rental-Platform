<?php
session_start();
include('../Assets/Connection/Connection.php');
include("thrifthead.php");

if(isset($_GET['pid'])) {
    $pid = $_GET['pid'];

    $qry = "SELECT * FROM tbl_product p 
            INNER JOIN tbl_material m ON m.material_id=p.material_id 
            INNER JOIN tbl_subcategory s ON s.subcategory_id=p.subcategory_id 
            INNER JOIN tbl_category c ON c.category_id=s.category_id 
            INNER JOIN tbl_seller se ON se.seller_id=p.seller_id 
            INNER JOIN tbl_gender g ON g.gender_id=p.gender_id
            WHERE p.product_id = '$pid'";
    $res = $con->query($qry);
    $row = $res->fetch_assoc();
} else {
    echo "<script>alert('Invalid product'); window.location='ViewProduct.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $row['product_name']; ?> - Details</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    margin: 0;
    padding: 0;
}
.cantainer {
    width: 90%;
    max-width: 1100px;
    margin: 50px auto;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    display: flex;
    overflow: hidden;
}
.image-section {
    flex: 1;
    background: #f7f9fc;
    display: flex;
    align-items: center;
    justify-content: center;
}
.image-section img {
    width: 90%;
    height: auto;
    border-radius: 16px;
}
.details {
    flex: 1.3;
    padding: 40px;
}
.details h2 {
    color: #1a237e;
    font-size: 28px;
}
.details p {
    color: #444;
    line-height: 1.7;
}
.price {
    font-size: 24px;
    color: #d32f2f;
    font-weight: 600;
}
select, input[type=number] {
    padding: 10px;
    margin: 8px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
    width: 100%;
}
button {
    background: #1e88e5;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    cursor: pointer;
    margin-top: 10px;
    margin-right: 10px;
}
button:hover { background: #1565c0; }
.btn-buy { background: #43a047; }
.btn-buy:hover { background: #2e7d32; }
</style>
</head>
<body>

<div class="cantainer">
    <div class="image-section">
        <img src="../Assets/Files/Product/<?php echo $row['product_photo']; ?>" alt="<?php echo $row['product_name']; ?>">
    </div>

    <div class="details">
        <h2><?php echo $row['product_name']; ?></h2>
        <p><strong>Description:</strong> <?php echo $row['product_details']; ?></p>
        <p><strong>Material:</strong> <?php echo $row['material_name']; ?></p>
        <p><strong>Category:</strong> <?php echo $row['category_name']; ?> → <?php echo $row['subcategory_name']; ?></p>
        <p><strong>Seller:</strong> <?php echo $row['seller_name']; ?> (<?php echo $row['seller_contact']; ?>)</p>
        <p class="price">₹<?php echo $row['product_price']; ?></p>

        <form id="orderForm">
            <label><strong>Select Size:</strong></label>
            <select id="sizeSelect" required>
                <option value="">-- Choose Size --</option>
                <?php
                $sizeQry = "SELECT DISTINCT sz.size_id, sz.size_name 
                            FROM tbl_stock st 
                            INNER JOIN tbl_size sz ON sz.size_id=st.size_id 
                            WHERE st.product_id='$pid'";
                $sizeRes = $con->query($sizeQry);
                while($srow = $sizeRes->fetch_assoc()) {
                    echo "<option value='".$srow['size_id']."'>".$srow['size_name']."</option>";
                }
                ?>
            </select>

            <label><strong>Select Color:</strong></label>
            <select id="colorSelect" required>
                <option value="">-- Choose Color --</option>
                <?php
                $colorQry = "SELECT DISTINCT co.color_id, co.color_name 
                             FROM tbl_stock st 
                             INNER JOIN tbl_color co ON co.color_id=st.color_id 
                             WHERE st.product_id='$pid'";
                $colorRes = $con->query($colorQry);
                while($crow = $colorRes->fetch_assoc()) {
                    echo "<option value='".$crow['color_id']."'>".$crow['color_name']."</option>";
                }
                ?>
            </select>

            <label><strong>Quantity:</strong></label>
            <input type="number" id="qtyInput" min="1" value="1" required>

            <div class="buttons">
                <button type="button" onclick="AddToCart()">Add to Cart</button>
                <button type="button" class="btn-buy" onclick="BuyNow()">Buy Now</button>
            </div>
        </form>
    </div>
</div>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function AddToCart() {
    var pid = "<?php echo $pid; ?>";
    var sid = $("#sizeSelect").val();
    var cid = $("#colorSelect").val();
    var qty = $("#qtyInput").val();

    if(sid == "" || cid == "") {
        alert("Please select both size and color.");
        return;
    }

    $.ajax({
        url: "../Assets/AjaxPages/AjaxAddCart.php",
        type: "GET",
        data: { pid: pid, sid: sid, cid: cid, qty: qty },
        success: function(response) {
            alert(response);
        }
    });
}

function BuyNow() {
    var pid = "<?php echo $pid; ?>";
    var sid = $("#sizeSelect").val();
    var cid = $("#colorSelect").val();
    var qty = $("#qtyInput").val();

    if(sid == "" || cid == "") {
        alert("Please select both size and color.");
        return;
    }

    // First add to cart via AJAX
    $.ajax({
        url: "../Assets/AjaxPages/AjaxAddCart.php",
        type: "GET",
        data: { pid: pid, sid: sid, cid: cid, qty: qty },
        success: function(response) {
            // After adding to cart, redirect to checkout
            window.location.href = "Checkout.php?pid=" + pid + "&sid=" + sid + "&cid=" + cid + "&qty=" + qty;
        }
    });
}
</script>

</body>
</html>

<?php include("Foot.php"); ?>