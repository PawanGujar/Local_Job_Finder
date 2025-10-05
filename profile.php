<?php
include 'includes/header.php';
include 'includes/db.php';

session_start();
if (!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    header("Location: login.php");
    exit;
}

$user_id = 1; // Assume logged-in user ID is 1 (update this with session)
$sql_user = "SELECT * FROM users WHERE user_id = $user_id";
$user = $conn->query($sql_user)->fetch_assoc();

$sql_jobs = "SELECT * FROM jobs WHERE user_id = $user_id";
$jobs = $conn->query($sql_jobs);
?>
<div class="container mt-5">
    <h2>My Profile</h2>
    <p><strong>Name:</strong> <?= htmlspecialchars($user['name']); ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
    <p><strong>User Type:</strong> <?= htmlspecialchars($user['user_type']); ?></p>

    <h3>My Jobs</h3>
    <?php if ($jobs->num_rows > 0): ?>
        <ul>
            <?php while ($job = $jobs->fetch_assoc()): ?>
                <li><?= htmlspecialchars($job['title']); ?> - $<?= htmlspecialchars($job['budget']); ?></li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>You have not posted any jobs yet.</p>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
