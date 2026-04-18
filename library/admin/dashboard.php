<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0){ header('location:index.php'); }

// Stats
$totalBooks   = $dbh->query("SELECT COUNT(id) FROM tblbooks")->fetchColumn();
$totalStudents= $dbh->query("SELECT COUNT(id) FROM tblstudents WHERE Status=1")->fetchColumn();
$issuedBooks  = $dbh->query("SELECT COUNT(id) FROM tblissuedbookdetails WHERE RetrunStatus IS NULL OR RetrunStatus=''")->fetchColumn();
$totalAuthors = $dbh->query("SELECT COUNT(id) FROM tblauthors")->fetchColumn();
$totalCats    = $dbh->query("SELECT COUNT(id) FROM tblcategory")->fetchColumn();
$totalFeesColl= $dbh->query("SELECT IFNULL(SUM(fees),0) FROM tblissuedbookdetails")->fetchColumn();
$feesDues     = $dbh->query("SELECT IFNULL(SUM(fees),0) FROM tblissuedbookdetails WHERE (RetrunStatus IS NULL OR RetrunStatus='') AND fees>0")->fetchColumn();
$feesPaid     = $dbh->query("SELECT IFNULL(SUM(fees),0) FROM tblissuedbookdetails WHERE RetrunStatus=1")->fetchColumn();

// Students with dues (fees>0 and book not returned)
$duesSql = "SELECT tblstudents.StudentId, tblstudents.FullName, tblstudents.MobileNumber,
            SUM(tblissuedbookdetails.fees) as total_fees,
            COUNT(tblissuedbookdetails.id) as books_count
            FROM tblissuedbookdetails
            JOIN tblstudents ON tblstudents.StudentId = tblissuedbookdetails.StudentID
            WHERE (tblissuedbookdetails.RetrunStatus IS NULL OR tblissuedbookdetails.RetrunStatus='')
            AND tblissuedbookdetails.fees > 0
            GROUP BY tblstudents.StudentId
            ORDER BY total_fees DESC";
$duesQ = $dbh->prepare($duesSql);
$duesQ->execute();
$duesStudents = $duesQ->fetchAll(PDO::FETCH_OBJ);

// Students who PAID (returned books with fees)
$paidSql = "SELECT tblstudents.StudentId, tblstudents.FullName, tblstudents.MobileNumber,
            SUM(tblissuedbookdetails.fees) as total_fees,
            MAX(tblissuedbookdetails.ReturnDate) as last_return
            FROM tblissuedbookdetails
            JOIN tblstudents ON tblstudents.StudentId = tblissuedbookdetails.StudentID
            WHERE tblissuedbookdetails.RetrunStatus=1 AND tblissuedbookdetails.fees > 0
            GROUP BY tblstudents.StudentId
            ORDER BY last_return DESC LIMIT 10";
