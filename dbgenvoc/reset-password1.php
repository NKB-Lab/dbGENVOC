<?php
session_start();
 
 
// Include config file
require_once "config1.php";
 
// Define variables and initialize with empty values
$username=$new_password = $confirm_password = "";
$username_err=$new_password_err = $confirm_password_err = "";
 
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
	if(empty(trim($_POST["username"]))){
        	$username_err = "Please enter username.";
    	} else{
        	$username = mysqli_real_escape_string($link,$_POST['username']);
        	//$username = trim($_POST["username"]);
    	}
 
    	// Validate new password
    	if(empty(trim($_POST["new_password"]))){
        $new_password_err = "Please enter the new password.";     
    	} elseif(strlen(trim($_POST["new_password"])) < 6){
        $new_password_err = "Password must have atleast 6 characters.";
    	} else{
        //$new_password = trim($_POST["new_password"]);
        $new_password = mysqli_real_escape_string($link,$_POST['new_password']);
    	}
    
    	// Validate confirm password
    	if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Please confirm the password.";
    	} else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($new_password_err) && ($new_password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    	}
        
    // Check input errors before updating the database
if(empty($username_err) && empty($new_password_err) && empty($confirm_password_err)){
       //check user.
        $sql = "SELECT id, username, password FROM users_request WHERE username = ?";
        //$sql = "SELECT id, username, password FROM users WHERE username = ?";

        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_username);

            // Set parameters
            $param_username = $username;

            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Store result
                mysqli_stmt_store_result($stmt);

                // Check if username exists, if yes then verify password
                if(mysqli_stmt_num_rows($stmt) == 1){
			// Prepare an update statement
        		//$sql = "UPDATE users SET password = ? WHERE id = ?";
        		$sql = "UPDATE users_request SET password = ? WHERE username = ?";
        		//$sql = "UPDATE users SET password = ? WHERE username = ?";
        
        		if($stmt = mysqli_prepare($link, $sql)){
            		// Bind variables to the prepared statement as parameters
            		mysqli_stmt_bind_param($stmt, "ss", $param_password, $param_username);
            
            		// Set parameters
            		//$param_password = password_hash($new_password, PASSWORD_DEFAULT);
            		$param_password = $new_password;
            		//$param_id = $_SESSION["id"];
         		// Attempt to execute the prepared statement
            		if(mysqli_stmt_execute($stmt)){
                	// Password updated successfully. Destroy the session, and redirect to login page
                	session_destroy();
                	header("location: login.php");
                	exit();
            		} else{
                		echo "Oops! Something went wrong. Please try again later.";
            		}
        	}
        
       		 // Close statement
       		 mysqli_stmt_close($stmt);
   		 } else{
                    // Display an error message if username doesn't exist
                    $username_err = "No account found with that username.";
                }

       		 // Close statement
       		 mysqli_stmt_close($stmt);
	
	}
	}
	}
    
    // Close connection
    mysqli_close($link);
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style type="text/css">
        body{ font: 14px sans-serif; }
        .wrapper{ width: 350px; padding: 20px; }
    </style> -->

<script async defer data-website-id="7f9bae7a-c618-4f0f-8005-d349a56e8fed" src="https://research.nibmg.ac.in/umami/umami.js"></script>
</head>
<body>
<meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Latest compiled and minified CSS -->
        <link rel="stylesheet" href="../dbgenvoc/css/bootstrap.min.css">
        <script src="../dbgenvoc/js/jquery.min.js"></script>
        <script src="../dbgenvoc/js/popper.min.js"></script>
        <script src="../dbgenvoc/js/bootstrap.min.js"></script>

<nav class="navbar navbar-expand navbar-light fixed-top " style="height:68px; background-color:#5DADE2;" >
<!--<a class="navbar-brand font-weight-bold" href="../dbgenvoc/home.php" >
 <img src="dbgenvoc.png" alt="logo" style="width:150px;">
Oral Cancer Variants Database
</a>-->
<a class="navbar-brand font-weight-bold" href="../dbgenvoc/home.php" >
 <img src="dbgenvoc.png" alt="logo" style="width:500px;">
</a>
<div class="collapse navbar-collapse justify-content-end" id="collapsibleNavbar">
<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link font-weight-bold" href="../dbgenvoc/home.php">Home</a>
</li>
<li class="nav-item">
<a class="nav-link font-weight-bold" href="../dbgenvoc/help.php">Help</a>
</li>
<li class="nav-item">
<a class="nav-link font-weight-bold" href="../dbgenvoc/contact.php">Contact</a>
</li>
</ul>
<ul class="navbar-nav">
<li class="nav-item">
<?php
if(isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] == true){
?>
<a class="nav-link font-weight-bold" href="../dbgenvoc/logout.php"><b><?php echo htmlspecialchars($_SESSION["username"]); ?></b> log out</a>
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



<!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">-->
    
	<style type="text/css">
        body{ font: 14px sans-serif; }
        .wrapper{ width: 350px; padding: 20px; }
    </style>
    <div class="container wrapper">
        <h2>Reset Password</h2>
        <p>Please fill out this form to reset your password.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post"> 
             <div class="form-group <?php echo (!empty($username_err)) ? 'has-error' : ''; ?>">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo $username; ?>">
                <span class="help-block"><?php echo $username_err; ?></span>
            </div>

		<div class="form-group <?php echo (!empty($new_password_err)) ? 'has-error' : ''; ?>">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" value="<?php echo $new_password; ?>">
                <span class="help-block"><?php echo $new_password_err; ?></span>
            </div>
            <div class="form-group <?php echo (!empty($confirm_password_err)) ? 'has-error' : ''; ?>">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control">
                <span class="help-block"><?php echo $confirm_password_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Submit">
               <!-- <a class="btn btn-link" href="welcome.php">Cancel</a>-->
            </div>
        </form>
    </div>    
</body>
</html>
