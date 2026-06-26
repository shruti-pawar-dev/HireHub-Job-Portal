<?php
// CRITICAL FIX: Only start the session if one hasn't been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} 

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include the database connection file
include 'connect.php';

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Start a database transaction for atomicity
    $conn->begin_transaction();
    try {
        // Get and sanitize data
        $category_id = intval($_POST['category_id']);
        $job_title = trim($_POST['job_title']);
        $company_name = trim($_POST['company_name']);
        $location = trim($_POST['location']);
        $job_type = trim($_POST['job_type']);
        $salary_range = trim($_POST['salary_range']);
        $job_description = trim($_POST['job_description']);
        
        // Get and sanitize the number of vacancies
        $vacancies = intval($_POST['vacancies']);
        if ($vacancies < 1) {
            $vacancies = 1;
        }

        // Set job status manually (Database does NOT handle this automatically)
        $job_status = 'Active'; 
        
        // NOTE: $posted_date variable is removed and will be handled by the database CURRENT_TIMESTAMP default.


        // ----------------------------------------------------
        // 1. Insert the job into the jobs table (FIXED & SIMPLIFIED)
        // ----------------------------------------------------
        // Removed 'posted_date' from the column list, letting the database use its default CURRENT_TIMESTAMP.
        // We now insert 8 values: category_id, job_title, company_name, location, job_type, salary_range, job_description, vacancies, job_status
        $sql = "INSERT INTO jobs (category_id, job_title, company_name, location, job_type, salary_range, job_description, vacancies, job_status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }

        // We now bind 9 parameters: i s s s s s s i s
        $stmt->bind_param("issssssis", 
            $category_id, 
            $job_title, 
            $company_name, 
            $location, 
            $job_type, 
            $salary_range, 
            $job_description, 
            $vacancies,
            $job_status // Still needs to be explicitly set as 'Pending'
        );

        if (!$stmt->execute()) {
            throw new Exception("Execute job failed: " . $stmt->error);
        }
        $job_id = $conn->insert_id;
        $stmt->close();

        // ----------------------------------------------------
        // 2. Insert associated skills into jobskills table
        // ----------------------------------------------------
        $selected_skills = isset($_POST['skills']) ? $_POST['skills'] : [];

        if (!empty($selected_skills) && $job_id) {
            $sql_skills = "INSERT INTO jobskills (job_id, skill_id) VALUES (?, ?)";
            $stmt_skills = $conn->prepare($sql_skills);
            
            if (!$stmt_skills) {
                throw new Exception("Prepare skills failed: " . $conn->error);
            }

            foreach ($selected_skills as $skill_id) {
                $int_skill_id = intval($skill_id);
                $stmt_skills->bind_param("ii", $job_id, $int_skill_id);
                if (!$stmt_skills->execute()) {
                    throw new Exception("Execute skills failed: " . $stmt_skills->error);
                }
            }
            $stmt_skills->close();
        }

        // Commit the transaction if all operations were successful
        $conn->commit();

        // SUCCESS: Set the success message in the session
        $display_title = htmlspecialchars(substr($job_title, 0, 50));
        $_SESSION['success_message'] = "Success! The job **'{$display_title}'** for **{$company_name}** has been posted with **{$vacancies}** vacancies.";

    } catch (Exception $e) {
        // Rollback the transaction on any error
        $conn->rollback();
        // ERROR: Set the error message in the session
        $_SESSION['error_message'] = "Job posting failed. Please check your inputs and try again. Technical Details: " . $e->getMessage();
    }
    
    // Close the database connection
    $conn->close();

    // CRITICAL: Redirect back to the form page (PRG pattern)
    header("Location: postjobform.php");
    exit();
} else {
    // If accessed directly without POST data, redirect to the form
    header("Location: postjobform.php");
    exit();
}
