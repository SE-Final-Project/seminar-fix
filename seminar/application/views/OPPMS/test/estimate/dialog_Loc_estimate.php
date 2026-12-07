<script>	/* อัพโหลดไฟล์ by max 30/07/2557 */

	$(document).on("click", ":input.hold-me", function( event ) {
	
		$("#total_size_psp_0_dialog").dialog( {
			closeOnEscape: false,
			title:'กรุณาเลือกโปรแกรม',
			width: '640px',
			autoOpen: false,
			resizable:false,
			modal:true,
			buttons: [ { 
								text: "บันทึก", 
								click: function( ) {
									var x = $(":input.total").val();
									if( x == 0 || x == "0" ) {
										$("#zero-cpp-dialog").dialog({
											closeOnEscape: false,
											width: '400px',
											autoOpen: false,
											resizable:false,
											title:"หมายเหตุ",
											modal:true,
											buttons: 
											[ 
												{ 
													text: "ปิด",
													click: function( ) {
														$( this ).dialog( "close" );
														$(".ui-dialog-titlebar-close").css('visibility','visible');
													},
												}
											],
											
										});
										$(".ui-dialog-titlebar-close").css('visibility','hidden');
										$("#zero-cpp-dialog").dialog("open");
									}else {
										$(":input#loc_psp_01_totalsize").val(x);
										$(":input#loc_psp_01_totalsize").trigger("change");
										$(":input#loc_psp_1_totalsize").val(x);
										$(":input#loc_psp_1_totalsize").trigger("change");
										$(":input#total_size").val(x);
										$(":input#total_size").trigger("change");
										$(".ui-dialog-titlebar-close").css('visibility','visible');
										$( this ).dialog( "close" );
									}
								},
							},
							{
								text: "ปิด",
								click: function( ) {
									$(".ui-dialog-titlebar-close").css('visibility','visible');
									$( this ).dialog( "close" );
								},
							}
						],
						
		});
		$(".ui-dialog-titlebar-close").css('visibility','hidden');
		$("#total_size_psp_0_dialog").dialog("open");
	});








	/* นับบรรทัด >----------------------- */
	var easyAjax = function( filename ) {
		var formData = new FormData($('form.upload-form')[0]);
		var isPerfectUpload = true;	/* เป็นตัวแปรที่จะตรวจสอบว่านับบรรทัดได้หรือไม่ : true = นับได้ : false = นับไม่ได้ :*/
		var numberRepeater = 0;
		
		/* เช็คชื่อซ้ำ >------------------------------------ */
		$.each($('form.upload-form')[0], function( index, vals ) {
			
			var tempName = $(":input[name='cpp-file"+(index+1)+"']").val();
			if ( tempName !== undefined && tempName != "") {
				if (tempName == filename)
					numberRepeater++;
			}
		})
		
		if( numberRepeater >= 2 ) {
			isPerfectUpload = false;
			$("#repeat-name-dialog").dialog({
				modal:true,
				title:"แจ้งเตือน",
				buttons:[{
					text:"ปิด",
					id:"repeater-close",
					click:function( event ) {
						$(this).dialog("close");
					},
				}],
				
			});
		}
		/* -------------------------------------------------< เช็คชื่อซ้ำ */
		
		if( isPerfectUpload ) {
			$.ajax({
				url:"<?php echo base_url();?>index.php/EOP/c_lineofcode/calLOC/",
				type: 'POST',
				success: function( arrayOfResult ) {
					var result = $(":input[name='line[]']").toArray();
					var totalSize = 0;
					$.each(arrayOfResult, function( a,b ) {
						console.log(a+' '+b);
						$(":input[name='line"+(a+1)+"']").val(b);
						totalSize+=b;
					})
					$(":input.total").val(totalSize);
				},
				data: formData,
				dataType: "JSON",
				cache: false,
				contentType: false,
				processData: false
			});
		}
		return false;
	};
	/* ---------------------------------< นับบรรทัด */
	
	var i = 2;
	
	/* อัพโหลด และตรวจสอบ ไฟล์ */
	$(document).on("change", ":input#uploaded", function( event ) {
		var ext = $(this).val().split('.').pop().toLowerCase();
		var name = $(this).val();
		if($.inArray(ext, ['c','h','hpp','cpp']) == -1) {
			$("#type-error").dialog({
				closeOnEscape: false,
				width: '400px',
				autoOpen: false,
				resizable:false,
				title:"หมายเหตุ",
				modal:true,
				buttons: [ { 
									text: "ปิด",
									click: function( ) {
										$( this ).dialog( "close" );
										$(".ui-dialog-titlebar-close").css('visibility','visible');
									},
								}
							],
			});
			$(".ui-dialog-titlebar-close").css('visibility','hidden');
			$("#type-error").dialog("open");
			$(this).val('');
			return false;
		}
		else {
			easyAjax(name);	// Perfect Loc counter
		}
	});
	
	/* เพิ่มช่องในการอัพไฟล์เพื่อนับบรรทัดทีละ หลายๆ ไฟล์ */
	$(document).on("click", "input.added-part[type='button']'", function( event ) {
		$("div.file-append").append('<div class="evasion'+i+'"><input type="file" id="uploaded" name="cpp-file'+i+'"><label>จำนวนบรรทัด</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="line'+i+'" value="0" style="border:0px;background-color:lightgray;width:100px;text-align:center;border-radius:2px;height:22;" readonly/>&nbsp;<button style="border: 0;  background: transparent; cursor:pointer;" class="eop-tooltip form-delete-upload" name="del'+i+'" data="ลบไฟล์นี้" field="'+i+'"><img src="<?php echo base_url();?>images/icons/color/cross.png"></button></div>');
		i++;
	});
	
	/* ลบไฟล์ที่จะนับบรรทัด */
	$(document).on("click", ".form-delete-upload", function( event ) {
		var currentClick = $(this).attr("field");
		var result = $(":input[name='line"+currentClick+"']").val();
		var totalSize = $(":input.total").val();
		totalSize = totalSize - result;
		$(":input.total").val(totalSize);
		
		var reset = 0;
		$(":input[name='line"+currentClick+"']").val(reset);
		$(":input[name='cpp-file"+currentClick+"']").val('');
		
		$("div.evasion"+currentClick).hide();
		return false;
	});
	
