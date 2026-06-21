<?php
session_start();

// If Not Logged in !
if (!isset($_SESSION['c_id'])) {
    header("Location: Login.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require "./Assets/Connection.php";

$c = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT *
        FROM clerk
        WHERE C_ID='{$_SESSION['c_id']}'
    ")
);

/* ================= BASIC VARIABLES ================= */
$view = $_GET['view'] ?? 'dashboard';
$sem  = $_POST['sem'] ?? '';
$att_date = $_POST['att_date'] ?? '';
$student_id = $_POST['student_id'] ?? '';
$pay_mode = $_POST['pay_mode'] ?? '';

if (isset($_POST['sem']) && !isset($_POST['student_id'])) {
    $student_id = '';
}

/* ================= COUNTS ================= */
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM student"))['c'];
$total_faculty  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM faculty"))['c'];



/* ================= DELETE ================= */
if (isset($_GET['del_faculty'])) {
    mysqli_query($conn, "DELETE FROM faculty WHERE F_ID='{$_GET['del_faculty']}'");
    header("Location:?view=view_faculty");
    exit;
}
/* ================= HANDLE CONTACT ================= */
if (isset($_GET['del_contact'])) {
    mysqli_query($conn, "DELETE FROM contact_master WHERE C_ID='{$_GET['del_contact']}'");
    header("Location:?view=view_contacts");
    exit;
}
if (isset($_GET['del_student'])) {
    mysqli_query($conn, "DELETE FROM student WHERE S_ID='{$_GET['del_student']}'");
    header("Location:?view=view_student");
    exit;
}
if (isset($_GET['del_fee'])) {
    mysqli_query($conn, "DELETE FROM fee_structure WHERE FEE_ID='{$_GET['del_fee']}'");
    header("Location:?view=change_fee");
    exit;
}

/* TOTAL FEES COLLECTED */
$total_fees = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT IFNULL(SUM(total_amount),0) AS total FROM student_fee_master")
)['total'];

// Total Fees Pending
$total_pending_fees = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT 
        (
            (SELECT IFNULL(SUM(FEE_AMOUNT),0) FROM fee_structure)
            *
            (
                SELECT COUNT(*)
                FROM student s
                WHERE NOT EXISTS (
                    SELECT 1
                    FROM student_fee_master f
                    WHERE f.s_id = s.S_ID
                    AND f.sem = s.S_SEM
                )
            )
        ) AS total
    ")
)['total'];


