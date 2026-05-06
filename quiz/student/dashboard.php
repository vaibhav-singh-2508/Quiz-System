<?php
session_start();

function connectToDatabase($host, $user, $password, $database) {
    $conn = new mysqli($host, $user, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
$categoryImages = [
    'BCA - YEAR 1 - C PROGRAMMING' => 'https://media.licdn.com/dms/image/D5612AQEHGZUx2evvxg/article-cover_image-shrink_600_2000/0/1688275415052?e=2147483647&v=beta&t=MiibYoaOd8k3EYKJGp_zBmSoyV_tklwOItiTYILUXKI',
    'MCA - YEAR 2 - DATABASE MANAGEMENT SYSTEM' =>  'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQGZaz1uTiKJsyaDb-hTIFPu96fFRJbhmtdeA&usqp=CAU',
    'MCA - YEAR 1 - MOBLIE TECHNOLOGY' =>  'https://www.techfunnel.com/wp-content/uploads/2021/07/mobile-technology.png',
    'BCA - YEAR 3 - PHP' =>  'https://testrigor.com/wp-content/uploads/2023/04/php_logo_square.png',
    'BCA - YEAR 2 - PYTHON' =>  'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c3/Python-logo-notext.svg/800px-Python-logo-notext.svg.png',
];

$db_host_quiz = "localhost";
$db_user_quiz = "root";
$db_pass_quiz = "";
$db_name_quiz = "quiz_db";

$conn_quiz = connectToDatabase($db_host_quiz, $db_user_quiz, $db_pass_quiz, $db_name_quiz);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $searchedCourse = isset($_POST['searched_course']) ? $_POST['searched_course'] : '';

    if (!empty($searchedCourse)) {
        $categoryQuery = "SELECT DISTINCT category FROM questions WHERE course = '$searchedCourse'";
        $categoryResult = $conn_quiz->query($categoryQuery);
        $categories = [];

        if ($categoryResult->num_rows > 0) {
            while ($row = $categoryResult->fetch_assoc()) {
                $categories[] = $row['category'];
            }
        } else {
            echo 'No categories found for the ..............Not available searched course.';
        }
    } else {
        echo 'Error: Searched course not set  please wait you are redirecting ......<br>';
        echo '<script>
                setTimeout(function() {
                    window.location.href = "dashboard.php";
                }, 2000);
              </script>';
        exit;
    }
} else {
    $categoryQuery = "SELECT DISTINCT category FROM questions";
    $categoryResult = $conn_quiz->query($categoryQuery);
    $categories = [];

    if ($categoryResult->num_rows > 0) {
        while ($row = $categoryResult->fetch_assoc()) {
            $categories[] = $row['category'];
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['start_exam'])) {
    $selectedCategory = isset($_POST['category']) ? $_POST['category'] : '';

    if (!empty($selectedCategory)) {
        $_SESSION['exam_category'] = $selectedCategory;

        header("Location: display_questions.php");
        exit;
    } else {
        echo 'Error: Selected category not set<br>';
        echo '<script>
                setTimeout(function() {
                    window.location.href = "dashboard.php";
                }, 1000);
              </script>';
        exit;
    }
}

$conn_quiz->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
      body {
        background-image: url(https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvcm0zNzNiYXRjaDEzLTA4MS1rcHhrOWs1Zi5qcGc.jpg);
        background-repeat: no-repeat;
        background-size: cover;
        margin: 0;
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


      .search-box {
        margin-bottom: 20px;
      }

      .card {
    width: 30%; 
    margin-right: 30px; 
    margin-bottom: 40px; 
    display: inline-block; 
}

      .card-body {
        text-align: center;
      }

      .btn-primary {
        width: 100%;
      }
      .card:hover {
        transform: scale(1.1);
     }
     .profile-container {
        position: fixed;
        top: 10px; 
        right: 10px; 
        display: flex;
        align-items: center;
        z-index: 2; 
    }

    .profile-logo {
        cursor: pointer;
        font-size: 35px;
        border-radius: 50%;
        padding: 10px;
        margin-left: 10px; 
    }

    .profile-dropdown {
        display: none;
        position: absolute;
        top: 55px;
        right: 0;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        z-index: 1;
    }

    .profile-dropdown ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
    }

    .profile-dropdown li {
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    .profile-dropdown a {
        text-decoration: none;
        color: #333;
        display: block;
    }

    .profile-dropdown a:hover {
        background-color: #f0f0f0;
    }
</style>
</head>
<body>
    <div class="sidebar">
        <h2><i class="fa-solid fa-school"></i>Student Panel</h2>
        <div id="menu" class="menu">
            <a href="#" onclick="loadadmin()"><i class="fa-solid fa-layer-group"></i></i>Dashboard</a>
            <a href="view_schedule.php" onclick="loadViewSchedule()"><i class="fa-solid fa-calendar-days"></i>View Schedule</a>
            <a href="histroy.php" onclick="loadViewResults()"><i class="fa-solid fa-book"></i>Histroy</a>
            <a href="leaderboard.php" onclick="loadViewResults()"><i class="fa-solid fa-square-poll-vertical"></i>Leaderboard</a>
            <a href="feedback.php" onclick="loadCreateTest()"><i class="fa-solid fa-pen-to-square"></i>feedback</a>
            <a href="logout.php" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </div>
    </div>

    <div class="container">
    <h2 style="color:black; font-weight:bold;">Welcome to Dashboard, <?php echo isset($_SESSION['login_active']['name']) ? $_SESSION['login_active']['name'] : 'User'; ?></h2>
       <center> <div class="search-box">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Search by Course<i class="fa-solid fa-magnifying-glass"></i></h5>
                    <form action="dashboard.php" method="post">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="searched_course" placeholder="Enter Course">
                        </div>
                        <button type="submit" class="btn btn-primary" name="search">Search</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="profile-container">
        <div class="profile-logo" onclick="toggleProfileDropdown()">
            🧑‍💻
        </div>
        <div class="profile-dropdown" id="profileDropdown">
            <ul>
                <li><a href="edit.php">Edit Profile</a></li>
                <li><a href="reset_password.php">Change Password</a></li>
            </ul>
        </div>
    </div>

        <div class="row">
        <?php foreach ($categories as $category) { ?>
    <div class="card">
        <img src="<?php echo isset($categoryImages[$category]) ? $categoryImages[$category] : 'default_image.jpg'; ?>" alt="Category Image" style="width: 100%; height: 250px;">
        <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($category); ?></h5>
            <form action="dashboard.php" method="post">
                <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                <button type="submit" class="btn btn-primary" name="start_exam">Start Exam</button>
            </form>
        </div>
    </div>
<?php } ?>
</div>
<script> 
    function toggleProfileDropdown() {
    var dropdown = document.getElementById("profileDropdown");
    dropdown.style.display = (dropdown.style.display === "none" || dropdown.style.display === "") ? "block" : "none";
}

window.onclick = function(event) {
    if (!event.target.matches('.profile-logo')) {
        var dropdown = document.getElementById("profileDropdown");
        if (dropdown.style.display === "block") {
            dropdown.style.display = "none";
        }
    }
}
</script>
</body>
</html>