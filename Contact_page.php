<?php
?>
<!DOCTYPE html>
<html>
<head>
    <title>The Fight Club - Contact</title>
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
                        <h1>Contact Us</h1>
                        <div style="font-family: Helvetica, Courier, monospace; font-size: 12pt; font-weight: bold; color: #ffffff;">
                            Questions? Send us a message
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
                                        <h2>General Inquiries</h2>

                                        <form onsubmit="return validateContact()">
                                            <table width="100%" cellpadding="8" cellspacing="0" bgcolor="#262626">
                                                <tr>
                                                    <td width="30%">
                                                        <label for="cname">Name: </label>
                                                    </td>
                                                    <td width="70%">
                                                        <input type="text" id="cname" name="cname">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <label for="cemail">Email: </label>
                                                    </td>
                                                    <td>
                                                        <input type="email" id="cemail" name="cemail">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <label for="message">Message: </label>
                                                    </td>
                                                    <td>
                                                        <textarea id="message" name="message" rows="5" cols="40"></textarea>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="center" colspan="2">
                                                        <input type="submit" value="Send Message">
                                                        <input type="reset"  value="Clear">
                                                    </td>
                                                </tr>
                                            </table>
                                        </form>

                                        <br/>
                                        <hr/>
                                        <br/>

                                        <h3>Follow Our Student Club</h3>

                                        <table width="100%" cellpadding="10" cellspacing="0" bgcolor="#262626">
                                            <tr>
                                                <td align="center">
                                                    <a href="https://twitter.com" target="_blank">
                                                        <img src="twitter_icon.png" alt="Twitter Logo" width="50" height="45">
                                                    </a>
                                                    <div style="font-family: Helvetica, Courier, monospace; font-size: 11pt; font-weight: bold; color: #d6d6d6;">
                                                        Stay updated with announcements and session highlights
                                                    </div>
                                                </td>
                                            </tr>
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