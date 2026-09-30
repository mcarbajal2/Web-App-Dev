<!--
 CSCI 6433 - Assignment 6
 Oct 6, 2026
 Mina Carbajal
-->
<html>
<head>
<style>
    h1, form{
        text-align: center;
    }
    table, td, th{
        border: 3px solid red;
        border-collapse: collapse;
        font-size: 30px;
        margin: auto;
    }
</style>
</head>
<body>
<?php
require_once "dbaccess.php";
$crn = $_POST['CRN']; 
$sql = "SELECT s.SID, s.firstName, s.lastName, s.Phone, s.Email 
        FROM Students s, StudentEnroll se 
        WHERE s.SID = se.SID AND se.CRN = $crn";
$statement = $pdo->prepare($sql);
$statement->execute();
$students = $statement->fetchAll();
echo "<table>
      <caption>Students Enrolled in the Selected Course Section</caption>
      <tr> 
          <th>SID</th> 
          <th>First Name</th> 
          <th>Last Name</th> 
          <th>Phone Number</th> 
          <th>Email Address</th> 
      </tr>";		
foreach($students as $row){
    $sid = $row["SID"];
    $fname = $row["firstName"];
    $lname = $row["lastName"];
    $phone = $row["Phone"];
    $email = $row["Email"];   
    echo '<tr>';
    echo "<td>".$sid."</td>";
    echo "<td>".$fname."</td>";
    echo "<td>".$lname."</td>";
    echo "<td>".$phone."</td>";
    echo "<td>".$email."</td>";
    echo '</tr>';
}
echo "</table>";
?>
</body>
</html>
