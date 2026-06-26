<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Error reporting is on. If you see this, the code is running.<br>";

// This line will intentionally cause a fatal error
non_existent_function(); 
?>