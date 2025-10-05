<?php include 'includes/header.php'; ?>
<div class="container mt-5">
    <h2>Contact Us</h2>
    <form>
        <div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Message</label>
            <textarea class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Send Message</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
