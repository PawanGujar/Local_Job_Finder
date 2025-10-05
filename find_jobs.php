<?php
include 'includes/header.php';
include 'includes/db.php';

$sql = "SELECT * FROM jobs ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<div class="container mt-5">
    <h2>Available Jobs</h2>
    <div class="row">
        <?php while ($job = $result->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($job['title']); ?></h5>
                        <p class="card-text"><?= htmlspecialchars(substr($job['description'], 0, 100)); ?>...</p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($job['location']); ?></p>
                        <p><strong>Budget:</strong> $<?= htmlspecialchars($job['budget']); ?></p>
                        <a href="job_details.php?job_id=<?= $job['job_id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
