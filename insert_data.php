<?php
require ('db_connection.php');
require ('data_correcting.php');
$message='';
if (isset($_POST['add_student'])) {
    $firstName=$_POST['firstName'];
    $lastName=$_POST['lastName'];
    $age=$_POST['age'];


    if (empty($firstName) || empty($lastName) || empty($age)) {
        $message = 'Please fill in all fields before submitting.';
    } elseif (!is_numeric($age) || $age <= 0) {
        $message = 'Age must be a valid positive number.';
    } else {
        $firstName=data_correcting($firstName);
        $lastName=data_correcting($lastName);
        $age=data_correcting($age);
        $query="insert into students (`first_name`,`last_name`,`age`) values ('$firstName','$lastName','$age')";
        $result=$connection->query($query);
        if ($result===false) {
                $message = 'Query error: ' . $connection->error;
            }
            else {
                $message='Your data has been added successfully.';
            }
    }
    header('Location: index.php?message='.urldecode($message));
    exit;
}
?>