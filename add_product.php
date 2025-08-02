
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
		</tittle>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	</header>
	
	<body>
	<div class = "container">
	
	<div class = "row m-5 bg-light">
	<div class= "col-sm-3"> 
	<?php include('leftbar.php'); ?>
	</div>
	<div class= "col-sm-9"> 
	<h2 align = "center"> Add Product </h2>
	<br><br>
		<?php
		if (isset ($_GET ['product_name' ])){
			
			$product_name 		= $_GET ['product_name' ];
			$product_category 	= $_GET ['product_category' ];
			$product_code 		= $_GET ['product_code' ];
			$product_entrydate 	= $_GET ['product_entrydate' ];
			
			$sql = "INSERT INTO add_product (product_name, product_category, product_code, product_entrydate) 
			VALUES ('$product_name', '$product_category', '$product_code', '$product_entrydate')";
			
			if ($conn->query($sql) == TRUE){
				
				echo 'data inseted';
			}else{
				echo 'not inserted';
			}
		}
			
		?>
		
		<?php
			$sql = "SELECT * FROM category";
			$query = $conn->query($sql);
					
		?>
		<div class = "container">
		<form action = "add_product.php" method = "GET">
		Product Name :<br>
		<input type = "text" name = "product_name"><br><br>
		Product Category :<br>
		<select name = "product_category">
		
		<?php
		
			While ($data = mysqli_fetch_assoc($query)){
			
			$category_id = $data ['category_id'];
			$category_name = $data ['category_name'];
			
			echo "<option value='$category_id'> $category_name </option>";
			}
		?>
		</select><br><br>
		Product Code :<br>
		<input type = "text" name = "product_code"><br><br>
		Product Entry Date :<br>
		<input type = "Date" name = "product_entrydate"><br><br>
		<input type = "submit" name = "Submit" value = "Add Product">
		</form>
	</div>
	</div>
	<div>
	</body>
	
	<footer>

	</footer>
</html>

<?php
	}else{
			header ('location:login.php');
		}

?>