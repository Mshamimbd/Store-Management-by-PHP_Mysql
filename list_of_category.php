
<?php
	require('connection.php');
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
	<h2 align = "center"> List of category </h2>
		<?php
			$sql = "SELECT * FROM category";
			
			$query = $conn->query($sql);
			
			echo "<table class='table table-success table-striped'><tr><th>Category Name </th><th> Entry date</th><th>Edit</th></tr>";
			
			while($data = mysqli_fetch_assoc($query)){
				
			 $category_id = $data ['category_id'];			
			 $category_name = $data ['category_name'];
			 $category_entrydate = $data ['category_entrydate'];
			
			echo 
			"<tr><td>$category_name</td>
			<td>$category_entrydate</td>
			<td><a href = 'edit_category.php?id=$category_id'>Edit</a></td></tr>";
			}
			
		?>
		</div>
		
		</div>
		</div>
		
	
	</body>
	
	<footer>

	</footer>
</html>