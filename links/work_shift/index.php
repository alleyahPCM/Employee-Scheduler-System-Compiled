<?php
if(!isset($_SESSION['employee_id']) || $_SESSION['auth'] === 'Admin') {
	echo '<script type="text/javascript">window.location.replace("?page=404.html");</script>';
	exit();
}
  
?>
<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">My Work Shifts</h3>
	<div class="card-tools">
		<a onclick="vH(event)" id="create_new" class="btn btn-flat btn-primary"><span class="fas fa-eye"></span>  View Shift History</a>
	</div>
	</div>
	<div class="card-body">
        <div class="container-fluid">
			<table class="table table-striped table-bordered" id="list">
				<thead>
					<tr>
						<th>#</th>
						<th>Working Days</th>
						<th>Time Start</th>
						<th>Time End</th>
					</tr>
				</thead>
				<tbody>
				    <?php
						$sql = "SELECT s.*, a.* FROM shift s, assigned_shift a WHERE a.shift_id = s.shift_id AND a.employee_id = ".$_SESSION['employee_id'];
						$result = mysqli_query($conn, $sql);
						
						if (mysqli_num_rows($result) > 0) {
							$i = 1;
							while($row = mysqli_fetch_assoc($result)) {
								$working_days = $row['working_days'];
								$times = $row['time_start'];
								$timee = $row['time_end'];
								
								echo "<tr><td>" . $i . "</td><td>" . $working_days . "</td><td>" . date('g:i A', strtotime($times)) . "</td><td>". date('g:i A', strtotime($timee)) . "</td>
								</tr>";	
								$i++;
							}
						}
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<br>
<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">My Absent Requests</h3>
	</div>
	<div class="card-body">
        <div class="container-fluid">
			<table class="table table-striped table-bordered" id="list">
				<thead>
                    <tr>
						<th>#</th>
                        <th>Leave type</th>
                        <th>Date Start</th>
                        <th>Date end</th>
                        <th>Reason</th>
						<th>Reviewed By</th>
						<th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
						$sql = ("SELECT ar.* FROM absence_request ar WHERE ar.employee_id = ".$_SESSION['employee_id']." ORDER BY ar.request_status ASC");
						$result = mysqli_query($conn, $sql);
						if (mysqli_num_rows($result) > 0) {
							$i = 1;
							while ($row = $result->fetch_assoc()) {
								$field3name = $row["leave_type"];
								$field4name = $row["date_start"];
								$field5name = $row["date_end"];
								$field6name = $row["reason"];
								$field7name = $row["request_status"];
								if ($row['reviewed_by'] != NULL) {
								$sql2 = "SELECT * FROM employees WHERE employee_id = ".$row['reviewed_by'];
								$result2 = mysqli_query($conn, $sql2);
								if (mysqli_num_rows($result2) > 0) {
									while($row2 = mysqli_fetch_assoc($result2)) {$field8name = ($row2['mname'] != NULL) ? $row2['fname'].' '.substr($row2["mname"],0,1).'. '.$row2['lname'] : $row2['fname'].' '.$row2['lname'];}
								}
								} else {$field8name = "----";}
								echo '
									<input type="hidden" id="'.$row['request_id'].'-reason" value="' . $field6name . '">
									<tr>
									<td>' . $i . '</td> 
									<td>' . $field3name . '</td> 
									<td>' . date('m/d/Y', strtotime($field4name)) . '</td> 
									<td>' . date('m/d/Y', strtotime($field5name)) . '</td> 
									<td><div class="reason-container">' . substr($field6name, 0, 20) . '<a onclick="expandReason('.$row['request_id'].')"><button class="view-btn">View</button></a></div></td>
									<td>' . $field8name . '</td> ';
						
								if ($field7name == 'Denied') {
									echo '<td style="background: rgb(217, 83, 79, 0.7); color: black;">' . $field7name . '</td>';
								} else if ($field7name == 'Approved') {
									echo '<td style="background: rgb(2, 117, 216, 0.7); color: black;">' . $field7name . '</td>';
								} else {
									echo '<td style="background: rgb(240, 173, 78, 0.7); color: black;">' . $field7name . '</td>';
								}
					
								echo '</tr>';
								$i++;
							}
						}
                    ?>
                <tbody>
            </table>
		</div>
	</div>
</div>

<!-- Reason Modal -->
<div class="modal fade" id="reasonModal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reasonModalLabel">Reason</h5>
                <button type="button" class="close" data-dismiss="modal">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-reason">
                <div id="reason"></div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="createEmployeeModal" role="dialog">
    <div class="modal-dialog" role="document" style="max-width: 1000px;">
        <div class="modal-content" style="padding: 10px">
            <div class="modal-header">
                <h5 class="modal-title" id="createEmployeeModalLabel"><i class='fa fa-eye'></i> View Shift History</h5>
                <button type="button" class="close" data-dismiss="modal">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
           <table class="table table-striped table-bordered" id="list">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Edit Day</th>
                    <th>Edited Time Start</th>
                    <th>Edited Time End</th>
                    <th>Date Modified</th>
					<th>Edited By</th>
                </tr>
            </thead>
            <tbody>
			<?php
						$sql = "SELECT et.* FROM edited_shift et";
						$result = mysqli_query($conn, $sql);
						
						if (mysqli_num_rows($result) > 0) {
							$i = 1;
							while($row = mysqli_fetch_assoc($result)) {
								$eday = $row['edit_day'];
								$times = $row['edit_time_start'];
								$timee = $row['edit_time_end'];
								$dm = $row['date_modified'];
								$sql2 = "SELECT * FROM employees WHERE employee_id = ".$row['edited_by'];
								$result2 = mysqli_query($conn, $sql2);
								if (mysqli_num_rows($result2) > 0) {
									while($row2 = mysqli_fetch_assoc($result2)) {$editedby = ($row2['mname'] != NULL) ? $row2['fname'].' '.substr($row2["mname"],0,1).'. '.$row2['lname'] : $row2['fname'].' '.$row2['lname'];}
								}
								
								echo "<tr><td>" . $i . "</td><td>" . $eday . "</td><td>" . date('g:i A', strtotime($times)) . "</td><td>". date('g:i A', strtotime($timee)) . "</td><td>" . date('m/d/Y g:i A', strtotime($dm)) . "</td><td>".$editedby."</td>
								</tr>";	
								$i++;
							}
						}
			?>
			</tbody>
			</table>
			<div class="modal-footer">
			<button type="button" class="btn btn-secondary rounded-0" data-dismiss="modal">Dismiss</button>
		</div>
        </div>
		
    </div>
</div>

<script type="text/javascript">
	function vH(e) {
		$("#createEmployeeModal").modal('show');
	}

	function expandReason(id) {
        var data = document.getElementById(id+"-reason").value;
        $("#reasonModal").modal('show');
        document.getElementById("reason").innerHTML = "";
		$("#reason").append('<p class="ow-anywhere">'+data+'</p>');
    }
</script>