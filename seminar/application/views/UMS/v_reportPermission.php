<script>
$( document ).ready(function() {
    get_permission();
});
function get_permission(){
	$.post( "ReportPermission/get_data_permission", function( data ) {
		$("#data-system").html(data)
		$(".button-icon").click(function(e){
			if(!$(this).hasClass('panel-collapsed')) {
				$(this).parents('.panel').find('.panel-body').hide();
				$(this).addClass('panel-collapsed');
				$(this).find('i').removeClass('ti-angle-up').addClass('ti-angle-down');
			}else {
				$(this).closest('.panel').find('.panel-body').show();
				$(this).removeClass('panel-collapsed');
				$(this).find('i').removeClass('ti-angle-down').addClass('ti-angle-up');
			}
		});
	});
}

function get_by_system(){
	$.post( "ReportPermission/get_permission_with_system", function( data ) {
	  $("#data-system").html(data)
	  $(".button-icon").click(function(e){
			if(!$(this).hasClass('panel-collapsed')) {
				$(this).parents('.panel').find('.panel-body').hide();
				$(this).addClass('panel-collapsed');
				$(this).find('i').removeClass('ti-angle-up').addClass('ti-angle-down');
			}else {
				$(this).closest('.panel').find('.panel-body').show();
				$(this).removeClass('panel-collapsed');
				$(this).find('i').removeClass('ti-angle-down').addClass('ti-angle-up');
			}
		});
	});
}
// $(document).on('click', 'a.button-icon', function(e){
		// var $this = $(this);
		// if(!$this.hasClass('panel-collapsed')) {
			// $this.parents('.panel').find('.panel-body').hide();
			// $this.addClass('panel-collapsed');
			// $this.find('i').removeClass('ti-angle-up').addClass('ti-angle-down');
		// } else {
			// $this.parents('.panel').find('.panel-body').show();
			// $this.removeClass('panel-collapsed');
			// $this.find('i').removeClass('ti-angle-down').addClass('ti-angle-up');
		// }
	// })
</script>

<div class="row">
	<div style="cursor:pointer" class="col-sm-3 col-md-3 col-md-offset-3" onclick="get_permission()">
		<div class="info-tile tile-info">
			<div class="tile-icon"><i class="fa fa-users"></i></div>
			<div class="tile-body"><span>จำแนกบุคลากร</span></div>
		</div>
	</div>
	<div class="col-sm-3 col-md-3">
		<div style="cursor:pointer" class="info-tile tile-success" onclick="get_by_system()">
			<div class="tile-icon"><i class="fa fa-gears"></i></div>
			<div class="tile-body"><span>จำแนกระบบ</span></div>
		</div>
	</div>
</div>
<div class="row" > 
	<div class="col-md-12">
		<div class="panel penel-default">
			<div class="panel panel-teal">
				<div class="panel-heading">
					<h2><i class="fa fa-tasks"></i><?php echo nbs(2);?>รายงานสิทธิ์การใช้งาน</h2>
				</div>
			</div>		
			<div id="data-system">
			<?php //foreach($UsID as $index => $val){?>
				<!--<div class="col-md-4">
					<div class="panel panel-bluegraylight panel-collapsed" data-widget='{"draggable": "false"}'>
						<div class="panel-heading">
							<h2><i class="fa fa-user" style="font-size:16px"></i><?php echo $val['UsName'];?></h2>
							<div style="cursor:pointer" class="panel-ctrls" data-actions-container=""  data-action-collapse='{"target": ".panel-body,.form-group"}'></div>
						</div>
						<div class="panel-body" style="display:none">
						<?php 	
							$StID=NULL;
							foreach($permission[$index] as $num => $val2){
								if($StID!=NULL && $StID==$val2['StID']){ ?>	
									<?php echo "&emsp;&emsp;&emsp;<i class='fa fa-square'></i> ".$val2['GpNameT']."<br>";?>
								<?php }else{ ?>
									<h4><?php echo nbs(2)."<i class='fa fa-gear'></i> ".$val2['StNameT'];?></h4>
									<?php echo "&emsp;&emsp;&emsp;<i class='fa fa-square'></i> ".$val2['GpNameT']."<br>";?>
								<?php 	} $StID = $val2['StID']; 
							}	
						?>	
						</div>
					</div>
				</div>-->
			<?php //}?>
			</div>
		</div>
	</div>
</div>  