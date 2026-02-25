<?php
require 'db.php';

// ၁။ စာအုပ်အသစ်ထည့်ခြင်းနှင့် File Upload လုပ်ခြင်း Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_resource'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $cat_id = $_POST['category_id'];

    // File handling
    $file = $_FILES['book_file'];
    $originalName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    
    // ဖိုင်နာမည်တူရင် မထပ်အောင် ရှေ့မှာ အချိန် (timestamp) ထည့်ပါမယ်
    $fileName = time() . '_' . basename($originalName);
    $targetDir = "uploads/";
    $targetFile = $targetDir . $fileName;

    // ဖိုင်အမျိုးအစား စစ်ဆေးခြင်း
    $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = ['pdf', 'doc', 'docx', 'txt'];

    if (in_array($fileExt, $allowed)) {
        if (move_uploaded_file($fileTmpName, $targetFile)) {
            // Database ထဲမှာ ဖိုင်နာမည်ကိုပါ သိမ်းဆည်းခြင်း
            $sql = "INSERT INTO Resources (title, author, category_id, file_url) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$title, $author, $cat_id, $fileName]);
            $msg = "Success: Book uploaded successfully!";
        } else {
            $error = "Error: Could not upload file to folder.";
        }
    } else {
        $error = "Error: Only PDF, DOC, and TXT files are allowed.";
    }
}

// ၂။ Table ထဲမှာ ပြသရန် Data များ ဆွဲထုတ်ခြင်း
$resources = $conn->query("SELECT r.*, c.category_name FROM Resources r JOIN Categories c ON r.category_id = c.category_id ORDER BY r.resource_id DESC")->fetchAll();
$categories = $conn->query("SELECT * FROM Categories")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .table-container { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📚 Library Admin Panel</h2>
    <a href="home.php" class="btn btn-outline-secondary btn-sm">Go to Student View</a>
</div>

    <?php if(isset($msg)): ?>
        <div class="alert alert-success"><?= $msg ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="card mb-5">
        <div class="card-body p-4">
            <h5 class="mb-4 text-primary">Upload New Resource (PDF/Word)</h5>
            <form action="admin.php" method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Book Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Enter book title" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Author Name</label>
                        <input type="text" name="author" class="form-control" placeholder="Enter author name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['category_id'] ?>"><?= $cat['category_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Select File (PDF, DOCX)</label>
                        <input type="file" name="book_file" class="form-control" required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="add_resource" class="btn btn-primary px-4">Save to Library</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-container">
        <h5 class="mb-4 text-primary">Managed Resources</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                       
                        <th>Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>File</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($resources) > 0): ?>
                        <?php foreach ($resources as $res): ?>
                        <tr>
                           
                            <td class="fw-bold"><?= htmlspecialchars($res['title']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= $res['category_name'] ?></span></td>
                            <td><?= htmlspecialchars($res['author']) ?></td>
                            <td>
                                <?php if($res['file_url']): ?>
                                    <a href="uploads/<?= $res['file_url'] ?>" target="_blank" class="text-decoration-none">
                                        📄 View File
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">No file</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="delete.php?id=<?= $res['resource_id'] ?>" 
                                   class="btn btn-outline-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted">No books found in library.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>