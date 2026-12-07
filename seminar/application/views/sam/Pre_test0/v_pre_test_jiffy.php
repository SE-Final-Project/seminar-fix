 <!DOCTYPE html>
 <html>
 <head>
 	<title> รวม </title>
 </head>
 <body>
 	<table border="1">
  		<?php foreach ($rs_preson_in_session->result() as $key => $value): ?>
	    <tr>
	      <td><?php echo $value->ps_ss_id; ?></td>
	      <td><?php echo $value->ps_name; ?></td>
	    </tr>
  		<?php endforeach; ?>
	</table>

<div class="col-md-12">
	<div class="panel panel-bluegray" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
		<div class="panel-heading">
			<h2>จัดกลุ่มสัมมนา</h2>
		</div>
		<div class="panel-body">
			<div class="tab-content">
				<div class="tab-pane active" id="domwizard">
					<form action="" class="form-horizontal">
						<fieldset  id="basicwizard-step-0" class="stepy-step" style="display: block;">
							<div class="form-group">
								<label class="col-sm-4 control-label">อาจารย์/ผู้ดูแลหัวข้อสัมมนา</label>
								
							</div>
							<div class="row">
								<label class="col-sm-4 control-label">ผู้สัมมนา</label>
								<div class="col-md-6">
									
										<button class="btn btn-block btn-default btn-lg" >+ เพิ่มรายชื่อผู้สัมมนา</button>
									
								</div>
							</div>
							
							<br>
							
							<div class="row">
							  <div class="col-md-1"></div>
							  <div class="col-md-1"></div>
							  <div class="col-md-1"></div>
							</div>
							
							<br>
				
						</fieldset>
					</form>
				</div>
				<div class="tab-pane" id="codewizard">
					<pre class="prettyprint linenums"></pre>
				</div>
			</div>
		</div>
	</div>
</div>


 </body>
 </html>
 