<?php

session_start();

require "./Assets/Connection.php";

if(!isset($_SESSION['p_id'])){
    header("Location: Login.php");
    exit;
}

$view = $_GET['view'] ?? 'dashboard';
$sem  = $_POST['sem'] ?? '';
$att_date = $_POST['att_date'] ?? '';   // ✅ ONLY ADDITION

/* COUNTS */
$total_students = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM student"))['c'];
$total_faculty  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM faculty"))['c'];

/* DELETE FACULTY */
if(isset($_GET['del_faculty'])){
    mysqli_query($conn,"DELETE FROM faculty WHERE F_ID='{$_GET['del_faculty']}'");
    header("Location:?view=view_faculty"); exit;
}

/* TOTAL FEES COLLECTED */
$total_fees = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT IFNULL(SUM(total_amount),0) AS total FROM student_fee_master")
)['total'];


/* DELETE STUDENT */
if(isset($_GET['del_student'])){
    mysqli_query($conn,"DELETE FROM student WHERE S_ID='{$_GET['del_student']}'");
    header("Location:?view=view_student"); exit;
}

/* CREATE NOTICE */
if(isset($_POST['create_notice'])){
    $filePath="";
    if(!empty($_FILES['notice_file']['name'])){
        $dir="uploads/notices/";
        if(!is_dir($dir)) mkdir($dir,0777,true);
        $filePath=$dir.time()."_".$_FILES['notice_file']['name'];
        move_uploaded_file($_FILES['notice_file']['tmp_name'],$filePath);
    }

    mysqli_query($conn,"
        INSERT INTO notice_master
        (NOTICE_TITLE, NOTICE_DESC, NOTICE_LINK, NOTICE_FILE, CREATED_DATE)
        VALUES
        ('{$_POST['notice_title']}',
         '{$_POST['notice_desc']}',
         '{$_POST['notice_link']}',
         '$filePath',
         CURDATE())
    ");
    echo "<script>alert('Notice Created Successfully');</script>";
}

/* ===================== FEE FUNCTIONALITY ===================== */
if(isset($_POST['add_fee'])){
    mysqli_query($conn,"
        INSERT INTO fee_structure (FEE_NAME,FEE_AMOUNT,FEE_DESCRIPTION)
        VALUES ('{$_POST['fee_name']}','{$_POST['fee_amount']}','{$_POST['fee_desc']}')
    ");
}
if(isset($_POST['update_fee'])){
    mysqli_query($conn,"
        UPDATE fee_structure SET
        FEE_NAME='{$_POST['fee_name']}',
        FEE_AMOUNT='{$_POST['fee_amount']}',
        FEE_DESCRIPTION='{$_POST['fee_desc']}'
        WHERE FEE_ID='{$_POST['fee_id']}'
    ");
}
if(isset($_GET['del_fee'])){
    mysqli_query($conn,"DELETE FROM fee_structure WHERE FEE_ID='{$_GET['del_fee']}'");
    header("Location:?view=change_fee"); exit;
}

$p = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT *
        FROM principal
        WHERE P_ID='{$_SESSION['p_id']}'
    ")
);

?>
<!DOCTYPE html>
<html>
<head>
<title>Principal Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{background:#f4f6f9;}
.sidebar{height:100vh;background:#1f2937;color:#fff;}
.sidebar a{display:block;padding:12px;color:#cbd5e1;text-decoration:none;}
.sidebar a:hover{background:#374151;color:#fff;}
.card-link{text-decoration:none;color:inherit;}
            .icon-blue {
                color: #0d6efd;
            }
</style>
</head>



<body>
<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-3 col-lg-2 sidebar p-3 text-center">
    <img src="<?= $p['P_IMAGEURL'] ?>"
         width="80"
         height="80"
         class="rounded-circle border border-3 border-light mb-2">

    <h6>
        <?= $p['P_NAME'] ?>
    </h6>

    <small>
        Principal
    </small>
<hr>
                    <a href="?view=dashboard">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a href="?view=view_attendance">
                        <i class="bi bi-clipboard-data me-2"></i>View Attendance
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
                        <i class="bi bi-cash-coin me-2"></i>Change Fee Structure
                    </a>
                    <a href="?view=view_pending_fee">
    <i class="bi bi-hourglass-split me-2"></i>View Pending Fee
</a>

<a href="?view=view_collected_fee">
    <i class="bi bi-cash-stack me-2"></i>View Collected Fee
</a>

    <!-- LOGOUT -->
    <a href="Logout.php">
        <i class="bi bi-box-arrow-right me-2"></i>
        Logout
    </a>

</div>

<!-- CONTENT -->
<div class="col-md-9 col-lg-10 p-4">

<?php
/* ================= DASHBOARD ================= */
if($view=='dashboard'){ ?>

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
<div class="card text-center shadow-sm ">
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

</div>



<h6 class="fw-bold">Take Actions</h6>
<div class="row g-3">
<?php
$actions=[
["view_attendance","clipboard-data","Attendance"],
["view_marksheet","file-earmark-text","Marksheet"],
["view_faculty","person-video3","Faculty"],
["view_student","people","Student"],
["create_notice","megaphone","Create Notice"],
["watch_notice","eye","Watch Notice"],
["change_fee","cash-coin","Change Fee Structure"]
];
foreach($actions as $a){
echo "
<div class='col-md-3'>
<a href='?view={$a[0]}' class='card-link'>
<div class='card text-center shadow-sm'>
<div class='card-body'>
<i class='bi bi-{$a[1]} fs-1 icon-blue'></i>
<h6>{$a[2]}</h6>
</div></div></a></div>";
}
?>
</div>

<?php
/* ================= VIEW ATTENDANCE ================= */
}elseif($view=='view_attendance'){ ?>

<h4>View Attendance</h4>

<form method="post" class="row g-3 mb-3">
<div class="col-md-4">
<select name="sem" class="form-select" required>
<option value="">Select Semester</option>
<?php for($i=1;$i<=6;$i++) echo "<option ".($sem==$i?'selected':'').">$i</option>"; ?>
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

<?php if(isset($_POST['fetch'])){
$res=mysqli_query($conn,"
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
<tr><th>ID</th><th>Name</th><th>Date</th><th>Status</th></tr>
<?php while($r=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $r['S_ID'] ?></td>
<td><?= $r['S_NAME'] ?></td>
<td><?= $r['att_date'] ?></td>
<td><?= ($r['status']=='P')?'Present':'Absent' ?></td>
</tr>
<?php } ?>
</table>
<?php } ?>

<?php
/* ================= VIEW MARKSHEET ================= */
}elseif($view=='view_marksheet'){ ?>

<h4>View Marksheet</h4>
<form method="post" class="row g-3 mb-3">
<div class="col-md-4">
<select name="sem" class="form-select" required>
<option value="">Select Semester</option>
<?php for($i=1;$i<=6;$i++) echo "<option>$i</option>"; ?>
</select>
</div>
<div class="col-md-3">
<button name="fetch_students" class="btn btn-success w-100">Fetch Students</button>
</div>
</form>

<?php if(isset($_POST['fetch_students'])){ ?>
<form method="post">
<input type="hidden" name="sem" value="<?= $sem ?>">
<select name="student_id" class="form-select mb-3" required>
<option value="">Select Student</option>
<?php
$q=mysqli_query($conn,"SELECT S_ID,S_NAME FROM student WHERE S_SEM='$sem'");
while($s=mysqli_fetch_assoc($q))
echo "<option value='{$s['S_ID']}'>{$s['S_NAME']}</option>";
?>
</select>
<button name="fetch_ms" class="btn btn-primary">Fetch Marksheet</button>
</form>
<?php } ?>

<?php if(isset($_POST['fetch_ms'])){
$sid=$_POST['student_id']; ?>
<table class="table table-bordered">
<tr><th>Semester</th><th>Action</th></tr>
<?php
for($i=1;$i<=6;$i++){
$q=mysqli_query($conn,"SELECT MS_ID FROM marksheet_master WHERE S_ID='$sid' AND SEM='$i'");
if(mysqli_num_rows($q)){
$r=mysqli_fetch_assoc($q);
echo "<tr>
<td>Semester $i</td>
<td><a target='_blank' href='faculty_dashboard.php?print_ms={$r['MS_ID']}'
class='btn btn-sm btn-primary'>View</a></td></tr>";
}}
?>
</table>
<?php } ?>

<?php
/* ================= VIEW FACULTY ================= */
}elseif($view=='view_faculty'){ ?>

<h4>Faculty List</h4>
<table class="table table-bordered table-striped">
<tr>
<th>ID</th><th>Image</th><th>Name</th><th>DOB</th>
<th>Gender</th><th>Qualification</th><th>Contact</th>
<th>Email</th><th>Hire Date</th><th>Action</th>
</tr>
<?php
$q=mysqli_query($conn,"SELECT * FROM faculty");
while($f=mysqli_fetch_assoc($q)){
echo "<tr>
<td>{$f['F_ID']}</td>
<td><img src='{$f['F_IMAGEURL']}' width='50'></td>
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
}elseif($view=='view_student'){ ?>

<h4>Student List</h4>
<table class="table table-bordered table-striped">
<tr>
<th>ID</th><th>Image</th><th>Name</th><th>Contact</th>
<th>Gender</th><th>DOB</th><th>Email</th>
<th>Address</th><th>Semester</th><th>Action</th>
</tr>
<?php
$q=mysqli_query($conn,"SELECT * FROM student");
while($s=mysqli_fetch_assoc($q)){
echo "<tr>
<td>{$s['S_ID']}</td>
<td><img src='{$s['S_IMAGEURL']}' width='50'></td>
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
}elseif($view=='create_notice'){ ?>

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
}elseif($view=='watch_notice'){ ?>

<h4>All Notices</h4>
<table class="table table-bordered">
<tr><th>Title</th><th>Description</th><th>Link</th><th>File</th><th>Date</th></tr>
<?php
$q = mysqli_query($conn,"SELECT * FROM notice_master ORDER BY CREATED_DATE DESC");
while($n = mysqli_fetch_assoc($q)){
    echo "<tr>
        <td>{$n['NOTICE_TITLE']}</td>
        <td>{$n['NOTICE_DESC']}</td>
        <td>".(!empty($n['NOTICE_LINK']) ? "<a href='{$n['NOTICE_LINK']}'>Link</a>" : "-")."</td>
        <td>".(!empty($n['NOTICE_FILE']) ? "<a href='{$n['NOTICE_FILE']}' target='_blank'>View File</a>" : "-")."</td>
        <td>{$n['CREATED_DATE']}</td>
    </tr>";
}
?>
</table>



<?php
/* ================= CHANGE FEE STRUCTURE ================= */
}elseif($view=='change_fee'){ ?>

<h4>Change Fee Structure</h4>

<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#feeModal">
Add Fee
</button>

<table class="table table-bordered">
<tr><th>Name</th><th>Amount</th><th>Description</th><th>Action</th></tr>
<?php
$q=mysqli_query($conn,"SELECT * FROM fee_structure ORDER BY FEE_ID DESC");
while($f=mysqli_fetch_assoc($q)){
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

</table>

<?php
/* ================= VIEW PENDING FEE ================= */
}elseif($view=='view_pending_fee'){ ?>

<h4>View Pending Fee</h4>

<form method="post" class="row g-3 mb-3">
<div class="col-md-4">
<select name="sem" class="form-select" required>
<option value="">Select Semester</option>
<?php for($i=1;$i<=6;$i++) echo "<option ".($sem==$i?'selected':'').">$i</option>"; ?>
</select>
</div>
<div class="col-md-3">
<button name="fetch_pending" class="btn btn-warning w-100">Fetch</button>
</div>
</form>

<?php
if(isset($_POST['fetch_pending'])){
$qp=mysqli_query($conn,"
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
<?php while($s=mysqli_fetch_assoc($qp)){ ?>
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
}elseif($view=='view_collected_fee'){ ?>

<h4>View Collected Fee</h4>

<form method="post" class="row g-3 mb-3">
<div class="col-md-4">
<select name="sem" class="form-select" required>
<option value="">Select Semester</option>
<?php for($i=1;$i<=6;$i++) echo "<option ".($sem==$i?'selected':'').">$i</option>"; ?>
</select>
</div>
<div class="col-md-3">
<button name="fetch_collected" class="btn btn-success w-100">Fetch</button>
</div>
</form>

<?php
if(isset($_POST['fetch_collected'])){
$qc=mysqli_query($conn,"
    SELECT s.S_ID,s.S_NAME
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
<?php while($s=mysqli_fetch_assoc($qc)){ ?>
<tr>
<td><?= $s['S_ID'] ?></td>
<td><?= $s['S_NAME'] ?></td>
<td><span class="badge bg-success">Paid</span></td>
</tr>
<?php } ?>
</table>

<?php } ?>
<!-- ================= FEE MODAL ================= -->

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
function editFee(id,n,a,d){
fee_id.value=id; fee_name.value=n; fee_amount.value=a; fee_desc.value=d;
addBtn.classList.add('d-none'); updateBtn.classList.remove('d-none');
new bootstrap.Modal(document.getElementById('feeModal')).show();
}
</script>

<?php } ?>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
