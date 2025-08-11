<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/mailer.php';

// Count total active subscribers
$totalSubs = $conn->query("SELECT COUNT(*) AS total FROM subscribers WHERE status=1")->fetch_assoc()['total'];

$statusMsg = '';
$sent = $failed = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $link = trim($_POST['link'] ?? '');

    $res = $conn->query("SELECT name,email FROM subscribers WHERE status=1");
    while ($row = $res->fetch_assoc()) {
        $unsubscribe = $BASE_URL . '/public/unsubscribe.php?email=' . urlencode($row['email']);
        
        $html = "<div style='font-family:Arial,sans-serif;'>
            <h2 style='color:#f5945c'>" . htmlspecialchars($title) . "</h2>
            <div>" . $content . "</div>";
        if ($image) $html .= "<img src='" . htmlspecialchars($image) . "' style='max-width:100%;border-radius:8px;margin-top:10px'>";
        if ($link) $html .= "<p style='margin-top:12px'><a href='" . htmlspecialchars($link) . "' style='display:inline-block;padding:10px 14px;border-radius:6px;background:#ff9f43;color:#fff;text-decoration:none'>Read More</a></p>";
        $html .= "<hr><p style='font-size:12px;color:#666'>If you wish to unsubscribe <a href='" . $unsubscribe . "'>click here</a></p></div>";

        $ok = sendMailHTML($row['email'], $row['name'], $title, $html);
        if ($ok) $sent++; else $failed++;
        usleep(150000);
    }
    $statusMsg = "<div class='alert alert-success'>Done. Sent: $sent, Failed: $failed</div>";
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard - Send Newsletter</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root {
    --brand1: #f5945c;
    --brand2: #fec76f;
    --brand3: #ffffff;
    --brand4: #ff9f43;
}
body {
    background-color: #f8f9fa;
}
.sidebar {
    width: 220px;
    background: var(--brand1);
    min-height: 100vh;
    padding: 1rem;
}
.sidebar a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 8px;
    border-radius: 6px;
}
.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}
.header {
    background: white;
    padding: 1rem;
    border-bottom: 1px solid #ddd;
}
.stat-card {
    background: white;
    border-radius: 10px;
    padding: 1rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-white mb-4">Admin</h4>
        <a href="send_newsletter.php">📨 Send Newsletter</a>
        <a href="#">👤 Subscribers</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1">
        <div class="header d-flex justify-content-between align-items-center">
            <h5 class="m-0">Dashboard</h5>
            <span>Logged in as <?= htmlspecialchars($_SESSION['admin_username'] ?? 'admin') ?></span>
        </div>

        <div class="container py-4">
            <!-- Stats Row -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="stat-card text-center">
                        <h6>Total Subscribers</h6>
                        <h3 style="color:var(--brand1)"><?= $totalSubs ?></h3>
                    </div>
                </div>
            </div>

            <?= $statusMsg ?>

            <!-- Newsletter Form -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Send Newsletter</h5>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label>Title</label>
                            <input name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>HTML Content</label>
                            <textarea name="content" rows="6" class="form-control" placeholder="Write HTML or plain text"></textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label>Image URL</label>
                                <input name="image" class="form-control" placeholder="https://...">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>CTA Link</label>
                                <input name="link" class="form-control" placeholder="https://...">
                            </div>
                        </div>
                        <button class="btn" style="background:var(--brand4);color:white;">Send to all subscribers</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
