<?php include(dirname(dirname(__FILE__))."/v_sam_main.php"); ?>
<script language='javascript'>
$(document).ready(function() {
	var add_seminar_list_table = $(".add_seminar_list_table").DataTable({
		"language": {
			"lengthMenu": "_MENU_",
			"zeroRecords": "<center>ไม่พบรายการ<center>",
			"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
			"infoEmpty": "ไม่พบรายการ",
			"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
			"paginate": {
				"next": "ถัดไป",
				"previous": "ย้อนกลับ"
			},
			"searchPlaceholder": "Search..."
		},
		"createdRow": function (row, data, index) {
			$.each(row,function(index) {
				$(row).addClass('tr_table');
			});
		}
	});
	
	
});
  
	
</script>

<div class="col-md-12">
	<div class="panel panel-default">
		<div class="panel-heading panel_table_iserl">
			<h2>ตาราง</h2>
			<div class="panel-ctrls"></div>
		</div>
		<div class="panel-body">	
			<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover">
				<thead> 
					<tr>
						<th>ลำดับ</th>
						<th>รหัสนิสิต</th>
						<th>ชื่อ - นามสกุล</th>
						<th>อาจารย์ที่ปรึกษา</th>
						<th>ดำเนินการ</th>
					</tr>
				</thead> 
				<tbody>
					<?php
					$index=0;
					foreach($rs_person_year->result() as $row){
					?>
						<tr>
							<td align="center"><?php echo ++$index; ?></td>
							<td><?php echo $row->ps_code; ?></td>
							<td><?php echo $row->ps_name; ?></td>
							<td><?php echo $row->gp_master_name; ?></td>
							<td align="center">
								<a class="btn btn-social btn-google btn_check_iserl tooltips ti ti-search" onclick="student_info(<?php echo $row->ps_person_id; ?>);" title="คลิกปุ่มเพื่อดูข้อมูลผู้สัมมนา" ></a>
								<a  class="btn btn-inverse btn_check_iserl tooltips ti ti-panel" onclick="select_student(<?php echo $row->ps_person_id; ?>);" title="คลิกปุ่มเพื่อจัดการบทความสัมมนา" ></a>
							</td>
						</tr>
			<?php	}?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script  language='javascript'>
	function select_student(student_id){
		//10006
		post('<?php echo site_url()."/sam/Student_topic/index"; ?>',{"student_id" : student_id});
	}
	
	function student_info(student_id){
		//10006
		post('<?php echo site_url()."/sam/Student_status/index"; ?>',{"student_id" : student_id});
	}
	
	$(function() {
		$('.table').dataTable({
			"bLengthChange": false,
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า (ทั้งหมด _MAX_ รายการ)",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
			},
				"searchPlaceholder": "Search..."
			}
		});
		$('.dataTables_filter').find('label>input').attr('placeholder','Search...');
	});

	$(document).ready(function() {
		$('.dataTable').each(function(index, el) {
			$('.dataTables_filter input').eq(index).attr('placeholder','Search...');
			$('.panel-ctrls').eq(index).append($('.dataTables_filter').eq(index).addClass("pull-right")).find("label").addClass("panel-ctrls-center");
			$('.panel-ctrls').eq(index).append($('.dataTables_length').eq(index).addClass("pull-left")).find("label").addClass("panel-ctrls-center");
			$('.panel-footer').eq(index).append($(".dataTable+.row").eq(index));
		});
	});
</script>