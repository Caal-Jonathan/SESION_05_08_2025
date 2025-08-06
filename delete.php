<?php  
include("connection.php");

$con = connection();
$id = $_GET["ID"];

$sql = "DELETE FROM persona WHERE ID='$id'";

$elin = mysqli_query($con,$sql);

if($elin){
    header("location: index.php");
}
?> 