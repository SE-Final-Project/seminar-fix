<!--
	* File Name : v_add_open_question  //ชื่อไฟล์หน้าวิว
	* display data name text section And input from of name text section for add //ระบุการทำงานของวิว
	* input 			:   open_question  // ระบุข้อมูลเข้า (Input) 
	* output			:  show_open_question //ระบุข้อมูลส่งกลับคืน (Output)  
	* @author			: Thanucthai //ระบุชื่อผู้สร้างไฟล์คลาส
	* @Create Date		: 2560-06-26    //ระบุวันที่สร้างฟังก์ชัน ในรูปแบบ YYYY-MM-DD (ปี พ.ศ.)
*/-->
<!-- for amis -->
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<?php
	$dis = ($cnfm == 1)?"readonly='readonly'":"";
	//$path = site_url()."/".$this->config->item("amp_path");
?>
<style>
	.ui-autocomplete{
		list-style-type: circle;
		background-color: white;
		border: 1px solid black;
		border-radius: 0px 0px 10px 10px;
		padding: 15px 15px 15px 25px;
		max-height: 400px;
		width: 100vh;
		overflow: auto;
	}
	.ui-menu-item:hover{
		background-color: bisque;
	}
	.ui-helper-hidden-accessible { display:none; }
</style>
<script type="text/javascript">
	var cnfm = <?php echo $cnfm;?>;
	var listQstn = new Array(); 
	$(function(){
		var data = <?php echo $listQuestion;?>;
		listQstn = $.map(data, function (item) { return {label:((item.qt_negative=='0')?'[+] ':'[-] ')+item.qt_detail,value:item.qt_detail,id:item.qt_id,neg:item.qt_negative}; });
	});
	function initial_textarea(){
		$("textarea").on('change',function (event, ui){
			var td = $(this).closest('tr');
			var svalue = $(event.target).val();
			var check = false;
			$.each(listQstn, function(k, v){
				if(v.value.localeCompare(svalue) == 0){
					if(v.neg == 1){
						// td.find("input[type=checkbox]").prop("checked",true);
						td.find('.icheck input').iCheck('check');
					}else{
						td.find('.icheck input').iCheck('uncheck');
						// td.find("input[type=checkbox]").prop("checked",false);
					}
					
					td.find("input[type=checkbox]").prop("disabled",true);
					check = true;
					setData(event.target,v.id,'')
					return;
				}
			});
			if(!check){
				td.find("input[type=checkbox]").removeAttr("disabled");
				setData(event.target,0,svalue);
			}
		}).autocomplete({
			source : listQstn,
			search: function(event, ui) {
				//var sValue = $(event.target).val();
				var aSearch = new Array();
				$(listQstn).each(function(iIndex, sElement) {
					aSearch.push(sElement);
				});
				$(this).autocomplete('option', 'source', listQstn);
			},
			minLength:2,
			select: function( event, ui ){
				//console.log(ui.item+" "+ui.item.value+" "+ui.item.label);
				var td = $(this).closest('tr');
				if(ui.item.neg == 1){
					td.find('.icheck input').iCheck('check');
					// td.find("input[type=checkbox]").prop("checked",true);
				}else{
					td.find('.icheck input').iCheck('uncheck');
					// td.find("input[type=checkbox]").prop("checked",false);
				}
				td.find("input[type=hidden][id=neg]").val(ui.item.neg);
				// td.find("input[type=checkbox]").prop("disabled",true);
				
				setData(event.target,ui.item.id,ui.item.value);
			},
			open: function(event, ui){
				// $( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
			},
			close: function(){
				// $( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
			}
		});
	}

	function setData(target,id,qstn){
		var td = $(target).parent();
		var tr = td.parent();
		//console.log(target);
		if(id){
			tr.find("input[type=hidden][id=idqt]").val(id);
			tr.find("input[type=hidden][id=qstn]").val('');
		}else{
			tr.find("input[type=hidden][id=idqt]").val(0);
			tr.find("input[type=hidden][id=qstn]").val(qstn);
		}
	}
	function btnsubmit(){
		$("div#dialog").dialog({resizable:false,draggable:false,open:function(){$(".ui-dialog-titlebar-close").hide()}});

	}
	function setCheckvalue(target){
		var neg = $(target).closest('tr').find("input[type=hidden][id=neg]");
		console.log(neg.val());
		if(neg.val() == 0)
			neg.val(1);
		else
			neg.val(0);
	}

	$(document).ready(function (){

		$('body').css('height', 'auto');
		$('.chk_obj').on('ifChanged', function(event){
		  setCheckvalue(event.target);
		});
		initial_textarea();
	});
