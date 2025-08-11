<?php
$time1 = microtime(true);
session_start();
header("Cache-Control: private, max-age=0");
header("Expires: -1");
if(array_key_exists('exgm', $_POST) || array_key_exists('tgm', $_POST) || array_key_exists('wgm', $_POST) )
{
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../dbgenvoc/login.php");
    exit;
}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
        <title>dbGENVOC search result</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
<?php
require_once "jscss.php";
?>


<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();   
});
</script>

<style>
.d3-tip {
line-height: 1;
padding: 6px;
background: rgba(0, 0, 0, 0.7);
color: #fff;
border-radius: 4px;
font-size: 12px;
}
</style>




<script type="text/javascript" src="../dbgenvoc/graph/d3.js"></script>    
<script src="../dbgenvoc/graph/d3-tip.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/lodash.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/csvjson.min.js"></script>
</head>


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
</nav><br><br><br><br><br>
  <div class="container wrapper">
<button onclick="history.go(-1);">Return to previous page</button>
</div>
<h4 class="text-center">Search results</h4>
<br><br>
<style>
.row > div {
    outline: 0.01px solid #ccc;
    padding: 30;
    margin-bottom:0.01px;
    margin-top:0.01px;
 }
</style>

<style>
p{
word-break: break-all;
}
</style>

<?php
$config = parse_ini_file('/var/www/html/comorbidity/db-link.ini');
$con = mysqli_connect("localhost",$config['username'],$config['password'],$config['dbname']);
  if(!$con){
        die("Failed to connect to Database"); 
    }
$chr="''";
$start="''";
$end="''";
$other="";
if ($_SERVER["REQUEST_METHOD"] == "GET" || $_SESSION["load"]==1)
{
	trim($_GET["name"]," ");
	//trim($_GET["sample"]," ");
	$pattern = '/^[.:_\-0-9A-Za-zÁ-Úá-úàÀÜü\s\n,]+$/';
	if (empty($_GET["name"]))
        {
                echo "<h5 class='text-center'>Please enter search term</h5>";
		exit();
        }
	elseif(preg_match($pattern, $_GET["name"]) != 1)
        {
                echo "<p><h5 class='text-center'>Please change your search term <mark> ".$_GET["name"]." </mark>. It did not match with any gene or genome region.</h5></p>";
		exit();
	}
	//patient id
	/*elseif(preg_match($pattern, $_GET["name"]) == 1)
	{
				//$_GET["name"] =$_GET["sample"];
				$search =trim($_GET["name"]);
         	      		$es = "select count(*) from exome_somatic where sample_id='$search'";
               			$eg = "select count(*) from exome_germline where sample_id='$search'";
                		$ws = "select count(*) from wg_somatic where sample_id='$search'";
                		$wg = "select count(*) from wg_germline where sample_id='$search'";
                		$tcga = "select count(*) from es_tcga where tumor_sample_barcode='$search'";
                		$esj ="select count(*) from es_journal where tumor_sample_barcode='$search'";
              
				$es1 = "select esm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_somatic where sample_id='$search'";

				$eg1 = "select egm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_germline where sample_id='$search'";
				$ws1 = "select wsm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_somatic where sample_id='$search'";
				$wg1 = "select wgm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_germline where sample_id='$search'";

				$tcga1 = "select tcga_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_tcga where tumor_sample_barcode='$search'";
				$esj1 = "select esj_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_journal where tumor_sample_barcode='$search'";
	
	}*/
	elseif (preg_match("/chr[1-9XY]+[\:\-\s](\d+|(\d+[\:\-]\d+)[,\s\n]chr)/", $_GET["name"])==1)
	{
	//	echo "multiregion1";
		$keywordary=preg_split("/[,\s\n]+/", $_GET["name"]);
		$nr=1;
		foreach($keywordary as $search) 
		{
			$keys=trim($search);
			if (preg_match("/^chr[1-9XY]+[\:\-](\d+|(\d+[\:\-]\d+))/", $keys)==1)
         		{  
				$position =trim($keys, " ");
                		$search_arr=preg_split("/[\:\-]+/", $position);
                		$chr=$search_arr[0];
                		$start=$search_arr[1];
                		$end=$search_arr[2];
                		if($end - $start > 100000 && $nr==1)
                		{
                       			echo "<h5 class='text-center'>Please submit a region of at most 100 kb. Region is too large.\n<mark> $chr: $start-$end</mark></h5>";
                       			exit();
                		}
                		elseif($end - $start > 110 && $nr>1)
                		{
                       			echo "<h5 class='text-center'>For Multi-region search, please submit a region of at most 110 bp. This region is too large.\n<mark> $chr: $start-$end</mark></h5>";
                       			exit();
				}
                		elseif($end=="")
                		{
                       			$end=$start;
                		}
                		elseif($start > $end)
                	       	{	
					echo "<h5 class='text-center'>Invalid Region:<mark> $chr: $start-$end</mark></h5>";
                        		exit();
                		}  
                		elseif($nr>100)
                		{
                       			echo "<h5 class='text-center'>For Multi-region search, maximum<mark> 100</mark> region is allowed</h5>";
                       			exit();
				}
            			$multiregion.=" OR chrom='$chr' and start between $start and $end and end between $start and $end";
				$nr++;
			}
		}
			 $es = "select count(*) from exome_somatic where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                	 $eg = "select count(*) from exome_germline where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                	// $ts ="select count(*) from targeted_somatic where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                	// $tg = "select count(*) from targeted_germline where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                	 $ws = "select count(*) from wg_somatic where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                	 $wg = "select count(*) from wg_germline where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                	 $tcga = "select count(*) from es_tcga where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                	 $esj = "select count(*) from es_journal where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";

                	 $es1 = "select esm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_somatic where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";

                	 $eg1 = "select egm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_germline where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                	// $ts1 = "select tsm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from targeted_somatic where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                	 //       $tg1 = "select tgm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from targeted_germline where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                	        $ws1 = "select wsm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_somatic where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                        	$wg1 = "select wgm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_germline where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                        $tcga1 = "select tcga_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_tcga where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";

                        $esj1 = "select esj_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_journal where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
                        //$esj1 = "select esj_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference,remarks from es_journal where chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";

  	}


 	elseif(preg_match('/[,\s\n]/', $_GET["name"]) == 1)
        {	
		$keywordary=preg_split("/[\s\n,]+/", $_GET["name"]);
		foreach($keywordary as $search) 
		{
			$keys=trim($search);
			$other .=" or gene='$keys'";
			//sample
			//$sample .=" or sample_id='$keys'";
			//$sample .=" or tumor_sample_barcode='$keys'";
		}	
		$es = "select count(*) from exome_somatic where gene='$search' $other";
                $eg = "select count(*) from exome_germline where gene='$search' $other";
               // $ts = "select count(*) from targeted_somatic where gene='$search' $other";
               // $tg = "select count(*) from targeted_germline where gene='$search' $other";
                $ws = "select count(*) from wg_somatic where gene='$search' $other";
                $wg = "select count(*) from wg_germline where gene='$search' $other";
                $tcga = "select count(*) from es_tcga where gene='$search' $other";
                $esj = "select count(*) from es_journal where gene='$search' $other";
                
		$es1 = "select esm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_somatic where gene='$search' $other";

		$eg1 = "select egm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_germline where gene='$search' $other";
		//$ts1 = "select tsm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from targeted_somatic where gene='$search' $other";
		//$tg1 = "select tgm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from targeted_germline where gene='$search' $other";
		$ws1 = "select wsm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_somatic where gene='$search' $other";
		$wg1 = "select wgm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_germline where gene='$search' $other";

		$tcga1 = "select tcga_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_tcga where gene='$search' $other";

		$esj1 = "select esj_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_journal where gene='$search' $other";
		//$esj1 = "select esj_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference,remarks from es_journal where gene='$search' $other";
		
		//patient id
	/*	
		$result = mysqli_query($con, "$es");
		$row= mysqli_fetch_array($result);
		$ex_som=$row[0];
        	$result = mysqli_query($con, "$eg");
		$row= mysqli_fetch_array($result);
        	$ex_germ=$row[0];
		$result = mysqli_query($con, "$ws");
		$row = mysqli_fetch_array($result);
        	$wg_som=$row[0];
		$result = mysqli_query($con, "$wg");
		$row = mysqli_fetch_array($result);
        	$wg_germ=$row[0];
		$result = mysqli_query($con, "$tcga");
		$row = mysqli_fetch_array($result);
        	$tcga_es=$row[0];
		$result = mysqli_query($con, "$esj");
		$row= mysqli_fetch_array($result);
		$jr_es=$row[0];
		
		if($ex_som == 0 && $ex_germ == 0 && $wg_som == 0 && $wg_germ==0 && $tcga_es==0 && $jr_es==0)
		{
 			if(preg_match('/[,\s\n]/', $_GET["name"]) == 1)
        		{	
				$keywordary=preg_split("/[\s\n,]+/", $_GET["name"]);
				foreach($keywordary as $search) 
				{
					$keys=trim($search);
					$other .=" or sample_id='$keys'";
				//$other .=" or tumor_sample_barcode='$keys'";
				}	
				$es = "select count(*) from exome_somatic where sample_id='$search' $other";
        		        $eg = "select count(*) from exome_germline where sample_id='$search' $other";
                		$ws = "select count(*) from wg_somatic where sample_id='$search' $other";
                		$wg = "select count(*) from wg_germline where sample_id='$search' $other";
                		$tcga = "select count(*) from es_tcga where tumor_sample_barcode='$search' $other";
                		$esj = "select count(*) from es_journal where tumor_sample_barcode='$search' $other";
                
				$es1 = "select esm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_somatic where sample_id='$search' $other";

				$eg1 = "select egm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_germline where sample_id='$search' $other";
				$ws1 = "select wsm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_somatic where sample_id='$search' $other";
				$wg1 = "select wgm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_germline where sample_id='$search' $other";

				$tcga1 = "select tcga_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_tcga where tumor_sample_barcode='$search' $other";

				$esj1 = "select esj_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_journal where tumor_sample_barcode='$search' $other";
	 
	}*/
		/*	else
			{
               			$search =trim($_GET["name"]);
         	      		$es = "select count(*) from exome_somatic where sample_id='$search'";
               			$eg = "select count(*) from exome_germline where sample_id='$search'";
                		$ws = "select count(*) from wg_somatic where sample_id='$search'";
                		$wg = "select count(*) from wg_germline where sample_id='$search'";
                		$tcga = "select count(*) from es_tcga where tumor_sample_barcode='$search'";
                		$esj ="select count(*) from es_journal where tumor_sample_barcode='$search'";
              
				$es1 = "select esm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_somatic where sample_id='$search'";

				$eg1 = "select egm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_germline where sample_id='$search'";
				$ws1 = "select wsm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_somatic where sample_id='$search'";
				$wg1 = "select wgm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_germline where sample_id='$search'";

				$tcga1 = "select tcga_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_tcga where tumor_sample_barcode='$search'";

				$esj1 = "select esj_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_journal where tumor_sample_barcode='$search'";

						}
}*/
	}		
	else
	{
               	$search =trim($_GET["name"]);
               	$es = "select count(*) from exome_somatic where gene='$search'";
               	$eg = "select count(*) from exome_germline where gene='$search'";
                $ws = "select count(*) from wg_somatic where gene='$search'";
                $wg = "select count(*) from wg_germline where gene='$search'";
                $tcga = "select count(*) from es_tcga where gene='$search'";
                $esj ="select count(*) from es_journal where gene='$search'";
              
		$es1 = "select esm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_somatic where gene='$search'";

		$eg1 = "select egm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_germline where gene='$search'";
		$ws1 = "select wsm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_somatic where gene='$search'";
		$wg1 = "select wgm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_germline where gene='$search'";

		$tcga1 = "select tcga_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_tcga where gene='$search'";

		$esj1 = "select esj_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_journal where gene='$search'";
	
		//patient id
		
		$result = mysqli_query($con, "$es");
		$row= mysqli_fetch_array($result);
		$ex_som=$row[0];
        	$result = mysqli_query($con, "$eg");
		$row= mysqli_fetch_array($result);
        	$ex_germ=$row[0];
		$result = mysqli_query($con, "$ws");
		$row = mysqli_fetch_array($result);
        	$wg_som=$row[0];
		$result = mysqli_query($con, "$wg");
		$row = mysqli_fetch_array($result);
        	$wg_germ=$row[0];
		$result = mysqli_query($con, "$tcga");
		$row = mysqli_fetch_array($result);
        	$tcga_es=$row[0];
		$result = mysqli_query($con, "$esj");
		$row= mysqli_fetch_array($result);
		$jr_es=$row[0];
		
		if($ex_som == 0 && $ex_germ == 0 && $wg_som == 0 && $wg_germ==0 && $tcga_es==0 && $jr_es==0)
		{
 			/*if(preg_match('/[,\s\n]/', $_GET["name"]) == 1)
        		{	
				$keywordary=preg_split("/[\s\n,]+/", $_GET["name"]);
				foreach($keywordary as $search) 
				{
				$keys=trim($search);
				$other .=" or sample_id='$keys'";
				//$other .=" or tumor_sample_barcode='$keys'";
				}	
				$es = "select count(*) from exome_somatic where sample_id='$search' $other";
        		        $eg = "select count(*) from exome_germline where sample_id='$search' $other";
                		$ws = "select count(*) from wg_somatic where sample_id='$search' $other";
                		$wg = "select count(*) from wg_germline where sample_id='$search' $other";
                		$tcga = "select count(*) from es_tcga where tumor_sample_barcode='$search' $other";
                		$esj = "select count(*) from es_journal where tumor_sample_barcode='$search' $other";
                
				$es1 = "select esm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_somatic where sample_id='$search' $other";

				$eg1 = "select egm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_germline where sample_id='$search' $other";
				$ws1 = "select wsm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_somatic where sample_id='$search' $other";
				$wg1 = "select wgm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_germline where sample_id='$search' $other";

				$tcga1 = "select tcga_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_tcga where tumor_sample_barcode='$search' $other";

				$esj1 = "select esj_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_journal where tumor_sample_barcode='$search' $other";
		
			}
		else
			{
				$search =trim($_GET["name"]);*/
         	      		$es = "select count(*) from exome_somatic where sample_id='$search'";
               			$eg = "select count(*) from exome_germline where sample_id='$search'";
                		$ws = "select count(*) from wg_somatic where sample_id='$search'";
                		$wg = "select count(*) from wg_germline where sample_id='$search'";
                		$tcga = "select count(*) from es_tcga where tumor_sample_barcode='$search'";
                		$esj ="select count(*) from es_journal where tumor_sample_barcode='$search'";
              
				$es1 = "select esm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_somatic where sample_id='$search'";

				$eg1 = "select egm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from exome_germline where sample_id='$search'";
				$ws1 = "select wsm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_somatic where sample_id='$search'";
				$wg1 = "select wgm_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,sample_id,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from wg_germline where sample_id='$search'";

				$tcga1 = "select tcga_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_tcga where tumor_sample_barcode='$search'";

				$esj1 = "select esj_id,gene,entrez_gene_id,ncbi_build,chrom,start,end,variant_class,variant_type,ref_allele,tumor_seq_allele2,dbsnp_rs,tumor_sample_barcode,genome_change,annotation_transcript,transcript_strand,transcript_exon,transcript_position,cDNA_change,codon_change,protein_change,disease,reference_url,reference from es_journal where tumor_sample_barcode='$search'";
	 
		}
	
	
	}
        
        
	//b:
	$result = mysqli_query($con, "$es");
	$row= mysqli_fetch_array($result);
	$ex_som=$row[0];
        $result = mysqli_query($con, "$eg");
	$row= mysqli_fetch_array($result);
        $ex_germ=$row[0];
	$result = mysqli_query($con, "$ws");
	$row = mysqli_fetch_array($result);
        $wg_som=$row[0];
	$result = mysqli_query($con, "$wg");
	$row = mysqli_fetch_array($result);
        $wg_germ=$row[0];
	$result = mysqli_query($con, "$tcga");
	$row = mysqli_fetch_array($result);
        $tcga_es=$row[0];
	$result = mysqli_query($con, "$esj");
	$row= mysqli_fetch_array($result);
	$jr_es=$row[0];
	//if($ex_som == 0 && $ex_germ == 0 && $ta_som == 0 && $ta_germ == 0 && $wg_som == 0 && $wg_germ==0 && $jr_es==0)
	if($ex_som == 0 && $ex_germ == 0 && $wg_som == 0 && $wg_germ==0 && $tcga_es==0 && $jr_es==0)
	//if($ex_som == 0 && $ex_germ == 0 && $wg_som == 0 && $wg_germ==0 )
	{echo "<p><h5 class='text-center'>Please change your search term <mark>".$_GET["name"]."</mark>. It is not showing any result from dbGENVOC database.</h5></p>";
	die;}
	
}
echo "<div class='container'>
<div class='row'>
<div class='col bg-light'>
<h6 class='align-self-center mt-0'>Exome</h6>
<div class='row'>
<div class='col'>";
if(($ex_som > 0 || $tcga_es>0 || $jr_es >0) && $_SERVER["REQUEST_METHOD"] == "GET" ) 
{echo "<form method='post'><button type='submit' name='exsm' class='btn btn-outline-info active btn-sm'>Somatic</button></form>";
//echo "OCVDb:($ex_som hits); TCGA:($tcga_es hits)";
$table="Exome Somatic";
$sqltable="exome_somatic";}
elseif(($ex_som > 0 || $tcga_es>0 || $jr_es >0) && array_key_exists('exsm', $_POST))
{$table="Exome Somatic";
$sqltable="exome_somatic";
echo "<form method='post'><button type='submit' name='exsm' class='btn btn-outline-info active btn-sm'>Somatic</button></form>";}
elseif(($ex_som > 0 || $tcga_es>0 || $jr_es >0) && !$_SESSION["load"]==0 && !array_key_exists('exsm', $_POST))
{echo "<form method='post'><button type='submit' name='exsm' class='btn btn-outline-info btn-sm'>Somatic</button></form>";}
else {echo "<form method='post'><button type='submit' name='exsm' class='btn btn-light btn-sm' disabled>Somatic: no records found</button></form>";}

