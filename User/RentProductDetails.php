<?php
include('../Assets/Connection/Connection.php');
session_start();

if(!isset($_GET['pid'])){
    echo "<script>alert('Invalid Product'); window.location='Viewrentproducts.php';</script>";
    exit;
}

$pid = $_GET['pid'];
$sel = "SELECT * FROM tbl_rentproducts p 
      INNER JOIN tbl_material m ON m.material_id=p.material_id 
      INNER JOIN tbl_subcategory s ON s.subcategory_id=p.subcategory_id 
      INNER JOIN tbl_category c ON c.category_id=s.category_id 
      INNER JOIN tbl_size sz ON sz.size_id = p.size_id 
      INNER JOIN tbl_color co ON co.color_id = p.color_id  
      INNER JOIN tbl_gender g ON g.gender_id = p.gender_id
      WHERE p.rentproduct_id = $pid";

$result = $con->query($sel);
if(!$row = $result->fetch_assoc()){
    echo "<script>alert('Product not found'); window.location='Viewrentproducts.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $row["rentproduct_name"]; ?> - Product Details</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 40px;
            /*display: flex;
            justify-content: center;*/
        }
        .product-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 900px;
            display: flex;
            transition: 0.3s;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-img {
            width: 50%;
            object-fit: cover;
        }
        .product-details {
            padding: 30px;
            width: 50%;
        }
        .product-details h1 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #222;
        }
        .product-details p {
            color: #555;
            line-height: 1.6;
            margin: 10px 0;
        }
        .info {
            margin-top: 15px;
        }
        .info strong {
            color: #111;
        }
        .book-btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .book-btn:hover {
            background: #388e3c;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #555;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="product-card">
    <img class="product-img" src="../Assets/files/Product/<?php echo $row['rentproduct_photo']; ?>" alt="">
    <div class="product-details">
        <h1><?php echo $row["rentproduct_name"]; ?></h1>
        <p><?php echo $row["rentproduct_details"]; ?></p>
        
        <div class="info">
            <p><strong>Category:</strong> <?php echo $row["category_name"]; ?></p>
            <p><strong>Subcategory:</strong> <?php echo $row["subcategory_name"]; ?></p>
            <p><strong>Material:</strong> <?php echo $row["material_name"]; ?></p>
            <p><strong>Size:</strong> <?php echo $row["size_name"]; ?></p>
            <p><strong>Color:</strong> <?php echo $row["color_name"]; ?></p>
            <p><strong>Gender:</strong> <?php echo $row["gender_name"]; ?></p>
        </div>
        
        <a href="Rentbooking.php?pid=<?php echo $row['rentproduct_id']; ?>" class="book-btn">Book Now</a><br>
        <a href="Viewrentproducts.php" class="back-link">← Back to Products</a>
    </div>
</div>

</body>
</html>
