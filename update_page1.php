<?php include('header.php'); ?>
<?php require('db_connection.php'); ?>
<?php require('data_correcting.php'); ?>
<?php
    if (isset($_GET['id'])) {
        $id=$_GET['id'];
    $query="select * from students where `id`='$id'";
    $result=$connection->query($query);
    if ($result==false) {
        die('Query failed'.$connection->error);
    }
    else {
        $row = $result->fetch_assoc();
    }
}
?>
<?php
    $message='';
    if (isset($_POST['update_student'])) {
        if (isset($_GET['new_id'])) {
            $newId=$_GET['new_id'];
        }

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
            $query="update students set `first_name`='$firstName', `last_name`='$lastName', `age`='$age' where `id`='$newId'" ;
            $result=$connection->query($query);
            if ($result===false) {
                $message = 'Query error: ' . $connection->error;
            }
            else {
                $message='Your data has been updated successfully.';
            }
        }
        
        header('Location: index.php?message='.urldecode($message));
        exit;
    }
?>
<form action="update_page1.php?new_id=<?php echo $id ?>" method='post'>
    <div class="form-group mb-4">
        <label for="firstName">First Name</label>
        <input type="text" name='firstName' class='form-control' value="<?php echo $row['first_name'] ?>" >
    </div>
    <div class="form-group mb-4">
        <label for="lastName">Last Name</label>
        <input type="text" name='lastName' class='form-control' value="<?php echo $row['last_name'] ?>" >
    </div>
    <div class="form-group mb-4">
        <label for="age">Age</label>
        <input type="text" name='age' class='form-control' value="<?php echo $row['age'] ?>" >
    </div>
    <input type="submit" class="btn btn-success" name='update_student' value='UPDATE' >
</form>
<?php include('footer.php') ?>