<?php
$to_email ="sanchari06@gmail.com";
$subject = 'dbGENVOC';
$msg = '
Thanks for your interest in dbgenvoc germline data.
We will contact you with in ~30days with login credentials after careful
varification of your application by our team.
This is an auto generated email. ';
//$headers = "Reply-To";
mail($to_email, $subject, $msg);

?>
