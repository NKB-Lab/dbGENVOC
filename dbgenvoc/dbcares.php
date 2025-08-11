<?php
session_start();
//$_SESSION["pathgene"]="";
//$_SESSION["pathway"]="";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>OCVDb Home</title>
<!--        <link rel="stylesheet" href="../ocvdb/css/bootstrap.min.css"> -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
        <script src="ocvdb/js/jquery.min.js"></script>
        <script src="ocvdb/js/popper.min.js"></script>
        <script src="ocvdb/js/bootstrap.min.js"></script>
<!--
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
-->


</head>
input {
  margin: 10px;
  direction: rtl;
}


<style type="text/css">
    body{
        font-family: Arail, sans-serif;
    }
    .search-box{
        width: 600px;
        position: relative;
        display: inline-block;
        font-size: 14px;
    }
    .search-box input[type="text"]{
        height: 32px;
        padding: 5px 10px;
        border: 1px solid #CCCCCC;
        font-size: 14px;
    }
    .result{
        position: absolute;
        z-index: 999;
        top: 100%;
        left: 0;
    }
    .search-box input[type="text"], .result{
        width: 100%;
        box-sizing: border-box;
    }
    .result p{
        margin: 0;
        padding: 7px 10px;
        border: 0.1px solid #CCCCCC;
        border-top: none;
        cursor: pointer;
        background: #ffffff;
    }
    .result p:hover{
      background: #f2f2f2;
        //background: #00ff00;

    }
</style>

<style type="text/css">
    body{
        font-family: Arail, sans-serif;
    }
    .search-box1{
        width: 600px;
        position: relative;
        display: inline-block;
        font-size: 14px;
    }
    .search-box1 input[type="text"]{
        height: 132px;
        padding: 5px 10px;
        border: 1px solid #CCCCCC;
        font-size: 12px;
      
    }
    .result1{
        position: absolute;
        z-index: 999;
        top: 100%;
        left: 0;

    }
    .search-box1 input[type="text"], .result1{
        width: 100%;
        box-sizing: border-box;

    }
    .result1 p{
        margin: 0;
        padding: 7px 10px;
        border: 0.1px solid #CCCCCC;
        border-top: none;
        cursor: pointer;
        background: #ffffff;
	word-break: break-all;
 
   }
    .result1 p:{
      background: #f2f2f2;
    }
</style>


<body>
<!--<div class="container">-->
<nav class="navbar navbar-expand-sm bg-info navbar-light fixed-top justify-content-right">
<h1>Database of Cancer Genome Variants (dbCARES)</h1>
</nav>
<nav class="navbar navbar-expand-sm fixed-top bg-light navbar-light">
  <ul class="navbar-nav">
    <li class="nav-item active">
      <a class="nav-link" href="http://research.nibmg.ac.in/db/ocvdb/">OCVDb</a>
    </li>
    <li class="nav-item">
      <a class="nav-link disabled" href="#">Other cancer</a>
    </li>
    <li class="nav-item">
      <a class="nav-link disabled" href="#">Other Cancer</a>
    </li>
    <li class="nav-item">
      <a class="nav-link disabled" href="#">Other Cancer</a>
    </li>
  </ul>
</nav>

<nav class="navbar navbar-expand-md bg-info navbar-light fixed-top justify-content-right">
<a class="navbar-brand" href="ocvdb/home.php" >
 <img src="ocvdb.png" alt="logo" style="width:200px;">
</a>
&nbsp;&nbsp;&nbsp;
<h2>Oral Cancer Variation Database</h2>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>
  
<div class="collapse navbar-collapse" id="collapsibleNavbar">
<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link font-weight-bold" href="ocvdb/home.php">Home</a>
</li>
<li class="nav-item">
<a class="nav-link font-weight-bold" href="ocvdb/help.php">Help</a>
</li>
<li class="nav-item">
<a class="nav-link font-weight-bold" href="ocvdb/contact.php">Contact Us</a>
</li>    
<li class="nav-item">
<?php
if(isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] == true){
?>
<a class="nav-link font-weight-bold" href="ocvdb/logout.php"><b><?php echo htmlspecialchars($_SESSION["username"]); ?></b> log out</a>

<?php
}
?>
</li>

</ul></div>

<a class="navbar-brand" href="https://www.nibmg.ac.in" target="_blank">
 <img src="nibmg.png" alt="logo" style="width:100px;">
</a>
</nav><br><br>
<br><br><br>
<br>

