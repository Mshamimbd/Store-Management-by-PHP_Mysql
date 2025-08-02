
<?php
	require('connection.php');
	session_start();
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
		if (isset ($_POST ['user_email' ])){
			
			$user_email 	= $_POST ['user_email' ];
			$user_password 	= $_POST ['user_password'];
			
			
			$sql = "SELECT * FROM users WHERE  user_email = '$user_email' AND user_password = '$user_password'";
			
			$query = $conn->query($sql);
			
			if (mysqli_num_rows($query) >0){
				
				$data = mysqli_fetch_array($query);
				
				$user_first_name = $data ['user_first_name'];
				$user_last_name = $data ['user_last_name'];
				
				$_SESSION['user_first_name'] = $user_first_name;
				$_SESSION['user_last_name'] = $user_last_name;
				
				header ('location:index.php');
			}else{
				echo 'failed';
			}
		}
			
		?>
		<div class = "container">
		<div class = "row">
		<div class = "col-sm-4">
		</div>
		<div class = "col-sm-4 mt-5">
		<form action = "login.php" method = "POST">
		<h1 class = "text-center"> Login </h1><br><br>
		<div class = "bg-light">
		<div class = "ms-5 pt-2 pb-2 shadow-sm">
		User Email :<br>
		<input type = "email" name = "user_email"><br><br>
		Password :<br>
		<input type = "Password" name = "user_password"><br><br>
		<input class = "bg-success text-white" type = "submit" value = "Login" name = "login">
		</form><br>
		<p> If you have no account</p>
	<h6><a href = "add_users.php">New Register</a></h6>
	</div>
	</div>
		</div>
		<div class = "col-sm-4">
		
		</div>
		
	</div>
	</div>
	</body>
	
	<footer>
<div class = "container-foulid"><!--start footer-->
<div class = "text-dark text-center pt-5">Copyright@2023 I Shamim </div>
</div>
	</footer>
</html>