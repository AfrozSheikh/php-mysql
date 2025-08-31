<?php
include ("./config.php") ; 
$getStudents = $conn->prepare("select * from student") ;
$getStudents->execute() ; 
$students = $getStudents->fetchAll() ;
echo "<pre>" ;
echo "<table border=1>" ; 
foreach($students as $student) {
    echo " <tr> 
     <td>".$student['id']."</td>
    <td>".$student['name']."</td>
    </tr>" ; 

}

echo "</table>" ;  
?>