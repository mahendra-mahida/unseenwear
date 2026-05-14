<?php

$hostname="localhost";
$username="root";
$pass="";
$database="unseenwear";
$conn=mysqli_connect($hostname,$username,$pass,$database) or exit("connection fail");

// Google OAuth (set via environment variables in production)
if (!defined('GOOGLE_CLIENT_ID')) {
	define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');
}

if (!defined('GOOGLE_CLIENT_SECRET')) {
	define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');
}

if (!defined('GOOGLE_REDIRECT_URI')) {
	$defaultRedirect = 'http://localhost/unseenwear/google-callback.php';
	define('GOOGLE_REDIRECT_URI', getenv('GOOGLE_REDIRECT_URI') ?: $defaultRedirect);
}

// Razorpay credentials (set using environment variables in production)
if (!defined('RAZORPAY_KEY_ID')) {
	define('RAZORPAY_KEY_ID', getenv('RAZORPAY_KEY_ID') ?: '');
}

if (!defined('RAZORPAY_KEY_SECRET')) {
	define('RAZORPAY_KEY_SECRET', getenv('RAZORPAY_KEY_SECRET') ?: '');
}

?>