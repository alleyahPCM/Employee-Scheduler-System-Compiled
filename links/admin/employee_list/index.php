<?php
if(!isset($_SESSION['employee_id']) || $_SESSION['auth'] === 'Employee') {
	echo '<script type="text/javascript">window.location.replace("?page=404.html");</script>';
	exit();
}
    $mainurl = '?page=links/admin/employee_list';
    $search = '';

    if (!isset ($_GET['entry'])) {
        $results_per_page = 15; 
        $url = $mainurl;
    } else {
        $results_per_page = $_GET['entry'];
        $url = ''.$mainurl.'&entry='.$results_per_page.'';
    }

    if (!isset ($_GET['search'])) {
        $query = "SELECT * FROM `employees`";  
    } else {
        $search = $_GET['search'];
        $url = ''.$url.'&search='.$search.'';
        $query = "SELECT * FROM `employees` WHERE authority = 'Employee' AND (fname LIKE '".$search."%' OR lname LIKE '".$search."%' OR employee_id LIKE '".$search."%')"; 
    }

    $result = mysqli_query($conn, $query);  
    $number_of_result = mysqli_num_rows($result);  
    $number_of_page = ceil ($number_of_result / $results_per_page);  

    $pg = (!isset ($_GET['pg']) ) ? 1 : $_GET['pg'];  

    $page_first_result = ($pg-1) * $results_per_page;  
?>

<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">Employee List</h3>
		<div class="card-tools">
			<a href="javascript:openCreateEmployee()" id="create_new" class="btn btn-flat btn-primary"><span class="fas fa-plus"></span>  Create New</a>
		</div>
	</div>
	<div class="card-body">
        <div class="container-fluid">
		<div class="w-100">
            <span>Show</span>
                <?php echo "<input type='number' id='entry' value='".$results_per_page."' onchange='entryLimit()' style='width: 30px;'>"; ?>
            <span>entries</span>

            <span style='float: right;'>
                <?php echo  "<input type='text' id='search' placeholder='Search...' value='".$search."'>"; ?>
                <input type="button" value="Search" onclick="searchEmployee()" class="btn-primary search">
                <a href="?page=links/admin/employee_list"><input type="button" value="Reset" class="btn-primary search"></a>
			</span>
	
        </div>
		<br>
			<table class="table table-striped table-bordered" id="list">
			
				<thead>
					<tr>
						<th>#</th>
						<th>First Name</th>
                        <th>Middle Name</th>
						<th>Last Name</th>
                        <th>Email</th>
						<th>Work Year</th>
						<th>Allowed Leaves</th>
						<th>Position</th>
                        <th>Department</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
				    <?php
                        $sql = (!isset ($_GET['search'])) ? "SELECT * FROM `employees` WHERE authority = 'Employee' LIMIT ".$page_first_result.", ".$results_per_page."" : "SELECT * FROM `employees` WHERE authority = 'Employee' AND (fname LIKE '".$search."%' OR lname LIKE '".$search."%' OR employee_id LIKE '".$search."%') LIMIT ".$page_first_result.", ".$results_per_page."";
                        $result = mysqli_query($conn, $sql);
                        
                        if (mysqli_num_rows($result) > 0) {
                            
                            while($row = mysqli_fetch_assoc($result)) {
                                $employee_id = $row['employee_id'];
                                $fname = $row['fname'];
                                $mname = $row['mname'];
                                $lname = $row['lname'];
                                $email = $row['email'];
                                $work_year = $row['work_year'];
                                $allowed_leaves = $row['allowed_leaves'];
                                $position = $row['position'];
                                $department = $row['department'];
                                $authority = $row['authority'];
                                
                                echo "<tr><td>" . $employee_id . "</td><td>" . $fname . "</td><td>" . $mname . "</td><td>" . $lname . "</td><td>" . $email . "</td><td>" . $work_year . "</td><td>" . $allowed_leaves . "</td><td>" . $position . "</td><td>" . $department . "<td><center>
                                    <a onclick='openEditEmployee(".$employee_id.", \"".$fname."\", \"".$mname."\", \"".$lname."\", \"".$email."\", \"".$work_year."\", \"".$allowed_leaves."\", \"".$position."\", \"".$department."\", \"".$authority."\")'><button class='action-btn edit-btn'>Edit</button></a> 
                                    <a onclick='disableEmployee(".$employee_id.")'><button class='action-btn delete-btn'>Disable</button></a>
                                    </center>
                                    </td>
                                    </tr>";	
                            }
                            echo "</table></div><div class='results-navi-container'>
                                <span>Showing page ".$pg." of ".$number_of_page." (".$number_of_result." results)</span>
                                <span style='float: right; margin-right: 10px;'>";

                            if ($pg > 1) {
                                $temp = $pg - 1;
                                echo "<a href = '". $url ."&pg=". $temp ."'><button class='page-navi'>prev</button></a>";
                            }

                            if ($pg < $number_of_page) {
                                $temp = $pg + 1;
                                echo "<a href = '". $url ."&pg=". $temp ."'><button class='page-navi'>next</button></a>";
                            }

                            echo "</span></div>";
                            
                        }else {
                            echo "<tr><td colspan='8' align='center'>No employees found!</td></tr>";
                        }
			        ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Create Employee Modal -->
