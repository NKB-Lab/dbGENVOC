<?php
session_start();
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: home.php");
    exit;
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registration request</title>
        <link rel="stylesheet" href="../dbgenvoc/css/bootstrap.min.css">
        <script src="../dbgenvoc/js/jquery.min.js"></script>
        <script src="../dbgenvoc/js/popper.min.js"></script>
        <script src="../dbgenvoc/js/bootstrap.min.js"></script> 
<!-- <link rel="stylesheet" type="text/css" href="../dbgenvoc/css/login/bootstrap.css" />-->
</head>
<body>
<nav class="navbar navbar-expand navbar-light fixed-top" style="height:68px; background-color: #5DADE2;">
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
<a class="nav-link font-weight-bold" href="../dbgenvoc/contact.php">Contact Us</a>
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

</nav>
<br><br><br><br><br><br><br><br>
	
<div class="container" style="border: 0.01px solid #ccc" >
        <p class="font-weight-bold">
We appreciate your interest in dbGENVOC germline data. The dbGENVOC Data Access Committee (DACO) will review the research proposal and determine whether access can be provided. The procedure of determination normally is about <mark>five working days</mark>, after submission of the registration form.  We will contact you with login credentials through email:<a href="#">dbgenvoc-daco@nibmg.ac.in</a> after successful fulfillment of all the requirements. Thank you.</p>

</p>
    </div>    
<br><br><br><br><br><br><br><br><br><br>
</body>
</html>