</script>
<script type="text/javascript">
	function add_openQ(){
		var nQstn = parseInt($("#addQstn").attr("nqstn"));
		nQstn++;
		var ele = "<tr id='row_"+nQstn+"' style='background-color:white;'><td style='width:15%;'>";
		//ele += "<textarea style='min-width:100%;float:right;' id='qt_"+nQstn+"' class='qstn'></textarea>";
			ele += "<input type='hidden' name='idqt[]' id='idqt' value='0' />";
			ele += "<input type='hidden' name='qstn[]' id='qstn' value='' />";
			ele += "<input type='hidden' name='neg[]' id='neg' value='0' />";
		////////////////////////
			ele += "<label class='checkbox-inline icheck'>";
			ele += "<input type='checkbox' class='chk_obj' id='inlinecheckbox1'  title='นิยามเชิงลบ'>  นิยามเชิงลบ  </label></td>";
			ele += "<td style='width: 13%;'><span class='pull-right'>น้ำหนัก </span></td>";
			ele += "<td><input type='text' class='form-control text-right' id='weight' name='weight[]' value='0.00' /><br><textarea class='form-control' style='resize: vertical;' id='qt_"+nQstn+"' class='qstn' required></textarea></td>";
			
			ele += "<td style='vertical-align: middle;' width='10%'><center>";
			ele += "<a href=\"#\" onclick='delete_openQ(this)' class=\"btn btn-danger \"><i class=\"ti ti-close\"></i></a>";
			
			ele += "</center></td></tr>";
			$('#qstn_row').append(ele);
			$("#addQstn").attr("nqstn",nQstn);

			$('.icheck input').iCheck({
				checkboxClass: 'icheckbox_minimal-blue',
				radioClass: 'iradio_minimal-blue'
			});
		// $(".link").tipsy({gravity:'s'});
	}
	function delete_openQ(obj){
		var tr = $(obj).parentsUntil("tr").parent();
		$(tr).remove();
		$(".tipsy").remove();
		
		var nQstn = parseInt($("#addQstn").attr("nqstn"));
		$("#addQstn").attr("nqstn",(--nQstn));
	}
	function push_openQ(data){
		//console.log(data);
		var dis = "<?php echo $dis;?>";
		var ele = "<tr id='row_1' style='background-color:white;'><td style='width:15%;'>";
		//ele += "<textarea style='min-width:100%;float:right;' id='qt_1' class='qstn'>"+data.qt_detail+"</textarea>";
			ele += "<input type='hidden' name='sqtmdtId' id='sqtmdtId' value='"+data.sqtmdt_id+"' />";
			ele += "<input type='hidden' name='sqtmdtSeq' id='sqtmdtSeq' value='"+data.sqtmdt_qt_seq+"' />";
			
			ele += "<input type='hidden' name='idqt[]' id='idqt' value='"+data.qt_id+"' />";
			ele += "<input type='hidden' name='qstn[]' id='qstn' value='' />";
			ele += "<input type='hidden' id='neg' name='neg[]' value='"+data.qt_negative+"' />";
			//"+((data.qt_negative==0)?"disabled='disabled'":"checked='checked' disabled='disabled'")+"
		ele += "<label class='checkbox-inline icheck' >";
			ele += "<input type='checkbox' class='chk_obj' id='inlinecheckbox1'  title='นิยามเชิงลบ' "+((data.qt_negative==0)?'':'checked')+">  นิยามเชิงลบ  </label></td>";
			ele += "<td style='width: 13%;'><span class='pull-right'>น้ำหนัก </span></td>";
			ele += "<td><input type='text' class='form-control text-right' id='weight' name='weight[]'  value='"+data.sqtmdt_weight+"' "+dis+" /><br><textarea class='form-control' style='resize: vertical;' id='qt_1' class='qstn' required>"+data.qt_detail+"</textarea></td>";
			
			ele += "<td style='vertical-align: middle;' width='10%'><center>";
			ele += "<a href=\"#\" onclick='delete_openQ(this)' class=\"btn btn-danger \"><i class=\"ti ti-close\"></i></a>";
			
			ele += "</center></td></tr>";
		$('#qstn_row').append(ele);
	}
