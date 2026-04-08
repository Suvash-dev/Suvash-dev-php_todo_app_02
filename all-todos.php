<?php 
include "./layouts/header.php";
include_once "./database/env.php";


$query = "SELECT * FROM `todos` ORDER BY is_complete ASC, deadline ASC ";
$res = mysqli_query($conn, $query );
$todos = mysqli_fetch_all($res, 1);

?>
<!-- /*------Header Ends-------------------------------*/ -->

<div class="container text-center"><h2>All Todos</h2></div>

<div class="container my-5">
    <div class="row">

  

<?php 
foreach($todos as $todo){
     ?>

<div class="col-lg-4 mb-5">
    <div class="card">
     
            <div class="card-header"> <?= $todo['title'] ?> <span class = " badge bg-<?= $todo['is_complete'] ? "success" : "warning"  ?> float-end">  <?= $todo['is_complete'] ? "Completed" : "Pending" ?>  </span> </div>
            <div class="card-body">
                <p> <?= $todo['description'] ?> <span class = float-end> <strong><?= $todo['deadline'] ?></strong> </span></p>
                
                </div>
            
            
            <div class="card-footer">
                <div class="btn-group">
                    <div class="btn btn-sm btn-dark ">Mark as completed</div>
                    <div class="btn btn-sm btn-primary">Edit</div>
                    <div class="btn btn-sm btn-danger"> Delete</div>
                </div>
            </div>
           
       
    </div>
  

</div>

<?php 
}

?>





<!-- -------Footer Starts------------------------------- -->


<?php 

include "layouts/footer.php";

?>