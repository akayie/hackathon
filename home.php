<?php
require 'db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search !== '') {
    $sql = "SELECT r.*, c.category_name FROM Resources r 
            JOIN Categories c ON r.category_id = c.category_id 
            WHERE r.title LIKE ? OR r.author LIKE ? ORDER BY r.likes_count DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute(["%$search%", "%$search%"]);
    $resources = $stmt->fetchAll();
} else {
    $resources = $conn->query("SELECT r.*, c.category_name FROM Resources r 
                               JOIN Categories c ON r.category_id = c.category_id 
                               ORDER BY r.likes_count DESC, r.resource_id DESC")->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library - Manage Features</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
    <style>
        body { background-color: #f4f7f6; }
        .hero-section { background: #2c3e50; color: white; padding: 60px 0; }
        .book-card { 
            border: none; border-radius: 12px; transition: 0.3s; 
            background: #fff; height: 500px; display: flex; flex-direction: column; overflow: hidden; 
        }
        .book-card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.15); }
        .canvas-container { height: 320px; background: #ddd; display: flex; justify-content: center; align-items: center; }
        canvas { width: 100%; height: 100%; object-fit: cover; }
        .card-body { padding: 15px; flex-grow: 1; display: flex; flex-direction: column; }
        .book-info-bottom { margin-top: auto; }
        .like-btn { color: #e74c3c; text-decoration: none; font-weight: bold; transition: 0.2s; }
    </style>
</head>
<body>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="mb-4">📚 Digital Resource Library</h1>
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="d-flex gap-2">
                    <form action="home.php" method="GET" class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search books..." value="<?= htmlspecialchars($search) ?>">
                        <button class="btn btn-warning" type="submit">Search</button>
                    </form>

                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle text-nowrap" type="button" data-bs-toggle="dropdown">
                            ⚙️ Manage
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="admin.php">🔑 Admin Access (Upload)</a></li>
                            <li><a class="dropdown-item" href="add_user.php">👤 Add User (For Student)</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($resources as $res): ?>
        <div class="col">
            <div class="card book-card shadow-sm">
                <div class="canvas-container">
                    <?php if(strtolower(pathinfo($res['file_url'], PATHINFO_EXTENSION)) == 'pdf'): ?>
                        <canvas id="canvas-<?= $res['resource_id'] ?>" data-pdf="uploads/<?= $res['file_url'] ?>"></canvas>
                    <?php else: ?>
                        <span class="text-muted small">No Preview</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="book-info-bottom">
                        <h6 class="fw-bold text-dark mb-1 text-truncate"><?= htmlspecialchars($res['title']) ?></h6>
                        <p class="text-muted small mb-3 text-truncate">By: <?= htmlspecialchars($res['author']) ?></p>
                        <div class="d-flex justify-content-between align-items-center border-top pt-2">
                            <a href="uploads/<?= $res['file_url'] ?>" target="_blank" class="btn btn-sm btn-primary px-3 rounded-pill">Read</a>
                            <a href="javascript:void(0);" onclick="likeBook(<?= $res['resource_id'] ?>, this)" class="like-btn">
                                ❤️ <span class="like-count"><?= $res['likes_count'] ?></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // PDF Rendering
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';
    window.onload = function() {
        document.querySelectorAll('canvas[data-pdf]').forEach(canvas => {
            const url = canvas.getAttribute('data-pdf');
            const context = canvas.getContext('2d');
            pdfjsLib.getDocument(url).promise.then(pdf => pdf.getPage(1)).then(page => {
                const viewport = page.getViewport({ scale: 0.6 });
                canvas.height = viewport.height;
                canvas.width = viewport.width;
                page.render({ canvasContext: context, viewport: viewport });
            }).catch(err => console.log("Error Preview: ", err));
        });
    };

    // AJAX Like
    function likeBook(bookId, element) {
        fetch('like_book.php?id=' + bookId)
            .then(response => response.text())
            .then(newCount => {
                element.querySelector('.like-count').innerText = newCount;
                element.style.transform = "scale(1.3)";
                setTimeout(() => { element.style.transform = "scale(1)"; }, 200);
            });
    }
</script>
</body>
</html>