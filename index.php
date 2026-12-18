```php
<?php require_once "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration Portal</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="topbar">
    <div class="brand">
        <div class="brand-icon">SR</div>
        <div>
            <h2>Student Portal</h2>
            <p>Registration System</p>
        </div>
    </div>
    <span class="portal-status">● Online Registration</span>
</header>

<section class="hero">
    <div class="hero-content">
        <span class="hero-tag">STUDENT ADMISSION PORTAL</span>
        <h1>Begin Your<br><span>Academic Journey.</span></h1>
        <p>Register your details to get started. Complete the form below with accurate personal and academic information.</p>

        <div class="hero-points">
            <span>✦ Simple Registration</span>
            <span>✦ Secure Information</span>
            <span>✦ Quick Submission</span>
        </div>
    </div>

    <div class="hero-visual">
        <div class="visual-circle">
            <div class="visual-card">
                <div class="visual-symbol">🎓</div>
                <h3>Your Future Starts Here</h3>
                <p>Learn. Grow. Achieve.</p>
                <div class="visual-line"></div>
                <div class="visual-mini">
                    <span>Student Registration</span>
                    <span class="visual-check">✓</span>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="container">

    <div class="form-heading">
        <div>
            <span class="section-tag">APPLICATION FORM</span>
            <h2>Student Registration</h2>
            <p>Enter your details in the sections below.</p>
        </div>
        <div class="required-note"><span>*</span> Required fields</div>
    </div>

    <form action="submit.php" method="POST"
          enctype="multipart/form-data" id="registrationForm">

        <!-- PERSONAL DETAILS -->

        <section class="form-section">

            <div class="section-heading">
                <div class="section-icon">01</div>
                <div>
                    <h3>Personal Information</h3>
                    <p>Tell us a little about yourself.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="field">
                    <label>First Name <span>*</span></label>
                    <input type="text" name="first_name" required
                           placeholder="Enter first name"
                           pattern="[A-Za-z ]{2,50}">
                </div>

                <div class="field">
                    <label>Last Name <span>*</span></label>
                    <input type="text" name="last_name" required
                           placeholder="Enter last name"
                           pattern="[A-Za-z ]{1,50}">
                </div>

                <div class="field">
                    <label>Date of Birth <span>*</span></label>
                    <input type="date" name="dob" required
                           max="<?= date('Y-m-d') ?>">
                </div>

                <div class="field">
                    <label>Gender <span>*</span></label>
                    <select name="gender" required>
                        <option value="">Select gender</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="field">
                    <label>Email Address <span>*</span></label>
                    <input type="email" name="email" required
                           placeholder="example@gmail.com">
                </div>

                <div class="field">
                    <label>Phone Number <span>*</span></label>
                    <input type="tel" name="phone" required
                           pattern="[0-9]{10}" maxlength="10"
                           placeholder="10 digit mobile number">
                </div>

            </div>

            <div class="field upload-field">
                <label>Student Photograph</label>
                <div class="upload-box">
                    <div class="upload-icon">↑</div>
                    <div>
                        <strong>Upload your photograph</strong>
                        <p>JPG, PNG or WEBP · Maximum 2 MB</p>
                    </div>
                    <input type="file" name="photo"
                           accept="image/jpeg,image/png,image/webp">
                </div>
            </div>

        </section>

        <!-- ADDRESS -->

        <section class="form-section">

            <div class="section-heading">
                <div class="section-icon">02</div>
                <div>
                    <h3>Address Information</h3>
                    <p>Provide your current residential address.</p>
                </div>
            </div>

            <div class="field">
                <label>Full Address <span>*</span></label>
                <textarea name="address" rows="3" required
                          placeholder="House number, street, area, city and PIN code"></textarea>
            </div>

        </section>

        <!-- ACADEMIC DETAILS -->

        <section class="form-section">

            <div class="section-heading">
                <div class="section-icon">03</div>
                <div>
                    <h3>Academic Information</h3>
                    <p>Provide your course and educational details.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="field">
                    <label>Course <span>*</span></label>
                    <select name="course" required>
                        <option value="">Select course</option>
                        <option>Computer Science Engineering</option>
                        <option>Information Science Engineering</option>
                        <option>Electronics and Communication Engineering</option>
                        <option>Mechanical Engineering</option>
                        <option>Civil Engineering</option>
                        <option>Electrical Engineering</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="field">
                    <label>USN</label>
                    <input type="text" name="usn"
                           placeholder="Enter your USN">
                </div>

                <div class="field">
                    <label>Previous Qualification <span>*</span></label>
                    <select name="qualification" required>
                        <option value="">Select qualification</option>
                        <option>PUC</option>
                        <option>Diploma</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="field">
                    <label>PUC / Diploma Percentage (%) <span>*</span></label>
                    <input type="number" name="percentage"
                           min="0" max="100" step="0.01" required
                           placeholder="e.g. 85.50">
                </div>

                <div class="field">
                    <label>Current CGPA</label>
                    <input type="number" name="cgpa"
                           min="0" max="10" step="0.01"
                           placeholder="e.g. 8.25">
                </div>

            </div>

        </section>

        <!-- CONFIRMATION -->

        <div class="terms">
            <input type="checkbox" id="agree" required>
            <label for="agree">
                I confirm that the information provided in this application is accurate and complete.
            </label>
        </div>

        <div class="form-actions">
            <button type="reset" class="reset-btn">
                Clear Form
            </button>

            <button type="submit" class="submit-btn">
                Submit Application <span>→</span>
            </button>
        </div>

        <p class="form-bottom-note">
            Please review your details before submitting the application.
        </p>

    </form>
</main>

<footer class="footer">
    <div class="footer-brand">Student Portal <span>© 2026</span></div>
    <p>Student Registration Management System</p>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>
```