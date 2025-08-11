<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style type="text/css">
        body{ font: 14px sans-serif; }
        .wrapper{ width: 350px; padding: 20px; }
    </style>
</head>

<body>
    
<div id="wrap">

<?php
require_once "config1.php";
         
//    $con=new mysqli("localhost", "cancerdb", "cancer123","userdb");
//if(!$con){ die(mysql_error());} // Connect to database server(localhost) with username and password.
   //mysql_select_db("registrations") or die(mysql_error()); // Select registration database.

  if(isset($_GET['email']) && !empty($_GET['email']) AND isset($_GET['hash']) && !empty($_GET['hash'])){
    // Verify data
	$email = mysqli_real_escape_string($link,$_GET['email']); // Set email variable
    	$hash = mysqli_real_escape_string($link,$_GET['hash']); // Set hash variable
	$search = mysqli_query($link,"SELECT email, hash, active FROM users WHERE email='".$email."' AND hash='".$hash."' AND active='0'");
// or die(mysql_error()); 
//if(!$search){ die(mysql_error());} // Connect to database server(localhost) with username and password.
$match  = mysqli_num_rows($search);
 
//echo $match;
if($match > 0){
        // We have a match, activate the account
        mysqli_query($link, "UPDATE users SET active='1' WHERE email='".$email."' AND hash='".$hash."' AND active='0'");
// or die(mysql_error());
        echo '<div class="statusmsg">Your account has been activated, you can now <a href="login.php">login</a></div>';
    }else{
        // No match -> invalid url or account has already been activated.
        echo '<div class="statusmsg">The url is either invalid or you already have activated your account.</div>';
    }

}else{
    // Invalid approach
 echo '<div class="statusmsg">Invalid approach, please use the link that has been send to your email.</div>';
}
        ?>
 
         
    </div>

</body>
</html>
