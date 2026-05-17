<?php
include 'conn.php';

if (!isset($_GET['id'])) {
    // Redirect back if no ID
    header("Location: student.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch student data
$stmt = $conn->prepare("SELECT * FROM student WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Student not found!";
    exit;
}

$student = $result->fetch_assoc();

// Handle update submission
if (isset($_POST['update'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sex = $_POST['sex'];
    $age = $_POST['age'];

    $stmt = $conn->prepare("UPDATE student SET first_name=?, last_name=?, email=?, password=?, sex=?, age=? WHERE id=?");
    $stmt->bind_param("ssssssi", $first_name, $last_name, $email, $password, $sex, $age, $id);

    if ($stmt->execute()) {
        header("Location: student.php");
        exit;
    } else {
        $msg = "Error updating student: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Student</title>
    <style>
    /* Simple styling for the form */
    body { font-family: Arial; padding: 20px; background: #f4f6f8; }
    form { max-width: 500px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
    input, select { width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 1px solid #ccc; }
    .btn { background: #4CAF50; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer; }
    .btn:hover { background: #45a049; }
    .msg { color: red; font-weight: bold; }
    </style>
</head>
<body>

<h2>Update Student</h2>
<?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>
<form method="POST" action="">
    <input type="text" name="first_name" placeholder="First Name" required value="<?php echo htmlspecialchars($student['first_name']); ?>">
    <input type="text" name="last_name" placeholder="Last Name" required value="<?php echo htmlspecialchars($student['last_name']); ?>">
    <input type="email" name="email" placeholder="Email" required value="<?php echo htmlspecialchars($student['email']); ?>">
    <input type="password" name="password" placeholder="Password" required value="<?php echo htmlspecialchars($student['password']); ?>">
    <input type="number" name="age" placeholder="Age" required value="<?php echo $student['age']; ?>">
    <select name="sex" required>
        <option value="">Select Sex</option>
        <option value="Male" <?php if($student['sex']=="Male") echo "selected"; ?>>Male</option>
        <option value="Female" <?php if($student['sex']=="Female") echo "selected"; ?>>Female</option>
    </select>
    <input class="btn" type="submit" name="update" value="Update Student">
</form>

</body>
</html>
