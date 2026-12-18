```php
<?php
require_once "db.php";
require_once "mail_config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

function clean($value) {
    return trim($value ?? "");
}

// Personal information
$firstName = clean($_POST["first_name"] ?? "");
$lastName = clean($_POST["last_name"] ?? "");
$name = $firstName . " " . $lastName;

$dob = clean($_POST["dob"] ?? "");
$gender = clean($_POST["gender"] ?? "");
$email = clean($_POST["email"] ?? "");
$phone = clean($_POST["phone"] ?? "");
$address = clean($_POST["address"] ?? "");

// Academic information
$qualification = clean($_POST["qualification"] ?? "");
$course = clean($_POST["course"] ?? "");
$usn = clean($_POST["usn"] ?? "");
$percentage = clean($_POST["percentage"] ?? "");
$cgpa = clean($_POST["cgpa"] ?? "");

// Validation
$allowedCourses = [
    "Computer Science Engineering",
    "Information Science Engineering",
    "Electronics and Communication Engineering",
    "Mechanical Engineering",
    "Civil Engineering",
    "Electrical Engineering",
    "Other"
];

$allowedQualifications = ["PUC", "Diploma", "Other"];

if (
    strlen($firstName) < 2 ||
    strlen($lastName) < 1 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10}$/', $phone) ||
    !in_array($gender, ["Male", "Female", "Other"], true) ||
    !in_array($qualification, $allowedQualifications, true) ||
    !in_array($course, $allowedCourses, true) ||
    !$dob || $dob > date("Y-m-d") ||
    !$address ||
    $percentage === "" ||
    !is_numeric($percentage) ||
    $percentage < 0 || $percentage > 100 ||
    ($cgpa !== "" &&
        (!is_numeric($cgpa) || $cgpa < 0 || $cgpa > 10))
) {
    die("Invalid registration details. <a href='index.php'>Go back</a>");
}

// Photograph upload
$photoName = "";
$photoPath = "";

if (
    isset($_FILES["photo"]) &&
    $_FILES["photo"]["error"] !== UPLOAD_ERR_NO_FILE
) {
    if (
        $_FILES["photo"]["error"] !== UPLOAD_ERR_OK ||
        $_FILES["photo"]["size"] > 2 * 1024 * 1024
    ) {
        die("Invalid or oversized photograph.");
    }

    $tmp = $_FILES["photo"]["tmp_name"];
    $mime = mime_content_type($tmp);

    $allowed = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    if (!isset($allowed[$mime]) || getimagesize($tmp) === false) {
        die("Only JPG, PNG and WEBP photographs are allowed.");
    }

    if (!is_dir("uploads")) {
        mkdir("uploads", 0755, true);
    }

    $photoName = bin2hex(random_bytes(16)) . "." . $allowed[$mime];
    $photoPath = __DIR__ . "/uploads/" . $photoName;

    if (!move_uploaded_file($tmp, $photoPath)) {
        die("Photograph upload failed.");
    }
}

// Insert into database
$stmt = $conn->prepare(
    "INSERT INTO students
    (full_name, dob, gender, email, phone, address,
     qualification, course, photo, usn, percentage, cgpa)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssssssssssss",
    $name,
    $dob,
    $gender,
    $email,
    $phone,
    $address,
    $qualification,
    $course,
    $photoName,
    $usn,
    $percentage,
    $cgpa
);

if (!$stmt->execute()) {
    if ($photoPath && file_exists($photoPath)) {
        unlink($photoPath);
    }

    die("Registration failed. Please try again.");
}

$id = $conn->insert_id;

// Registration number
$registrationNo = "STU" . date("Y") .
                  str_pad($id, 5, "0", STR_PAD_LEFT);

$update = $conn->prepare(
    "UPDATE students SET registration_no=? WHERE id=?"
);

$update->bind_param("si", $registrationNo, $id);
$update->execute();

// Send Gmail notification
try {
    $mail = createMailer();

    $safe = function($value) {
        return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
    };

    // Prepare CGPA before inserting into HTML
    $cgpaDisplay = $cgpa !== ""
        ? $safe($cgpa)
        : "Not provided";

    $usnDisplay = $usn !== ""
        ? $safe($usn)
        : "Not provided";

    $mail->Subject = "New Student Registration - " . $registrationNo;

    $mail->isHTML(true);

    $mail->Body = "
    <html>
    <body style='font-family:Arial;background:#f4f6fa;padding:20px;'>
    <div style='max-width:650px;margin:auto;background:white;
                padding:30px;border-radius:12px;'>

        <h2 style='color:#2563eb;'>New Student Registration</h2>

        <p><strong>Registration Number:</strong>
        {$safe($registrationNo)}</p>

        <hr>

        <h3>Personal Information</h3>

        <p><strong>First Name:</strong> {$safe($firstName)}</p>
        <p><strong>Last Name:</strong> {$safe($lastName)}</p>
        <p><strong>Date of Birth:</strong> {$safe($dob)}</p>
        <p><strong>Gender:</strong> {$safe($gender)}</p>
        <p><strong>Email:</strong> {$safe($email)}</p>
        <p><strong>Phone:</strong> {$safe($phone)}</p>

        <h3>Address Information</h3>
        <p>{$safe($address)}</p>

        <h3>Academic Information</h3>

        <p><strong>Course:</strong> {$safe($course)}</p>
        <p><strong>USN:</strong> {$usnDisplay}</p>
        <p><strong>Qualification:</strong> {$safe($qualification)}</p>
        <p><strong>PUC / Diploma Percentage:</strong>
        {$safe($percentage)}%</p>
        <p><strong>Current CGPA:</strong> {$cgpaDisplay}</p>

        <hr>

        <p style='color:green;'>
        Student registration completed successfully.
        </p>

    </div>
    </body>
    </html>
    ";

    $mail->AltBody =
        "New Student Registration\n\n" .
        "Registration Number: $registrationNo\n" .
        "First Name: $firstName\n" .
        "Last Name: $lastName\n" .
        "DOB: $dob\n" .
        "Gender: $gender\n" .
        "Email: $email\n" .
        "Phone: $phone\n" .
        "Address: $address\n" .
        "Course: $course\n" .
        "USN: $usn\n" .
        "Qualification: $qualification\n" .
        "Percentage: $percentage\n" .
        "CGPA: $cgpa";

    // Attach student photograph
    if ($photoPath && file_exists($photoPath)) {
        $mail->addAttachment(
            $photoPath,
            "Student_Photo." .
            pathinfo($photoPath, PATHINFO_EXTENSION)
        );
    }

    $mail->send();

    $_SESSION["registered_id"] = $id;

    header("Location: success.php");
    exit;

} catch (Exception $e) {

    error_log("Registration email failed: " . $e->getMessage());

    die(
        "Registration saved, but email notification failed. " .
        "Registration number: " .
        htmlspecialchars($registrationNo, ENT_QUOTES, "UTF-8")
    );
}
?>
```