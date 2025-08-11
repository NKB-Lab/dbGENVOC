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

        <title>dbGENVOC Home</title>
        <link rel="stylesheet" href="../dbgenvoc/css/bootstrap.min.css"> 
        <script src="../dbgenvoc/js/jquery.min.js"></script>
        <script src="../dbgenvoc/js/popper.min.js"></script>
        <script src="../dbgenvoc/js/bootstrap.min.js"></script>
<!--
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
-->


</head>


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
<nav class="navbar navbar-expand navbar-light fixed-top" style="height:68px; background-color: #5DADE2;">
<!--<a class="navbar-brand font-weight-bold" href="../dbgenvoc/home.php" >
 <img src="dbgenvoc.png" alt="logo" style="width:150px;">
Oral Cancer Variants Database
</a>-->
<a class="navbar-brand font-weight-bold" href="../dbgenvoc/home.php" >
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
<br>

<br>
<div class="container" style="border: 0.1px solid #ccc" >
	<p class="text-dark"><h5>About Genomic Variants of Oral Cancer Database</h5></p>
	<p class="font-weight-normal">dbGENVOC, a comprehensive, flexible database framework, developed with an aim to allow potential users to access, query, browse and download clinically relevant somatic and germline variation data from Indian oral cancer patients. This database will store variant calls from various studies that uses massively parallel sequencing to generate genome-scale data. First release of dbGENVOC contains (i) ~24 million somatic and germline variants derived from whole exome sequences of 100 Indian oral cancer patients and whole genome sequences of 5 oral cancer patients from India, (ii) somatic variation data from 220 patient samples drawn from the USA and analyzed by TCGA-HNSCC project and (iii) manually curated variation data of 118 patients from recently published peer-reviewed publications. Variants were identified by the community approved best practice protocol and annotated using multiple analytic pipeline. This repository has the potential to support advances in oral cancer research and will be a major step in moving forward from simply cataloging variants to gain insight into their significance. It is freely available and will be updated frequently with variation data from additional oral cancer patients.</p>
</div>
<br><br><br>

<?php
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
?>
<div class="container">
	<p class="text-dark">Want to access dbGENVOC germline data? Please <a href="../dbgenvoc/login.php">login</a>.</p> 
</div>
<?php
}
?>
<script src="../dbgenvoc/js/jquery-1.12.4.min.js"></script>
<!--<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>-->
<script type="text/javascript">
$(document).ready(function(){
    $('.search-box input[type="text"]').on("keyup input", function(){
        var inputVal = $(this).val();
        var resultDropdown = $(this).siblings(".result");
        if(inputVal.length){
            $.get("backend-search.php", {term: inputVal}).done(function(data){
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
            $.get("backpathsearch.php", {term: inputVal}).done(function(data){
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
<form class="form-inline" name='form' method='get' action="result.php">
<!--<form class="form-inline" name='form' method='get' action="result-multiregion.php"> -->
<!--<form class="form-inline" name='form' method='get' action="result-graph2.php"> -->
<div class="container">
	<p class="text-dark"><h6>Start using Oral Cancer Variants Database site by searching for gene OR a region.</h6></p>
<div class="search-box">
<input class="form-control" autocomplete="off" type="text" size="66" name="name" id="name" placeholder="Enter gene name or multiple gene names or region">

<div class="result"></div>
</div>
        <button class="btn btn-secondary" height="25px" type="submit">Search</button>
	<p class="font-weight-bold">Example Search:</p>
	<p class="text-dark">Gene: &nbsp;<a href="../dbgenvoc/result.php?name=fat1">FAT1</a></p> 
	<p class="text-dark">Multiple genes: &nbsp;<a href="../dbgenvoc/result.php?name=TP53+BRCA2+NOTCH1">TP53 BRCA2 NOTCH1</a></p> 
	<p class="text-dark">Region: &nbsp;<a href="../dbgenvoc/result.php?name=chr1%3A915188-1015188">chr1:915188-1015188</a> </p> 
	<!--<p class="text-dark">Multi-region: &nbsp;<a href="../dbgenvoc/result.php?name=chr1%3A915188-915298%2Cchr13%3A32910626-32910736%2Cchr17%3A7577094-7577204">chr1:915188-915298,chr13:32910626-32910736,chr17:7577094-7577204</a> or <a href="../dbgenvoc/result.php?name=chr1%3A915858%2C+chr2%3A179439275%2C+chr13%3A32910773">chr1:915858,chr2:179439275,chr13:32910773</a></p>--> 
<!--	<p class="text-dark">Multi-sites: &nbsp;<a href="../dbgenvoc/result.php?name=chr1%3A915858%2C+chr2%3A179439275%2C+chr13%3A32910773">chr1:915858,chr2:179439275,chr13:32910773</a></p> 
-->

<p class="text-dark">Multi-sites: &nbsp;<a href="../dbgenvoc/result.php?name=chr11%3A534289%2C+chr17%3A7578406%2C+chr17%3A7577538%2C+chr17%3A7577120">chr11:534289,chr17:7578406,chr17:7577538,chr17:7577120</a></p>

</div>
<br>
</form>

<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>

<script>
//var pathway_var=<?php print json_encode($_SESSION['pathway']); ?>;
//$(document).ready(function(){
//if(pathway_var !==""){
//$("#screen").load('pathgene1.php')
//return;}
//else {
//setInterval(function(){
//$("#screen").load('pathgene1.php')
//}, 10);}
//});
</script>


<div class="container">
<form name='form' method='get' action="result.php">
        <p><h6 class="font-weight-bold">Query dbGENVOC by pathway:</h6></p>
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