echo "</div>
<div class='col'>";

if($ex_germ > 0 && $ex_som==0 && $tcga_es==0 && $jr_es ==0 && $ta_som==0 && $wg_som==0 && $_SERVER["REQUEST_METHOD"] == "GET") 
{echo "<form method='post'><button type='submit' name='exgm' class='btn btn-outline-info active btn-sm'>Germline</button></form>";
$table="Exome Germline";
$sqltable="exome_germline";}
//elseif(($ex_germ > 0 || $eg_jr > 0) && $_SESSION["load"]==0)
elseif($ex_germ > 0 && $_SERVER["REQUEST_METHOD"] == "GET") 
{//$table="Exome Germline";
echo "<form method='post'><button type='submit' name='exgm' class='btn btn-outline-info btn-sm'>Germline</button></form>";}
elseif($ex_germ > 0 && array_key_exists('exgm', $_POST))
{$table="Exome Germline";
$sqltable="exome_germline";
echo "<form method='post'><button type='submit' name='exgm' class='btn btn-outline-info active btn-sm'>Germline</button></form>";}
elseif($ex_germ > 0 && !$_SESSION["load"]==0 && !array_key_exists('exgm', $_POST))
{echo "<form method='post'><button type='submit' name='exgm' class='btn btn-outline-info btn-sm'>Germline</button></form>";}
else {echo "<form method='post'><button type='submit' name='exgm' class='btn btn-light btn-sm' disabled>Germline: no records found</button></form>";}
echo "</div></div></div>";
/*
echo "<div class='col bg-light'>
<h6 class='align-self-center mt-0'>Targeted</h6>
<div class='row'>
<div class='col'>";

//if($ta_som > 0 && $ex_som==0 && $_SESSION["load"]==0)
if($ta_som > 0 && $ex_som==0 && $_SERVER["REQUEST_METHOD"] == "GET") 
{echo "<form method='post'><button type='submit' name='tsm' class='btn btn-outline-info active btn-sm'>Somatic</button></form>";
$table="Targeted Somatic";
$sqltable="targeted_somatic";}
//elseif($ta_som > 0 && $_SESSION["load"]==0)
elseif($ta_som > 0 && $_SERVER["REQUEST_METHOD"] == "GET") 
{echo "<form method='post'><button type='submit' name='tsm' class='btn btn-outline-info btn-sm'>Somatic</button></form>";}
elseif($ta_som > 0 && array_key_exists('tsm', $_POST))
{$table="Targeted Somatic";
$sqltable="targeted_somatic";
echo "<form method='post'><button type='submit' name='tsm' class='btn btn-outline-info active btn-sm'>Somatic</button></form>";}
elseif($ta_som > 0 && !$_SESSION["load"]==0 && !array_key_exists('tsm', $_POST))
{echo "<form method='post'><button type='submit' name='tsm' class='btn btn-outline-info btn-sm'>Somatic</button></form>";}
else {echo "<form method='post'><button type='submit' name='tsm' class='btn btn-light btn-sm' disabled>Somatic: no records found</button></form>";}

echo "</div>
<div class='col'>";

if($ta_germ > 0 && $ex_som ==0 && $ex_germ==0 && $ta_som==0 && $wg_som==0 && $_SERVER["REQUEST_METHOD"] == "GET") 
{echo "<form method='post'><button type='submit' name='tgm' class='btn btn-outline-info active btn-sm'>Germline</button></form>";
$table="Targeted Germline";
$sqltable="targeted_germline";}
elseif($ta_germ > 0 && $_SERVER["REQUEST_METHOD"] == "GET") 
{echo "<form method='post'><button type='submit' name='tgm' class='btn btn-outline-info btn-sm'>Germline</button></form>";}
elseif($ta_germ > 0 && array_key_exists('tgm', $_POST))
{$table="Targeted Germline";
$sqltable="targeted_germline";
echo "<form method='post'><button type='submit' name='tgm' class='btn btn-outline-info active btn-sm'>Germline</button></form>";}
elseif($ta_germ > 0 && !$_SESSION["load"]==0 && !array_key_exists('tgm', $_POST))
{echo "<form method='post'><button type='submit' name='tgm' class='btn btn-outline-info btn-sm'>Germline</button></form>";}
else {echo "<form method='post'><button type='submit' name='tgm' class='btn btn-light btn-sm' disabled>Germline: no records found</button></form>";}

echo "</div></div></div>";
*/
echo "<div class='col bg-light'>
<h6 class='align-self-center mt-0'>Whole Genome</h6>
<div class='row'>
<div class='col'>";

if($wg_som > 0 && $ex_som==0 && $ta_som==0 && $tcga_es==0 && $jr_es ==0 && $_SERVER["REQUEST_METHOD"] == "GET") 
{echo "<form method='post'><button type='submit' name='wsm' class='btn btn-outline-info active btn-sm'>Somatic</button></form>";
$table="Whole Genome Somatic";
$sqltable="wg_somatic";}
//elseif($wg_som > 0 && $_SESSION["load"]==0)
elseif($wg_som > 0 && $_SERVER["REQUEST_METHOD"] == "GET") 
{echo "<form method='post'><button type='submit' name='wsm' class='btn btn-outline-info btn-sm'>Somatic</button></form>";}
elseif($wg_som > 0 && array_key_exists('wsm', $_POST))
{$table="Whole Genome Somatic";
$sqltable="wg_somatic_nibmg";
echo "<form method='post'><button type='submit' name='wsm' class='btn btn-outline-info active btn-sm'>Somatic</button></form>";}
elseif($wg_som > 0 && !$_SESSION["load"]==0 && !array_key_exists('wsm', $_POST))
{echo "<form method='post'><button type='submit' name='wsm' class='btn btn-outline-info btn-sm'>Somatic</button></form>";}
else {echo "<form method='post'><button type='submit' name='wsm' class='btn btn-light btn-sm' disabled>Somatic: no records found</button></form>";}

echo "</div>
<div class='col'>";

//if($wg_germ > 0 && $ex_som==0 && $ex_germ==0 && $ta_som==0 && $ta_germ==0 && $wg_som==0 && $_SESSION["load"]==0)
if($wg_germ > 0 && $ex_som==0 && $ex_germ==0 && $ta_som==0 && $ta_germ==0 && $wg_som==0 && $tcga_es==0 && $jr_es ==0 && $_SERVER["REQUEST_METHOD"] == "GET") 
{echo "<form method='post'><button type='submit' name='wgm' class='btn btn-outline-info active btn-sm'>Germline</button></form>";
$table="Whole Genome Germline";
$sqltable="wg_germline";}
//elseif($wg_germ > 0 && $_SESSION["load"]==0)
elseif($wg_germ > 0 && $_SERVER["REQUEST_METHOD"] == "GET") 
{echo "<form method='post'><button type='submit' name='wgm' class='btn btn-outline-info btn-sm'>Germline</button></form>";}
elseif($wg_germ > 0 && array_key_exists('wgm', $_POST))
{$table="Whole Genome Germline";
$sqltable="wg_germline";
echo "<form method='post'><button type='submit' name='wgm' class='btn btn-outline-info active btn-sm'>Germline</button></form>";}
elseif($wg_germ > 0 && !$_SESSION["load"]==0 && !array_key_exists('wgm', $_POST))
{echo "<form method='post'><button type='submit' name='wgm' class='btn btn-outline-info btn-sm'>Germline</button></form>";}
else {echo "<form method='post'><button type='submit' name='wgm' class='btn btn-light btn-sm' disabled>Germline: no records found</button></form>";}

echo "</div></div></div>
</div>
</div>
<br><br><br>
<div class='container-fluid'>
<ul class='list-group list-group-flush' height='10%'>
    <li class='list-group-item list-group-item-info'><h5 class='text-center'>Variations from dbGENVOC</h5></li>
