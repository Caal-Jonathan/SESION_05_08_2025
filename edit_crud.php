<?php
include("connection.php");

$con = connection();

$nombre = $_POST['NOMBRE'];
$apellido = $_POST['APELLIDO'];
$usuario = $_POST['USUARIO'];
$clave= $_POST['CLAVE'];
$email = $_POST['EMAIL'];

$sql = "UPDATE persona SET NOMBRE = '$nombre',APELLIDO= '$apellido'
USUARIO ='$usuario', CLAVE = '$clave', EMAIL = '$email' WHERE ID = '$id'";
$query = mysqli_query($con, $sql);

if($query){
    header("location: index.php");
}

?>