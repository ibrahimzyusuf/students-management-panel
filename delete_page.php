<?php
    $message='';
    require('db_connection.php');

    if (isset($_GET['id'])) {
        $id=$_GET['id'];

        $query="delete from students where `id`='$id'";
        $result=$connection->query($query);
        if ($result===false) {
            die('Query failed'.$connection->error);
        } else {
            $message='You deleted the record successfully.';
            header('location:index.php?message='.urlencode($message));
        }
        
    }
?>