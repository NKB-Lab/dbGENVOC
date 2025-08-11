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

<style type="text/css">
    body{
        font-family: Arail, sans-serif;
    }
    .search-box2{
        width: 600px;
        position: relative;
        display: inline-block;
        font-size: 14px;
    }
    .search-box2 input[type="text"]{
        height: 32px;
        padding: 5px 10px;
        border: 1px solid #CCCCCC;
        font-size: 14px;
    }
    .result2{
        position: absolute;
        z-index: 999;
        top: 100%;
        left: 0;
    }
    .search-box2 input[type="text"], .result{
        width: 100%;
        box-sizing: border-box;
    }
    .result2 p{
        margin: 0;
        padding: 7px 10px;
        border: 0.1px solid #CCCCCC;
        border-top: none;
        cursor: pointer;
        background: #ffffff;
    }
    .result2 p:hover{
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


<script type="text/javascript">
$(document).ready(function(){
  $('.search-box2 input[type="text"]').on("keyup input", function(){
       var inputVal = $(this).val();
        var resultDropdown = $(this).siblings(".result2");
        if(inputVal.length){
            $.get("samplesearch.php", {term: inputVal}).done(function(data){
                resultDropdown.html(data);
            });
        } else{
            resultDropdown.empty();
        }
    });

    $(document).on("click", ".result2 p", function(){
        $(this).parents(".search-box2").find('input[type="text"]').val($(this).text());
       $(this).parent(".result2").empty();
    });
});
</script>


<br>
<form class="form-inline" name='form' method='get' action="result2may.php">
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

<style>
.dropbtn {
  background-color: #3498DB;
  color: white;
  padding: 10px;
  font-size: 14px;
  border: none;
}

.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
overflow: auto;
  display: block;
}

