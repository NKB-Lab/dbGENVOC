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
    //$sql = "SELECT * FROM disease_gene WHERE gene LIKE '" . $term . "%' limit 5";
	    $sql = "SELECT * FROM genelist WHERE gene LIKE '" . $term . "%' limit 5";
	    $sample = "SELECT * FROM samplelist WHERE sampleid LIKE '" . $term . "%' limit 5";
	    if($result = mysqli_query($link, $sql)){
	        if(mysqli_num_rows($result) > 0){
        	    while($row = mysqli_fetch_array($result)){
                	echo "<p>" . $row['gene'] . "</p>";
            		}
            // Close result set
           	 mysqli_free_result($result);
       		 } 
		else{
        	  //  echo "<p>Invalid gene symbol</p>";
        	}
	    } 
	    elseif($result = mysqli_query($link, $sample)){
	        if(mysqli_num_rows($result) > 0){
        	    while($row = mysqli_fetch_array($result)){
                	echo "<p>" . $row['sample'] . "</p>";
            		}
            // Close result set
           	 mysqli_free_result($result);
       		 } 
		else{
        	  //  echo "<p>Invalid gene symbol</p>";
		}
	    }
	    else{
        	echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
    	}
}
} 
// close connection
mysqli_close($link);
?>
