    <?php include('header.php'); ?>
    <?php require('db_connection.php'); ?>
    <div class="box1 d-flex justify-content-between align-items-center">
        <h2>ALL STUDENTS</h2>
        <button class='btn btn-primary' data-bs-toggle="modal" data-bs-target="#exampleModal" >ADD STUDENT</button>
    </div>
        <table class='table table-hover table-bordered table-striped'>
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $query="select * from students";
            $result=$connection->query($query);
            if ($result===false) {
                die('Query failed'.$connection->error);
            }
            if ($result->num_rows>0) {
                while ($row=$result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo($row['id']); ?></td>
                    <td><?php echo($row['first_name']); ?></td>
                    <td><?php echo($row['last_name']); ?></td>
                    <td><?php echo($row['age']); ?></td>
                    <td><a href="update_page1.php?id=<?php echo($row['id']); ?>" class='btn btn-success' >Update</a></td>
                    <td><a href="delete_page.php?id=<?php echo($row['id']); ?>" class='btn btn-danger' >Delete</a></td>
                    
                </tr>
                <?php
                }} else {
                    echo 'No records found.';}?>
            
        </tbody>
    </table>
    <?php if (isset($_GET['message'])){
        $message = $_GET['message'];
        $isSuccess = stripos($message, 'success') !== false;
        $alertClass = $isSuccess ? 'alert-success' : 'alert-danger';
    ?>
    <div class="alert <?php echo $alertClass ?> text-center" role="alert">
        <?php echo($message) ?>
    </div>
<?php } ?>
    <form action='insert_data.php' method='post' >
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">ADD STUDENT</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="firstName">First Name</label>
                        <input type="text" name='firstName' class='form-control' >
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name</label>
                        <input type="text" name='lastName' class='form-control' >
                    </div>
                    <div class="form-group">
                        <label for="age">Age</label>
                        <input type="text" name='age' class='form-control' >
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-success" name='add_student' value='ADD' >
                </div>
            </div>
        </div>
    </div>
    </form>
<?php include('footer.php') ?>


