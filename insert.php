<form action="" method ="post">
    <input type="number" placeholder="enter id " name="id">
    <input type="text" placeholder="enter name" name ="name">
    <button> add new student</button>
</form>


<?php
if(isset($_POST['name'])) { 
$id = $_POST['id'] ; 
$name = $_POST['name'];

    include("./config.php") ; 
    $query = $conn->prepare("Insert into `student` (`id`,`name`) values ($id ,'$name')") ; 
    $result = $query->execute() ; 
    if($result) echo "ok inserted" ;
    else echo "error in inserting" ;

}


?>