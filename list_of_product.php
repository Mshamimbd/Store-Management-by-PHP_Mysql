
<?php
	require('connection.php');
	
	session_start();
	
	$user_first_name = $_SESSION['user_first_name'];
	$user_last_name = $_SESSION['user_last_name']; 
	
	if(!empty ($user_first_name) && !empty($user_last_name)){
		
	
	$sql1 = "SELECT * FROM Category";
	
	$query1 = $conn->query($sql1);
	
	$data_list = array();
	
	while($data1 = mysqli_fetch_assoc($query1)){
	
	$category_id = $data1 ['category_id'];
	$category_name = $data1 ['category_name'];
	
	$data_list [$category_id] = $category_name;
	}
	
	
?>

<!DOCTYPE html>

<html>
	<header>
		<tittle>
		<h1 align = "center"> List of Product </h1>
		</tittle>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	</header>
	
	<body>
	
		<?php
			$sql = "SELECT * FROM add_product";
			
			$query = $conn->query($sql);
			
			echo "<table border = 1 align = center><tr><th>Product Name </th><th> Product Category</th> <th> Pro Code</th><th> Entry date</th><th>Edit</th></tr>";
			
			while($data = mysqli_fetch_assoc($query)){
				
			 $product_id  		= $data ['product_id'];			
			 $product_name 		= $data ['product_name'];
			 $product_category 	= $data ['product_category'];
			 $product_code 		= $data ['product_code'];
			 $product_entrydate	= $data ['product_entrydate'];
			
			echo 
			"<td>$product_name</td>
			<td> $data_list[$product_category]</td>
			<td>$product_code</td>
			<td>$product_entrydate</td>
			<td><a href = 'edit_product.php?id=$product_id'>Edit</a></td></tr>";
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