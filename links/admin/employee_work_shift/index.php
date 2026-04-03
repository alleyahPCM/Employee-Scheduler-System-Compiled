<?php
    if(!isset($_SESSION['employee_id']) || $_SESSION['auth'] === 'Employee') {
        echo '<script type="text/javascript">window.location.replace("?page=404.html");</script>';
        exit();
    }
?>

<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">Employee Work Shifts</h3>
		<div class="card-tools">
			<a onclick="cM(event)" id="create_new" class="btn btn-flat btn-primary"><span class="fas fa-plus"></span>  Create New</a>
			<a onclick="vH(event)" id="create_new" class="btn btn-flat btn-primary"><span class="fas fa-eye"></span>  View Edit History</a>
		</div>
	</div>
	<div class="card-body">
        <div class="container-fluid">
        <table class="table table-striped table-bordered" id="table" data-toggle="table" data-search="true">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Working Days</th>
                    <th>Time Start</th>
                    <th>Time End</th>
					<th>Assigned Employees</th>
                    <th>Created By</th>
					<th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sql = "SELECT s.*, e.fname, e.mname, e.lname FROM `shift` s, `employees` e WHERE s.created_by = e.employee_id";
                    $result = mysqli_query($conn, $sql);
                    $i = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $name = ($row['mname'] != NULL) ? $row['fname']." ".substr($row['mname'],0,1).". ".$row['lname'] : $row['fname']." ".$row['lname'];
                            $id = $row['shift_id'];
                            $working_days = $row['working_days'];
                            $times = $row['time_start'];
                            $timee = $row['time_end'];
                            
                            echo "<tr><td id = '".$id."'>" . $i . "</td><td data-field='day'>" . $working_days . "</td><td>" . date('g:i A',strtotime($times)) . "</td><td>". date('g:i A',strtotime($timee)) . "</td><td><center><a href='javascript:aE(event, ".$id.")' class='btn btn-secondary'>View</button></a></center></td><td>". $name . "</td><td><center>
                            <a href='./?page=links/admin/employee_work_shift/assignEmployee&shift_id=".$id."'><button class='action-btn btn-primary'>Assign</button></a> 
							<a href='javascript:modal(event, ".$id.")'><button class='action-btn edit-btn'>Edit</button></a> 
                            <a onclick='deleteShift(".$id.")'><button class='action-btn delete-btn'>Delete</button></a>
                            </center>
                            </td>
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

<div class="modal fade" id="createEmployeeModal" role="dialog">
    <div class="modal-dialog" role="document" style="max-width: 1000px;">
        <div class="modal-content" style="padding: 10px">
            <div class="modal-header">
                <h5 class="modal-title" id="createEmployeeModalLabel"><i class='fa fa-eye'></i> Edit History</h5>
                <button type="button" class="close" data-dismiss="modal">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
           <table class="table table-striped table-bordered" id="list" data-toggle="table" data-search="true">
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
						$sql = ("SELECT es. *, e.fname, e.mname, e.lname FROM edited_shift es, employees e WHERE e.employee_id = es.edited_by");
						$result = mysqli_query($conn, $sql);
						
						if (mysqli_num_rows($result) > 0) {
							$i = 1;
							while($row = mysqli_fetch_assoc($result)) {
								$editedby = ($row['mname'] != NULL) ? $row['fname'].' '.substr($row['mname'],0,1).'. '.$row['lname'] : $row['fname'].' '.$row['lname'];
								$eday = $row['edit_day'];
								$times = $row['edit_time_start'];
								$timee = $row['edit_time_end'];
								$dm = $row['date_modified'];
								
								echo "<tr><td>" . $i . "</td><td>" . $eday . "</td><td>" . date('g:i A', strtotime($times)) . "</td><td>". date('g:i A', strtotime($timee)) . "</td><td>" . $dm . "</td><td>" . $editedby . "</td>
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
	
	function aE(e, shID) {
		uni_modal("<i class='fa fa-tasks'></i> Assigned Employees", "links/admin/employee_work_shift/assignEmployee/viewAssigned.php?shift_id="+shID);
	}


	function cM(e) {
        admin = <?php echo "'?employee_id=".$_SESSION['employee_id']."'"; ?>;
		confirm_modal("<i class='fa fa-edit'></i> Create Shift", "links/admin/employee_work_shift/createSched/index.php"+admin);
	}

    function modal(e, sid){
		confirm_modal("<i class='fa fa-edit'></i> Edit Shift", "links/admin/employee_work_shift/editSched/index.php?shID="+sid);
	}
	
    function deleteShift(sid){		
        if (confirm("Are you sure you want to delete this shift?") == true) {
            var urlData = "links/admin/employee_work_shift/deletefunc.php?shID="+sid;
            xhttp.open("POST", urlData, true);
            xhttp.send();
            xhttp.onreadystatechange = function(){
            if(this.readyState == 4 && this.status == 200){
                if (this.responseText != "") {
                    var res = JSON.parse(this.responseText);
                    alert(res["message"]);
                    if(res["status"] == 200){
                        location.reload();
                    }
                }
            }
            };
        }
    }
</script>