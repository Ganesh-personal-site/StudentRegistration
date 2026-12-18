```php
<?php
require_once "db.php";

if (!isset($_SESSION["registered_id"])) {
    header("Location: index.php");
    exit;
}

$id = $_SESSION["registered_id"];

$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();

unset($_SESSION["registered_id"]);

if (!$student) {
    die("Registration record not found.");
}

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

function displayValue($value) {
    return ($value !== null && $value !== "")
        ? e($value)
        : "Not provided";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registration Successful</title>

<link rel="stylesheet" href="css/style.css">

<style>

/* SUCCESS PAGE */

body {
    background: #f1f5f9 !important;
    color: #1e293b !important;
    font-family: Arial, sans-serif !important;
    margin: 0;
    padding: 30px 15px;
}

.success-card {
    max-width: 750px;
    margin: 20px auto;
    padding: 35px;
    background: #ffffff !important;
    color: #1e293b !important;
    border-radius: 14px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
}

.success-icon {
    width: 55px;
    height: 55px;
    background: #dcfce7;
    color: #15803d !important;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 15px;
}

.success-card h1 {
    color: #15803d !important;
    font-size: 27px;
    margin-bottom: 8px;
}

.success-card p {
    color: #334155 !important;
    line-height: 1.5;
}

.registration-number {
    background: #eff6ff !important;
    border: 1px solid #bfdbfe;
    padding: 13px;
    border-radius: 8px;
    margin: 20px 0;
    color: #1e40af !important;
}

.success-card h3 {
    color: #1e293b !important;
    border-bottom: 2px solid #2563eb;
    padding-bottom: 10px;
    margin-top: 25px;
}

/* PHOTO */

.student-photo {
    width: 100px !important;
    height: 120px !important;
    max-width: 100px !important;
    max-height: 120px !important;
    object-fit: cover !important;
    display: block !important;
    border-radius: 8px !important;
    border: 2px solid #cbd5e1 !important;
    margin: 15px 0 20px !important;
}

/* DETAILS */

.details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 25px;
}

.detail-item {
    padding: 11px 5px;
    border-bottom: 1px solid #e2e8f0;
    color: #1e293b !important;
    font-size: 14px;
    overflow-wrap: anywhere;
}

.detail-item strong {
    display: block;
    color: #475569 !important;
    font-size: 12px;
    margin-bottom: 5px;
}

.action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    align-items: center;
}

.home-link {
    color: #2563eb !important;
    text-decoration: none;
    font-weight: bold;
}

/* PRINT SETTINGS */

@media print {

    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    html, body {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: white !important;
        color: #000000 !important;
        font-family: Arial, sans-serif !important;
        font-size: 11pt !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .success-card {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
        background: white !important;
        color: #000000 !important;
    }

    .success-icon,
    .action-buttons {
        display: none !important;
    }

    .success-card h1 {
        color: #000000 !important;
        font-size: 20pt !important;
        margin: 0 0 5px !important;
    }

    .success-card h3 {
        color: #000000 !important;
        font-size: 13pt !important;
        margin-top: 15px !important;
        margin-bottom: 8px !important;
        border-bottom: 1px solid #444 !important;
    }

    .success-card p {
        color: #000000 !important;
        margin: 5px 0 !important;
    }

    .registration-number {
        background: white !important;
        border: 1px solid #777 !important;
        color: #000000 !important;
        padding: 9px !important;
        margin: 12px 0 !important;
    }

    .student-photo {
        width: 85px !important;
        height: 105px !important;
        max-width: 85px !important;
        max-height: 105px !important;
        object-fit: cover !important;
        border: 1px solid #555 !important;
        border-radius: 4px !important;
        margin: 10px 0 12px !important;
        page-break-inside: avoid !important;
    }

    .details-grid {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 0 20px !important;
    }

    .detail-item {
        color: #000000 !important;
        border-bottom: 1px solid #cccccc !important;
        padding: 8px 4px !important;
        font-size: 10pt !important;
        break-inside: avoid !important;
    }

    .detail-item strong {
        color: #000000 !important;
        font-size: 9pt !important;
    }

    * {
        box-shadow: none !important;
        text-shadow: none !important;
    }

}

</style>
</head>

<body>

<div class="success-card">

    <div class="success-icon">✓</div>

    <h1>Registration Successful!</h1>

    <p>Your registration has been submitted successfully.</p>

    <div class="registration-number">
        Registration ID:
        <strong><?= e($student["registration_no"]) ?></strong>
    </div>

    <h3>Student Photograph</h3>

    <?php if (!empty($student["photo"])): ?>

        <img
            class="student-photo"
            src="uploads/<?= e($student["photo"]) ?>"
            alt="Student Photograph"
        >

    <?php else: ?>

        <p>Photograph not uploaded.</p>

    <?php endif; ?>


    <h3>Personal Information</h3>

    <div class="details-grid">

        <div class="detail-item">
            <strong>Full Name</strong>
            <?= displayValue($student["full_name"]) ?>
        </div>

        <div class="detail-item">
            <strong>Date of Birth</strong>
            <?= displayValue($student["dob"]) ?>
        </div>

        <div class="detail-item">
            <strong>Gender</strong>
            <?= displayValue($student["gender"]) ?>
        </div>

        <div class="detail-item">
            <strong>Email Address</strong>
            <?= displayValue($student["email"]) ?>
        </div>

        <div class="detail-item">
            <strong>Phone Number</strong>
            <?= displayValue($student["phone"]) ?>
        </div>

        <div class="detail-item">
            <strong>Address</strong>
            <?= displayValue($student["address"]) ?>
        </div>

    </div>


    <h3>Academic Information</h3>

    <div class="details-grid">

        <div class="detail-item">
            <strong>USN</strong>
            <?= displayValue($student["usn"]) ?>
        </div>

        <div class="detail-item">
            <strong>Course</strong>
            <?= displayValue($student["course"]) ?>
        </div>

        <div class="detail-item">
            <strong>Qualification</strong>
            <?= displayValue($student["qualification"]) ?>
        </div>

        <div class="detail-item">
            <strong>PUC / Diploma Percentage</strong>
            <?= displayValue($student["percentage"]) ?>%
        </div>

        <div class="detail-item">
            <strong>Current CGPA</strong>
            <?= displayValue($student["cgpa"]) ?>
        </div>

    </div>


    <div class="action-buttons">

        <button
            onclick="window.print()"
            class="submit-btn">
            Print Registration
        </button>

        <a href="index.php" class="home-link">
            Back to Home
        </a>

    </div>

</div>

</body>
</html>
```