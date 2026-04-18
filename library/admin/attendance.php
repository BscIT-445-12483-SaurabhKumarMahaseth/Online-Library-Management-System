<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0){ header('location:index.php'); }

// Mark attendance
if(isset($_POST['mark_attendance'])){
  $studentid = strtoupper($_POST['studentid']);
  $status    = $_POST['status']; // P or A
  $adate     = $_POST['adate'];
  $aremark   = isset($_POST['aremark']) ? $_POST['aremark'] : '';

  // Check if already marked today
  $chk = $dbh->prepare("SELECT id FROM tblattendance WHERE StudentID=:sid AND AttendDate=:adate");
  $chk->bindParam(':sid',$studentid,PDO::PARAM_STR);
  $chk->bindParam(':adate',$adate,PDO::PARAM_STR);
  $chk->execute();
  if($chk->rowCount()>0){
    $_SESSION['att_error']="Attendance already marked for this student on selected date.";
  } else {
    $sql="INSERT INTO tblattendance(StudentID,Status,AttendDate,Remark) VALUES(:sid,:status,:adate,:remark)";
    $q=$dbh->prepare($sql);
    $q->bindParam(':sid',$studentid,PDO::PARAM_STR);
    $q->bindParam(':status',$status,PDO::PARAM_STR);
    $q->bindParam(':adate',$adate,PDO::PARAM_STR);
    $q->bindParam(':remark',$aremark,PDO::PARAM_STR);
    $q->execute();
    $_SESSION['att_msg']="Attendance marked successfully!";
  }
  header('location:attendance.php');
  exit;
}

