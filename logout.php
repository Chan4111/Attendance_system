<?php
session_start();
session_unset(); // Saare session variables delete karein
session_destroy(); // Session ko puri tarah khatam karein

// Redirect to login page
header("Location: index.php");
exit;
