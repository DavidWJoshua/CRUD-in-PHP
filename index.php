<?php
    session_start();
    include "config.php";

    # Check if form submitted
    if($_SERVER["REQUEST_METHOD"] == 'POST'){
        $student_name = mysqli_real_escape_string($con, $_POST["frm_student_name"]);
        $contact = mysqli_real_escape_string($con, $_POST["frm_contact"]);
        $alt_contact = mysqli_real_escape_string($con, $_POST["frm_alt_contact"]);
        $father_name = mysqli_real_escape_string($con, $_POST["frm_father_name"]);
        $course_name = mysqli_real_escape_string($con, $_POST["frm_course_name"]);
        
        $sql = "INSERT INTO users_data_new (STUDENT_NAME, CONTACT, ALT_CONTACT, FATHER_NAME, COURSE_NAME) 
                VALUES ('{$student_name}', '{$contact}', '{$alt_contact}', '{$father_name}', '{$course_name}')";
        if($con->query($sql)){
            # Set flash message
            flash('msg', 'Student Added Successfully');
        } else {
            # Set flash message
            flash('msg', 'Failed to Add Student', 'red');
        }
    }

?>

<html>
    <head>
        <title>PHP - MySQL CRUD</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <div class='container'>
            <?php 
                # Print flash message
                flash('msg'); 
            ?>
            <form method='post' action='<?php echo $_SERVER["PHP_SELF"]; ?>' class='frm'>
                <h1>PHP - MySQL CRUD</h1><hr>
                <div class='group'>
                    <label>Student Name : </label>
                    <input type='text' name='frm_student_name' required>
                </div>
                <div class='group'>
                    <label>Contact : </label>
                    <input type='text' name='frm_contact' required>
                </div>
                <div class='group'>
                    <label>Alternate Contact : </label>
                    <input type='text' name='frm_alt_contact' required>
                </div>
                <div class='group'>
                    <label>Father Name : </label>
                    <input type='text' name='frm_father_name' required>
                </div>
                <div class='group'>
                    <label>Course Name : </label>
                    <input type='text' name='frm_course_name' required>
                </div>
                <div class='group'>
                    <input type='submit' name='submit' class='btn-green' value='Save Details'>
                </div>
            </form>
            <a href="display.php" class="btn-blue">View All Students</a>
        </div>
    </body>
</html>
