<?php
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    $recipient = $_POST['recipient'];
    $feedbackText = $_POST['feedback'];

    $insertFeedbackQuery = "INSERT INTO feedback (recipient, feedback) VALUES (?, ?)";
    $stmt = $conn->prepare($insertFeedbackQuery);
    $stmt->bind_param("ss", $recipient, $feedbackText);

    if ($stmt->execute()) {
        echo "<p></p>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Feedback Page</title>
    <style> 
        body {
        background-image: url(https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvcm0zNzNiYXRjaDEzLTA4MS1rcHhrOWs1Zi5qcGc.jpg);
        background-repeat: no-repeat;
        background-size: cover;
        margin: 0;
        }
        .container {
    background: #DFF5FF;
    color: ; 
    border: 1px solid black;
    max-width: 1000px;
    margin: 30px auto;
    margin-right: 160px; 
    padding: 30px;
    border-radius: 8px;
    }

        h2 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #FCDC2A;
        }

        .admin-reply {
            font-weight: bold;
        }
        .sidebar {
        width: 250px;
        height: 100%;
        background: #DFF5FF;
        position: fixed;
        top: 0;
        left: 0;
        overflow-x: hidden;
        padding-top: 20px;
        color: #000000;
        z-index: 1;
        font-weight: bold;
      }
      .sidebar h2 {
        text-align: center;
        margin-bottom: 30px;
      
      }

      .menu a {
        padding: 15px;
        text-decoration: none;
        font-size: 18px;
        color: black;
        display: block;
        transition: 0.3s;
      }

      .menu a:hover {
        background-color: #ddd;
        transform: scale(1.1);
        color: black;
      }
    </style>
</head>
<body>
<div class="sidebar">
        <h2><i class="fa-solid fa-school"></i>Student Panel</h2>
        <div id="menu" class="menu">
            <a href="dashboard.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
            <a href="view_schedule.php" onclick="loadViewSchedule()"><i class="fa-solid fa-calendar-days"></i>View Schedule</a>
            <a href="histroy.php" onclick="loadViewResults()"><i class="fa-solid fa-book"></i>Histroy</a>
            <a href="leaderboard.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>Leaderboard</a>
            <a href="feedback.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>Feedback</a>
            <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </div>
    </div>
<div class="container">
    <h2>Give Feedback</h2>
    <form method="post" action="feedback.php">
        <div class="mb-3">
            <label for="recipient" class="form-label">Recipient:</label>
            <input type="text" class="form-control" name="recipient" required>
        </div>
        <div class="mb-3">
            <label for="feedback" class="form-label">Feedback:</label>
            <textarea class="form-control" name="feedback" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary" name="submit_feedback"><i class="fas fa-paper-plane"></i> Submit Feedback</button>
    </form>

    <br>
    <br>
    <h2>All Feedback</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Feedback ID</th>
                <th>Recipient</th>
                <th>Feedback</th>
                <th>Admin Reply</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['feedback_id']}</td>";
                echo "<td>{$row['recipient']}</td>";
                echo "<td>{$row['feedback']}</td>";
                
                echo "<td class='admin-reply'>";
                if (isset($row['admin_reply'])) {
                    echo $row['admin_reply'];
                } else {
                    echo "No reply yet";
                }
                echo "</td>";

                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
</body>
</html>