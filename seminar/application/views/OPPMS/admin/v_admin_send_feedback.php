<?php 
	/*
		Description for Controller/Model/View : View แสดงส่งคำร้อง ปัญหาของระบบ
		Last Update By : Rakchon Noipathom
		Last Update : 26/09/2558 
	*/
?>
	
 <meta charset="utf-8">
  <title>jQuery UI Sortable - Default functionality</title>
  <!--Stylesheet -->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
  <!-- Chosen Plugin -->
  <script type="text/javascript" src="<?php echo base_url(); ?>plugins/chosen/chosen.jquery.js"></script>
  <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/chosen/chosen.css" media="screen" />
  <!-- Demo JavaScript Files -->
  <script type="text/javascript" src="<?php echo base_url(); ?>plugins/elastic/jquery.elastic.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>js/demo/demo.form.js"></script>
  <!-- jGrowl Plugin -->
  <script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
  <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />

  <script>
	$(document).ready(function() {
		$('#checkvalue').validate({
			rules: {
				nameproblem: {
					required: true
				},
				textarea: {
					required: true
				}
			}
		}); // validate form checkvalue 
		
	}); // document ready
	
	function SendFeedback(){
		if($('#checkvalue').valid()){
			$.ajax({
				url: "<?php echo base_url();?>index.php/OPPMS/admin/InsertUserFeedback",
				type: "post",
				data: {
					name : $("#prob").val(),
					desc : $("#desc").val()
				},
				success:function(result){
					$("#prob").val('');
					$("#desc").val('');
					$.jGrowl("บันทึกข้อมูลเสร็จสิ้น", {header: "<span class='text_green' '>แจ้งเตือน</span>", position: "bottom-right"});
				},
				error:function(){
					$.jGrowl("บันทึกข้อมูลไม่สำเร็จ", {header: "<span class='text_red' '>แจ้งเตือน</span>", position: "bottom-right"});
				}
			});
		}
	}
  </script>
	
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_4_center">
			<div class="da-panel-widget ppm_shadow" style="border: 1px solid #66649B;">
				<h1 class="ppms_h1">แจ้งปัญหาในระบบ</h1>					
					<form id="checkvalue" class="da-form" style="padding-top:23px;">
						<fieldset class="da-form-inline">
							<legend>Feedback</legend>
							<div class="da-form-row">
								<label style="width: 200px;">ชื่อของปัญหา : <span class="required"> *</span></label>
								<div class="da-form-item">
									<input id="prob" type="text" name="nameproblem"/>
								</div>
							</div>
							<div class="da-form-row">
								<label style="width: 200px;">รายละเอียดของปัญหา : <span class="required"> *</span></label>
								<div class="da-form-item">
									<textarea id="desc" rows="auto" cols="auto" name="textarea"></textarea>
								</div>
							</div>
							<div class="da-button-row">
								<input type="reset" value="ลบข้อมูล" class="da-button gray left">
								<input type="button" value="บันทึก"  class="da-button red" onclick="SendFeedback()" > 
							</div>
						</fieldset>
					</form>
		</div>
	</div>
</div>