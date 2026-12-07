<?php
 //v_test_stopwatch.php
 //showphase.js
 //c_lineofcode.php
?>
<input type="button" class="da-button small added-part" value="+ เพิ่มไฟล์" style="cursor:pointer;">
	<br>
	<br>
	<form  enctype="multipart/form-data" class="upload-form">
		<div class="file-append"><!-- เป็นส่วนเพิ่มไฟล์ -->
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
	<div id="type-error" style="display:none;">
			กรุณาอัพไฟล์ชนิด <b style="color:red;">(*.cpp, *.c, *.hpp, *.h)</b> เท่านั้น
	</div>
	<div style="display:none;" id="zero-cpp-dialog"> 
		กรุณาอัฟไฟล์เพื่อ<b style="color:red;">นับบรรทัด</b> และบันทึก หรือไม่อัพไฟล์ที่ไม่สามารถคำนวณเลขบรรทัดได้
	</div>
	<div style="display:none;" id="repeat-name-dialog"> 
			ไม่สามารถ<b style="color:red;">นับบรรทัด</b>จากไฟล์ที่เคยถูกนับไปแล้วได้
	</div>
		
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
				url:"<?php echo base_url();?>index.php/OPPMS/test/linecode/calLOC/",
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
