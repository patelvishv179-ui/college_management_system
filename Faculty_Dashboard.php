<?php

session_start();

if(!isset($_SESSION['f_id'])){
    header("Location: Login.php");
    exit;
}

require "./Assets/Connection.php";

require_once("fpdf186/fpdf.php");

/* ===== FACULTY STATIC (SESSION LATER) ===== */
$FACULTY_ID = $_SESSION['f_id'];
$f = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT F_NAME FROM faculty
WHERE F_ID='$FACULTY_ID'
"));

$FACULTY_NAME = $f['F_NAME'];

// Faculty Basic Details Get
$f = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT *
        FROM faculty
        WHERE F_ID='{$_SESSION['f_id']}'
    ")
);

/* ===== VIEW HANDLER ===== */
$view = $_GET['view'] ?? 'dashboard';

/* ================= SAVE ATTENDANCE ================= */
if(isset($_POST['save_attendance'])){
    $sem = $_POST['sem'];
    $today = date('Y-m-d');

    mysqli_query($conn,"
        INSERT INTO attendance_master (SEM, ATT_DATE, FACULTY_ID)
        VALUES ('$sem','$today','$FACULTY_ID')
    ");
    $att_id = mysqli_insert_id($conn);

    foreach($_POST['status'] as $sid=>$status){
        mysqli_query($conn,"
            INSERT INTO attendance_details (ATT_ID, S_ID, STATUS)
            VALUES ('$att_id','$sid','$status')
        ");
    }

    echo "<script>alert('Today’s attendance has been taken.');</script>";
}

/* ================= SAVE MARKSHEET ================= */
if(isset($_POST['create_marksheet'])){
    $sid = $_POST['student_id'];
    $sem = $_POST['sem'];

    $total = array_sum($_POST['marks']);
    $percentage = round($total / count($_POST['marks']),2);
    $result = ($percentage >= 40) ? "PASS" : "FAIL";

    mysqli_query($conn,"
        INSERT INTO marksheet_master
        (S_ID, SEM, TOTAL_MARKS, PERCENTAGE, RESULT, CREATED_BY, CREATED_DATE)
        VALUES
        ('$sid','$sem','$total','$percentage','$result','$FACULTY_ID',CURDATE())
    ");
    $ms_id = mysqli_insert_id($conn);

    foreach($_POST['marks'] as $sub=>$m){
        mysqli_query($conn,"
            INSERT INTO marksheet_details (MS_ID, SUB_ID, MARKS_OBTAINED)
            VALUES ('$ms_id','$sub','$m')
        ");
    }

    echo "<script>alert('Marksheet Created Successfully');</script>";
}

    /* ================= PDF MARKSHEET ================= */
    if(isset($_GET['print_ms'])){
        $msid = $_GET['print_ms'];

        $info = mysqli_fetch_assoc(mysqli_query($conn,"
            SELECT m.SEM, s.S_NAME
            FROM marksheet_master m
            JOIN student s ON s.S_ID = m.S_ID
            WHERE m.MS_ID='$msid'
        "));

        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont("Arial","B",16);
        $pdf->Cell(0,10,"COLLEGE MARKSHEET",0,1,"C");

        $pdf->SetFont("Arial","",11);
        $pdf->Ln(5);
        $pdf->Cell(0,8,"Student Name : ".$info['S_NAME'],0,1);
        $pdf->Cell(0,8,"Semester     : ".$info['SEM'],0,1);
        $pdf->Ln(5);

        $pdf->SetFont("Arial","B",11);
        $pdf->Cell(100,8,"Subject",1);
        $pdf->Cell(40,8,"Marks",1);
        $pdf->Ln();

        $total = 0;
        $count = 0;

        $pdf->SetFont("Arial","",11);
        $q = mysqli_query($conn,"
            SELECT s.SUB_NAME, d.MARKS_OBTAINED
            FROM marksheet_details d
            JOIN subjects s ON s.SUB_ID=d.SUB_ID
            WHERE d.MS_ID='$msid'
        ");
        while($r=mysqli_fetch_assoc($q)){
            $pdf->Cell(100,8,$r['SUB_NAME'],1);
            $pdf->Cell(40,8,$r['MARKS_OBTAINED'],1);
            $pdf->Ln();
            $total += $r['MARKS_OBTAINED'];
            $count++;
        }

        $percentage = ($count>0) ? round($total/$count,2) : 0;
        $result = ($percentage>=40) ? "PASS" : "FAIL";

        $pdf->Ln(5);
        $pdf->SetFont("Arial","B",11);
        $pdf->Cell(0,8,"Total Marks : ".$total,0,1);
        $pdf->Cell(0,8,"Percentage  : ".$percentage." %",0,1);
        $pdf->Cell(0,8,"Result      : ".$result,0,1);

        $pdf->Output("I","Marksheet.pdf");
        exit;
    }
?>

<!DOCTYPE html>
<html>
<head>
<title>Faculty Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{
    background:#f4f6f9;
}

.sidebar{
    height:100vh;
    background:#1f2937;
    color:#fff;
}

.sidebar a{
    display:block;
    padding:12px;
    color:#cbd5e1;
    text-decoration:none;
    border-radius:8px;
    margin-bottom:5px;
    transition:0.3s;
}

.sidebar a:hover{
    background:#374151;
    color:#fff;
}

.card-link{
    text-decoration:none;
    color:inherit;
}

.icon-blue{
    color:#0d6efd;
}
</style>
</head>

<body>
<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-3 col-lg-2 sidebar p-3 text-center">

    <img src="<?= $f['F_IMAGEURL'] ?>?v=<?= time() ?>"
     width="80"
     height="80"
     class="rounded-circle border border-3 border-light mb-2">

<h6>
    <?= $f['F_NAME'] ?>
</h6>

<small>Faculty</small>

    <hr>

    <a href="?view=dashboard">
        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard
    </a>

    <a href="?view=attendance">
        <i class="bi bi-calendar-check me-2"></i>
        Take Attendance
    </a>

    <a href="?view=prepare_ms">
        <i class="bi bi-pencil-square me-2"></i>
        Prepare Marksheet
    </a>

    <a href="?view=view_ms">
        <i class="bi bi-file-earmark-text me-2"></i>
        View Marksheet
    </a>

    <!-- LOGOUT -->
    <a href="Logout.php">
        <i class="bi bi-box-arrow-right me-2"></i>
        Logout
    </a>

</div>
<!-- CONTENT -->
<div class="col-md-9 col-lg-10 p-4">

<?php if($view=='dashboard'){ ?>

<h6 class="fw-bold mb-3 text-uppercase">TAKE ACTIONS</h6>

<div class="row g-3">

    <!-- Attendance -->
    <div class="col-md-3">

        <a href="?view=attendance" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-calendar-check fs-1 icon-blue"></i>

                    <h6 class="mt-2">
                        Take Attendance
                    </h6>

                </div>

            </div>

        </a>

    </div>

    <!-- Prepare Marksheet -->
    <div class="col-md-3">

        <a href="?view=prepare_ms" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-pencil-square fs-1 text-success"></i>

                    <h6 class="mt-2">
                        Prepare Marksheet
                    </h6>

                </div>

            </div>

        </a>

    </div>

    <!-- View Marksheet -->
    <div class="col-md-3">

        <a href="?view=view_ms" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-file-earmark-text fs-1 text-danger"></i>

                    <h6 class="mt-2">
                        View Marksheet
                    </h6>

                </div>

            </div>

        </a>

    </div>

    <!-- Logout -->
    <div class="col-md-3">

        <a href="Logout.php" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-box-arrow-right fs-1 text-dark"></i>

                    <h6 class="mt-2">
                        Logout
                    </h6>

                </div>

            </div>

        </a>

    </div>

</div>

<?php } ?>
<!-- ================= TAKE ATTENDANCE ================= -->
<?php if($view=='attendance'){ ?>
<h4>Take Attendance</h4>

<form method="post">
<select name="sem" class="form-select mb-3" required>
    <option value="">Select Semester</option>
    <?php
    $sem = $_POST['sem'] ?? '';
    for($i=1;$i<=6;$i++){
        $selected = ($sem == $i) ? "selected" : "";
        echo "<option value='$i' $selected>Semester $i</option>";
    }
    ?>
</select>
<button class="btn btn-primary" name="fetch">Fetch Students</button>
</form>

<?php
if(isset($_POST['fetch'])){
$sem=$_POST['sem'];
$today=date('Y-m-d');

$chk=mysqli_query($conn,"
    SELECT * FROM attendance_master
    WHERE SEM='$sem' AND ATT_DATE='$today'
");

if(mysqli_num_rows($chk)>0){
    echo "<script>alert('Attendance for today has already been taken for this semester.');</script>";
}else{
?>
<form method="post">
<input type="hidden" name="sem" value="<?= $sem ?>">
<table class="table table-bordered mt-3">
<tr><th>ID</th><th>Name</th><th>Status</th></tr>
<?php
$q=mysqli_query($conn,"SELECT * FROM student WHERE S_SEM='$sem'");
while($s=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $s['S_ID'] ?></td>
<td><?= $s['S_NAME'] ?></td>
<td>
<select name="status[<?= $s['S_ID'] ?>]" class="form-select">
<option value="A">Absent</option>
<option value="P">Present</option>
</select>
</td>
</tr>
<?php } ?>
</table>
<button name="save_attendance" class="btn btn-success">Done</button>
</form>
<?php } } } ?>

<!-- ================= PREPARE MARKSHEET ================= -->
<?php if($view=='prepare_ms'){ ?>
<h4>Prepare Marksheet</h4>

<form method="post">
<select name="sem" class="form-select mb-3" required>
    <option value="">Select Semester</option>
    <?php
    $sem = $_POST['sem'] ?? '';
    for($i=1;$i<=6;$i++){
        $selected = ($sem == $i) ? "selected" : "";
        echo "<option value='$i' $selected>Semester $i</option>";
    }
    ?>
</select>
<button class="btn btn-primary mb-3" name="fetch_students">Fetch Students</button>
</form>

<?php if(isset($_POST['fetch_students'])){
$sem=$_POST['sem']; ?>
<form method="post">
<input type="hidden" name="sem" value="<?= $sem ?>">
<select name="student_id" class="form-select mb-3" required>
<option value="">Select Student</option>
<?php
$q=mysqli_query($conn,"SELECT * FROM student WHERE S_SEM='$sem'");
while($s=mysqli_fetch_assoc($q))
echo "<option value='{$s['S_ID']}'>{$s['S_NAME']}</option>";
?>
</select>

<table class="table table-bordered">
<?php
$q=mysqli_query($conn,"SELECT * FROM subjects WHERE SEM='$sem'");
while($sb=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $sb['SUB_NAME'] ?></td>
<td><input type="number" name="marks[<?= $sb['SUB_ID'] ?>]" class="form-control" required></td>
</tr>
<?php } ?>
</table>
<button name="create_marksheet" class="btn btn-success">Create Marksheet</button>
</form>
<?php } } ?>

<!-- ================= VIEW MARKSHEET ================= -->

<?php if($view=='view_ms'){ ?>
<h4>View Marksheet</h4>

<form method="post">
<select name="sem" class="form-select mb-3" required>
    <option value="">Select Semester</option>
    <?php
    $sem = $_POST['sem'] ?? '';
    for($i=1;$i<=6;$i++){
        $selected = ($sem == $i) ? "selected" : "";
        echo "<option value='$i' $selected>Semester $i</option>";
    }
    ?>
</select>
<button class="btn btn-primary mb-3" name="fetch_students">Fetch Students</button>
</form>


<?php if(!empty($sem)){ ?>
<form method="post">
    <input type="hidden" name="sem" value="<?= $sem ?>">
    <select name="student_id" class="form-select mb-3" required>
        <option value="">Select Student</option>
        <?php
        $q = mysqli_query($conn, "SELECT * FROM student WHERE S_SEM='$sem'");
        while($s = mysqli_fetch_assoc($q)){
            $sel = (isset($_POST['student_id']) && $_POST['student_id'] == $s['S_ID']) ? "selected" : "";
            echo "<option value='{$s['S_ID']}' $sel>{$s['S_NAME']}</option>";
        }
        ?>
    </select>
    <button class="btn btn-success" name="fetch_ms">
        Fetch Marksheet
    </button>
</form>
<?php } ?>

<?php if(isset($_POST['fetch_ms'])){
$sid=$_POST['student_id']; ?>
<table class="table table-bordered mt-3">
<tr><th>Semester</th><th>Action</th></tr>
<?php
for($i=1;$i<=6;$i++){
$q=mysqli_query($conn,"
    SELECT MS_ID FROM marksheet_master
    WHERE S_ID='$sid' AND SEM='$i'
");
if(mysqli_num_rows($q)){
$r=mysqli_fetch_assoc($q);
echo "<tr>
<td>Semester $i</td>
<td><a target='_blank' href='?print_ms={$r['MS_ID']}' class='btn btn-primary btn-sm'>View Marksheet</a></td>
</tr>";
}}
?>
</table>
<?php } } ?>

</div>
</div>
</div>
</body>
</html>
