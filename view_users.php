<?php
require 'db.php';

// ကျောင်းသားအားလုံးကို ဆွဲထုတ်ခြင်း
try {
    $stmt = $conn->query("SELECT * FROM Users ORDER BY user_id DESC");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .table-container { 
            background: white; 
            padding: 0; 
            border-radius: 15px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
            margin-top: 50px;
            overflow: hidden;
        }
        .user-img { 
            width: 45px; 
            height: 45px; 
            object-fit: cover; 
            border-radius: 50%; 
            border: 2px solid #eee;
        }
        .header-box { 
            background: #2c3e50; 
            color: white; 
            padding: 20px; 
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
    </style>
</head>
<body>

<div class="container pb-5">
    <div class="table-container">
        <div class="header-box">
            <h4 class="mb-0">👨‍🎓 Active Students List</h4>
            <div>
                <a href="add_user.php" class="btn btn-warning btn-sm fw-bold">+ Add New Student</a>
            </div>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                ✅ Student record has been deleted successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="p-4 table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Photo</th>
                        <th>Full Name</th>
                        <th>Roll No</th>
                        <th>Gmail Address</th>
                        <th>Joined Date</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($users) > 0): ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td>
                                <?php 
                                    $photoPath = "uploads/users/" . $user['photo'];
                                    $displayPhoto = (file_exists($photoPath) && !empty($user['photo'])) ? $photoPath : "uploads/users/default_user.png";
                                ?>
                                <img src="<?= $displayPhoto ?>" alt="Profile" class="user-img">
                            </td>
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($user['full_name']) ?></div>
                                <small class="text-muted">ID: #<?= $user['user_id'] ?></small>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark"><?= htmlspecialchars($user['roll_no']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td class="small text-muted">
                                <?= date('d M Y', strtotime($user['created_at'])) ?>
                            </td>
                            <td class="text-center">
                                <a href="delete_user.php?id=<?= $user['user_id'] ?>" 
                                   class="btn btn-sm btn-outline-danger px-3 rounded-pill"
                                   onclick="return confirm('Are you sure you want to delete this student permanently?')">
                                   🗑️ Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50">
                                <p class="text-muted">No students found in the database.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="bg-light p-3 text-center border-top">
            <a href="home.php" class="btn btn-link text-decoration-none text-secondary">← Back to Digital Library</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>