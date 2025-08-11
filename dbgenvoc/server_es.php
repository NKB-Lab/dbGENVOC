<?php
$config = parse_ini_file('/var/www/html/comorbidity/db-link.ini');

//for where clause

//$con = mysqli_connect("localhost",$config['username'],$config['password'],$config['dbname']);
//if(!$con){
  //  die("Failed to connect to Database"); 
//}
$chr="''";
$start="''";
$end="''";
$other="";
$multiregion="";
//$_GET["search_term"]="tp53, ttn";
//$get_name = $_GET['searchTerm'];
trim($_GET['search_term']," ");
	if (preg_match("/chr[1-9XY]+[\:\-\s](\d+|(\d+[\:\-]\d+)[,\s\n]chr)/", $_GET['search_term'])==1)
	{
		$keywordary=preg_split("/[,\s\n]+/", $_GET['search_term']);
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
                		if($end=="")
                		{
                       			$end=$start;
                		}
            			$multiregion.=" OR chrom='$chr' and start between $start and $end and end between $start and $end";
			}
		}
	$where=	"chrom='$chr' and start between $start and $end and end between $start and $end $multiregion";
	}
	elseif(preg_match('/[,\s\n]/', $_GET['search_term']) == 1)
        {	
/*		$keywordary=preg_split("/[\s\n,]+/", $_GET['search_term']);
		foreach($keywordary as $search) 
		{
			$keys=trim($search);
			$other .=",'$keys'";
		}
		$where="gene in ('$search' $other)";*/
		if(strpos($_GET['search_term'], 'Pathway Genes:') !==false)
	        {
        	        $path_arr=preg_split("/Pathway Genes:/", $_GET['search_term']);
       		        $keywordary=preg_split("/[\s\n,]+/", $path_arr[1]);
                	$other = "'" . implode ( "', '", $keywordary ) . "'";
        	}
        	else{
        		$keywordary=preg_split("/[\s\n,]+/", $_GET['search_term']);
        		$other = "'" . implode ( "', '", $keywordary ) . "'";
        	}
        	$where="gene in ($other)";
	}	
	else{
		$search =$_GET['search_term'];
		$where="gene='$search'";
	}

$table='exome_somatic';
$primaryKey = 'esm_id';

$columns = array(

    //array( 'db' => 'esm_id', 'dt' => 0 ),
    array( 'db' => 'esm_id', 'dt' => 0,
    'formatter' => function( $d, $row ) {
	return 'esm' . $d . '';
	}),	
    array( 'db' => 'gene',  'dt' => 1 ),
    array( 'db' => 'entrez_gene_id',   'dt' => 2,
	'formatter' => function( $d, $row ) {
	return '<a href="https://www.ncbi.nlm.nih.gov/gene/' . $d . '" target="_blank">' . $d . '</a>';
//return '<a href="' . $d . '" target="_blank">' . $d . '</a>';
	}
	),

    array( 'db' => 'disease',     'dt' => 3 ),
    array( 'db' => 'chrom', 'dt' => 4 ),
    array( 'db' => 'start', 'dt' => 5 ),
    array( 'db' => 'end',  'dt' => 6 ),
    array( 'db' => 'genome_change',   'dt' => 7 ),
    array( 'db' => 'start',     'dt' => 8 ),
    array( 'db' => 'cDNA_change',  'dt' => 9 ),
    array( 'db' => 'codon_change',   'dt' => 10 ),
    array( 'db' => 'protein_change',     'dt' => 11 ),
    array( 'db' => 'variant_class',     'dt' => 12 ),
    array( 'db' => 'variant_type', 'dt' => 13 ),
    array( 'db' => 'ref_allele', 'dt' => 14 ),
    array( 'db' => 'tumor_seq_allele2',  'dt' => 15 ),
    array( 'db' => 'dbsnp_rs',   'dt' => 16 ),
    array( 'db' => 'sample_id',     'dt' => 17 ),
    array( 'db' => 'annotation_transcript',  'dt' => 18 ),
    array( 'db' => 'transcript_strand',  'dt' => 19 ),
    array( 'db' => 'transcript_exon',   'dt' => 20 ),
    array( 'db' => 'transcript_position',     'dt' => 21 ),
//    array( 'db' => 'reference_url',  'dt' => 22 )

array('db' => 'reference_url', 'dt' => 22,
'formatter' => function( $d, $row ) {
return '<a href="' . $d . '" target="_blank">Reference</a>';
}
)

);



$sql_details = array(

//    'user' => 'cancerdb',
  //  'pass' => 'cancer123',
	//'db'   => 'oralcancerdb',
    'user' => $config['username'],
    'pass' => $config['password'],
     'db'   =>$config['dbname'],
	
    'host' => 'localhost'
);


 //$where = "gene = 'ttn' or gene='tp53'";
// $where = "gene in ('tp53','brca2')";

require( 'ssp.class.php' );

 //$whereResult = "gene ='ttn'";
//global $json_array;
//$json_array= SSP::complex( $_GET, $sql_details, $table, $primaryKey, $columns, null, $where );
echo json_encode(
    SSP::complex( $_GET, $sql_details, $table, $primaryKey, $columns, null, $where )
);
?>

