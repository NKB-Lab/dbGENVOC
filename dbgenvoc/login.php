<?php
session_start();
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
	header("location: home.php");
	exit;
}

require_once "config1.php";
#include "config1.php";
// Define variables and initialize with empty values
$captcha = $username = $password = "";
$captcha_err = $username_err = $password_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

	$captcha = $_SESSION['code'];
	// Check if username is empty
	if (empty(trim($_POST["username"]))) {
		//  if(empty($user)){
		$username_err = "Please enter username.";
	} else {
		$username = mysqli_real_escape_string($link, $_POST['username']);

		//$username = trim($_POST["username"]);
	}

	// Check if password is empty
	if (empty(trim($_POST["password"]))) {
		//if(empty($pass)){
		$password_err = "Please enter your password.";
	} else {
		$password = mysqli_real_escape_string($link, $_POST['password']);
		//$password = md5($password);
		//$password = trim($_POST["password"]);
	}

	// Validate credentials
	if (empty($username_err) && empty($password_err)) {
		//if(trim($_POST["captcha"]) == $_SESSION["code"]){
		if (trim($_POST["captcha"]) == $captcha) {

			// Prepare a select statement
			$sql = "SELECT id, username, password FROM users_request WHERE username = ? AND active='1'";
			//$sql = "SELECT id, username, password FROM users WHERE username = ? AND active='1'";

			if ($stmt = mysqli_prepare($link, $sql)) {
				// Bind variables to the prepared statement as parameters
				mysqli_stmt_bind_param($stmt, "s", $param_username);

				// Set parameters
				$param_username = $username;

				// Attempt to execute the prepared statement
				if (mysqli_stmt_execute($stmt)) {
					// Store result
					mysqli_stmt_store_result($stmt);

					// Check if username exists, if yes then verify password
					if (mysqli_stmt_num_rows($stmt) == 1) {
						// Bind result variables
						mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
						if (mysqli_stmt_fetch($stmt)) {
							if ($password == $hashed_password) {
								// echo "start"; 
								// Password is correct, so start a new session
								session_start();
								// Store data in session variables
								$_SESSION["loggedin"] = true;
								$_SESSION["id"] = $id;
								$_SESSION["username"] = $username;

								// Redirect user to welcome page
								//header("location: welcome.php");
								//header("location: ../dbgenvoc/home.php");
								header("location: home.php");
							} else {
								// Display an error message if password is not valid

								//$password_err = "The password you entered was not valid.";
								$password_err = "";
								$invalid_err = "Invalid credentials";
							}
						}
					} else {
						//$username_err = "No account found with that username Or please make sure that you have activated your account.";
						$username_err = "";
						$invalid_err = "Invalid credentials";
					}
				} else {
					echo "Oops! Something went wrong. Please try again later.";
					//echo "Login Failed! Please make sure that you enter the correct details and that you have activated your account.";
				}
			}

			// Close statement
			mysqli_stmt_close($stmt);
			//for captcha
		} else {

			$captcha_err = "Please enter valid captcha";
		}


	}

	// Close connection
	mysqli_close($link);
}
//echo "$_POST['captcha']";
//require_once "captcha_chk.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>dbGENVOC Login</title>
	<link rel="stylesheet" href="../dbgenvoc/css/bootstrap.min.css">
	<script src="../dbgenvoc/js/jquery.min.js"></script>
	<script src="../dbgenvoc/js/popper.min.js"></script>
	<script src="../dbgenvoc/js/bootstrap.min.js"></script>
	<script async defer data-website-id="7f9bae7a-c618-4f0f-8005-d349a56e8fed"
		src="https://research.nibmg.ac.in/umami/script.js"></script>

</head>

<body>

	<nav class="navbar navbar-expand navbar-light fixed-top" style="height:68px; background-color: #5DADE2;">
		<!--<a class="navbar-brand font-weight-bold" href="../dbgenvoc/home.php" >
 <img src="dbgenvoc.png" alt="logo" style="width:150px;">
