<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>The Fight Club - Home</title>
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
                        <h1>Welcome to The Fight Club</h1>
                        <div style="font-family: Helvetica, Courier, monospace; font-size: 12pt; font-weight: bold; color: #ffffff;">
                            Discipline • Strength • Technique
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
                                        <h2>About Us</h2>
                                        <p>The Fight Club is your premier destination for mastering martial arts.
                                           Our purpose is to build discipline, strength, and technique through
                                           expert-led training.</p>

                                        <h3>Why Choose Us?</h3>
                                        <ul>
                                            <li>Expert instructors with real fight experience</li>
                                            <li>A welcoming community for all skill levels</li>
                                            <li>High-intensity, no-sugar-coated training sessions</li>
                                        </ul>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <br/>
                        <hr/>
                        <br/>

                        <div class="section">
                            <table width="100%" cellpadding="18" cellspacing="0" bgcolor="#222222">
                                <tr>
                                    <td>
                                        <h2>Featured Sessions</h2>

                                        <table width="100%" cellpadding="10" cellspacing="0" border="0">
                                            <thead>
                                                <tr>
                                                    <th>Session Name</th>
                                                    <th>Date</th>
                                                    <th>Description</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql    = "SELECT event_name, event_date, description FROM Events ORDER BY event_date ASC LIMIT 2";
                                                $result = mysqli_query($conn, $sql);

                                                if (mysqli_num_rows($result) > 0) {
                                                    $first = true;
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                 
                                                        $cellClass = $first ? " class=\"highlight\"" : "";
                                                        $first     = false;

                                                        echo "<tr>";
                                                        echo "  <td" . $cellClass . ">" . $row['event_name']  . "</td>";
                                                        echo "  <td>"                   . $row['event_date']  . "</td>";
                                                        echo "  <td>"                   . $row['description'] . "</td>";
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='3'>No featured sessions at the moment.</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>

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