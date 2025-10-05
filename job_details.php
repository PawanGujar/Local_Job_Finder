<?php
include 'includes/header.php';
include 'includes/db.php';

if (isset($_GET['job_id'])) {
    $job_id = intval($_GET['job_id']);
    $sql = "SELECT jobs.*, users.name AS posted_by 
            FROM jobs 
            JOIN users ON jobs.user_id = users.user_id 
            WHERE job_id = $job_id";
    $result = $conn->query($sql);
    $job = $result->fetch_assoc();
} else {
    echo "<div class='alert alert-danger'>Invalid Job ID</div>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = 2; // Assume logged-in user ID is 2 (update this with session)
    $sql_apply = "INSERT INTO applications (job_id, user_id) VALUES ($job_id, $user_id)";
    if ($conn->query($sql_apply)) {
        echo "<div class='alert alert-success'>Application submitted successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>
<div class="container mt-5">
    <h2><?= htmlspecialchars($job['title']); ?></h2>
    <p><strong>Description:</strong> <?= htmlspecialchars($job['description']); ?></p>
    <p><strong>Location:</strong> <?= htmlspecialchars($job['location']); ?></p>
    <p><strong>Budget:</strong> $<?= htmlspecialchars($job['budget']); ?></p>
    <p><strong>Deadline:</strong> <?= htmlspecialchars($job['deadline']); ?></p>
    <p><strong>Posted By:</strong> <?= htmlspecialchars($job['posted_by']); ?></p>

    <form method="POST">
        <button type="submit" class="btn btn-primary">Apply for this Job</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
