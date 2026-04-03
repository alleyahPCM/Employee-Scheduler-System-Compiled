<?php 
$id = $_SESSION['employee_id'];
$day1 = date('Y/m/d',strtotime('monday this week'));
$day7 = $day1;
$day7 = strtotime("+6 days", strtotime($day7));
$day7 = date("Y/m/d", $day7);
?>
<h1>Welcome <?php echo $_SESSION['user_fname'].' ';
				if ($_SESSION['user_mname'] != NULL) {
                    echo $_SESSION['user_mname'].'. ';
                }
				echo $_SESSION['user_lname'];?>!</h1>
<hr>
<div class="row">
    <div class="col-lg-12">
      <div class="info-box">
        <div class="info-box-content">
		 <?php if ($_SESSION['auth'] != 'Admin') : ?>
          <span class="info-box-text"><h5>Weekly Schedule (<?php echo date('m/d/Y',strtotime('monday this week'))?> - <?php echo date('m/d/Y',strtotime($day7))?>)</h5></span><br>
		  <span class="info-box-text text-center">
			<table class="table table-striped table-bordered" id="list">
				<colgroup>
					<col width="10%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
				</colgroup>
				<thead>
				<tr>
					<th>Day</th>
					<th>Time in</th>
					<th>Time Out</th>
					<th>Status</th>
				</tr>
				</thead>
				<tbody>
				<?php 
					$i = 0; $x = 0;
					$dt = strtotime('monday this week');
					for (;$i<7;$i++) {
							echo "<tr style='font-size: 18px;'> 
								<td>".date('l', strtotime("+".$i." days", $dt))." (".date('m/d/Y', strtotime("+".$i." days", $dt)).")</td>";
							echo "<td id='".date('l', strtotime('+'.$i.' days', $dt))."_in'></td>";
							echo "<td id='".date('l', strtotime('+'.$i.' days', $dt))."_out'></td>";
							$qry = 'SELECT (SELECT shift_status FROM time_record WHERE date = "'.date("Y-m-d", strtotime("+".$i." days", $dt)).'" AND employee_id = '.$_SESSION['employee_id'].') as q1, (SELECT count(request_status) FROM `absence_request` WHERE `employee_id` = '.$_SESSION['employee_id'].' AND request_status = "Approved" AND (date_start <= "'.date("Y-m-d", strtotime("+".$i." days", $dt)).'" && date_end >= "'.date("Y-m-d", strtotime("+".$i." days", $dt)).'")) as q2';
							$stmt2 = $conn->prepare($qry);
							$stmt2->execute();
							$result = $stmt2->get_result();
							$obj = mysqli_fetch_object($result); 
							$stmt2->close();
							if($result->num_rows > 0){
								if ($obj->q2 == 0) {
									if ($obj->q1 == 'Late') {
										echo '<td style="background: rgb(217, 83, 79, 0.7); color: black;">'.$obj->q1.'</td>';
									} else if ($obj->q1 == 'Absent') {
										echo '<td style="background: rgb(240, 173, 78, 0.7); color: black;">'.$obj->q1.'</td>';
									} else if ($obj->q1 == 'On Time') {
										echo '<td style="background: rgb(2, 117, 216, 0.7); color: black;">'.$obj->q1.'</td>';
									} else {
										echo '<td></td>';
									}
								} else {
									echo '<td colspan="3" style="background: rgb(92, 184, 92, 0.7); color: black;" id= "'.date('l', strtotime('+'.$i.' days', $dt)).'_leave">On Leave</td>';
								}
							}
							echo "</tr>";
					}
					echo '<script>';
					$arr_size = 0;
					$selectSQL = "SELECT s.* FROM shift s, assigned_shift a WHERE a.employee_id = ".$id." AND s.shift_id = a.shift_id";
					$stmt = $conn->query($selectSQL);
					while($row = $stmt->fetch_assoc()) {
						$lines_arr = explode(",",$row['working_days']);
				
						for ($x = 0; $x < count($lines_arr); $x++) {
							echo 'document.getElementById("'.$lines_arr[$x].'_in").innerHTML = "'. date("g:i A", strtotime($row['time_start'])) .'";
							document.getElementById("'.$lines_arr[$x].'_out").innerHTML = "'. date("g:i A", strtotime($row['time_end'])) .'";';
						}
						
					}
					$stmt->close();
					echo '</script>';
				?>
				</tbody>
			</table>
		  </span>
			<?php else: ?>
			<span class="info-box-text"><h5>Pending Absent Requests</h5></span><br>
		  <span class="info-box-text text-center">
			<table class="table table-striped table-bordered" id="list">
				<colgroup>
					<col width="10%">
					<col width="15%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
					<col width="10%">
				</colgroup>
				<thead>
				<tr>
					<th>Employee ID</th>
					<th>Name</th>
					<th>Leave Type</th>
					<th>Start Date</th>
					<th>End Date</th>
					<th>Reason</th>
				</tr>
				</thead>
				<tbody>
					<?php 
						$i = 0;
						$qry = 'SELECT ar.*, x.countt, e.employee_id, e.fname, e.mname, e.lname FROM absence_request ar, employees e, (select count(*) as countt FROM absence_request WHERE request_status = "Pending") as x WHERE ar.request_status = "Pending" AND ar.employee_id = e.employee_id LIMIT 7';
						$result = mysqli_query($conn, $qry);
						if (mysqli_num_rows($result) > 0) {
							while($row = mysqli_fetch_assoc($result)) {
								$field6name = $row["reason"];
								$mname = substr($row["mname"],0,1);
								echo '<input type="hidden" id="'.$row['request_id'].'-reason" value="' . $field6name . '">';
								echo "<tr style='font-size: 18px;'>";
									echo "<td>".$row['employee_id']."</td>";
									echo "<td>".$row['fname']." ";
									if ($mname != NULL) {
										echo $mname.". ";
									}
									echo $row['lname']."</td>";
									echo "<td>".$row['leave_type']."</td>";
									echo "<td>".date('m/d/Y', strtotime($row['date_start']))."</td>";
									echo "<td>".date('m/d/Y', strtotime($row['date_end']))."</td>";
									echo '<td><div class="reason-container">' . substr($field6name, 0, 20) . '<a onclick="expandReason('.$row['request_id'].')"><button class="view-btn">View</button></a></div></td>';
								echo "</tr>";
								$i = $row['countt'];
							}
						}
					?>
				</tbody>
			</table>
			<?php if ($i>7) {echo '<span style="float: right; margin-right: 10px; font-size: 18px;">...and '.($i-7).' more</span>';} ?>
		  </span>
			<?php endif; ?>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <!-- /.col -->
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

<script type="text/javascript">
	function expandReason(id) {
        var data = document.getElementById(id+"-reason").value;
        $("#reasonModal").modal('show');
        document.getElementById("reason").innerHTML = "";
		$("#reason").append('<p class="ow-anywhere">'+data+'</p>');
    }
</script>
