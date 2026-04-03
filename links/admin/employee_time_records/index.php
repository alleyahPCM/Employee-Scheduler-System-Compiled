<?php
if (!isset($_SESSION['employee_id']) || $_SESSION['auth'] === 'Employee') {
	echo '<script type="text/javascript">window.location.replace("?page=404.html");</script>';
	exit();
}
?>

<link rel="stylesheet" href="<?= base_url ?>plugins/fullcalendar/main.css">
<script src="<?= base_url ?>plugins/fullcalendar/main.js"></script>

<style>
	.cursor-pointer {
		cursor: pointer !important;
	}

	.fc-toolbar-chunk button {
		text-transform: capitalize !important;
	}

	.fc-daygrid-event {
		cursor: pointer !important;
	}

	input::-webkit-outer-spin-button,
	input::-webkit-inner-spin-button {
		-webkit-appearance: none;
		margin: 0;
	}

	.search {
		border: none;
		padding: 5px;
	}
</style>
<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">Time Records</h3>
		<div class="card-tools">
			<input type='number' id='search' placeholder='Filter Employee ID...' max='6'>
			<input type='button' value='Search' onclick='searchEmployee()' class='btn-primary search'>
			<a href='?page=links/admin/employee_time_records'><input type='button' value='Reset'
					class='btn-primary search'></a>
		</div>
	</div>
	<div class="card-body">
		<div class="container-fluid">
			<div id="calendar"></div>
		</div>
	</div>
</div>


<div class="modal fade" id="createEmployeeModal" role="dialog">
	<div class="modal-dialog" role="document" style="max-width: 1000px;">
		<div class="modal-content" style="padding: 10px">
			<div class="modal-header">
				<h5 class="modal-title" id="createEmployeeModalLabel"><i class='fa fa-eye'></i> Absent Record</h5>
				<button type="button" class="close" data-dismiss="modal">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div id="table_container">
				<table class="table table-striped table-bordered" id="table" data-toggle="table">
					<thead>
						<tr>
							<th>#</th>
							<th data-field='id'>Employee ID</th>
							<th>Employee Name</th>
							<th>Status</th>
						</tr>
					</thead>
					<tbody id='abs_cont'>
						<script>
							function loadData(date) {
								var url = "links/admin/employee_time_records/absent_record.php?date_search=" + date;
								$("#abs_cont").load(url);
							}

						</script>
					</tbody>
				</table>
			</div>
			<script>


				$(function () {
					$('#table').bootstrapTable({
						formatSearch: function () {
							return 'Search Employee ID'
						}
					})

					$('.fixed-table-toolbar').append("<div class='search btn-group'><input type='date' id='searchDate' class='form-control' style='display:block;' onchange='loadData(document.getElementById(\"searchDate\").value)'/></div>")
					document.getElementById('searchDate').valueAsDate = new Date();
												var today = new Date();
					loadData(today.getFullYear() + "-" + today.getMonth() + "-" + today.getDate());


					$.ajaxSetup({
						cache: false
					});
					function loadData(date) {
						var url = "links/admin/employee_time_records/absent_record.php?date_search=" + date;
						$("#abs_cont").load(url);
					}

				})
			</script>

			<div class="modal-footer">
				<button type="button" class="btn btn-secondary rounded-0" data-dismiss="modal" id='addLink'>Dismiss</button>
			</div>
		</div>
	</div>
</div>

