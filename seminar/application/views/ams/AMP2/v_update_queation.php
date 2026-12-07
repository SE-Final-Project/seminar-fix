<script type="text/javascript" src="<?php echo base_url(); ?>js/jquery-1.7.2.min"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>js/amp/source/jquery.fancybox.css?v=2.1.5" media="screen" />
<script type="text/javascript" language="javascript">
	$(document).ready(function(){
		$(".fancybox").fancybox({
			'height' 			: '70%',
			'width' 			: '80%',
			'transitionIn'		: 'none',
			'transitionOut'		: 'none',
			'type'				: 'iframe'
		});
	});	
</script>
<style>
div.imgdel {
	width: 30px;
	height: 30px;
	cursor: pointer;
	background: url("<?php echo base_url()?>images/delete-default.png") no-repeat top right;
	background-size: 30px 30px;
	float: right;
}
</style>
<script type="text/javascript">
	function setId(id){
		var val = id.replace("a_","");
		$("#idQstn").val(val);
		console.log("Update question id success!");
	}
	function add_question(){
		var objTable = document.getElementById('mytable');
		var objBody = objTable.tBodies[0];
		var objRow = objBody.rows;
		var nQstn = parseInt($("#numQuestion").val());//num question
		
		var newRow = objBody.insertRow(nQstn);
		nQstn++;
		console.log("Creating question rows.. "+nQstn);
		newRow.id = "qstnRow_"+nQstn;
		var newCell = null;

		newCell = newRow.insertCell(0);
		newCell.setAttribute("style","width:56%;");
		newCell.innerHTML = "<div style='width:8%;float:left;padding:8px 0px 0px 0px;'>"+nQstn+".</div><div style='width:82%;float:left;padding:4px 0px 4px 0px;'><input type='text' id='qstn_"+nQstn+"' name='qstn_"+nQstn+"' /></div>&nbsp;&nbsp;<a href='javascript:void(0);' style='float:right;margin-top:0.5em;padding:4px 0px 4px 0px;'><img src='<?php echo base_url()?>images/icons/color/add.png' /></a>&nbsp;&nbsp;";
		
		newCell = newRow.insertCell(1);
		newCell.id = "scrCell";
		newCell.setAttribute("style","width:35%;padding:0px;");
		newCell.innerHTML = "<center><div style='padding:4px 0px 4px 0px;background-color:none;height:100%;width:25.7em;overflow-x:auto;verical-align:middle;'><table class='da-table' style='width:100%;table-layout:fixed;'><tr></tr></table></div></center>";
		
		newCell = newRow.insertCell(2);
		newCell.setAttribute("style","border-right:none;width:7%;")
		var detail = "<center><a class='fancybox' onclick='setId(this.id);' id='a_"+nQstn+"' title='จัดการ \"ตัวเลือก / เกณฑ์\"' href='<?php echo base_url();?>index.php/AMP/regist/c_question/addScore' id='addScore_"+nQstn+"' ><img src='<?php echo base_url()?>images/icons/color/application_edit.png' /></a></center>"+
		"<input type='hidden' id='nScr_"+nQstn+"' name='nScr_"+nQstn+"' value='0' />";
		newCell.innerHTML = detail;
		
		newCell = newRow.insertCell(3);
		newCell.setAttribute("style","vertical-align:top;width:30px;border-left:none;padding:0px;");
		newCell.innerHTML = '<div title="คลิกเพื่อลบทั้งแถว" onClick="" id="delRow_'+nQstn+'" name="delRow_'+nQstn+'" class="imgdel"></div>';
		$("#numQuestion").val(nQstn);
		console.log("Create question rows "+nQstn+" success!");
	}

	$(document).ready(function(){
		$("#numQuestion").val(0);
		console.log("Creating first question rows..");
		add_question();
	});
</script>
                <!-- Main Content Wrapper -->
                <div id="da-content-wrap" class="clearfix">
                
                	<!-- Content Area -->
                	<div id="da-content-area">
						
						<div class="grid_4_center">
                        	<div class="da-panel">
                            	<div class="da-panel-header">
                                	<span class="da-panel-title">
										<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>สร้างแบบประเมินปลายปิดแบบกำหนดค่า</b>
                                    </span>
                                </div>
								<div class="da-panel-content">
									<form class="da-form" method="post" action="*">
										<table class="da-table" style="width:100%;" id="mytable" name="mytable">
											<thead>
												<tr>
													<th style="width:56%;text-align:center;">หัวข้อ/คำถาม</th>
													<th style="width:35%;text-align:center;">ตัวเลือก/เกณฑ์</th>
													<th style="width:8%;text-align:center;" colspan="2">เครื่องมือ</th>
												</tr>
											</thead>
											<tbody></tbody>
										</table>
										<div class="da-button-row">
											<input type="button" class="da-button gray left" onclick="javascript:add_question();" id="addQstnBtn" name="addQstnBtn" value="+" />
											<input type="submit" class="da-button green right" id="submitBtn" name="submitBtn" value="ตกลง" />
											<input type="hidden" id="idQstn" name="idQstn" />
											<input type="hidden" id="numQuestion" name="numQuestion" value="0" />
										</div>
									</form>
								</div>
                            </div>
                        </div>
						
                    </div>
                </div>