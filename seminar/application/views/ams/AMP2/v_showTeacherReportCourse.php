<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<div id="da-content-wrap" class="clearfix">
	<div id="da-content-area">
		<div class="grid_1">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>ค้นหารายวิชาที่เปิดสอน</b>
					</span>
				</div>				

				<div class="da-panel-content">
					<br/>
					<?php echo form_open($this->config->item("amp_path")."c_report/showTeacherReportCourse", array("name" => "myform", "id" => "myform","class" => "da-form"));?>
					<fieldset class="da-form-inline" style="border-color:#3399cc;">
						<legend style="background-color: #B3E3FD; border:2px solid #3399cc;"><b>การค้นหา</b></legend>
					<div class="da-form-row">
						<label  style="width:120px" > <b>ปีการศึกษา <span class="required">:</span></b> </label>
					<div class="da-form-col-4-8">
                        <?php
							$js = "id='year' class='chzn-select required''";
							echo form_dropdown('rs_year', $rs_year, ((isset($year)) ? $year : (date('Y')+543)),$js);
                        ?>

						
                    </div>
					</div>
					<div class="da-form-row">
						<label  style="width:120px" ><b>ภาคการศึกษา <span class="required">:</span></b> </label>
					<div class="da-form-col-4-8">
						<?php
							$js = "id='term' class='chzn-select required'";
							echo form_dropdown('rs_tm', $rs_tm, ((isset($term)) ? $term : 1),$js);
                        ?>
                    </div>
					</div>
					<div class="da-button-row">
						<input type="submit" id="btnSubmit" class="da-button green" name="btnSubmit" value="ค้นหา" />
					</div>

					</fieldset>
					<?php echo form_close();?>
				</div>			
			</div>                    
		</div>     
		
		
		<div class="grid_3">
			<div class="da-panel">
				<div class="da-panel-header">
					<span class="da-panel-title">
						<img src="<?php echo base_url()?>images/icons/black/16/list.png" alt=""> <b>รายวิชาที่เปิดสอน :<?php echo ((isset($year))?" ปีการศึกษาที่ ".$year."/".$term:" ปีการศึกษาที่ ".(date('Y')+543)."/1");?></b>
					</span>
				</div>
				<div class="da-form">
				<div class="da-panel-content with-padding">
					<div class="da-panel-content" style="border:1px solid #CACACA" >
					<table id="da-ex-datatable-numberpaging" class="da-table">
						<thead>
							<tr>
								<th style="text-align:center; width:20%; font-weight: bold;">รหัสรายวิชา</th>
								<th style="text-align:center; width:80%; font-weight: bold;">ชื่อรายวิชา</th>
							</tr>
						</thead>
						<tbody>
							<?php if(isset($result)){foreach($result as $row){ ?>
							<tr>
							<td style="text-align:center"><a href="<?php echo site_url().$this->config->item("amp_path")."c_report/showCourseReportByTeacher/".$year."/".$term."/".$row['crsId'];?>"><?php echo $row['crsCode']; ?></a></td>
								<td><a href="<?php echo site_url().$this->config->item("amp_path")."c_report/showCourseReportByTeacher/".$year."/".$term."/".$row['crsId'];?>"><?php echo $row['crsName']; ?></a></td>
							</tr>
							<?php } } ?>
						</tbody>
					</table>
					</div>
				</div>
				</div>
			</div>                    
		</div>  

	</div>
</div>