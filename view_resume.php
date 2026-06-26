<?php
// view_resume.php

// Define the directory where your resumes are stored.
// This path needs to be absolute from the root of your file system.
// Example for XAMPP on Windows:
$resume_dir = 'C:/xampp/htdocs/job portal/resumes/'; 

// Get the file name from the URL query parameter
if (isset($_GET['file'])) {
    $file_name = $_GET['file'];
} else {
    die("File name not specified.");
}

// Sanitize the file name to prevent directory traversal attacks
$safe_file_name = basename($file_name);
$full_path = $resume_dir . $safe_file_name;

// Check if the file exists before trying to serve it
if (file_exists($full_path)) {
    // Set headers to force the browser to open the file in the browser
    header('Content-Type: application/pdf'); // Assumes all resumes are PDF
    header('Content-Disposition: inline; filename="' . $safe_file_name . '"');
    header('Content-Length: ' . filesize($full_path));

    // Output the file content
    readfile($full_path);
} else {
    // If the file does not exist, show a clear message
    http_response_code(404);
    die("File not found on the server.");
}

?>