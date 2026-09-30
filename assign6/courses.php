<!--
 CSCI 6433 - Assignment 6
 Oct 6, 2026
 Mina Carbajal
-->
 <?php
require_once "dbaccess.php";

$sql = 'SELECT * FROM CourseOffering';
$statement = $pdo->prepare($sql);
$statement->execute();
$data = $statement->fetchAll();

echo "<form action='report1.php' method='post'>";
echo "<table>
        <caption>Please select a course section:</caption>
        <tr>
           <th></th>
           <th>CRN</th>
           <th>Subject</th>
           <th>CourseNo</th>
           <th>SecNo</th>
           <th>ClassTime</th>
           <th>Instructor</th>
        </tr>";
		
foreach($data as $row){
	$crn = $row["CRN"];
	$subject = $row["Subject"];
	$courseno = $row["CourseNo"];
	$secno = $row["SecNo"];
	$classtime = $row["ClassTime"];
	$instructor = $row["Instructor"];
	echo '<tr>';
		echo "<td><input type='radio' name='CRN' value='$crn' required></td>";
		echo "<td>".$crn."</td>";
		echo "<td>".$subject."</td>";
		echo "<td>".$courseno."</td>";
		echo "<td>".$secno."</td>";
		echo "<td>".$classtime."</td>";
		echo "<td>".$instructor."</td>";
	echo '</tr>';
}
echo "</table>";
echo "<br>";
echo "<input type='submit' value='Submit'>";
echo "</form>";
?>