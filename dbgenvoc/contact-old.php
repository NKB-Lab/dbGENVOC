<?php
session_start();
require_once "config1.php";

$captcha=$feedback=$name = $email= "";
$captcha_err=$feedbackErr=$nameErr = $emailErr = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
        $captcha=$_SESSION['code'];
        if (empty($_POST["name"])) {
                $nameErr = "Name is required";
        } else {
                $name = test_input($_POST["name"]);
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
	if (empty($_POST["feedback"])) {
                $feedbackErr = "Please enter text";
        }
        else
        {
                $feedback = test_input($_POST["feedback"]);
                $feedbackErr="";
        }

 if(trim($_POST["captcha"]) == $captcha)
 {
	if(empty($nameErr) && empty($emailErr) && empty($feedbackErr))
	{
        	$email = mysqli_real_escape_string($link,$_POST['email']);
                $stmt = $link->prepare("INSERT INTO feedback (name,email,feedback) VALUES (?,?,?)");
                $stmt->bind_param("sss", $name,$email,$feedback);
                $stmt->execute();
                $stmt->close();
                $link->close();
                $to = 'portal.nibmg@gmail.com' ;
                $subject = 'dbgenvoc feedback';
		$message = '
 	        
                        ------------------------
                        Name: '.$name.'
                        Email: '.$email.'
                        Feedback: '.$feedback.'
                        ------------------------
 
                        ';
		$headers = 'dbgenvoc Feedback' . "\r\n"; 
                mail($to, $subject, $message, $headers);
		header("location: contact.php");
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

<html lang="en">
<head>
 <title>dbgenvoc Contact</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../dbgenvoc/css/bootstrap.min.css">
 <script src="../dbgenvoc/js/jquery.min.js"></script>
 <script src="../dbgenvoc/js/popper.min.js"></script>
<script src="../dbgenvoc/js/bootstrap.min.js"></script>
</head>

<body>
<nav class="navbar navbar-expand navbar-light fixed-top" style="height:90px; background-color: #5DADE2;" >
<a class="navbar-brand" href="../dbgenvoc/home.php" >
 <img src="dbgenvoc.png" alt="logo" style="width:120px;">
</a>
<h4><b>Oral Cancer Variants Database</b></h4>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>

<div class="collapse navbar-collapse justify-content-end" id="collapsibleNavbar">

<ul class="navbar-nav text-right">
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

</nav>
<br><br><br><br><br>


<link rel="stylesheet" type="text/css" href="../dbgenvoc/css/login/bootstrap.css" />
	<style type="text/css">
        body{ font: 14px sans-serif; }
        .wrapper{ width: 500px; padding: 20px; }
        </style>

<div class="container wrapper">
<h3>Contact Details</h3>
</div>
<div class="container wrapper">
<div class="row">
<div class="col">
<p style="color:black">Address:</p>
<p style="color:black">NATIONAL INSTITUTE OF BIOMEDICAL GENOMICS</p>

<p style="color:black">P.O.: N.S.S., Kalyani 741251, West Bengal, INDIA<p>
<br>
<p style="color:black">Maintained By:</p>
<p style="color:blue;">sanchari06@gmail.com</p>
<br>
<p style="color:black">Correspondence:</p>
<p style="color:blue;">nkb1@nibmg.ac.in</p>
</div>
</div>
</div>
<!--Feedback section-->
<hr>
<div class="container wrapper">
<h4>Feedback for dbgenvoc</h4>
</div>

<div class="container wrapper">
<form action="../../db<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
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
	<div class="form-group <?php echo (!empty($feedbackErr)) ? 'has-error' : ''; ?>">
        	<label>Please make suggestions or feedback</label>
        	<textarea name="feedback" class="form-control" rows="9" cols="200" wrap="hard" value="<?php echo $feedback; ?>"></textarea>
        </div>
 	<div class="form-group <?php echo (!empty($captcha_err)) ? 'has-error' : ''; ?>">
        	<label>Enter the text as shown below<font color="red">*</font></label>
        	<!--img src="captcha-test.php" /> <input type="text" name="captcha" class="form-control">-->
        	<img src="captcha.php" /> <input type="text" name="captcha" class="form-control">
        	<span class="help-block"><?php echo $captcha_err; ?></span>
            </div>
        <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Submit">
        </div>
</form>
   </div>



</body>
</html>

