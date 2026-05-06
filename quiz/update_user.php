
<?php
include_once 'connect.php';

function getUserById($conn, $id) {
    if (empty($id) || !is_numeric($id)) {
        return false;
    }

    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if (!$result) {
        return false;
    }

    $user = $result->fetch_assoc();
    return $user;
}

function updateUser($conn, $id, $name, $email, $dob, $school, $city, $contact_number) {
    $sql = "UPDATE users SET name='$name', email='$email', dob='$dob', school='$school', city='$city', contact_number='$contact_number' WHERE id=$id";
    
    return @$conn->query($sql);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user'])) {
    $userId = isset($_POST['user_id']) ? $_POST['user_id'] : '';

    if (!empty($userId)) {
        $name = isset($_POST['name']) ? $_POST['name'] : '';
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $dob = isset($_POST['dob']) ? $_POST['dob'] : '';
        $school = isset($_POST['school']) ? $_POST['school'] : '';
        $city = isset($_POST['city']) ? $_POST['city'] : '';
        $contact_number = isset($_POST['contact_number']) ? $_POST['contact_number'] : '';

        if (updateUser($conn, $userId, $name, $email, $dob, $school, $city, $contact_number)) {
            echo "User updated successfully";
        } else {
            echo "Error updating user: " . $conn->error;
        }
    } else {
        echo "Invalid user ID for update.";
    }
}

$userId = isset($_GET['user_id']) ? $_GET['user_id'] : '';
$user = getUserById($conn, $userId);

if ($user !== false) {
    ?>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Update User</title>
</head>
<body>
<div class="content">
    <h2>Update User</h2>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
        Name: <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
        Email: <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
        Date of Birth: <input type="date" name="dob" value="<?php echo $user['dob']; ?>" required>
        School: <input type="text" name="school" value="<?php echo $user['school']; ?>" required>
        City: <input type="text" name="city" value="<?php echo $user['city']; ?>" required>
        Contact Number: <input type="text" name="contact_number" value="<?php echo $user['contact_number']; ?>" required>
        <input type="submit" name="update_user" value="Update User">
    </form>
</div>

<script src="js/scripts.js"></script>
</body>
</html>
    <?php
} else {
    echo ".";
}
?>
