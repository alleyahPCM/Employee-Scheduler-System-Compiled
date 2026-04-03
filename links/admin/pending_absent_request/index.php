<?php
if(!isset($_SESSION['employee_id']) || $_SESSION['auth'] === 'Employee') {
	echo '<script type="text/javascript">window.location.replace("?page=404.html");</script>';
	exit();
}
    $mainurl = '?page=links/admin/pending_absent_request';
    $search = '';

    if (!isset ($_GET['entry'])) {
        $results_per_page = 15; 
        $url = $mainurl;
    } else {
        $results_per_page = $_GET['entry'];
        $url = ''.$mainurl.'&entry='.$results_per_page.'';
    }

    if (!isset ($_GET['search'])) {
        $query = "SELECT * FROM `absence_request` WHERE request_status = 'Pending'";  
    } else {
        $search = $_GET['search'];
        $url = ''.$url.'&search='.$search.'';
        $query = "SELECT ar.*, e.* FROM `absence_request` ar, employees e WHERE ar.request_status = 'Pending' AND (e.fname LIKE '".$search."%' OR e.lname LIKE '".$search."%' OR ar.employee_id LIKE '".$search."%')"; 
    }

    $result = mysqli_query($conn, $query);  
    $number_of_result = mysqli_num_rows($result);  
    $number_of_page = ceil ($number_of_result / $results_per_page);  

    $pg = (!isset ($_GET['pg']) ) ? 1 : $_GET['pg'];  

    $page_first_result = ($pg-1) * $results_per_page;  

    $a = 'approve';
    $d = 'deny';
?>

<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">Pending Absent Requests</h3>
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
			<a href='?page=links/admin/pending_absent_request'><input type='button' value='Reset' class='btn-primary search'></a>
			</span>
	
        </div>
		<br>
			<table class="table table-striped table-bordered" id="list">
				<thead>
                    <tr>
                        <th>Name</th>
                        <th>Leave type</th>
                        <th>Date Start</th>
                        <th>Date end</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>


                    <?php 
					$sql = (!isset ($_GET['search'])) ? "SELECT e.*, ar.* FROM `employees` e, absence_request ar WHERE ar.employee_id = e.employee_id AND ar.request_status = 'Pending' LIMIT ".$page_first_result.", ".$results_per_page."" : "SELECT e.*, ar.* FROM `employees` e, absence_request ar WHERE ar.request_status = 'Pending' AND ar.employee_id = e.employee_id AND (e.fname LIKE '".$search."%' OR e.lname LIKE '".$search."%' OR ar.employee_id LIKE '".$search."%') LIMIT ".$page_first_result.", ".$results_per_page."";
					 $result = mysqli_query($conn, $sql);
					if (mysqli_num_rows($result) > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $field1name = $row["fname"];
                            $mname = substr($row["mname"],0,1);
                            $field2name = $row["lname"];
                            $field3name = $row["leave_type"];
                            $field4name = $row["date_start"];
                            $field5name = $row["date_end"];
                            $field6name = $row["reason"];
                            echo '
                                <input type="hidden" id="'.$row['request_id'].'-reason" value="' . $field6name . '">
                                <tr id="'.$row['request_id'].'">
                                    <td>' . $field1name . ' ';
                                    if ($mname != NULL) {
                                        echo $mname.'. ';
                                    }
                                    echo $field2name . '</td> 
                                    <td>' . $field3name . '</td> 
                                    <td>' . date('m/d/Y', strtotime($field4name)) . '</td> 
                                    <td>' . date('m/d/Y', strtotime($field5name)) . '</td> 
                                    <td><div class="reason-container">' . substr($field6name, 0, 20) . '<a onclick="expandReason('.$row['request_id'].')"><button class="view-btn">View</button></a></div></td>
                                    <td><center>
                                    <a href="javascript:Appmodal(event, \''.$a.'\', \''.$row['request_id'].'\')" class="edit_btn"><button class="action-btn edit-btn">Approve</button></a> 
                                    
                                    <a href="javascript:Denmodal(event, \''.$d.'\', \''.$row['request_id'].'\')" class="del_btn"><button class="action-btn delete-btn">Deny</button></a> 
                                    </center></td>
                                </tr>';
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
                        $result->free();
                    } else {
						echo "<tr><td colspan='8' align='center'>No Records found!</td></tr>";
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
<script type="text/javascript">

//	var originalConfirm = window.confirm;
//	window.confirm = function(args, callback) {
//		document.querySelector("html").classList.add("darkenPage");
//		setTimeout(function() {
//			var x = originalConfirm(args);
//			document.querySelector("html").classList.remove("darkenPage");
//			callback(x);
//		});
//	}

	function openMod(e, stat, id) {
		var req = $("#request_leave").val();
		var date_start = $("#date_start").val();
		var date_end = $("#date_end").val();
		var reason = $("#reason").val();
		uni_modal("<i class='fa fa-info-circle'></i> Status", "links/admin/pending_absent_request/Process.php?stat=" + stat + "&id="+id);
		e.preventDefault;
	}
	
	function refresh() {
		location.reload();
	}

	 function Appmodal(e, stat, id) {	
		openMod(e, stat, id);
    }
	
	function Denmodal(e, stat, id) {
		if (confirm("Are you sure you want to deny this Request?") == true) {
			window.location.replace('links/admin/pending_absent_request/Process.php?stat='+stat+'&id='+id);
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

    
    function expandReason(id) {
        var data = document.getElementById(id+"-reason").value;
        $("#reasonModal").modal('show');
        document.getElementById("reason").innerHTML = "";
		$("#reason").append('<p class="ow-anywhere">'+data+'</p>');
    }

</script>