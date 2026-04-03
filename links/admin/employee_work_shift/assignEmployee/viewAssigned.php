<style><link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.css"></style>
		<table class="table table-striped table-bordered" id="table" data-toggle="table" data-search="true">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
					<th>Assigned By</th>
                </tr>
            </thead>
                        <tbody>
                <?php
				require_once('../../../../dbconfig.php');
				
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
                                echo $row2['lname']."</td>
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
		<script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.js"></script>