</script>

<script>
/*
function addLineOfCode(){
					
						//alert("addLineOfCode");
						var psptype2 = "chaiyarin";
						var total_size_data_psp_0;
						$.ajax({
									url:base_url+"index.php/EOP/con_stopwatch/checkTemplatePSP",
									data:"user_id="+$("#user_id").val()+"&pgram_id="+pgram_id+"",
									type:"POST",
									success: function(result){
									var res = "";
									res = result.substring(1); 
									console.log(res);
								//	alert(res + "atikom");	
											if(res == "PSP 0"){
											//alert("I LOVE YOU");
												
												//document.getElementById('button_add_totalsize').innerHTML = insertbutton_totalsize+insertbutton_totalsize2+insertbutton_totalsize3;
												//document.getElementById('button_add_totalsize').innerHTML = "&nbsp;&nbsp;<button style='height:70px;font-size:32px;' class='da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only' id='insert_totalsize_psp0' role='button' aria-disabled='true'><span class='ui-button-text'> จำนวนบรรทัด </span></button>";
												document.getElementById('button_add_totalsize').innerHTML = "&nbsp;&nbsp; <button id='insert_loc_psp_0' style='height:70px;font-size:32px;' class='da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only eop-tooltip' data='บันทึกบรรทัดของโปรแกรมเมื่อทำโปรแกรมเสร็จสิ้น'> <span class='ui-button-text '>บันทึกบรรทัด </span></button>";
												//document.getElementById('button_add_totalsize').innerHTML = "<button type='button' style='height:70px;font-size:32px;' class='da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only' id='comment' role='button' aria-disabled='false'><span class='ui-button-text'> <img width='40px' alt='' src='https://10.16.64.86/buusite//images/icons/black/32/pencil___edit.png'>&nbsp; ข้อคิดเห็น </span></button>";
												$("#show_report_pdf").css("display", "block");
																	$.ajax({
																		type:"POST",
																		data:{pgram_id:pgram_id},
																		url:base_url+"index.php/EOP/con_stopwatch/isBaseUploaded/",
																		success: function( message ) {
																			
																			if( message == "\ntrue" || message == "true" )
																				$("#complete_button").css("display", "block");
																			else if(message == "\nfalse" || message == "false")
																				console.log(message+" eiei");
																		},
																	 });
																	$( "#insert_loc_psp_0" ).click(function() {
					                                                      $("#total_size_psp_0_dialog").dialog({
									                                            title:'Total Size PSP 0',
																				width: '640px',
																				modal: true,
																				open:function() {
																					selected_play = true;
																				},
																				close:function() {
																					selected_play = false;
																				},
																				buttons: [ { text: "บันทึก", click: function() {
																				/*
																				var check_send_data_psp0 = 1;
																						total_size_data_psp_0 = $("#total_size_data_psp_0").val();
																						if( $("#total_size_data_psp_0").val() == "" ){
																						$("#total_size_data_psp_0").focus();
																						
																				//		document.getElementById('alert_error_null').innerHTML = " </br><div class='da-panel-content'> <div class='da-message error'> กรุณากรอกข้อมูลให้ครบ </div> </div>";
																						$( ".error_love" ).append( $( "<div class='da-panel-content'> <div class='da-message error'> กรุณากรอกข้อมูลให้ครบ </div> </div>" ) );
																						check_send_data_psp0 = 1;
																				//		alert("กรุณากรอกให้ครบ");
																						//$(".da-panel-content").css("display", "block");
																						return false;
																						}else{
																							check_send_data_psp0 = 0;
																						}
																						//$(".da-panel-content").css("display", "none");
																						*/
																					/*	var x = $(":input.total").val();
																						if( x == 0 || x == "0" ) {
																							$("#zero-cpp-dialog").dialog({
																								closeOnEscape: false,
																								width: '400px',
																								autoOpen: false,
																								resizable:false,
																								title:"หมายเหตุ",
																								modal:true,
																								buttons: 
																								[ 
																									{ 
																										text: "ปิด",
																										click: function( ) {
																											$( this ).dialog( "close" );
																											$(".ui-dialog-titlebar-close").css('visibility','visible');
																										},
																									}
																								],
																								
																							});
																							$(".ui-dialog-titlebar-close").css('visibility','hidden');
																							$("#zero-cpp-dialog").dialog("open");
																						}else {
									
																							var check_send_data_psp0 = 0;
																							var validate_check = 0;
																							if( check_send_data_psp0 == 0 && validate_check == 0 ){
																							$.ajax({
																									url:base_url+"index.php/EOP/c_psp0/insertTotalSize",
																									//data:"total_size_data_psp_0="+total_size_data_psp_0,
																									data:"total_size_data_psp_0="+$(':input.total').val()+"&pgram_id="+pgram_id+"",
																									//dataType:"json",
																									type:"POST",
																									success:function(result){
																										//alert(result);
																										eopSuccessful();
																										$("#complete_button").css("display", "block");
																										
																									},// check send data success
																									error:function(err){
																										alert("มีข้อผิดพลาดเกิดขึ้น");
																									}
																								});//ajax send
																								$( this ).dialog( "close" );//ปิดหน้าตา Dialog หลังจากเพิ่มบรรทัดของโปรแกรมเสร็จ
																							}else{
																							$( this ).dialog( "close" );//ปิดหน้าตา Dialog หลังจากเพิ่มบรรทัดของโปรแกรมเสร็จ
																							}
																						}
																				} //Dialog Send Inside Function
																	},//Dialog Send Function
																				{ text: "ยกเลิก", click: function() {
																				$( this ).dialog( "close" );//ปิดหน้าต่างเมื่อไม่ใช้ Dialog นี้แล้ว
																				}//Dialog Close Inside Function	 
																	}//Dialog Close Function					
	
																			] //ปิดแทบบุ่มของ Dialog แต่ถ้าจะเพิ่มปุ่มอีกก็สามาเพิ่มได้
																	});//comment dialog
																});

}

</script>
					<div  >
						&nbsp;&nbsp; <button id='insert_loc_psp_0' style='height:70px;font-size:32px;' class='da-ex-buttons ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only eop-tooltip' 
						data='บันทึกบรรทัดของโปรแกรมเมื่อทำโปรแกรมเสร็จสิ้น'> <span class='ui-button-text '>บันทึกบรรทัด </span></button>
					</div>


	<div id="type-error" style="display:none;">
			กรุณาอัพไฟล์ชนิด <b style="color:red;">(*.cpp, *.c, *.hpp, *.h)</b> เท่านั้น
				<br>
				<br>		</div>				
						
		<div id="total_size_psp_0_dialog" style="display:none;">
				<input type="button" class="da-button small added-part" value="+ เพิ่มไฟล์" style="cursor:pointer;">

				<form  enctype="multipart/form-data" class="upload-form">
					<div class="file-append">
						<div class="evasion1">
							<input type="file" id="uploaded" name="cpp-file1" autofocus><label>จำนวนบรรทัด</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="line1" value="0" style="border:0px;background-color:lightgray;width:100px;text-align:center;border-radius:2px;height:22px;" readonly/>
							<button style="border: 0; background: transparent; cursor:pointer;" class="eop-tooltip form-delete-upload" name="del1" data="ลบไฟล์นี้" field="1"><img src="<?php echo base_url();?>images/icons/color/cross.png"></button>
						</div>
					</div>
				</form>
				<br>
				<input type="button" class="da-button small added-part" value="+ เพิ่มไฟล์" style="cursor:pointer;">
				<br>
				<hr>
				<div id="file-totalsize">
					<div class="da-form-item"><label>จำนวนบรรทัดทั้งหมด</label>&nbsp;&nbsp;&nbsp;<input type="text" class="total" value="0" style="border:0px;background-color:lightgray;width:100px;text-align:center;border-radius:2px;" readonly/></div>
				</div>
		</div>