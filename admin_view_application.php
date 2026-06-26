<?php
//session_start();
include 'connect.php';

// Check if an admin is logged in. This check assumes your admin login script sets a specific session variable, like 'admin_id'.
if (!isset($_SESSION['admin_id'])) {
    header("Location: loginform.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body { font-family: Arial, sans-serif; }
        .top-nav i {
            position: absolute;
            top: 15px;
            left: 20px;
            color:black;
        }
        .container { max-width: 900px; margin: 30px auto; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .resume-link { text-decoration: none; color: blue; }
    </style>
</head>
<body>
    <div class="top-nav">
    <a href="admindash.php" class="home-link"><i class="fa-solid fa-arrow-left"></i></a>
</div>
    <div class="container">
        <h2>Admin Dashboard: Job Applications</h2>
        
        <table>
            <thead>
                <tr>
                    <th>Application ID</th>
                    <th>Applicant Name</th>
                    <th>Job Title</th>
                    <th>Resume</th>
                    <th>Applied On</th>
                </tr>
            </thead>
            <tbody id="applications-table-body">
                </tbody>
        </table>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            function fetchApplications() {
                $.ajax({
                    url: 'fetch_application.php',
                    type: 'GET',
                    success: function(data) {
                        $('#applications-table-body').html(data);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("AJAX Error: " + textStatus + " - " + errorThrown);
                        $('#applications-table-body').html('<tr><td colspan="5" style="text-align: center; color: red;">Failed to load applications.</td></tr>');
                    }
                });
            }

            fetchApplications();
            setInterval(fetchApplications, 5000);
        });
    </script>
</body>
</html>