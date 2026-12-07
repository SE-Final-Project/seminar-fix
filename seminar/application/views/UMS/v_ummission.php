<style>
.button-color {
    border: none;
    padding: 15px 40px;
    text-decoration: none;
    display: inline-block;
	border: 2px solid #555555;
}
</style>
<script>
	$(document).ready(function(){
		var color = "#000000";
		get_color_tab(color);
		get_color_body(color);
		get_color_head(color);
	});
	
	function get_color_tab(c_tab){
		document.getElementById("c_tab").style.backgroundColor  = c_tab;
	}
	
	function get_color_body(c_body){
		document.getElementById("c_body").style.backgroundColor  = c_body;
	}
	
	function get_color_head(c_head){
		document.getElementById("c_head").style.backgroundColor  = c_head;
	}
	
	function edit(MsID){
		var url = "<?php echo base_url()."index.php/UMS/ummission/mis_edit";?>";
		$.ajax({
			url: url,
			type: "POST",
			data: {MsID:MsID} ,
			success: function (response) {
				var data = JSON.parse(response);
				document.getElementById("MsID").value = data[0].MsID;				
				document.getElementById("MsName").value = data[0].MsName;
				document.getElementById("MsSeq").removeAttribute("readonly");
				document.getElementById("MsSeq").value = data[0].MsSeq;				
				document.getElementById("MsColor").value = data[0].MsColor;				
				document.getElementById("MsColorBody").value = data[0].MsColorBody;				
				document.getElementById("MsColorHead").value = data[0].MsColorHead;
				get_color_tab(data[0].MsColor);
				get_color_body(data[0].MsColorBody);
				get_color_head(data[0].MsColorHead);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
	}
	
	function remove(MsID)
	{
		var web="<?php echo base_url()?>index.php/UMS/ummission/mis_delete/"+MsID;
		bootbox.confirm("คุณต้องการลบหรือไม่?", function(result) {
		  if(result==true){
			  window.location.href=web;
		  }
		});
	}	
</script>
<div class="row">
	<div class="col-md-12">
		<div class="panel panel-teal">
			<div class="panel-heading">
					<h2><i class="fa fa-bookmark" style="font-size:26px"></i><?php echo nbs(1);?>เพิ่มข้อมูลพันธกิจ</h2>
					<div style="cursor:pointer" class="button-icon pull-right" data-actions-container=""  data-action-collapse='{"target": ".panel-body,.form-group"}'></div>
				</div>
			<div class="panel-body">
				<form class="form-horizontal row-border" id="validate-form" data-parsley-validate method="post" action="<?php echo base_url(); ?>index.php/UMS/ummission/mis_save">
				<div class="form-group">
					<label class="col-sm-1 control-label">ชื่อพันธกิจ</label>
					<div class="col-sm-4">
						<input type="hidden" id="MsID" name="MsID">
						<input type="text" placeholder="ชื่อพันธกิจ" name="MsName" id="MsName" required class="form-control"/>
					</div>
					<label class="col-sm-1 control-label">ลำดับพันธกิจ</label>
					<div class="col-sm-2">
						<input type="text" value="<?php echo count($mis->result_array())+1;?>" readonly placeholder="ลำดับของพันธกิจ" name="MsSeq" id="MsSeq" class="form-control">
					</div>
				</div>
				<div class="form-group">
					<label class="col-sm-1 control-label">สี Tab</label>
					<div class="col-sm-1">
						<input type="color" name="MsColor" id="MsColor" class="form-control" onchange="get_color_tab(this.value)"><br>
						&nbsp;&nbsp;<input type="button" id="c_tab" class="button-color">					
					</div>
					<label class="col-sm-1 control-label">สี Body</label>
					<div class="col-sm-1">
						<input type="color" name="MsColorBody" id="MsColorBody" class="form-control" onchange="get_color_body(this.value)"/><br>
						&nbsp;&nbsp;<input type="button" id="c_body" class="button-color">
					</div>
					<label class="col-sm-1 control-label">สี Head Gear</label>
					<div class="col-sm-1">
						<input type="color" name="MsColorHead" id="MsColorHead" class="form-control" onchange="get_color_head(this.value)"><br>
						&nbsp;&nbsp;<input type="button" id="c_head" class="button-color">
					</div>
				</div>
				<div class="form-group">
							<div class="col-sm-12 col-sm-offset-0">
								<div class="btn-toolbar">
									<input class="btn-success btn pull-right" type="Submit" value="บันทึก">
								</div>
							</div>
						</div>
				</form>
			</div>
		</div>
	</div>
	<div class="col-md-12">
		<div class="panel panel-teal">
			<div class="panel-heading">
				<h2><i class="fa fa-database" style="font-size:26px"></i><?php echo nbs(2);?>ข้อมูลพันธกิจ</h2>
				<div class="panel-ctrls"></div>
			</div>
			<div class="panel-body no-padding">
				<table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
					<thead>
						<tr>
							<th style="text-align:center">No.</th>
							<th style="text-align:center">ชื่อพันธกิจ</th>
							<th style="text-align:center;width:12%">ลำดับของพันธกิจ</th>
							<th style="text-align:center">สีของ tab</th>
							<th style="text-align:center">สีของ body</th>
							<th style="text-align:center">สีของ head gear</th>
							<th style="text-align:center"><center>Option</center></th>
						</tr>
					</thead>
					<tbody>
						<?php 
						$i=1;
						foreach ($mis->result_array() as $row){ ?>
						<tr>
							<td style="text-align:center"><?php echo $i++;?></td>
							<td><?php echo $row['MsName'];?></td>
							<td style="text-align:center"><?php echo $row['MsSeq'];?></td>
							<td style="text-align:center"><button class="button-color" style="background-color:<?php echo $row['MsColor'];?>"></button></td>
							<td style="text-align:center"><button class="button-color" style="background-color:<?php echo $row['MsColorBody'];?>"></button></td>
							<td style="text-align:center"><button class="button-color" style="background-color:<?php echo $row['MsColorHead'];?>"></button></td>
							<td><center>
								<i class="fa fa-edit tooltips" title="แก้ไขข้อมูล" style="cursor:pointer;color:#ecb100;font-size:20px" onclick="edit(<?php echo $row['MsID']; ?>)"></i>
							&nbsp;<i class="fa fa-times-circle tooltips" title="ลบข้อมูล" style="cursor:pointer;color:red;font-size:20px" onclick='remove(<?php echo $row['MsID']; ?>);'></i>
								</center>
							</td>
						</tr>
						<?php 
							}
						?>
					</tbody>
				</table>
			</div>
			<div class="panel-footer"></div>
		</div>
	</div>
</div>