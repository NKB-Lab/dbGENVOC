<?php
session_start()
?>
<?php
$config = parse_ini_file('/var/www/html/comorbidity/db-link.ini');
$link = mysqli_connect("localhost",$config['username'],$config['password'],$config['dbname']);

// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
 
// Escape user inputs for security
$term = mysqli_real_escape_string($link, $_REQUEST['term']);
 
if(isset($term)){
	if (preg_match("/[1-9]+\:|\-[0-9]+\-[0-9].]/", $term==1))
	{
	 $_SESSION["search"]=$term;
	}
	else{
   // Attempt select query execution
	    $sql = "SELECT * FROM pathway WHERE pathway_name LIKE '" . $term . "%' limit 5";
	    if($result = mysqli_query($link, $sql)){
	        if(mysqli_num_rows($result) > 0){
        	    while($row = mysqli_fetch_array($result)){
                	//echo "<p>" . $row['pathway_name']."</p>";
                	echo "<p>" . $row['pathway_name']." Pathway<br> Genes: ".$row['path_gene'] . "</p>";
                	//echo "<p>" . $row['path_gene'] . "</p>";
	 		//$_SESSION["path"]=$term;
	 		$_SESSION["pathgene"]=$row["path_gene"];
	 		$_SESSION["pathway"]=$row["pathway_name"];
            		}
            // Close result set
           	 mysqli_free_result($result);
       		 } 
		else{
        	  //  echo "<p>Invalid pathway name</p>";
	 		$_SESSION["pathgene"]="";
	 		$_SESSION["pathway"]="";
        	}
    	    } else{
        	echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
    	    }
	}
} 
// close connection
mysqli_close($link);
?>
