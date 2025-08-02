
<?php
	require('connection.php');
	
	session_start();
	
	$user_first_name = $_SESSION['user_first_name'];
	$user_last_name = $_SESSION['user_last_name']; 
	
	if(!empty ($user_first_name) && !empty($user_last_name)){
?>


<!DOCTYPE html>

<html>
	<header>
		<tittle>
		<h1> Product Report</h1>
		</tittle>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	</header>
	
	<body>
	
		<div class = "container">
		<form action = "<?php $_SERVER['PHP_SELF']; ?>" method = "GET">
			Select Product:<br>
			<select name = "product_name">
			
			<?php
			
			$sql = "SELECT * FROM add_product";
			
			$query = $conn->query($sql);
			
			
			while($data = mysqli_fetch_assoc($query)){
				
			 $product_id  		= $data ['product_id'];			
			 $product_name 		= $data ['product_name'];
			 						
			?>
			<option value = "<?php echo $product_id?>"> <?php echo $product_name?> </option>
			
			<?php } ?>
			
			</select>
			<input type="submit" value="Search" name ="search"></input>
		
		</form>
	</div>
	
		<?php
			if(isset($_GET['product_name'])){
				
				$product_name = $_GET['product_name'];
				
				$sql1 = "SELECT * FROM store_product WHERE store_product_name = $product_name";
				
				$query1 = $conn->query($sql);
				
				while ($data1 = mysqli_fetch_array($query)){
				
				$store_product_entrydate 	= $data1('store_product_entrydate');
				$store_product_name 		= $data1('store_product_name');
				$store_product_quantity 	= $data1('store_product_quantity');
				
				echo "<table border='1'><tr><td>Entry Date</td><td>Quantity</td></tr>";
				echo "<tr><td>$store_product_entrydate</td><td>$store_product_quantity</td></tr>";
				echo "</table>";			
				}				
			}
		?>
		
	</body>
	
	<footer>

	</footer>
</html>

<?php
	}else{
			header ('location:login.php');
		}

?>