<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>
<html>
<div class="col-xs-12">
							<div class="panel panel-bluegray" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">
								<div class="panel-heading">
									<h2>เลือกขั้นตอนการทำงาน</h2>
									<div class="panel-ctrls" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}"><span class="button-icon has-bg"><i class="ti ti-angle-down"></i></span><i class="separator"></i></div>
								</div>
								<br>
								<div class="row">
									<div class="col-md-1"></div>
									<div class="col-md-10">คุณไม่ผ่านการสอบสัมมนา กรุณาเลือกขั้นตอนที่คุณต้องการกลับไปเริ่มต้นทำอีกครั้ง</div>
								</div>
					<div class="row">
						<div class="col-md-14">
						<div class="col-md-1"></div>
							<div class="col-md-4">
								<div class="panel-body">
									<!-- 1 -->
									<a data-toggle="modal" href="#myModalDEL">
										<div class="col-md-12">
											<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">

												<div class="panel-body" href="https://10.51.4.15/segroup/index.php/gear/setGear/11/550085/sms.sms_controller">
												<img class="img-circle" src="https://10.51.4.15/segroup//index.php/UMS/getIcon?type=gear&amp;image=1378993511_buddy1.png" height="42" width="42">
												จัดลำดับการขึ้นสัมมนา</div>
											</div>
										</div>
									</a>

								</div>
							</div>

							<div class="col-md-4">
								<div class="panel-body">
									<!-- 2 -->
									<a data-toggle="modal" href="#myModalDEL">
										<div class="col-md-13">
											<div class="panel panel-default" style="visibility: visible; opacity: 1; display: block; transform: translateY(0px);">

												<div class="panel-body" href="https://10.51.4.15/segroup/index.php/gear/setGear/11/550085/sms.sms_controller">
												<img class="img-circle" src="https://10.51.4.15/segroup//index.php/UMS/getIcon?type=gear&amp;image=1378993511_buddy1.png" height="42" width="42">
												ส่งหัวข้อสัมมนา</div>
											</div>
										</div>
									</a>

								</div>
							</div>
						</div>
					</div>
		</div>
</div>
<!-- /Switcher -->
    <!-- Load site level scripts -->

<!-- <script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.9.2/jquery-ui.min.js"></script> -->

<script type="text/javascript" src="assets/js/jquery-1.10.2.min.js"></script> 							<!-- Load jQuery -->
<script type="text/javascript" src="assets/js/jqueryui-1.10.3.min.js"></script> 							<!-- Load jQueryUI -->
<script type="text/javascript" src="assets/js/bootstrap.min.js"></script> 								<!-- Load Bootstrap -->
<script type="text/javascript" src="assets/js/enquire.min.js"></script> 									<!-- Load Enquire -->

<script type="text/javascript" src="assets/plugins/velocityjs/velocity.min.js"></script>					<!-- Load Velocity for Animated Content -->
<script type="text/javascript" src="assets/plugins/velocityjs/velocity.ui.min.js"></script>

<script type="text/javascript" src="assets/plugins/wijets/wijets.js"></script>     						<!-- Wijet -->

<script type="text/javascript" src="assets/plugins/codeprettifier/prettify.js"></script> 				<!-- Code Prettifier  -->
<script type="text/javascript" src="assets/plugins/bootstrap-switch/bootstrap-switch.js"></script> 		<!-- Swith/Toggle Button -->

<script type="text/javascript" src="assets/plugins/bootstrap-tabdrop/js/bootstrap-tabdrop.js"></script>  <!-- Bootstrap Tabdrop -->

<script type="text/javascript" src="assets/plugins/iCheck/icheck.min.js"></script>     					<!-- iCheck -->

<script type="text/javascript" src="assets/plugins/nanoScroller/js/jquery.nanoscroller.min.js"></script> <!-- nano scroller -->

<script type="text/javascript" src="assets/js/application.js"></script>
<script type="text/javascript" src="assets/demo/demo.js"></script>
<script type="text/javascript" src="assets/demo/demo-switcher.js"></script>

<!-- End loading site level scripts -->

    <!-- Load page level scripts-->

<script type="text/javascript" src="assets/plugins/datatables/jquery.dataTables.js"></script>                            <!-- Data Tables -->
<script type="text/javascript" src="assets/plugins/datatables/TableTools.js"></script>                                   <!-- TableTools -->
<script type="text/javascript" src="assets/plugins/jquery-editable/jquery.editable.js"></script>                         <!-- jQuery Editable -->
<script type="text/javascript" src="assets/plugins/datatables/dataTables.editor.js"></script>                            <!-- Data Tables Editor-->
<script type="text/javascript" src="assets/plugins/datatables/dataTables.editor.bootstrap.js"></script>                  <!-- Data Tables Editor for Bootstrap-->
<script type="text/javascript" src="assets/plugins/datatables/dataTables.bootstrap.js"></script>                         <!-- Bootstrap Support for Datatables -->

<script type="text/javascript" src="assets/demo/demo-tableeditable.js"></script>

    <!-- End loading page level scripts-->
<!--modal del -->
<div class="modal fade" id="myModalDEL" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">

							<div class="modal-body">

								<center><p>คุณต้องการลบใช่หรือไม่</p></center>
							<div class="form-group">
								<div class="col-xs-8">
								<button style="margin:5px" class="btn-danger btn pull-right"><?php echo $this->config->item('tt_cancle');?></button>
								<button style="margin:5px" type="submit" class="btn-success btn pull-right"><?php echo $this->config->item('tt_confirm');?></button>
							</div>
							<br>
								</div>
							</div>




						</div><!-- /.modal-content -->
					</div><!-- /.modal-dialog -->
				</div><!-- /.modal -->


</html>
