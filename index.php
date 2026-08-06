<?php
require_once 'config/db.php';

// Fetch all jobs from database
$sql = "SELECT * FROM jobs ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nepal Career Hub</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>Nepal Career Hub</h1>
        <nav>
            <a href="index.php">Find Jobs</a>
            <a href="post_job.php">+ Post a Job</a>
        </nav>
    </header>

    <main style="padding: 20px; max-width: 900px; margin: 0 auto;">
        <h2>Available Opportunities</h2>
        <!-- Loop through jobs -->
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                <h3><?php echo $row['title']; ?></h3>
                <p><strong>Company:</strong> <?php echo $row['company_name']; ?> | <strong>Location:</strong> <?php echo $row['location']; ?></p>
                <p><?php echo $row['description']; ?></p>
            </div>
        <?php endwhile; ?>
    </main>

</body>
</html>