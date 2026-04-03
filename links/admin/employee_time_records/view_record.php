<?php

require_once('../../../dbconfig.php'); 
if(isset($_GET['id']) && $_GET['id'] > 0):
    $s = " select tr.*, e.employee_id, e.fname, e.mname, e.lname from time_record tr, employees e where time_record_id = ".$_GET['id']." AND e.employee_id = tr.employee_id";
	$result = mysqli_query($conn, $s); //executes sql statement (location, sqlcode)
	$num = mysqli_num_rows($result); //determines number of rows retrieved
	while($row = mysqli_fetch_array($result)) {
?>
<style>
	#text {
		font-size: 16px;
	}
	#title {
		font-size: 20px;
	}
</style>
<div class="container-fluid">
	<dl>
		<dt class="text-muted" id="title">Employee</dt>
        <dd class="pl-4" id="text"><?php echo ($row['mname'] != NULL) ? $row['employee_id'].' - '.$row['fname'].' '.substr($row['mname'],0,1).'. '.$row['lname'] : $row['employee_id'].' - '.$row['fname'].' '.$row['lname'];?></dd>
		<dt class="text-muted" id="title">Date</dt>
        <dd class="pl-4" id="text"><?php echo date('D, m/d/Y', strtotime($row['date']));?></dd>
        <dt class="text-muted" id="title">Time In</dt>
        <dd class="pl-4" id="text"><?php echo date('h:i A', strtotime($row['time_in']));?></dd>
        <dt class="text-muted" id="title">Time Out</dt>
        <dd class="pl-4" id="text"><?php echo date('h:i A', strtotime($row['time_out']));?></dd>
		<dt class="text-muted" id="title">Total Hours Worked</dt>
		<dd class="pl-4" id="text"><?php echo $row['total_hours'];?></dd>
		<?php if ($row['undertime'] != '00:00:00') { ?>
		<dt class="text-muted" id="title">Under Time</dt>
        <dd class="pl-4" id="text"><?php echo $row['undertime'];?></dd>
		<?php }else if(($row['overtime'] != '00:00:00')) { ?>
		<dt class="text-muted" id="title">Over Time</dt>
        <dd class="pl-4" id="text"><?php echo $row['overtime'];?></dd>
		<?php } else {}	?>
        <dt class="text-muted" id="title">Shift Status</dt>
        <dd class="pl-4" id="text"><?php echo $row['shift_status'];?></dd>

    </dl>
</div>
<?php
	}
endif;
?>