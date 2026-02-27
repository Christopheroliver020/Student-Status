<?php
    require_once("Student.php");
    session_start();

    if(!isset($_SESSION['students'])){
        $_SESSION['students'] = [];   
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Student Status</title>
</head>
<body>
    <main>
        <div class="container-main">
            <div class="head-title">
                <h1>STUDENT STATUS</h1>
            </div>
            <div class="container-content">
                <div id="box-content" class="left">
                    <h2>ADD STUDENT</h2>
                    <form  method="POST" action="process.php">
                        <div id="input">
                            <label for="id">STUDENT ID</label>
                            <input name="id" type="text" required>
                        </div>

                        <div id="input">
                            <label for="id">FIRSTNAME</label>
                            <input name="firstname" type="text" required>
                        </div>

                        <div id="input">
                            <label for="id">LASTNAME</label>
                            <input name="lastname" type="text" required>
                        </div>

                        <div id="input">
                            <label for="id">COURSE</label>
                            <input name="course" type="text" required>
                        </div>

                        <div id="input">
                            <label for="id">GRADE</label>
                            <input name="grade" type="number" required>
                        </div>

                        <div id="input">
                            <button type="submit" name="submit">SUBMIT</button>
                        </div>
                    </form>
                </div>
                <div id="box-content" class="right">
                    <h2>OUTPUT STUDENT</h2>
                    <table border="1" cellpadding="10">
                        <tr>
                            <th>ID</th>
                            <th>Firstname</th>
                            <th>Lastname</th>
                            <th>Course</th>
                            <th>Grade</th>
                        </tr>
                        <?php
                            if (!empty($_SESSION['students'])) {
                                foreach ($_SESSION['students'] as $student) {
                                    echo $student->display();
                                }
                            }
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>