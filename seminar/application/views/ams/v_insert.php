<div data-widget-group="group1">
	<div class="row">
		<div class="col-xs-12">
			<div class="panel panel-default" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
					<h2>insert</h2>
					<div class="panel-ctrls" data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
					<div class="options">

					</div>
				</div>
				<div class="panel-body">
					<p>ʓ˃Ѻኴǵч͂蒧㹡҃ગ荁ըͰҹ©́مՒÒǠ<code>amis_text_section</code> 㹰ҹ©́م  <code>se_ams</code></p>
					<table class="table m-n">
						<thead>
							<tr>
								<th>#</th>
								<th>©ͤǒJ臹</th>
							</tr>
						</thead>
						<tbody>
						<?php foreach($test->result() as $index => $val){ ?>
							<tr>
								<td><?php echo ($index)+1; ?></td>
								<td><?php echo $val->ts_name; ?></td>
							</tr>
						<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>