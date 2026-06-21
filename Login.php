<?php

session_start();

require "./Assets/Connection.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['btnSubmit'])) {

    $txtemail = mysqli_real_escape_string($conn, $_POST['txtemail']);
    $txtrole  = $_POST['txtrole'];
    $txtpass  = $_POST['txtpassword'];

    switch ($txtrole) {

        case "Principal":

            $query = "SELECT * FROM principal WHERE p_email='$txtemail'";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) == 1) {

                $rs = mysqli_fetch_assoc($result);

                if (isset($rs['p_password']) && password_verify($txtpass, $rs['p_password'])) {

                    $_SESSION['p_id'] = $rs['P_ID'];
                    header("Location: Principal_Dashboard.php");
                    exit;
                }
            }
            break;

        case "Student":

            $query = "SELECT * FROM student WHERE s_email='$txtemail'";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) == 1) {

                $rs = mysqli_fetch_assoc($result);

                if (isset($rs['S_PASSWORD']) && password_verify($txtpass, $rs['S_PASSWORD'])) {

                    $_SESSION['s_id'] = $rs['S_ID'];
                    header("Location: Student_Dashboard.php");
                    exit;
                }
            }
            break;

        case "Clerk":

            $query = "SELECT * FROM clerk WHERE c_email='$txtemail'";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) == 1) {

                $rs = mysqli_fetch_assoc($result);

                if (isset($rs['c_password']) && password_verify($txtpass, $rs['c_password'])) {

                    $_SESSION['c_id'] = $rs['C_ID'];
                    header("Location: Clerk_Dashboard.php");
                    exit;
                }
            }
            break;

        case "Faculty":

            $query = "SELECT * FROM faculty WHERE f_email='$txtemail'";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) == 1) {

                $rs = mysqli_fetch_assoc($result);

                if (isset($rs['F_PASSWORD']) && password_verify($txtpass, $rs['F_PASSWORD'])) {

                    $_SESSION['f_id'] = $rs['F_ID'];
                    header("Location: Faculty_Dashboard.php");
                    exit;
                }
            }
            break;

        case "Librarian":
            

            $query = "SELECT * FROM librarian WHERE l_email='$txtemail'";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) == 1) {

                $rs = mysqli_fetch_assoc($result);

                if (isset($rs['l_password']) && password_verify($txtpass, $rs['l_password'])) {

                    $_SESSION['l_id'] = $rs['L_ID'];
                    header("Location: Librarian_Dashboard.php");
                    exit;
                }
            }
            break;
    }

    echo "<script>
            alert('Invalid Email or Password');
            window.location.href='Login.php';
          </script>";
    exit;
}



