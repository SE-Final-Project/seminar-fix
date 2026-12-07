<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<?php
	$row = (isset($qu_ss)) ? $qu_ss->row() : null;
?>
<style>
.button{
  width: 200px;
 textarea {
    resize: none;
	}
}

</style>
<script>
	$(document).ready(function(){
		$("#mos").click(function(){
			var comment = document.getElementById("focusedinput").value;
			//var value = comment;
			//alert('niisdssd');
			console.log(comment);
			var url = '<?php echo base_url() ?>index.php/sam/base_professor2/update';
			$post(url,{comment:comment})function(data){
				window.location.href = '<?php echo base_url() ?>index.php/sam/base_professor2;
			}
		});
	});
</script>


<link type="text/css" href="<?php echo base_url();?>assets/plugins/dropzone/css/dropzone.css" rel="stylesheet"> <!-- Dropzone Plugin -->
<div data-widget-group="group1">
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-bluegray">
        <div class="panel-heading">
          <h2>อนุมัติบทความ </h2> <!--หัวข้อ-->

        </div>
        <div class="panel-body">
          <form action="<?php echo base_url()."index.php/".$this->config->item("sms_folder")."base_professor2/update"?>" class="form-horizontal" method="POST">
          <?php

        if($rs_pro->num_rows() > 0){
          $i = 0;
          foreach($rs_pro->result() as $row){
            $i++;
            ?>
		<div class="about-area">
			<div class="table-responsive"style="width: 100%">
				<table class="table" >
				<tbody>
					<tr>
						<td colspan="2" align="right">
							<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."base_professor2/download_file/".$row->doc_name.".".$row->doc_type?>">
							<!-- <button type="button" class="btn btn-inverse" data-toggle="modal" data-target="#">ดาวน์โหลดไฟล์</button> -->
							<img src="http://1.bp.blogspot.com/-2gQH_dAw5gw/Uoyxdfjl3ZI/AAAAAAAAIQQ/LP5boQJGPCc/s1600/tnpsc%2Bgroup%2B2%2Bscience%2Bstudy%2Bmaterial%2Bin%2Btamil%2Benglish%2Bfree%2Bdownload%2Bpdf.jpg" title="ดาวน์โหลดไฟล์ PDF" onmouseover="bigImg(this)" onmouseout="normalImg(this)" width="40" height="40" >
							</a>
							<b> </b>&nbsp;&nbsp;
							<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."base_professor2/download_file/".$row->doc_name.".".$row->doc_type?>">
							<!--<button type="button" class="btn btn-inverse" data-toggle="modal" data-target="#">ดาวน์โหลดไฟล์</button>-->

							<img src="http://ict.dld.go.th/meeting58/images/logo%20ppt.png" title="ดาวน์โหลดไฟล์ Powerpoint"  onmouseover="bigImg(this)" onmouseout="normalImg(this)" width="40" height="40" />

							</a>
						</td>

					</tr>
					<tr>
						<td width = "150px"><b>รหัสนิสิต :</b>&nbsp;&nbsp;<?php echo $row->ps_code; ?></td>
						<td ><b>ชื่อ :</b>&nbsp;&nbsp;<?php echo $row->ps_name; ?></td>
					</tr>
				    <tr>
						<td width = "300px"><b>ชื่อเรื่อง :</b>&nbsp;&nbsp;<?php echo $row->pre_title; ?></td>
						<td><b>ฉบับที่ :</b>&nbsp;&nbsp;<?php echo $row->pre_vol; ?></td>
					</tr>
					  <tr>
						<td width = "550px"><b>ที่มา :</b>&nbsp;&nbsp;<?php echo $row->pre_source; ?></td>
						<td><b>คำสำคัญ :</b>&nbsp;&nbsp;<?php echo $row->pre_index; ?></td>
					</tr>
					  <tr>
						<td width = "80px"><b>ปีที่แต่ง :</b>&nbsp;&nbsp;<?php echo $row->pre_month; ?>/<?php echo $row->pre_year; ?></td>
						<td><b>ผู้แต่ง :</b>&nbsp;&nbsp;<?php echo $row->pre_author; ?></td>
					</tr>
					<tr>
						<td colspan="2"><b>บทคัดย่อ :</b>&nbsp;&nbsp;<?php echo $row->pre_intro; ?></td>
					</tr>

					<?php if($row->pre_status == 'W' || $row->pre_status == "NULL"){?>
					<tr>
						<td colspan="2"><b>ความคิดเห็น : </b>
							<textarea type="textarea" cols="20" rows="2" name="pre_comment" class="form-control" id="focusedinput" placeholder="ความคิดเห็น"></textarea>
						</td>
					</tr>
					<?php }?>
				</tbody>
				</table>
			</div>
<script>
function bigImg(x) {
    x.style.height = "64px";
    x.style.width = "64px";
}

function normalImg(x) {
    x.style.height = "40px";
    x.style.width = "40px";
}


$(function() {
	var myArr=["minimal","flat","square"];
	var aCol=['red','green']

	for (var i = 0; i < myArr.length; ++i) {
		for (var j = 0; j < aCol.length; ++j) {
			// $('.icheck-minimal .blue.icheck input').iCheck({checkboxClass: 'icheckbox_minimal-blue',radioClass: 'iradio_minimal-blue'});
			$('.icheck-' + myArr[i] + ' .' + aCol[j] + '.icheck input').iCheck({checkboxClass: 'icheckbox_' + myArr[i] + '-' + aCol[j],radioClass: 'iradio_' + myArr[i] + '-' + aCol[j]});
		}
	}
});
</script>

	<?php if($row->pre_status == 'W' || $row->pre_status == "NULL"){?>
		<div class="form-group" align="center">
			<label class="col-sm-3 control-label"> </label>
			<div class="col-xs-7" >

				<div class="col-sm-3 icheck-flat">
					<div class="radio green icheck"><label><input type="radio" name="status" value="Y" > อนุมัติ</label></div>
				</div>


				<div class="col-sm-5 icheck-flat">
					<div class="radio red icheck"><label><input type="radio" name="status" value="N"> ไม่อนุมัติ</label></div>
				</div>

			</div>

			</div>
		</div>
	<?php }?>
                    <input type="hidden" name="btn_value"  id="frm_update" value="Y" />
	<div class="col-md-12">
           <br>
			<div class="col-md-10" >
			<?phpelse{ ?>
				<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."base_professor"?>">
					<button type="button" class="btn btn-inverse">ย้อนกลับ</button>

				</a>
			<?php} ?>
			</div>


			<div class="col-md-2" align="right">
				<input type="hidden" name="ps_id" id = "ps_id" value="<?php echo $row->ps_id;?>">
				<input type="hidden" name="pre_id" id="pre_id" value="<?php echo$row->pre_id;?>">
					<?php if($row->pre_status == 'W' || $row->pre_status == "NULL"){ ?>
				<input type="submit" value="ยืนยัน" class="btn btn-success "></button>
			<?php }?>
			</div>


				</tr>
                    <td style="display:none;">
						<input type="hidden" name="comment" id="comment" value="<?php echo(isset($row->pre_comment)) ? $row->pre_comment : " ";?>">
				</td>

				<?php
					}
				}
				?>
        </form>
        </div>
      </div><!-- Panel -->
    </div>
  </div>
</div>
</div>
</div>
