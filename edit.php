<?php
    session_start();
    include "config.php";
    
    # Check if form is submitted
    $message = "";
    if ($_SERVER["REQUEST_METHOD"] == 'POST') {
        $student_name = mysqli_real_escape_string($con, $_POST["frm_student_name"]);
        $contact = mysqli_real_escape_string($con, $_POST["frm_contact"]);
        $alt_contact = mysqli_real_escape_string($con, $_POST["frm_alt_contact"]);
        $father_name = mysqli_real_escape_string($con, $_POST["frm_father_name"]);
        $course_name = mysqli_real_escape_string($con, $_POST["frm_course_name"]);
        
        # Update query
        $sql = "UPDATE users_data_new 
                SET STUDENT_NAME='{$student_name}', CONTACT='{$contact}', ALT_CONTACT='{$alt_contact}', 
                    FATHER_NAME='{$father_name}', COURSE_NAME='{$course_name}' 
                WHERE UID='{$_GET["id"]}'";
        if ($con->query($sql)) {
            flash('msg', 'Student Updated Successfully');
        } else { 
            flash('msg', 'Student Update Failed', 'red');
        }
    }
    
    # Select user details from the table
    $sql = "SELECT * FROM users_data_new WHERE UID='{$_GET["id"]}'";
    $res = $con->query($sql);
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
?>
<html>
    <head>
        <title>PHP - MySQL CRUD</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <div class='container'>
            <?php flash('msg'); ?>
            <form method='post' action='<?php echo $_SERVER["REQUEST_URI"]; ?>' class='frm'>
                <h1>PHP - MySQL CRUD</h1><hr>
                <div class='group'>
                    <label>Student Name : </label>
                    <input type='text' name='frm_student_name' required value="<?php echo $row["STUDENT_NAME"]; ?>">
                </div>
                <div class='group'>
                    <label>Contact : </label>
                    <input type='text' name='frm_contact' required value="<?php echo $row["CONTACT"]; ?>">
                </div>
                <div class='group'>
                    <label>Alternate Contact : </label>
                    <input type='text' name='frm_alt_contact' required value="<?php echo $row["ALT_CONTACT"]; ?>">
                </div>
                <div class='group'>
                    <label>Father Name : </label>
                    <input type='text' name='frm_father_name' required value="<?php echo $row["FATHER_NAME"]; ?>">
                </div>
                <div class='group'>
                    <label>Course Name : </label>
                    <input type='text' name='frm_course_name' required value="<?php echo $row["COURSE_NAME"]; ?>">
                </div>
                <div class='group'>
                    <input type='submit' name='submit' class='btn-green' value='Update Details'>
                </div>
                <a href='index.php'>Back to Home</a>
            </form>
        </div>
    </body>
</html>
<?php 
    }
?>
