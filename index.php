<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>dbCARES</title>
<!--        <link rel="stylesheet" href="../dbgenvoc/css/bootstrap.min.css"> -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
        <script src="dbgenvoc/js/jquery.min.js"></script>
        <script src="dbgenvoc/js/popper.min.js"></script>
        <script src="dbgenvoc/js/bootstrap.min.js"></script>
<!--
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
-->
<script async defer data-website-id="7f9bae7a-c618-4f0f-8005-d349a56e8fed" src="https://research.nibmg.ac.in/umami/script.js"></script>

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
	/*background: #00ff00;*/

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
<!--<div class="container">-->

<nav class="navbar navbar-expand navbar-light fixed-top justify-content-center" style="height:60px; background-color: #5DADE2;"  >
<!--<a class="navbar-brand font-weight-bold" href="dbgenvoc/home.php" >
 <img src="dbcares.png" alt="logo" style="width:150px;">
Cancer Genome Variants Database
</a>-->
<a class="navbar-brand font-weight-bold" href="dbgenvoc/home.php" >
 <img src="dbCARES.png" alt="logo" style="width:500px;">
</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<ul class="navbar-nav">
<li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle font-weight-bold" href="#" id="navbardrop" data-toggle="dropdown">
        Resources
      </a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="http://research.nibmg.ac.in/dbcares/dbgenvoc/">dbGENVOC</a>
        <a class="dropdown-item" href="#">dbCLEAN</a>
        <a class="dropdown-item" href="#">Other Cancers</a>
      </div>
    </li>
  </ul>
</nav>
<!--
<br><br><br><br>
<div class="container" style="border: 0.1px solid #ccc" >
	<p class="text-dark"><h5>Welcome to dbCARES: Cancer Genome Variants Database</h5></p>
	<p class="font-weight-normal">The National Institute of Biomedical Genomics, as the Indian scientific representative of India on the International Cancer Genome Consortium, has carried out genomic analysis of DNA variants associated with oral cancer – the most prevalent form of cancer among males in India. The Kalyani Systems Medicine Biocluster has also helped expand this effort. The data – genome-wide data for each of several hundred oral cancer patients sampled in India  were generated using next-generation DNA sequencers.  Computational and statistical analyses were also carried out using sophisticated and globally-accepted methods.  The Department of Biotechnology, Government of India has entirely funded and supported these efforts. 
The validated data on DNA variants and genes associated with oral cancer are of immense value to cancer researchers, nationally and internationally.  Some genes and gene variants are also found associated with other cancers.  Many gene variants that show statistically significant association require functional validation in the laboratories using cell-lines and animal models; this database will also be a valuable resource to cancer biologists.

The database is very user-friendly. Data-mining is extremely easy.  The database is also conjoined with another valuable database – The Cancer Genome Atlas database; this adds tremendous value to our own Indian data.

Consistent with the Indian National Data-Sharing Policy, we are providing public-access to this database, via the internet.</p>
</div>
-->
<br><br>

<nav class="navbar navbar-expand navbar-light" style="height:76px; background-color: #e3f2fd;" >
<!--<nav class="navbar navbar-expand-md bg-info navbar-light fixed-top justify-content-right">-->
<!--<a class="navbar-brand font-weight-bold" href="dbgenvoc/home.php" >
<img src="dbgenvoc.png" alt="logo" style="width:150px;">
Oral Cancer Variants Database 
</a>-->
<a class="navbar-brand font-weight-bold" href="dbgenvoc/home.php" >
<img src="dbgenvoc.png" alt="logo" style="width:500px;">
</a>
<!--
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
-->
<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>
  
<div class="collapse navbar-collapse justify-content-end" id="collapsibleNavbar">
<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link font-weight-bold" href="dbgenvoc/home.php">Home</a>
</li>
<li class="nav-item">
<a class="nav-link font-weight-bold" href="dbgenvoc/help.php">Help</a>
</li>
<li class="nav-item">
<a class="nav-link font-weight-bold" href="dbgenvoc/contact.php">Contact Us</a>
</li>    
<li class="nav-item">
<?php
if(isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] == true){
?>
<a class="nav-link font-weight-bold" href="dbgenvoc/logout.php"><b><?php echo htmlspecialchars($_SESSION["username"]); ?></b> log out</a>

<?php
}
?>
</li>

</ul></div>

<a class="navbar-brand" href="https://www.nibmg.ac.in" target="_blank">
 <img src="nibmg.png" alt="logo" style="width:100px;">
</a>
</nav>
<br><br>

<div class="container" style="border: 0.1px solid #ccc" >
	<p class="text-dark"><h5>About Genomic Variants of Oral Cancer Database</h5></p>
	<p class="font-weight-normal">
