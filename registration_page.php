<?php




include 'db_connect.php';

$successMessage = "";
$errorMessage   = "";



if (isset($_POST['submit'])) {

    
    
    $studentName = mysqli_real_escape_string($conn, $_POST['fullName']);
    $studentId   = mysqli_real_escape_string($conn, $_POST['studentId']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $eventId     = mysqli_real_escape_string($conn, $_POST['event']);

    
    if ($studentName == "" || $studentId == "" || $email == "" || $eventId == "") {
        $errorMessage = "Please fill in all fields and select a session.";

    } else {
        
        $sql = "INSERT INTO Registrations (student_name, student_id, email, event_id)
                VALUES ('$studentName', '$studentId', '$email', '$eventId')";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            $successMessage = "Registration Successful for " . $studentName . "!";
        } else {
            $errorMessage = "Registration failed: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>The Fight Club - Register</title>
    <script src="JS.js"></script>
    <link href="style.css" type="text/css" rel="stylesheet"/>
</head>
<body>

<center>
<table width="92%" cellpadding="0" cellspacing="0" bgcolor="#1b1b1b">
    <tr>
        <td class="page-shell">

            <table width="100%" cellpadding="18" cellspacing="0" bgcolor="#8b0000">
                <tr>
                    <td align="center" id="header">
                        <h1>Event Registration</h1>
                        <div style="font-family: Helvetica, Courier, monospace; font-size: 12pt; font-weight: bold; color: #ffffff;">
                            Register to secure your session spot
                        </div>
                    </td>
                </tr>
            </table>

            <table width="100%" cellpadding="10" cellspacing="0" bgcolor="#1f1f1f">
                <tr>
                    <td align="center" id="nav">
                        <a href="index.php">Home</a>
                        <span style="color:#888888; font-size: 12pt; font-family: Helvetica, Courier, monospace;"> | </span>
                        <a href="sessions.php">Sessions</a>
                        <span style="color:#888888; font-size: 12pt; font-family: Helvetica, Courier, monospace;"> | </span>
                        <a href="registration_page.php">Register</a>
                        <span style="color:#888888; font-size: 12pt; font-family: Helvetica, Courier, monospace;"> | </span>
                        <a href="Contact_page.php">Contact Us</a>
                    </td>
                </tr>
            </table>

            <table width="100%" cellpadding="18" cellspacing="0" bgcolor="#1b1b1b">
                <tr>
                    <td>

                        <div class="section">
                            <table width="100%" cellpadding="18" cellspacing="0" bgcolor="#222222">
                                <tr>
                                    <td>

                                     
                                        <?php if ($successMessage != ""): ?>
                                            <table width="100%" cellpadding="10" cellspacing="0" bgcolor="#1f2b1f">
                                                <tr>
                                                    <td>
                                                        <p style="color: #b7ffb7; font-weight: bold; font-size: 12pt; font-family: Helvetica, Courier, monospace;">
                                                            <?php echo $successMessage; ?>
                                                        </p>
                                                    </td>
                                                </tr>
                                            </table>
                                            <br/>
                                        <?php endif; ?>

                                        <?php if ($errorMessage != ""): ?>
                                            <table width="100%" cellpadding="10" cellspacing="0" bgcolor="#2b1f1f">
                                                <tr>
                                                    <td>
                                                        <p style="color: #ffb7b7; font-weight: bold; font-size: 12pt; font-family: Helvetica, Courier, monospace;">
                                                            <?php echo $errorMessage; ?>
                                                        </p>
                                                    </td>
                                                </tr>
                                            </table>
                                            <br/>
                                        <?php endif; ?>

                                        
                                        <form method="POST" action="registration_page.php" onsubmit="return validateRegister()">
                                            <fieldset>
                                                <legend>Registration Form</legend>
                                                <br/>

                                                <table width="100%" cellpadding="8" cellspacing="0" bgcolor="#262626">
                                                    <tr>
                                                        <td width="30%">
                                                            <label for="fullName">Full Name:</label>
                                                        </td>
                                                        <td width="70%">
                                                            <input type="text" id="fullName" name="fullName">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label for="studentId">Student ID:</label>
                                                        </td>
                                                        <td>
                                                            <input type="text" id="studentId" name="studentId">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label for="email">Email Address:</label>
                                                        </td>
                                                        <td>
                                                            <input type="text" id="email" name="email">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <label for="event">Select Event:</label>
                                                        </td>
                                                        <td>
                                                            <select id="event" name="event">
                                                                <option value="">-- Choose a Session --</option>
                                                                <?php
                                                                
                                                                $sqlEvents    = "SELECT event_id, event_name, event_date FROM Events ORDER BY event_date ASC";
                                                                $resultEvents = mysqli_query($conn, $sqlEvents);

                                                                if (mysqli_num_rows($resultEvents) > 0) {
                                                                    while ($row = mysqli_fetch_assoc($resultEvents)) {
                                                                        echo "<option value='" . $row['event_id'] . "'>"
                                                                             . $row['event_name'] . " (" . $row['event_date'] . ")"
                                                                             . "</option>";
                                                                    }
                                                                } else {
                                                                    echo "<option value=''>No sessions available</option>";
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td align="center" colspan="2">
                                                      
                                                            <input type="submit" name="submit" value="Submit">
                                                            <input type="reset"  value="Reset">
                                                        </td>
                                                    </tr>
                                                </table>
                                            </fieldset>
                                        </form>

                                    </td>
                                </tr>
                            </table>
                        </div>

                    </td>
                </tr>
            </table>

        </td>
    </tr>
</table>
</center>

</body>
</html>
<?php mysqli_close($conn); ?>