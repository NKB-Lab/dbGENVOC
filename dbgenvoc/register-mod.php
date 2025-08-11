<?php
session_start();
require_once "config1.php";
 
$captcha=$research=$name = $email =$designation = $affiliation = $phone = $username = $password = $confirm_password = "";
$captcha_err=$researchErr=$nameErr = $emailErr = $designationErr = $affiliationErr = $phoneErr =  $username_err = $password_err = $confirm_password_err = "";
 

if($_SERVER["REQUEST_METHOD"] == "POST")
{
	$captcha=$_SESSION['code'];
	if (empty($_POST["name"])) {
	    	$nameErr = "Name is required";
  	} else {
    		$name = test_input($_POST["name"]);
    		// check if name only contains letters and whitespace
    		if (!preg_match("/^[a-zA-Z ]*$/",$name)) {
      			$nameErr = "Only letters and white space allowed";
    		}
    		else{$nameErr="";}
  	}

	if (empty($_POST["email"])) {
    		$emailErr = "Email is required";
  	} else {
  		$email = test_input($_POST["email"]);
    		// check if e-mail address is well-formed
    		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      			$emailErr = "Invalid email format";
    		}
		else{$emailErr="";}
  	}

	if (empty($_POST["designation"])) {
    		$designationErr = "Designation is required";
  	} else {
    		$designation = test_input($_POST["designation"]);
    		if (!preg_match("/^[a-zA-Z ]*$/",$designation)) {
      			$designationErr = "Only letters and white space allowed";
    		}
    		else{$designationErr="";}
  	}
	
	if (empty($_POST["affiliation"])) {
    		$affiliationErr = "Affiliation is required";
  	} else {
    		$affiliation = test_input($_POST["affiliation"]);
    		if (!preg_match("/^[a-zA-Z ]*$/",$affiliation)) {
     			$affiliationErr = "Only letters and white space allowed";
    		}
    		else{$affiliationErr="";}
  	}
	
	if (empty($_POST["phone"])) {
    		$phoneErr = "Phone number is required";
  	} else {
    		$phone = test_input($_POST["phone"]);
    		if (!preg_match("/^[0-9]{10}$/",$phone)) {
    			$phoneErr = "Please enter 10 digit numbers";
    		}
    		else{$phoneErr="";}
  	}
 
	if (empty($_POST["research"])) {
		$researchErr = "Research details is required";
  	}
	else
	{
    		$research = test_input($_POST["research"]);
    		$researchErr="";
  	}
	
	if(empty(trim($_POST["username"])))
	{
        	$username_err = "Please enter a username.";
    	}
	else{
        	$sql = "SELECT id FROM users WHERE username = ?";
        
        	if($stmt = mysqli_prepare($link, $sql)){
            		mysqli_stmt_bind_param($stmt, "s", $param_username);
           	 
           	 	$param_username = trim($_POST["username"]);
            
           	 	if(mysqli_stmt_execute($stmt)){
                		/* store result */
                		mysqli_stmt_store_result($stmt);
                
                		if(mysqli_stmt_num_rows($stmt) == 1){
                    			$username_err = "This username is already taken.";
                		} else{
                		    $username = trim($_POST["username"]);
                		}
            		} else{
                		echo "Oops! Something went wrong. Please try again later.";
            		}
        	}
         
        	mysqli_stmt_close($stmt);
    	}
    
    
	if(trim($_POST["captcha"]) == $captcha)
	{
		if(empty($nameErr) && empty($emailErr) && empty($designationErr) && empty($affiliationErr) && empty($phoneErr) && empty($researchErr) && empty($username_err) && empty($password_err) && empty($confirm_password_err)){
	
			$username = mysqli_real_escape_string($link,$_POST['username']);        
			$email = mysqli_real_escape_string($link,$_POST['email']);		
			$hash =mysqli_real_escape_string($link, md5( rand(0,1000) ));
			$password = '@#$%ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890abcdefghijklmnopqrstuvwxyz';
			$password = substr(str_shuffle($password), 0, 6);

            		$param_username = $username;
			$stmt = $link->prepare("INSERT INTO users (name,email,designation,affiliation,phone_number,research,username, password,hash) VALUES (?,?,?, ?, ?, ?, ?, ?, ?)");
			$stmt->bind_param("sssssssss", $name,$email,$designation,$affiliation,$phone, $research,$username, $password,$hash);
			$stmt->execute();
			$stmt->close();
			$link->close();

/*
			$to      = $email; 
			$subject = 'OCVDb verification';  
			$msg = '

			Thanks for your interest in ocvdb germline data.
			We will contact you with in ~30days with login credentials.
			This is an auto generated email ';

		
			$to1      = 'portal.nibmg@gmail.com' ; 
			$subject1 = 'OCVDb data request';  

	
			$details= '
			User details for internal team:
			-----------------------------
			Name: '.$name.'
		
			Email: '.$email.'
		
			Designation: '.$designation.'
		
			Affiliation: '.$affiliation.'
		
			Phone: '.$phone.'
		
			Research Details: '.$research.'
		
			';
			
			$headers = 'From: nibmg portal' . "\r\n"; // Set from headers
			mail($to, $subject, $msg, $headers);  
			mail($to1, $subject1, $details, $headers);  
 */
			echo"Redirect to login page\n";
         		//header("location: login.php");
         		header("location: registration.php");
        	} else{
                	echo "Something went wrong. Please try again later.";
            	}
	}
	else
	{
     	        $captcha_err= "Please enter valid captcha";
        }
       
       mysqli_close($link);
}


