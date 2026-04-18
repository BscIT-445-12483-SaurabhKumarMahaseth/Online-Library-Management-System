<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0){ header('location:index.php'); }

if(isset($_POST['issue'])){
  $studentid = strtoupper($_POST['studentid']);
  $bookid    = $_POST['bookid'];
  $aremark   = $_POST['aremark'];
  $afees     = isset($_POST['fees']) ? floatval($_POST['fees']) : 0;
  $aqty      = intval($_POST['aqty']);
  if($aqty > 0){
    $sql = "INSERT INTO tblissuedbookdetails(StudentID,BookId,remark,fees) VALUES(:sid,:bid,:rem,:fees)";
    $q = $dbh->prepare($sql);
    $q->bindParam(':sid',$studentid); $q->bindParam(':bid',$bookid);
    $q->bindParam(':rem',$aremark);   $q->bindParam(':fees',$afees);
    $q->execute();
    $lid = $dbh->lastInsertId();
    if($lid){ $_SESSION['msg']="Book issued successfully!"; $_SESSION['last_issue_id']=$lid; }
    else     { $_SESSION['error']="Something went wrong!"; }
  } else {
    $_SESSION['error']="Book not available!";
  }
  header('location:manage-issued-books.php'); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Issue Book | Library</title>
<link href="assets/css/bootstrap.css" rel="stylesheet"/>
<link href="assets/css/font-awesome.css" rel="stylesheet"/>
<link href="assets/css/style.css" rel="stylesheet"/>
<link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700' rel='stylesheet'/>
<style>
body { background:#f0f2f5; }
.issue-card { background:#fff; border-radius:10px; box-shadow:0 2px 15px rgba(0,0,0,0.08); padding:30px; margin-top:20px; }
.step-badge { background:#9170E4; color:#fff; border-radius:50%; width:28px; height:28px; display:inline-flex; align-items:center; justify-content:center; font-weight:bold; margin-right:8px; font-size:13px; }
.student-card { background:#e8f4fd; border:1px solid #bee3f8; border-radius:8px; padding:12px 15px; margin-top:8px; display:none; }
.student-card .name { font-size:17px; font-weight:700; color:#2c5282; }
.student-card .info { font-size:13px; color:#555; margin-top:3px; }
.book-result-card { background:#f0fff4; border:1px solid #9ae6b4; border-radius:8px; padding:12px 15px; margin-top:10px; }
.book-result-card img { width:60px; height:75px; object-fit:cover; border-radius:4px; }
.book-result-card .book-title { font-size:15px; font-weight:700; color:#276749; }
.book-result-card .book-meta { font-size:12px; color:#555; }
.qty-badge { font-size:13px; font-weight:600; }
.qty-ok  { color:#276749; } 
.qty-no  { color:#c53030; }
.fees-box { background:#fffbea; border:1px solid #f6e05e; border-radius:8px; padding:15px; margin-top:10px; }
.section-title { font-size:13px; font-weight:700; color:#6b46c1; text-transform:uppercase; letter-spacing:1px; margin-bottom:10px; margin-top:20px; border-bottom:2px solid #e9e3ff; padding-bottom:5px; }
.btn-issue { background:#9170E4; color:#fff; border:none; padding:12px 35px; font-size:15px; font-weight:600; border-radius:6px; width:100%; margin-top:15px; }
.btn-issue:hover { background:#7c5cbf; color:#fff; }
.btn-issue:disabled { background:#ccc; cursor:not-allowed; }
.students-dropdown { position:absolute; z-index:999; background:#fff; border:1px solid #ddd; border-radius:6px; width:100%; max-height:220px; overflow-y:auto; box-shadow:0 4px 12px rgba(0,0,0,0.1); display:none; }
.students-dropdown .s-item { padding:10px 15px; cursor:pointer; border-bottom:1px solid #f0f0f0; }
.students-dropdown .s-item:hover { background:#f0ebff; }
.students-dropdown .s-item .sid { font-weight:700; color:#6b46c1; font-size:13px; }
.students-dropdown .s-item .sname { font-size:14px; color:#333; }
@media print { .no-print{display:none!important;} }
</style>
</head>
<body>
<?php include('includes/header.php'); ?>
<div class="content-wrapper">
<div class="container">
<div class="row pad-botm">
  <div class="col-md-12">
    <h4 class="header-line"><i class="fa fa-book"></i> Issue a New Book</h4>
  </div>
</div>

<div class="row">
<div class="col-md-8 col-md-offset-2">
<div class="issue-card">

<form method="post" id="issueForm">

<!-- STEP 1: Student -->
<div class="section-title"><span class="step-badge">1</span> Select Student</div>
<div class="form-group" style="position:relative;">
  <div class="input-group">
    <span class="input-group-addon" style="background:#9170E4;color:#fff;"><i class="fa fa-user"></i></span>
    <input class="form-control" type="text" id="studentSearch" 
           placeholder="Student ID ya naam type karo..." autocomplete="off"
           style="border-color:#9170E4;"/>
  </div>
  <div class="students-dropdown" id="studentsDropdown"></div>
</div>
<input type="hidden" name="studentid" id="studentid"/>
<div class="student-card" id="studentCard">
  <div class="name" id="sc_name"></div>
  <div class="info"><i class="fa fa-id-card"></i> <span id="sc_sid"></span> &nbsp;|&nbsp; <i class="fa fa-envelope"></i> <span id="sc_email"></span> &nbsp;|&nbsp; <i class="fa fa-phone"></i> <span id="sc_mobile"></span></div>
</div>

<!-- STEP 2: Book -->
<div class="section-title"><span class="step-badge">2</span> Search Book</div>
<div class="form-group">
  <div class="input-group">
    <span class="input-group-addon" style="background:#9170E4;color:#fff;"><i class="fa fa-search"></i></span>
    <input class="form-control" type="text" id="bookSearch" 
           placeholder="ISBN ya book title type karo..." autocomplete="off"
           style="border-color:#9170E4;"/>
    <span class="input-group-btn">
      <button type="button" class="btn btn-primary" onclick="searchBook()" style="background:#9170E4;border-color:#9170E4;">
        <i class="fa fa-search"></i> Search
      </button>
    </span>
  </div>
</div>
<input type="hidden" name="bookid" id="bookid"/>
<input type="hidden" name="aqty"   id="aqty" value="0"/>
<div id="bookResult"></div>

<!-- STEP 3: Fees & Remark -->
<div class="section-title"><span class="step-badge">3</span> Fees & Remark</div>
<div class="fees-box">
<div class="row">
  <div class="col-md-6">
    <div class="form-group">
      <label><i class="fa fa-inr"></i> Library Fees (Rs.) <span style="color:red;">*</span></label>
      <input class="form-control" type="number" name="fees" id="fees" 
             min="0" step="1" value="0" required style="font-size:18px;font-weight:700;color:#276749;"/>
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group">
      <label><i class="fa fa-comment"></i> Remark</label>
      <input class="form-control" type="text" name="aremark" id="aremark" 
             placeholder="NA" value="NA"/>
    </div>
  </div>
</div>
</div>

<button type="submit" name="issue" id="submitBtn" class="btn-issue" disabled>
  <i class="fa fa-check-circle"></i> Issue Book
</button>

</form>
</div>
</div>
</div><!-- row -->
</div>
</div>
<?php include('includes/footer.php'); ?>
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
<script>
// Load all students on page load for dropdown
var allStudents = [];
$.ajax({
  url: 'get_all_students.php',
  type: 'POST',
  success: function(data){
    try { allStudents = JSON.parse(data); } catch(e){}
  }
});

// Student search
$('#studentSearch').on('input', function(){
  var q = $(this).val().toLowerCase().trim();
  if(q.length < 1){ $('#studentsDropdown').hide(); return; }
  var html = '';
  var count = 0;
  $.each(allStudents, function(i, s){
    if((s.StudentId.toLowerCase().indexOf(q)>=0 || s.FullName.toLowerCase().indexOf(q)>=0) && count<8){
      html += '<div class="s-item" onclick="selectStudent(\''+s.StudentId+'\',\''+s.FullName+'\',\''+s.EmailId+'\',\''+s.MobileNumber+'\')">'
             +'<div class="sid">'+s.StudentId+'</div>'
             +'<div class="sname">'+s.FullName+'</div>'
             +'</div>';
      count++;
    }
  });
  if(html){
    $('#studentsDropdown').html(html).show();
  } else {
    $('#studentsDropdown').html('<div class="s-item" style="color:#999;">No student found</div>').show();
  }
});

function selectStudent(sid, name, email, mobile){
  $('#studentid').val(sid);
  $('#studentSearch').val(sid + ' - ' + name);
  $('#studentsDropdown').hide();
  $('#sc_name').text(name);
  $('#sc_sid').text(sid);
  $('#sc_email').text(email);
  $('#sc_mobile').text(mobile);
  $('#studentCard').show();
  checkReady();
}

$(document).click(function(e){
  if(!$(e.target).closest('#studentSearch,#studentsDropdown').length)
    $('#studentsDropdown').hide();
});

// Book search
$('#bookSearch').keypress(function(e){ if(e.which==13){ e.preventDefault(); searchBook(); } });

function searchBook(){
  var q = $('#bookSearch').val().trim();
  if(!q){ alert('Book ISBN ya title daalo!'); return; }
  $('#bookResult').html('<p style="color:#888;"><i class="fa fa-spinner fa-spin"></i> Searching...</p>');
  $.ajax({
    url: 'get_book.php',
    data: 'bookid='+encodeURIComponent(q),
    type: 'POST',
    success: function(data){
      $('#bookResult').html(data);
      // wire up radio buttons
      $('input[name="bookid"]').change(function(){
        $('#bookid').val($(this).val());
        $('#aqty').val($(this).siblings('input[name="aqty"]').val());
        checkReady();
      });
    }
  });
}

function checkReady(){
  var sid = $('#studentid').val();
  var bid = $('#bookid').val();
  if(sid && bid){
    $('#submitBtn').prop('disabled', false);
  }
}
</script>
</body>
</html>
