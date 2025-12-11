<?php
$host="localhost";
$user="root";
$pass="";
$db="project1";
$con= new mysqli($host,$user,$pass,$db);
if($con->connect_error){
    echo"Failed to connect DB".$conn->connect_error;
}
?>
