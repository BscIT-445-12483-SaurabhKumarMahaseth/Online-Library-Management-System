<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{ 
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Online Library Management System | Manage Issued Books</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
<style>
@media print {
  .no-print { display: none !important; }
  .sidebar, nav, .navbar, footer, .footer { display: none !important; }
  .content-wrapper { margin: 0 !important; }
  body { font-size: 12px; }
  h4.header-line { font-size: 18px; font-weight: bold; text-align: center; margin-bottom: 10px; }
  .print-title { display: block !important; text-align: center; margin-bottom: 15px; font-size: 22px; font-weight: bold; }
}
.print-title { display: none; }
</style>
</head>
<body>
<?php include('includes/header.php');?>
    <div class="content-wrapper">
         <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">Manage Issued Books</h4>
    </div>
     <div class="row">
    <?php if($_SESSION['error']!=""){?>
<div class="col-md-6">
<div class="alert alert-danger">
 <strong>Error :</strong> 
 <?php echo htmlentities($_SESSION['error']);?>
<?php echo htmlentities($_SESSION['error']="");?>
</div>
</div>
<?php } ?>
<?php if($_SESSION['msg']!=""){?>
<div class="col-md-6">
<div class="alert alert-success">
 <strong>Success :</strong> 
 <?php echo htmlentities($_SESSION['msg']);?>
<?php echo htmlentities($_SESSION['msg']="");?>
</div>
</div>
<?php } ?>
<?php if($_SESSION['delmsg']!=""){?>
<div class="col-md-6">
<div class="alert alert-success">
 <strong>Success :</strong> 
 <?php echo htmlentities($_SESSION['delmsg']);?>
<?php echo htmlentities($_SESSION['delmsg']="");?>
</div>
</div>
<?php } ?>
</div>

        </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                          Issued Books
                          <!-- ===== PRINT BUTTON ===== -->
                          <button onclick="window.print()" class="btn btn-success btn-xs pull-right no-print">
                            <i class="fa fa-print"></i> Print List
                          </button>
                          <!-- ========================= -->
                        </div>
                        <div class="panel-body">
                          <!-- Print header (shown only when printing) -->
                          <div class="print-title">Library Issued Books Report</div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Student Name</th>
                                            <th>Book Name</th>
                                            <th>ISBN</th>
                                            <th>Fees (Rs.)</th>
                                            <th>Issued Date</th>
                                            <th>Return Date</th>
                                            <th class="no-print">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php 
$sql = "SELECT tblstudents.FullName,tblbooks.BookName,tblbooks.ISBNNumber,
        tblissuedbookdetails.IssuesDate,tblissuedbookdetails.ReturnDate,
        tblissuedbookdetails.id as rid,
        IFNULL(tblissuedbookdetails.fees, 0) as fees
        FROM tblissuedbookdetails 
        JOIN tblstudents ON tblstudents.StudentId=tblissuedbookdetails.StudentId 
        JOIN tblbooks ON tblbooks.id=tblissuedbookdetails.BookId 
        ORDER BY tblissuedbookdetails.id DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{?>                                      
                                        <tr class="odd gradeX">
                                            <td class="center"><?php echo htmlentities($cnt);?></td>
                                            <td class="center"><?php echo htmlentities($result->FullName);?></td>
                                            <td class="center"><?php echo htmlentities($result->BookName);?></td>
                                            <td class="center"><?php echo htmlentities($result->ISBNNumber);?></td>
                                            <td class="center">Rs. <?php echo htmlentities(number_format($result->fees,2));?></td>
                                            <td class="center"><?php echo htmlentities($result->IssuesDate);?></td>
                                            <td class="center">
                                            <?php if($result->ReturnDate==""){
                                                echo "<span style='color:red;'>Not Returned Yet</span>";
                                            } else {
                                                echo htmlentities($result->ReturnDate);
                                            }?>
                                            </td>
                                            <td class="center no-print">
                                            <a href="update-issue-bookdeails.php?rid=<?php echo htmlentities($result->rid);?>">
                                              <button class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit</button>
                                            </a>
                                            <button onclick="printSingleRecord(<?php echo $result->rid; ?>)" class="btn btn-warning btn-xs">
                                              <i class="fa fa-print"></i> Print
                                            </button>
                                            </td>
                                        </tr>
<?php $cnt=$cnt+1;}} ?>                                      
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
        $('#dataTables-example').DataTable();
    });
    function printSingleRecord(rid) {
        window.open('print-issued-book.php?rid='+rid, '_blank', 'width=800,height=600');
    }
    </script>
</body>
</html>
<?php } ?>
