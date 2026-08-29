<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>

        <?php
            if(isset($_GET["info"]))
            {
                echo "<p style='color: green;'>". htmlspecialchars($_GET["info"]) ."</p>";
            }
        ?>


        <form action="process_register.php" method="POST">
            <label for="student_no">Student Number:</label>
            <input type="text" name="student_no" id="student_no" required><br><br>
            <label for="student_name">Student Name:</label>
            <input type="text" name="student_name" id="student_name" required><br><br>

            <label for="course">Course:</label>
            <select id = "course" name = "course"  required>
                <option value = "" disabled selected>Select Course</option>
                <option value = "ACT">ACT</option>
                <option value = "CT">CT</option>
            </select>
            <br><br>

            <input type="submit" name="register" value="Register">
        </form>
    
</body>
</html>