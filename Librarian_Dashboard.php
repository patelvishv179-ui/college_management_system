<?php
session_start();

if(!isset($_SESSION['l_id'])){
    header("Location: Login.php");
    exit;
}

require "./Assets/Connection.php";

$lib = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT L_ID,L_IMAGEURL,L_NAME,L_EMAIL,L_CONTACT,L_HIREDATE
    FROM librarian
    WHERE L_ID='{$_SESSION['l_id']}'
"));

/* ================= BOOK CRUD ================= */
if(isset($_POST['add_book'])){
    mysqli_query($conn,"INSERT INTO Book_Details (BOOK_ID,BOOK_NAME,BOOK_AUTHOR)
    VALUES ('{$_POST['book_id']}','{$_POST['book_name']}','{$_POST['book_author']}')");
    header("Location:?view=books"); exit;
}
if(isset($_POST['update_book'])){
    mysqli_query($conn,"UPDATE Book_Details
        SET BOOK_NAME='{$_POST['book_name']}', BOOK_AUTHOR='{$_POST['book_author']}'
        WHERE BOOK_ID='{$_POST['book_id']}'");
    header("Location:?view=books"); exit;
}
if(isset($_GET['delete_book'])){
    mysqli_query($conn,"DELETE FROM Book_Details WHERE BOOK_ID='{$_GET['delete_book']}'");
    header("Location:?view=books"); exit;
}

/* ================= ISSUE / RETURN ================= */
if(isset($_POST['issue_book'])){
    mysqli_query($conn,"INSERT INTO Issued_Books (BOOK_ID,S_ID,ISSUE_DATE,STATUS)
    VALUES ('{$_POST['book_id']}','{$_POST['student_id']}',CURDATE(),'ISSUED')");
    header("Location:?view=issued"); exit;
}
if(isset($_POST['return_book'])){
    mysqli_query($conn,"INSERT INTO Returned_Books (Issued_id,Return_Date)
    VALUES ('{$_POST['issue_id']}',CURDATE())");
    mysqli_query($conn,"UPDATE Issued_Books SET STATUS='RETURNED'
    WHERE Issued_Id='{$_POST['issue_id']}'");
    header("Location:?view=issued"); exit;
}

/* ================= COMMON ================= */
$view = $_GET['view'] ?? 'dashboard';
$semester = $_POST['semester'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Librarian Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{
    background:#f4f6f9;
}

.sidebar{
    min-height:100vh;
    background:#1f2937;
    color:#fff;
}

.sidebar a{
    display:block;
    padding:12px 15px;
    color:#cbd5e1;
    text-decoration:none;
    border-radius:10px;
    margin-bottom:8px;
    transition:0.3s;
    font-size: 1rem;
}

.sidebar a:hover{
    background:#374151;
    color:#fff;
    transform:translateX(4px);
}

.card-link{
    text-decoration:none;
    color:inherit;
}

.dashboard-card{
    border:none;
    border-radius:18px;
    transition:0.3s;
}

.dashboard-card:hover{
    transform:translateY(-6px);
}

.dashboard-icon{
    font-size:50px;
}

.profile-img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:50%;
    border:4px solid #fff;
}
</style>
</head>
<body>
<div class="container-fluid"><div class="row">

<!--Sidebar --->

<div class="col-md-3 col-lg-2 sidebar p-3 text-center">

        <img src="<?= $lib['L_IMAGEURL']; ?>"
             class="profile-img mb-3">

    <h6 class="mt-2 fs-5">

        <?= $lib['L_NAME']; ?>

    </h6>

    <small class="text-light fs-7">

        Librarian

    </small>

    <hr>

    <a href="?view=dashboard">

        <i class="bi bi-speedometer2 me-2"></i>

        Dashboard

    </a>

    <a href="?view=books">

        <i class="bi bi-book me-2"></i>

        Manage Books

    </a>

    <a href="?view=issued">

        <i class="bi bi-journal-arrow-up me-2"></i>

        Issued Books

    </a>

    <a href="?view=returned">

        <i class="bi bi-journal-check me-2"></i>

        Returned Books

    </a>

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

    <!-- Manage Books -->
    <div class="col-md-3">

        <a href="?view=books" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-book fs-1 text-primary"></i>

                    <h6 class="mt-2">
                        Manage Books
                    </h6>

                </div>

            </div>

        </a>

    </div>

    <!-- Issued Books -->
    <div class="col-md-3">

        <a href="?view=issued" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-journal-arrow-up fs-1 text-success"></i>

                    <h6 class="mt-2">
                        Issued Books
                    </h6>

                </div>

            </div>

        </a>

    </div>

    <!-- Returned Books -->
    <div class="col-md-3">

        <a href="?view=returned" class="card-link">

            <div class="card text-center shadow-sm">

                <div class="card-body">

                    <i class="bi bi-journal-check fs-1 text-warning"></i>

                    <h6 class="mt-2">
                        Returned Books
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

                    <i class="bi bi-box-arrow-right fs-1 text-danger"></i>

                    <h6 class="mt-2">
                        Logout
                    </h6>

                </div>

            </div>

        </a>

    </div>

</div>

<?php } elseif($view==='books'){ ?>

<h4 class="mb-3">Manage Books</h4>
<a href="?view=add_book" class="btn btn-primary mb-3">Add Book</a>
<table class="table table-bordered table-striped">
<thead class="table-dark"><tr>
<th>ID</th><th>Name</th><th>Author</th><th>Action</th>
</tr></thead>
<tbody>
<?php $r=mysqli_query($conn,"SELECT * FROM Book_Details");
while($b=mysqli_fetch_assoc($r)){ ?>
<tr>
<td><?= $b['BOOK_ID']; ?></td>
<td><?= $b['BOOK_NAME']; ?></td>
<td><?= $b['BOOK_AUTHOR']; ?></td>
<td>
<a href="?view=edit_book&id=<?= $b['BOOK_ID']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?delete_book=<?= $b['BOOK_ID']; ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Delete this book?')">Delete</a>
</td>
</tr>
<?php } ?>
</tbody></table>

<?php } elseif($view==='add_book'){ ?>

<h4 class="mb-4">Add Book</h4>
<form method="post">
<div class="row g-3">
<div class="col-md-4"><input name="book_id" class="form-control" placeholder="Book ID" required></div>
<div class="col-md-4"><input name="book_name" class="form-control" placeholder="Book Name" required></div>
<div class="col-md-4"><input name="book_author" class="form-control" placeholder="Author" required></div>
</div>
<div class="mt-4">
<button name="add_book" class="btn btn-success">Save</button>
<a href="?view=books" class="btn btn-secondary">Cancel</a>
</div>
</form>

<?php } elseif($view==='edit_book'){
$b=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM Book_Details WHERE BOOK_ID='{$_GET['id']}'"));
?>

<h4 class="mb-4">Edit Book</h4>
<form method="post">
<input type="hidden" name="book_id" value="<?= $b['BOOK_ID']; ?>">
<div class="row g-3">
<div class="col-md-6"><input name="book_name" class="form-control" value="<?= $b['BOOK_NAME']; ?>" required></div>
<div class="col-md-6"><input name="book_author" class="form-control" value="<?= $b['BOOK_AUTHOR']; ?>" required></div>
</div>
<div class="mt-4">
<button name="update_book" class="btn btn-success">Update</button>
<a href="?view=books" class="btn btn-secondary">Cancel</a>
</div>
</form>

<?php } elseif($view==='issued'){ ?>

<h4 class="mb-3">Issued Books</h4>
<a href="?view=add_issue" class="btn btn-primary mb-3">Issue Book</a>
<table class="table table-bordered table-striped">
<thead class="table-dark"><tr>
<th>Student</th><th>Semester</th><th>Book</th><th>Issue Date</th><th>Action</th>
</tr></thead>
<tbody>
<?php
$q=mysqli_query($conn,"
SELECT i.Issued_Id,s.s_name,s.s_sem,b.BOOK_NAME,i.ISSUE_DATE
FROM Issued_Books i
JOIN student s ON s.s_id=i.S_ID
JOIN Book_Details b ON b.BOOK_ID=i.BOOK_ID
WHERE i.STATUS='ISSUED'");
while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $r['s_name']; ?></td>
<td><?= $r['s_sem']; ?></td>
<td><?= $r['BOOK_NAME']; ?></td>
<td><?= $r['ISSUE_DATE']; ?></td>
<td>
<form method="post">
<input type="hidden" name="issue_id" value="<?= $r['Issued_Id']; ?>">
<button name="return_book" class="btn btn-success btn-sm">Return</button>
</form>
</td>
</tr>
<?php } ?>
</tbody></table>

<?php } elseif($view==='add_issue'){ ?>

<h4 class="mb-4">Issue Book</h4>

<form method="post">
<label class="form-label">Select Semester</label>
<select name="semester" class="form-select mb-3" onchange="this.form.submit()" required>
<option value="">Select Semester</option>
<?php for($i=1;$i<=6;$i++){ ?>
<option value="<?= $i ?>" <?= ($semester==$i?'selected':'') ?>>Semester <?= $i ?></option>
<?php } ?>
</select>
</form>

<?php if($semester){ ?>
<form method="post">
<input type="hidden" name="semester" value="<?= $semester; ?>">
<div class="row g-3">
<div class="col-md-6">
<label>Student</label>
<select name="student_id" class="form-select" required>
<option value="">Select Student</option>
<?php
$s=mysqli_query($conn,"SELECT s_id,s_name FROM student WHERE s_sem='$semester'");
while($st=mysqli_fetch_assoc($s)){
echo "<option value='{$st['s_id']}'>{$st['s_name']}</option>";
}
?>
</select>
</div>
<div class="col-md-6">
<label>Book</label>
<select name="book_id" class="form-select" required>
<option value="">Select Book</option>
<?php
$b=mysqli_query($conn,"SELECT * FROM Book_Details");
while($bk=mysqli_fetch_assoc($b)){
echo "<option value='{$bk['BOOK_ID']}'>{$bk['BOOK_NAME']}</option>";
}
?>
</select>
</div>
</div>
<div class="mt-4">
<button name="issue_book" class="btn btn-success">Issue Book</button>
<a href="?view=issued" class="btn btn-secondary">Cancel</a>
</div>
</form>
<?php } ?>

<?php } elseif($view==='returned'){ ?>

<h4 class="mb-3">Returned Books</h4>
<table class="table table-bordered table-striped">
<thead class="table-dark"><tr>
<th>Student</th>
<th>Currunt Semester</th>
<th>Book</th>
<th>Issue Date</th>
<th>Return Date</th>
</tr></thead>
<tbody>
<?php
$q=mysqli_query($conn,"
SELECT 
s.s_name,
s.s_sem,
b.BOOK_NAME,
i.ISSUE_DATE,
r.Return_Date

FROM Returned_Books r

JOIN Issued_Books i 
ON r.Issued_id=i.Issued_Id

JOIN student s 
ON s.s_id=i.S_ID

JOIN Book_Details b 
ON b.BOOK_ID=i.BOOK_ID");
while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $r['s_name']; ?></td>
<td><?= $r['s_sem']; ?></td>
<td><?= $r['BOOK_NAME']; ?></td>
<td><?= $r['ISSUE_DATE']; ?></td>
<td><?= $r['Return_Date']; ?></td>
</tr>
<?php } ?>
</tbody></table>

<?php } ?>

</div>
</div></div>
</body>
</html>
