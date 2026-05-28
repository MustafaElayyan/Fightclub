<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>The Fight Club - Sessions</title>
    <link href="style.css" type="text/css" rel="stylesheet"/>
    <script src="JS.js"></script>
</head>
<body>

<center>
<table width="92%" cellpadding="0" cellspacing="0" bgcolor="#1b1b1b">
    <tr>
        <td class="page-shell">

            <table width="100%" cellpadding="18" cellspacing="0" bgcolor="#8b0000">
                <tr>
                    <td align="center" id="header">
                        <h1>Weekly Training Schedule</h1>
                        <div style="font-family: Helvetica, Courier, monospace; font-size: 12pt; font-weight: bold; color: #ffffff;">
                            Search • View Details • Like Sessions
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
                                        <h2>Schedule Overview</h2>

                                        <table width="100%" cellpadding="8" cellspacing="0" bgcolor="#262626">
                                            <tr>
                                                <td width="30%" align="left">
                                                    <span id="searchLabel">Search:</span>
                                                </td>
                                                <td width="50%" align="left">
                                                    
                                                    <input type="text" id="searchInput" placeholder="Search events..." />
                                                </td>
                                                <td width="20%" align="left">
                                                    <button onclick="filterEvents()">Search</button>
                                                </td>
                                            </tr>
                                        </table>

                                        <br/>

                                        <table width="100%" cellpadding="10" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Event Name</th>
                                                    <th>Date</th>
                                                    <th>Description</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql    = "SELECT * FROM Events ORDER BY event_date ASC";
                                                $result = mysqli_query($conn, $sql);

                                                if (mysqli_num_rows($result) > 0) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                        $eid  = $row['event_id'];
                                                        $name = $row['event_name'];
                                                        $date = $row['event_date'];
                                                        $desc = $row['description'];

                                                        
                                                        echo "<tr id='event" . $eid . "' class='event-row'>";

                                                        
                                                        echo "  <td class='highlight'>";
                                                        echo        $name;
                                                        echo "      <p id='details" . $eid . "' style='display:none;'>"
                                                             .          "Details: " . $desc
                                                             .      "</p>";
                                                        echo "  </td>";

                                                        echo "  <td>" . $date . "</td>";
                                                        echo "  <td>" . $desc . "</td>";

                                                        
                                                        echo "  <td>";
                                                        echo "      <button onclick=\"showDetails('details" . $eid . "')\">View Details</button> ";
                                                        echo "      <button id='like" . $eid . "' onclick=\"likeEvent('like" . $eid . "')\">&#9733; Like</button>";
                                                        echo "  </td>";

                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='4'>No sessions scheduled yet. Check back soon!</td></tr>";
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