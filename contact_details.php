<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include 'connect.php';

$sql = "SELECT * FROM contact ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Form Submissions</title>
    <link rel="stylesheet" type="text/css" href="style2.css">
</head>
<body>
<div class="table-container">
    <h2>Braincraft - User Contect</h2><hr>
    <a class="link" href="admin_dashboard.php">🏠 Back to Dashboard</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Submitted At</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // format date and time
                $date = date("d-m-Y h:i A", strtotime($row['submitted_at']));

                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['email']."</td>
                        <td>".$row['message']."</td>
                        <td>".$date."</td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No submissions found.</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</div>
</body>
</html>
