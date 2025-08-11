<?php
echo "<table>
<thead><tr><th>ID</th><th>research</th><th>active</th></tr></thead><tbody>";
$config = parse_ini_file('/var/www/html/comorbidity/dbuser.ini');
$con = mysqli_connect("localhost",$config['username'],$config['password'],$config['dbname']);
  if(!$con){
        die("Failed to connect to Database");
    }
 $data = "select id, research,active from users_request;";
        
$result = mysqli_query($con, "$data");
while($row = mysqli_fetch_array($result))
{
echo "<tr>";
echo "<td>" . $row['id'] . "</td>";
echo "<td>" . $row['research'] . "</td>";
echo "<td>" . $row['active'] . "</td>";
echo "</tr>";
}
mysqli_free_result($result);
mysqli_close($con);
?>
</tbody></table>";
</html>
