<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<!-- Call JS Main -->
<script type="text/javascript" src="<?php echo base_url()."js/".$this->config->item("sms_folder")."seminar_js.js"; ?>"></script>
<?php include ("application/views/".$this->config->item("sms_folder")."/center_js_seminar.php"); ?>



<div data-widget-group="group1">
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
                <div class="panel-heading">
                	<h2>Seminar</h2>
	                <div class="panel-ctrls button-icon-bg"
						data-actions-container=""
						data-action-collapse='{"target": ".panel-body"}'
						data-action-colorpicker=''
						data-action-refresh-demo='{"type": "circular"}'
						>
					</div>
				</div>


				<?php
				$this->load->view($this->config->item("sms_folder")."example/frm_dynamic");
				$this->load->view($this->config->item("sms_folder")."example/frm_validate");


				?>

			</div>
		</div>
	</div>
</div>
