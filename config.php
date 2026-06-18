<?php

$server = "localhost";
$username = "bluebird_user";
$password = "password";
$database = "bluebirdhotel";

$conn = mysqli_connect($server,$username,$password,$database);

if(!$conn){
    die("<script>alert('connection Failed.')</script>");
}
// else{
//     echo "<script>alert('connection successfully.')</script>";
// }

function sanitize_plain_text($value)
{
    $value = trim((string)$value);
    $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value);
    $value = str_replace(array('<', '>'), '', $value);
    return trim($value);
}

function sanitize_limited_text($value, $maxLength)
{
    $value = trim((string)$value);
    $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value);
    $value = str_replace(array('<', '>'), '', $value);
    return substr(trim($value), 0, $maxLength);
}

function sanitize_allowlisted_value($value, $allowedValues)
{
    $value = trim((string)$value);
    return in_array($value, $allowedValues, true) ? $value : '';
}

function sanitize_int_value($value)
{
    return (int)$value;
}

function sanitize_float_value($value)
{
    return (float)$value;
}

function sanitize_date_value($value)
{
    $value = trim((string)$value);
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : '';
}
?>
