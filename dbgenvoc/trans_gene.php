<?php
$table='exome_germline';
$primarykey='egm_id';
$columns= array(
        array( 'db' => 'gene', 'dt' => 1),
        array( 'db' => 'annotation_transcript', 'dt' => 15 ),
);

$sql_details = array(
);

require( 'ssp.class.php' );

echo json_encode(
            SSP::simple( $_POST, $sql_details, $table, $primarykey, $columns )
);
?>
