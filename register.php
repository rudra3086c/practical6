<?php
// Get submitted form data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';

// Simple validation
if ($name && $email && $phone) {
    // File to store data
    $file = "registrations.csv";

    // Format: Name,Email,Phone
    $entry = "$name,$email,$phone\n";

    // Save to file (append mode)
    file_put_contents($file, $entry, FILE_APPEND);

    // Confirmation message
    echo "<h2>✅ Registration Successful!</h2>";
    echo "<p>Thank you, <strong>$name</strong>. Your details have been saved.</p>";
    echo "<a href='register.html'>Go Back</a>";
} else {
    echo "<h2>❌ Error: Please fill all fields.</h2>";
    echo "<a href='register.html'>Go Back</a>";
}
?>
