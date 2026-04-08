
<?php 

include "layouts/header.php";

?>


<!-- //http://localhost/phpTodo/ -->

<div class="col-lg-5 mx-auto ">
    <div class="card my-50px">
        <div class="card-header">Add New Todo</div>
        <div class="card-body">
            <form action="./controller/store_todo.php" method="POST">
                <div class="mb-3">
                    <label for="todoInput" class="form-label">Todo Title</label>
                    <input value = "<?= $_SESSION['form_data']['title'] ??  '' ?>" type="text" class="form-control <?= isset($_SESSION['form_errors']['title_error']) ? 'is invalid': '' ?>" id="todoInput" name="title" placeholder="Enter your todo item">
                    <span class = "text-danger"><?= $_SESSION['form_errors']['title_error'] ?? ''   ?></span>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Todo Description</label>
                    <input value = "<?= $_SESSION['form_data']['description'] ??  '' ?>" type="text" class="form-control" id="description" name="description" placeholder="Enter your todo description">
                    <span class = "text-danger"><?= $_SESSION['form_errors']['description_error'] ?? ' '   ?></span>
                </div>

                <div class="mb-3">
                    <label for="deadline" class="form-label">Deadline</label>
                    <input value = "<?= $_SESSION['form_data']['deadline'] ??  '' ?>" type="date" class="form-control" id="deadline" name="deadline" placeholder="Put the Deadline">
                    <span class = "text-danger"><?= $_SESSION['form_errors']['deadline_error'] ?? ' '   ?></span>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
           </div>
    </div>
     <h6>PHP Playground : execute basic PHP code in real time</h6>
</div>


<?php 
include "layouts/footer.php";

?>