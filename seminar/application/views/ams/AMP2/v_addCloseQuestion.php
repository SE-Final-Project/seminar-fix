  <!--
	* File Name : v_add_close_question  //ชื่อไฟล์หน้าวิว
	* display data name text section And input from of name text section for add //ระบุการทำงานของวิว
	* input 			:   close_question  // ระบุข้อมูลเข้า (Input)
	* output			:  show_close_question //ระบุข้อมูลส่งกลับคืน (Output)
	* @author			: Thanucthai //ระบุชื่อผู้สร้างไฟล์คลาส
	* @Create Date		: 2560-08-11    //ระบุวันที่สร้างฟังก์ชัน ในรูปแบบ YYYY-MM-DD (ปี พ.ศ.)
*/-->
 <!-- for amis  -->
 <script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>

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
<?php
	$dis = ($cnfm == 1)?"readonly='readonly'":" ";
	//$path = site_url()."/".$this->config->item("amp_path");
?>
<script type="text/javascript">
	var cnfm = <?php echo $cnfm;?>;
	//var dis = <?php echo $dis;?>;

	var listQstn = new Array();
	$(function(){
		var data = <?php echo $listQuestion;?>;
		listQstn = $.map(data, function (item) {
			return {label:((item.qt_negative=='0')?'[+] ':'[-] ')+item.qt_detail,value:item.qt_detail,id:item.qt_id,neg:item.qt_negative}; });
	});
	function initial_textarea(){
		$('.textarea-auto').on('change',function (event, ui){
			var td = $(this).parent();
			var svalue = $(event.target).val();
			var check = false;
			$.each(listQstn, function(k, v){
				if(v.value.localeCompare(svalue) == 0){
					if(v.neg == '1'){
						td.find("input[type=checkbox]").prop("checked",true);
					}else{
						td.find("input[type=checkbox]").prop("checked",false);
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
				// var aSearch = new Array();
				// $(listQstn).each(function(iIndex, sElement) {
				// 	aSearch.push(sElement);
				// 	console.log(sElement);
				// });
				$(this).autocomplete('option', 'source', listQstn);
			},
			minLength:2,
			select: function( event, ui ){
				console.log(ui);
				var td = $(this).closest('tr');
				if(ui.item.neg == '1'){
					td.find('.icheck input').iCheck('check');
					//td.find("input[type=checkbox]").prop("checked",true);
				}else{
					td.find('.icheck input').iCheck('uncheck');
				}
				td.find("input[type=hidden][id=neg]").val(ui.item.neg);
				td.find("input[type=checkbox]").prop("disabled",true);

				setData(event.target,ui.item.id,ui.item.value);
			},
			open: function(event, ui){
				//$( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
			},
			close: function(){
				//$( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
			},
			_renderItem: function( ul, item ) {
				alert('x');
			  return $( "<li>" )
			    .attr( "data-value", item.value )
			    .append( item.label+item.neg )
			    .appendTo( ul );
			},
			_renderMenu: function( ul, items ) {
			  var that = this;
			  $.each( items, function( index, item ) {
			    that._renderItemData( ul, item );
			  });
			  $( ul ).find( "li:odd" ).addClass( "odd" );
			}

		});
	}//กรอกคำถาม
	$(document).ready(function (){
		$('body').css('height', 'auto');
		$('.chk_obj').on('ifChanged', function(event){
		  setCheckvalue(event.target);
		});
		initial_textarea();
	});

	function setData(target,id,qstn){
		var tr = $(target).closest('tr');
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

		if(neg.val() == 0)
			neg.val(1);
		else
			neg.val(0);

		//console.log($(target).parent());
	}

	function add_closeQ(obj){
		var running = parseInt($("#runningId").val())+1;
		var obj = $(obj);
		var tr = obj.closest("tr");

		var parent = tr.find("input[id=runId]").val();
		var lv = parseInt(tr.find("input[id=lv]").val());
		var length = parseInt(tr.find("input[id=lv]").length);
		var width = 100-(lv*15);
		lv++;
		if(lv < 4){
		var ele = "<tr id='runId"+running+"' parent='runId"+parent+"' style='background-color:white;'><td style='width: 18%;'>";
//		ele += "<textarea style='min-width:"+width+"%;float:right;'></textarea>";
			ele += "<input type='hidden' name='runId"+lv+"[]' id='runId' value='"+running+"' />";
			ele += "<input type='hidden' name='idqt"+lv+"[]' id='idqt' value='0' />";
			ele += "<input type='hidden' name='qstn"+lv+"[]' id='qstn' value='' />";
			ele += "<input type='hidden' name='nsub"+lv+"[]' id='nsub' value='0' />";
			ele += "<input type='hidden' name='parent"+lv+"[]' id='parent' value='"+parent+"' />";
			ele += "<input type='hidden' name='lv"+lv+"[]' id='lv' value='"+lv+"' />";
			ele += "<input type='hidden' name='neg"+lv+"[]' id='neg' value='0' />";

			ele += "<label class='checkbox-inline icheck' onclick='setCheckvalue(this);'>";
			ele +=	"<input type='checkbox' id='chk_obj'  title='นิยามเชิงลบ'>  นิยามเชิงลบ  </label>";
			ele +=	"["+lv+"]["+running+"]"+"["+parent+"]";
			ele += "</td><td style='width: 13%;'>";
	//	ele += "<div style='float:right;width:80%;'>น้ำหนัก <input type='text' style='width:30%;float:right;text-align:right;' id='weight' name='weight"+lv+"[]' value='0.00' /></div>";
			ele += "<span class='pull-right'>น้ำหนัก </span>";
			ele += "</td><td><div class='pull-right' style='width:"+width+"%';display:block;>";
			ele += "<input type='text' class='form-control' id='weight' name='weight"+lv+"[]' value='0.00' /><br/>";
			ele += "<textarea class='form-control textarea-auto' style='resize: vertical;'></textarea>";

			ele += "</div></td><td style='vertical-align: middle;' width='10%'><center>";

			ele += "<a href=\"javascript:void(0)\" onclick='add_closeQ(this)' id='addQstn' class=\"btn btn-primary link addQstn \"><i class=\"ti ti-plus\"></i></a>&nbsp;";
			ele += "<a href=\"#\" onclick='delete_closeQ(this)' class=\"btn btn-danger \"><i class=\"ti ti-close\"></i></a>";


			ele += "</center></td></tr>";


		if(lv==1){
			$('#qstn_row').append(ele);
		}else{
			var i = 1;
			var obj2 = obj;
			var findSub = obj2.closest("tr").attr("id");
			while($("#qstn_row").find("tr[parent="+findSub+"]").length > 0){
				findSub = $("tr[parent="+findSub+"]").last().attr("id");

				if(i==20) break;

				i++;
			}
			$("#"+findSub).after(ele);

		}
		var nsub = parseInt(obj.closest("tr").find("input[id=nsub]").val());
		nsub++;
		obj.closest("tr").find("input[id=nsub]").val(nsub)

		var i = $("#maxLv").val();
		while($("input[name='lv"+(++i)+"[]']").length > 0){
			$("#maxLv").val(i);
		}//find max level

		$("#runningId").val(parseInt(running));

		//$(".link").tipsy({gravity:'s'});
		}else{
			alert("สามารถเพิ่มคำถามได้เพียง 3 ระดับ!!");
		}
		$('.icheck input').iCheck({
			checkboxClass: 'icheckbox_minimal-blue',
			radioClass: 'iradio_minimal-blue'
		});
		initial_textarea();
	}
	function push_closeQ(obj){
		$.each(obj, function (k, v){
			var running = parseInt($("#runningId").val())+1;
			var parent = (k==0)?"":parseInt($("#qstn_row").children(0).find("input[id=runId]").val());
			var lv = v.sqtmdt_level;
			var width = 100-((v.sqtmdt_level-1)*15);
			var ele = "";
			if(k==0){
				ele = "<tr id='runId"+running+"' parent='runId"+parent+"' style='background-color:white;'><td style='width: 18%;'>";
					ele += "<input type='hidden' name='sqtmdtId' id='sqtmdtId' value='"+v.sqtmdt_id+"' />";
					ele += "<input type='hidden' name='editLv' id='editLv' value='"+lv+"' />";
					ele += "<input type='hidden' name='runId"+lv+"[]' id='runId' value='"+running+"' />";
					ele += "<input type='hidden' name='idqt"+lv+"[]' id='idqt' value='"+v.qt_id+"' />";
					ele += "<input type='hidden' name='qstn"+lv+"[]' id='qstn' value='' />";
					ele += "<input type='hidden' name='nsub"+lv+"[]' id='nsub' value='0' />";
					ele += "<input type='hidden' name='parent"+lv+"[]' id='parent' value='"+((v.sqtmdt_parent==null)?"":v.sqtmdt_parent)+"' />";
					ele += "<input type='hidden' name='lv"+lv+"[]' id='lv' value='"+lv+"' />";
					ele += "<input type='hidden' name='neg"+lv+"[]' id='neg' value='0' />";
					ele += "<label class='checkbox-inline icheck' onclick='setCheckvalue(this);'>";
					ele +=	"<input type='checkbox' id='chk_obj' "+((v.qt_negative=='1')?" checked='checked' ":"")+"  title='นิยามเชิงลบ'>  นิยามเชิงลบ  </label>";
					ele += "</td><td style='width: 13%;'>";
					ele += "<span class='pull-right'>น้ำหนัก </span>";
					ele += "</td><td> ";
						ele += " <input type='text' class='form-control' style='width:30%;float:right;text-align:right;' id='weight' name='weight"+lv+"[]' value='0.00' /><br/>";
					//ele +="<input type='text' style='width:30%;float:right;text-align:right;' id='weight' name='weight"+lv+"[]' value='0.00' "+"<?php echo $dis;?>"+" />";
					ele += "<br><textarea class='form-control textarea-auto' style='min-width:"+width+"%;float:right;'>"+v.qt_detail+"</textarea>";
					ele += "</td><td style='vertical-align: middle;' width='10%'><center>";
				if(cnfm==0){
					ele += "<a href=\"javascript:void(0)\" onclick='add_closeQ(this)' id='addQstn' class=\"btn btn-primary link addQstn \"><i class=\"ti ti-plus\"></i></a>&nbsp;";
				}
					//ele += "<img class='link addQstn' onclick='delete_closeQ(this)' title='ลบ' src='"+"<?php echo base_url().$this->config->item('icon_color');?>"+"bin_closed.png' />";
				ele += "</center></td></tr>";
				$("#maxLv").val(lv);
			}else{
				ele = "<tr id='runId"+running+"' parent='runId"+parent+"' style='background-color:white;'><td style='width:95%;' colspan='4'>";
					ele += "";
					ele += "<div style='width:"+width+"%'>- "+v.qt_detail+"</div>";
				ele += "</td></tr>";
			}
			var nsub = $('#runId'+parent).find('input[id=nsub]');
			nsub.val(parseInt(nsub.val())+1);
			//console.log(nsub);
			$("#qstn_row").append(ele);
			$("#runningId").val(parseInt(running));
		});
	}
	function delete_closeQ(obj){
		var tr = $(obj).closest("tr");
		if(tr.find("input[id=nsub]").val() == 0){
			var parentTr = tr.attr("parent");

			var nsub = parseInt($("#"+parentTr).find("input[id=nsub]").val());
			nsub--;
			$("#"+parentTr).find("input[id=nsub]").val(nsub);

			$(tr).remove();
			//$(".tipsy").remove();

			for(var i=1;i<10;i++){
				if($("input[name='lv"+(i)+"[]']").length > 0){
					$("#maxLv").val(i);
				}
			}

		}else{
			alert("พบคำถามระดับต่ำกว่า!");
		}
	}
</script>

<div title="แจ้งเตือนการบันทึก!" id="dialog" style="display:none;padding:2em;text-align:center;"><b><i>กำลังประมวลผล..</i></b></div>

<!-- Main Content Wrapper -->
	<!-- Content Area -->

<div class="container-fluid">
	<br>
	<div class="row ">
    <div class="col-md-12">
			<div class="panel panel-primary">
        <div class="panel-heading">
          <h2 style="height: auto;"><img src="<?php echo base_url(); ?>images/icons/black/16/pencil.png" alt="" />
					สร้างคำถาม "<?php echo "<i>".$smdt->mdt_name."</i>";?>" ในส่วน "<?php echo $sa->sa_topic;?>"</h2>
        </div>
				<div class="panel-body">
						<?php echo form_open($this->config->item("amis_path")."/C_question/insert_closeQuestion", array("method"=>"POST","name" => "myform", "id" => "myform"));?>
						<div class="da-form-row">
							<div class="da-panel-content" style="border:1px solid #CACACA">
								<table style="" id="examCloseQ" name="examCloseQ" class="table table-hover table-bordered" width="100%">
								<thead>
									<tr>
										<th style="text-align:center;width:100%;" colspan="4" id="question_header">
											<b>รายการ/คำถาม</b>
											<?php if(!isset($sqtmdt)){ ?>
												<a href="#" onclick='add_closeQ(this)' id='addQstn' title='เพิ่มคำถาม' class="btn btn-primary link addQstn btn-sm pull-right"><i class="ti ti-plus"></i></a>
												<input type="hidden" id='runId' value="0" />
												<input type="hidden" id='lv' value="0" />
												<input type="hidden" id='nsub' value="0" />
											<?php } ?>
										</th>
									</tr>
								</thead>

								<tbody id="qstn_row">

								</tbody>
								<?php if(!isset($sqtmdt)){ ?>
								<tfoot>
									<tr>
										<td colspan="4"><a href="#" onClick='$("#addQstn").click();' title='เพิ่มคำถาม' class="btn btn-primary link btn-sm pull-right"><i class="ti ti-plus"></i></a></td>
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
							<!--<input type="reset" value="เคลียร์" name="clear" class="da-button gray left" />-->
							<input type="hidden" value="<?php echo $sa->sa_id;?>" name="saId" id="saId" />
							<input type="hidden" value="<?php echo $smdt->smdt_id;?>" name="smdtId" id="smdtId" />
							<input type="hidden" value="<?php echo $smdt->smdt_mdt_id;?>" name="mdtId" id="mdtId" />
							<?php if(!empty($smdt->smdt_ss_id)){?>
								<input type="hidden" value="<?php echo $smdt->smdt_ss_id;?>" name="ssId" id="ssId" />
							<?php } ?>

							<input type="hidden" value="0" id="maxLv" name="maxLv"/>
							<input type="hidden" value="0" id="runningId" />
	                          <input type="submit" name="submit" id="submit" value="ตกลง" class="btn btn-success" style="float: right"/>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close();?>
		</div>
	</div>
</div>


<script>
	var sqtmdt = <?php echo (isset($sqtmdt))?json_encode($sqtmdt):json_encode(array());?>;
	if(!$.isEmptyObject(sqtmdt)){
		// console.log(sqtmdt);
		push_closeQ(sqtmdt);
		initial_textarea();
		/*$("textarea").keyup(function (event, ui){
			var td = $(this).parent();
			var svalue = $(event.target).val();
			$.each(listQstn, function(k, v){
				if(v.value == svalue){
					if(v.neg == 1){
						td.find("input[type=checkbox]").prop("checked",true);
					}else{
						td.find("input[type=checkbox]").prop("checked",false);
					}

					td.find("input[type=checkbox]").prop("disabled",true);

					setData(event.target,v.id,'',0)
					return false;
				}
			});
			td.find("input[type=checkbox]").removeAttr("disabled");
			setData(event.target,0,svalue);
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
				var td = $(this).parent();
				if(ui.item.neg == 1){
					td.find("input[type=checkbox]").prop("checked",true);
				}else{
					td.find("input[type=checkbox]").prop("checked",false);
				}
				td.find("input[type=hidden][id=neg]").val(ui.item.neg);
				td.find("input[type=checkbox]").prop("disabled",true);

				setData(event.target,ui.item.id,ui.item.value);
			},
			open: function(event, ui){
				//$( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
			},
			close: function(){
				//$( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
			}
		});*/
	} else {
		$( "#addQstn" ).click();
	}
	//$( "#addQstn" ).click();


</script>
