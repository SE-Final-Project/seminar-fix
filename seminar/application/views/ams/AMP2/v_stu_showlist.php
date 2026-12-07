
<script type="text/javascript" src="<?php echo base_url(); ?>js/amp/jquery.freezeheader.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>js/amp/style.css" />

<script>
	function tranDate($dateS, $dateE, $index){
		//alert($dateS+" "+$dateE+" "+$index);
		var month = ["", "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"];
		
		var startD = $dateS.split("/");
		var endD = $dateE.split("/");

		var mS = month[parseInt(startD[1])];
		var mE = month[parseInt(endD[1])];

		startD[2] = parseInt(startD[2]) + 543;
		endD[2] = parseInt(endD[2]) + 543;

		var showS = startD[0] + " " + mS + " " + startD[2];
		var showE = endD[0] + " " + mE + " " + endD[2];

		var finish = showS + " - " + showE;
		
		document.getElementById("times"+$index).innerHTML = finish;
	}
</script>
<!--div class="grid_4_center">
	<div class="da-panel-widget" style="border-top-right-radius:40px;">

		<?php if(($list6->num_rows() <= 0) ){ ?>
			<h1 style="margin-bottom: 0px; "> <img src="<?php echo base_url(); ?>images/icons/black/32/single_powerpoint_document.png" alt="" /><b style="font-size: 120%;">ไม่พบแบบประเมินที่ต้องทำ</b></h1>
	        <div style="text-align:left;border-bottom:#0A633D solid 4px;"></div>
			<div class="da-panel">
	            <div class="da-panel-content" style="border-top:1px solid #cacaca;">
	            </div>
	       	</div>
		<?php }else{ ?>
			<h1 style="margin-bottom: 0px; "> <img src="<?php echo base_url(); ?>images/icons/black/32/single_powerpoint_document.png" alt="" /><b style="font-size: 120%;">ทำแบบประเมิน</b></h1>
	        <div style="text-align:left;border-bottom:#0A633D solid 4px;"></div>
			<div class="da-panel">

				<?php $i=0; ?>
	            <div class="da-panel-content" style="border-top:1px solid #cacaca;">

	                <?php if($list6->num_rows() > 0){ ?>
	                <table class="da-table" style="border-top:1px solid #cacaca;">
		                	<tr>
								<th colspan="3" style="background-color:blue;text-align:center;  color:white">แบบประเมินในขณะนี้</th>
							</tr>
		                	<tr>
		                		<th style="width:5%;  text-align:center;">ลำดับ</th>
		                		<th style="width:50%; text-align:center;">ชื่อแบบประเมิน</th>
		                		<th style="width:35%; text-align:center;">ช่วงเวลา</th>
		                	</tr>
					 	<?php $j=0; ?>
	                	<?php foreach ($list6->result() as $row) { $i++; $j++; ?>
							<input type="text" value="<?php echo $row->dfp_id; ?>" style="display:none" />
								<tr>
		                			<td style="text-align:center"><?php echo $j; ?></td>
	                    			<td><a  href="<?php echo site_url().$this->config->item('amp_path');?>c_stu_list/listShow6/<?php echo $row->dfp_id; ?>/<?php echo $row->af_id; ?>/<?php echo $row->dfp_pre_assess; ?>">
											<?php echo $row->af_topic; ?>
										</a>							
	                    			</td>
	                    			<td style="text-align:center" id="times<?php echo $i; ?>">
	                    				<script>tranDate("<?php echo $row->START; ?>","<?php echo $row->END; ?>","<?php echo $i; ?>");</script>
	                    			</td>
	                    		</tr>
	                    <?php } ?>	
	                </table>
	                <?php }?>

				</div>
			</div>
		<?php }?>
		<br/>
	</div-->
	<br/>
	<br/>
	<form id="fakeForm" method="POST" action="<?php echo base_url().'index.php/coop/AMP2/c_stu_list';?>">
		<input type="hidden" name="manager_id" id="ma_id"/>
	</form>
</div>
<div class="info-tile tile-info md-3" > <!-- กำหนดกรอบสีฟ้าทั้งกรอบ-->
        <div class="col-md-12">
        <div class="info-tile tile-info md-3" >


          <div class="tile-heading">
                <span class="da-panel-title" >
                  <img src="<?php echo base_url(); ?>images/icons/black/16/pencil.png" alt="" />
              <strong  style="font-size: 130%;">แสดงรายการ<br/></strong>
            </span>
          </div>

              <hr style="height:5px;margin-top:10px;background-color:#62cccc;">
          <div class="panel-body" style=" border: 1px solid #fafafa;">
          <br/>
            <table id="example" class="table table-striped table-bordered clickable" cellspacing="0" width="100%">
              <thead>
                  <tr>
                    <th style="text-align:center;width:5%;"><b>ลำดับ</b></th>
                    <th style="text-align:center;width:70%;"><b>ชื่อแบบประเมิน</b></th>
                    <th style="text-align:center;width:25%;"><b>ช่วงเวลา</b></th>
                  </tr>
                </thead>
                <tbody>


                  <?php  $i=0;$j=0; foreach ($list6->result() as $row) { $i++; $j++;  ?>
				  <input type="text" value="<?php echo $row->dfp_id; ?>" style="display:none" />
                  <tr>
					<td style="text-align:center;"><?php echo $j; ?></td>
                    <td><a  href="<?php echo site_url().'/'.$this->config->item('amp_path');?>C_stu_list/listShow6/<?php echo $row->dfp_id; ?>/<?php echo $row->af_id; ?>/<?php echo $row->dfp_pre_assess; ?>">
							<?php echo $row->af_topic; ?>
						</a>							
					</td>
                  	<td style="text-align:center" id="times<?php echo $i; ?>">
						<script>tranDate("<?php echo $row->START; ?>","<?php echo $row->END; ?>","<?php echo $i; ?>");</script>
					</td>
                  </tr>
                <?php }?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
		</div>
<script type="application/javascript">
	function changeMa(ma_id){
		$("#ma_id").val(ma_id);
		$("#fakeForm").submit();
	}
</script>
