
<?php
	session_start();
	
	$user_first_name = $_SESSION['user_first_name'];
	$user_last_name = $_SESSION['user_last_name']; 
	
	if(!empty ($user_first_name) && !empty($user_last_name)){	
		
?>
<!DOCTYPE html>
<html>
<head>
	<?php include('header.php'); ?>
 </head>
<body>
<div class = "container bg-light">

<div class = "container-foulid border-bottom border-secondary bg-light"> <!--topbar-->
<?php include('topbar.php'); ?>
</div> <!--end topbar-->

<div class = "container-foulid"><!--start body-->
<div class = "row">
<div class = "col-sm-3 border-bottom border-secondary bg-light p-2 m-0"> <!--Left Bar-->

<?php include('leftbar.php'); ?>

</div> <!--end left bar-->

<div class = "col-sm-9 border-bottom border-start border-secondary  bg-light p-2 m-0">
<div class= "row p-4">
<div class= "col-sm-3">
<a href="add_category.php"><i class="fa-solid fa-folder-plus fa-4x text-success"></i></a>
<p> Add Category</p>
</div>
<div class= "col-sm-3">
<a href="list_of_category.php"><i class="fa-solid fa-layer-group fa-4x text-success"></i></a>
<p> List of Category</p>
</div>
<div class= "col-sm-3">
<a href="add_product.php"><i class="fa-solid fa-cart-plus fa-4x text-success"></i></a>
<p> Add Product</p>
</div>
<div class= "col-sm-3">
<a href="list_of_product.php"><i class="fa-solid fa-rectangle-list fa-4x text-success"></i></a>
<p> List of Product</p>
</div>
</div>
<hr/>

<div class= "row p-4">
<div class= "col-sm-3">
<a href="add_store_product.php"><i class="fa-solid fa-cart-plus fa-4x text-success"></i></a>
<p> Store Product</p>
</div>
<div class= "col-sm-3">
<a href="list_store_product.php"><i class="fa-solid fa-table-list fa-4x text-success "></i></a>
<p> List of Store Product</p>
</div>
<div class= "col-sm-3">
<a href="spend_product.php"><i class="fa-solid fa-square-minus fa-4x text-success"></i></a>
<p> Spend Product</p>
</div>
<div class= "col-sm-3">
<a href="list_spend_product.php"><i class="fa-solid fa-list-check fa-4x text-success"></i></a>
<p> List of Spend Product</p>
</div>
</div>
<hr/>

<div class= "row p-4">
<div class= "col-sm-3">
<a href="report.php"><i class="fa-solid fa-chart-column fa-4x text-success"></i></a>
<p> Product Report</p>
</div>
<div class= "col-sm-3">
<a href="#"><i class="fa-solid fa-users fa-4x text-success "></i></a>
<p> User List</p>
</div>
</div>
</div><br><br>

<div class = "container-foulid"><!--start footer-->
<?php include('footer.php'); ?>
</div>

</div>
</body>
</html>

	
<?php
	}else{
			header ('location:login.php');
		}

?>


