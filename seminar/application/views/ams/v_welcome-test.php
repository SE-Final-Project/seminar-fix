<div data-widget-group="group1">
	<div class="row">
		<div class="col-xs-12">
			<div class="panel panel-default" data-widget='{"draggable": "false"}'>
				<div class="panel-heading">
					<h2>ตารางแสดงตัวอย่าง</h2>
					<div class="panel-ctrls" data-actions-container="" data-action-collapse='{"target": ".panel-body"}'></div>
					<div class="options">

					</div>
				</div>
				<div class="panel-body">
					<p>สำหรับการทดสอบให้ใช้ตารางที่มีคำขึ้นต้นด้วย test เท่านั้น เช่น  <code>test_customers</code> ในฐานข้อมูล  <code>se_ams</code></p>
					<?php
						for($i=1;$i<=12;$i++){
							echo anchor(base_url().'index.php/ams/TEST/c_person'.$i,"player".$i,'');
							echo "<br>";
						}
					?>
				</div>
			</div>
		</div>
	</div>
</div>