<script>
document.getElementById("addLink").onclick = function () {document.getElementById('searchDate').valueAsDate = new Date(); var today = new Date();
					loadData(today.getFullYear() + "-" + today.getMonth() + "-" + today.getDate());}
	function renderCalendar() {
		var search = document.getElementById('search').value;
			<?php
            $mainurl = '?page=links/admin/employee_time_records';
            if (!isset($_GET['search']) || ctype_digit($_GET['search']) == false) {
	            $arr = array();
	            $x = 0;
	            $s = " select * from time_record";
	            $result = mysqli_query($conn, $s); //executes sql statement (location, sqlcode)
            	$num = mysqli_num_rows($result); //determines number of rows retrieved
            	while ($row = mysqli_fetch_array($result)) {
		            $arr[$x] = $row;
		            $x++;
	            }
	            $js_array = json_encode($arr);
	            echo 'var data = ' . $js_array . ';';
	            $arr = array();
	            $x = 0;
	            $s = " select * from absence_request where request_status = 'Approved'";
	            $result = mysqli_query($conn, $s); //executes sql statement (location, sqlcode)
            	$num = mysqli_num_rows($result); //determines number of rows retrieved
            	while ($row = mysqli_fetch_array($result)) {
		            $arr[$x] = $row;
		            $x++;
	            }
	            $js_array = json_encode($arr);
	            echo ' var absent = ' . $js_array . ';';
            } else {
	            $arr = array();
	            $x = 0;
	            $s = " select * from time_record where employee_id like '" . $_GET['search'] . "%'";
	            $result = mysqli_query($conn, $s); //executes sql statement (location, sqlcode)
            	$num = mysqli_num_rows($result); //determines number of rows retrieved
            	while ($row = mysqli_fetch_array($result)) {
		            $arr[$x] = $row;
		            $x++;
	            }
	            $js_array = json_encode($arr);
	            echo 'var data = ' . $js_array . ';';
	            $arr = array();
	            $x = 0;
	            $s = " select * from absence_request where request_status = 'Approved' and employee_id like '" . $_GET['search'] . "%'";
	            $result = mysqli_query($conn, $s); //executes sql statement (location, sqlcode)
            	$num = mysqli_num_rows($result); //determines number of rows retrieved
            	while ($row = mysqli_fetch_array($result)) {
		            $arr[$x] = $row;
		            $x++;
	            }
	            $js_array = json_encode($arr);
	            echo ' var absent = ' . $js_array . ';';
	            echo 'document.getElementById("search").value = ' . $_GET['search'];
            }

            ?>


			data.forEach(function (item, index) {
				var col = (item['shift_status'] == 'Late') ? 'red' : 'blue';
				var event_item = {
					id: item['time_record_id'],
					title: item['employee_id'],
					start: item['date'],
					end: item['date'],
					color: (item['shift_status'] == 'Absent') ? 'orange' : col,
					display: 'list-item'
				}
				events.push(event_item)
			});

		absent.forEach(function (item, index) {
			var d = new Date(item['date_end']);
			d.setDate(d.getDate());
			console.log(d);
			var event_item = {
				id: 'req' + item['request_id'],
				title: item['employee_id'] + ' - On Leave',
				start: item['date_start'],
				end: d,
				color: 'rgb(92, 184, 92, 0.7)',

			}
			events.push(event_item)
		});

		var date = new Date()
		var d = date.getDate(),
			m = date.getMonth(),
			y = date.getFullYear()
		var Calendar = FullCalendar.Calendar;
		var calendar = new Calendar(document.querySelector('#calendar'), {
			contentHeight: 620,
			customButtons: {
				Absent: {
					text: 'View Absent',
					click: function () {
						$("#createEmployeeModal").modal('show');
					},
				}
			},
			headerToolbar: {
				left: 'prevYear,prev,next,nextYear,today',
				center: 'title',
				right: 'listMonth,dayGridMonth,Absent'
			},
			fixedWeekCount: false,
			themeSystem: 'bootstrap',
			//Random default events
			events: events,
			editable: false,
			droppable: false, // this allows things to be dropped onto the calendar !!!
			drop: false,
			eventTextColor: '#000',
			eventClick: function (info) {
				var id = info.event.id
				if (id.startsWith('req') == false) {
					uni_modal("<i class='fa fa-calendar-day'></i> Time Record Detail", "links/admin/employee_time_records/view_record.php?id=" + id);
				}
			},
			noEventsContent: 'No Records Found',
			displayEventTime: false
		});

		calendar.render();
		$(".fc-event-title").attr('style', 'color: black !important');
		var event = calendar.getEventById('2') // an event object!
	}

	function searchEmployee() {
		var data = document.getElementById("search").value;
		var url = <?php echo json_encode($mainurl); ?>;
		(data != '') ? window.location.replace(url + "&search=" + data) : window.location.replace(url);
	}

	function searchDate() {
		var data = document.getElementById("searchDate").value;
		var url = <?php echo json_encode($mainurl); ?>;
		(data != '') ? window.location.replace(url + "&date_search=" + data) : window.location.replace(url);
	}

	var events = [];
	$(document).ready(function () {
		renderCalendar();
	})
</script>