<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $company = $_POST['company_name'];
    $field = $_POST['field_of_study'];
    $location = $_POST['location'];
    $job_type = $_POST['job_type'];
    $skills = $_POST['skills'];
    $desc = $_POST['description'];

    $sql = "INSERT INTO jobs (title, company_name, field_of_study, location, job_type, skills, description) 
            VALUES ('$title', '$company', '$field', '$location', '$job_type', '$skills', '$desc')";

    mysqli_query($conn, $sql);

    // Redirect to home page
    header("Location: ../index.php");
    exit();
}
?>