/* ================= NOTICE ================= */
if (isset($_POST['create_notice'])) {
    $filePath = "";
    if (!empty($_FILES['notice_file']['name'])) {
        $dir = "uploads/notices/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $filePath = $dir . time() . "_" . $_FILES['notice_file']['name'];
        move_uploaded_file($_FILES['notice_file']['tmp_name'], $filePath);
    }
    mysqli_query($conn, "
            INSERT INTO notice_master
            (NOTICE_TITLE,NOTICE_DESC,NOTICE_LINK,NOTICE_FILE,CREATED_DATE)
            VALUES
            ('{$_POST['notice_title']}',
            '{$_POST['notice_desc']}',
            '{$_POST['notice_link']}',
            '$filePath',
            CURDATE())
        ");
}

/* ================= FEE STRUCTURE ================= */
if (isset($_POST['add_fee'])) {
    mysqli_query($conn, "
            INSERT INTO fee_structure(FEE_NAME,FEE_AMOUNT,FEE_DESCRIPTION)
            VALUES('{$_POST['fee_name']}','{$_POST['fee_amount']}','{$_POST['fee_desc']}')
        ");
}
if (isset($_POST['update_fee'])) {
    mysqli_query($conn, "
            UPDATE fee_structure SET
            FEE_NAME='{$_POST['fee_name']}',
            FEE_AMOUNT='{$_POST['fee_amount']}',
            FEE_DESCRIPTION='{$_POST['fee_desc']}'
            WHERE FEE_ID='{$_POST['fee_id']}'
        ");
}

/* ================= PAY FEE ================= */
if (isset($_POST['pay_fee'])) {
    $receipt = "RCPT" . time();
    $total = 0;

    $q = mysqli_query($conn, "SELECT fee_amount FROM fee_structure");
    while ($f = mysqli_fetch_assoc($q)) $total += $f['fee_amount'];

    mysqli_query($conn, "
            INSERT INTO student_fee_master
            (s_id,sem,total_amount,payment_mode,payment_date,receipt_no)
            VALUES('$student_id','$sem','$total','$pay_mode',CURDATE(),'$receipt')
        ");
    $sfm_id = mysqli_insert_id($conn);

    $q = mysqli_query($conn, "SELECT fee_id,fee_amount FROM fee_structure");
    while ($f = mysqli_fetch_assoc($q)) {
        mysqli_query($conn, "
                INSERT INTO student_fee_details
                (sfm_id,fee_id,fee_amount)
                VALUES('$sfm_id','{$f['fee_id']}','{$f['fee_amount']}')
            ");
    }

    echo "<script>
            window.open('?print_receipt=$sfm_id','_blank');
            alert('Fee Paid Successfully');
        </script>";
}

/* =====================================================
   ===== FEE RECEIPT PDF =====
   ===================================================== */

if (isset($_GET['print_receipt'])) {

    ob_clean();

    require('fpdf186/fpdf.php');

    $sfm_id = $_GET['print_receipt'];

    $f = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT f.sfm_id,
               f.sem,
               f.total_amount,
               f.payment_mode,
               f.payment_date,
               f.receipt_no,
               s.s_name
        FROM student_fee_master f
        JOIN student s ON s.s_id=f.s_id
        WHERE f.sfm_id='$sfm_id'
    "));

    if (!$f) {
        die("Fee Record Not Found");
    }

    $pdf = new FPDF();

    $pdf->AddPage();

    /* TITLE */

    $pdf->SetFont("Arial", "B", 16);

    $pdf->Cell(0, 10, "COLLEGE FEE RECEIPT", 0, 1, "C");

    $pdf->Ln(5);

    /* STUDENT DETAILS */

    $pdf->SetFont("Arial", "", 11);

    $pdf->Cell(0, 8, "Student Name : " . $f['s_name'], 0, 1);

    $pdf->Cell(0, 8, "Semester     : " . $f['sem'], 0, 1);

    $pdf->Cell(0, 8, "Receipt No   : " . $f['receipt_no'], 0, 1);

    $pdf->Cell(0, 8, "Payment Mode : " . $f['payment_mode'], 0, 1);

    $pdf->Cell(0, 8, "Payment Date : " . $f['payment_date'], 0, 1);

    $pdf->Ln(5);

    /* TABLE HEADER */

    $pdf->SetFont("Arial", "B", 11);

    $pdf->Cell(120, 8, "Fee Name", 1);

    $pdf->Cell(40, 8, "Amount", 1);

    $pdf->Ln();

    /* FEE DETAILS */

    $pdf->SetFont("Arial", "", 11);

    $qd = mysqli_query($conn, "
        SELECT fs.fee_name,d.fee_amount
        FROM student_fee_details d
        JOIN fee_structure fs ON fs.fee_id=d.fee_id
        WHERE d.sfm_id='$sfm_id'
    ");

    while ($r = mysqli_fetch_assoc($qd)) {
        $pdf->Cell(120, 8, $r['fee_name'], 1);
        $pdf->Cell(40, 8, $r['fee_amount'], 1);
        $pdf->Ln();
    }

    /* TOTAL */

    $pdf->Ln(3);
    $pdf->SetFont("Arial", "B", 12);
    $pdf->Cell(120, 8, "Total Amount", 1);
    $pdf->Cell(40, 8, $f['total_amount'], 1);

    /* OUTPUT */
    $pdf->Output("I", "FeeReceipt.pdf");

    exit;
}


// 
// VIEW MARKSHEET
//

require('fpdf186/fpdf.php');

/* ================= PDF MARKSHEET ================= */
if (isset($_GET['print_ms'])) {

    ob_clean();

    $msid = $_GET['print_ms'];

    $info = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT m.SEM, s.S_NAME
        FROM marksheet_master m
        JOIN student s ON s.S_ID = m.S_ID
        WHERE m.MS_ID='$msid'
    "));

    $pdf = new FPDF();

    $pdf->AddPage();

    $pdf->SetFont("Arial", "B", 16);

    $pdf->Cell(0, 10, "COLLEGE MARKSHEET", 0, 1, "C");

    $pdf->SetFont("Arial", "", 11);

    $pdf->Ln(5);

    $pdf->Cell(0, 8, "Student Name : " . $info['S_NAME'], 0, 1);

    $pdf->Cell(0, 8, "Semester     : " . $info['SEM'], 0, 1);

    $pdf->Ln(5);

    $pdf->SetFont("Arial", "B", 11);

    $pdf->Cell(100, 8, "Subject", 1);

    $pdf->Cell(40, 8, "Marks", 1);

    $pdf->Ln();

    $total = 0;

    $count = 0;

    $pdf->SetFont("Arial", "", 11);

    $q = mysqli_query($conn, "
        SELECT s.SUB_NAME, d.MARKS_OBTAINED
        FROM marksheet_details d
        JOIN subjects s ON s.SUB_ID=d.SUB_ID
        WHERE d.MS_ID='$msid'
    ");

    while ($r = mysqli_fetch_assoc($q)) {

        $pdf->Cell(100, 8, $r['SUB_NAME'], 1);

        $pdf->Cell(40, 8, $r['MARKS_OBTAINED'], 1);

        $pdf->Ln();

        $total += $r['MARKS_OBTAINED'];

        $count++;
    }

    $percentage = ($count > 0) ? round($total / $count, 2) : 0;

    $result = ($percentage >= 40) ? "PASS" : "FAIL";

    $pdf->Ln(5);

    $pdf->SetFont("Arial", "B", 11);

    $pdf->Cell(0, 8, "Total Marks : " . $total, 0, 1);

    $pdf->Cell(0, 8, "Percentage  : " . $percentage . " %", 0, 1);

    $pdf->Cell(0, 8, "Result      : " . $result, 0, 1);

    $pdf->Output("I", "Marksheet.pdf");

    exit;
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Clerk Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #edf1f8;
            overflow-x: hidden;

        }

        /* Hide Scrollbar */

        .sidebar::-webkit-scrollbar {
            display: none;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;

            width: 280px;
            height: 100vh;

            overflow-y: auto;

            background: #1f2937;
            color: #fff;

            z-index: 1000;
        }

        .main-content {
            margin-left: 280px;
            width: calc(100% - 280px);
            overflow-x: auto;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            color: #cbd5e1;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #374151;
            color: #fff;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
        }

        .icon-blue {
            color: #0d6efd;
        }

        .student-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR -->
            <div class="col-md-3 col-lg-2 sidebar p-3 text-center">


                <img src="<?= $c['C_IMAGEURL'] ?>?v=<?= time() ?>"
                    width="80"
                    height="80"
                    class="rounded-circle border border-3 border-light mb-2">

                <h6>
                    <?= $c['C_NAME'] ?>
                </h6>


                <small>
                    Clerk
                </small>


                <hr>
                <a href="?view=dashboard">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>

                <a href="?view=view_attendance">
                    <i class="bi bi-clipboard-check me-2"></i>View Attendance
                </a>

                <a href="?view=view_marksheet">
                    <i class="bi bi-file-earmark-text me-2"></i>View Marksheet
                </a>

                <a href="?view=view_faculty">
                    <i class="bi bi-person-video3 me-2"></i>View Faculty
                </a>

                <a href="?view=view_student">
                    <i class="bi bi-people me-2"></i>View Student
                </a>

                <a href="?view=create_notice">
                    <i class="bi bi-megaphone me-2"></i>Create Notice
                </a>

                <a href="?view=watch_notice">
                    <i class="bi bi-eye me-2"></i>Watch Notice
                </a>

                <a href="?view=change_fee">
                    <i class="bi bi-cash-stack me-2"></i>Change Fee Structure
                </a>

                <a href="?view=pay_fee">
                    <i class="bi bi-cash-coin me-2"></i>Pay Fee
                </a>

                <a href="?view=view_pending_fee">
                    <i class="bi bi-hourglass-split me-2"></i>View Pending Fee
                </a>

                <a href="?view=view_collected_fee">
                    <i class="bi bi-cash-stack me-2"></i>View Collected Fee
                </a>

                <a href="?view=view_contacts">
                    <i class="bi bi-envelope-paper me-2"></i>View Contact Requests
                </a>

                <a href="Logout.php">
                    <i class="bi bi-box-arrow-right me-2"></i></i>Logout
                </a>



            </div>

            <!-- CONTENT -->
            <div class="col-md-9 col-lg-10 p-4 main-content">

                <?php
                /* ================= DASHBOARD ================= */
                if ($view == 'dashboard') { ?>

                    <h6 class="fw-bold mb-3 text-uppercase">System Information</h6>

                    <div class="row g-3 mb-4">

                        <!-- Students -->
                        <div class="col-md-3">
                            <div class="card text-center shadow-sm">
                                <div class="card-body">
                                    <i class="bi bi-people fs-1 text-success"></i>
                                    <h6>Students</h6>
                                    <h4><?= $total_students ?></h4>
                                </div>
                            </div>
                        </div>

                        <!-- Faculty -->
                        <div class="col-md-3">
                            <div class="card text-center shadow-sm">
                                <div class="card-body">
                                    <i class="bi bi-person-video3 fs-1 text-success"></i>
                                    <h6>Faculty</h6>
                                    <h4><?= $total_faculty ?></h4>
                                </div>
                            </div>
                        </div>

                        <!-- Fees Collected -->
                        <div class="col-md-3">
                            <div class="card text-center shadow-sm">
                                <div class="card-body">
                                    <i class="bi bi-cash-stack fs-1 text-success"></i>
                                    <h6>Fees Collected</h6>
                                    <h4>₹ <?= number_format($total_fees) ?></h4>
                                </div>
                            </div>
                        </div>

                        <!-- Fees Pending -->
                        <!-- Pending Fees -->
                        <div class="col-md-3">
                            <div class="card text-center shadow-sm">
                                <div class="card-body">
                                    <i class="bi bi-hourglass-split fs-1 text-danger"></i>
                                    <h6>Pending Fees</h6>
                                    <h4>₹ <?= number_format($total_pending_fees) ?></h4>
                                </div>
                            </div>
                        </div>

                    </div>


                    <h6 class="fw-bold mb-3">Take Actions</h6>

                    <div class="row g-3">

                        <?php

                        $actions = [

                            ["view_attendance", "clipboard-data", "View Attendance"],

                            ["view_marksheet", "file-earmark-text", "View Marksheet"],

                            ["view_faculty", "person-video3", "View Faculties"],

                            ["view_student", "people", "View Students"],

                            ["create_notice", "megaphone", "Create Notice"],

                            ["watch_notice", "eye", "Watch Notice"],

                            ["change_fee", "cash-coin", "Change Fee Structure"],

                            /* ADD THIS AFTER CHANGE FEE */
                            ["pay_fee", "cash-coin", "Pay Fee"],

                            ["view_pending_fee", "hourglass-split", "View Pending Fees"],

                            ["view_collected_fee", "cash-stack", "View Collected Fees"],

                            /* ADD THIS AFTER COLLECTED FEES */
                            ["view_contacts", "envelope-paper", "View Contact Requests"],

                            /* LOGOUT */
                            ["logout.php", "box-arrow-right", "Logout"]

                        ];

                        foreach ($actions as $a) { ?>

                            <div class="col-md-3">

                                <a href="<?= ($a[0] == 'logout.php')
                                                ? $a[0]
                                                : "?view={$a[0]}" ?>"
                                    class="card-link">

                                    <div class="card text-center shadow-sm">

                                        <div class="card-body">

                                            <i class="bi bi-<?= $a[1] ?> fs-1 icon-blue"></i>

                                            <h6>
                                                <?= $a[2] ?>
                                            </h6>

                                        </div>

                                    </div>

                                </a>

                            </div>

                        <?php } ?>

                    </div>

                <?php
                    /* ================= VIEW ATTENDANCE ================= */
                } elseif ($view == 'view_attendance') { ?>

                    <h4>View Attendance</h4>

                    <form method="post" class="row g-3 mb-3">
                        <div class="col-md-4">
                            <select name="sem" class="form-select" required>
                                <option value="">Select Semester</option>
                                <?php for ($i = 1; $i <= 6; $i++) echo "<option " . ($sem == $i ? 'selected' : '') . ">$i</option>"; ?>
                            </select>
                        </div>

                        <!-- ✅ DATE FILTER (ONLY ADDITION) -->
                        <div class="col-md-4">
                            <input type="date" name="att_date" value="<?= $att_date ?>" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <button name="fetch" class="btn btn-success w-100">Fetch</button>
                        </div>
                    </form>

                    <?php if (isset($_POST['fetch'])) {
                        $res = mysqli_query($conn, "
                            SELECT s.S_ID,s.S_NAME,m.att_date,d.status
                            FROM attendance_details d
                            JOIN attendance_master m ON m.att_id=d.att_id
                            JOIN student s ON s.S_ID=d.s_id
                            WHERE m.sem='$sem'
                            AND ('$att_date'='' OR m.att_date='$att_date')
                            ORDER BY m.att_date DESC
                            ");
                    ?>
                        <table class="table table-bordered">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                            <?php while ($r = mysqli_fetch_assoc($res)) { ?>
                                <tr>
                                    <td><?= $r['S_ID'] ?></td>
                                    <td><?= $r['S_NAME'] ?></td>
                                    <td><?= $r['att_date'] ?></td>
                                    <td><?= ($r['status'] == 'P') ? 'Present' : 'Absent' ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php } ?>

                <?php
                    /* ================= VIEW MARKSHEET ================= */
                } elseif ($view == 'view_marksheet') { ?>

                    <h4>View Marksheet</h4>
                    <form method="post" class="row g-3 mb-3">
                        <div class="col-md-4">
                            <select name="sem" class="form-select" required>
                                <option value="">Select Semester</option>
                                <?php
                                for ($i = 1; $i <= 6; $i++) {
                                    $selected = ($sem == $i) ? "selected" : "";
                                    echo "<option value='$i' $selected>Semester $i</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button name="fetch_students" class="btn btn-success w-100">Fetch Students</button>
                        </div>
                    </form>

                    <?php if (!empty($sem)) { ?>

                        <form method="post">

                            <input type="hidden" name="sem" value="<?= $sem ?>">

                            <select name="student_id" class="form-select mb-3" required>

                                <option value="">Select Student</option>

                                <?php

                                $q = mysqli_query($conn, "SELECT S_ID, S_NAME FROM student WHERE S_SEM='$sem'");

                                while ($s = mysqli_fetch_assoc($q)) {

                                    $sel = ($student_id == $s['S_ID']) ? "selected" : "";

                                    echo "<option value='{$s['S_ID']}' $sel>{$s['S_NAME']}</option>";
                                }

                                ?>

                            </select>

                            <button type="submit" name="fetch_ms" class="btn btn-primary mb-3">
                                Fetch Marksheet
                            </button>

                        </form>

                    <?php } ?>

                    <?php if (isset($_POST['fetch_ms'])) {
                        $sid = $_POST['student_id']; ?>
                        <table class="table table-bordered">
                            <tr>
                                <th>Semester</th>
                                <th>Action</th>
                            </tr>
                            <?php
                            for ($i = 1; $i <= 6; $i++) {
                                $q = mysqli_query($conn, "SELECT MS_ID FROM marksheet_master WHERE S_ID='$sid' AND SEM='$i'");
                                if (mysqli_num_rows($q)) {
                                    $r = mysqli_fetch_assoc($q);
                                    echo "<tr>
                                        <td>Semester $i</td>
                                        <td><a target='_blank' href='clerk_dashboard.php?print_ms={$r['MS_ID']}'
                                        class='btn btn-sm btn-primary'>View</a></td></tr>";
                                }
                            }
                            ?>
                        </table>
                    <?php } ?>

                <?php
                    /* ================= VIEW FACULTY ================= */
                } elseif ($view == 'view_faculty') { ?>

                    <h4>Faculty List</h4>
                    <table class="table table-bordered table-striped align-middle">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>DOB</th>
                            <th>Gender</th>
                            <th>Qualification</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Hire Date</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        $q = mysqli_query($conn, "SELECT * FROM faculty");
                        while ($f = mysqli_fetch_assoc($q)) {
                            echo "<tr>
                                <td>{$f['F_ID']}</td>
                                <td>

                            <img src='{$f['F_IMAGEURL']}'
                                class='student-img'>

                            </td>
                                <td>{$f['F_NAME']}</td>
                                <td>{$f['F_DOB']}</td>
                                <td>{$f['F_GENDER']}</td>
                                <td>{$f['F_QUALIFICATION']}</td>
                                <td>{$f['F_CONTACT']}</td>
                                <td>{$f['F_EMAIL']}</td>
                                <td>{$f['F_HIREDATE']}</td>
                                <td>
                                <a href='?view=edit_faculty&id={$f['F_ID']}' class='btn btn-warning btn-sm'>Edit</a>
                                <a href='?del_faculty={$f['F_ID']}' class='btn btn-danger btn-sm'>Delete</a>
                                </td>
                                </tr>";
                        }
                        ?>
                    </table>



                <?php
                    /* ================= VIEW STUDENT ================= */
                } elseif ($view == 'view_student') { ?>

                    <h4>Student List</h4>
                    <table class="table table-bordered table-striped align-middle">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Gender</th>
                            <th>DOB</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Semester</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        $q = mysqli_query($conn, "SELECT * FROM student ORDER BY S_ID ASC");
                        while ($s = mysqli_fetch_assoc($q)) {
                            echo "<tr>
    <td>{$s['S_ID']}</td>
    <td>

<img src='{$s['S_IMAGEURL']}'
     class='student-img'>

</td>
    <td>{$s['S_NAME']}</td>
    <td>{$s['S_CONTACT']}</td>
    <td>{$s['S_GENDER']}</td>
    <td>{$s['S_DOB']}</td>
    <td>{$s['S_EMAIL']}</td>
    <td>{$s['S_ADDRESS']}</td>
    <td>{$s['S_SEM']}</td>
    <td>
    <a href='?view=edit_student&id={$s['S_ID']}' class='btn btn-warning btn-sm'>Edit</a>
    <a href='?del_student={$s['S_ID']}' class='btn btn-danger btn-sm'>Delete</a>
    </td>
    </tr>";
                        }
                        ?>
                    </table>

                <?php
                    /* ================= CREATE NOTICE ================= */
                } elseif ($view == 'create_notice') { ?>

                    <h4>Create Notice</h4>
                    <form method="post" enctype="multipart/form-data" class="card p-4 col-md-8">
                        <input name="notice_title" class="form-control mb-3" placeholder="Notice Title" required>
                        <textarea name="notice_desc" class="form-control mb-3" placeholder="Notice Description" required></textarea>
                        <input name="notice_link" class="form-control mb-3" placeholder="Optional URL">
                        <input type="file" name="notice_file" class="form-control mb-3">
                        <button name="create_notice" class="btn btn-success">Create Notice</button>
                    </form>

                <?php
                    /* ================= WATCH NOTICE ================= */
                } elseif ($view == 'watch_notice') { ?>

                    <h4>All Notices</h4>
                    <table class="table table-bordered">
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Link</th>
                            <th>File</th>
                            <th>Date</th>
                        </tr>
                        <?php
                        $q = mysqli_query($conn, "SELECT * FROM notice_master ORDER BY CREATED_DATE DESC");
                        while ($n = mysqli_fetch_assoc($q)) {
                            echo "<tr>
            <td>{$n['NOTICE_TITLE']}</td>
            <td>{$n['NOTICE_DESC']}</td>
            <td>" . (!empty($n['NOTICE_LINK']) ? "<a href='{$n['NOTICE_LINK']}'>Link</a>" : "-") . "</td>
            <td>" . (!empty($n['NOTICE_FILE']) ? "<a href='{$n['NOTICE_FILE']}' target='_blank'>View File</a>" : "-") . "</td>
            <td>{$n['CREATED_DATE']}</td>
        </tr>";
                        }
                        ?>
                    </table>

                <?php
                    /* ================= PAY FEE VIEW ================= */
                } elseif ($view == 'pay_fee') { ?>

                    <h4 class="mb-3">Pay Fee</h4>

                    <form method="post" class="card p-4 col-md-6">

                        <!-- SEMESTER CONTROLLER -->
                        <select name="sem"
                            class="form-select mb-3"
                            required
                            onchange="this.form.submit()">
                            <option value="">Select Semester</option>
                            <?php
                            for ($i = 1; $i <= 6; $i++) {
                                echo "<option value='$i' " . ($sem == $i ? 'selected' : '') . ">Semester $i</option>";
                            }
                            ?>
                        </select>

                        <?php if ($sem) { ?>

                            <!-- STUDENT CONTROLLER -->
                            <select name="student_id"
                                class="form-select mb-3"
                                required
                                onchange="this.form.submit()">
                                <option value="">Select Student</option>
                                <?php
                                $q = mysqli_query($conn, "SELECT S_ID,S_NAME FROM student WHERE S_SEM='$sem'");
                                while ($s = mysqli_fetch_assoc($q)) {
                                    $sel = ($student_id == $s['S_ID']) ? 'selected' : '';
                                    echo "<option value='{$s['S_ID']}' $sel>{$s['S_NAME']}</option>";
                                }
                                ?>
                            </select>

                            <?php
                            if ($student_id) {

                                $chk = mysqli_query($conn, "
        SELECT 1 FROM student_fee_master
        WHERE s_id='$student_id' AND sem='$sem'
    ");

                                if (mysqli_num_rows($chk)) {
                                    echo "<div class='alert alert-warning'>
                Fee already paid for this student (Semester $sem)
              </div>";
                                } else {
                            ?>

                                    <!-- PAYMENT MODE -->
                                    <select name="pay_mode" class="form-select mb-3" required>
                                        <option value="">Payment Mode</option>
                                        <option value="CASH">Cash</option>
                                        <option value="ONLINE">Online</option>
                                    </select>

                                    <h6>Fee Structure</h6>
                                    <table class="table table-bordered mb-3">
                                        <tr>
                                            <th>Fee</th>
                                            <th>Amount</th>
                                        </tr>
                                        <?php
                                        $q = mysqli_query($conn, "SELECT FEE_NAME,FEE_AMOUNT FROM fee_structure");
                                        while ($f = mysqli_fetch_assoc($q)) {
                                            echo "<tr>
            <td>{$f['FEE_NAME']}</td>
            <td>{$f['FEE_AMOUNT']}</td>
          </tr>";
                                        }
                                        ?>
                                    </table>

                                    <button name="pay_fee" class="btn btn-success w-100">
                                        Pay Fee
                                    </button>

                            <?php }
                            } ?>

                    </form>

                <?php } ?>


            <?php
                    /* ================= CHANGE FEE STRUCTURE ================= */
                } elseif ($view == 'change_fee') { ?>

                <h4>Change Fee Structure</h4>

                <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#feeModal">
                    Add Fee
                </button>

                <table class="table table-bordered">
                    <tr>
                        <th>Name</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $q = mysqli_query($conn, "SELECT * FROM fee_structure ORDER BY FEE_ID DESC");
                    while ($f = mysqli_fetch_assoc($q)) {
                        echo "<tr>
    <td>{$f['FEE_NAME']}</td>
    <td>{$f['FEE_AMOUNT']}</td>
    <td>{$f['FEE_DESCRIPTION']}</td>
    <td>
    <button class='btn btn-warning btn-sm'
    onclick=\"editFee('{$f['FEE_ID']}','{$f['FEE_NAME']}','{$f['FEE_AMOUNT']}','{$f['FEE_DESCRIPTION']}')\">Edit</button>
    <a href='?view=change_fee&del_fee={$f['FEE_ID']}'
    class='btn btn-danger btn-sm'>Delete</a>
    </td>
    </tr>";
                    }
                    ?>
                <?php
                    /* ================= VIEW PENDING FEE ================= */
                } elseif ($view == 'view_pending_fee') { ?>

                    <h4>View Pending Fee</h4>

                    <form method="post" class="row g-3 mb-3">
                        <div class="col-md-4">
                            <select name="sem" class="form-select" required>
                                <option value="">Select Semester</option>
                                <?php for ($i = 1; $i <= 6; $i++) echo "<option " . ($sem == $i ? 'selected' : '') . ">$i</option>"; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button name="fetch_pending" class="btn btn-warning w-100">Fetch</button>
                        </div>
                    </form>

                    <?php
                    if (isset($_POST['fetch_pending'])) {
                        $q = mysqli_query($conn, "
    SELECT S_ID,S_NAME
    FROM student
    WHERE S_SEM='$sem'
    AND S_ID NOT IN (
        SELECT s_id FROM student_fee_master WHERE sem='$sem'
    )
");
                    ?>

                        <table class="table table-bordered">
                            <tr>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Fee Status</th>
                            </tr>
                            <?php while ($s = mysqli_fetch_assoc($q)) { ?>
                                <tr>
                                    <td><?= $s['S_ID'] ?></td>
                                    <td><?= $s['S_NAME'] ?></td>
                                    <td><span class="badge bg-danger">Pending</span></td>
                                </tr>
                            <?php } ?>
                        </table>

                    <?php } ?>
                <?php
                    /* ================= VIEW COLLECTED FEE ================= */
                } elseif ($view == 'view_collected_fee') { ?>

                    <h4>View Collected Fee</h4>

                    <form method="post" class="row g-3 mb-3">
                        <div class="col-md-4">
                            <select name="sem" class="form-select" required>
                                <option value="">Select Semester</option>
                                <?php for ($i = 1; $i <= 6; $i++) echo "<option " . ($sem == $i ? 'selected' : '') . ">$i</option>"; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button name="fetch_collected" class="btn btn-success w-100">Fetch</button>
                        </div>
                    </form>

                    <?php
                    if (isset($_POST['fetch_collected'])) {
                        $q = mysqli_query($conn, "
    SELECT s.S_ID,s.S_NAME,f.sem
    FROM student_fee_master f
    JOIN student s ON s.S_ID=f.s_id
    WHERE f.sem='$sem'
");
                    ?>

                        <table class="table table-bordered">
                            <tr>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Fee Status</th>
                            </tr>
                            <?php while ($s = mysqli_fetch_assoc($q)) { ?>
                                <tr>
                                    <td><?= $s['S_ID'] ?></td>
                                    <td><?= $s['S_NAME'] ?></td>
                                    <td><span class="badge bg-success">Paid</span></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php } ?>
                <?php
                    /* ================= VIEW CONTACT REQUESTS ================= */
                } elseif ($view == 'view_contacts') { ?>

                    <h4>Contact Requests</h4>

                    <table class="table table-bordered table-striped">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Reason</th>
                            <th>Contact</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>

                        <?php
                        $q = mysqli_query($conn, "SELECT * FROM contact_master ORDER BY CREATED_DATE DESC");
                        while ($c = mysqli_fetch_assoc($q)) {
                            echo "<tr>
        <td>{$c['C_ID']}</td>
        <td>{$c['C_NAME']}</td>
        <td>{$c['C_REASON']}</td>
        <td>{$c['C_CONTACT']}</td>
        <td>{$c['CREATED_DATE']}</td>
        <td>
            <a href='?view=view_contacts&del_contact={$c['C_ID']}'
               class='btn btn-success btn-sm'
               onclick=\"return confirm('Mark this request as handled?')\">
               Handled
            </a>
        </td>
    </tr>";
                        }
                        ?>
                    </table>

                <?php } ?>




                <div class="modal fade" id="feeModal">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="post">
                                <div class="modal-body">
                                    <input type="hidden" name="fee_id" id="fee_id">
                                    <input name="fee_name" id="fee_name" class="form-control mb-2" placeholder="Fee Name">
                                    <input name="fee_amount" id="fee_amount" class="form-control mb-2" placeholder="Amount">
                                    <textarea name="fee_desc" id="fee_desc" class="form-control"></textarea>
                                    <button name="add_fee" id="addBtn" class="btn btn-success mt-2">Add</button>
                                    <button name="update_fee" id="updateBtn" class="btn btn-primary mt-2 d-none">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <script>
                    function editFee(id, n, a, d) {
                        fee_id.value = id;
                        fee_name.value = n;
                        fee_amount.value = a;
                        fee_desc.value = d;
                        addBtn.classList.add('d-none');
                        updateBtn.classList.remove('d-none');
                        new bootstrap.Modal(document.getElementById('feeModal')).show();
                    }
                </script>



            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>