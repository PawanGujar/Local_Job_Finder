<?php
include 'includes/header.php';
include 'includes/db.php';

session_start();
if (!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    header("Location: login.php");
    exit;
}

// Page-specific code below


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $budget = $_POST['budget'];
    $deadline = $_POST['deadline'];
    $user_id = 1; // Assuming logged-in user ID is 1 (update this later with session)

    $sql = "INSERT INTO jobs (title, description, location, budget, deadline, user_id) 
            VALUES ('$title', '$description', '$location', '$budget', '$deadline', $user_id)";
    if ($conn->query($sql)) {
        echo "<div class='alert alert-success'>Job posted successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>
<div class="container mt-5">
    <h2>Post a Job</h2>
    <form method="POST">
        <div class="form-group">
            <label>Job Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Budget</label>
            <input type="number" name="budget" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Deadline</label>
            <input type="date" name="deadline" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Post Job</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