dbGENVOC, a comprehensive, flexible database framework, developed with an aim to allow potential users to access, query, browse and download somatic variation data from Indian oral cancer patients. This database will store variant calls from various studies that uses massively parallel sequencing to generate genome-scale data. First release of dbGENVOC contains (i) ~24 million somatic variants derived from whole exome sequences of 100 Indian oral cancer patients and whole genome sequences of 5 oral cancer patients from India, (ii) somatic variation data from 220 patient samples drawn from the USA and analyzed by TCGA-HNSCC project and (iii) manually curated variation data of 118 patients from recently published peer-reviewed publications. Variants were identified by the community approved best practice protocol and annotated using multiple analytic pipeline. This repository has the potential to support advances in oral cancer research and will be a major step in moving forward from simply cataloging variants to gain insight into their significance. It is freely available and will be updated frequently with variation data from additional oral cancer patients.

</p>
</div>
<br>

<?php
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
?>
<!--
<div class="container">
	<p class="text-dark">Want to access dbGENVOC germline data? Please <a href="dbgenvoc/login.php">login</a>.</p> 
</div>
-->
<?php
}
?>
<script src="dbgenvoc/js/jquery-1.12.4.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('.search-box input[type="text"]').on("keyup input", function(){
        var inputVal = $(this).val();
        var resultDropdown = $(this).siblings(".result");
        if(inputVal.length){
            $.get("dbgenvoc/backend-search.php", {term: inputVal}).done(function(data){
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
            $.get("dbgenvoc/backpathsearch.php", {term: inputVal}).done(function(data){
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

<!--patient data-->
<script type="text/javascript">
$(document).ready(function(){
	$('.search-box2 input[type="text"]').on("keyup input", function(){
		var inputVal = $(this).val();
		var resultDropdown = $(this).siblings(".result2");
		if(inputVal.length){
			$.get("dbgenvoc/samplesearch.php", {term: inputVal}).done(function(data){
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
<form class="form-inline" name='form' method='get' action="dbgenvoc/result.php">
<!--<form class="form-inline" name='form' method='get' action="result-multiregion.php"> -->
<!--<form class="form-inline" name='form' method='get' action="result-graph2.php"> -->
<div class="container">
	<p class="text-dark"><h6>Start using Genomic Variants of Oral Cancer Database site by searching for gene OR a region.</h6></p>
<div class="search-box">
<input class="form-control" autocomplete="off" type="text" size="66" name="name" id="name" placeholder="Enter gene name or multiple gene names or region">

<div class="result"></div>
</div>
        <button class="btn btn-secondary" height="25px" type="submit">Search</button>
	<p class="font-weight-bold">Example Search:</p>
	<p class="text-dark">Gene: &nbsp;<a href="dbgenvoc/result.php?name=fat1">FAT1</a></p> 
	<p class="text-dark">Multiple genes: &nbsp;<a href="dbgenvoc/result.php?name=TP53+BRCA2+NOTCH1">TP53 BRCA2 NOTCH1</a></p> 
	<p class="text-dark">Region: &nbsp;<a href="dbgenvoc/result.php?name=chr1%3A915188-1015188">chr1:915188-1015188</a> </p> 
	<!--<p class="text-dark">Multi-region: &nbsp;<a href="../dbgenvoc/result.php?name=chr1%3A915188-915298%2Cchr13%3A32910626-32910736%2Cchr17%3A7577094-7577204">chr1:915188-915298,chr13:32910626-32910736,chr17:7577094-7577204</a> or <a href="../dbgenvoc/result.php?name=chr1%3A915858%2C+chr2%3A179439275%2C+chr13%3A32910773">chr1:915858,chr2:179439275,chr13:32910773</a></p>--> 
	<p class="text-dark">Multi-sites: &nbsp;<a href="dbgenvoc/result.php?name=chr11%3A534289%2C+chr17%3A7578406%2C+chr17%3A7577538%2C+chr17%3A7577120">chr11:534289,chr17:7578406,chr17:7577538,chr17:7577120</a></p> 

</div>
<br>
</form>

		<!-- <form name="form" method="get" action="result.php">
			<div class="container">
				<p class="text-dark">
					Patient id:&nbsp;<a href="../dbgenvoc/result.php?name=NIBMG-F316-GB">NIBMG-F316-GB</a>,
					&nbsp;<a href="../dbgenvoc/result.php?name=TCGA-BA-7269-01A-11D">TCGA-BA-7269-01A-11D</a>,
					&nbsp;<a href="../dbgenvoc/result.php?name=OT54">OT54</a>
				</p>

				<div class="search-box2">
					<input
						class="form-control"
						align="top"
						autocomplete="off"
						type="text"
						name="name"
						id="name"
						placeholder="Enter patient id"
					/>
					<div class="result2"></div>
				</div>
				<button class="btn btn-secondary" height="25px" type="submit">Search</button>
			</div>
		</form> -->


<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>




<div class="container">
<form name='form' method='get' action="dbgenvoc/result.php">
        <p><h6 class="font-weight-bold">Query dbGENVOC by pathway:</h6></p>
<div class="form-group">
<div class="search-box1">
<input class="form-control" align="top" autocomplete="off" type="text" name="name" id="path" placeholder="Enter pathway">
<div class="result1"></div>
</div>
</div>
<br> 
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

