<?php
session_start();
// Anti-clickjacking headers
header("X-Frame-Options: SAMEORIGIN");
header("Content-Security-Policy: frame-ancestors 'self'");
header("Location: landing.php");
exit;
