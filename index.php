<?php

require "./Assets/Connection.php";

/* FETCH LATEST NOTICES */

$notice_q = mysqli_query($conn, "
    SELECT *
    FROM notice_master
    ORDER BY CREATED_DATE DESC
    LIMIT 6
");

/* CONTACT FORM */

if (isset($_POST['send_contact'])) {

    mysqli_query($conn, "
        INSERT INTO contact_master
        (C_NAME,C_REASON,C_CONTACT,CREATED_DATE)
        VALUES(
            '{$_POST['name']}',
            '{$_POST['message']}',
            '{$_POST['contact']}',
            CURDATE()
        )
    ");

    echo "
    <script>
    alert('Message Sent Successfully');
    </script>
    ";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        College Management System
    </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
        rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f1f5f9;
            overflow-x: hidden;
            width: 100%;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            background: #0f172a;
            padding: 14px 0;
        }

        .navbar-brand {
            font-size: clamp(20px, 3vw, 28px);
            font-weight: 600;
            color: #fff !important;
        }

        .nav-btn {
            text-decoration: none;
            background: #2563eb;
            color: #fff;
            padding: 10px 24px;
            border-radius: 10px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .nav-btn:hover {
            background: #1d4ed8;
            color: #fff;
        }

        /* ================= HERO ================= */

        .hero {
            position: relative;
            min-height: 92vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            text-align: center;
            color: #fff;
            padding: 40px 15px;
        }

        .hero-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.72);
            z-index: -1;
        }

        .hero-content {
            width: 100%;
            max-width: 950px;
            margin: auto;
        }

        .hero h1 {
            font-size: clamp(34px, 7vw, 65px);
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            max-width: 800px;
            margin: auto;
            font-size: clamp(15px, 2vw, 18px);
            color: #d1d5db;
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .hero-btn {
            text-decoration: none;
            background: #2563eb;
            color: #fff;
            padding: 14px 35px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }

        .hero-btn:hover {
            background: #1d4ed8;
            color: #fff;
        }

        /* ================= COMMON ================= */

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-weight: 700;
            font-size: clamp(28px, 5vw, 40px);
            color: #0f172a;
        }

        /* ================= CARDS ================= */

        .feature-card,
        .role-card {
            background: #fff;
            border-radius: 20px;
            padding: 30px 22px;
            text-align: center;
            transition: 0.3s;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .feature-card:hover,
        .role-card:hover {
            transform: translateY(-8px);
        }

        .feature-card i,
        .role-card i {
            font-size: 50px;
            color: #2563eb;
            margin-bottom: 20px;
        }

        .feature-card h5,
        .role-card h5 {
            font-weight: 600;
            margin-bottom: 15px;
            color: #0f172a;
        }

        .feature-card p {
            color: #475569;
            line-height: 1.7;
        }

        /* ================= ANNOUNCEMENT BUTTONS ================= */

        .feature-card .btn {
            margin: 5px;
        }

        /* ================= ADMISSION ================= */

        .admission-section {
            background: #0f172a;
            color: #fff;
        }

        /* ================= CONTACT ================= */

        .contact-box {
            background: #fff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .form-control {
            height: 52px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            box-shadow: none !important;
        }

        textarea.form-control {
            height: auto;
            resize: none;
        }

        .form-control:focus {
            border-color: #2563eb;
        }

        /* ================= FOOTER ================= */

        footer {
            background: #0f172a;
            color: #d1d5db;
            text-align: center;
            padding: 22px 15px;
            margin-top: 70px;
            line-height: 1.8;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width:992px) {

            .hero {
                min-height: 85vh;
            }

            .feature-card,
            .role-card {
                padding: 25px 18px;
            }
        }

        @media(max-width:768px) {

            .navbar .container {
                gap: 15px;
            }

            .hero {
                padding: 80px 15px;
            }

            .hero p {
                line-height: 1.7;
            }

            .contact-box {
                padding: 25px;
            }

            .feature-card i,
            .role-card i {
                font-size: 42px;
            }
        }

        @media(max-width:576px) {

            .hero {
                min-height: 80vh;
            }

            .hero-btn {
                width: 100%;
                max-width: 260px;
            }

            .nav-btn {
                padding: 9px 18px;
                font-size: 14px;
            }

            .contact-box {
                padding: 20px;
            }

            footer {
                font-size: 14px;
            }
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand"
                href="#">

                <i class="bi bi-mortarboard-fill"></i>

                CMS Portal

            </a>

            <a href="Login.php"
                class="nav-btn">

                <i class="bi bi-box-arrow-in-right"></i>

                Login

            </a>

        </div>

    </nav>

    <!-- HERO -->

    <section class="hero">

        <video autoplay muted loop playsinline class="hero-video">

            <source src="./Assets/video.mp4" type="video/mp4">

        </video>

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <h1>
                College Management System
            </h1>

            <p>
                A smart and modern digital solution
                for managing students, faculty,
                attendance, marksheets, fees,
                library and administration.
            </p>

            <a href="Login.php"
                class="hero-btn">

                Get Started

            </a>

        </div>

    </section>

    <!-- Demo MODAL -->

    <div class="modal fade" id="demoModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content rounded-4 border-0 shadow-lg">

                <div class="modal-header">

                    <h4 class="modal-title text-danger">
                        🔒 Demo Version
                    </h4>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <p>

                        Welcome to the
                        <b>College Management System</b>.

                    </p>

                    <p>

                        For security reasons,
                        only the <b>Home Page</b>
                        and <b>Login Page</b>
                        are publicly accessible.

                    </p>

                    <p>
                        To explore the complete project,
                        you can view the
                        <b>Project Documentation</b>
                        containing dashboard screenshots,
                        features, and project workflow.
                    </p>

                </div>

                <div class="text-center py-2">

                    <small class="text-muted">

                        ❤️ Made with Love by <strong>Vishv Patel</strong>

                    </small>

                </div>

                <div class="modal-footer d-flex justify-content-center">

                    <a href="Assets/College_Management_System_Documentation.pdf"
                        target="_blank"
                        class="btn btn-primary">

                        📖 View Documentation

                    </a>

                    <button type="button"
                        class="btn btn-success"
                        data-bs-dismiss="modal">

                        Continue

                    </button>

                </div>

            </div>

        </div>

    </div>

    <script>
        window.onload = function() {

            var myModal = new bootstrap.Modal(document.getElementById('demoModal'));

            myModal.show();

        }
    </script>


    <!-- FEATURES -->

    <section class="container py-5">

        <div class="section-title">

            <h2>
                System Features
            </h2>

        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">

                <div class="feature-card">

                    <i class="bi bi-people-fill"></i>

                    <h5>
                        Student Management
                    </h5>

                    <p>
                        Manage student details,
                        attendance, fees,
                        results and records.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-person-video3"></i>

                    <h5>
                        Faculty Management
                    </h5>

                    <p>
                        Faculty can manage attendance,
                        marksheets and student progress.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-book-half"></i>

                    <h5>
                        Library System
                    </h5>

                    <p>
                        Manage books,
                        issue-return system
                        and library records.
                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- ANNOUNCEMENTS -->

    <section class="container py-5">

        <div class="section-title">

            <h2>
                Latest Announcements
            </h2>

        </div>

        <div class="row g-4">

            <?php
            while ($n = mysqli_fetch_assoc($notice_q)) {
            ?>

                <div class="col-lg-4 col-md-6">

                    <div class="feature-card">

                        <i class="bi bi-pin-angle-fill"></i>

                        <h5>

                            <?= $n['NOTICE_TITLE'] ?>

                        </h5>

                        <p style="min-height:20px;">

                            <?= $n['NOTICE_DESC'] ?>

                        </p>

                        <?php
                        if (!empty($n['NOTICE_LINK'])) {
                        ?>

                            <a href="<?= $n['NOTICE_LINK'] ?>"
                                target="_blank"
                                class="btn btn-primary">

                                Visit Link

                            </a>

                        <?php } ?>

                        <?php
                        if (!empty($n['NOTICE_FILE'])) {
                        ?>

                            <a href="<?= $n['NOTICE_FILE'] ?>"
                                target="_blank"
                                class="btn btn-success ">

                                View File

                            </a>

                        <?php } ?>

                    </div>

                </div>

            <?php } ?>

        </div>

    </section>


    <!-- USER PORTALS -->

    <section class="container py-5">

        <div class="section-title">

            <h2>
                User Portals
            </h2>

        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="role-card">

                    <i class="bi bi-person-workspace"></i>

                    <h5>
                        Librarian
                    </h5>

                </div>

            </div>


            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="role-card">

                    <i class="bi bi-person-workspace"></i>

                    <h5>
                        Principal
                    </h5>

                </div>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="role-card">

                    <i class="bi bi-person-badge-fill"></i>

                    <h5>
                        Faculty
                    </h5>

                </div>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="role-card">

                    <i class="bi bi-person-lines-fill"></i>

                    <h5>
                        Clerk
                    </h5>

                </div>

            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="role-card">

                    <i class="bi bi-mortarboard-fill"></i>

                    <h5>
                        Student
                    </h5>

                </div>

            </div>

        </div>

    </section>

    <!-- CONTACT -->

    <section class="container py-5">

        <div class="section-title">

            <h2>
                Contact Us
            </h2>

        </div>

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="contact-box">

                    <form method="post">

                        <div class="mb-3">

                            <input type="text"
                                name="name"
                                class="form-control"
                                placeholder="Your Name"
                                required>

                        </div>

                        <div class="mb-3">

                            <input type="text"
                                name="contact"
                                class="form-control"
                                placeholder="Contact Number"
                                required>

                        </div>

                        <div class="mb-3">

                            <textarea
                                name="message"
                                class="form-control"
                                rows="5"
                                placeholder="Your Message"
                                required></textarea>

                        </div>

                        <button
                            name="send_contact"
                            class="btn btn-primary px-4">

                            <i class="bi bi-send-fill"></i>

                            Send Message

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>

    <!-- FOOTER -->

    <footer>

        © 2026 College Management System |
        Developed Vishv Patel

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>