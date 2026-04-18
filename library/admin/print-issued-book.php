<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0){
    header('location:index.php');
}
$rid=intval($_GET['rid']);
$sql = "SELECT tblstudents.StudentId, tblstudents.FullName, tblstudents.EmailId,
        tblstudents.MobileNumber, tblbooks.BookName, tblbooks.ISBNNumber,
        tblissuedbookdetails.IssuesDate, tblissuedbookdetails.ReturnDate,
        tblissuedbookdetails.id as rid, tblissuedbookdetails.fine,
        tblissuedbookdetails.RetrunStatus, tblbooks.id as bid,
        tblissuedbookdetails.remark,
        IFNULL(tblissuedbookdetails.fees, 0) as fees
        FROM tblissuedbookdetails 
        JOIN tblstudents ON tblstudents.StudentId=tblissuedbookdetails.StudentId 
        JOIN tblbooks ON tblbooks.id=tblissuedbookdetails.BookId 
        WHERE tblissuedbookdetails.id=:rid";
$query = $dbh->prepare($sql);
$query->bindParam(':rid',$rid,PDO::PARAM_STR);
$query->execute();
$result=$query->fetch(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Book Issue Receipt</title>
<style>
  body { font-family: Arial, sans-serif; margin: 30px; color: #333; }
  .receipt-box { max-width: 600px; margin: 0 auto; border: 2px solid #333; padding: 20px; }
  .receipt-header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 15px; }
  .receipt-header h2 { margin: 0; font-size: 22px; }
  .receipt-header p { margin: 3px 0; font-size: 13px; color: #555; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  table td { padding: 7px 5px; font-size: 13px; border-bottom: 1px dashed #ccc; }
  table td:first-child { font-weight: bold; width: 45%; }
  .section-title { background: #f0f0f0; font-weight: bold; padding: 6px 5px; margin-top: 10px; font-size: 13px; }
  .fees-row td { font-size: 15px; font-weight: bold; color: #006600; }
  .footer-note { margin-top: 20px; font-size: 11px; color: #777; text-align: center; }
  .print-btn { text-align: center; margin-bottom: 20px; }
  .print-btn button { padding: 8px 20px; background: #5bc0de; color: #fff; border: none; cursor: pointer; border-radius: 4px; font-size: 14px; }
  @media print { .print-btn { display: none; } }
</style>
</head>
<body>
<div class="print-btn">
  <button onclick="window.print()">&#128438; Print Receipt</button>
  &nbsp;
  <button onclick="window.close()">Close</button>
</div>

<div class="receipt-box">
  <div class="receipt-header">
    <h2>&#128218; Online Library Management</h2>
    <p>Book Issue Receipt</p>
    <p>Receipt No: #<?php echo str_pad($result->rid, 6, '0', STR_PAD_LEFT); ?> &nbsp;|&nbsp; Date: <?php echo date('d-m-Y'); ?></p>
  </div>

  <div class="section-title">&#128100; Student Details</div>
  <table>
    <tr><td>Student ID</td><td><?php echo htmlentities($result->StudentId); ?></td></tr>
    <tr><td>Student Name</td><td><?php echo htmlentities($result->FullName); ?></td></tr>
    <tr><td>Email</td><td><?php echo htmlentities($result->EmailId); ?></td></tr>
    <tr><td>Mobile</td><td><?php echo htmlentities($result->MobileNumber); ?></td></tr>
  </table>

  <div class="section-title">&#128196; Book Details</div>
  <table>
    <tr><td>Book Name</td><td><?php echo htmlentities($result->BookName); ?></td></tr>
    <tr><td>ISBN Number</td><td><?php echo htmlentities($result->ISBNNumber); ?></td></tr>
    <tr><td>Issue Date</td><td><?php echo htmlentities($result->IssuesDate); ?></td></tr>
    <tr><td>Return Date</td><td><?php echo ($result->ReturnDate ? htmlentities($result->ReturnDate) : '<span style="color:red;">Not Returned Yet</span>'); ?></td></tr>
    <tr><td>Remark</td><td><?php echo htmlentities($result->remark); ?></td></tr>
  </table>

  <div class="section-title">&#128176; Payment Details</div>
  <table>
    <tr class="fees-row"><td>Library Fees</td><td>Rs. <?php echo number_format($result->fees, 2); ?></td></tr>
    <?php if($result->fine): ?>
    <tr class="fees-row"><td>Fine (Late Return)</td><td>Rs. <?php echo number_format($result->fine, 2); ?></td></tr>
    <tr class="fees-row"><td>Total Amount</td><td>Rs. <?php echo number_format($result->fees + $result->fine, 2); ?></td></tr>
    <?php endif; ?>
    <tr><td>Return Status</td><td><?php echo ($result->RetrunStatus == 1 ? '<span style="color:green;font-weight:bold;">Returned</span>' : '<span style="color:red;font-weight:bold;">Pending</span>'); ?></td></tr>
  </table>

  <div class="footer-note">
    This is a computer generated receipt. No signature required.<br>
    Thank you for using the library!
  </div>
</div>
</body>
</html>