Oral Cancer Variants Database
</a>-->
		<a class="navbar-brand font-weight-bold" href="../dbgenvoc/home.php">
			<img src="dbgenvoc.png" alt="logo" style="width:500px;">
		</a>

		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse justify-content-end" id="collapsibleNavbar">

			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link font-weight-bold" href="../dbgenvoc/home.php">Home</a>
				</li>
				<li class="nav-item">
					<a class="nav-link font-weight-bold" href="../dbgenvoc/help.php">Help</a>
				</li>
				<li class="nav-item">
					<a class="nav-link font-weight-bold" href="../dbgenvoc/contact.php">Contact Us</a>
				</li>
				<li class="nav-item">
					<?php
					if (isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] == true) {
						?>
						<a class="nav-link font-weight-bold"
							href="../dbgenvoc/logout.php"><b><?php echo htmlspecialchars($_SESSION["username"]); ?></b> log
							out</a>
						<?php
					}
					?>
				</li>
			</ul>
		</div>
		<a class="navbar-brand" href="https://www.nibmg.ac.in" target="_blank">
			<img src="nibmg.png" alt="logo" style="width:100px;">
		</a>

	</nav><br><br>
	<br><br><br>

	<!-- <link rel="stylesheet" type="text/css" href="../dbgenvoc/css/login/bootstrap.css" />-->

	<style type="text/css">
		body {
			font: 14px sans-serif;
		}

		.wrapper {
			width: 500px;
			padding: 20px;
		}
	</style>

	<div class="container wrapper">
		<button onclick="history.go(-1);">Return to previous page</button>
		<h3>Want to access dbGENVOC germline data? </h3>
		<!--<h2>Login</h2>-->
		<h4>Please fill in your credentials to login.</h4>
		<p>(<font color="red">CARE: </font>Username and password are case sensitive.)</p>
		<!--<form action="<?php //echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">-->
		<form action="../../dbcares<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
			<div class="form-group <?php echo (!empty($username_err)) ? 'has-error' : ''; ?>">
				<label>Username<font color="red">*</font></label>
				<input type="text" autocomplete="off" name="username" class="form-control"
					value="<?php echo $username; ?>">
				<span class="help-block"><?php echo $username_err; ?></span>
			</div>
			<div class="form-group <?php echo (!empty($password_err)) ? 'has-error' : ''; ?>">
				<label>Password<font color="red">*</font></label>
				<input type="password" name="password" class="form-control">
				<span class="help-block"><?php echo $password_err; ?></span>
			</div>
			<div class="form-group <?php echo (!empty($invalid_err)) ? 'has-error' : ''; ?>">
				<span class="help-block"><?php echo $invalid_err; ?></span>
			</div>
			<div class="form-group <?php echo (!empty($captcha_err)) ? 'has-error' : ''; ?>">
				<label>Enter the text as shown below<font color="red">*</font></label>
				<br><img src="captcha.php" /> <br> <input type="text" autocomplete="off" name="captcha"
					class="form-control">
				<!--      <br><img src="captcha-test.php" /> <input type="text" autocomplete="off" name="captcha" class="form-control"> -->
				<span class="help-block" style="color:red; font-weight:bold"><?php echo $captcha_err; ?></span>
			</div>

			<!-- <p> <?php //echo "<mark>".$_SESSION['code']."</mark>"; ?> </p>
<p><table class="table-bordered" ><tr><th style="border: 0.1px solid #ccc">	    
 <?php // echo "<mark><font size='4'> ".$_SESSION['code']."</font></mark>"; ?>		 
</th></tr></table><br></p>	    
-->

			<div class="form-group">
				<input type="submit" class="btn btn-primary" value="Login">
			</div>
			<p>Forgot password? <a href="reset-password1.php">Click here to reset your password</a>.</p>
			<p>Don't have an account? <a href="register.php">Sign up now</a>.</p>
		</form>
	</div>
</body>

</html>