</ul>
<br><br></div><div class='container'>";
//if($ex_som>0||$ta_som>0||$wg_som>0||$ex_germ>0||$ta_germ>0||$wg_germ>0){
if(strpos($_GET["name"], 'Pathway Genes:') !==false){
                                $path_arr=preg_split("/Pathway Genes:/", $_GET["name"]);
                                $pathname=$path_arr[0];
                                $pathgene=$path_arr[1];
//echo"$pathgene";
//echo"<a tabindex='0' class='btn btn-lg btn-info' role='button' data-toggle='popover' data-placement='left' data-trigger='focus' title='".$pathgene."'>$pathname</a><br><br><br> ";
if(($ex_som>0 && $table=="Exome Somatic")||$ta_som>0||($wg_som>0 && $table=="Whole Genome Somatic") ||($ex_germ>0 && $table=="Exome Germline")||$ta_germ>0||($wg_germ>0 && $table=="Whole Genome Germline")){
echo"
<h6 class='text-center'>
<p>Search term <a class='btn btn-md btn-info' data-toggle='tooltip' data-placement='right' title='".$pathgene."'><b>$pathname pathway</b></a> returned results from <mark>".$table."</mark> dbGENVOC section.</p>
<br><br><b>OSCC_GB:</b> Gingivo-buccal oral squamous cell carcinoma
</h6>
 </div>";}
else{echo"<h6 class='text-center'>
<p>Search term <a class='btn btn-md btn-info' role='button' data-toggle='tooltip' data-placement='right' title='".$pathgene."' ><b>$pathname pathway</b></a> returned <b>NO</b> results from <mark>".$table."</mark> dbGENVOC section.</p></h6></div>";}
}
else{
if(($ex_som>0 && $table=="Exome Somatic")||$ta_som>0||($wg_som>0 && $table=="Whole Genome Somatic") ||($ex_germ>0 && $table=="Exome Germline")||$ta_germ>0||($wg_germ>0 && $table=="Whole Genome Germline")){
echo"
<h6 class='text-center'>
<p>Search term <mark>".$_GET["name"]."</mark> returned results from <mark>".$table."</mark> dbGENVOC section.</p>
<br><br><b>OSCC_GB:</b> Gingivo-buccal oral squamous cell carcinoma 
</h6>
 </div>";}
else{echo"<h6 class='text-center'>
<p>Search term <mark>".$_GET["name"]."</mark> returned <b>NO</b> results from <mark>".$table."</mark> dbGENVOC section.</p></h6></div>";}
}
//if($ex_som>0||$ta_som>0||$wg_som>0||$ex_germ>0||$ta_germ>0||$wg_germ>0)
//if($ex_som>0||$ta_som>0||$wg_som>0 )
if(($ex_som>0 && $table=="Exome Somatic") ||$ta_som>0||($wg_som>0 && $table=="Whole Genome Somatic") )
{//echo "$table";
echo "<br>
<div class='container'>
<table id='' class='display nowrap table table-striped table-bordered table-sm' cellspacing='0' width='100%'> 
<thead class='thead-light'><tr><th style='border: 0.1px solid #ccc' class='sortable'>DBID</th><th style='border: 0.1px solid #ccc'>Gene name</th><th style='border: 0.1px solid #ccc'>Entrez Id</th><th style='border: 0.1px solid #ccc'>Disease</th><th style='border: 0.1px solid #ccc'>Chrom</th><th style='border:0.1px solid #ccc'>Start</th><th style='border:0.1px solid #ccc'>End</th><th style='border:0.1px solid #ccc'>Genome change</th><th style='border:0.1px solid #ccc'>UCSC Browser</th><th style='border:0.1px solid #ccc'>cDNA change</th><th style='border:0.1px solid #ccc'>Codon change</th><th style='border:0.1px solid #ccc'>Protein change</th><th style='border:0.1px solid #ccc'>Variant class</th><th style='border:0.1px solid #ccc'>Variant type</th><th style='border:0.1px solid #ccc'>Referrence Allele</th><th style='border:0.1px solid #ccc'>Tumor Allele</th><th style='border: 0.1px solid #ccc'>dbSNP ID</th><th style='border:0.1px solid #ccc'>Sample id</th><th style='border:0.1px solid #ccc'>Annotation transcript</th><th style='border:0.1px solid #ccc'>Transcript strand</th><th style='border:0.1px solid #ccc'>Transcript exon</th><th style='border:0.1px solid #ccc'>Transcript position</th><th style='border:0.1px solid #ccc'>Reference</th></tr></thead><tbody>";
}
elseif(($ex_germ>0 && $table=="Exome Germline") || $ta_germ>0 ||($wg_germ>0 && $table=="Whole Genome Germline")){
	if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
		echo "<br><br><br>
		<div class='container'>
		<p class='text-dark'>Want to access germline data? Please <a href='../dbgenvoc/login.php'>login</a>.</p>
		</div>";
        }
	else {

//	echo "$table";
		echo "<br>
		<div class='container'>
		<table id='' class='display nowrap table table-striped table-bordered table-sm' cellspacing='0' width='100%'>
		<thead class='thead-light'><tr><th style='border: 0.1px solid #ccc' class='sortable'>DBID</th><th style='border: 0.1px solid #ccc'>Gene name</th><th style='border: 0.1px solid #ccc'>Entrez Id</th><th style='border: 0.1px solid #ccc'>Disease</th><th style='border: 0.1px solid #ccc'>Chrom</th><th style='border:0.1px solid #ccc'>Start</th><th style='border:0.1px solid #ccc'>End</th><th style='border:0.1px solid #ccc'>Genome change</th><th style='border:0.1px solid #ccc'>UCSC Browser</th><th style='border:0.1px solid #ccc'>cDNA change</th><th style='border:0.1px solid #ccc'>Codon change</th><th style='border:0.1px solid #ccc'>Protein change</th><th style='border:0.1px solid #ccc'>Variant class</th><th style='border:0.1px solid #ccc'>Variant type</th><th style='border:0.1px solid #ccc'>Referrence Allele</th><th style='border:0.1px solid #ccc'>Tumor Allele</th><th style='border: 0.1px solid #ccc'>dbSNP ID</th><th style='border:0.1px solid #ccc'>Sample id</th><th style='border:0.1px solid #ccc'>Annotation transcript</th><th style='border:0.1px solid #ccc'>Transcript strand</th><th style='border:0.1px solid #ccc'>Transcript exon</th><th style='border:0.1px solid #ccc'>Transcript position</th><th style='border:0.1px solid #ccc'>Reference</th></tr></thead><tbody>";
	}

}

if($_SERVER["REQUEST_METHOD"] == "GET") 
{

	if($ex_som > 0 && $table=="Exome Somatic")
	{
		ef_som();
		echo "</tbody></table>";
	}
	//elseif($ta_som > 0){tf_som();}
	elseif($wg_som > 0 && $table=="Whole Genome Somatic"){wf_som();}
	elseif($ex_germ > 0 && $table=="Exome Germline"){
		if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
			//echo "<br><br><br>
                //<div class='container'>
                //<p class='text-dark'>Want to access germline data? Please <a href='../dbgenvoc/login.php'>login</a>.</p>
                //</div>";

			header("location: ../dbgenvoc/login.php");
 		 	exit;
		}
		else{ef_germ();}
		}
	/*elseif($ta_germ > 0 ){
		if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
                 header("location: ../dbgenvoc/login.php");
                 exit;
                }
		else{tf_germ();}
		}*/
	elseif($wg_germ > 0 && $table=="Whole Genome Germline"){
		if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
                 header("location: ../dbgenvoc/login.php");
                 exit;
                }
		else{wf_germ();}
	        }
	$_SESSION["load"]=1; 
	echo "</tbody></table>";
}

if(array_key_exists('exsm', $_POST))
{
        ef_som();
	echo "</tbody></table>";
$table="Exome Somatic";
}
if(array_key_exists('exgm', $_POST))
{
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
  header("location: ../dbgenvoc/login.php");
   exit;
}

       ef_germ();
	echo "</tbody></table>";
$table="Exome Germline";
}
/*
if(array_key_exists('tsm', $_POST))
{
        tf_som();
	echo "</tbody></table>";
}
if(array_key_exists('tgm', $_POST))
{
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
   exit;
}
        tf_germ();
	echo "</tbody></table>";
}*/
if(array_key_exists('wsm', $_POST))
{
        wf_som();
	echo "</tbody></table>";
$table="Whole Genome Somatic";
}
if(array_key_exists('wgm', $_POST))
{
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php");
    exit;
}
        wf_germ();
	echo "</tbody></table>";
$table="Whole Genome Germline";
}
echo " </div><br>";

//if(($ex_som>0 && $table="Exome Somatic")||$ta_som>0||($wg_som>0 && $table=="Whole Genome Somatic")||$ex_germ>0||$ta_germ>0||$wg_germ>0){

