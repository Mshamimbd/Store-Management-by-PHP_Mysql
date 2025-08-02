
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
		<h1> Spend Product</h1>
		</tittle>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	</header>
	
	<body>
	
		<?php
		if (isset ($_GET ['spend_product_name'])){
			
			$spend_product_name 	= $_GET ['spend_product_name'];
			$spend_product_quantity = $_GET ['spend_product_quantity'];
			$spend_product_entrydate = $_GET ['spend_product_entrydate'];
						
			$sql = "INSERT INTO spend_product (spend_product_name, spend_product_quantity, spend_product_entrydate) 
			VALUES ('$spend_product_name', '$spend_product_quantity', '$spend_product_entrydate')";
			
			if ($conn->query($sql) == TRUE){
				
				echo 'data inseted';
			}else{
				echo 'not inserted';
			}
		}
			
		?>
		
		<?php
			$sql = "SELECT * FROM add_product";
			$query = $conn->query($sql);
					
		?>
		<div class = "container">
		<form action = "<?php $_SERVER['PHP_SELF']; ?>" method = "GET">
		
		Product:<br>
		<select name = "spend_product_name">
		
		<?php
		
			While ($data = mysqli_fetch_assoc($query)){
			
			$product_id = $data ['product_id'];
			$product_name = $data ['product_name'];
			
			echo "<option value='$product_id'> $product_name </option>";
			}
		?>
		</select><br><br>
		Product Quantity :<br>
		<input type = "number" name = "spend_product_quantity"><br><br>
		Store Entry Date :<br>
		<input type = "Date" name = "spend_product_entrydate"><br><br>
		<input type = "submit" name = "Submit" value = "Spend Product">
		</form>
	</div>
	</body>
	
	<footer>

	</footer>
</html>

<?php
	}else{
			header ('location:login.php');
		}

?>