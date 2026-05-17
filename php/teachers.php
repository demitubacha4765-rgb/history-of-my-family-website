

<?php
include 'conn.php'; // connection file

// -------- Insert Handling --------
if (isset($_POST['submit'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sex = $_POST['sex'];
    $age = $_POST['age'];
    $subject = $_POST['subject'];

    $sql = "INSERT INTO teacher (first_name, last_name, email, password, sex, age, subject) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssis", $first_name, $last_name, $email, $password, $sex, $age, $subject);

    if ($stmt->execute()) {
        $msg = "Teacher added successfully!";
    } else {
        $msg = "Error: " . $stmt->error;
    }
}

// -------- Delete Handling --------
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM teacher WHERE id=$delete_id");
    header("Location: teachers.php");
    exit;
}

// -------- Update Handling --------
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sex = $_POST['sex'];
    $age = $_POST['age'];
    $subject = $_POST['subject'];
    $stmt = $conn->prepare("UPDATE teacher SET first_name=?, last_name=?, email=?, password=?, sex=?, age=?, subject=? WHERE id=?");
    $stmt->bind_param("sssssssi", $first_name, $last_name, $email, $password, $sex, $age, $subject, $id);
    $stmt->execute();
    header("Location: teacher.php");
    exit;
}

// -------- Fetch All Teachers or Search --------
$search_query = $_GET['search'] ?? '';
if ($search_query) {
    $stmt = $conn->prepare("SELECT * FROM teacher WHERE first_name LIKE ? OR last_name LIKE ? ORDER BY id DESC");
    $like_search = "%".$search_query."%";
    $stmt->bind_param("ss", $like_search, $like_search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM teacher ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AIT Students</title>
    <style>
    /* ... Keep your existing CSS here ... */
    </style>
</head>
<style>
    /* General Body */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f8;
    margin: 0;
    padding: 20px;
    color: #1f1f1f;
}

/* Page Title */
h2 {
    color: #0a3d62; /* AIT Dark Blue */
    margin-bottom: 25px;
    font-weight: 600;
}

/* Search Bar */
/* Container to align search input and button */
.search-container {
    display: flex;
    gap: 10px; /* spacing between input and button */
    flex-wrap: wrap; /* responsive */
    margin-bottom: 20px;
}

/* Search Input */
.search-input {
    width: 50%;
    margin-top:10px;
    flex: 1; /* input takes remaining space */
    padding: 10px 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
}

/* Search Button */
.btn-search {
    margin-top:20px;
    width: 100%;
    padding: 10px 20px;
    background-color: #0a3d62;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.3s ease;
}

/* Hover effect */
.btn-search:hover {
    background-color: #07406d;
}

/* Responsive */
@media (max-width: 768px) {
    .search-container {
        flex-direction: column; /* stack input and button on mobile */
    }
    .btn-search {
        width: 100%;
    }
}

.btn-search {
    padding: 10px 20px;
    background-color: #0a3d62;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.3s ease;
}

.btn-search:hover {
    background-color: #07406d;
}

/* Responsive */
@media (max-width: 768px) {
    .search-input {
        width: 100%;
        margin-bottom: 10px;
    }
    .btn-search {
        width: 100%;
    }
}


/* Form Container */
/* Form Row for Inline Inputs */
.form-row {
    display: flex;
    gap: 15px; /* spacing between inputs */
    margin-bottom: 10px;
    flex-wrap: wrap; /* responsive */
    justify-content: space-between; /* space between inputs */

}

.form-group {
    flex: 1; /* equal width */
    display: flex;
    flex-direction: column;
    gap: 5px; /* spacing between label and input */

}

/* Existing input styling */
form input[type="text"],
form input[type="email"],
form input[type="password"],
form input[type="number"],
form input[type="file"],
form select {
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
    box-sizing: border-box;
    transition: border-color 0.3s ease;

}


/* Success Message */
.msg {
    color: green;
    font-weight: bold;
    margin-bottom: 15px;
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    background-color: #ffffff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

table th,
table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    text-align: left;
    font-size: 14px;
}

table th {
    background-color: #0a3d62;
    color: #fff;
    font-weight: 600;
}

table tr:hover {
    background-color: #f1f4f8;
}

/* Edit/Delete Buttons (future use) */
button.update {
    background-color: #3498db;
    color: #fff;
    border: none;
    padding: 6px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 13px;
}

button.update:hover {
    background-color: #5dade2;
}

button.delete {
    background-color: #e74c3c;
    color: #fff;
    border: none;
    padding: 6px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 13px;
}

button.delete:hover {
    background-color: #ec7063;
}
/* Button style */
.btn {
    width: 100%;
    background-color: #4CAF50; /* Green background */
    color: white; /* White text */
    padding: 10px 20px; /* Top/Bottom 10px, Left/Right 20px */
    border: none; /* Border remove */
    border-radius: 5px; /* Rounded corners */
    cursor: pointer; /* Cursor change on hover */
    font-size: 16px; /* Font size */
    transition: background-color 0.3s ease; /* Smooth hover effect */
}

/* Hover effect */
.btn:hover {
    background-color: #45a049; /* Darker green on hover */
}


/* Responsive */
@media (max-width: 768px) {
    form, table {
        width: 100%;
    }
    table th, table td {
        padding: 10px;
    }
}
</style>
<body>

<h2>Teachers Form</h2>
<!-- Search Bar -->
<form method="GET" action="" style="margin-bottom: 20px;  maring-top:20px;">
    <input type="text" name="search" placeholder="Search by first or last name..." class="search-input" value="<?php echo $_GET['search'] ?? ''; ?>">
    <input type="submit" value="Search" class="btn-search">
</form>

<?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

<!-- Add / Update Form -->
<?php
// Check if editing
if(isset($_GET['update'])):
    $update = intval($_GET['update']);
    $update = $conn->query("SELECT * FROM student WHERE id=$update");
    $update = $update->fetch_assoc();
?>
<form method="POST" action="">
    <input type="hidden" name="id" value="<?php echo $edit_row['id']; ?>">
    <div class="form-row">
        <div class="form-group">
            <input type="text" name="first_name" placeholder="First Name" required value="<?php echo $edit_row['first_name']; ?>">
        </div>
        <div class="form-group">
            <input type="text" name="last_name" placeholder="Last Name" required value="<?php echo $edit_row['last_name']; ?>">
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" required value="<?php echo $edit_row['email']; ?>">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required value="<?php echo $edit_row['password']; ?>">
        </div>
        <div class="form-group">
            <input type="number" name="age" placeholder="Age" required value="<?php echo $edit_row['age']; ?>">
        </div>
          <div class="form-group">
            <input type="number" name="subject" placeholder="subject" required value="<?php echo $edit_row['subject']; ?>">
        </div>
        <div class="form-group">
            <select name="sex" required>
                <option value="">Select Sex</option>
                <option value="Male" <?php if($edit_row['sex']=="Male") echo "selected"; ?>>Male</option>
                <option value="Female" <?php if($edit_row['sex']=="Female") echo "selected"; ?>>Female</option>
            </select>
        </div>
    </div>
    <input class="btn" type="submit" name="update" value="Update Student">
</form>
<?php else: ?>
<form method="POST" action="">
    <div class="form-row">
        <div class="form-group">
            <input type="text" name="first_name" placeholder="First Name" required>
        </div>
        <div class="form-group">
            <input type="text" name="last_name" placeholder="Last Name" required>
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
         <div class="form-group">
            <select name="sex" required>
                <option value="">Select Sex</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>
        <div class="form-group">
            <input type="number" name="age" placeholder="Age" required>
        </div>
        <div class="form-group">
            <input type="text" name="subject" placeholder="Subject" required>
        </div>
         <div class="form-group">
            <input type="file" name="profile_picture" required>
        </div>
       
    </div>
    <input class="btn" type="submit" name="submit" value="Add Student">
</form>
<?php endif; ?>

<h2>All Students</h2>
<table>
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Sex</th>
        <th>Age</th>
        <th>Subject</th>
        <th>Action</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['first_name']; ?></td>
            <td><?php echo $row['last_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['password']; ?></td>
            <td><?php echo $row['sex']; ?></td>
            <td><?php echo $row['age']; ?></td>
            <td><?php echo $row['subject']; ?></td>
            <td>
                <a href="?update.php=<?php echo $row['id']; ?>"><button class="update">update</button></a>
                <a href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')"><button class="delete">Delete</button></a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>







