<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
	<div class="panel">
		<div class="row">
			<div class="col-md-4">
				<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."RMZ/HTML/";?>">
					<button type="button" class="btn btn-default" data-toggle="modal" data-target="#">H</button>
				</a>
				<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."RMZ/CSS/";?>">
					<button type="button" class="btn btn-default" data-toggle="modal" data-target="#">C</button>
				</a>
				<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."RMZ/JS/";?>">
					<button type="button" class="btn btn-default" data-toggle="modal" data-target="#">J</button>
				</a>
				<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."RMZ/PHP/";?>">
					<button type="button" class="btn btn-default" data-toggle="modal" data-target="#">P</button>
				</a>
				<a href = "<?php echo base_url()."index.php/".$this->config->item('sms_folder')."RMZ/test_html/";?>">
					<button type="button" class="btn btn-default" data-toggle="modal" data-target="#">HTMLTest</button>
				</a>
			</div>
		</div>
	</div>
</body>
</html>