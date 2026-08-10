<?php
require_once 'config/db.php';

// Fetch all jobs from database
$sql = "SELECT * FROM jobs ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Database query failed: " . mysqli_error($conn));
}
?>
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

    <!-- Aarosh's Navigation Bar -->
    <div class="nav-bar">
        <div>
            <h1>Nepal Career Hub</h1>
            <span>For NEPAL</span>
        </div>
        <ul>
            <li><a href="index.php">Find jobs</a></li>
            <li><a href="#">Skill Hub</a></li>
            <li><a href="post_job.php" class="CTA">+ Post job</a></li>
        </ul>
    </div>

    <!-- Aarosh's Hero Banner & Filter Bar -->
    <div class="course-filtering">
        <div class="motive">
            <p>Bridging Education & Employment for Students in Nepal</p>
        </div>

        <div class="input-fields">
            <div>Field: BSc-CSIT</div>
            <div>Location: All nepal</div>
            <div>Type: internship</div>
            <button class="filter-jobs">Filter jobs</button>
        </div>
    </div>

    <!-- Aarosh's Featured Opportunities Section -->
    <div class="featured-opportunities">
        <h2 class="featured-heading">featured opportunities (Showing results)</h2>

        <!-- MySQL Data Loop using Aarosh's exact CSS class names -->
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="opportunities-card">
                <div class="details">
                    <p><?php echo $row['title']; ?></p>
                    <p class="language"><?php echo $row['company_name']; ?> | Location: <?php echo $row['location']; ?> | <?php echo $row['job_type']; ?></p>
                    <p class="path"><?php echo $row['description']; ?></p>
                    <p class="skills">SKILLS: <?php echo $row['skills']; ?></p>
                </div>
                <div class="interaction">
                    <span class="tag"><?php echo $row['field_of_study']; ?></span>
                    <button class="apply-now">Apply Now -></button>
                </div>
            </div>
        <?php endwhile; ?>

    </div>

    <!-- Aarosh's Footer -->
    <footer>
        <p>Nepal Career Hub - Connecting Students & Employers Across Nepal</p>
        <p>Built with HTML, CSS, JavaScript, PHP & MYSQL</p>
    </footer>

</body>
</html>

</body>
</html>