

<?php

session_start();

require "./Assets/Connection.php";

require_once("fpdf186/fpdf.php");

/* =====================================================
   ===== MARKSHEET PDF =====
   ===================================================== */
if(isset($_GET['print_ms'])){

    ob_clean();

    $msid = $_GET['print_ms'];

    $ms = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT m.*, s.S_NAME
        FROM marksheet_master m
        JOIN student s ON s.S_ID = m.S_ID
        WHERE m.MS_ID = '$msid'
    "));

    if(!$ms){ die("Result Not Found"); }

    $pdf = new FPDF();
    $pdf->AddPage();

    $pdf->SetFont("Arial","B",16);
    $pdf->Cell(0,10,"COLLEGE MARKSHEET",0,1,"C");

    $pdf->Ln(5);
    $pdf->SetFont("Arial","",11);
    $pdf->Cell(0,8,"Student Name : ".$ms['S_NAME'],0,1);
    $pdf->Cell(0,8,"Semester     : ".$ms['SEM'],0,1);
    $pdf->Cell(0,8,"Result       : ".$ms['RESULT'],0,1);

    $pdf->Ln(5);
    $pdf->SetFont("Arial","B",11);
    $pdf->Cell(100,8,"Subject",1);
    $pdf->Cell(40,8,"Marks",1);
    $pdf->Ln();

    $pdf->SetFont("Arial","",11);
    $q = mysqli_query($conn,"
        SELECT s.SUB_NAME, d.MARKS_OBTAINED
        FROM marksheet_details d
        JOIN subjects s ON s.SUB_ID = d.SUB_ID
        WHERE d.MS_ID = '$msid'
    ");
    while($r=mysqli_fetch_assoc($q)){
        $pdf->Cell(100,8,$r['SUB_NAME'],1);
        $pdf->Cell(40,8,$r['MARKS_OBTAINED'],1);
        $pdf->Ln();
    }

    $pdf->Ln(5);
    $pdf->Cell(0,8,"Total Marks : ".$ms['TOTAL_MARKS'],0,1);
    $pdf->Cell(0,8,"Percentage  : ".$ms['PERCENTAGE']." %",0,1);

    $pdf->Output("I","Marksheet.pdf");
    exit;
}

/* =====================================================
   ===== FEE RECEIPT PDF =====
   ===================================================== */
if(isset($_GET['print_fee'])){

    ob_clean();

    $sfm_id = $_GET['print_fee'];

    $f = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT f.sfm_id,f.sem,f.total_amount,
               f.payment_mode,f.payment_date,f.receipt_no,
               s.s_name
        FROM student_fee_master f
        JOIN student s ON s.s_id=f.s_id
        WHERE f.sfm_id='$sfm_id'
    "));

    if(!$f){ die("Fee Record Not Found"); }

    $pdf = new FPDF();
    $pdf->AddPage();

    $pdf->SetFont("Arial","B",16);
    $pdf->Cell(0,10,"COLLEGE FEE RECEIPT",0,1,"C");

    $pdf->Ln(5);
    $pdf->SetFont("Arial","",11);
    $pdf->Cell(0,8,"Student Name : ".$f['s_name'],0,1);
    $pdf->Cell(0,8,"Semester     : ".$f['sem'],0,1);
    $pdf->Cell(0,8,"Receipt No   : ".$f['receipt_no'],0,1);
    $pdf->Cell(0,8,"Payment Mode : ".$f['payment_mode'],0,1);
    $pdf->Cell(0,8,"Payment Date : ".$f['payment_date'],0,1);

    $pdf->Ln(5);
    $pdf->SetFont("Arial","B",11);
    $pdf->Cell(120,8,"Fee Name",1);
    $pdf->Cell(40,8,"Amount",1);
    $pdf->Ln();

    $pdf->SetFont("Arial","",11);
    $qd = mysqli_query($conn,"
        SELECT fs.fee_name,d.fee_amount
        FROM student_fee_details d
        JOIN fee_structure fs ON fs.fee_id=d.fee_id
        WHERE d.sfm_id='$sfm_id'
    ");
    while($r=mysqli_fetch_assoc($qd)){
        $pdf->Cell(120,8,$r['fee_name'],1);
        $pdf->Cell(40,8,$r['fee_amount'],1);
        $pdf->Ln();
    }

    $pdf->Ln(3);
    $pdf->SetFont("Arial","B",12);
    $pdf->Cell(120,8,"Total Amount",1);
    $pdf->Cell(40,8,$f['total_amount'],1);

    $pdf->Output("I","FeeReceipt.pdf");
    exit;
}

/* =====================================================
   ===== STUDENT DASHBOARD =====
   ===================================================== */

$s = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT s_id,s_imageurl,s_name,s_sem,s_email,s_contact
    FROM student
    WHERE s_id = '{$_SESSION['s_id']}'
"));

$view = $_GET['view'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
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
    font-size: 1rem;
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

    <img src="<?= $s['s_imageurl'] ?>"
         width="80"
         height="80"
         class="rounded-circle border border-3 border-light mb-2">

    <h6>
        <?= $s['s_name'] ?>
    </h6>

    <small>
        Semester <?= $s['s_sem'] ?>
    </small>

    <hr>

    <a href="?view=dashboard">
        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard
    </a>

    <a href="?view=attendance">
        <i class="bi bi-calendar-check me-2"></i>
        View Attendance
    </a>

    <a href="?view=books">
        <i class="bi bi-book me-2"></i>
        View Taken Boooks
    </a>

    <a href="?view=result">
        <i class="bi bi-file-earmark-text me-2"></i>
        View Result
    </a>

    <a href="?view=view_fee">
        <i class="bi bi-cash-stack me-2"></i>
        View Fee Recipts
    </a>

    <!-- LOGOUT -->
    <a href="Logout.php">
        <i class="bi bi-box-arrow-right me-2"></i>
        Logout
    </a>

</div>

<div class="col-md-10 p-4">

<?php if($view=='dashboard'){ ?>

<h6 class="fw-bold mb-3 text-uppercase">Take Actions</h6>

<div class="row g-3">

    <!-- Attendance -->
    <div class="col-md-3">

        <a href="?view=attendance" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-calendar-check fs-1 text-primary"></i>

                    <h6 class="mt-2">
                        View Attendance
                    </h6>

                </div>

            </div>

        </a>

    </div>

    <!-- Library -->
    <div class="col-md-3">

        <a href="?view=books" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-book fs-1 text-success"></i>

                    <h6 class="mt-2">
                        View Books
                    </h6>

                </div>

            </div>

        </a>

    </div>

    <!-- Result -->
    <div class="col-md-3">

        <a href="?view=result" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-file-earmark-text fs-1 text-danger"></i>

                    <h6 class="mt-2">
                        View Results
                    </h6>

                </div>

            </div>

        </a>

    </div>

    <!-- Fee -->
    <div class="col-md-3">

        <a href="?view=view_fee" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-cash-stack fs-1 text-warning"></i>

                    <h6 class="mt-2">
                        View Fee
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


<?php } elseif($view=='attendance'){ ?>

<h4>Attendance</h4>
<table class="table table-bordered">
<tr><th>Date</th><th>Status</th></tr>
<?php
$q=mysqli_query($conn,"
SELECT m.att_date,d.status
FROM attendance_details d
JOIN attendance_master m ON m.att_id=d.att_id
WHERE d.s_id='{$s['s_id']}'
");
while($r=mysqli_fetch_assoc($q)){
echo "<tr><td>{$r['att_date']}</td><td>{$r['status']}</td></tr>";
}
?>
</table>

<?php } elseif($view=='books'){ ?>

<h4>Library Books</h4>
<table class="table table-bordered">
<tr><th>Book</th><th>Issue</th><th>Return</th></tr>
<?php
$q=mysqli_query($conn,"
SELECT b.book_name,i.issue_date,IFNULL(r.return_date,'-') rdate
FROM issued_books i
JOIN book_details b ON b.book_id=i.book_id
LEFT JOIN returned_books r ON r.issued_id=i.issued_id
WHERE i.s_id='{$s['s_id']}'
");
while($r=mysqli_fetch_assoc($q)){
echo "<tr><td>{$r['book_name']}</td><td>{$r['issue_date']}</td><td>{$r['rdate']}</td></tr>";
}
?>
</table>

<?php } elseif($view=='result'){ ?>

<h4>Result</h4>
<table class="table table-bordered">
<tr><th>Semester</th><th>Action</th></tr>
<?php
for($i=1;$i<=6;$i++){
$q=mysqli_query($conn,"
SELECT ms_id FROM marksheet_master
WHERE s_id='{$s['s_id']}' AND sem='$i'
");
echo "<tr><td>Semester $i</td><td>";
if(mysqli_num_rows($q)){
$r=mysqli_fetch_assoc($q);
echo "<a target='_blank' href='?print_ms={$r['ms_id']}'>View</a>";
}else{
echo "Not Available";
}
echo "</td></tr>";
}
?>
</table>

<?php } elseif($view=='view_fee'){ ?>

<h4>My Fee</h4>
<table class="table table-bordered">
<tr><th>Semester</th><th>Status</th><th>Action</th></tr>
<?php
for($i=1;$i<=6;$i++){
$q=mysqli_query($conn,"
SELECT sfm_id FROM student_fee_master
WHERE s_id='{$s['s_id']}' AND sem='$i'
");
echo "<tr><td>Semester $i</td>";
if(mysqli_num_rows($q)){
$f=mysqli_fetch_assoc($q);
echo "<td>Paid</td>
<td><a target='_blank' href='?print_fee={$f['sfm_id']}'>View Fee</a></td>";
}else{
echo "<td>Not Paid</td><td>-</td>";
}
echo "</tr>";
}
?>
</table>

<?php } ?>

</div>
</div>
</div>
</body>
</html>
