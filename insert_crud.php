<?php 

include("connection.php");

$con=connection();

$id = null;
$name=$_POST['NOMBRE'];
$lastname=$_POST['APELLIDO'];
$username=$_POST['USUARIO'];
$passwrod=$_POST['CLAVE'];
$email=$_POST['EMAIL'];

$sql = "INSERT INTO persona VALUES ('$id','$name','$lastname','$username','$passwrod','$email')";
$query = mysqli_query($con,$sql);

if($query){
    header("location: index.php");
}

?>