<?php
$host = "localhost"; 
$dbname = "college";
$username = "root"; 
$pass = ""; // ya null bhi chal jayega, lekin generally empty string use karte hain

    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connection successful";


// $result = $conn->query("show tables");
// while($row = $result->fetch(PDO::FETCH_NUM)){
//     print_r($row) ; 
// }
?>
 