function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OCVDb Sign Up</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="../ocvdb/css/bootstrap.min.css">
        <script src="../ocvdb/js/jquery.min.js"></script>
        <script src="../ocvdb/js/popper.min.js"></script>
        <script src="../ocvdb/js/bootstrap.min.js"></script>
</head>
<body>
	
	<nav class="navbar navbar-expand-sm bg-info navbar-light fixed-top justify-content-right">
	<a class="navbar-brand" href="../ocvdb/home.php" >
	<img src="ocvdb.png" alt="logo" style="width:110px;">
	</a>
	&nbsp;&nbsp;&nbsp;
	<h2>Oral Cancer Variation Database</h2>
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

	<ul class="navbar-nav text-left">
	<li class="nav-item">
	<a class="nav-link font-weight-bold" href="../ocvdb/home.php">Home</a>
	</li>
	<li class="nav-item">
	<a class="nav-link font-weight-bold" href="../ocvdb/help.php">Help</a>
	</li>
	<li class="nav-item">
	<a class="nav-link font-weight-bold" href="../ocvdb/contact.php">Contact Us</a>
	</li>
	</ul>
	<ul class="navbar-nav">
	<li class="nav-item">
	<?php
	if(isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] == true){
	?>
	<a class="nav-link font-weight-bold" href="../ocvdb/logout.php"><b><?php echo htmlspecialchars($_SESSION["username"]); ?></b> log out</a>
	<?php
	}
	?>
	</li>
	</ul>
	<a class="navbar-brand" href="https://www.nibmg.ac.in" target="_blank">
	<img src="nibmg.png" alt="logo" style="width:100px;">
	</a>

	</nav><br><br>
	<br><br><br>

	<link rel="stylesheet" type="text/css" href="../ocvdb/css/login/bootstrap.css" /> 
	<style type="text/css">
        body{ font: 14px sans-serif; }
        .wrapper{ width: 400px; padding: 20px; }
	</style>


	<div class="container">
        <p><b>Note: </b>In order to protect the de-identification of patients or participants,  you can obtain the germline data after completing the following registration process for data access. The OCVDb data access team will review the research proposal and approve access to the data set to the qualified researchers. We will contact you within <mark>~30 days with login credentials</mark> after successful submission of this registration form.</p>
	</div>
	<div class="container wrapper">
        <h2>Sign Up</h2>
        <p>Please fill this form to create an account.</p>
        <br> 
	<form action="../../db<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
	<!--<form action="<?php //echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">-->
        <div class="form-group <?php echo (!empty($nameErr)) ? 'has-error' : ''; ?>">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo $name; ?>">
        <span class="help-block"><?php echo $nameErr; ?></span>
        </div>    
        <div class="form-group <?php echo (!empty($emailErr)) ? 'has-error' : ''; ?>">
        <label>E-mail</label>
        <input type="text" name="email" class="form-control" value="<?php echo $email; ?>">
        <span class="help-block"><?php echo $emailErr; ?></span>
        </div>    
        <div class="form-group <?php echo (!empty($designationErr)) ? 'has-error' : ''; ?>">
	<label>Designation</label>
        <input type="text" name="designation" class="form-control" value="<?php echo $designation; ?>">
        <span class="help-block"><?php echo $designationErr; ?></span>
        </div>    
        <div class="form-group <?php echo (!empty($affiliationErr)) ? 'has-error' : ''; ?>">
        <label>Affiliation</label>
        <input type="text" name="affiliation" class="form-control" value="<?php echo $affiliation; ?>">
        <span class="help-block"><?php echo $affiliationErr; ?></span>
        </div>    
        <div class="form-group <?php echo (!empty($phoneErr)) ? 'has-error' : ''; ?>">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="<?php echo $phone; ?>">
        <span class="help-block"><?php echo $phoneErr; ?></span>
        </div>    

            <div class="form-group <?php echo (!empty($researchErr)) ? 'has-error' : ''; ?>">
                <label>Research details</label>
                <textarea name="research" class="form-control" rows="6" cols="100" wrap="hard" value="<?php echo $research; ?>"></textarea>
                <span class="help-block"><?php //echo $researchErr; ?></span>
            </div>    
            <div class="form-group <?php echo (!empty($username_err)) ? 'has-error' : ''; ?>">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo $username; ?>">
                <span class="help-block"><?php //echo $username_err; ?></span>
            </div>    
	    <div class="form-group <?php echo (!empty($captcha_err)) ? 'has-error' : ''; ?>">
                <label>Enter the text as shown below<font color="red">*</font></label>
                <img src="captcha.php" /> <input type="text" name="captcha" class="form-control">
                <span class="help-block"><?php echo $captcha_err; ?></span>
            </div>
	<div class="form-group">
        	<input type="submit" class="btn btn-primary" value="Submit">
                <input type="reset" class="btn btn-default" value="Reset">
	</div>
            <p>Already have an account? <a href="login.php">Login here</a>.</p>
        </form>
    </div>    
</body>
</html>