.dropdown-content a:hover {background-color: #ddd;}

.dropdown:hover .dropdown-content {display: block;}

.dropdown:hover .dropbtn {background-color: #3498DB;}
</style>
<!--<div class="container">-->
<form name='form' method='get' action="result-sample.php">
<div class="container">
<div class="dropdown">
<!--        <p class="text-dark">Patient's id:&nbsp;-->
	<p class="text-dark">Patient's id:&nbsp;<a href="../dbgenvoc/result.php?name=NIBMG-S501-GB">NIBMG-S501-GB</a>, &nbsp;<a href="../dbgenvoc/result.php?name=TCGA-BA-4074-01A-01D">TCGA-BA-4074-01A-01D</a>, &nbsp;<a href="../dbgenvoc/result.php?name=OT48">OT48</a>
&nbsp;
  <button class="dropbtn">Patient id list</button</p>
  <div class="dropdown-content">
<a href="../dbgenvoc/result.php?name=NIBMG-D810-GB">NIBMG-D810-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-L115-GB">NIBMG-L115-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Y001-GB">NIBMG-Y001-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-I360-GB">NIBMG-I360-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-H421-GB">NIBMG-H421-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-F316-GB">NIBMG-F316-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-V479-GB">NIBMG-V479-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-E338-GB">NIBMG-E338-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-W904-GB">NIBMG-W904-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-S010-GB">NIBMG-S010-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-S985-GB">NIBMG-S985-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-X734-GB">NIBMG-X734-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-D806-GB">NIBMG-D806-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-X635-GB">NIBMG-X635-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-X876-GB">NIBMG-X876-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-C253-GB">NIBMG-C253-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Y207-GB">NIBMG-Y207-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-B034-GB">NIBMG-B034-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-N017-GB">NIBMG-N017-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-U837-GB">NIBMG-U837-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-D314-GB">NIBMG-D314-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-W253-GB">NIBMG-W253-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Y005-GB">NIBMG-Y005-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-J688-GB">NIBMG-J688-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-P481-GB">NIBMG-P481-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-M387-GB">NIBMG-M387-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Q273-GB">NIBMG-Q273-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-O651-GB">NIBMG-O651-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-C978-GB">NIBMG-C978-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-L819-GB">NIBMG-L819-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-X769-GB">NIBMG-X769-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-O481-GB">NIBMG-O481-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-T839-GB">NIBMG-T839-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-J830-GB">NIBMG-J830-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-S202-GB">NIBMG-S202-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-D711-GB">NIBMG-D711-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-P838-GB">NIBMG-P838-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-D489-GB">NIBMG-D489-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-V635-GB">NIBMG-V635-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Q595-GB">NIBMG-Q595-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-M832-GB">NIBMG-M832-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-V698-GB">NIBMG-V698-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Q340-GB">NIBMG-Q340-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-C761-GB">NIBMG-C761-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-V349-GB">NIBMG-V349-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-A543-GB">NIBMG-A543-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-K586-GB">NIBMG-K586-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-I085-GB">NIBMG-I085-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-U579-GB">NIBMG-U579-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-H104-GB">NIBMG-H104-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-H417-GB">NIBMG-H417-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-G124-GB">NIBMG-G124-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-I167-GB">NIBMG-I167-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-S975-GB">NIBMG-S975-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-R677-GB">NIBMG-R677-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-H721-GB">NIBMG-H721-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-X817-GB">NIBMG-X817-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-D014-GB">NIBMG-D014-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-A511-GB">NIBMG-A511-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-C277-GB">NIBMG-C277-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-A836-GB">NIBMG-A836-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-I523-GB">NIBMG-I523-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-F820-GB">NIBMG-F820-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Q441-GB">NIBMG-Q441-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Z209-GB">NIBMG-Z209-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-L801-GB">NIBMG-L801-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-C151-GB">NIBMG-C151-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-K046-GB">NIBMG-K046-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Y040-GB">NIBMG-Y040-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-V930-GB">NIBMG-V930-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-N917-GB">NIBMG-N917-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-S501-GB">NIBMG-S501-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Y171-GB">NIBMG-Y171-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-U346-GB">NIBMG-U346-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-J817-GB">NIBMG-J817-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Y835-GB">NIBMG-Y835-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Y365-GB">NIBMG-Y365-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Z994-GB">NIBMG-Z994-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Z326-GB">NIBMG-Z326-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-V963-GB">NIBMG-V963-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-S368-GB">NIBMG-S368-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-T138-GB">NIBMG-T138-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-F730-GB">NIBMG-F730-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-J572-GB">NIBMG-J572-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-L997-GB">NIBMG-L997-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-T319-GB">NIBMG-T319-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-E123-GB">NIBMG-E123-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-C109-GB">NIBMG-C109-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-E544-GB">NIBMG-E544-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-G378-GB">NIBMG-G378-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Z979-GB">NIBMG-Z979-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-N671-GB">NIBMG-N671-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-A369-GB">NIBMG-A369-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-T190-GB">NIBMG-T190-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-F693-GB">NIBMG-F693-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-C788-GB">NIBMG-C788-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-W357-GB">NIBMG-W357-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-M104-GB">NIBMG-M104-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-P214-GB">NIBMG-P214-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-K245-GB">NIBMG-K245-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-T640-GB">NIBMG-T640-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-M411-GB">NIBMG-M411-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-Q715-GB">NIBMG-Q715-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-P453-GB">NIBMG-P453-GB</a>
<a href="../dbgenvoc/result.php?name=NIBMG-X240-GB">NIBMG-X240-GB</a>
<a href="../dbgenvoc/result.php?name=TCGA-4P-AA8J-01A-11D">TCGA-4P-AA8J-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BA-4074-01A-01D">TCGA-BA-4074-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BA-4075-01A-01D">TCGA-BA-4075-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BA-5557-01A-01D">TCGA-BA-5557-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BA-6873-01A-11D">TCGA-BA-6873-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BA-7269-01A-11D">TCGA-BA-7269-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BA-A6DB-01A-11D">TCGA-BA-A6DB-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BA-A6DE-01A-22D">TCGA-BA-A6DE-01A-22D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BA-A6DG-01A-21D">TCGA-BA-A6DG-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BB-4224-01A-01D">TCGA-BB-4224-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BB-A6UO-01A-12D">TCGA-BB-A6UO-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-C9-A47Z-01A-11D">TCGA-C9-A47Z-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-C9-A480-01A-12D">TCGA-C9-A480-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4725-01A-01D">TCGA-CN-4725-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4733-01A-02D">TCGA-CN-4733-01A-02D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4736-01A-01D">TCGA-CN-4736-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4737-01A-01D">TCGA-CN-4737-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4742-01A-02D">TCGA-CN-4742-01A-02D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-5367-01A-01D">TCGA-CN-5367-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-5370-01A-01D">TCGA-CN-5370-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-6017-01A-11D">TCGA-CN-6017-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-6019-01A-11D">TCGA-CN-6019-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-6024-01A-11D">TCGA-CN-6024-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-6996-01A-11D">TCGA-CN-6996-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-6998-01A-23D">TCGA-CN-6998-01A-23D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-A640-01A-21D">TCGA-CN-A640-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-5325-01A-01D">TCGA-CQ-5325-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-5327-01A-01D">TCGA-CQ-5327-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-5329-01A-01D">TCGA-CQ-5329-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-5330-01A-01D">TCGA-CQ-5330-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-5333-01A-01D">TCGA-CQ-5333-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-6219-01A-11D">TCGA-CQ-6219-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-6221-01A-11D">TCGA-CQ-6221-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-6222-01A-11D">TCGA-CQ-6222-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-6224-01A-11D">TCGA-CQ-6224-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-6225-01A-11D">TCGA-CQ-6225-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-6229-01A-11D">TCGA-CQ-6229-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-7065-01A-11D">TCGA-CQ-7065-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-A4CE-01A-11D">TCGA-CQ-A4CE-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-A4CH-01A-11D">TCGA-CQ-A4CH-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-6488-01A-12D">TCGA-CR-6488-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-6493-01A-11D">TCGA-CR-6493-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7372-01A-11D">TCGA-CR-7372-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7382-01A-11D">TCGA-CR-7382-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7390-01A-11D">TCGA-CR-7390-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7391-01A-11D">TCGA-CR-7391-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7392-01A-11D">TCGA-CR-7392-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7394-01A-11D">TCGA-CR-7394-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7397-01A-11D">TCGA-CR-7397-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7401-01A-11D">TCGA-CR-7401-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-5970-01A-11D">TCGA-CV-5970-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-5971-01A-11D">TCGA-CV-5971-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-5973-01A-11D">TCGA-CV-5973-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-5976-01A-11D">TCGA-CV-5976-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-5977-01A-11D">TCGA-CV-5977-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-5979-01A-11D">TCGA-CV-5979-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6003-01A-11D">TCGA-CV-6003-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6433-01A-11D">TCGA-CV-6433-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6436-01A-11D">TCGA-CV-6436-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6441-01A-11D">TCGA-CV-6441-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6933-01A-11D">TCGA-CV-6933-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6934-01A-11D">TCGA-CV-6934-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6939-01A-11D">TCGA-CV-6939-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6941-01A-11D">TCGA-CV-6941-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6945-01A-11D">TCGA-CV-6945-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6951-01A-11D">TCGA-CV-6951-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6952-01A-11D">TCGA-CV-6952-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6954-01A-11D">TCGA-CV-6954-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6956-01A-21D">TCGA-CV-6956-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6959-01A-11D">TCGA-CV-6959-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6961-01A-21D">TCGA-CV-6961-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7103-01A-21D">TCGA-CV-7103-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7104-01A-11D">TCGA-CV-7104-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7180-01A-11D">TCGA-CV-7180-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7236-01A-11D">TCGA-CV-7236-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7238-01A-11D">TCGA-CV-7238-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7243-01A-11D">TCGA-CV-7243-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7255-01A-11D">TCGA-CV-7255-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7438-01A-21D">TCGA-CV-7438-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7446-01A-11D">TCGA-CV-7446-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A45P-01A-11D">TCGA-CV-A45P-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A45R-01A-11D">TCGA-CV-A45R-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A45T-01A-11D">TCGA-CV-A45T-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A465-01A-11D">TCGA-CV-A465-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A6JO-01B-11D">TCGA-CV-A6JO-01B-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A6JT-01A-11D">TCGA-CV-A6JT-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A6JU-01A-11D">TCGA-CV-A6JU-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A6K0-01B-21D">TCGA-CV-A6K0-01B-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CX-7085-01A-21D">TCGA-CX-7085-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-D6-6515-01A-21D">TCGA-D6-6515-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-D6-6823-01A-11D">TCGA-D6-6823-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-D6-6825-01A-21D">TCGA-D6-6825-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-D6-8569-01A-11D">TCGA-D6-8569-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-D6-A4Z9-01A-11D">TCGA-D6-A4Z9-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-D6-A4ZB-01A-11D">TCGA-D6-A4ZB-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-D6-A6EM-01A-21D">TCGA-D6-A6EM-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-DQ-5624-01A-01D">TCGA-DQ-5624-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-DQ-5625-01A-01D">TCGA-DQ-5625-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-DQ-5630-01A-01D">TCGA-DQ-5630-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-DQ-5631-01A-01D">TCGA-DQ-5631-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-DQ-7592-01A-11D">TCGA-DQ-7592-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-F7-A50G-01A-11D">TCGA-F7-A50G-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-F7-A50J-01A-21D">TCGA-F7-A50J-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-F7-A61S-01A-11D">TCGA-F7-A61S-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-F7-A61W-01A-11D">TCGA-F7-A61W-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-H7-A6C4-01A-11D">TCGA-H7-A6C4-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-HD-7831-01A-11D">TCGA-HD-7831-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-HD-8634-01A-11D">TCGA-HD-8634-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-HD-8635-01A-11D">TCGA-HD-8635-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-HD-A6HZ-01A-12D">TCGA-HD-A6HZ-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-IQ-A61E-01A-22D">TCGA-IQ-A61E-01A-22D</a>
<a href="../dbgenvoc/result.php?name=TCGA-IQ-A61H-01A-11D">TCGA-IQ-A61H-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-IQ-A61J-01A-11D">TCGA-IQ-A61J-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-IQ-A61K-01A-11D">TCGA-IQ-A61K-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-IQ-A61L-01A-11D">TCGA-IQ-A61L-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-IQ-A6SG-01A-12D">TCGA-IQ-A6SG-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-IQ-A6SH-01A-12D">TCGA-IQ-A6SH-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-KU-A6H8-01A-21D">TCGA-KU-A6H8-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-MT-A51X-01A-11D">TCGA-MT-A51X-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-MT-A67A-01A-11D">TCGA-MT-A67A-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-P3-A5QA-01A-11D">TCGA-P3-A5QA-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-QK-A652-01A-11D">TCGA-QK-A652-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-QK-AA3K-01A-11D">TCGA-QK-AA3K-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-T2-A6WX-01A-12D">TCGA-T2-A6WX-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-T2-A6WZ-01A-21D">TCGA-T2-A6WZ-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-UF-A7JS-01A-11D">TCGA-UF-A7JS-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-UP-A6WW-01A-12D">TCGA-UP-A6WW-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-WA-A7H4-01A-21D">TCGA-WA-A7H4-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BA-5151-01A-01D">TCGA-BA-5151-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4726-01A-01D">TCGA-CN-4726-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4731-01A-01D">TCGA-CN-4731-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4734-01A-01D">TCGA-CN-4734-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-A63V-01A-11D">TCGA-CN-A63V-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-5334-01A-01D">TCGA-CQ-5334-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-6220-01A-11D">TCGA-CQ-6220-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-7064-01A-11D">TCGA-CQ-7064-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-A4C6-01A-11D">TCGA-CQ-A4C6-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-A4CG-01A-11D">TCGA-CQ-A4CG-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-A4CI-01A-11D">TCGA-CQ-A4CI-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6940-01A-11D">TCGA-CV-6940-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A464-01A-11D">TCGA-CV-A464-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-D6-A6EN-01A-11D">TCGA-D6-A6EN-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-DQ-7588-01A-11D">TCGA-DQ-7588-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-F7-A624-01A-22D">TCGA-F7-A624-01A-22D</a>
<a href="../dbgenvoc/result.php?name=TCGA-H7-8501-01A-11D">TCGA-H7-8501-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-HD-A4C1-01A-11D">TCGA-HD-A4C1-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-IQ-7631-01A-11D">TCGA-IQ-7631-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-P3-A6T2-01A-11D">TCGA-P3-A6T2-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-QK-A6IG-01A-11D">TCGA-QK-A6IG-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-UF-A7JA-01A-12D">TCGA-UF-A7JA-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-UF-A7JD-01A-11D">TCGA-UF-A7JD-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BB-A5HU-01A-11D">TCGA-BB-A5HU-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-BB-A5HZ-01A-21D">TCGA-BB-A5HZ-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4728-01A-01D">TCGA-CN-4728-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4729-01A-01D">TCGA-CN-4729-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-4740-01A-01D">TCGA-CN-4740-01A-01D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-6018-01A-11D">TCGA-CN-6018-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-6020-01A-11D">TCGA-CN-6020-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CN-6994-01A-11D">TCGA-CN-6994-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-6227-01A-11D">TCGA-CQ-6227-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-7071-01A-12D">TCGA-CQ-7071-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CQ-A4CD-01A-21D">TCGA-CQ-A4CD-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-6471-01A-11D">TCGA-CR-6471-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-6484-01A-11D">TCGA-CR-6484-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7365-01A-11D">TCGA-CR-7365-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7367-01A-11D">TCGA-CR-7367-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7368-01A-11D">TCGA-CR-7368-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7369-01A-11D">TCGA-CR-7369-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7373-01A-11D">TCGA-CR-7373-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7376-01A-11D">TCGA-CR-7376-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7377-01A-11D">TCGA-CR-7377-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7379-01A-11D">TCGA-CR-7379-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7380-01A-11D">TCGA-CR-7380-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7386-01A-11D">TCGA-CR-7386-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CR-7395-01A-11D">TCGA-CR-7395-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-5966-01A-11D">TCGA-CV-5966-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6937-01A-11D">TCGA-CV-6937-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6938-01A-11D">TCGA-CV-6938-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6942-01A-21D">TCGA-CV-6942-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6955-01A-11D">TCGA-CV-6955-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-6960-01A-41D">TCGA-CV-6960-01A-41D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7090-01A-11D">TCGA-CV-7090-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7091-01A-11D">TCGA-CV-7091-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7095-01A-21D">TCGA-CV-7095-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7097-01A-11D">TCGA-CV-7097-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7099-01A-41D">TCGA-CV-7099-01A-41D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7100-01A-11D">TCGA-CV-7100-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7178-01A-21D">TCGA-CV-7178-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7183-01A-11D">TCGA-CV-7183-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7252-01A-11D">TCGA-CV-7252-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7253-01A-11D">TCGA-CV-7253-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7254-01A-11D">TCGA-CV-7254-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7263-01A-11D">TCGA-CV-7263-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7411-01A-11D">TCGA-CV-7411-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7413-01A-11D">TCGA-CV-7413-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7414-01A-11D">TCGA-CV-7414-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7416-01A-11D">TCGA-CV-7416-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7423-01A-11D">TCGA-CV-7423-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7425-01A-11D">TCGA-CV-7425-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7427-01A-11D">TCGA-CV-7427-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7429-01A-11D">TCGA-CV-7429-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7432-01A-11D">TCGA-CV-7432-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7434-01A-11D">TCGA-CV-7434-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7435-01A-11D">TCGA-CV-7435-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-7568-01A-11D">TCGA-CV-7568-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A45Q-01A-11D">TCGA-CV-A45Q-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A45U-01A-12D">TCGA-CV-A45U-01A-12D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A45V-01A-21D">TCGA-CV-A45V-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A6JE-01A-11D">TCGA-CV-A6JE-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A6JN-01A-11D">TCGA-CV-A6JN-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A6JY-01A-11D">TCGA-CV-A6JY-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A6JZ-01A-11D">TCGA-CV-A6JZ-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CV-A6K2-01A-11D">TCGA-CV-A6K2-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-CX-7082-01A-11D">TCGA-CX-7082-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-H7-7774-01A-21D">TCGA-H7-7774-01A-21D</a>
<a href="../dbgenvoc/result.php?name=TCGA-HD-A633-01A-11D">TCGA-HD-A633-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-HD-A6I0-01A-11D">TCGA-HD-A6I0-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-MT-A67F-01A-11D">TCGA-MT-A67F-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-P3-A6T3-01A-11D">TCGA-P3-A6T3-01A-11D</a>
<a href="../dbgenvoc/result.php?name=TCGA-RS-A6TO-01A-32D">TCGA-RS-A6TO-01A-32D</a>
<a href="../dbgenvoc/result.php?name=62T">62T</a>
<a href="../dbgenvoc/result.php?name=2T">2T</a>
<a href="../dbgenvoc/result.php?name=8T">8T</a>
<a href="../dbgenvoc/result.php?name=9T">9T</a>
<a href="../dbgenvoc/result.php?name=66T">66T</a>
<a href="../dbgenvoc/result.php?name=14T">14T</a>
<a href="../dbgenvoc/result.php?name=65T">65T</a>
<a href="../dbgenvoc/result.php?name=23T">23T</a>
<a href="../dbgenvoc/result.php?name=39T">39T</a>
<a href="../dbgenvoc/result.php?name=37T">37T</a>
<a href="../dbgenvoc/result.php?name=22T">22T</a>
<a href="../dbgenvoc/result.php?name=12T">12T</a>
<a href="../dbgenvoc/result.php?name=25T">25T</a>
<a href="../dbgenvoc/result.php?name=67T">67T</a>
<a href="../dbgenvoc/result.php?name=68T">68T</a>
<a href="../dbgenvoc/result.php?name=38T">38T</a>
<a href="../dbgenvoc/result.php?name=24T">24T</a>
<a href="../dbgenvoc/result.php?name=63T">63T</a>
<a href="../dbgenvoc/result.php?name=29T">29T</a>
<a href="../dbgenvoc/result.php?name=7T">7T</a>
<a href="../dbgenvoc/result.php?name=OT45">OT45</a>
<a href="../dbgenvoc/result.php?name=OT2">OT2</a>
<a href="../dbgenvoc/result.php?name=OT10">OT10</a>
<a href="../dbgenvoc/result.php?name=OT25">OT25</a>
<a href="../dbgenvoc/result.php?name=OT21">OT21</a>
<a href="../dbgenvoc/result.php?name=OT4">OT4</a>
<a href="../dbgenvoc/result.php?name=OT54">OT54</a>
<a href="../dbgenvoc/result.php?name=OT18">OT18</a>
<a href="../dbgenvoc/result.php?name=OT43">OT43</a>
<a href="../dbgenvoc/result.php?name=OT32">OT32</a>
<a href="../dbgenvoc/result.php?name=OT38">OT38</a>
<a href="../dbgenvoc/result.php?name=OT55">OT55</a>
<a href="../dbgenvoc/result.php?name=OT27">OT27</a>
<a href="../dbgenvoc/result.php?name=OT42">OT42</a>
<a href="../dbgenvoc/result.php?name=OT46">OT46</a>
<a href="../dbgenvoc/result.php?name=OT51">OT51</a>
<a href="../dbgenvoc/result.php?name=OT23">OT23</a>
<a href="../dbgenvoc/result.php?name=OT44">OT44</a>
<a href="../dbgenvoc/result.php?name=OT48">OT48</a>
<a href="../dbgenvoc/result.php?name=OT47">OT47</a>
<a href="../dbgenvoc/result.php?name=OT17">OT17</a>
<a href="../dbgenvoc/result.php?name=OT1">OT1</a>
<a href="../dbgenvoc/result.php?name=OT29">OT29</a>
<a href="../dbgenvoc/result.php?name=OT50">OT50</a>
<a href="../dbgenvoc/result.php?name=OT30">OT30</a>
<a href="../dbgenvoc/result.php?name=OT53">OT53</a>
<a href="../dbgenvoc/result.php?name=OT52">OT52</a>
<a href="../dbgenvoc/result.php?name=OT7">OT7</a>
<a href="../dbgenvoc/result.php?name=OT9">OT9</a>
<a href="../dbgenvoc/result.php?name=OT41">OT41</a>
<a href="../dbgenvoc/result.php?name=OT24">OT24</a>
<a href="../dbgenvoc/result.php?name=OT26">OT26</a>
<a href="../dbgenvoc/result.php?name=OT31">OT31</a>
<a href="../dbgenvoc/result.php?name=OT49">OT49</a>
<a href="../dbgenvoc/result.php?name=OT11">OT11</a>
<a href="../dbgenvoc/result.php?name=OT6">OT6</a>
<a href="../dbgenvoc/result.php?name=OT40">OT40</a>
<a href="../dbgenvoc/result.php?name=OT20">OT20</a>
<a href="../dbgenvoc/result.php?name=OT3">OT3</a>
<a href="../dbgenvoc/result.php?name=OT34">OT34</a>
<a href="../dbgenvoc/result.php?name=OT12">OT12</a>
<a href="../dbgenvoc/result.php?name=OT19">OT19</a>
<a href="../dbgenvoc/result.php?name=OT28">OT28</a>
<a href="../dbgenvoc/result.php?name=OT8">OT8</a>
<a href="../dbgenvoc/result.php?name=OT37">OT37</a>
<a href="../dbgenvoc/result.php?name=OT22">OT22</a>
<a href="../dbgenvoc/result.php?name=OT33">OT33</a>
<a href="../dbgenvoc/result.php?name=OT14">OT14</a>
<a href="../dbgenvoc/result.php?name=Sample_P01">Sample_P01</a>
<a href="../dbgenvoc/result.php?name=Sample_P04">Sample_P04</a>
<a href="../dbgenvoc/result.php?name=Sample_P06">Sample_P06</a>
<a href="../dbgenvoc/result.php?name=Sample_P09">Sample_P09</a>
<a href="../dbgenvoc/result.php?name=Sample_P10">Sample_P10</a>
<a href="../dbgenvoc/result.php?name=Sample_P11">Sample_P11</a>
<a href="../dbgenvoc/result.php?name=Sample_P13">Sample_P13</a>
<a href="../dbgenvoc/result.php?name=Sample_P14">Sample_P14</a>
<a href="../dbgenvoc/result.php?name=Sample_P15">Sample_P15</a>
<a href="../dbgenvoc/result.php?name=Sample_P16">Sample_P16</a>
<a href="../dbgenvoc/result.php?name=Sample_P18">Sample_P18</a>
<a href="../dbgenvoc/result.php?name=Sample_P19">Sample_P19</a>
<a href="../dbgenvoc/result.php?name=Sample_P21">Sample_P21</a>
<a href="../dbgenvoc/result.php?name=Sample_P22">Sample_P22</a>
<a href="../dbgenvoc/result.php?name=Sample_P23">Sample_P23</a>
<a href="../dbgenvoc/result.php?name=Sample_P25">Sample_P25</a>
<a href="../dbgenvoc/result.php?name=Sample_P26">Sample_P26</a>
<a href="../dbgenvoc/result.php?name=Sample_P28">Sample_P28</a>
<a href="../dbgenvoc/result.php?name=Sample_P29">Sample_P29</a>
<a href="../dbgenvoc/result.php?name=Sample_P30">Sample_P30</a>
<a href="../dbgenvoc/result.php?name=Sample_P31">Sample_P31</a>
<a href="../dbgenvoc/result.php?name=Sample_P32">Sample_P32</a>
<a href="../dbgenvoc/result.php?name=Sample_P35">Sample_P35</a>
<a href="../dbgenvoc/result.php?name=Sample_P36">Sample_P36</a>
<a href="../dbgenvoc/result.php?name=Sample_P37">Sample_P37</a>
<a href="../dbgenvoc/result.php?name=Sample_P38">Sample_P38</a>
<a href="../dbgenvoc/result.php?name=Sample_P39">Sample_P39</a>
<a href="../dbgenvoc/result.php?name=Sample_P40">Sample_P40</a>
<a href="../dbgenvoc/result.php?name=Sample_P41">Sample_P41</a>
<a href="../dbgenvoc/result.php?name=Sample_P42">Sample_P42</a>
<a href="../dbgenvoc/result.php?name=Sample_P43">Sample_P43</a>
<a href="../dbgenvoc/result.php?name=Sample_P44">Sample_P44</a>
<a href="../dbgenvoc/result.php?name=Sample_P45">Sample_P45</a>
<a href="../dbgenvoc/result.php?name=Sample_P46">Sample_P46</a>
<a href="../dbgenvoc/result.php?name=Sample_P47">Sample_P47</a>
<a href="../dbgenvoc/result.php?name=Sample_P48">Sample_P48</a>
<a href="../dbgenvoc/result.php?name=Sample_P49">Sample_P49</a>
<a href="../dbgenvoc/result.php?name=Sample_P50">Sample_P50</a>
<a href="../dbgenvoc/result.php?name=Sample_P51">Sample_P51</a>
<a href="../dbgenvoc/result.php?name=Sample_P52">Sample_P52</a>
<a href="../dbgenvoc/result.php?name=Sample_P54">Sample_P54</a>
<a href="../dbgenvoc/result.php?name=Sample_P55">Sample_P55</a>
<a href="../dbgenvoc/result.php?name=Sample_P56">Sample_P56</a>
<a href="../dbgenvoc/result.php?name=Sample_P57">Sample_P57</a>
<a href="../dbgenvoc/result.php?name=Sample_P58">Sample_P58</a>
<a href="../dbgenvoc/result.php?name=Sample_P59">Sample_P59</a>
<a href="../dbgenvoc/result.php?name=Sample_P61">Sample_P61</a>
<a href="../dbgenvoc/result.php?name=Sample_P62">Sample_P62</a>
<a href="../dbgenvoc/result.php?name=Sample_P63">Sample_P63</a>
<a href="../dbgenvoc/result.php?name=Sample_P64">Sample_P64</a>
 
</div>
</div>
<!--</div>
-->

<!--
<form name='form' method='get' action="result2may.php">
<div class="container">
	<p class="text-dark">Patient's id:&nbsp;<a href="../dbgenvoc/result.php?name=NIBMG-S501-GB">NIBMG-S501-GB</a>, &nbsp;<a href="../dbgenvoc/result.php?name=TCGA-BA-4074-01A-01D">TCGA-BA-4074-01A-01D</a>, &nbsp;<a href="../dbgenvoc/result.php?name=OT48">OT48</a>
-->
<div class="search-box2">
<input class="form-control" align="top" autocomplete="off" type="text" name="name" id="name" placeholder="Enter patient id">
<div class="result2"></div>
</div>
 <button class="btn btn-secondary"  height="25px" type="submit">Search</button>
</div>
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

