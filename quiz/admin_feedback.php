<?php
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit_feedback'])) {
        $recipient = $_POST['recipient'];
        $feedbackText = $_POST['feedback'];

        $insertFeedbackQuery = "INSERT INTO feedback (recipient, feedback) VALUES (?, ?)";
        $stmt = $conn->prepare($insertFeedbackQuery);
        $stmt->bind_param("ss", $recipient, $feedbackText);

        if ($stmt->execute()) {
            echo "<h1>Feedback Submitted</h1>";
            echo "<p>Thank you for your feedback!</p>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } elseif (isset($_POST['submit_reply'])) {
        $feedbackId = $_POST['feedback_id'];
        $adminReply = $_POST['admin_reply'];

        $updateFeedbackQuery = "UPDATE feedback SET admin_reply = ? WHERE feedback_id = ?";
        $stmt = $conn->prepare($updateFeedbackQuery);
        $stmt->bind_param("si", $adminReply, $feedbackId);

        if ($stmt->execute()) {
            echo "<h1></h1>";
            echo "<p></p>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

$selectAllFeedbackQuery = "SELECT * FROM feedback";
$result = $conn->query($selectAllFeedbackQuery);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Feedback Page</title>
    <style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background-image: url("https://media.istockphoto.com/id/473423540/vector/3d-seamless-wallpaper-pattern.jpg?s=612x612&w=0&k=20&c=6NmJLue_gZaLvizdi44YcEfV55B0zKjGHF8IeUYVeDo=");
        background-size: cover;
    }

    .container {
        margin-left: 120px;
        max-width: 800px;
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 15px;
        text-align: left;
        color: #333;
    }

    th {
        background-color: #000000;
        color: #fff;
    }

    tr {
        transition: background-color 0.3s ease;
    }

    tr:hover {
        background-color: #f2f2f2;
    }

    .reply-form {
        display: flex;
        flex-direction: column;
    }

    .reply-form label {
        color: #808080;
        margin-bottom: 5px;
    }

    .reply-form textarea {
        width: 100%;
        max-width: calc(100% - 20px); 
        margin-bottom: 10px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .reply-form button {
        background-color: #000000;
        color: #fff;
        padding: 10px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .reply-form button:hover {
        background-color: #0056b3;
    }
    .sidebar {
    width: 250px;
    height: 100%;
    background-color: #333;
    position: fixed;
    top: 0;
    left: 0;
    overflow-x: hidden;
    padding-top: 20px;
}

.sidebar h2 {
    color: white;
    text-align: center;
    margin-bottom: 30px;
}

.menu a {
    padding: 15px;
    text-decoration: none;
    font-size: 18px;
    color: white;
    display: block;
    transition: 0.3s;
}

.menu a:hover {
    background-color: #ddd;
    color: black;
}
</style>
</head>
<body> 
    <div class="sidebar">   
        <h2><i class="fa-solid fa-house"></i>ADMIN FEEDBACK</h2>
        <div id="menu" class="menu">
            <a href="admin.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i>Dashboard</a>
            <a href="insert_questions.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>Create Test</a>
            <a href="manage_students.php"><i class="fa-solid fa-user"></i>Manage Students</a>
            <a href="schedule.php" onclick="loadSchedule()">  <i class="fa-solid fa-calendar-days"></i>Create Schedule</a>
            <a href="result.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>View Results</a>
            <a href="admin_feedback.php" onclick="loadFeedback()"><i class="fa-solid fa-comments"></i>Feedback</a>
            <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </div>
    </div>
    <div class="container">
        <center>
            <h2>All Feedback</h2>
            <table>
                <tr>
                    <th>Recipient</th>
                    <th>Feedback</th>
                    <th>Admin Reply</th>
                    <th>Action</th>
                </tr>
                <?php
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>{$row['recipient']}</td>";
                    echo "<td>{$row['feedback']}</td>";
                    echo "<td>" . (isset($row['admin_reply']) ? $row['admin_reply'] : "No reply yet") . "</td>";
                    echo "<td>";
                    echo "<form method='post' class='reply-form'>";
                    echo "<input type='hidden' name='feedback_id' value='{$row['feedback_id']}'>";
                    echo "<label for='admin_reply'>Admin Reply:</label>";
                    echo "<textarea name='admin_reply' rows='4'></textarea>";
                    echo "<button type='submit' name='submit_reply'>Submit Reply </button>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";
                }

                if ($result->num_rows === 0) {
                    echo "<tr><td colspan='5'>No feedback entries found.</td></tr>";
                }
                ?>
            </table>
        </center>
    </div>
</body>
</html>