// Delete
if(isset($_GET['del'])){
  $did=intval($_GET['del']);
  $dbh->prepare("DELETE FROM tblattendance WHERE id=:id")->execute([':id'=>$did]);
  $_SESSION['att_msg']="Record deleted.";
  header('location:attendance.php');
  exit;
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
<title>Library | Attendance</title>
<link href="assets/css/bootstrap.css" rel="stylesheet"/>
<link href="assets/css/font-awesome.css" rel="stylesheet"/>
<link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet"/>
<link href="assets/css/style.css" rel="stylesheet"/>
<link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css'/>
<style>
.badge-present  { background:#5cb85c; color:#fff; padding:4px 10px; border-radius:4px; font-size:13px; }
.badge-absent   { background:#d9534f; color:#fff; padding:4px 10px; border-radius:4px; font-size:13px; }
@media print {
  .no-print { display:none !important; }
  .sidebar,.navbar,footer,.footer,section.menu-section { display:none !important; }
  .content-wrapper { margin:0 !important; }
  .print-header { display:block !important; text-align:center; margin-bottom:10px; }
}
.print-header { display:none; }
</style>
</head>
<body>
<?php include('includes/header.php');?>
<div class="content-wrapper">
<div class="container">

<div class="row pad-botm">
  <div class="col-md-12">
    <h4 class="header-line"><i class="fa fa-calendar"></i> Student Attendance</h4>
  </div>
</div>

<?php if(!empty($_SESSION['att_msg'])){ ?>
<div class="alert alert-success no-print">
  <strong>Success:</strong> <?php echo htmlentities($_SESSION['att_msg']); ?>
  <?php $_SESSION['att_msg']=""; ?>
</div>
<?php } ?>
<?php if(!empty($_SESSION['att_error'])){ ?>
<div class="alert alert-danger no-print">
  <strong>Error:</strong> <?php echo htmlentities($_SESSION['att_error']); ?>
  <?php $_SESSION['att_error']=""; ?>
</div>
<?php } ?>

<!-- MARK ATTENDANCE FORM -->
<div class="row no-print">
<div class="col-md-8 col-md-offset-2">
<div class="panel panel-info">
<div class="panel-heading"><b><i class="fa fa-check-square-o"></i> Mark Attendance</b></div>
<div class="panel-body">
<form method="post">
  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label>Student ID <span style="color:red;">*</span></label>
        <input class="form-control" type="text" name="studentid" id="att_studentid" 
               onBlur="getAttStudent()" placeholder="Enter Student ID" required/>
      </div>
      <div id="att_student_info" style="font-size:14px; color:#286090; font-weight:bold; margin-bottom:8px;"></div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label>Date <span style="color:red;">*</span></label>
        <input class="form-control" type="date" name="adate" id="adate" 
               value="<?php echo date('Y-m-d'); ?>" required/>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label>Status <span style="color:red;">*</span></label><br/>
        <label class="radio-inline">
          <input type="radio" name="status" value="P" required/> 
          <span style="color:green; font-weight:bold;">&#10003; Present</span>
        </label>
        &nbsp;&nbsp;&nbsp;
        <label class="radio-inline">
          <input type="radio" name="status" value="A"/>
          <span style="color:red; font-weight:bold;">&#10007; Absent</span>
        </label>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label>Remark</label>
        <input class="form-control" type="text" name="aremark" placeholder="Optional remark"/>
      </div>
    </div>
  </div>
  <button type="submit" name="mark_attendance" class="btn btn-success">
    <i class="fa fa-save"></i> Mark Attendance
  </button>
</form>
</div>
</div>
</div>
</div>

<!-- ATTENDANCE RECORDS TABLE -->
<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-heading">
  <b><i class="fa fa-list"></i> Attendance Records</b>
  <button onclick="window.print()" class="btn btn-warning btn-xs pull-right no-print">
    <i class="fa fa-print"></i> Print
  </button>
</div>
<div class="panel-body">

<!-- Filter -->
<div class="row no-print" style="margin-bottom:10px;">
  <div class="col-md-4">
    <input type="text" id="filterStudent" class="form-control" placeholder="Filter by Student ID..."/>
  </div>
  <div class="col-md-3">
    <input type="date" id="filterDate" class="form-control" placeholder="Filter by date"/>
  </div>
  <div class="col-md-2">
    <select id="filterStatus" class="form-control">
      <option value="">All</option>
      <option value="P">Present</option>
      <option value="A">Absent</option>
    </select>
  </div>
  <div class="col-md-2">
    <button onclick="applyFilter()" class="btn btn-primary btn-block">
      <i class="fa fa-filter"></i> Filter
    </button>
  </div>
  <div class="col-md-1">
    <button onclick="clearFilter()" class="btn btn-default btn-block">Clear</button>
  </div>
</div>

<div class="print-header">
  <h3>Library Attendance Report</h3>
  <p>Printed on: <?php echo date('d-m-Y H:i'); ?></p>
</div>

<div class="table-responsive">
<table class="table table-striped table-bordered table-hover" id="attTable">
  <thead>
    <tr>
      <th>#</th>
      <th>Student ID</th>
      <th>Student Name</th>
      <th>Date</th>
      <th>Status</th>
      <th>Remark</th>
      <th class="no-print">Action</th>
    </tr>
  </thead>
  <tbody>
<?php
$sql="SELECT tblattendance.*,tblstudents.FullName 
      FROM tblattendance 
      LEFT JOIN tblstudents ON tblstudents.StudentId=tblattendance.StudentID
      ORDER BY tblattendance.id DESC";
$q=$dbh->prepare($sql);
$q->execute();
$rows=$q->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
foreach($rows as $r){
?>
  <tr>
    <td><?php echo $cnt++; ?></td>
    <td><?php echo htmlentities($r->StudentID); ?></td>
    <td><?php echo htmlentities($r->FullName ?? 'N/A'); ?></td>
    <td><?php echo htmlentities($r->AttendDate); ?></td>
    <td>
      <?php if($r->Status=='P'){ ?>
        <span class="badge-present">&#10003; Present</span>
      <?php } else { ?>
        <span class="badge-absent">&#10007; Absent</span>
      <?php } ?>
    </td>
    <td><?php echo htmlentities($r->Remark ?? ''); ?></td>
    <td class="no-print">
      <a href="?del=<?php echo $r->id; ?>" onclick="return confirm('Delete this record?')" 
         class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</a>
    </td>
  </tr>
<?php } ?>
  </tbody>
</table>
</div>

</div>
</div>
</div>
</div>

</div>
</div>
<?php include('includes/footer.php');?>
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/dataTables/jquery.dataTables.js"></script>
<script src="assets/js/dataTables/dataTables.bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
<script>
$(document).ready(function(){
  $('#attTable').DataTable({ "order": [[0,"desc"]] });
});

function getAttStudent(){
  var sid=$("#att_studentid").val();
  if(!sid) return;
  $.ajax({
    url:"get_student.php",
    data:'studentid='+sid,
    type:"POST",
    success:function(data){ $("#att_student_info").html(data); }
  });
}

function applyFilter(){
  var sid   = $("#filterStudent").val().toLowerCase();
  var date  = $("#filterDate").val();
  var stat  = $("#filterStatus").val();
  $("#attTable tbody tr").each(function(){
    var rowSid  = $(this).find("td:eq(1)").text().toLowerCase();
    var rowDate = $(this).find("td:eq(3)").text();
    var rowStat = $(this).find("td:eq(4)").text().trim().indexOf("Present")>=0 ? "P" : "A";
    var show = true;
    if(sid  && rowSid.indexOf(sid)<0)   show=false;
    if(date && rowDate.indexOf(date)<0) show=false;
    if(stat && rowStat!=stat)           show=false;
    $(this).toggle(show);
  });
}
function clearFilter(){
  $("#filterStudent,#filterDate").val("");
  $("#filterStatus").val("");
  $("#attTable tbody tr").show();
}
</script>
</body>
</html>
