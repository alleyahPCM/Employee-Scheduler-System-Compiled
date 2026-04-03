        <style><link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.css"></style>
		<table class="table table-striped table-bordered" id="table" data-toggle="table" data-search="true">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
					<th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
				require_once('../../../../dbconfig.php');
				$valid = 0;
                    $sql = "SELECT e.* FROM employees e WHERE e.authority != 'Admin' AND e.employee_id NOT IN(SELECT employee_id FROM assigned_shift WHERE shift_id = ".$_GET['shift_id'].")";
                    $result = mysqli_query($conn, $sql);
                    $i = 1;
                        while($row = mysqli_fetch_assoc($result)) {
							
							$selectSQL = "SELECT s.* FROM shift s, assigned_shift a WHERE a.employee_id = ".$row['employee_id']." AND s.shift_id = a.shift_id";
							$stmt = $conn->query($selectSQL);
							while($row2 = $stmt->fetch_assoc()) {
								$lines_arr = explode(",",$_GET['wd']);
								for ($x = 0; $x < count($lines_arr); $x++) {
									if (str_contains($row2['working_days'], $lines_arr[$x])) {
										$valid = 1;
										break;
									}
								}
							}
							
                            if ($valid != 1) {
                                $mname = substr($row["mname"],0,1);
								echo "<tr id='". $row['employee_id']."'><td>" . $i . "</td><td data-field='day'>" . $row['employee_id'] . "</td><td>" .$row['fname']." ";
                                if ($mname != NULL) {
                                    echo $mname.'. ';
                                }
                                echo $row['lname']."</td>
								<td><center><button class='btn btn-primary' onclick='add(\"". $row['employee_id']."\", ".$_GET['shift_id'].")'>Add</button></center></td>
								</tr>";	
								$i++;
							} else {
								$valid = 0;
							}
                        }   
                ?>
            </tbody>
        </table>
		<script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.js"></script>
		<script>
		function add(tid,sid) {
			var urlData = "./links/admin/employee_work_shift/assignEmployee/function.php?eid="+tid+"&sid="+sid;
            xhttp.open("POST", urlData, true);
            xhttp.send();
            xhttp.onreadystatechange = function(){
                if(this.readyState == 4 && this.status == 200){
                    var res = JSON.parse(this.responseText);
                    if(res["status"] == 200){
                        document.getElementById(tid).remove();
                    }
                }
            };
		}
		
		document.getElementById("addLink").onclick = function () {location.reload();};
		
		</script>