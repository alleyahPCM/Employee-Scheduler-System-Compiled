

<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">Report</h3>
	</div>
	<div class="card-body">
		<div class="container-fluid">
			<div id="msg"></div>
				<div class="fgroup">
					<label>Most Late Employee:</label>
					<?php
						$qry = "SELECT COUNT(*) as 'late', CONCAT(e.fname, ' ', e.lname) AS 'name'  FROM `time_record` tr, `employees` e  WHERE tr.shift_status = 'Late' AND tr.employee_id = e.employee_id GROUP BY tr.employee_id ORDER BY late DESC LIMIT 1";
						$result = mysqli_query($conn, $qry); //executes sql statement (location, sqlcode)
						$num = mysqli_num_rows($result); //determines number of rows retrieved
						while($row = mysqli_fetch_array($result)) {
							echo '<input type="text" name="firstname" id="firstname" class="form-control" value="'. $row['name'].'" disabled>';
						}
					?>
				</div><br>
				<div class="fgroup">
					<label>Most Absent Request Made:</label>
					<?php
						$qry = "SELECT COUNT(*) as 'requests', CONCAT(e.fname, ' ', e.lname) AS 'name'  FROM `absence_request` ar, `employees` e  WHERE ar.employee_id = e.employee_id GROUP BY ar.employee_id ORDER BY requests DESC LIMIT 1;";
						$result = mysqli_query($conn, $qry); //executes sql statement (location, sqlcode)
						$num = mysqli_num_rows($result); //determines number of rows retrieved
						while($row = mysqli_fetch_array($result)) {
							echo '<input type="text" name="firstname" id="firstname" class="form-control" value="'. $row['name'].'" disabled>';
						}
					?>
				</div><br>
				<div class="fgroup">
					<label >Recent Time Record</label>
					<?php
						$qry = "SELECT tr.*, CONCAT(e.fname, ' ', e.lname) AS 'name' FROM `time_record` tr, employees e WHERE tr.employee_id = e.employee_id ORDER BY time_record_id DESC LIMIT 1";
						$result = mysqli_query($conn, $qry); //executes sql statement (location, sqlcode)
						$num = mysqli_num_rows($result); //determines number of rows retrieved
						while($row = mysqli_fetch_array($result)) {
							echo '<table class="table table-striped table-bordered"><tr><td>Employee ID</td><td>Name</td><td>Date</td><td>Time In</td><td>Time Out</td><td>Shift Status</td></tr><tr><td>'. $row['employee_id'].'</td><td>'. $row['name'].'</td><td>'. $row['date'].'</td><td>'. $row['time_in'].'</td><td>'. $row['time_out'].'</td><td>'. $row['shift_status'].'</td></tr></table>';
						}
					?>
				</div>
				<div class="fgroup">
					<label for="workyear">Commonly Requested Leave Type:</label>
					<?php
						$qry = "SELECT COUNT(*) as 'count', leave_type  FROM `absence_request` GROUP BY leave_type ORDER BY count DESC LIMIT 1;";
						$result = mysqli_query($conn, $qry); //executes sql statement (location, sqlcode)
						$num = mysqli_num_rows($result); //determines number of rows retrieved
						while($row = mysqli_fetch_array($result)) {
							echo '<input type="text" name="firstname" id="firstname" class="form-control" value="'. $row['leave_type'].'" disabled>';
						}
					?>
				</div>
				</div>
		</div>
</div>