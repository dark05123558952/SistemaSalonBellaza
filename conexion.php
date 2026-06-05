<?php
$host="localhost";
$user="root";
$pass="user";
$db="salon";

$conn = new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
  die("Error conexión");
}
?>
