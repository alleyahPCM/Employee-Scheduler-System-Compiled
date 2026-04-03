<?php
require_once('../../../dbconfig.php');
$data = array();
$i = 1;
$dsearch = $_GET['date_search'];
$query = "SELECT e.fname, e.mname, e.lname, e.employee_id FROM employees e WHERE authority = 'Employee' EXCEPT SELECT e.fname, e.mname, e.lname, e.employee_id FROM employees e, time_record tr WHERE authority = 'Employee' AND tr.date = '" . $dsearch . "' AND tr.employee_id = e.employee_id";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
        $employee_id = $row['employee_id'];
        $fname = $row['fname'];
        $mname = substr($row["mname"],0,1);
        $lname = $row['lname'];


        echo "<tr><td>" . $i . "</td><td>" . $employee_id . "</td><td>" . $fname . " ";
        if ($mname != NULL) {
            echo $mname.". ";
        }
        echo $lname . "</td>";
        $selectSQL = "SELECT employee_id FROM `absence_request` WHERE employee_id = ? AND request_status = 'Approved' AND (date_start <= '".$dsearch."' && date_end >= '".$dsearch."')";
        $stmt = $conn->prepare($selectSQL); //prepares command
        $stmt->bind_param("i",$employee_id); //i -> integer
        $stmt->execute();
        $result2 = $stmt->get_result();
        if ($result2->num_rows > 0) {
            echo '<td style="background: rgb(92, 184, 92, 0.7); color: black;">On Leave</td>';
        } else {
			echo '<td style="background: rgb(240, 173, 78, 0.7); color: black;">Absent</td>';
        }
        $stmt->close();

        echo "</tr>";
        $i++;
    }

}


?>