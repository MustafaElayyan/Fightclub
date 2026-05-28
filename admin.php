<?php

include 'db_connect.php';

$addMessage    = "";
$deleteMessage = "";

if (isset($_POST['add_event'])) {

    $eventName   = mysqli_real_escape_string($conn, $_POST['event_name']);
    $eventDate   = mysqli_real_escape_string($conn, $_POST['event_date']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if ($eventName == "" || $eventDate == "") {
        $addMessage = "<span style='color:red;'>Event name and date are required.</span>";

    } else {
        $sql    = "INSERT INTO Events (event_name, event_date, description)
                   VALUES ('$eventName', '$eventDate', '$description')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $addMessage = "<span style='color:green;'>Event \"" . $eventName . "\" added successfully!</span>";
        } else {
            $addMessage = "<span style='color:red;'>Failed to add event: " . mysqli_error($conn) . "</span>";
        }
    }
}

if (isset($_POST['delete_event'])) {

    $deleteId = mysqli_real_escape_string($conn, $_POST['delete_id']);

    if ($deleteId == "") {
        $deleteMessage = "<span style='color:red;'>Please enter an Event ID to delete.</span>";

    } else {
        // First check the event exists
        $checkSql    = "SELECT event_name FROM Events WHERE event_id = '$deleteId'";
        $checkResult = mysqli_query($conn, $checkSql);

        if (mysqli_num_rows($checkResult) == 0) {
            $deleteMessage = "<span style='color:red;'>No event found with ID " . $deleteId . ".</span>";

        } else {
            $row       = mysqli_fetch_assoc($checkResult);
            $deletedName = $row['event_name'];

            $sql    = "DELETE FROM Events WHERE event_id = '$deleteId'";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                $deleteMessage = "<span style='color:green;'>Event \"" . $deletedName . "\" (ID: " . $deleteId . ") deleted successfully!</span>";
            } else {
                $deleteMessage = "<span style='color:red;'>Failed to delete: " . mysqli_error($conn) . "</span>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>The Fight Club - Admin Panel</title>
    <link href="style.css" type="text/css" rel="stylesheet"/>
    <style>
        .admin-box {
            width: 80%;
            background-color: #222222;
            color: #e8e8e8;
            font-family: Helvetica, serif;
            font-size: 12pt;
            font-weight: bold;
        }
        .admin-box h2 {
            color: #ff3b3b;
            font-family: Helvetica, Courier, monospace;
            font-size: 16pt;
            font-weight: bold;
        }
        .admin-msg {
            font-weight: bold;
            font-family: Helvetica, Courier, monospace;
            font-size: 11pt;
        }
        .event-table td, .event-table th {
            font-size: 11pt;
        }
    </style>
</head>
<body>

<center>
<table width="92%" cellpadding="0" cellspacing="0" bgcolor="#1b1b1b">
    <tr>
        <td class="page-shell">

            <table width="100%" cellpadding="18" cellspacing="0" bgcolor="#8b0000">
                <tr>
                    <td align="center" id="header">
                        <h1>Admin Panel</h1>
                        <div style="font-family: Helvetica, Courier, monospace; font-size: 12pt; font-weight: bold; color: #ffffff;">
                            Manage Events: View • Add • Delete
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

                        <center>
                        <table class="admin-box" cellpadding="18" cellspacing="0">
                            <tr>
                                <td>
                                    <h2>Current Events in Database</h2>

                                    <table class="event-table" width="100%" cellpadding="10" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Event Name</th>
                                                <th>Date</th>
                                                <th>Description</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql    = "SELECT * FROM Events ORDER BY event_date ASC";
                                            $result = mysqli_query($conn, $sql);

                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo "<tr>";
                                                    echo "  <td>" . $row['event_id']   . "</td>";
                                                    echo "  <td class='highlight'>" . $row['event_name']  . "</td>";
                                                    echo "  <td>" . $row['event_date']  . "</td>";
                                                    echo "  <td>" . $row['description'] . "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='4'>No events in the database.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>

                                </td>
                            </tr>
                        </table>
                        </center>

                        <br/>
                        <center>
                        <table class="admin-box" cellpadding="18" cellspacing="0">
                            <tr>
                                <td>
                                    <h2>Add New Event</h2>

                                    <p class="admin-msg"><?php echo $addMessage; ?></p>

                                    <form method="POST" action="admin.php">
                                        <table width="100%" cellpadding="8" cellspacing="0" bgcolor="#262626">
                                            <tr>
                                                <td width="30%">
                                                    <label for="event_name">Event Name:</label>
                                                </td>
                                                <td width="70%">
                                                    <input type="text" id="event_name" name="event_name">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <label for="event_date">Event Date:</label>
                                                </td>
                                                <td>
                                                    <input type="date" id="event_date" name="event_date">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <label for="description">Description:</label>
                                                </td>
                                                <td>
                                                    <textarea id="description" name="description" rows="4" cols="45"></textarea>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td align="center" colspan="2">
                                                    
                                                    <input type="submit" name="add_event" value="Add Event">
                                                    <input type="reset" value="Clear">
                                                </td>
                                            </tr>
                                        </table>
                                    </form>

                                </td>
                            </tr>
                        </table>
                        </center>

                        <br/>

                     
                        <center>
                        <table class="admin-box" cellpadding="18" cellspacing="0">
                            <tr>
                                <td>
                                    <h2>Delete Event by ID</h2>

                                    <p class="admin-msg"><?php echo $deleteMessage; ?></p>

                                    <form method="POST" action="admin.php">
                                        <table width="100%" cellpadding="8" cellspacing="0" bgcolor="#262626">
                                            <tr>
                                                <td width="30%">
                                                    <label for="delete_id">Event ID to Delete:</label>
                                                </td>
                                                <td width="70%">
                                                    <input type="number" id="delete_id" name="delete_id" min="1">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td align="center" colspan="2">
                                          
                                                    <input type="submit" name="delete_event" value="Delete Event"
                                                           onclick="return confirm('Are you sure you want to delete this event?');">
                                                </td>
                                            </tr>
                                        </table>
                                    </form>

                                </td>
                            </tr>
                        </table>
                        </center>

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