</script>

<!-- Main Content Wrapper -->


	<!-- Content Area -->
	<div class="container-fluid">
	<br>
	<div class="row ">
    <div class="col-md-12">
     	<div class="panel panel-primary">
      <div class="panel-heading">
        <h2 style="height: auto;">
        	<img src="<?php echo base_url(); ?>images/icons/black/16/pencil.png" alt="" />
					สร้างคำถาม "<?php echo "<i>".$smdt->mdt_name."</i>";?>" ในส่วน "<?php echo $sa->sa_topic;?>"
				</h2>
      </div>
			<div class="panel-body">
					<?php echo form_open($this->config->item("amis_path")."Question/insert_openQuestion", array("method"=>"POST","name" => "myform", "id" => "", "class" => "da-form"));?>
						<div class="da-form-row">
							<div class="da-panel-content" style="border:1px solid #CACACA">	
							<table style="" id="examOpenQ" name="examOpenQ" class="table table-hover table-bordered" width="100%">
								<thead>
									<tr>
										<th style="text-align:center;width:100%;" colspan="4" id="question_header">
											<b>รายการ/คำถาม</b>
										<?php if(!isset($sqtmdt)){ ?>
												<a href="#" onclick='add_openQ(this)' id='addQstn' title='เพิ่มคำถาม' class="btn btn-primary link addQstn btn-sm pull-right"><i class="ti ti-plus"></i></a>
											<?php } ?>
										</th>
									</tr>
								</thead>
								
								<tbody id="qstn_row"></tbody>
								
							
								<?php if(!isset($sqtmdt)){ ?>
								<tfoot>
									<tr>
										<td colspan="4"><a href="#" onclick='add_openQ(this)' id='addQstn' title='เพิ่มคำถาม' class="btn btn-primary link addQstn btn-sm pull-right"><i class="ti ti-plus"></i></a>
										</td>
									<!--<a href='javascript:void(0);' onClick="add_openQ();" style='padding:8px 0px 8px 0px;float:right;margin-right:22px;'><img class="da-tooltip-sw" title="เพิ่ม" src='<?php echo base_url()?>images/icons/color/add.png' /></a>-->
									</tr>
								</tfoot>
								<?php } ?>
							</table>
								
							</div>
						</div>
			</div>
			<div class="panel-footer">
					<div class="row">
						<div class="col-sm-12">
							<input type="hidden" value="<?php echo $sa->sa_id;?>" name="saId" id="saId" />
							<input type="hidden" value="<?php echo $smdt->smdt_id;?>" name="smdtId" id="smdtId" />
							
							<input type="submit" name="submit" id="submit" value="ตกลง" class="btn btn-success" style="float: right"/>
							<input type="hidden" name="mdtId" id="mdtId" value="2"/>
						</div>
					</div>
			</div>
			<?php echo form_close();?>
			</div>
		</div>
	</div>
	</div>
<script>
	var sqtmdt = <?php echo (isset($sqtmdt))?json_encode($sqtmdt):json_encode(array());?>;
	if(!$.isEmptyObject(sqtmdt)){
		//console.log(sqtmdt);
		push_openQ(sqtmdt);
		initial_textarea();
	} else {
		$( "#addQstn" ).click();
	}
	//$( "#addQstn" ).click();
</script>
