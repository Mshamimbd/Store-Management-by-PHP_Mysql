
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
		<h1> Edit Product</h1>
		</tittle>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	</header>
	
	<body>
	
		<?php
			if (isset($_GET['id'])){
				
				$getid = $_GET['id'];
				
				$sql = "SELECT * FROM add_product WHERE product_id=$getid";
				
				$query = $conn->query($sql);
				
				$data = mysqli_fetch_assoc($query);
				
				$product_id 		= $data['product_id'];			
				$product_name 		= $data['product_name'];
				$product_category 	= $data['product_category'];
				$product_code 		= $data['product_code'];
				$product_entrydate	= $data['product_entrydate'];
				
			}
			
			if(isset($_GET['product_name'])){
				
				$update_product_id			= $_GET['product_id'];				
				$update_product_name 		= $_GET['product_name'];
				$update_product_category 	= $_GET['product_category'];
				$update_product_code 		= $_GET['product_code'];
				$update_product_entrydate 	= $_GET['product_entrydate'];
			
			$sql1 = "UPDATE add_product SET
			product_name = '$update_product_name',
			product_category = '$update_product_category',
			product_code = '$update_product_code',
			product_entrydate = '$update_product_entrydate' WHERE product_id=$update_product_id";
			
			
			
			if($conn->query($sql1) == TRUE){
				
				echo 'Successfully Updated ';
			}else{
				echo 'Not Successfully Updated';
			}
			
			}
			
		?>
		
		<?php
			$sql = "SELECT * FROM category";
			$query = $conn->query($sql);
					
		?>
		
		<div class = "container">
		<form action = "edit_product.php" method = "GET">
		Product ID :<br>
		<input type = "text" name ="product_id" value = "<?php echo $product_id ?>"><br><br>
		Product Name :<br>
		<input type = "text" name = "product_name" value = "<?php echo $product_name ?>"><br><br>
		Product Category :<br>
		<select name = "product_category">
		
		<?php
		
			While ($data = mysqli_fetch_assoc($query)){
			
			$category_id = $data ['category_id'];
			$category_name = $data ['category_name'];
		?>
			echo "<option value='<?php echo $category_id ?>' <?php if($category_id == $product_category){echo 'selected';}?> > <?php echo $category_name ?> </option>";
		<?php	} ?>
		?>
		</select><br><br>
		Product Code :<br>
		<input type = "text" name = "product_code" value = "<?php echo $product_code ?>"><br><br>
		Product Entry Date :<br>
		<input type = "Date" name = "product_entrydate" value = "<?php echo $product_entrydate ?>"><br><br>
		<input type = "submit" name = "Submit" value = "Update Product">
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