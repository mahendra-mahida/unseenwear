<?php
session_start();
include("includes/config.php");

$fallback = isset($_SESSION['google_oauth_target']) ? $_SESSION['google_oauth_target'] : 'login.php';

if (!isset($_GET['state']) || !isset($_SESSION['google_oauth_state']) || !hash_equals($_SESSION['google_oauth_state'], $_GET['state'])) {
    $_SESSION['auth_notice'] = 'Google login verification failed. Please try again.';
    header('Location: ' . $fallback);
    exit();
}

unset($_SESSION['google_oauth_state']);

if (!isset($_GET['code'])) {
    $_SESSION['auth_notice'] = 'Google login was cancelled.';
    header('Location: ' . $fallback);
    exit();
}

if (GOOGLE_CLIENT_ID === '' || GOOGLE_CLIENT_SECRET === '' || GOOGLE_REDIRECT_URI === '') {
    $_SESSION['auth_notice'] = 'Google login is not configured yet.';
    header('Location: ' . $fallback);
    exit();
}

$tokenPayload = http_build_query([
    'code' => $_GET['code'],
    'client_id' => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'grant_type' => 'authorization_code'
]);

$ch = curl_init('https://oauth2.googleapis.com/token');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $tokenPayload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
$tokenResponse = curl_exec($ch);
$tokenError = curl_error($ch);
curl_close($ch);

if ($tokenResponse === false) {
    $_SESSION['auth_notice'] = 'Google token request failed: ' . $tokenError;
    header('Location: ' . $fallback);
    exit();
}

$tokenData = json_decode($tokenResponse, true);
if (!isset($tokenData['access_token'])) {
    $_SESSION['auth_notice'] = 'Unable to get Google access token.';
    header('Location: ' . $fallback);
    exit();
}

$ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $tokenData['access_token']]);
$userInfoResponse = curl_exec($ch);
$userInfoError = curl_error($ch);
curl_close($ch);

if ($userInfoResponse === false) {
    $_SESSION['auth_notice'] = 'Unable to fetch Google profile: ' . $userInfoError;
    header('Location: ' . $fallback);
    exit();
}

$userInfo = json_decode($userInfoResponse, true);
$googleEmail = isset($userInfo['email']) ? trim($userInfo['email']) : '';
$googleName = isset($userInfo['name']) ? trim($userInfo['name']) : 'Google User';

if ($googleEmail === '') {
    $_SESSION['auth_notice'] = 'Google account email not available.';
    header('Location: ' . $fallback);
    exit();
}

$safeEmail = mysqli_real_escape_string($conn, $googleEmail);
$existingQry = mysqli_query($conn, "SELECT id, username FROM users WHERE email='$safeEmail' LIMIT 1");
if ($existingQry && mysqli_num_rows($existingQry) === 1) {
    $user = mysqli_fetch_assoc($existingQry);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header('Location: index.php');
    exit();
}

$baseUsername = preg_replace('/[^a-zA-Z0-9_]+/', '', strtolower(str_replace(' ', '_', $googleName)));
if ($baseUsername === '') {
    $baseUsername = strstr($googleEmail, '@', true);
}
if ($baseUsername === '' || $baseUsername === false) {
    $baseUsername = 'google_user';
}

$username = $baseUsername;
$counter = 1;
while (true) {
    $safeUsername = mysqli_real_escape_string($conn, $username);
    $checkUsername = mysqli_query($conn, "SELECT id FROM users WHERE username='$safeUsername' LIMIT 1");
    if ($checkUsername && mysqli_num_rows($checkUsername) === 0) {
        break;
    }
    $counter++;
    $username = $baseUsername . $counter;
}

$safeUsername = mysqli_real_escape_string($conn, $username);
$placeholderPassword = mysqli_real_escape_string($conn, 'google_oauth_user');
$insert = mysqli_query($conn, "INSERT INTO users (username, email, password) VALUES ('$safeUsername', '$safeEmail', '$placeholderPassword')");

if (!$insert) {
    $_SESSION['auth_notice'] = 'Google signup failed. Please try normal signup.';
    header('Location: register.php');
    exit();
}

$newUserId = mysqli_insert_id($conn);
$_SESSION['user_id'] = $newUserId;
$_SESSION['username'] = $username;
header('Location: index.php');
exit();