<div class="modal fade" id="createEmployeeModal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createEmployeeModalLabel"><i class='fa fa-edit'></i> Create Employee</h5>
                <button type="button" class="close" data-dismiss="modal">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="createEmployeeForm" method="post" onsubmit="createEmployee(event)">
                <div class="modal-body">
                    <div class="form-group">
                        <label>First Name</label>
                        <input required type="text" class="form-control" id="first_name" name="first_name" maxlength="50"/>
                    </div>
                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" class="form-control" id="middle_name" name="middle_name" maxlength="50"/>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input required type="text" class="form-control" id="last_name" name="last_name" maxlength="50"/>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input required type="email" class="form-control" id="email" name="email" maxlength="50"/>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input required type="password" class="form-control" id="password" name="password" maxlength="50"/>
                    </div>     
                    <div class="form-group">
                        <label>Work Year</label>
                        <input required type="number" class="form-control" id="work_year" name="work_year" maxlength="50"/>
                    </div> 
                    <div class="form-group">
                        <label>Allowed Leaves</label>
                        <input required type="number" class="form-control" id="allowed_leaves" name="allowed_leaves" maxlength="50"/>
                    </div>       
                    <div class="form-group">
                        <label>Position</label>
                        <input required type="text" class="form-control" id="position" name="position" maxlength="50"/>
                    </div>  
                    <div class="form-group">
                        <label>Department</label>
                        <input required type="text" class="form-control" id="department" name="department" maxlength="50"/>
                    </div>  
                    <div class="form-group">
                        <label>Authority</label>
                        <select name="authority" id="authority">
                            <option value="Employee">Employee</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>           
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary rounded-0">Create</button>
                    <button type="button" class="btn btn-secondary rounded-0" data-dismiss="modal">Cancel</button>
                </div>
            </form> 
        </div>
    </div>
</div>

<!-- Edit Employee Modal -->
<div class="modal fade" id="editEmployeeModal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editEmployeeModalLabel"><i class='fa fa-edit'></i> Edit Employee</h5>
                <button type="button" class="close" data-dismiss="modal">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editEmployeeForm" method="post" onsubmit="editEmployee(event)">
                <div class="modal-body">
                    <div class="form-group">
                        <label>First Name</label>
                        <input required type="text" class="form-control" id="first_name_edit" name="first_name_edit" maxlength="50"/>
                    </div>
                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" class="form-control" id="middle_name_edit" name="middle_name_edit" maxlength="50"/>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input required type="email" class="form-control" id="email_edit" name="email_edit" maxlength="50"/>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input required type="text" class="form-control" id="last_name_edit" name="last_name_edit" maxlength="50"/>
                    </div>    
                    <div class="form-group">
                        <label>Work Year</label>
                        <input required type="number" class="form-control" id="work_year_edit" name="work_year_edit" maxlength="50"/>
                    </div> 
                    <div class="form-group">
                        <label>Allowed Leaves</label>
                        <input required type="number" class="form-control" id="allowed_leaves_edit" name="allowed_leaves_edit" maxlength="50"/>
                    </div>       
                    <div class="form-group">
                       <label>Position</label>
                        <input required type="text" class="form-control" id="position_edit" name="position_edit" maxlength="50"/>
                    </div> 
                    <div class="form-group">
                       <label>Department</label>
                        <input required type="text" class="form-control" id="department_edit" name="department_edit" maxlength="50"/>
                    </div> 
                    <div class="form-group">
                        <label>Authority</label>
                        <select name="authority_edit" id="authority_edit">
                            <option value="Employee">Employee</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>             
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary rounded-0">Save Changes</button>
                    <button type="button" class="btn btn-secondary rounded-0" data-dismiss="modal">Cancel</button>
                </div>
            </form> 
        </div>
    </div>
</div>
<script type="text/javascript">
    function openCreateEmployee() {
        $("#createEmployeeModal").modal('show');
    }

    function createEmployee(e){
        e.preventDefault();
        var data = $("#createEmployeeForm").serialize();
        var url = "inc/functions/create_employee.php";
        var urlData = url+"?"+data;
        xhttp.open("POST", urlData, true);
        xhttp.send();
        xhttp.onreadystatechange = function(){
          if(this.readyState == 4 && this.status == 200){
            $("#createEmployeeModal").modal('hide');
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

    function openEditEmployee(id, fname, mname, lname, email, work_year, allowed_leaves, position, department, authority){
        employeeID = id;
        $("#editEmployeeModal").modal('show');
        document.getElementById("first_name_edit").value = fname;
        document.getElementById("middle_name_edit").value = mname;
        document.getElementById("last_name_edit").value = lname;
        document.getElementById("email_edit").value = email;
        document.getElementById("work_year_edit").value = work_year;
        document.getElementById("allowed_leaves_edit").value = allowed_leaves;
        document.getElementById("position_edit").value = position;
        document.getElementById("department_edit").value = department;
        document.getElementById("authority_edit").value = authority;
    }

    function editEmployee(e){
        e.preventDefault();
        var data = $("#editEmployeeForm").serialize();
        var url = "inc/functions/edit_employee.php";
        var urlData = url+"?"+data+"&employee_id="+employeeID;
        xhttp.open("POST", urlData, true);
        xhttp.send();
        xhttp.onreadystatechange = function(){
          if(this.readyState == 4 && this.status == 200){
            $("#itemModal").modal('hide');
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

    function disableEmployee(id){		
        if (confirm("Are you sure you want to disable this employee?") == true) {
            var url = "inc/functions/disable_employee.php";
            var urlData = url+"?employee_id="+id;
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

    function searchEmployee() {
        var data = document.getElementById("search").value;
        var url = <?php echo (!isset ($_GET['entry'])) ? (json_encode($mainurl)) : "'".$mainurl."&entry=".$results_per_page."'"; ?>;
        (data != '') ? window.location.replace(url+"&search="+data) : window.location.replace(url);
    }

    function entryLimit() {
        var data = document.getElementById("entry").value;
        var url = <?php echo (!isset ($_GET['search'])) ? (json_encode($mainurl)) : "'".$mainurl."&search=".$search."'"; ?>;

        if (data != '' && data > 0) {
            window.location.replace(url+"&entry="+data);
        }
    }
</script>