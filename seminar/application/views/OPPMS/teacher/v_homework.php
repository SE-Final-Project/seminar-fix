<?php
/*
		Description for Controller/Model/View : View สำหรับมอดูลจัดการการบ้าน
		Last Update By : Ruksina Prommee
		Last Update : 10/09/2560 
*/
?>
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">

<!-- jGrowl Plugin -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />

<script>
function create_button(){
	$('#insert_hw').modal();
}

$( document ).ready(function() {
	
	$('#btn-save-create_hw').click(function() {
		//alert('save_btn');
		var count;
			$('.indexcount').each(function(index){
				count = index++;
			});
		count+= 2;
		//alert(count);
		var name_hw = $("#subject_hw").val();
		var detail_hw = $('textarea#description_homework').val();
		if(name_hw==''){ 
			alert("No value hw name"); 
		}else{
			$.ajax({
				url: "<?php echo base_url();?>index.php/OPPMS/Teacher/insert_create_homework",
				type: "post",
				data: {
					subject_hw : name_hw,
					description_homework : detail_hw
				},
				success: function(result){
					var data = JSON.parse(result);
					id = data.hw_id;
					date = data.hw_date;
					$('#hw_table').append(
								"<tr id='hw_row"+id+"'>"
									+"<td class='indexcount'><center></center></td>"
									+"<td id='name"+id+"'>"+$('#subject_hw').val()+"</td>"
									+"<td>"+date+"</td>"
								+"</tr>"
							);
					rerow();
					$('#subject_hw').val('');
					$('#description_homework').val("");
					$('#insert_hw').modal('toggle');
					notics_succuess_save();
				},
				error: function(){
					notics_error();
				}
			});
		}
		
	});
	
});

function clear_modal(){
	<!--$("#hello").remove();-->
	$("#subject_hw").val("");
	$("#description_homework").val("");
	
}
function rerow(){
	$('.indexcount').each(function(index){
		index++;
		$(this).html("<center>"+index+"</center>")
	});
}
function notics_succuess_save(){
	////console.log("success");
	 new PNotify({title: 'New Thing',
		title: 'แจ้งเตือน',
		text: 'บันทึกข้อมูลเสร็จสมบูรณ์',
		type: 'success',
		icon: 'ti ti-check',
		styling: 'fontawesome'
	}); 
}
</script>

<div class="panel panel-blue" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility:visible; opacity: 1; display: block; transform: translateY(0px);" >
	<div class="panel-heading">
		<strong>เลือกการบ้านเพื่อตรวจ</strong></b>
	</div>	
	<br>
	
	<div class = "col-md-12">
	<button class="btn btn-lg btn-primary tooltips" onclick="create_button()">
							<i class="ti ti-plus">
								สร้างการบ้าน
							</i> 
	</button>
	</div>
	<br>
	<div class="form-group">
		<div class="form-group">
			<div class="col-md-12">
				<table  class="table table-striped table-bordered clickable" cellspacing="0" width="100%">
					<thead>
						<tr>
						<th style="text-align:center; width: 25%;">ลำดับ</th>
						<th style="text-align:center; width: 50%">ชื่อการบ้าน</th>
						<th style="text-align:center; width: 25%">วันที่สั่ง</th>
						</tr>
					</thead>
					<tbody id="hw_table">
							<?php
								$i = 1;
								if(isset($hw))
									foreach($hw as $index => $row){
							?>
										<tr id="hw_row<?php echo $row->chw_id; ?>">
											<td class='indexcount'><center><?php echo $i; ?></center></td>
											<td id='name<?php echo $row->chw_id; ?>'><?php echo $row->chw_name; ?></td>
											<td>
												<?php echo fullDateP($row->chw_date); ?>
											</td>
										</tr>
							<?php
									$i++;
								} ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<!--Modal Insert-->
<form>
	<div id="insert_hw" class="modal fade" role="dialog">
		<div class="modal-dialog">
										<div class="modal-content">
											<div class="modal-header bg-info">
												<button type="button" class="close" data-dismiss="modal">&times;</button>
													<h2 class="modal-title" >สร้างการบ้าน</h2>
														</div>
													<div class="modal-body">
														<div class = "form-horizontal">
															<div class="form-group">
																<label for="inputPassword" class="col-md-4">ชื่อการบ้าน:<span style="font-weight:normal; color:red;" class="required"> *</span></label>
									
																	<div class="col-md-12">
																		<input class="form-control" name = "subject_hw" id = "subject_hw" type="text" placeholder="ใส่ชื่อของการบ้าน">
																	</div>
															</div>
														
														<div class="form-group">
															<label for="inputPassword" class="col-md-4">รายละเอียดของการบ้าน:</label>
															<div class="col-md-12">
															<textarea class="form-control" name="description_homework" id = "description_homework" placeholder="ใส่รายละเอียดเกี่ยวกับการบ้าน"></textarea>
															</div>
														</div>	
														</div>
													</div>
											<div class="modal-footer">
													<div class="pull-left">
														<button type="button" onclick="clear_modal()" class="<?php echo $this->config->item('cls_cancel');?>  btn">เคลียร์</button>
														<button class="<?php echo $this->config->item('cls_cancel');?>  btn" data-dismiss="modal" type="button" ><?php echo $this->config->item('txt_cancel');?></button>
													</div>
													<div class="pull-right">
														<button type="button" class="btn btn-success" id="btn-save-create_hw">บันทึก</button>
													</div>
											</div>
										</div>
		</div>
	</div>
	</form>