$paidQ = $dbh->prepare($paidSql);
$paidQ->execute();
$paidStudents = $paidQ->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Dashboard | Library</title>
<link href="assets/css/bootstrap.css" rel="stylesheet"/>
<link href="assets/css/font-awesome.css" rel="stylesheet"/>
<link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet"/>
<link href="assets/css/style.css" rel="stylesheet"/>
<link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700' rel='stylesheet'/>
<style>
body { background:#f0f2f5; }
.stat-card { border-radius:10px; padding:20px 15px; text-align:center; margin-bottom:20px; color:#fff; box-shadow:0 3px 10px rgba(0,0,0,0.15); transition:transform 0.2s; cursor:pointer; text-decoration:none; display:block; }
.stat-card:hover { transform:translateY(-3px); text-decoration:none; color:#fff; }
.stat-card i   { font-size:38px; margin-bottom:8px; opacity:0.9; }
.stat-card h2  { font-size:32px; font-weight:800; margin:0; }
.stat-card p   { margin:0; font-size:13px; opacity:0.9; font-weight:600; letter-spacing:0.5px; }
.bg-purple  { background:linear-gradient(135deg,#9170E4,#6b46c1); }
.bg-blue    { background:linear-gradient(135deg,#3498db,#2980b9); }
.bg-orange  { background:linear-gradient(135deg,#f39c12,#e67e22); }
.bg-green   { background:linear-gradient(135deg,#27ae60,#2ecc71); }
.bg-red     { background:linear-gradient(135deg,#e74c3c,#c0392b); }
.bg-teal    { background:linear-gradient(135deg,#1abc9c,#16a085); }
.fees-summary { background:#fff; border-radius:10px; padding:20px; margin-bottom:20px; box-shadow:0 2px 10px rgba(0,0,0,0.07); }
.fees-summary h5 { font-weight:700; color:#444; border-bottom:2px solid #9170E4; padding-bottom:8px; }
.fee-item { display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px dashed #eee; }
.fee-item .label { color:#666; font-size:14px; }
.fee-item .value { font-size:16px; font-weight:700; }
.section-card { background:#fff; border-radius:10px; padding:20px; margin-bottom:20px; box-shadow:0 2px 10px rgba(0,0,0,0.07); }
.section-card h5 { font-weight:700; color:#444; border-bottom:2px solid #9170E4; padding-bottom:8px; margin-bottom:15px; }
.due-badge  { background:#ffe0e0; color:#c0392b; padding:3px 8px; border-radius:4px; font-size:12px; font-weight:700; }
.paid-badge { background:#d4edda; color:#155724; padding:3px 8px; border-radius:4px; font-size:12px; font-weight:700; }
@media print {
  .no-print { display:none !important; }
  nav,.navbar,section.menu-section,footer { display:none !important; }
  .content-wrapper { margin:0 !important; }
  body { background:#fff !important; }
}
</style>
</head>
<body>
<?php include('includes/header.php'); ?>
<div class="content-wrapper">
<div class="container">

<div class="row pad-botm">
  <div class="col-md-8">
    <h4 class="header-line"><i class="fa fa-dashboard"></i> Admin Dashboard</h4>
  </div>
  <div class="col-md-4 text-right no-print" style="padding-top:15px;">
    <button onclick="window.print()" class="btn btn-default btn-sm">
      <i class="fa fa-print"></i> Print Dashboard
    </button>
  </div>
</div>

<!-- STAT CARDS ROW 1 -->
<div class="row">
  <div class="col-md-2 col-sm-4 col-xs-6">
    <a href="manage-books.php" class="stat-card bg-purple">
      <i class="fa fa-book"></i><h2><?php echo $totalBooks; ?></h2><p>Total Books</p>
    </a>
  </div>
  <div class="col-md-2 col-sm-4 col-xs-6">
    <a href="reg-students.php" class="stat-card bg-blue">
      <i class="fa fa-users"></i><h2><?php echo $totalStudents; ?></h2><p>Total Students</p>
    </a>
  </div>
  <div class="col-md-2 col-sm-4 col-xs-6">
    <a href="manage-issued-books.php" class="stat-card bg-orange">
      <i class="fa fa-book"></i><h2><?php echo $issuedBooks; ?></h2><p>Books Issued</p>
    </a>
  </div>
  <div class="col-md-2 col-sm-4 col-xs-6">
    <a href="manage-authors.php" class="stat-card bg-green">
      <i class="fa fa-user"></i><h2><?php echo $totalAuthors; ?></h2><p>Authors</p>
    </a>
  </div>
  <div class="col-md-2 col-sm-4 col-xs-6">
    <a href="manage-categories.php" class="stat-card bg-teal">
      <i class="fa fa-tags"></i><h2><?php echo $totalCats; ?></h2><p>Categories</p>
    </a>
  </div>
  <div class="col-md-2 col-sm-4 col-xs-6">
    <a href="attendance.php" class="stat-card bg-red">
      <i class="fa fa-calendar"></i><h2><?php echo count($duesStudents); ?></h2><p>Fees Due</p>
    </a>
  </div>
</div>

<!-- FEES SUMMARY + DUES TABLE -->
<div class="row">

  <!-- Fees Summary -->
  <div class="col-md-4">
    <div class="fees-summary">
      <h5><i class="fa fa-inr"></i> Fees Summary</h5>
      <div class="fee-item">
        <span class="label">Total Collected</span>
        <span class="value" style="color:#27ae60;">Rs. <?php echo number_format($totalFeesColl,2); ?></span>
      </div>
      <div class="fee-item">
        <span class="label">Dues Pending</span>
        <span class="value" style="color:#e74c3c;">Rs. <?php echo number_format($feesDues,2); ?></span>
      </div>
      <div class="fee-item" style="border:none;">
        <span class="label">Fees After Return</span>
        <span class="value" style="color:#3498db;">Rs. <?php echo number_format($feesPaid,2); ?></span>
      </div>
    </div>

    <!-- Quick Links -->
    <div class="section-card no-print">
      <h5><i class="fa fa-bolt"></i> Quick Actions</h5>
      <a href="issue-book.php"     class="btn btn-block btn-sm" style="background:#9170E4;color:#fff;margin-bottom:6px;"><i class="fa fa-plus"></i> Issue New Book</a>
      <a href="reg-students.php"   class="btn btn-block btn-sm btn-info  margin-bottom:6px;"><i class="fa fa-user-plus"></i> View Students</a>
      <a href="attendance.php"     class="btn btn-block btn-sm btn-success" style="margin-bottom:6px;"><i class="fa fa-calendar-check-o"></i> Attendance</a>
      <a href="manage-issued-books.php" class="btn btn-block btn-sm btn-warning"><i class="fa fa-list"></i> Manage Issued Books</a>
    </div>
  </div>

  <!-- Fees Dues Students -->
  <div class="col-md-8">
    <div class="section-card">
      <h5>
        <i class="fa fa-exclamation-circle" style="color:#e74c3c;"></i> 
        Students with Fees Dues
        <button onclick="window.print()" class="btn btn-xs btn-default pull-right no-print"><i class="fa fa-print"></i> Print</button>
      </h5>
      <?php if(count($duesStudents) > 0): ?>
      <div class="table-responsive">
      <table class="table table-hover table-condensed" style="font-size:13px;">
        <thead style="background:#f8f4ff;">
          <tr>
            <th>#</th><th>Student ID</th><th>Name</th><th>Mobile</th><th>Books</th><th>Dues</th>
          </tr>
        </thead>
        <tbody>
        <?php $cn=1; foreach($duesStudents as $d): ?>
          <tr>
            <td><?php echo $cn++; ?></td>
            <td><b><?php echo htmlentities($d->StudentId); ?></b></td>
            <td><?php echo htmlentities($d->FullName); ?></td>
            <td><?php echo htmlentities($d->MobileNumber); ?></td>
            <td><span class="badge" style="background:#9170E4;"><?php echo $d->books_count; ?></span></td>
            <td><span class="due-badge">Rs. <?php echo number_format($d->total_fees,2); ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      </div>
      <?php else: ?>
        <p style="color:#27ae60; font-weight:600;"><i class="fa fa-check-circle"></i> Koi dues nahi hai! Sab clear hai.</p>
      <?php endif; ?>
    </div>

    <!-- Recently Paid -->
    <div class="section-card">
      <h5><i class="fa fa-check-circle" style="color:#27ae60;"></i> Recently Paid Students</h5>
      <?php if(count($paidStudents) > 0): ?>
      <div class="table-responsive">
      <table class="table table-hover table-condensed" style="font-size:13px;">
        <thead style="background:#f0fff4;">
          <tr><th>#</th><th>Student ID</th><th>Name</th><th>Fees Paid</th><th>Return Date</th></tr>
        </thead>
        <tbody>
        <?php $cn=1; foreach($paidStudents as $p): ?>
          <tr>
            <td><?php echo $cn++; ?></td>
            <td><b><?php echo htmlentities($p->StudentId); ?></b></td>
            <td><?php echo htmlentities($p->FullName); ?></td>
            <td><span class="paid-badge">Rs. <?php echo number_format($p->total_fees,2); ?></span></td>
            <td><?php echo htmlentities(date('d-m-Y', strtotime($p->last_return))); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      </div>
      <?php else: ?>
        <p style="color:#888;">Abhi koi payment nahi hui.</p>
      <?php endif; ?>
    </div>
  </div>

</div><!-- row -->
</div>
</div>
<?php include('includes/footer.php'); ?>
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>
