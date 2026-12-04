<?php
include('../Assets/Connection/Connection.php');
session_start();
include('Head.php');
?>
<?php
if(isset($_POST["btn_submit"]))
{
	$size=$_POST['sel_size'];
	$color=$_POST['sel_color'];
	$count=$_POST['txt_count'];
	
	$insQry="insert into tbl_stock(size_id,color_id,stock_count,product_id,stock_date) value('".$size."','".$color."','".$count."','".$_GET['pid']."',curdate())";
	if($con->query($insQry))
	{
				?>
				<script>
			alert("Stock added successfully")
			window.location="Addstock.php?pid=<?php echo $_GET['pid']?>"
			</script>
			<?php
	}
}
if(isset($_GET["did"]))
{
	$delQry="delete from tbl_stock where stock_id=".$_GET["did"];
	if($con->query($delQry))
	{
		?>
		<script>	
		alert("Stock deleted successfully");
		window.location="Addstock.php?pid=<?php echo $_GET['pid']?>"
		</script>
		<?php
	}
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Add Stock</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4b4c4dff 0%, #57535cff 100%);
    margin: 0;
    padding: 0;
    min-height: 100vh;
}

.container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

.form-wrapper {
    width: 90%;
    max-width: 1000px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    padding: 40px;
}

.page-title {
    text-align: center;
    color: #333;
    font-size: 28px;
    margin-bottom: 10px;
    font-weight: 600;
}

.page-subtitle {
    text-align: center;
    color: #666;
    margin-bottom: 30px;
    font-size: 16px;
}

.section-title {
    color: #2c3e50;
    font-size: 22px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #3498db;
}

.form-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 30px;
    background: #f8f9fa;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.form-table td {
    padding: 15px 20px;
    border: none;
}

.form-table tr:nth-child(even) {
    background: #fff;
}

.form-label {
    font-weight: 600;
    color: #2c3e50;
    font-size: 15px;
}

.form-select, .form-input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: white;
}

.form-select:focus, .form-input:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.submit-btn {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
}

.stock-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.stock-table th {
    background: linear-gradient(135deg, #2c3e50, #34495e);
    color: white;
    padding: 15px 10px;
    text-align: center;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stock-table td {
    padding: 12px 10px;
    text-align: center;
    border-bottom: 1px solid #f1f1f1;
    font-size: 14px;
}

.stock-table tr:nth-child(even) {
    background: #f8f9fa;
}

.stock-table tr:hover {
    background: #e3f2fd;
    transition: background 0.3s ease;
}

.delete-btn {
    background: #e74c3c;
    color: white;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-block;
}

.delete-btn:hover {
    background: #c0392b;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #7f8c8d;
    font-size: 16px;
    background: #f8f9fa;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 15px;
    color: #bdc3c7;
}

@media (max-width: 768px) {
    .form-wrapper {
        padding: 20px;
    }
    
    .form-table td {
        padding: 10px 15px;
    }
    
    .stock-table th,
    .stock-table td {
        padding: 8px 5px;
        font-size: 12px;
    }
    
    .page-title {
        font-size: 24px;
    }
}
</style>
</head>

<body>
<div class="container">
    <div class="form-wrapper">
        <h1 class="page-title">Add Stock</h1>
        <p class="page-subtitle">Manage inventory for your product</p>

        <h3 class="section-title">Add New Stock</h3>
        <form id="form1" name="form1" method="post" action="">
            <table class="form-table">
                <tr>
                    <td width="20%" class="form-label">Size</td>
                    <td width="80%">
                        <select name="sel_size" id="sel_size" class="form-select" required>
                            <option value="">Select Size</option>
                            <?php
                            $selQry="select * from tbl_size";
                            $result=$con->query($selQry);
                            while($row=$result->fetch_assoc())
                            {
                            ?>
                            <option value="<?php echo $row["size_id"] ?>">
                                <?php echo $row["size_name"] ?>
                            </option>
                            <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="form-label">Color</td>
                    <td>
                        <select name="sel_color" id="sel_color" class="form-select" required>
                            <option value="">Select Color</option>
                            <?php
                            $selQry="select * from tbl_color";
                            $result=$con->query($selQry);
                            while($row=$result->fetch_assoc())
                            {
                            ?>
                            <option value="<?php echo $row["color_id"] ?>">
                                <?php echo $row["color_name"] ?>
                            </option>
                            <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="form-label">Count</td>
                    <td>
                        <input type="number" name="txt_count" id="txt_count" class="form-input" 
                               required placeholder="Enter stock quantity" min="1"/>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div align="center" style="padding:20px 0 10px 0;">
                            <input type="submit" name="btn_submit" id="btn_submit" value="Add Stock" class="submit-btn"/>
                        </div>
                    </td>
                </tr>
            </table>
        </form>

        <h3 class="section-title">Current Stock</h3>
        <table class="stock-table">
            <tr>
                <th width="8%">SI No</th>
                <th width="20%">Date</th>
                <th width="18%">Size</th>
                <th width="18%">Color</th>
                <th width="18%">Count</th>
                <th width="18%">Action</th>
            </tr>
            <?php
            $i=0;
            $sel="select * from tbl_stock p inner join tbl_size m on m.size_id=p.size_id inner join tbl_color s on s.color_id=p.color_id where product_id=".$_GET['pid'];
            $result = $con->query($sel);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc())
                {
                    $i++;
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo date('d M Y', strtotime($row["stock_date"])); ?></td>
                <td><?php echo $row["size_name"]; ?></td>
                <td><?php echo $row["color_name"]; ?></td>
                <td><strong><?php echo $row["stock_count"]; ?></strong></td>
                <td>
                    <a href="Addstock.php?did=<?php echo $row["stock_id"]?>&pid=<?php echo $_GET['pid']?>" 
                       class="delete-btn" onclick="return confirm('Are you sure you want to delete this stock?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php
                }
            } else {
            ?>
            <tr>
                <td colspan="6" class="empty-state">
                    <div>📦</div>
                    <div>No stock added yet</div>
                    <div style="font-size: 14px; margin-top: 10px;">Use the form above to add stock</div>
                </td>
            </tr>
            <?php
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>