//if(($ex_som>0 && $table=="Exome Somatic") ||$ta_som>0||($wg_som>0 && $table=="Whole Genome Somatic")||($ex_germ>0 && $table=="Exome Germline")||$ta_germ>0||($wg_germ>0 && $table=="Whole Genome Germline")){
if(($ex_som>0 && $table=="Exome Somatic") ||($wg_som>0 && $table=="Whole Genome Somatic")||($ex_germ>0 && $table=="Exome Germline")||($wg_germ>0 && $table=="Whole Genome Germline")){
echo "<br><br> <div class='container-fluid'>
 <ul class='list-group list-group-flush'>
    <li class='list-group-item list-group-item-info'><h5 class='text-center'>Graphical Representation of dbGENVOC variations</h5></li>
</ul>
</div> "; }
?>

<br><br>
<!-- barplot-->
<?php
require_once "css-barplot.php";
?>
<?php //print json_encode($json_array); ?>

<?php
  if(sizeof($json_array)>0){
  $gene_name = array_values(array_unique($json_array['gene']));
  $con = mysqli_connect("localhost",$config['username'],$config['password'],$config['dbname']);
  $structure_array=array();

  for ($i=0; $i < sizeof($gene_name); $i++) {

    //$query_search="SELECT * FROM uniprot_str WHERE (Hugo_Symbol LIKE '".$gene_name[$i]."')";
    $query_search="SELECT * FROM uniprot_fixed WHERE (Hugo_Symbol LIKE '".$gene_name[$i]."')";
    $raw_results = mysqli_query($con,$query_search)  or die(mysql_error());
    if(mysqli_num_rows($raw_results) > 0){
      $results = mysqli_fetch_assoc($raw_results);
      $structure_array['Row_Index'][] = $results['Row_Index'];
      $structure_array['gene'][] = $results['Hugo_Symbol'];
      $structure_array['Accession_Id'][] = $results['Accession_Id'];
      $structure_array['Structure'][] = $results['Structure'];
    }

//print json_encode($gene_name[$i]); 
//print json_encode($structure_array['gene'][$i]); 
  }}


if(($ex_som>0 && $table=="Exome Somatic") ||$ta_som>0||($wg_som>0 && $table=="Whole Genome Somatic")||($ex_germ>0 && $table=="Exome Germline")||$ta_germ>0||($wg_germ>0 && $table=="Whole Genome Germline")){
echo"
<div class='container'>
<div class='d-flex flex-wrap align-items-start justify-content-center' id='normal_gene_color'></div>
        <br>
 <div class='row'>
      <div class='col'>  <div id='graph_for_new_variant_class'></div> </div>
      <div class='col'>  <div id='graph_for_variant_type'></div> </div>
      <div class='col'>  <div id='graph_for_snv_class'></div> </div>
    </div>
  </div>
<br><br>
  <div class='container'>
    <div class='tabs is-boxed is-fullwidth'>
      <ul id='normal_lollipop_genes_tab'>
      </ul>
    </div>
    <div class='container section' id='normal_lollipop_genes_content'>
    </div>
  </div>
";
}
?>
<script type="text/javascript" src="../dbgenvoc/graph/d3_append_html.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_variant_classification_coding_non_coding_updated.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_variant_type_new_updated.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_snv_class_new_updated.js"></script>

<script type="text/javascript" src="../dbgenvoc/graph/d3_normal_lolipop1.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_normal_lolipop2.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_normal_lolipop3.js"></script>

<script type="text/javascript">
  
var arr = <?php print json_encode($json_array); ?>;
  console.log(arr);
  if(arr !=""){
  var pfam_result_normal = <?php print(json_encode($structure_array)); ?>;
  //console.log(pfam_result_normal);
  //var Structure_normal = _.map(pfam_result.Structure,d=>JSON.parse(JSON.parse(d).split('\'').join('\"').split('None').join('null').split('False').join('null').split('True').join('null'))[0]);

  //var Structure_normal = _.map(pfam_result_normal.Structure,d=>JSON.parse(d.split('None').join('null').split('False').join('null').split('True').join('null'))[0]);
  var Structure_normal = _.map(pfam_result_normal.Structure,d=>JSON.parse(d.split("'").join('"').split('None').join('null').split('False').join('null').split('True').join('null'))[0]);
 //console.log(Structure_normal);
  var normal_genes_name = _.uniq(_.map(arr.gene,d=>d));
//console.log(normal_genes_name);
var Total_entries = arr.variant_type.length;
  var color_scheme =  [ '#CD212A', '#0F4C81', '#FFA500', '#4A5335', '#798EA4', '#FA7A35', '#00758F', '#EDD59E', '#E8A798', '#9B4722',

    '#6B5876', '#B89B72', '#282D3C', '#9B9700', '#A09998', '#8dd3c7', '#ffffb3', '#bebada', '#fb8072', '#80b1d3', '#fdb462', '#b3de69',

    '#fccde5', '#922329', '#bc80bd', '#ccebc5', '#ffed6f', '#1CE6FF', '#FF4A46', '#FFFF00', '#A30059', '#0000A6', '#B79762', '#4FC601',

    '#FF2F80', '#00C2A0', '#300018', '#7900D7', '#A4E804', '#e6194B', '#3cb44b', '#ffe119', '#4363d8', '#f58231', '#911eb4', '#42d4f4',

    '#f032e6', '#bfef45', '#fabed4', '#469990', '#dcbeff', '#9A6324', '#fffac8', '#800000', '#aaffc3', '#808000', '#ffd8b1', '#000075',

    '#a9a9a9', '#fafafa', '#000000', '#55C6A9', '#996666', '#663333', '#CC9999', '#993333', '#CC6666', '#CC3333', '#330000', '#660000',

    '#990000', '#CC0000', '#FF0000', '#FF3333', '#FF6666', '#FF9999', '#FFCCCC', '#FF3300', '#CC3300', '#FF6633', '#CC6633', '#993300',

    '#FF9966', '#FF6600', '#996633', '#CC9966', '#663300', '#CC6600', '#FF9933', '#FFCC99', '#FF9900', '#CC9933', '#996600', '#FFCC66',

    '#CC9900', '#FFCC33', '#FFCC00', '#999966', '#666633', '#CCCC99', '#999933', '#CCCC66', '#CCCC33', '#333300', '#666600', '#999900',

    '#CCCC00', '#FFFF00', '#FFFF33', '#FFFF66', '#FFFF99', '#FFFFCC', '#CCFF00', '#99CC00', '#CCFF33', '#99CC33', '#669900', '#CCFF66',

    '#99FF00', '#669933', '#99CC66', '#336600', '#66CC00', '#99FF33', '#CCFF99', '#66FF00', '#66CC33', '#339900', '#99FF66', '#33CC00',

    '#66FF33', '#33FF00', '#669966', '#336633', '#99CC99', '#339933', '#66CC66', '#33CC33', '#003300', '#006600', '#009900', '#00CC00',

    '#00FF00', '#33FF33', '#66FF66', '#99FF99', '#CCFFCC', '#00FF33', '#00CC33', '#33FF66', '#33CC66', '#009933', '#66FF99', '#00FF66',

    '#339966', '#66CC99', '#006633', '#00CC66', '#33FF99', '#99FFCC', '#00FF99', '#33CC99', '#009966', '#66FFCC', '#00CC99', '#33FFCC',

    '#00FFCC', '#669999', '#336666', '#99CCCC', '#339999', '#66CCCC', '#33CCCC', '#003333', '#006666', '#009999', '#00CCCC', '#00FFFF',

    '#33FFFF', '#66FFFF', '#99FFFF', '#CCFFFF', '#00CCFF', '#0099CC', '#33CCFF', '#3399CC', '#006699', '#66CCFF', '#0099FF', '#336699',

    '#6699CC', '#003366', '#0066CC', '#3399FF', '#99CCFF', '#0066FF', '#3366CC', '#003399', '#6699FF', '#0033CC', '#3366FF', '#0033FF',

    '#666699', '#333366', '#9999CC', '#333399', '#6666CC', '#3333CC', '#000033', '#000066', '#000099', '#0000CC', '#0000FF', '#3333FF',

    '#6666FF', '#9999FF', '#CCCCFF', '#3300FF', '#3300CC', '#6633FF', '#6633CC', '#330099', '#9966FF', '#6600FF', '#663399', '#9966CC',

    '#330066', '#6600CC', '#9933FF', '#CC99FF', '#9900FF', '#9933CC', '#660099', '#CC66FF', '#9900CC', '#CC33FF', '#CC00FF', '#996699',

    '#663366', '#CC99CC', '#993399', '#CC66CC', '#CC33CC', '#330033', '#660066', '#990099', '#CC00CC', '#FF00FF', '#FF33FF', '#FF66FF',

    '#FF99FF', '#FFCCFF', '#FF00CC', '#CC0099', '#FF33CC', '#CC3399', '#990066', '#FF66CC', '#FF0099', '#993366', '#CC6699', '#660033',

    '#CC0066', '#FF3399', '#FF99CC', '#FF0066', '#CC3366', '#990033', '#FF6699', '#CC0033', '#FF3366', '#FF0033' ];

    var frequency = _.orderBy(_.map(_.groupBy(arr.gene),d=>({gene:d[0], count:d.length})),'count','desc');

    var frequency_gene_name = _.map(frequency,d=>d.gene);

    var frequency_color_scheme = _.assign(..._.map(frequency_gene_name,(d,i)=>({[d]:i<=color_scheme.length?color_scheme[i]:d3.interpolateSinebow((i-color_scheme.length)/(Total_entries-color_scheme.length))})));
  
  
  for(i=0;i<frequency_gene_name.length;i++){
      if(frequency_gene_name.length>1){
        d3.select('#normal_gene_color')
          .appendHTML(`<span class="badge badge-pill badge-primary mr-1 ${i>13?'has-text-dark':'has-text-white'}" style="background-color:${frequency_color_scheme[frequency_gene_name[i]]};"> ${frequency_gene_name[i]} </span>`);
      }
  }
  var normal_flag = new Array(normal_genes_name.length);
  //var normal_flag = new Array(genes_name.length);
  normal_flag.fill(0);

  var normal_Total_entries = arr.variant_type.length; 
  var normal_variant_class_data = _.orderBy(_.values(_.groupBy(arr.variant_class)).map(d => ({name: d[0], count: d.length})),'count','desc');  
  var normal_diff_lolipop_snp_loc = new Array();
  var normal_lolipop_remove = new Array();
  var normal_diff_gene_variant = new Array();
  var normal_nan_removal = new Array();

  for(i=0;i<normal_genes_name.length;i++){
    normal_diff_lolipop_snp_loc[i] = _.orderBy(_.map(_.groupBy(_.map(_.map(arr.gene,((e, z) => e === normal_genes_name[i] ? z : '')).filter(String),p=>arr.protein_change[p].match(/\d+/g)==null?NaN:+arr.protein_change[p].match(/\d+/g)[0])),d=>({loc:d[0], count:d.length})),'count','desc');
    normal_nan_removal[i] = _.map(normal_diff_lolipop_snp_loc[i], d=>_.isNaN(d.loc)?1:0);
    _.remove(normal_diff_lolipop_snp_loc[i],(d,z)=>normal_nan_removal[i][z]);
    normal_lolipop_remove[i] = _.isEmpty(normal_diff_lolipop_snp_loc[i])?1:0;
    normal_diff_gene_variant[i] = _.map(arr.gene,(e,z)=> e===normal_genes_name[i]?z:'').filter(String);
  }                

  var normal_snp_num = _.map(arr.protein_change,d=>d.match(/\d+/g)==null?'nothing':+d.match(/\d+/g)[0]);
  var normal_for_label = _.map(normal_diff_lolipop_snp_loc,d=>_.map(d,d1=>_.map(normal_snp_num,(d2,i)=>d2==d1.loc?i:'').filter(String)));
  var normal_type_of_variant = _.map(normal_for_label,d=>_.map(d,d1=>_.map(d1,d2=>arr.variant_class[d2])));
  var normal_lolipop_color_scheme = _.map(normal_type_of_variant,d=>_.map(d,d1=>_.uniq(d1).length>1?10:+_.map(normal_variant_class_data,(d2,i)=>d2.name===d1[0]?i:'').filter(String)));
 var genes_name = _.map(normal_lolipop_remove,(d,i)=>d?'':normal_genes_name[i]).filter(String);
//disease_genes_name = _.map(disease_lolipop_remove,(d,i)=>d?'':genes_name[i]).filter(String);
//console.log(genes_name);

  normal_lolipop_dynamic_generation(genes_name);
  variant_type_graph(arr);
  snv_class_graph(arr);
  variant_class_coding_non_coding_graph(arr);
  }

</script>

<?php $json_array=[]; ?>



<br><br>
<!--panel for TCGA-->

<div class="container-fluid"> 
 <ul class="list-group list-group-flush">
    <li class="list-group-item list-group-item-info"><h5 class="text-center">Variations from TCGA (Exome somatic specific)</h5></li>
</ul>
</div><br>
 <div class="container"> 

<?php
if($table=="Exome Somatic" && $tcga_es == 0)
{
	if(strpos($_GET["name"], 'Pathway Genes:') !==false){
	echo "<br><h7 class='text-center'><p>No records found for this search term <a class='btn btn-md btn-info' role='button' data-toggle='tooltip' data-placement='right' title='".$pathgene."' ><b>$pathname pathway</b></a> from TCGA database</p></h7></div>"; }
	else{
	echo "<br><h7 class='text-center'><p>No records found for this search term <mark>".$_GET['name']."</mark> from TCGA data</p></h7></div>"; }
}
elseif($table=="Exome Somatic" && $tcga_es > 0)
{
$sqltable="es_tcga";
echo " 
<h6 class='text-center'>";
	if(strpos($_GET["name"], 'Pathway Genes:') !==false){
		echo"<p>Search term <a class='btn btn-md btn-info' role='button' data-toggle='tooltip' data-placement='right' title='".$pathgene."' ><b>$pathname pathway</b></a> returned results from <mark>TCGA $table Variation</mark> section.</p>";
	}
	else{
		echo"<p>Search term <mark>".$_GET['name']."</mark> returned results from <mark>TCGA $table Variation</mark> section.</p>";
	}		
echo"<br><br><mark style='background-color:#EAFAF1;'><b>BM-TCGA:</b> Buccal Mucosa;</mark> <mark style='background-color:#FBEEE6;'><b>OC-TCGA:</b> Oral Cavity;</mark> <mark style='background-color:#F4ECF7;'><b>OT-TCGA:</b> Oral Tongue</mark>  
<br><br><b>NOTE:</b> Data from Head and Neck Squamous Cell carcinoma project of TCGA (HNSCC-TCGA)
</h6><br>
<table id='' class='display nowrap' cellspacing='0' width='100%'> 
<thead class='thead-light'><tr><th style='border: 0.1px solid #ccc'>DBID</th><th style='border: 0.1px solid #ccc'>Gene name</th><th style='border: 0.1px solid #ccc'>Entrez Id</th><th style='border:0.1px solid #ccc'>Disease</th><th style='border: 0.1px solid #ccc'>Chrom</th><th style='border:0.1px solid #ccc'>Start</th><th style='border:0.1px solid #ccc'>End</th><th style='border:0.1px solid #ccc'>Genome change</th><th style='border: 0.1px solid #ccc'>UCSC Browser</th><th style='border:0.1px solid #ccc'>cDNA change</th><th style='border:0.1px solid #ccc'>Codon change</th><th style='border:0.1px solid #ccc'>Protein change</th><th style='border:0.1px solid #ccc'>Variant class</th><th style='border:0.1px solid #ccc'>Variant type</th><th style='border:0.1px solid #ccc'>Referrence Allele</th><th style='border:0.1px solid #ccc'>Tumor Allele</th><th style='border: 0.1px solid #ccc'>dbSNP ID</th><th style='border:0.1px solid #ccc'>Sample Id</th><th style='border:0.1px solid #ccc'>Annotation transcript</th><th style='border:0.1px solid #ccc'>Transcript strand</th><th style='border:0.1px solid #ccc'>Transcript exon</th><th style='border:0.1px solid #ccc'>Transcript position</th><th style='border:0.1px solid #ccc'>Reference</th></tr></thead><tbody>";
f_tcga1();
echo "</tbody></table></div>";
echo "<br><br><br> <div class='container-fluid'>
 <ul class='list-group list-group-flush'>
    <li class='list-group-item list-group-item-info'><h5 class='text-center'>Graphical Representation of TCGA data</h5></li>
</ul>
</div>";

require_once "css-barplot.php";

 if(sizeof($json_array)>0){
  $gene_name = array_values(array_unique($json_array['gene']));

  $con = mysqli_connect("localhost",$config['username'],$config['password'],$config['dbname']);
  $structure_array=array();

  for ($i=0; $i < sizeof($gene_name); $i++) {

   // $query_search="SELECT * FROM uniprot_str WHERE (Hugo_Symbol LIKE '".$gene_name[$i]."')";
   $query_search="SELECT * FROM uniprot_fixed WHERE (Hugo_Symbol LIKE '".$gene_name[$i]."')";
    $raw_results = mysqli_query($con,$query_search)  or die(mysql_error());
    if(mysqli_num_rows($raw_results) > 0){
      $results = mysqli_fetch_assoc($raw_results);
      $structure_array['Row_Index'][] = $results['Row_Index'];

      $structure_array['gene'][] = $results['Hugo_Symbol'];
      $structure_array['Accession_Id'][] = $results['Accession_Id'];
      $structure_array['Structure'][] = $results['Structure'];
    }
  }}

echo "<br><br>
<div class='container'>
<div class='d-flex flex-wrap align-items-start justify-content-center' id='disease_gene_color'></div>
        <br>
    <div class='row'>
      <div class='col'>  <div id='graph_for_disease_variant_class_coding'></div> </div>
      <div class='col' id='remove_this'>  <div id='graph_for_disease_variant_class_noncoding'></div> </div>
      <div class='col'>  <div id='graph_for_disease_variant_type'></div> </div>
      <div class='col'>  <div id='graph_for_disease_snv_class'></div> </div>
    </div>
  </div>
<br><br>
<div class='container'>
    <div class='tabs is-boxed is-fullwidth'>
      <ul id='disease_lollipop_genes_tab'>
      </ul>
    </div>
    <div class='container section' id='disease_lollipop_genes_content'>
    </div>
  </div>
 ";
}
else
{echo"<br><h7 class='text-center'>Our database contains public data from TCGA Exome somatic variation resources. Whole Genome Sequence dataset from TCGA project will be available later once the project data is publicly accessible.</h7></div>";}

?>

<script type="text/javascript" src="../dbgenvoc/graph/d3_disease_variant_class_coding_updated_new.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_disease_variant_class_noncoding_updated_new.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_disease_variant_type_updated.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_disease_snv_class_updated.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_disease_lolipop1.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_disease_lolipop2.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_disease_lolipop3.js"></script>

<script type="text/javascript">
var dis = <?php print json_encode($json_array); ?>;
if(dis !=""){
var pfam_result_tcga = <?php print(json_encode($structure_array)); ?>;
//var Structure = _.map(pfam_result.Structure,d=>JSON.parse(JSON.parse(d).split('\'').join('\"').split('None').join('null').split('False').join('null').split('True').join('null'))[0]);

//var Structure_tcga = _.map(pfam_result_tcga.Structure,d=>JSON.parse(d.split('None').join('null').split('False').join('null').split('True').join('null'))[0]);
var Structure_tcga = _.map(pfam_result_tcga.Structure,d=>JSON.parse(d.split("'").join('"').split('None').join('null').split('False').join('null').split('True').join('null'))[0]);
var genes_name = _.uniq(_.map(dis.gene,d=>d));
var Total_entries_dis = dis.variant_type.length;
     var color_scheme_dis =  [ '#CD212A', '#0F4C81', '#FFA500', '#4A5335', '#798EA4', '#FA7A35', '#00758F', '#EDD59E', '#E8A798', '#9B4722', 

    '#6B5876', '#B89B72', '#282D3C', '#9B9700', '#A09998', '#8dd3c7', '#ffffb3', '#bebada', '#fb8072', '#80b1d3', '#fdb462', '#b3de69', 

    '#fccde5', '#922329', '#bc80bd', '#ccebc5', '#ffed6f', '#1CE6FF', '#FF4A46', '#FFFF00', '#A30059', '#0000A6', '#B79762', '#4FC601', 

    '#FF2F80', '#00C2A0', '#300018', '#7900D7', '#A4E804', '#e6194B', '#3cb44b', '#ffe119', '#4363d8', '#f58231', '#911eb4', '#42d4f4',

    '#f032e6', '#bfef45', '#fabed4', '#469990', '#dcbeff', '#9A6324', '#fffac8', '#800000', '#aaffc3', '#808000', '#ffd8b1', '#000075',

    '#a9a9a9', '#fafafa', '#000000', '#55C6A9', '#996666', '#663333', '#CC9999', '#993333', '#CC6666', '#CC3333', '#330000', '#660000', 

    '#990000', '#CC0000', '#FF0000', '#FF3333', '#FF6666', '#FF9999', '#FFCCCC', '#FF3300', '#CC3300', '#FF6633', '#CC6633', '#993300', 

    '#FF9966', '#FF6600', '#996633', '#CC9966', '#663300', '#CC6600', '#FF9933', '#FFCC99', '#FF9900', '#CC9933', '#996600', '#FFCC66', 

    '#CC9900', '#FFCC33', '#FFCC00', '#999966', '#666633', '#CCCC99', '#999933', '#CCCC66', '#CCCC33', '#333300', '#666600', '#999900', 

    '#CCCC00', '#FFFF00', '#FFFF33', '#FFFF66', '#FFFF99', '#FFFFCC', '#CCFF00', '#99CC00', '#CCFF33', '#99CC33', '#669900', '#CCFF66', 

    '#99FF00', '#669933', '#99CC66', '#336600', '#66CC00', '#99FF33', '#CCFF99', '#66FF00', '#66CC33', '#339900', '#99FF66', '#33CC00', 

    '#66FF33', '#33FF00', '#669966', '#336633', '#99CC99', '#339933', '#66CC66', '#33CC33', '#003300', '#006600', '#009900', '#00CC00', 

    '#00FF00', '#33FF33', '#66FF66', '#99FF99', '#CCFFCC', '#00FF33', '#00CC33', '#33FF66', '#33CC66', '#009933', '#66FF99', '#00FF66', 

    '#339966', '#66CC99', '#006633', '#00CC66', '#33FF99', '#99FFCC', '#00FF99', '#33CC99', '#009966', '#66FFCC', '#00CC99', '#33FFCC', 

    '#00FFCC', '#669999', '#336666', '#99CCCC', '#339999', '#66CCCC', '#33CCCC', '#003333', '#006666', '#009999', '#00CCCC', '#00FFFF', 

    '#33FFFF', '#66FFFF', '#99FFFF', '#CCFFFF', '#00CCFF', '#0099CC', '#33CCFF', '#3399CC', '#006699', '#66CCFF', '#0099FF', '#336699', 

    '#6699CC', '#003366', '#0066CC', '#3399FF', '#99CCFF', '#0066FF', '#3366CC', '#003399', '#6699FF', '#0033CC', '#3366FF', '#0033FF', 

    '#666699', '#333366', '#9999CC', '#333399', '#6666CC', '#3333CC', '#000033', '#000066', '#000099', '#0000CC', '#0000FF', '#3333FF', 

    '#6666FF', '#9999FF', '#CCCCFF', '#3300FF', '#3300CC', '#6633FF', '#6633CC', '#330099', '#9966FF', '#6600FF', '#663399', '#9966CC', 

    '#330066', '#6600CC', '#9933FF', '#CC99FF', '#9900FF', '#9933CC', '#660099', '#CC66FF', '#9900CC', '#CC33FF', '#CC00FF', '#996699', 

    '#663366', '#CC99CC', '#993399', '#CC66CC', '#CC33CC', '#330033', '#660066', '#990099', '#CC00CC', '#FF00FF', '#FF33FF', '#FF66FF', 

    '#FF99FF', '#FFCCFF', '#FF00CC', '#CC0099', '#FF33CC', '#CC3399', '#990066', '#FF66CC', '#FF0099', '#993366', '#CC6699', '#660033', 

    '#CC0066', '#FF3399', '#FF99CC', '#FF0066', '#CC3366', '#990033', '#FF6699', '#CC0033', '#FF3366', '#FF0033' ];        

    var frequency_dis = _.orderBy(_.map(_.groupBy(dis.gene),d=>({gene:d[0], count:d.length})),'count','desc');

    var frequency_gene_name_dis = _.map(frequency_dis,d=>d.gene);

    var frequency_color_scheme_dis = _.assign(..._.map(frequency_gene_name_dis,(d,i)=>({[d]:i<=color_scheme_dis.length?color_scheme_dis[i]:d3.interpolateSinebow((i-color_scheme_dis.length)/(Total_entries_dis-color_scheme_dis.length))})));

    for(i=0;i<frequency_gene_name_dis.length;i++){
    if(frequency_gene_name_dis.length>1){
      d3.select('#disease_gene_color')
        .appendHTML(`<span class="badge badge-pill badge-primary mr-1 ${i>13?'has-text-dark':'has-text-white'}" style="background-color:${frequency_color_scheme_dis[frequency_gene_name_dis[i]]};"> ${frequency_gene_name_dis[i]} </span>`);
    }
}




var disease_flag = new Array(genes_name.length);
disease_flag.fill(0);

var disease_Total_entries = dis.variant_type.length; 
var disease_variant_class_data = _.orderBy(_.values(_.groupBy(dis.variant_class)).map(d => ({name: d[0], count: d.length})),'count','desc');  
var disease_diff_lolipop_snp_loc = new Array();
var disease_lolipop_remove = new Array();
var disease_diff_gene_variant = new Array();
var disease_nan_removal = new Array();

for(i=0;i<genes_name.length;i++){
  disease_diff_lolipop_snp_loc[i] = _.orderBy(_.map(_.groupBy(_.map(_.map(dis.gene,((e, z) => e === genes_name[i] ? z : '')).filter(String),p=>dis.protein_change[p].match(/\d+/g)==null?NaN:+dis.protein_change[p].match(/\d+/g)[0])),d=>({loc:d[0], count:d.length})),'count','desc');
  disease_nan_removal[i] = _.map(disease_diff_lolipop_snp_loc[i], d=>_.isNaN(d.loc)?1:0);
  _.remove(disease_diff_lolipop_snp_loc[i],(d,z)=>disease_nan_removal[i][z]);
  disease_lolipop_remove[i] = _.isEmpty(disease_diff_lolipop_snp_loc[i])?1:0;
  disease_diff_gene_variant[i] = _.map(dis.gene,(e,z)=> e===genes_name[i]?z:'').filter(String);
}                

var disease_snp_num = _.map(dis.protein_change,d=>d.match(/\d+/g)==null?'nothing':+d.match(/\d+/g)[0]);
var disease_for_label = _.map(disease_diff_lolipop_snp_loc,d=>_.map(d,d1=>_.map(disease_snp_num,(d2,i)=>d2==d1.loc?i:'').filter(String)));
var disease_type_of_variant = _.map(disease_for_label,d=>_.map(d,d1=>_.map(d1,d2=>dis.variant_class[d2])));
var disease_lolipop_color_scheme = _.map(disease_type_of_variant,d=>_.map(d,d1=>_.uniq(d1).length>1?10:+_.map(disease_variant_class_data,(d2,i)=>d2.name===d1[0]?i:'').filter(String)));
disease_genes_name = _.map(disease_lolipop_remove,(d,i)=>d?'':genes_name[i]).filter(String);

disease_lolipop_dynamic_generation(disease_genes_name);
disease_variant_class_coding_graph(dis);
var empty = disease_variant_class_noncoding_graph(dis);
  if(empty=='empty'){
    $('#remove_this').remove();
  }
disease_variant_type_graph(dis);
disease_snv_class_graph(dis);
}
</script>


<br><br>
<?php $json_array=[]; ?>

<!--panel for Journal data-->

<div class="container-fluid"> 
 <ul class="list-group list-group-flush">
    <li class="list-group-item list-group-item-info"><h5 class="text-center">Variations from peer-reviewed papers</h5></li>
</ul>
</div><br>
 <div class="container"> 

<?php
if($table=="Exome Somatic" && $jr_es == 0)
{echo "<br><p><h7 class='text-center'>No records found for this search term from peer-reviewed paper resources as of now. </h7></p></div>"; }
elseif($table=="Exome Somatic" && $jr_es > 0)
{
$sqltable="es_journal";
echo " 
<h6 class='text-center'>
<br><br><b>OSCC:</b> Oral Squamous Cell Carcinoma  <b>OTSCC:</b> Oral Tongue Squamous Cell Carcinoma  
</h6><br>
<table id='' class='display nowrap' cellspacing='0' width='100%'>
<thead class='thead-light'><tr><th style='border: 0.1px solid #ccc'>DBID</th><th style='border: 0.1px solid #ccc'>Gene name</th><th style='border: 0.1px solid #ccc'>Entrez Id</th><th style='border:0.1px solid #ccc'>Disease</th><th style='border: 0.1px solid #ccc'>Chrom</th><th style='border:0.1px solid #ccc'>Start</th><th style='border:0.1px solid #ccc'>End</th><th style='border:0.1px solid #ccc'>Genome change</th><th style='border: 0.1px solid #ccc'>UCSC Browser</th><th style='border:0.1px solid #ccc'>cDNA change</th><th style='border:0.1px solid #ccc'>Codon change</th><th style='border:0.1px solid #ccc'>Protein change</th><th style='border:0.1px solid #ccc'>Variant class</th><th style='border:0.1px solid #ccc'>Variant type</th><th style='border:0.1px solid #ccc'>Referrence Allele</th><th style='border:0.1px solid #ccc'>Tumor Allele</th><th style='border: 0.1px solid #ccc'>dbSNP ID</th><th style='border:0.1px solid #ccc'>Sample Id</th><th style='border:0.1px solid #ccc'>Annotation transcript</th><th style='border:0.1px solid #ccc'>Transcript strand</th><th style='border:0.1px solid #ccc'>Transcript exon</th><th style='border:0.1px solid #ccc'>Transcript position</th><th style='border:0.1px solid #ccc'>Reference</th></tr></thead><tbody>";
//<th style='border:0.1px solid #ccc'>Population</th></tr></thead><tbody>";
f_esjr();
echo "</tbody></table></div>";
echo "<br><br><br> <div class='container-fluid'>
 <ul class='list-group list-group-flush'>
    <li class='list-group-item list-group-item-info'><h5 class='text-center'>Graphical Representation of peer-reviewed paper data</h5></li>
</ul>
</div>";

require_once "css-barplot.php";
if(sizeof($json_array)>0){
  $gene_name = array_values(array_unique($json_array['gene']));

  $con = mysqli_connect("localhost",$config['username'],$config['password'],$config['dbname']);
  $structure_array=array();

  for ($i=0; $i < sizeof($gene_name); $i++) {

   //$query_search="SELECT * FROM uniprot_str WHERE (Hugo_Symbol LIKE '".$gene_name[$i]."')";
   $query_search="SELECT * FROM uniprot_fixed WHERE (Hugo_Symbol LIKE '".$gene_name[$i]."')";
    $raw_results = mysqli_query($con,$query_search)  or die(mysql_error());
    if(mysqli_num_rows($raw_results) > 0){
      $results = mysqli_fetch_assoc($raw_results);
      $structure_array['Row_Index'][] = $results['Row_Index'];

      $structure_array['gene'][] = $results['Hugo_Symbol'];
      $structure_array['Accession_Id'][] = $results['Accession_Id'];
      $structure_array['Structure'][] = $results['Structure'];
    }
  }}

echo "<br><br>
<div class='container'>
<div class='d-flex flex-wrap align-items-start justify-content-center' id='jr_gene_color'></div>
        <br>
    <div class='row'>
      <div class='col'>  <div id='graph_for_jr_variant_class_coding'></div> </div>
      <div class='col' id='remove_this'>  <div id='graph_for_jr_variant_class_noncoding'></div> </div>
      <div class='col'>  <div id='graph_for_jr_variant_type'></div> </div>
      <div class='col'>  <div id='graph_for_jr_snv_class'></div> </div>
    </div>
  </div>
<br><br>
<div class='container'>
    <div class='tabs is-boxed is-fullwidth'>
      <ul id='jr_lollipop_genes_tab'>
      </ul>
    </div>
    <div class='container section' id='jr_lollipop_genes_content'>
    </div>
  </div>
 ";
}
else
{echo"<br><h7 class='text-center'> No Whole Genome Sequence dataset is available from peer-reviewed paper resources as of now.</h7></div>";}
?>
<script type="text/javascript" src="../dbgenvoc/graph/d3_jr_variant_class_coding_updated_new.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_jr_variant_class_noncoding_updated_new.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_jr_variant_type_updated.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_jr_snv_class_updated.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_jr_lolipop1.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_jr_lolipop2.js"></script>
<script type="text/javascript" src="../dbgenvoc/graph/d3_jr_lolipop3.js"></script>

<script type="text/javascript">
var disjr = <?php print json_encode($json_array); ?>;
if(disjr !=""){
var pfam_result_jr = <?php print(json_encode($structure_array)); ?>;
//var Structure = _.map(pfam_result.Structure,d=>JSON.parse(JSON.parse(d).split('\'').join('\"').split('None').join('null').split('False').join('null').split('True').join('null'))[0]);
//var Structure_jr = _.map(pfam_result_jr.Structure,d=>JSON.parse(d.split('None').join('null').split('False').join('null').split('True').join('null'))[0]);
var Structure_jr = _.map(pfam_result_jr.Structure,d=>JSON.parse(d.split("'").join('"').split('None').join('null').split('False').join('null').split('True').join('null'))[0]);
var genes_jr = _.uniq(_.map(disjr.gene,d=>d));

     var Total_entries_disjr = disjr.variant_type.length;
     var color_scheme_disjr =  [ '#CD212A', '#0F4C81', '#FFA500', '#4A5335', '#798EA4', '#FA7A35', '#00758F', '#EDD59E', '#E8A798', '#9B4722', 

    '#6B5876', '#B89B72', '#282D3C', '#9B9700', '#A09998', '#8dd3c7', '#ffffb3', '#bebada', '#fb8072', '#80b1d3', '#fdb462', '#b3de69', 

    '#fccde5', '#922329', '#bc80bd', '#ccebc5', '#ffed6f', '#1CE6FF', '#FF4A46', '#FFFF00', '#A30059', '#0000A6', '#B79762', '#4FC601', 

    '#FF2F80', '#00C2A0', '#300018', '#7900D7', '#A4E804', '#e6194B', '#3cb44b', '#ffe119', '#4363d8', '#f58231', '#911eb4', '#42d4f4',

    '#f032e6', '#bfef45', '#fabed4', '#469990', '#dcbeff', '#9A6324', '#fffac8', '#800000', '#aaffc3', '#808000', '#ffd8b1', '#000075',

    '#a9a9a9', '#fafafa', '#000000', '#55C6A9', '#996666', '#663333', '#CC9999', '#993333', '#CC6666', '#CC3333', '#330000', '#660000', 

    '#990000', '#CC0000', '#FF0000', '#FF3333', '#FF6666', '#FF9999', '#FFCCCC', '#FF3300', '#CC3300', '#FF6633', '#CC6633', '#993300', 

    '#FF9966', '#FF6600', '#996633', '#CC9966', '#663300', '#CC6600', '#FF9933', '#FFCC99', '#FF9900', '#CC9933', '#996600', '#FFCC66', 

    '#CC9900', '#FFCC33', '#FFCC00', '#999966', '#666633', '#CCCC99', '#999933', '#CCCC66', '#CCCC33', '#333300', '#666600', '#999900', 

    '#CCCC00', '#FFFF00', '#FFFF33', '#FFFF66', '#FFFF99', '#FFFFCC', '#CCFF00', '#99CC00', '#CCFF33', '#99CC33', '#669900', '#CCFF66', 

    '#99FF00', '#669933', '#99CC66', '#336600', '#66CC00', '#99FF33', '#CCFF99', '#66FF00', '#66CC33', '#339900', '#99FF66', '#33CC00', 

    '#66FF33', '#33FF00', '#669966', '#336633', '#99CC99', '#339933', '#66CC66', '#33CC33', '#003300', '#006600', '#009900', '#00CC00', 

    '#00FF00', '#33FF33', '#66FF66', '#99FF99', '#CCFFCC', '#00FF33', '#00CC33', '#33FF66', '#33CC66', '#009933', '#66FF99', '#00FF66', 

    '#339966', '#66CC99', '#006633', '#00CC66', '#33FF99', '#99FFCC', '#00FF99', '#33CC99', '#009966', '#66FFCC', '#00CC99', '#33FFCC', 

    '#00FFCC', '#669999', '#336666', '#99CCCC', '#339999', '#66CCCC', '#33CCCC', '#003333', '#006666', '#009999', '#00CCCC', '#00FFFF', 

    '#33FFFF', '#66FFFF', '#99FFFF', '#CCFFFF', '#00CCFF', '#0099CC', '#33CCFF', '#3399CC', '#006699', '#66CCFF', '#0099FF', '#336699', 

    '#6699CC', '#003366', '#0066CC', '#3399FF', '#99CCFF', '#0066FF', '#3366CC', '#003399', '#6699FF', '#0033CC', '#3366FF', '#0033FF', 

    '#666699', '#333366', '#9999CC', '#333399', '#6666CC', '#3333CC', '#000033', '#000066', '#000099', '#0000CC', '#0000FF', '#3333FF', 

    '#6666FF', '#9999FF', '#CCCCFF', '#3300FF', '#3300CC', '#6633FF', '#6633CC', '#330099', '#9966FF', '#6600FF', '#663399', '#9966CC', 

    '#330066', '#6600CC', '#9933FF', '#CC99FF', '#9900FF', '#9933CC', '#660099', '#CC66FF', '#9900CC', '#CC33FF', '#CC00FF', '#996699', 

    '#663366', '#CC99CC', '#993399', '#CC66CC', '#CC33CC', '#330033', '#660066', '#990099', '#CC00CC', '#FF00FF', '#FF33FF', '#FF66FF', 

    '#FF99FF', '#FFCCFF', '#FF00CC', '#CC0099', '#FF33CC', '#CC3399', '#990066', '#FF66CC', '#FF0099', '#993366', '#CC6699', '#660033', 

    '#CC0066', '#FF3399', '#FF99CC', '#FF0066', '#CC3366', '#990033', '#FF6699', '#CC0033', '#FF3366', '#FF0033' ];        

    var frequency_disjr = _.orderBy(_.map(_.groupBy(disjr.gene),d=>({gene:d[0], count:d.length})),'count','desc');

    var frequency_gene_name_disjr = _.map(frequency_disjr,d=>d.gene);

    var frequency_color_scheme_disjr = _.assign(..._.map(frequency_gene_name_disjr,(d,i)=>({[d]:i<=color_scheme_disjr.length?color_scheme_disjr[i]:d3.interpolateSinebow((i-color_scheme_disjr.length)/(Total_entries_disjr-color_scheme_disjr.length))})));

    for(i=0;i<frequency_gene_name_disjr.length;i++){
    if(frequency_gene_name_disjr.length>1){
      d3.select('#jr_gene_color')
        .appendHTML(`<span class="badge badge-pill badge-primary mr-1 ${i>13?'has-text-dark':'has-text-white'}" style="background-color:${frequency_color_scheme_disjr[frequency_gene_name_disjr[i]]};"> ${frequency_gene_name_disjr[i]} </span>`);
    }
}


var jr_flag = new Array(genes_jr.length);
jr_flag.fill(0);

var jr_Total_entries = disjr.variant_type.length; 
var jr_variant_class_data = _.orderBy(_.values(_.groupBy(disjr.variant_class)).map(d => ({name: d[0], count: d.length})),'count','desc');  
var jr_diff_lolipop_snp_loc = new Array();
var jr_lolipop_remove = new Array();
var jr_diff_gene_variant = new Array();
var jr_nan_removal = new Array();

for(i=0;i<genes_jr.length;i++){
  jr_diff_lolipop_snp_loc[i] = _.orderBy(_.map(_.groupBy(_.map(_.map(disjr.gene,((e, z) => e === genes_jr[i] ? z : '')).filter(String),p=>disjr.protein_change[p].match(/\d+/g)==null?NaN:+disjr.protein_change[p].match(/\d+/g)[0])),d=>({loc:d[0], count:d.length})),'count','desc');
  jr_nan_removal[i] = _.map(jr_diff_lolipop_snp_loc[i], d=>_.isNaN(d.loc)?1:0);
  _.remove(jr_diff_lolipop_snp_loc[i],(d,z)=>jr_nan_removal[i][z]);
  jr_lolipop_remove[i] = _.isEmpty(jr_diff_lolipop_snp_loc[i])?1:0;
  jr_diff_gene_variant[i] = _.map(disjr.gene,(e,z)=> e===genes_jr[i]?z:'').filter(String);
}                
var jr_snp_num = _.map(disjr.protein_change,d=>d.match(/\d+/g)==null?'nothing':+d.match(/\d+/g)[0]);
var jr_for_label = _.map(jr_diff_lolipop_snp_loc,d=>_.map(d,d1=>_.map(jr_snp_num,(d2,i)=>d2==d1.loc?i:'').filter(String)));
var jr_type_of_variant = _.map(jr_for_label,d=>_.map(d,d1=>_.map(d1,d2=>disjr.variant_class[d2])));
var jr_lolipop_color_scheme = _.map(jr_type_of_variant,d=>_.map(d,d1=>_.uniq(d1).length>1?10:+_.map(jr_variant_class_data,(d2,i)=>d2.name===d1[0]?i:'').filter(String)));
jr_genes_name = _.map(jr_lolipop_remove,(d,i)=>d?'':genes_jr[i]).filter(String);

jr_lolipop_dynamic_generation(jr_genes_name);
jr_variant_class_coding_graph(disjr);
var empty = jr_variant_class_noncoding_graph(disjr);
  if(empty=='empty'){
    $('#remove_this').remove();
  }
jr_variant_type_graph(disjr);
jr_snv_class_graph(disjr);
}
</script>


<?php //print json_encode($json_array); ?>


<?php
function ef_som()
{
$sqltable="exome_somatic";
global $es1, $search, $other, $chr, $start, $end, $servername,$username, $password, $dbname, $con, $config,$json_array;
//$con=mysqli_connect($servername,$username,$password,$dbname);
$result = mysqli_query($con, "$es1");
while($row = mysqli_fetch_array($result))
{

$json_array["esm_id"][]=$row["esm_id"];
$json_array["gene"][]=$row["gene"];
$json_array["entrez_gene_id"][]=$row["entrez_gene_id"];
$json_array["ncbi_build"][]=$row["ncbi_build"];
$json_array["chrom"][]=$row["chrom"];
$json_array["start"][]=$row["start"];
$json_array["end"][]=$row["end"];
$json_array["variant_class"][]=$row["variant_class"];
$json_array["variant_type"][]=$row["variant_type"];
$json_array["ref_allele"][]=$row["ref_allele"];
$json_array["tumor_seq_allele2"][]=$row["tumor_seq_allele2"];
$json_array["dbsnp_rs"][]=$row["dbsnp_rs"];
$json_array["tumor_sample_barcode"][]=$row["tumor_sample_barcode"];
//$json_array["validation_status"][]=$row["validation_status"];
//$json_array["validation_method"][]=$row["validation_method"];
$json_array["genome_change"][]=$row["genome_change"];
$json_array["annotation_transcript"][]=$row["annotation_transcript"];
$json_array["cDNA_change"][]=$row["cDNA_change"];
$json_array["codon_change"][]=$row["codon_change"];
$json_array["protein_change"][]=$row["protein_change"];
$json_array["disease"][]=$row["disease"];
//$json_array["reference_url"][]=$row["reference_url"];
//$json_array["reference"][]=$row["reference"];
//$json_array["remarks"][]=$row["remarks"];

$ucsc_url="https://genome.ucsc.edu/cgi-bin/hgTracks?db=hg19&lastVirtModeType=default&lastVirtModeExtraState=&virtModeType=default&virtMode=0&nonVirtPosition=&position=".$row['chrom']."%3A".$row['start']."-".$row['end']."&hgsid=783385835_z0061mD0u0xo6HFQCdLHaeOZp9UA";

echo "<tr>";
echo "<td style='border:0.1px solid #ccc;' >esm" . $row['esm_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['gene'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='https://www.ncbi.nlm.nih.gov/gene/".$row['entrez_gene_id']."'>" . htmlspecialchars($row['entrez_gene_id']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['disease'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['chrom'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['start'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['end'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['genome_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='$ucsc_url'>" . htmlspecialchars($row['chrom'].':'.$row['start'].'-'.$row['end']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['cDNA_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['codon_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['protein_change'] . "</td>";
if($row['variant_class']=='Silent'){
echo "<td style='border:0.1px solid #ccc;' ><font color='green'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Missense_Mutation'||$row['variant_class']=='In_Frame_Del'||$row['variant_class']=='In_Frame_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='gold'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Nonsense_Mutation'||$row['variant_class']=='Nonstop_Mutation'||$row['variant_class']=='Splice_Site'||$row['variant_class']=='Frame_Shift_Del'||$row['variant_class']=='Frame_Shift_Ins'||$row['variant_class']=='Start_Codon_Del'||$row['variant_class']=='Start_Codon_Ins'||$row['variant_class']=='Start_Codon_SNP'||$row['variant_class']=='Translation_Start_Site'||$row['variant_class']=='Stop_Codon_Del'||$row['variant_class']=='Stop_Codon_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='red'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/UTR/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/Flank/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='De_novo_Start_InFrame'||$row['variant_class']=='De_novo_Start_OutOfFrame'||$row['variant_class']=='IGR'||$row['variant_class']=='Intron'||$row['variant_class']=='ncRNA'){echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}

echo "<td style='border:0.1px solid #ccc;' >" . $row['variant_type'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['ref_allele'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_seq_allele2'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['dbsnp_rs'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['sample_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['annotation_transcript'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_strand'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_exon'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_position'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='".$row['reference_url']."'>" . htmlspecialchars($row['reference']) . "</a></td>";
//echo "<td style='border:0.1px solid #ccc;' >" . $row['remarks'] . "</td>";
echo "</tr>";

}
mysqli_free_result($result);
}
function ef_germ()
{
$sqltable="exome_germline";
global $eg1, $search, $other, $chr, $start, $end, $servername,$username, $password, $dbname, $con, $config,$json_array;
//$con=mysqli_connect($servername,$username,$password,$dbname);
$result = mysqli_query($con, "$eg1");
while($row = mysqli_fetch_array($result))
{

$json_array["egm_id"][]=$row["egm_id"];
$json_array["gene"][]=$row["gene"];
$json_array["entrez_gene_id"][]=$row["entrez_gene_id"];
$json_array["ncbi_build"][]=$row["ncbi_build"];
$json_array["chrom"][]=$row["chrom"];
$json_array["start"][]=$row["start"];
$json_array["end"][]=$row["end"];
$json_array["variant_class"][]=$row["variant_class"];
$json_array["variant_type"][]=$row["variant_type"];
$json_array["ref_allele"][]=$row["ref_allele"];
$json_array["tumor_seq_allele2"][]=$row["tumor_seq_allele2"];
$json_array["dbsnp_rs"][]=$row["dbsnp_rs"];
$json_array["tumor_sample_barcode"][]=$row["tumor_sample_barcode"];
//$json_array["validation_status"][]=$row["validation_status"];
//$json_array["validation_method"][]=$row["validation_method"];
$json_array["genome_change"][]=$row["genome_change"];
$json_array["annotation_transcript"][]=$row["annotation_transcript"];
$json_array["cDNA_change"][]=$row["cDNA_change"];
$json_array["codon_change"][]=$row["codon_change"];
$json_array["protein_change"][]=$row["protein_change"];
$json_array["disease"][]=$row["disease"];
//$json_array["reference_url"][]=$row["reference_url"];
//$json_array["reference"][]=$row["reference"];
//$json_array["remarks"][]=$row["remarks"];


$ucsc_url="https://genome.ucsc.edu/cgi-bin/hgTracks?db=hg19&lastVirtModeType=default&lastVirtModeExtraState=&virtModeType=default&virtMode=0&nonVirtPosition=&position=".$row['chrom']."%3A".$row['start']."-".$row['end']."&hgsid=783385835_z0061mD0u0xo6HFQCdLHaeOZp9UA";

echo "<tr>";
echo "<td style='border:0.1px solid #ccc;' >egm" . $row['egm_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['gene'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='https://www.ncbi.nlm.nih.gov/gene/".$row['entrez_gene_id']."'>" . htmlspecialchars($row['entrez_gene_id']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['disease'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['chrom'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['start'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['end'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['genome_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='$ucsc_url'>" . htmlspecialchars($row['chrom'].':'.$row['start'].'-'.$row['end']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['cDNA_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['codon_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['protein_change'] . "</td>";
if($row['variant_class']=='Silent'){
echo "<td style='border:0.1px solid #ccc;' ><font color='green'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Missense_Mutation'||$row['variant_class']=='In_Frame_Del'||$row['variant_class']=='In_Frame_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='gold'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Nonsense_Mutation'||$row['variant_class']=='Nonstop_Mutation'||$row['variant_class']=='Splice_Site'||$row['variant_class']=='Frame_Shift_Del'||$row['variant_class']=='Frame_Shift_Ins'||$row['variant_class']=='Start_Codon_Del'||$row['variant_class']=='Start_Codon_Ins'||$row['variant_class']=='Start_Codon_SNP'||$row['variant_class']=='Translation_Start_Site'||$row['variant_class']=='Stop_Codon_Del'||$row['variant_class']=='Stop_Codon_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='red'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/UTR/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/Flank/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='De_novo_Start_InFrame'||$row['variant_class']=='De_novo_Start_OutOfFrame'||$row['variant_class']=='IGR'||$row['variant_class']=='Intron'||$row['variant_class']=='ncRNA'){echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}

echo "<td style='border:0.1px solid #ccc;' >" . $row['variant_type'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['ref_allele'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_seq_allele2'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['dbsnp_rs'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['sample_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['annotation_transcript'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_strand'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_exon'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_position'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='".$row['reference_url']."'>" . htmlspecialchars($row['reference']) . "</a></td>";
//echo "<td style='border:0.1px solid #ccc;' >" . $row['remarks'] . "</td>";
echo "</tr>";

}
mysqli_free_result($result);
}
/*
function tf_som()
{
$sqltable="targeted_somatic";
global $ts1, $search, $other, $chr, $start, $end, $servername,$username, $password, $dbname, $con,$config,$json_array;
//$con=mysqli_connect($servername,$username,$password,$dbname);
$result = mysqli_query($con, "$ts1");
while($row = mysqli_fetch_array($result))
{

$json_array["tsm_id"][]=$row["tsm_id"];
$json_array["gene"][]=$row["gene"];
$json_array["entrez_gene_id"][]=$row["entrez_gene_id"];
$json_array["ncbi_build"][]=$row["ncbi_build"];
$json_array["chrom"][]=$row["chrom"];
$json_array["start"][]=$row["start"];
$json_array["end"][]=$row["end"];
$json_array["variant_class"][]=$row["variant_class"];
$json_array["variant_type"][]=$row["variant_type"];
$json_array["ref_allele"][]=$row["ref_allele"];
$json_array["tumor_seq_allele2"][]=$row["tumor_seq_allele2"];
$json_array["dbsnp_rs"][]=$row["dbsnp_rs"];
$json_array["tumor_sample_barcode"][]=$row["tumor_sample_barcode"];
//$json_array["validation_status"][]=$row["validation_status"];
//$json_array["validation_method"][]=$row["validation_method"];
$json_array["genome_change"][]=$row["genome_change"];
$json_array["annotation_transcript"][]=$row["annotation_transcript"];
$json_array["cDNA_change"][]=$row["cDNA_change"];
$json_array["codon_change"][]=$row["codon_change"];
$json_array["protein_change"][]=$row["protein_change"];
$json_array["disease"][]=$row["disease"];
//$json_array["reference_url"][]=$row["reference_url"];
//$json_array["reference"][]=$row["reference"];
//$json_array["remarks"][]=$row["remarks"];

$ucsc_url="https://genome.ucsc.edu/cgi-bin/hgTracks?db=hg19&lastVirtModeType=default&lastVirtModeExtraState=&virtModeType=default&virtMode=0&nonVirtPosition=&position=".$row['chrom']."%3A".$row['start']."-".$row['end']."&hgsid=783385835_z0061mD0u0xo6HFQCdLHaeOZp9UA";

echo "<tr>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tsm_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['gene'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='https://www.ncbi.nlm.nih.gov/gene/".$row['entrez_gene_id']."'>" . htmlspecialchars($row['entrez_gene_id']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['disease'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['chrom'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['start'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['end'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['genome_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='$ucsc_url'>" . htmlspecialchars($row['chrom'].':'.$row['start'].'-'.$row['end']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['cDNA_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['codon_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['protein_change'] . "</td>";
if($row['variant_class']=='Silent'){
echo "<td style='border:0.1px solid #ccc;' ><font color='green'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Missense_Mutation'||$row['variant_class']=='In_Frame_Del'||$row['variant_class']=='In_Frame_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='gold'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Nonsense_Mutation'||$row['variant_class']=='Nonstop_Mutation'||$row['variant_class']=='Splice_Site'||$row['variant_class']=='Frame_Shift_Del'||$row['variant_class']=='Frame_Shift_Ins'||$row['variant_class']=='Start_Codon_Del'||$row['variant_class']=='Start_Codon_Ins'||$row['variant_class']=='Start_Codon_SNP'||$row['variant_class']=='Translation_Start_Site'|| $row['variant_class']=='Stop_Codon_Del'||$row['variant_class']=='Stop_Codon_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='red'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/UTR/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/Flank/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='De_novo_Start_InFrame'||$row['variant_class']=='De_novo_Start_OutOfFrame'||$row['variant_class']=='IGR'||$row['variant_class']=='Intron'||$row['variant_class']=='ncRNA'){echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}

echo "<td style='border:0.1px solid #ccc;' >" . $row['variant_type'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['ref_allele'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_seq_allele2'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['dbsnp_rs'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['sample_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['annotation_transcript'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_strand'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_exon'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_position'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='".$row['reference_url']."'>" . htmlspecialchars($row['reference']) . "</a></td>";
//echo "<td style='border:0.1px solid #ccc;' >" . $row['remarks'] . "</td>";
echo "</tr>";

}
mysqli_free_result($result);
}

function tf_germ()
{
$sqltable="targeted_germline";
global $tg1, $search, $other, $chr, $start, $end, $sqltable,$servername,$username, $password, $dbname, $con, $config,$json_array;
//$con=mysqli_connect($servername,$username,$password,$dbname);
$result = mysqli_query($con, "$tg1");
while($row = mysqli_fetch_array($result))
{

$json_array["tgm_id"][]=$row["tgm_id"];
$json_array["gene"][]=$row["gene"];
$json_array["entrez_gene_id"][]=$row["entrez_gene_id"];
$json_array["ncbi_build"][]=$row["ncbi_build"];
$json_array["chrom"][]=$row["chrom"];
$json_array["start"][]=$row["start"];
$json_array["end"][]=$row["end"];
$json_array["variant_class"][]=$row["variant_class"];
$json_array["variant_type"][]=$row["variant_type"];
$json_array["ref_allele"][]=$row["ref_allele"];
$json_array["tumor_seq_allele2"][]=$row["tumor_seq_allele2"];
$json_array["dbsnp_rs"][]=$row["dbsnp_rs"];
$json_array["tumor_sample_barcode"][]=$row["tumor_sample_barcode"];
//$json_array["validation_status"][]=$row["validation_status"];
//$json_array["validation_method"][]=$row["validation_method"];
$json_array["genome_change"][]=$row["genome_change"];
$json_array["annotation_transcript"][]=$row["annotation_transcript"];
$json_array["cDNA_change"][]=$row["cDNA_change"];
$json_array["codon_change"][]=$row["codon_change"];
$json_array["protein_change"][]=$row["protein_change"];
$json_array["disease"][]=$row["disease"];
//$json_array["reference_url"][]=$row["reference_url"];
//$json_array["reference"][]=$row["reference"];
//$json_array["remarks"][]=$row["remarks"];

$ucsc_url="https://genome.ucsc.edu/cgi-bin/hgTracks?db=hg19&lastVirtModeType=default&lastVirtModeExtraState=&virtModeType=default&virtMode=0&nonVirtPosition=&position=".$row['chrom']."%3A".$row['start']."-".$row['end']."&hgsid=783385835_z0061mD0u0xo6HFQCdLHaeOZp9UA";

echo "<tr>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tgm_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['gene'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='https://www.ncbi.nlm.nih.gov/gene/".$row['entrez_gene_id']."'>" . htmlspecialchars($row['entrez_gene_id']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['disease'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['chrom'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['start'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['end'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['genome_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='$ucsc_url'>" . htmlspecialchars($row['chrom'].':'.$row['start'].'-'.$row['end']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['cDNA_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['codon_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['protein_change'] . "</td>";
if($row['variant_class']=='Silent'){
echo "<td style='border:0.1px solid #ccc;' ><font color='green'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Missense_Mutation'||$row['variant_class']=='In_Frame_Del'||$row['variant_class']=='In_Frame_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='gold'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Nonsense_Mutation'||$row['variant_class']=='Nonstop_Mutation'||$row['variant_class']=='Splice_Site'||$row['variant_class']=='Frame_Shift_Del'||$row['variant_class']=='Frame_Shift_Ins'||$row['variant_class']=='Start_Codon_Del'||$row['variant_class']=='Start_Codon_Ins'||$row['variant_class']=='Start_Codon_SNP'||$row['variant_class']=='Stop_Codon_Del'||$row['variant_class']=='Stop_Codon_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='red'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/UTR/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/Flank/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='De_novo_Start_InFrame'||$row['variant_class']=='De_novo_Start_OutOfFrame'||$row['variant_class']=='IGR'||$row['variant_class']=='Intron'||$row['variant_class']=='ncRNA'){echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}

echo "<td style='border:0.1px solid #ccc;' >" . $row['variant_type'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['ref_allele'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_seq_allele2'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['dbsnp_rs'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['sample_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['annotation_transcript'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_strand'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_exon'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_position'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='".$row['reference_url']."'>" . htmlspecialchars($row['reference']) . "</a></td>";
//echo "<td style='border:0.1px solid #ccc;' >" . $row['remarks'] . "</td>";
echo "</tr>";

}
mysqli_free_result($result);
}*/
function wf_som()
{
$sqltable="wg_somatic";
global $ws1, $search, $other, $chr, $start, $end, $sqltable,$servername,$username, $password, $dbname, $con, $config,$json_array;
//$con=mysqli_connect($servername,$username,$password,$dbname);
$result = mysqli_query($con, "$ws1");
while($row = mysqli_fetch_array($result))
{
$json_array["wsm_id"][]=$row["wsm_id"];
$json_array["gene"][]=$row["gene"];
$json_array["entrez_gene_id"][]=$row["entrez_gene_id"];
$json_array["ncbi_build"][]=$row["ncbi_build"];
$json_array["chrom"][]=$row["chrom"];
$json_array["start"][]=$row["start"];
$json_array["end"][]=$row["end"];
$json_array["variant_class"][]=$row["variant_class"];
$json_array["variant_type"][]=$row["variant_type"];
$json_array["ref_allele"][]=$row["ref_allele"];
$json_array["tumor_seq_allele2"][]=$row["tumor_seq_allele2"];
$json_array["dbsnp_rs"][]=$row["dbsnp_rs"];
$json_array["tumor_sample_barcode"][]=$row["tumor_sample_barcode"];
//$json_array["validation_status"][]=$row["validation_status"];
//$json_array["validation_method"][]=$row["validation_method"];
$json_array["genome_change"][]=$row["genome_change"];
$json_array["annotation_transcript"][]=$row["annotation_transcript"];
$json_array["cDNA_change"][]=$row["cDNA_change"];
$json_array["codon_change"][]=$row["codon_change"];
$json_array["protein_change"][]=$row["protein_change"];
$json_array["disease"][]=$row["disease"];
//$json_array["reference_url"][]=$row["reference_url"];
//$json_array["reference"][]=$row["reference"];
//$json_array["remarks"][]=trim($row["remarks"]);

$ucsc_url="https://genome.ucsc.edu/cgi-bin/hgTracks?db=hg19&lastVirtModeType=default&lastVirtModeExtraState=&virtModeType=default&virtMode=0&nonVirtPosition=&position=".$row['chrom']."%3A".$row['start']."-".$row['end']."&hgsid=783385835_z0061mD0u0xo6HFQCdLHaeOZp9UA";
echo "<tr>";
echo "<td style='border:0.1px solid #ccc;' >wsm" . $row['wsm_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['gene'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='https://www.ncbi.nlm.nih.gov/gene/".$row['entrez_gene_id']."'>" . htmlspecialchars($row['entrez_gene_id']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['disease'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['chrom'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['start'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['end'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['genome_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='$ucsc_url'>" . htmlspecialchars($row['chrom'].':'.$row['start'].'-'.$row['end']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['cDNA_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['codon_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['protein_change'] . "</td>";
if($row['variant_class']=='Silent'){
echo "<td style='border:0.1px solid #ccc;' ><font color='green'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Missense_Mutation'||$row['variant_class']=='In_Frame_Del'||$row['variant_class']=='In_Frame_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='gold'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Nonsense_Mutation'||$row['variant_class']=='Nonstop_Mutation'||$row['variant_class']=='Splice_Site'||$row['variant_class']=='Frame_Shift_Del'||$row['variant_class']=='Frame_Shift_Ins'||$row['variant_class']=='Start_Codon_Del'||$row['variant_class']=='Start_Codon_Ins'||$row['variant_class']=='Start_Codon_SNP'||$row['variant_class']=='Stop_Codon_Del'||$row['variant_class']=='Stop_Codon_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='red'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/UTR/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/Flank/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='De_novo_Start_InFrame'||$row['variant_class']=='De_novo_Start_OutOfFrame'||$row['variant_class']=='IGR'||$row['variant_class']=='Intron'||$row['variant_class']=='ncRNA'){echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}

echo "<td style='border:0.1px solid #ccc;' >" . $row['variant_type'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['ref_allele'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_seq_allele2'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['dbsnp_rs'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['sample_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['annotation_transcript'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_strand'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_exon'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_position'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='".$row['reference_url']."'>" . htmlspecialchars($row['reference']) . "</a></td>";
//echo "<td style='border:0.1px solid #ccc;' >" . $row['remarks'] . "</td>";
echo "</tr>";

}
mysqli_free_result($result);
}

function wf_germ()
{
$sqltable="wg_germline";
global $wg1, $search, $other, $chr, $start, $end, $sqltable,$servername,$username, $password, $dbname, $con, $config, $json_array;
//$con=mysqli_connect($servername,$username,$password,$dbname);
$result = mysqli_query($con, "$wg1");
while($row = mysqli_fetch_array($result))
{

$json_array["wgm_id"][]=$row["wgm_id"];
$json_array["gene"][]=$row["gene"];
$json_array["entrez_gene_id"][]=$row["entrez_gene_id"];
$json_array["ncbi_build"][]=$row["ncbi_build"];
$json_array["chrom"][]=$row["chrom"];
$json_array["start"][]=$row["start"];
$json_array["end"][]=$row["end"];
$json_array["variant_class"][]=$row["variant_class"];
$json_array["variant_type"][]=$row["variant_type"];
$json_array["ref_allele"][]=$row["ref_allele"];
$json_array["tumor_seq_allele2"][]=$row["tumor_seq_allele2"];
$json_array["dbsnp_rs"][]=$row["dbsnp_rs"];
$json_array["tumor_sample_barcode"][]=$row["tumor_sample_barcode"];
//$json_array["validation_status"][]=$row["validation_status"];
//$json_array["validation_method"][]=$row["validation_method"];
$json_array["genome_change"][]=$row["genome_change"];
$json_array["annotation_transcript"][]=$row["annotation_transcript"];
$json_array["cDNA_change"][]=$row["cDNA_change"];
$json_array["codon_change"][]=$row["codon_change"];
$json_array["protein_change"][]=$row["protein_change"];
$json_array["disease"][]=$row["disease"];
//$json_array["reference_url"][]=$row["reference_url"];
//$json_array["reference"][]=$row["reference"];
//$json_array["remarks"][]=$row["remarks"];

$ucsc_url="https://genome.ucsc.edu/cgi-bin/hgTracks?db=hg19&lastVirtModeType=default&lastVirtModeExtraState=&virtModeType=default&virtMode=0&nonVirtPosition=&position=".$row['chrom']."%3A".$row['start']."-".$row['end']."&hgsid=783385835_z0061mD0u0xo6HFQCdLHaeOZp9UA";

echo "<tr>";
echo "<td style='border:0.1px solid #ccc;' >wgm" . $row['wgm_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['gene'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='https://www.ncbi.nlm.nih.gov/gene/".$row['entrez_gene_id']."'>" . htmlspecialchars($row['entrez_gene_id']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['disease'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['chrom'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['start'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['end'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['genome_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='$ucsc_url'>" . htmlspecialchars($row['chrom'].':'.$row['start'].'-'.$row['end']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['cDNA_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['codon_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['protein_change'] . "</td>";
if($row['variant_class']=='Silent'){
echo "<td style='border:0.1px solid #ccc;' ><font color='green'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Missense_Mutation'||$row['variant_class']=='In_Frame_Del'||$row['variant_class']=='In_Frame_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='gold'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Nonsense_Mutation'||$row['variant_class']=='Nonstop_Mutation'||$row['variant_class']=='Splice_Site'||$row['variant_class']=='Frame_Shift_Del'||$row['variant_class']=='Frame_Shift_Ins'||$row['variant_class']=='Start_Codon_Del'||$row['variant_class']=='Start_Codon_Ins'||$row['variant_class']=='Start_Codon_SNP'||$row['variant_class']=='Stop_Codon_Del'||$row['variant_class']=='Stop_Codon_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='red'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/UTR/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/Flank/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='De_novo_Start_InFrame'||$row['variant_class']=='De_novo_Start_OutOfFrame'||$row['variant_class']=='IGR'||$row['variant_class']=='Intron'||$row['variant_class']=='ncRNA'){echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}

echo "<td style='border:0.1px solid #ccc;' >" . $row['variant_type'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['ref_allele'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_seq_allele2'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['dbsnp_rs'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['sample_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['annotation_transcript'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_strand'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_exon'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_position'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='".$row['reference_url']."'>" . htmlspecialchars($row['reference']) . "</a></td>";
//echo "<td style='border:0.1px solid #ccc;' >" . $row['remarks'] . "</td>";
echo "</tr>";

}
mysqli_free_result($result);
}


function f_tcga()
{
$sqltable="es_tcga";
global $tcga1, $search, $other, $chr, $start, $end, $sqltable,$servername,$username, $password, $dbname, $con, $config,$json_array;
$result = mysqli_query($con, "$tcga1");
while($row = mysqli_fetch_array($result))
{
$json_array["tcga_id"][]=$row["tcga_id"];
$json_array["gene"][]=$row["gene"];
$json_array["entrez_gene_id"][]=$row["entrez_gene_id"];
$json_array["ncbi_build"][]=$row["ncbi_build"];
$json_array["chrom"][]=$row["chrom"];
$json_array["start"][]=$row["start"];
$json_array["end"][]=$row["end"];
$json_array["variant_class"][]=$row["variant_class"];
$json_array["variant_type"][]=$row["variant_type"];
$json_array["ref_allele"][]=$row["ref_allele"];
$json_array["tumor_seq_allele2"][]=$row["tumor_seq_allele2"];
$json_array["dbsnp_rs"][]=$row["dbsnp_rs"];
$json_array["tumor_sample_barcode"][]=$row["tumor_sample_barcode"];
$json_array["genome_change"][]=$row["genome_change"];
$json_array["annotation_transcript"][]=$row["annotation_transcript"];
$json_array["transcript_exon"][]=$row["transcript_exon"];
$json_array["cDNA_change"][]=$row["cDNA_change"];
$json_array["codon_change"][]=$row["codon_change"];
$json_array["protein_change"][]=$row["protein_change"];
$json_array["disease"][]=$row["disease"];
//$json_array["reference_url"][]=$row["reference_url"];
//$json_array["reference"][]=$row["reference"];

if($row["disease"]=="BM-TCGA")
{echo "<tr style='background-color:#EAFAF1;'>";}
elseif($row["disease"]=="OT-TCGA")
{echo "<tr style='background-color:#F4ECF7;'>";}
elseif($row["disease"]=="OC-TCGA")
{echo "<tr style='background-color:#FBEEE6;'>";}
else {echo "<tr>";}

echo "<td style='border:0.1px solid #ccc;' >tcga" . $row['tcga_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['gene'] . "</td>";
//echo "<td style='border:0.1px solid #ccc;' >" . $row['entrez_gene_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='https://www.ncbi.nlm.nih.gov/gene/".$row['entrez_gene_id']."'>" . htmlspecialchars($row['entrez_gene_id']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['ncbi_build'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['chrom'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['start'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['end'] . "</td>";
if($row['variant_class']=='Silent'||$row['variant_class']=='Intron'||$row['variant_class']=='IGR'){
echo "<td style='border:0.1px solid #ccc;' ><font color='green'>" . $row['variant_class'] . "</font></td>";}
else{echo "<td style='border:0.1px solid #ccc;' ><font color='red'>" . $row['variant_class'] . "</font></td>";}
echo "<td style='border:0.1px solid #ccc;' >" . $row['variant_type'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['ref_allele'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_seq_allele2'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['dbsnp_rs'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_sample_barcode'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['genome_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['annotation_transcript'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_strand'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_exon'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_position'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['cDNA_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['codon_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['protein_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['disease'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='".$row['reference_url']."'>" . htmlspecialchars($row['reference']) . "</a></td>";
echo "</tr>";
}
mysqli_free_result($result);
}


function f_tcga1()
{
$sqltable="es_tcga";
global $tcga1, $search, $other, $chr, $start, $end, $sqltable,$servername,$username, $password, $dbname, $con, $config,$json_array;
$result = mysqli_query($con, "$tcga1");
while($row = mysqli_fetch_array($result))
{
$json_array["tcga_id"][]=$row["tcga_id"];
$json_array["gene"][]=$row["gene"];
$json_array["entrez_gene_id"][]=$row["entrez_gene_id"];
$json_array["ncbi_build"][]=$row["ncbi_build"];
$json_array["chrom"][]=$row["chrom"];
$json_array["start"][]=$row["start"];
$json_array["end"][]=$row["end"];
$json_array["variant_class"][]=$row["variant_class"];
$json_array["variant_type"][]=$row["variant_type"];
$json_array["ref_allele"][]=$row["ref_allele"];
$json_array["tumor_seq_allele2"][]=$row["tumor_seq_allele2"];
$json_array["dbsnp_rs"][]=$row["dbsnp_rs"];
$json_array["tumor_sample_barcode"][]=$row["tumor_sample_barcode"];
$json_array["genome_change"][]=$row["genome_change"];
$json_array["annotation_transcript"][]=$row["annotation_transcript"];
$json_array["transcript_exon"][]=$row["transcript_exon"];
$json_array["cDNA_change"][]=$row["cDNA_change"];
$json_array["codon_change"][]=$row["codon_change"];
$json_array["protein_change"][]=$row["protein_change"];
$json_array["disease"][]=$row["disease"];
//$json_array["reference_url"][]=$row["reference_url"];
//$json_array["reference"][]=$row["reference"];



if($row["disease"]=="BM-TCGA")
{echo "<tr style='background-color:#EAFAF1;'>";}
elseif($row["disease"]=="OT-TCGA")
{echo "<tr style='background-color:#F4ECF7;'>";}
elseif($row["disease"]=="OC-TCGA")
{echo "<tr style='background-color:#FBEEE6;'>";}
else {echo "<tr>";}
$ucsc_url="https://genome.ucsc.edu/cgi-bin/hgTracks?db=hg19&lastVirtModeType=default&lastVirtModeExtraState=&virtModeType=default&virtMode=0&nonVirtPosition=&position=".$row['chrom']."%3A".$row['start']."-".$row['end']."&hgsid=783385835_z0061mD0u0xo6HFQCdLHaeOZp9UA";

echo "<td style='border:0.1px solid #ccc;' >tcga" . $row['tcga_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['gene'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='https://www.ncbi.nlm.nih.gov/gene/".$row['entrez_gene_id']."'>" . htmlspecialchars($row['entrez_gene_id']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['disease'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['chrom'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['start'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['end'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['genome_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='$ucsc_url'>" . htmlspecialchars($row['chrom'].':'.$row['start'].'-'.$row['end']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['cDNA_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['codon_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['protein_change'] . "</td>";

if($row['variant_class']=='Silent'){
echo "<td style='border:0.1px solid #ccc;' ><font color='green'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Missense_Mutation'||$row['variant_class']=='In_Frame_Del'||$row['variant_class']=='In_Frame_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='gold'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Nonsense_Mutation'||$row['variant_class']=='Nonstop_Mutation'||$row['variant_class']=='Splice_Site'||$row['variant_class']=='Frame_Shift_Del'||$row['variant_class']=='Frame_Shift_Ins'||$row['variant_class']=='Start_Codon_Del'||$row['variant_class']=='Start_Codon_Ins'||$row['variant_class']=='Start_Codon_SNP'||$row['variant_class']=='Translation_Start_Site'||$row['variant_class']=='Stop_Codon_Del'||$row['variant_class']=='Stop_Codon_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='red'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/UTR/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/Flank/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='De_novo_Start_InFrame'||$row['variant_class']=='De_novo_Start_OutOfFrame'||$row['variant_class']=='IGR'||$row['variant_class']=='Intron'||$row['variant_class']=='ncRNA'){echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}

echo "<td style='border:0.1px solid #ccc;' >" . $row['variant_type'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['ref_allele'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_seq_allele2'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['dbsnp_rs'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_sample_barcode'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['annotation_transcript'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_strand'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_exon'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_position'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='".$row['reference_url']."'>" . htmlspecialchars($row['reference']) . "</a></td>";
echo "</tr>";
}
mysqli_free_result($result);
}


function f_esjr()
{
$sqltable="es_journal";
global $esj1, $search, $other, $chr, $start, $end, $sqltable,$servername,$username, $password, $dbname, $con, $config,$json_array;

$result = mysqli_query($con, "$esj1");
while($row = mysqli_fetch_array($result))
{
$json_array["esj_id"][]=$row["esj_id"];
$json_array["gene"][]=$row["gene"];
$json_array["entrez_gene_id"][]=$row["entrez_gene_id"];
$json_array["ncbi_build"][]=$row["ncbi_build"];
$json_array["chrom"][]=$row["chrom"];
$json_array["start"][]=$row["start"];
$json_array["end"][]=$row["end"];
$json_array["variant_class"][]=$row["variant_class"];
$json_array["variant_type"][]=$row["variant_type"];
$json_array["ref_allele"][]=$row["ref_allele"];
$json_array["tumor_seq_allele2"][]=$row["tumor_seq_allele2"];
$json_array["dbsnp_rs"][]=$row["dbsnp_rs"];
$json_array["tumor_sample_barcode"][]=$row["tumor_sample_barcode"];
$json_array["genome_change"][]=$row["genome_change"];
$json_array["annotation_transcript"][]=$row["annotation_transcript"];
$json_array["transcript_exon"][]=$row["transcript_exon"];
$json_array["cDNA_change"][]=$row["cDNA_change"];
$json_array["codon_change"][]=$row["codon_change"];
$json_array["protein_change"][]=$row["protein_change"];
$json_array["disease"][]=$row["disease"];
//$json_array["reference_url"][]=$row["reference_url"];
//$json_array["reference"][]=$row["reference"];
//$json_array["remarks"][]=$row["remarks"];

$ucsc_url="https://genome.ucsc.edu/cgi-bin/hgTracks?db=hg19&lastVirtModeType=default&lastVirtModeExtraState=&virtModeType=default&virtMode=0&nonVirtPosition=&position=".$row['chrom']."%3A".$row['start']."-".$row['end']."&hgsid=783385835_z0061mD0u0xo6HFQCdLHaeOZp9UA";

echo "<tr>";
echo "<td style='border:0.1px solid #ccc;' >esj" . $row['esj_id'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['gene'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='https://www.ncbi.nlm.nih.gov/gene/".$row['entrez_gene_id']."'>" . htmlspecialchars($row['entrez_gene_id']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['disease'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['chrom'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['start'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['end'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['genome_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='$ucsc_url'>" . htmlspecialchars($row['chrom'].':'.$row['start'].'-'.$row['end']) . "</a></td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['cDNA_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['codon_change'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['protein_change'] . "</td>";

if($row['variant_class']=='Silent'){
echo "<td style='border:0.1px solid #ccc;' ><font color='green'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Missense_Mutation'||$row['variant_class']=='In_Frame_Del'||$row['variant_class']=='In_Frame_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='gold'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='Nonsense_Mutation'||$row['variant_class']=='Nonstop_Mutation'||$row['variant_class']=='Splice_Site'||$row['variant_class']=='Frame_Shift_Del'||$row['variant_class']=='Frame_Shift_Ins'||$row['variant_class']=='Start_Codon_Del'||$row['variant_class']=='Start_Codon_Ins'||$row['variant_class']=='Start_Codon_SNP'||$row['variant_class']=='Stop_Codon_Del'||$row['variant_class']=='Stop_Codon_Ins'){
echo "<td style='border:0.1px solid #ccc;' ><font color='red'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/UTR/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if (preg_match('/Flank/',$row['variant_class']))
{echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}
if($row['variant_class']=='De_novo_Start_InFrame'||$row['variant_class']=='De_novo_Start_OutOfFrame'||$row['variant_class']=='IGR'||$row['variant_class']=='Intron'||$row['variant_class']=='ncRNA'){echo "<td style='border:0.1px solid #ccc;' ><font color='black'>" . $row['variant_class'] . "</font></td>";}

echo "<td style='border:0.1px solid #ccc;' >" . $row['variant_type'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['ref_allele'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_seq_allele2'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['dbsnp_rs'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['tumor_sample_barcode'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['annotation_transcript'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_strand'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_exon'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' >" . $row['transcript_position'] . "</td>";
echo "<td style='border:0.1px solid #ccc;' ><a target='_blank' href='".$row['reference_url']."'>" . htmlspecialchars($row['reference']) . "</a></td>";
//echo "<td style='border:0.1px solid #ccc;' >" . $row['remarks'] . "</td>";
echo "</tr>";

}
mysqli_free_result($result);
}

mysqli_close($con);

$time2 = microtime(true);
//echo 'script execution time: ' . ($time2 - $time1);

?>



<script language='javascript' type='text/javascript'>
$(document).ready(function() {
var table = $('table.display').DataTable( {
       // dom: 'Bflrtip',
       //dom: 'BSflrtip',
	bSort:true,
        dom: "<'row'<'col-sm-12 col-md-4'B><'col-sm-12 col-md-4'l><'col-sm-12 col-md-4'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        lengthChange: true,
        //lengthChange: false,
        //ordering: true,
	//order: [[ 3, 'desc' ]],
        scrollX:true,
      scrollY:300,
      orderClasses:false,
      autoWidth:true,
        fixedHeader: true,
	//select: true,
	//stateSave: true,
	searchHighlight: true,
        buttons: ['excel', 'colvis' ]

} );

 $('table.display tbody')
	.on( 'mouseenter', 'td', function() {
            var colIdx = table.cell(this).index().column;
             $( table.cells().nodes() ).removeClass( 'highlight' );
            $( table.column( colIdx ).nodes() ).addClass( 'highlight' );
        } );

//highlight search term

table.on( 'draw', function () {
        var body = $( table.table().body() );
        body.unhighlight();
        body.highlight( table.search() );  
    } );

} );
</script>
<style>
td.highlight {
    background-color: whitesmoke !important;
}
</style>

<style>
div.dataTables_wrapper {
        margin-bottom: 0.1em;
    }
</style>

<br><br>
</body></html>
