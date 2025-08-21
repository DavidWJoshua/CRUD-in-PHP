<?php
    session_start();
    include "config.php";

    # Select all records from the table
    $data = [];
    $sql = "SELECT * FROM users_data_new";
    $res = $con->query($sql);
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $data[] = $row;
        }
    }

    # Delete record if delete action is triggered
    if (isset($_GET['delete_id'])) {
        $delete_id = mysqli_real_escape_string($con, $_GET['delete_id']);
        $delete_sql = "DELETE FROM users_data_new WHERE UID = '{$delete_id}'";
        if ($con->query($delete_sql)) {
            flash('msg', 'Student Record Deleted Successfully');
            header("Location: display.php");
        } else {
            flash('msg', 'Failed to Delete Student Record', 'red');
        }
    }
?>

<html>
    <head>
        <title>Student Records</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <h1>Student Records</h1>
            <?php 
                # Print flash message if exists
                flash('msg'); 
            ?>

            <?php if (count($data) > 0) { ?>
                <table>
                    <thead>
                        <tr>
                            <th>SNo</th>
                            <th>Student Name</th>
                            <th>Contact</th>
                            <th>Alternate Contact</th>
                            <th>Father Name</th>
                            <th>Course Name</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $i = 0;
                            foreach ($data as $row) { 
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $row["STUDENT_NAME"]; ?></td>
                            <td><?php echo $row["CONTACT"]; ?></td>
                            <td><?php echo $row["ALT_CONTACT"]; ?></td>
                            <td><?php echo $row["FATHER_NAME"]; ?></td>
                            <td><?php echo $row["COURSE_NAME"]; ?></td>
                            <td><a href="edit.php?id=<?php echo $row['UID']; ?>" class="btn-blue">Edit</a></td>
                            <td><a href="display.php?delete_id=<?php echo $row['UID']; ?>" onclick="return confirm('Are you sure you want to delete this record?')" class="btn-red">Delete</a></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class="alert-red">No Records Found</div>
            <?php } ?>
            <br>
            <a href="index.php" class="btn-blue">Back to Home</a>
        </div>
    </body>
</html>
