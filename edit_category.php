
<?php
	require('connection.php');
?>


<!DOCTYPE html>

<html>
	<header>
		<tittle>
		<h1> Edit Category </h1>
		</tittle>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	</header>
	
	<body>
	
		<?php
			if (isset($_GET['id'])){
				
				$getid = $_GET['id'];
				
				$sql = "SELECT * FROM category WHERE category_id=$getid";
				
				$query = $conn->query($sql);
				
				$data = mysqli_fetch_assoc($query);
				
				$category_id 		= $data['category_id'];			
				$category_name 		= $data['category_name'];
				$category_entrydate = $data['category_entrydate'];
				
				}
				
				if(isset($_GET['category_name'])){
					
				$update_category_name = $_GET['category_name'];
				$update_category_entrydate = $_GET['category_entrydate'];
				$update_category_id = $_GET['category_id'];
			
			$sql1 = "UPDATE category SET
			category_name = '$update_category_name',
			category_entrydate = '$update_category_entrydate' WHERE category_id=$update_category_id";
			
			
			if($conn->query($sql1) == TRUE){
				
				echo 'Successfully Updated ';
			}else{
				echo 'Not Successfully Updated';
			}
			
			}
			
			
		?>
		
		<form action = "edit_category.php" method = "GET">
		ID : <br>
		<input type = "text" name = "category_id" value ="<?php echo $category_id ?>"><br><br>
		Category Name :<br>
		<input type = "text" name = "category_name" value ="<?php echo $category_name ?>"><br><br>
		Entry date :<br>
		<input type = "date" name = "category_entrydate" value = "<?php echo $category_entrydate ?>"><br><br>
		<input type = "submit" name = "Submit" value = "update">
		</form>
	
	</body>
	
	<footer>

	</footer>
</html>