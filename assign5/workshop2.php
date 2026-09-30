<!--
 CSCI 6433 - Assignment 5
 Sep 26, 2026
 Mina Carbajal
-->
<!DOCTYPE html>
<html>
<head>
    <title>POST Workshop Registration</title>
</head>
    <body>

        <?php
            $fName = $_POST["fName"];
            $lName = $_POST["lName"];
            $email = $_POST["email"];
            $phone = $_POST["phone"];
            $groupNum = $_POST["groupNum"];
            $fee = $_POST["fee"];

            if ($groupNum == "") $groupNum = 0;
            if ($fee == "") $fee = 0.00;

            $total = $fee * $groupNum;
        ?>

        <h2>Workshop 2 Registration Information</h2>
        <hr>
        <p><b>Full name: </b><?php print("$fName $lName"); ?></p>
        <p><b>Email Address: </b><?php print("$email"); ?></p>
        <p><b>Phone Number: </b><?php print("$phone"); ?></p>
        <p><b>Registration fee per person: </b><?php printf("$%.2f", $fee); ?></p>
        <p><b>Number of people in the group: </b><?php print("$groupNum"); ?></p>
        <p><b>Total cost of the registration: </b><?php printf("$%.2f", $total); ?></p>

    </body>
</html>