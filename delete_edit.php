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
    <td> <form method='post'> <button name=delete value=".$student['id']."> delete </button></form> </td>
    <td> <a href='update.php?id=$student[id]'>  edit </a>  </td> 
    </tr>" ; 

}

echo "</table>" ; 

if(isset($_POST['delete'])) {
    $id = $_POST['delete'] ;
    $Students = $conn->prepare("delete from student where id='$id'") ;
if($Students->execute()) echo "deleted";
else echo "not deleleted";
}
?>