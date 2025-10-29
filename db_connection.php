<?php
define('HOST_NAME','localhost');
define('USER_NAME','root');
define('PASSWORD','');
define('DB_NAME','students_management_panel');

$connection=new mysqli(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);

if ($connection->connect_error) {
    die('Connection failed'.$connection->connect_error);
} else {
    error_log('Connected to DB successfully');
}
?>