
<?php
	require('connection.php');
?>
<html>
	<head>
		<?php include('header.php'); ?>
	</head>
	
	<body>
	<div class = "container bg-light">

<div class = "container-foulid border-bottom border-secondary bg-light"> <!--topbar-->

<div class = "row p-2">
<div class = "col-sm-9">
<h2 class = "text-success text-decoration-none text-left">Store Management Software - SMS</h1>
</div>
<div class = "col-sm-3">
<p class="text-center"> <a href = "logout.php" class = "text-white text-decoration-none btn btn-success p-1 mt-1">Logout</a></p>
<p class= "text-center text-muted"> <?php echo "Today is- ".date("d.m.y"); ?> </p>
</div>
</div>
	
</div> <!--end topbar-->

<div class = "container-foulid"><!--start body-->
<div class = "row">
<div class = "col-sm-3 border-bottom border-secondary bg-light p-2 m-0"> <!--Left Bar-->

<?php include('leftbar.php'); ?>

</div> <!--end left bar-->

<div class = "col-sm-9 border-bottom border-start border-secondary  bg-light p-2 m-0">

	<?php
		if (isset ($_GET ['category_name' ])){
			
			$category_name = $_GET ['category_name' ];
			$category_entrydate = $_GET ['category_entrydate' ];
			
			$sql = "INSERT INTO category (category_name, category_entrydate) 
			VALUES ('$category_name', '$category_entrydate')";
			
			if ($conn->query($sql) == TRUE){
				
				echo 'data inseted';
			}else{
				echo 'not inserted';
			}
		}
			
		?>
		
		<div class = "container">
		<h2> Add Category </h2><br>
		<form action = "add_category.php" method = "GET">
		Category Name :<br>
		<input type = "text" name = "category_name"><br><br>
		Entry date :<br>
		<input type = "date" name = "category_entrydate"><br><br>
		<input type = "submit" name = "Submit" class= "btn btn-success">
		</form>

</div>

</div>
	
	</div>
	</div>	
	</div>
	</body>
	
	<footer>
		<div class = "container-foulid"><!--start footer-->
			<?php include('footer.php'); ?>
		</div>
	</footer>
</html>