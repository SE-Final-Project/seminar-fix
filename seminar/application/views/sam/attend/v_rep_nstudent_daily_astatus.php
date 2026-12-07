<script type="text/javascript">
	$(document).ready(function(){
		// get_datatable();
	});

	function get_datatable()
	{
		var url = "<?php echo site_url($this->config->item("seps_folder").'attend/Attend_report/nstudent_daily_astatus')?>";
		$.post(url, {   }, function( data,status,xhr ) {
			datajson = JSON.parse(data);
			                
			var table = $('#datatableform').DataTable({
				data: datajson,  
					"columns": [
					{"data": "asch_date"},
					{"data": "num_student"},
					{"data": "num_present"},
					{"data": "num_late"},
					{"data": "num_sick_leave"},
					{"data": "num_personal_leave"},
					{"data": "num_absent"},
					{"data": "alt_time"} 
				]
			});
  
		});		
	}
 
	function update_status(thisdate)
	{
		console.log('thisdate :: '+thisdate);
		var url = "<?php echo site_url($this->config->item("seps_folder").'attend/Attend_report/update_daily_status')?>";
		$.post(url, { thisdate:thisdate }, function( data,status,xhr ) {
			$( "#myform" ).submit();
			// datajson = JSON.parse(data);
			// $('#tb_std_list').html(datajson.tb_std_list);
			// $('#tb_std_list').html(data);
			// $('.dataTable-Export').DataTable();
			// console.log(datajson.last_query);
		});
	}
	
</script>
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default" data-widget='{"draggable": "false"}'>
			<div class="panel-heading panel_heading_iserl">
				<h2>ตารางสรุปจำนวนนักเรียนรายวัน จำแนกตามสถานะ </h2>
			</div>
			<div class="panel-body">
 
 
				<form class="form-horizontal" method="POST"   action="<?php echo site_url($this->config->item("seps_folder").'attend/attend_report/rep_nstudent_daily_astatus');?>" name="myform" id="myform">
					<?php echo $search_condition; ?>				
				</form>
<?php	
			if( isset($rs_attend) )
			{
?>
			<table id="" class="table table-striped table-bordered table_iserl no-footer table-hover " cellspacing="0" width="100%">
				<thead>
					<tr>
						<th style="text-align:center; text-valign:center;" rowspan="2" >วันที่</th>
						<th style="text-align:center;" colspan="6">จำนวนนักเรียน ลงชื่อเข้าโรงเรียน</th>
						<th style="text-align:center;" rowspan="2" >เวลาเริ่มสาย</th>
						<th style="text-align:center;" rowspan="2" >ดำเนินการ</th>
					</tr>
					<tr> 
						<th style="text-align:center;" >ทั้งหมด</th>
						<th style="text-align:center;" >มาเรียน</th>
						<th style="text-align:center;" >ขาด</th>
						<th style="text-align:center;" >ลาป่วย</th>
						<th style="text-align:center;" >ลากิจ</th>
						<th style="text-align:center;" >สาย</th> 
					</tr>
				</thead>
				<tbody>				
<?php
				foreach( $rs_attend->result() as $row)
				{
?>
					<tr align="center">
						<td><?php echo abbreDate2($row->asch_date); ?></td>
						<td><?php echo $row->num_student;?></td>
						<td><?php echo $row->num_present;?></td>
						<td><?php echo $row->num_absent;?></td>
						<td><?php echo $row->num_sick_leave;?></td>
						<td><?php echo $row->num_personal_leave;?></td>
						<td><?php echo $row->num_late;?></td>
						<td><?php echo $row->alt_time;?></td>
						<td><button class="btn btn-social btn-google-alt btn_iserl tooltips" title="คลิกปุ่มเพื่อค้นหาข้อมูล"   onClick="update_status('<?php echo $row->asch_date; ?>')" ><span> ประมวลคนขาดเรียน</span></button>
						</td>
<?php
				}
?>
				</tbody>
				</table>
<?php
			}
?>
			</div>
		</div>
	</div>
</div>