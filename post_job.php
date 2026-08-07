<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job - Nepal Career Hub</title>
    <!-- Link to Aarosh's style.css -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Aarosh's Header Bar -->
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

    <!-- Main Form Section -->
    <div style="max-width: 600px; margin: 40px auto; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); color: #333;">
        <h2 style="margin-bottom: 20px; color: #0e3b65;">Post a New Job Opportunity</h2>

        <form action="actions/post_job_action.php" method="POST">
            <div style="margin-bottom: 15px;">
                <label><strong>Job Title:</strong></label><br>
                <input type="text" name="title" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label><strong>Company Name:</strong></label><br>
                <input type="text" name="company_name" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label><strong>Field of Study:</strong></label><br>
                <select name="field_of_study" style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="CSIT">BSc CSIT / IT</option>
                    <option value="Civil">Civil Engineering</option>
                    <option value="BBA">BBA / Management</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label><strong>Location:</strong></label><br>
                <select name="location" style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="Kathmandu">Kathmandu</option>
                    <option value="Biratnagar">Biratnagar</option>
                    <option value="Pokhara">Pokhara</option>
                    <option value="Itahari">Itahari</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label><strong>Job Type:</strong></label><br>
                <input type="text" name="job_type" placeholder="e.g. Internship, Full-Time" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label><strong>Required Skills:</strong></label><br>
                <input type="text" name="skills" placeholder="e.g. PHP, MySQL, Git" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label><strong>Job Description:</strong></label><br>
                <textarea name="description" rows="4" required style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
            </div>

            <button type="submit" class="apply-now" style="width: 100%; padding: 12px; font-size: 1rem; cursor: pointer;">Publish Job Opportunity</button>
        </form>
    </div>

    <!-- Aarosh's Footer -->
    <footer>
        <p>Nepal Career Hub - Connecting Students & Employers Across Nepal</p>
    </footer>

</body>
</html>