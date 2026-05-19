<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joschka Atabelo - Web Resume</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="resume-container">
    <header class="header-section">
        <div class="profile-pic-box">
            <div class="avatar">
                <img src="profile.jpg" alt="Profile Picture">
            </div>
        </div>
        <div class="personal-info-box">
            <?php require 'personal_info.php'; ?>
        </div>
    </header>

    <div class="row-section">
        <div class="section-title">Career Objective</div>
        <div class="content"><?php include 'objective.php'; ?></div>
    </div>

    <div class="row-section">
        <div class="section-title">Educational Attainment page</div>
        <div class="content"><?php include 'education.php'; ?></div>
    </div>

    <div class="row-section">
        <div class="section-title">Skills page</div>
        <div class="content"><?php include 'skills.php'; ?></div>
    </div>

    <div class="row-section">
        <div class="section-title">Affiliation page</div>
        <div class="content"><?php include 'affiliation.php'; ?></div>
    </div>

    <div class="row-section">
        <div class="section-title">Work Experience Page</div>
        <div class="content"><?php include 'experience.php'; ?></div>
    </div>
</div>

</body>
</html>