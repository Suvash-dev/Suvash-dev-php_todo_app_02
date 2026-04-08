<?php
session_start();

//Form data

$title = $_REQUEST['title'];
$description = $_REQUEST['description'];
$deadline = $_REQUEST['deadline'];



$errors = [];

// Validate Title
if (empty($title)) {
    $errors['title_error'] = "Title is required.";
} elseif (strlen($title) < 5) {
    $errors['title_error'] = "Title must be at least 5 characters.";
} elseif (preg_match('/\d/', $title)) {
    $errors['title_error'] = "Digits are not allowed in the title.";
}



// Validate Description
if (empty($description)) {
    $errors['description_error'] = "Description is required.";
} elseif (strlen($description) < 20) {
    $errors['description_error'] = "Description must be at least 20 characters.";
}


// Validate Deadline
if (empty($deadline)) {
    $errors['deadline_error'] = "Deadline is required.";
} elseif (strtotime($deadline) === false) {
    $errors['deadline_error'] = "Please enter a valid date format.";
}






//Redirect

if (count($errors) > 0) {
    $_SESSION['form_data'] = $_REQUEST;
    $_SESSION['form_errors'] = $errors;
    header("Location: ../index.php");
    //exit(); // Crucial: Stops the script immediately
} else {   // This is where you would normally put your SQL INSERT logic
    include "../database/env.php";
    $query = " INSERT INTO `todos`( `title`, `description`, `deadline`) VALUES ('$title','$description','$deadline')";
    $res = mysqli_query($conn, $query);
    //print_r($res);
    if($res){
        $_SESSION['msg'] = [
            'type' => 'success',
            'content' => 'Todo added successfuly'
        ];
        header("Location: ../all-todos.php");
    }

    }


