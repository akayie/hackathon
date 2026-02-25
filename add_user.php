<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['full_name'];
    $roll = $_POST['roll_no'];
    $gmail = $_POST['email'];
    // Password ကို လုံခြုံအောင် Hash လုပ်ပြီး သိမ်းပါမယ်
    $pass = password_hash($_POST['password_hash'], PASSWORD_DEFAULT);

 // Photo Upload Logic
    $photoName = "default_user.png"; // ပုံမတင်ရင် သုံးမယ့် default ပုံ
    if (!empty($_FILES['photo']['name'])) {
        $targetDir = "uploads/users/";
        // Folder မရှိရင် ဆောက်မယ်
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        
        $photoName = time() . "_" . basename($_FILES['photo']['name']);
        $targetFilePath = $targetDir . $photoName;
        move_uploaded_file($_FILES['photo']['tmp_name'], $targetFilePath);
    }

    try {
        $sql = "INSERT INTO Users (full_name, roll_no, email, password_hash, photo) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $roll, $gmail, $pass, $photoName]);
        
        $message = "<div class='alert alert-success'>Student added with photo successfully!</div>";
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .form-container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .btn-custom { background-color: #2c3e50; color: white; width: 100%; border-radius: 20px; padding: 10px; }
        .btn-custom:hover { background-color: #1a252f; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <div class="text-center mb-4">
            <h3>👤 Add New Student</h3>
            <p class="text-muted small">Register a new account for library access</p>
        </div>

        <?= $message; ?>

        <form action="add_user.php" method="POST" enctype="multipart/form-data">
           
            <div class="mb-3">
                <label class="form-label small fw-bold">Student Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label small fw-bold">Roll Number</label>
                <input type="text" name="roll_no" class="form-control" placeholder="e.g. 3CS-101" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Gmail Address</label>
                <input type="email" name="email" class="form-control" placeholder="student@gmail.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password_hash" class="form-control" placeholder="Create a password" required>
            </div>

             <div class="mb-3 text-center">
                <label class="form-label d-block small fw-bold">Student Photo</label>
                <input type="file" name="photo" class="form-control" accept="image/*" required>
            </div>

            <button type="submit" class="btn btn-custom mt-3">Register Student</button>

<a href="view_users.php" class="btn btn-outline-primary w-100 mt-2 rounded-pill shadow-sm">
    🔍 View Active User
</a>

<a href="home.php" class="btn btn-link w-100 mt-1 text-decoration-none text-muted small">Back to Home</a>
        </form>
    </div>
</div>



</body>
</html>