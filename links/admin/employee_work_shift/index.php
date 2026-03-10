<?php
    if(!isset($_SESSION['employee_id']) || $_SESSION['auth'] === 'Employee') {
        echo '<script type="text/javascript">window.location.replace("?page=404.html");</script>';
        exit();
    }

    $mainurl = '?page=links/admin/employee_work_shift';
    $search = '';

    if (!isset ($_GET['entry'])) {
        $results_per_page = 15; 
        $url = $mainurl;
    } else {
        $results_per_page = $_GET['entry'];
        $url = ''.$mainurl.'&entry='.$results_per_page.'';
    }

    if (!isset ($_GET['search'])) {
        $query = "SELECT s.*, e.* FROM `shift` s, employees e WHERE s.employee_id = e.employee_id";  
    } else {
        $search = $_GET['search'];
        $url = ''.$url.'&search='.$search.'';
        $query = "SELECT s.*, e.* FROM `shift` s, employees e WHERE (e.fname LIKE '".$search."%' OR e.lname LIKE '".$search."%' OR s.employee_id LIKE '".$search."%') AND s.employee_id = e.employee_id"; 
    }

    $result = mysqli_query($conn, $query);  
    $number_of_result = mysqli_num_rows($result);  
    $number_of_page = ceil ($number_of_result / $results_per_page);  

    $pg = (!isset ($_GET['pg']) ) ? 1 : $_GET['pg'];  
    $page_first_result = ($pg-1) * $results_per_page;  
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
		<div class='w-100'>
            <span>Show</span>
            <?php
                echo "<input type='number' id='entry' value='".$results_per_page."' onchange='entryLimit()' style='width: 30px;'>";
            ?>
            <span>entries</span>

            <span style='float: right;'>
			<?php
                echo  "<input type='text' id='search' placeholder='Search...' value='".$search."'>";
			?>
			<input type='button' value='Search' onclick='searchEmployee()' class='btn-primary search'>
			<a href='?page=links/admin/employee_work_shift'><input type='button' value='Reset' class='btn-primary search'></a>
			</span>
        </div>
		<br>
        <table class="table table-striped table-bordered" id="list">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Working Days</th>
                    <th>Time Start</th>
                    <th>Time End</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sql = (!isset ($_GET['search'])) ? "SELECT s.*, e.* FROM `shift` s, employees e WHERE s.employee_id = e.employee_id LIMIT ".$page_first_result.", ".$results_per_page."" : "SELECT s.*, e.* FROM `shift` s, employees e WHERE (e.fname LIKE '".$search."%' OR e.lname LIKE '".$search."%' OR s.employee_id LIKE '".$search."%') AND s.employee_id = e.employee_id LIMIT ".$page_first_result.", ".$results_per_page."";
                    $result = mysqli_query($conn, $sql);
                    $i = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $id = $row['shift_id'];
                            $employee_id = $row['employee_id'];
                            $name = $row['fname'].' '.$row['lname'];
                            $working_days = $row['working_days'];
                            $times = $row['time_start'];
                            $timee = $row['time_end'];
                            
                            echo "<tr><td id = '".$id."'>" . $i . "</td><td>" . $employee_id . "</td><td>" . $name . "</td><td>" . $working_days . "</td><td>" . date('g:i A',strtotime($times)) . "</td><td>". date('g:i A',strtotime($timee)) . "</td><td><center>
                            <a href='javascript:modal(event, ".$row['employee_id'].", ".$row['shift_id'].")'><button class='action-btn edit-btn'>Edit</button></a> 
                            <a onclick='deleteShift(\"".$employee_id."\", \"".$row['shift_id']."\")'><button class='action-btn delete-btn'>Delete</button></a>
                            </center>
                            </td>
                            </tr>";	
							$i++;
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
                        
                    } else {
                        echo "<tr><td colspan='8' align='center'>No employees found!</td></tr>";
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
                <h5 class="modal-title" id="createEmployeeModalLabel"><i class='fa fa-eye'></i> View Edit History</h5>
                <button type="button" class="close" data-dismiss="modal">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
           <table class="table table-striped table-bordered" id="list">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee ID</th>
                    <th>Edit Day</th>
                    <th>Edited Time Start</th>
                    <th>Edited Time End</th>
                    <th>Date Modified</th>
                </tr>
            </thead>
            <tbody>
			<?php
						$sql = ("SELECT * FROM `edited_shift`");
						$result = mysqli_query($conn, $sql);
						
						if (mysqli_num_rows($result) > 0) {
							$i = 1;
							while($row = mysqli_fetch_assoc($result)) {
								$employee_id = $row['employee_id'];
								$eday = $row['edit_day'];
								$times = $row['edit_time_start'];
								$timee = $row['edit_time_end'];
								$dm = $row['date_modified'];
								
								echo "<tr><td>" . $i . "</td><td>" . $employee_id . "</td><td>" . $eday . "</td><td>" . date('g:i A', strtotime($times)) . "</td><td>". date('g:i A', strtotime($timee)) . "</td><td>" . $dm . "</td>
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

	function cM(e) {
		confirm_modal("<i class='fa fa-edit'></i> Create Shift", "links/admin/employee_work_shift/createSched/index.php");
	}

    function modal(e, eid, sid){
		confirm_modal("<i class='fa fa-edit'></i> Edit Shift", "links/admin/employee_work_shift/editSched/index.php?emID="+eid+"&shID="+sid);
	}
	
	function deleteShift(eid, sid) {
		if (confirm("Are you sure you want to delete this Shift?") == true) {
			window.location.replace('./links/admin/employee_work_shift/deletefunc.php?emID='+eid+'&shID='+sid);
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
			<?php if (!isset ($_GET['search'])) {
                    echo 'window.location.replace(url+"&entry="+data+"&search=");';
                } else {
                    echo 'window.location.replace(url+"&entry="+data);';
                }
			?>
        }
    }
</script>