<?php 
$host = "localhost" ; 
$userame = "root" ; 
$pass = null ; 
$db = "college" ; 
$conn = new mysqli($host , $userame , $pass , $db); 
if($conn->connect_error) {
    die( "error aaya he ".$conn->connect_error) ; 
}
echo "connection success" ;
echo "<br>" ; 
$result = $conn->query("select * from student")->fetch_all() ; 
print_r($result) ; 
?> 