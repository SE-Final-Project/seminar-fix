<html>
<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<?php
/*
* v_seminar_student2
* Show all information about student
* @input Array of headings (rs_stdd)
* @output Input form of position
* @author Pimsiri Tiposod
* @Create Date 2560-09-11
*/
	if($rs_stdd->num_rows() > 0){
		foreach($rs_stdd->result() as $row){
			if($row->ss_date){
				$part = explode('-',$row->ss_date); //get ss_date in array
				$date = "$part[0]-$part[1]-$part[2]";//show date from array
				$YEAR = $part[0]+543; // Year
				$month = $part[1];//mouth
				$DATE = $part[2];//date
				$MONTH = convertMonthNumberToString($month);// convert mouth to string
				$dateS = "$DATE $MONTH $YEAR"; //show Date Mouth and Year

			}else{
				$dateS = "ไม่มีข้อมูล";
			}
		}//get data from Date and convert Date

	}

?>

<div data-widget-group="group1">
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-bluegray">
				<div class="panel-heading">
					<h2>ข้อมูลพื้นฐานการสัมมนา</h2>
				</div>
				<div class="panel-body no-padding">
					<?php if($rs_stdd->num_rows() > 0){

							foreach($rs_stdd->result() as $row){
					?>
					<br>
					<div class="col-md-12">
					<div class="from-group">
						<label for="txtarea1" class="col-sm-3 control-label" style="text-align:right">รหัสนิสิต : </label>
						<div class="col-md-6">
								<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
								placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo $row->ps_code ;?>" disabled >
						</div>
					</div></div><br><br>

					<div class="col-md-12">
					<div class="from-group">
						<label for="txtarea1" class="col-sm-3 control-label" style="text-align:right">ชื่อผู้สัมมนา : </label>
						<div class="col-md-6">
								<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
								placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo $row->ps_name;?>" disabled >
						</div>
					</div></div><br><br>

					<div class="col-md-12">
					<div class="from-group">
						<label for="txtarea1" class="col-sm-3 control-label" style="text-align:right">ชื่อบทความ : </label>
							<div class="col-md-6">
								<?php
									if($row->pro_active_status != 'Y' && $row->jou_active_status != 'Y'){?>
									<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
									placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo "ไม่มีข้อมูล"; ?>" disabled >
								<?php }
									else if($row->pro_title != NUll && $row->pro_active_status == 'Y'){?>
									<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
									placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo htmlspecialchars($row->pro_title); ?>" disabled >
								<?php }
									else if($row->jou_title != NUll && $row->jou_active_status == 'Y'){ ?>
									<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
									placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo htmlspecialchars($row->jou_title); ?>" disabled >
									<?php }//get Journal title
									?>
							</div>
					</div></div><br><br>

					<div class="col-md-12">
					<div class="from-group">
						<label for="txtarea1" class="col-sm-3 control-label" style="text-align:right">อาจารย์ที่ปรึกษา : </label>
							<div class="col-md-6">
								<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
								placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo $row->gp_master_name;//get master (teacher)?>" disabled >
							</div>
					</div></div><br><br>

					<div class="col-md-12">
					<div class="from-group">
						<label for="txtarea1" class="col-sm-3 control-label" style="text-align:right">หัวข้อสัมมนา : </label>
							<div class="col-md-6">
							<?php if($row->ps_thm_id == 0){ ?>
								<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
								placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo "ไม่มีข้อมูล";?>" disabled >
							<?php }else{ ?>
								<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
								placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo $row->thm_title;//get title?>" disabled >
							<?php } ?>
							</div>
					</div></div><br><br>

					<div class="col-md-12">
					<div class="from-group">
						<label for="txtarea1" class="col-sm-3 control-label" style="text-align:right">วันที่ขึ้นสัมมนา : </label>
							<div class="col-md-6">
								<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
								placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo $dateS; // get daate summana?>" disabled >
							</div>
					</div></div><br><br>

					<div class="col-md-12">
					<div class="from-group">
						<label for="txtarea1" class="col-sm-3 control-label" style="text-align:right">ลำดับการสัมมนา: </label>
							<div class="col-md-6">
							<?php if($row->ps_seq == 0){ ?>
								<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
								placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo "ไม่มีข้อมูล";?>" disabled >
							<?php }else{ ?>
								<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
								placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo $row->ps_seq; //sequen summana?>" disabled >
							<?php } ?>
							</div>
					</div></div><br><br>

					<div class="col-md-12">
					<div class="from-group">
						<label for="txtarea1" class="col-sm-3 control-label" style="text-align:right">ขั้นตอนการสัมมนา : </label>
						<div class="col-md-6">
						<?php
							foreach($rs_flow->result() as $value){
								if($row->ps_person_id == $value->ps_person_id){ ?>
								<input type="text" cols="20" rows="2" class="form-control popovers" name="jou_index" id="jou_index"
								placeholder="ไม่มีข้อมูล" data-trigger="hover" data-toggle="popover" value="<?php echo $value->fw_title; //position flow summana?>" disabled >
							<?php } ?>
						<?php } ?>
						</div>
					</div></div><br><br>
					<?php 	}
						}//lum dub sum ma na
					?>
				</div> <!--End panel-body no-padding -->
			</div><!--End panel panel-bluegray-->
					<br>
					<!-- <div class="col-md-12" align="right">
						<a class="btn btn-primary" href="" >ข้อมูลเพิ่มเติม</a>
					</div>-->

		</div><!--End col-md-12-->
	</div><!--End row-->
</div> <!--data-widget-group-->
</html>
<script>
	$( "#status" ).change(function() {
		  $.ajax({
			type: 'POST',
			url: '<?php echo base_url() ?>index.php/sam/student_index2/get_status',
			data: {status : $('#status').val()},
			success: function(data){
				$('#result').html(data);
			}

		});
	});//get status from database
</script>