<br>
<div class="container" style="border: 0.1px solid #ccc" >
	<p class="text-dark"><h5>About Oral Cancer Variation Database</h5></p>
	<p class="font-weight-normal">OCVDB, a comprehensive, flexible browser framework, developed with an aim to allow potential users to access, query, browse and download clinically relevant somatic and germline variation data from Indian oral cancer patients. This database will store variant calls from various studies that uses massively parallel sequencing to generate genome-scale data. First release of OCVDB contains a total of 100 Indian oral cancer patient’s exome and 5 patient’s whole genome variant data to create a resource of ~24 million somatic and germline variant data. Variants were identified by the community approved best practice protocol and annotated using multiple analytic pipeline. This repository has the potential to support advances in oral cancer research study and will be a major step in moving forward from simply cataloging variants to gain insight into their significance. It is freely available and will be updated frequently with variation data from additional oral cancer patients.</p>
</div>
<br><br><br>

<?php
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
?>
<div class="container">
	<p class="text-dark">Want to access OCVDB germline data? Please <a href="ocvdb/login.php">login</a>.</p> 
</div>
<?php
}
?>
<script src="ocvdb/js/jquery-1.12.4.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('.search-box input[type="text"]').on("keyup input", function(){
        var inputVal = $(this).val();
        var resultDropdown = $(this).siblings(".result");
        if(inputVal.length){
            $.get("ocvdb/backend-search.php", {term: inputVal}).done(function(data){
                resultDropdown.html(data);
            });
        } else{
            resultDropdown.empty();
        }
    });
  
    $(document).on("click", ".result p", function(){
        $(this).parents(".search-box").find('input[type="text"]').val($(this).text());
        $(this).parent(".result").empty();
    });
});
</script>

<script type="text/javascript">
$(document).ready(function(){
  $('.search-box1 input[type="text"]').on("keyup input", function(){
       var inputVal = $(this).val();
        var resultDropdown = $(this).siblings(".result1");
        if(inputVal.length){
            $.get("ocvdb/backpathsearch.php", {term: inputVal}).done(function(data){
                resultDropdown.html(data);
            });
        } else{
            resultDropdown.empty();
        }
    });

    $(document).on("click", ".result1 p", function(){
        $(this).parents(".search-box1").find('input[type="text"]').val($(this).text());
       $(this).parent(".result1").empty();
    });
});
</script>

<br>
<form class="form-inline" name='form' method='get' action="ocvdb/result.php">
<!--<form class="form-inline" name='form' method='get' action="result-multiregion.php"> -->
<!--<form class="form-inline" name='form' method='get' action="result-graph2.php"> -->
<div class="container">
	<p class="text-dark"><h6>Start using Oral Cancer Variation Database site by searching for gene OR a region.</h6></p>
<div class="search-box">
<input class="form-control" autocomplete="off" type="text" size="66" name="name" id="name" placeholder="Enter gene name or multiple gene names or region">

<div class="result"></div>
</div>
        <button class="btn btn-secondary" height="25px" type="submit">Search</button>
	<p class="font-weight-bold">Example Search:</p>
	<p class="text-dark">Gene: &nbsp;<a href="ocvdb/result.php?name=fat1">FAT1</a></p> 
	<p class="text-dark">Multiple genes: &nbsp;<a href="ocvdb/result.php?name=TP53+BRCA2+NOTCH1">TP53 BRCA2 NOTCH1</a></p> 
	<p class="text-dark">Region: &nbsp;<a href="ocvdb/result.php?name=chr1%3A915188-1015188">chr1:915188-1015188</a> </p> 
	<!--<p class="text-dark">Multi-region: &nbsp;<a href="../ocvdb/result.php?name=chr1%3A915188-915298%2Cchr13%3A32910626-32910736%2Cchr17%3A7577094-7577204">chr1:915188-915298,chr13:32910626-32910736,chr17:7577094-7577204</a> or <a href="../ocvdb/result.php?name=chr1%3A915858%2C+chr2%3A179439275%2C+chr13%3A32910773">chr1:915858,chr2:179439275,chr13:32910773</a></p>--> 
	<p class="text-dark">Multi-sites: &nbsp;<a href="ocvdb/result.php?name=chr11%3A534289%2C+chr17%3A7578406%2C+chr17%3A7577538%2C+chr17%3A7577120">chr11:534289,chr17:7578406,chr17:7577538,chr17:7577120</a></p> 

</div>
<br>
</form>

<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>



<div class="container">
<form name='form' method='get' action="ocvdb/result.php">
        <p><h6 class="font-weight-bold">Query OCVDb by pathway:</h6></p>
<div class="form-group">
<div class="search-box1">
<input class="form-control" align="top" autocomplete="off" type="text" name="name" id="path" placeholder="Enter pathway">
<div class="result1"></div>
</div>
</div>
<!--
<div class="form-group" id="screen">
</div>
-->
 <br> <br> 
 <button class="btn btn-secondary"  height="25px" type="submit">Search</button>
<button class="btn btn-secondary"  height="25px" type="reset" value="Reset">Reset</button>

</form>
</div>

<br><br><br>

<?php
$_SESSION["load"]=0;
?>
</body>
 </html>
<?php
session_start()
?>

