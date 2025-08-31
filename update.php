<?php
include ("./config.php") ; 


if(isset($_GET['id'])) {
    $id = $_GET['id'] ;
    $getStudents = $conn->prepare("select * from student where id='$id'") ;
    $getStudents->execute();
   $stuent = $getStudents->fetchAll();
  $name = $stuent[0]['name']; 
  
}
?>

<form action="" method="POST">
    <input type="text" name="name" value = "<?php echo $name?>"> 
    <button value="<?php echo $id ?>" name='update'> update </button> 
</form>

<?php 
if(isset($_POST['update'])){
     $id = $_POST['update'] ; 
      $name = $_POST['name'] ; 
  $updateStudent = $conn->prepare("update student set name='$name' where id='$id'");
  $updateStudent->execute() ; 
}
?>

