<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Details</title>
    <link rel="stylesheet" href="css/styles1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body{
            background-image: url(https://media.istockphoto.com/id/473423540/vector/3d-seamless-wallpaper-pattern.jpg?s=612x612&w=0&k=20&c=6NmJLue_gZaLvizdi44YcEfV55B0zKjGHF8IeUYVeDo=);
            background-size: cover;
        }
        .card-container {
            display: flex;
            flex-wrap: wrap; 
            justify-content: center; 
        }

        .card {
            box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
            transition: 0.3s;
            width: calc(50% - 20px);
            margin: 10px;
            padding: 10px;
            border-radius: 5px;
            background-color: #f9f9f9;
            z-index: 1;
            position: relative;
        }

        .card:hover {
            box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
        }

        .name {
            font-size: 18px;
            font-weight: bold;
        }

        .email {
            color: #666;
        }

        .category {
            color: #333;
            font-style: italic;
        }

        .search-container {
            float: right;
            margin-top: 10px;
            margin-right: 20px;
        }

        .search-container input[type=text] {
            padding: 5px;
            margin-top: 10px;
            font-size: 14px;
            border: none;
            border-radius: 3px;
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
            font-weight: bold;
        }

        .menu a {
            padding: 15px;
            text-decoration: none;
            font-size: 18px;
            color: white;
            display: block;
            transition: 0.3s;
            font-weight: bold;
        }

        .menu a:hover {
            background-color: #ddd;
            color: black;
        }

        .submenu {
            display: flex;
            flex-direction: column;
        }

        .submenu a {
            padding: 15px;
            color: #333;
            text-decoration: none;
            cursor: pointer;
        }

        .subcategories {
            display: flex;
            flex-direction: column;
            margin-left: 50px;
        }

        .subcategories a {
            padding: 10px;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
        }

        .subcategories a:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2><i class="fa-solid fa-house"></i>REGISTERED STUDENTS</h2>
    <div id="menu" class="menu">
        <a href="admin.php" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
        <a href="insert_questions.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>Create Test</a>
        <a href="schedule.php" onclick="loadSchedule()"><i class="fa-solid fa-right-from-bracket"></i>Create Schedule</a>
        <a href="manage_students.php"><i class="fa-solid fa-user"></i>Manage Students</a>
        <div class="submenu">
            <div class="subcategories">
                <a href="registereds.php" onclick="loadSubCategory1()"><i class="fa-solid fa-address-book"></i>Registered Students</a>
            </div>
        </div>
        <a href="result.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>View Results</a>
        <a href="admin_feedback.php" onclick="loadFeedback()"><i class="fa-solid fa-comments"></i>Feedback</a>
        <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
    </div>
</div>
<div class="search-container">
    <form action="#" method="GET">
        <input type="text" placeholder="Search by category..." name="search">
        <button type="submit"><i class="fa-solid fa-search"></i></button>
    </form>
</div>
<center><h2>Schedule Registration Details</h2></center>

<div class="card-container">
    <?php
    $servername = "localhost"; 
    $username = "root"; 
    $password = ""; 
    $dbname = "quiz_db"; 
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT sr.name, sr.email, es.category
            FROM schedule_registration sr
            INNER JOIN exam_schedule es ON sr.schedule_id = es.schedule_id";

    if(isset($_GET['search']) && !empty($_GET['search'])){
        $search = $_GET['search'];
        $sql .= " WHERE es.category LIKE '%$search%'";
    }

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="card">';
            echo '<div class="title">Name:</div>';
            echo '<div class="name">' . $row["name"] . '</div>';
            echo '<div class="title">Email:</div>';
            echo '<div class="email">' . $row["email"] . '</div>';
            echo '<div class="title">Category:</div>';
            echo '<div class="category">' . $row["category"] . '</div>';
            echo '</div>';
        }
    } else {
        echo "No students registered for any schedule.";
    }

    $conn->close();
    ?>
</div>
</body>
</html>
