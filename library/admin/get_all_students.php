<?php
require_once("includes/config.php");
$sql = "SELECT StudentId, FullName, EmailId, MobileNumber FROM tblstudents WHERE Status=1 ORDER BY FullName";
$q = $dbh->prepare($sql);
$q->execute();
$rows = $q->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows);
