<?php
 session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
 
	<?php 
		if(isset($_POST['submit'])) {
			$_SESSION['name'] = $_POST['fullname'];
			$_SESSION['age'] = $_POST['age'];
			$_SESSION['citizen'] = $_POST['citizenship'];
			$_SESSION['grade'] = $_POST['gradeLevel'];
			$_SESSION['sex'] = $_POST['sex'];
			$_SESSION['address'] = $_POST['address'];
			$_SESSION['email'] = $_POST['email'];
			$_SESSION['password'] = $_POST['password'];
		}

	?>

<center>

<h1>Register</h1>
<form method="POST">
	
	<input type="text" name="fullname" placeholder="Enter Your Full Name:">
	<input type="number" name="age" placeholder="Enter Your Age:">
	<select name="citizenship">
		<option value="">Enter Your Citizenship</option>
		<option value="pinoy">Filipino</option>
		<option value="cano">American</option>
		<option value="hapon">Japanese</option>
		<option value="indo">Indian</option>
		<option value="chino">Chinese</option>
	</select>
	<select name="gradeLevel">
		<option value="11">Grade 11</option>
		<option value="12">Grade 12</option>
	</select>

	<input type="radio" name="sex" value="Male" id="male">
	<label for="male">Male</label>

	<input type="radio" name="sex" value="Female" id="female">
	<label for="female">Female</label>

	<input type="text" name="address" placeholder="Enter Your Address:">

	<input type="email" name="email" placeholder="Enter Your Email:">
	<input type="password" name="password" placeholder="Enter Your Password:">


<br>
<br>

	<input type="submit" name="submit">

</form>

	<hr>


<?php
	if(isset($_POST['login-submit'])){
		$login_email = $_POST['login-email'];
		$login_password = $_POST['login-password'];

		$stored_email = $_SESSION['email'];
		$stored_password = $_SESSION['password'];

		if($login_email === $stored_email && $login_password === $stored_password) {
			$remarks = "Login Successful!";
		}
		else {
			$remarks = "Login Failed.";
		}

	}


 ?>

<h1>LOGIN</h1>
<br>
<form method="POST">
	<input type="email" name="login-email" placeholder="Enter Your Email">
	<input type="password" name="login-password" placeholder="Enter Your Password">
	<input type="submit" name="login-submit"> 

</form>

<br>
<br>

<h2>

	<?php
	if(isset($remarks)){
	echo($remarks);
	echo($login_password);
}
		?>

</h2>

</center>

 </body>
 </html>