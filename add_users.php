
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
	
		<?php
		if (isset ($_GET ['user_first_name' ])){
			
			$user_first_name 	= $_GET ['user_first_name' ];
			$user_last_name 	= $_GET ['user_last_name' ];
			$user_email 		= $_GET ['user_email' ];
			$user_password 		= $_GET ['user_password' ];
			
			$sql = "INSERT INTO users (user_first_name, user_last_name, user_email, user_password) 
			VALUES ('$user_first_name', '$user_last_name', '$user_email', '$user_password')";
			
			if ($conn->query($sql) == TRUE){
				
				echo 'data inseted';
			}else{
				echo 'not inserted';
			}
		}
			
		?>
		<div class = "container">
		<div class = "row">
		<h4 class = "text-center mt-4">New User Registration</h4>
		<div class = "col-sm-4">
		</div>
		<div class = "col-sm-4 bg-light pt-4 pb-3 mt-3 shadow">
		<div class = "ms-5">
		<form action = "add_users.php" method = "GET">
		User First Name :<br>
		<input type = "text" name = "user_first_name"><br><br>
		User Last Name :<br>
		<input type = "text" name = "user_last_name"><br><br>
		User Email :<br>
		<input type = "email" name = "user_email"><br><br>
		Password :<br>
		<input type = "Password" name = "user_password"><br><br>
		<input type = "submit" value = "Sign Up" class = "text-white bg-primary" name = "submit"><br><br>
		<p> <a href = "index.php"> Back </a></p>
		</div>
		</form>
		</div>
		<div class = "col-sm-4">
		</div>
		</div>
	</div>
	</body>
	
	<footer>

	</footer>
</html>