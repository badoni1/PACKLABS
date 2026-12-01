
<?php

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request method.");
}

// Receive form data
$company_name = trim($_POST["company_name"] ?? "");
$contact_person = trim($_POST["contact_person"] ?? "");
$email = trim($_POST["email"] ?? "");
$mobile = trim($_POST["mobile"] ?? "");
$gst = trim($_POST["gst"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

// Validate required fields
if (
    $company_name === "" ||
    $contact_person === "" ||
    $email === "" ||
    $mobile === "" ||
    $password === "" ||
    $confirm_password === ""
) {
    exit("Please complete all required fields.");
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Invalid email address.");
}

// Validate mobile number
if (!preg_match("/^[0-9]{10}$/", $mobile)) {
    exit("Mobile number must contain 10 digits.");
}

// Check password length
if (strlen($password) < 8) {
    exit("Password must contain at least 8 characters.");
}

// Check password match
if ($password !== $confirm_password) {
    exit("Passwords do not match.");
}

// Hash password before storage
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Temporary testing only: display received information
echo "<h2>PACKLABS Registration Successful</h2>";
echo "<p>Company: " . htmlspecialchars($company_name) . "</p>";
echo "<p>Contact Person: " . htmlspecialchars($contact_person) . "</p>";
echo "<p>Email: " . htmlspecialchars($email) . "</p>";
echo "<p>Mobile: " . htmlspecialchars($mobile) . "</p>";
echo "<p>GST: " . htmlspecialchars($gst) . "</p>";
echo "<p>Password securely hashed: Yes</p>";
echo "<p>MySQL database connection is pending.</p>";

?>