?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>College Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            background:
                linear-gradient(135deg,
                    #0f172a,
                    #1e293b,
                    #2563eb);

            overflow: hidden;
            padding: 15px;
        }

        .login-box {
            width: 100%;
            max-width: 390px;
            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 22px;
            padding: 28px;
            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.30);
            color: #fff;
        }

        .login-logo {
            width: 75px;
            height: 75px;
            margin: auto;
            border-radius: 50%;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }

        .login-logo i {
            font-size: 34px;
            color: #2563eb;
        }

        .title {
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .subtitle {
            text-align: center;
            color: #d1d5db;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .custom-group {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 16px;
            border: 1px solid transparent;
            transition: 0.3s;
        }

        .custom-group:focus-within {
            border-color: #60a5fa;
        }

        .icon-box {
            width: 52px;
            height: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(255, 255, 255, 0.10);
            color: #fff;
            flex-shrink: 0;
        }

        .icon-box i {

            font-size: 17px;
        }

        .form-control,
        .form-select {

            border: none !important;

            background: transparent !important;

            color: #fff !important;

            box-shadow: none !important;

            height: 50px;

            font-size: 14px;
        }

        .form-control::placeholder {

            color: #d1d5db;
        }

        .form-select option {

            color: #000;
        }

        .password-toggle {

            cursor: pointer;
        }

        .btn-login {

            width: 100%;

            height: 48px;

            border: none;

            border-radius: 12px;

            background: #2563eb;

            color: #fff;

            font-weight: 600;

            transition: 0.3s;
        }

        .btn-login:hover {

            background: #1d4ed8;

            transform: translateY(-2px);
        }

        .btn-clear {

            width: 100%;

            height: 48px;

            border: none;

            border-radius: 12px;

            background: #475569;

            color: #fff;

            font-weight: 600;

            transition: 0.3s;
        }

        .btn-clear:hover {

            background: #334155;
        }

        .footer-text {

            text-align: center;

            margin-top: 18px;

            font-size: 12px;

            color: #d1d5db;
        }


        a {

            text-align: center;

            margin-top: 18px;

            font-size: 14px;

            color: #d1d5db;


        }
    </style>

</head>

<body>

    <div class="login-box">

        <!-- LOGO -->

        <div class="login-logo">

            <i class="bi bi-mortarboard-fill"></i>

        </div>

        <!-- TITLE -->

        <h3 class="title">
            CMS Login
        </h3>

        <p class="subtitle">
            College Management System
        </p>

        <!-- FORM -->

        <form method="post">

            <!-- ROLE -->

            <label class="form-label">
                Select Role
            </label>

            <div class="custom-group">

                <div class="icon-box">

                    <i class="bi bi-person-badge-fill"></i>

                </div>

                <select class="form-select"
                    name="txtrole"
                    required>

                    <option value="">
                        -- Select Role --
                    </option>

                    <option value="Principal">
                        Principal
                    </option>

                    <option value="Clerk">
                        Clerk
                    </option>

                    <option value="Faculty">
                        Faculty
                    </option>

                    <option value="Librarian">
                        Librarian
                    </option>

                    <option value="Student">
                        Student
                    </option>

                </select>

            </div>

            <!-- EMAIL -->

            <label class="form-label">
                Email Address
            </label>

            <div class="custom-group">

                <div class="icon-box">

                    <i class="bi bi-envelope-fill"></i>

                </div>

                <input
                    type="email"
                    class="form-control"
                    name="txtemail"
                    placeholder="Enter Email"
                    required>

            </div>

            <!-- PASSWORD -->

            <label class="form-label">
                Password
            </label>

            <div class="custom-group">

                <div class="icon-box">

                    <i class="bi bi-lock-fill"></i>

                </div>

                <input
                    type="password"
                    class="form-control"
                    name="txtpassword"
                    id="password"
                    placeholder="Enter Password"
                    required>

                <div class="icon-box password-toggle"
                    onclick="togglePassword()">

                    <i class="bi bi-eye-slash-fill"
                        id="eyeIcon"></i>
                </div>

            </div>

            <!-- BUTTONS -->

            <div class="row g-2 mt-1">

                <div class="col-6">

                    <button type="submit"
                        name="btnSubmit"
                        class="btn-login">

                        <i class="bi bi-box-arrow-in-right"></i>

                        Login

                    </button>

                </div>

                <div class="col-6">

                    <button type="reset"
                        class="btn-clear">

                        <i class="bi bi-x-circle"></i>

                        Clear

                    </button>

                </div>

            </div>

        </form>

        <div class="footer-text">

            <a href="index.php">Go to HomePage</a>

        </div>

    </div>

    <script>
        function togglePassword() {

            let password =
                document.getElementById("password");

            let eyeIcon =
                document.getElementById("eyeIcon");

            if (password.type === "password") {

                password.type = "text";

                eyeIcon.classList.remove("bi-eye-slash-fill");

                eyeIcon.classList.add("bi-eye-fill");

            } else {

                password.type = "password";

                eyeIcon.classList.remove("bi-eye-fill");

                eyeIcon.classList.add("bi-eye-slash-fill");
            }
        }
    </script>

</body>

</html>