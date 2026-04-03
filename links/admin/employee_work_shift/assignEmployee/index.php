<?php 
$stmtchk = "SELECT sh.* FROM shift sh WHERE sh.shift_id = ".$_GET['shift_id'];

$query = mysqli_query($conn, $stmtchk);

while($fetch = mysqli_fetch_assoc($query)){


?>
<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">Assigned Shift: <b><?php echo $fetch['working_days'].' : '.date('g:i A',strtotime($fetch['time_start'])).' - '.date('g:i A',strtotime($fetch['time_end'])); ?></b></h3>
		<div class="card-tools">
			<a onclick="aE(event)" id="create_new" class="btn btn-flat btn-primary"><span class="fas fa-tasks"></span>  Assign Employee</a>
		</div>
	</div>
	<div class="card-body">
        <div class="container-fluid">
        <table class="table table-striped table-bordered" id="table" data-toggle="table" data-search="true">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
					<th>Assigned By</th>
					<th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sql = "SELECT a.*, e.* FROM  assigned_shift a, employees e WHERE e.employee_id = a.employee_id AND shift_id = ".$_GET['shift_id'];
                    $result = mysqli_query($conn, $sql);
                    $i = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
							$sql2 = "SELECT * FROM employees WHERE employee_id = ".$row['assigned_by'];
							$result2 = mysqli_query($conn, $sql2);
							if (mysqli_num_rows($result2) > 0) {
								while($row2 = mysqli_fetch_assoc($result2)) {
                                $mname = substr($row["mname"],0,1);
                                $mname2 = substr($row2["mname"],0,1);
                            echo "<tr id='".$row['assigned_shift_id']."'><td>" . $i . "</td><td>".$row['employee_id']."</td><td>".$row['fname']." ";
                            if ($mname != NULL) {
                                echo $mname.'. ';
                            }
                            echo $row['lname']."</td><td>".$row2['fname']." ";
                            if ($mname2 != NULL) {
                                echo $mname2.'. ';
                            }
                            echo $row2['lname']."</td><td><center>
                            <a onclick='del(".$row['assigned_shift_id'].")'><button class='action-btn delete-btn'>Remove</button></a>
                            </center>
                            </td>
                            </tr>";	
								}
							$i++;
                        }   
						}
                    }else {
						echo "<td colspan='5'><center>No Assigned Employees</center></td>";
					}
                ?>
            </tbody>
        </table>
		</div>
	</div>
</div>
<script>
	function aE(e) {
		uni_modal("<i class='fa fa-tasks'></i> Assign Employees", "links/admin/employee_work_shift/assignEmployee/assign.php?shift_id=<?php echo $_GET['shift_id'];?>&wd=<?php echo $fetch['working_days'];?>");
	}

	function del(aid) {
			var urlData = "./links/admin/employee_work_shift/assignEmployee/delfunc.php?aid="+aid;
            xhttp.open("POST", urlData, true);
            xhttp.send();
            xhttp.onreadystatechange = function(){
                if(this.readyState == 4 && this.status == 200){
                    var res = JSON.parse(this.responseText);
                    if(res["status"] == 200){
                        location.reload();
                    }
                }
            };
		}
</script>
<?php } ?>