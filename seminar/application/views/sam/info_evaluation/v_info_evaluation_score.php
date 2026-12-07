<?php
/*
* v_info_evaluation
* Display input form Evaluation controller by ajax
* @input 	ajax bases
* @output	ajax bases
* @author	Poobes, Wanichaya
* @Create Date 2562-01-15
*/
?>

<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/summernote/dist/summernote.css" media="screen">
<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/summernote/dist/summernote.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/AMP/amis_js.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>css/AMP/amis_style.css" media="screen"/>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>


<style media="screen">
	.rotate {
    transform: rotate(-90.0deg);
    text-align: left;
	}
	.dataTables_info {
	float : left;
	}
</style>

<div class="row" id="evaluate_btn_div">
	<div class="col-md-12">
		<a id="get_pre_in_group_evaluate_btn" name="get_evaluate_btn" class="btn btn-social btn-google btn_iserl" at_fm_name="คะแนนประเมินนิสิตในที่ปรึกษา" at_fm_id="<?php echo $this->config->item('evaluate_pre_in_group_fm_id');?>">คะแนนประเมินนิสิตในที่ปรึกษา</a>
		<a id="get_pre_evaluate_btn" name="get_evaluate_btn" class="btn btn-social btn-google btn_iserl" at_fm_name="คะแนนประเมินนิสิตที่บรรยาย" at_fm_id="<?php echo $this->config->item('evaluate_pre_fm_id');?>">คะแนนประเมินนิสิตที่บรรยาย</a>
		<a id="get_mc_evaluate_btn" name="get_evaluate_btn" class="btn btn-social btn-google btn_iserl" at_fm_name="คะแนนประเมินพิธีกร" at_fm_id="<?php echo $this->config->item('evaluate_mc_fm_id');?>">คะแนนประเมินพิธีกร</a>
		<a id="gen_total_score" name="get_evaluate_btn" class="btn btn-social btn-google btn_iserl disabled" at_fm_name="คะแนนประเมินรวม" at_fm_id="10">คะแนนประเมินรวม</a>
	</div>
</div>
<br>
<div id="evaluate_table_div" class="row" style="display:none">
	<div class="col-md-12">
    <div class="panel panel-bluegray">
      <div class="panel-heading panel_table_iserl">
        <b id="evaluate_table_header"></b>
        <div class="panel-ctrls">
		<a style="margin:8px 0 !important;" id="export_excel_btn" name="export_excel_btn" class="dt-button buttons-excel buttons-html5 btn btn-default btn_check_iserl tooltips fa fa-file-excel-o tooltips separator pull-left" title="ส่งออก excel" at_fm_name="Export to EXCEL" at_fm_id="<?php echo $this->config->item('evaluate_mc_fm_id');?>"></a>
		</div>
	  </div>
      <div class="panel-body">
        <div class="panel-body" style=" border: 1px solid #fafafa;">
					<table id="evaluate_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0">
            <thead>
              <tr class="info" role="row">
                <th style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ลำดับ</strong></th>
                <th style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>รหัสนิสิต</strong></th>
                <th style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ชื่อผู้สัมมนา</strong></th>
                <th style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>คะแนนรวม</strong></th>
                <th style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>ดำเนินการ</strong></th>
              </tr>
            </thead>
            <tbody>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="person_evaluate_details_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog" style="width:80%;">
		<div class="modal-content">
		<div class="panel panel-default">
			<div class="panel-heading panel_modal_iserl">
				<h2 id="person_evaluate_details_panel_header"></h2>
				<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right" data-dismiss="modal" title="คลิกปุ่มเพื่อปิดหน้าต่าง"><span>ปิด</span></button>
			</div>

			<div class="panel-body">
				<div class="col-md-12">
				  <b>ชื่อ : </b><span id="current_ps_name"></span><br>
				  <b>รหัสนิสิต : </b><span id="current_ps_code"></span><br>
				  <b>ชื่อบทความ : </b><span id="current_ps_article"></span><br>
				  <br>
				  <div class="panel panel-bluegray">
					<div class="panel-heading panel_heading_iserl">
					  <h2>คะแนนทั้งหมดโดยละเอียด</h2>
					  <div class="panel-ctrls"></div>
					</div>
					<div class="panel-body">
					  <div class="col-md-12">
						<table id="person_evaluate_details_table" class="table table-striped table-bordered table_iserl no-footer table-hover" cellspacing="0" width="100%">
						  <thead>
							<tr class="info" role="row">
							  <th width="70%" style='text-align:center;'>หัวข้อประเมิน</th>
							  <th width="10%" style='text-align:center;'>คะแนนที่ได้จากการประเมิน</th>
							  <th width="10%" style='text-align:center;'>น้ำหนัก</th>
							  <th width="10%" style='text-align:center;'>คะแนนที่ได้จริง</th>
							</tr>
						  </thead>
						  <tbody>
						  </tbody>
						</table>
					  </div>
					</div>
				  </div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-inverse btn_iserl tooltips pull-right" data-dismiss="modal">ปิด</button>
			</div>
		</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script type="text/javascript">
  $(document).ready(function() {

    // init tmp variable
		var posted_pre_in_group_evaluate_data;
		var posted_pre_evaluate_data;
		var posted_mc_evaluate_data;
		var all_pre_in_group_evaluate_data_object = [];
		var all_pre_evaluate_data_object = [];
		var all_pre_and_pre_in_group_evaluate_data_object = [];
    var all_mc_evaluate_data_object = [];
		var current_gp_id;
		var tmp_fm_id_pre_in_group = <?php echo $this->config->item('evaluate_pre_in_group_fm_id');?>;
		var tmp_fm_id_pre = <?php echo $this->config->item('evaluate_pre_fm_id');?>;
		var tmp_fm_id_mc = <?php echo $this->config->item('evaluate_mc_fm_id');?>;
		var all_fm_id = new Array(tmp_fm_id_pre_in_group, tmp_fm_id_pre, tmp_fm_id_mc);
		var tmp_fm_id_pre_and_pre_in_group = '10';

		// $.post("<?php echo site_url()?>"+"/sam/Evaluation/check_admin_ajax",{
		// 	//no req.
		// }, function(result) {
		// 	if(JSON.parse(result)) {
		// 		$('#get_pre_in_group_evaluate_btn').show();
		// 	}
		// });

		$('#export_excel_btn').on('click', function(){
			var at_fm_name = $(this).attr('at_fm_name');
			$("#evaluate_table").table2excel({
			  // exclude CSS class
			  exclude: ".noExl",
			  name: at_fm_name,
			  filename: at_fm_name //do not include extension
			});
		});

		setTimeout(function(){
			createallpreingroupevaluate_ajax();
	    $('#gen_total_score').removeClass('disabled');
	  }, 7500);

		$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_current_gp_id",{
			//no req.
		}, function(result) {
			current_gp_id = JSON.parse(result);
		});

		$.each(all_fm_id, function(index, value){
			var fm_id = value;
			$.post("<?php echo site_url()?>"+"/sam/Evaluation/get_evaluetion_score_ajax",{
				post_fm_id : fm_id
			}, function(result) {
				var evaluate_data = JSON.parse(result);
				switch(fm_id) {
			    case tmp_fm_id_pre_in_group:
						posted_pre_in_group_evaluate_data = evaluate_data;
						all_pre_in_group_evaluate_data_object = [];
		        break;
			    case tmp_fm_id_pre:
						posted_pre_evaluate_data = evaluate_data;
						all_pre_evaluate_data_object = [];
		        break;
					case tmp_fm_id_mc:
						posted_mc_evaluate_data = evaluate_data;
						all_mc_evaluate_data_object = [];
		        break;
				}
				$.each(evaluate_data.all_ps,function(index) {
					var ps_score = {};
					ps_score ['ps_id'] = this.ps_id;
					ps_score ['ps_code'] = this.ps_code;
					ps_score ['ps_name'] = this.ps_name;
					ps_score ['ps_gp_id'] = this.ps_gp_id;
					ps_score ['score_sum'] = 0;
					$.each(this.avg_score,function(index) {
						if (this.fqs_is_calculator == 'Y') {
							ps_score ['score_sum'] = ps_score ['score_sum'] + (parseFloat(this.sfa_val_int_avg) / 5) * parseFloat(this.fqs_weight);
						}
					});
					ps_score ['score_sum'] = ps_score ['score_sum'].toFixed(2);
					switch(fm_id) {
				    case tmp_fm_id_pre_in_group:
			        all_pre_in_group_evaluate_data_object.push(ps_score);
			        break;
				    case tmp_fm_id_pre:
			        all_pre_evaluate_data_object.push(ps_score);
			        break;
						case tmp_fm_id_mc:
			        all_mc_evaluate_data_object.push(ps_score);
			        break;
					}
				});
			});
		});
		// สร้างข้อมูลก่อนหน้าลงในกลุ่มของการประเมิน
		function createallpreingroupevaluate_ajax() {
			var tmp_pre_in_group_ps_id;
			var tmp_pre_in_group_score_sum;
			$.each(all_pre_in_group_evaluate_data_object, function(index){
				tmp_pre_in_group_ps_id = this['ps_id'];
				tmp_pre_in_group_score_sum = this['score_sum'];
				$.each(all_pre_evaluate_data_object, function(index){
					if (this['ps_id'] == tmp_pre_in_group_ps_id) {
						var tmp_ps_score = {};
						tmp_ps_score['ps_id'] = this['ps_id'];
						tmp_ps_score['ps_code'] = this['ps_code'];
						tmp_ps_score['ps_name'] = this['ps_name'];
						tmp_ps_score['ps_gp_id'] = this['ps_gp_id'];
						tmp_ps_score['score_pre_in_group'] = tmp_pre_in_group_score_sum;
						tmp_ps_score['score_pre'] = this['score_sum'];
						tmp_ps_score['score_sum'] = ((this['score_sum'] * 0.3) + (tmp_pre_in_group_score_sum * 0.7)).toFixed(2);
						all_pre_and_pre_in_group_evaluate_data_object.push(tmp_ps_score);
					}
				});
			});
			console.log(all_pre_and_pre_in_group_evaluate_data_object);
		}

    var evaluate_table = $("#evaluate_table").DataTable({
			"language": {
				"lengthMenu": "_MENU_",
				"zeroRecords": "<center>ไม่พบรายการ<center>",
				"info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
				"infoEmpty": "ไม่พบรายการ",
				"infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
				"paginate": {
					"next": "ถัดไป",
					"previous": "ย้อนกลับ"
				},
				"searchPlaceholder": "Search..."
			},
			"autoWidth": false,
			"lengthMenu": [[-1, 10, 25, 50], ["All", 10, 25, 50]]
		});

    $(document).on("click","a[name='get_evaluate_btn']", function (e) {
      var fm_name = $(this).attr('at_fm_name');
      var fm_id = parseInt($(this).attr('at_fm_id'));
			$('#export_excel_btn').attr('at_fm_name', fm_name);
			var evaluate_data_object = [];
			switch(fm_id) {
				case tmp_fm_id_pre_in_group:
					evaluate_data_object = all_pre_in_group_evaluate_data_object;
					break;
				case tmp_fm_id_pre:
					evaluate_data_object = all_pre_evaluate_data_object;
					break;
				case tmp_fm_id_mc:
					evaluate_data_object = all_mc_evaluate_data_object;
					break;
			}
			evaluate_table.clear();
			if (fm_id == tmp_fm_id_pre_in_group) {
				var tmp_index = 0;
				$.each(evaluate_data_object, function(index) {
					if (this.ps_gp_id == current_gp_id) {
						evaluate_table.row.add([
							'<center>'+(tmp_index+1)+'</center>',
							'<center>'+this.ps_code+'</center>',
							this.ps_name,
							'<center>'+this.score_sum+'</center>',
							'<center><a class="btn btn-social btn-google btn_check_iserl tooltips ti ti-search" title="คลิกปุ่มเพื่อดูคะแนนอย่างละเอียด" name="evaluate_details_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+fm_id+'"></a></center>'
						]);
						tmp_index++;
					}
				});
			} else if(fm_id == tmp_fm_id_pre_and_pre_in_group) {
				$.each(all_pre_and_pre_in_group_evaluate_data_object, function(index) {
					evaluate_table.row.add([
						'<center>'+(index+1)+'</center>',
						'<center>'+this.ps_code+'</center>',
						this.ps_name,
						'<center>'+this.score_sum+'</center>',
						''
					]);
				});
			} else {
				$.each(evaluate_data_object, function(index) {
					evaluate_table.row.add([
						'<center>'+(index+1)+'</center>',
						'<center>'+this.ps_code+'</center>',
						this.ps_name,
						'<center>'+this.score_sum+'</center>',
						'<center><a class="btn btn-social btn-google btn_check_iserl tooltips ti ti-search" title="คลิกปุ่มเพื่อดูคะแนนอย่างละเอียด" name="evaluate_details_btn" at_ps_id="'+this.ps_id+'" at_fm_id="'+fm_id+'"></a></center>'
					]);
				});
			}
			evaluate_table.draw();
      $('#evaluate_table_header').text(fm_name);
      $('#evaluate_table_div').show();
    });
		// ค้นหาข้อมูลของคะแนนประเมินสัมมนา
		function findevaluate_ajax(ps_id, fm_id){
			switch(fm_id) {
				case tmp_fm_id_pre_in_group:
					return $.grep(posted_pre_in_group_evaluate_data.all_ps, function(item){
		        return item.ps_id == ps_id;
		      });
					break;
				case tmp_fm_id_pre:
					return $.grep(posted_pre_evaluate_data.all_ps, function(item){
		        return item.ps_id == ps_id;
		      });
					break;
				case tmp_fm_id_mc:
					return $.grep(posted_mc_evaluate_data.all_ps, function(item){
		        return item.ps_id == ps_id;
		      });
					break;
			}
    };

		$(document).on("click","a[name='evaluate_details_btn']", function (e) {
      var ps_id = $(this).attr('at_ps_id');
			var fm_id = parseInt($(this).attr('at_fm_id'));
      $.post("<?php echo site_url()?>"+"/sam/Evaluation/get_ps_details_ajax",{
				post_current_ps_id : ps_id
			}, function(result) {
				tmp_current_ps_details = JSON.parse(result);
				tmp_current_ps_details = tmp_current_ps_details[0];
				if (tmp_current_ps_details.jou_id != null) {
					$('#current_ps_article').text(tmp_current_ps_details.jou_title);
				} else if (tmp_current_ps_details.pro_id != null) {
					$('#current_ps_article').text(tmp_current_ps_details.pro_title);
				}
				$('#current_ps_code').text(tmp_current_ps_details.ps_code);
				$('#current_ps_name').text(tmp_current_ps_details.ps_name);
			});
      ps_obj = findevaluate_ajax(ps_id, fm_id);
      ps_obj = ps_obj[0];
      var score_sum = 0;
			var evaluate_data;
			switch(fm_id) {
				case tmp_fm_id_pre_in_group:
					evaluate_data = posted_pre_in_group_evaluate_data;
					break;
				case tmp_fm_id_pre:
					evaluate_data = posted_pre_evaluate_data;
					break;
				case tmp_fm_id_mc:
					evaluate_data = posted_mc_evaluate_data;
					break;
			}
      $('#person_evaluate_details_table tbody').empty();
      $('#person_evaluate_details_panel_header').text('คะแนนจาก'+evaluate_data.form.fm_description);
      $.each(evaluate_data.form.fqp,function(index) {
        if (this.fqp_is_calculator == 'Y') {
          $('#person_evaluate_details_table tbody').append(
            '<tr class="info" role="row">' +
              '<td colspan="4">'+this.fqp_description+'</td>' +
            '</tr>'
          );
          $.each(this.fqs,function(index) {
            var current_fqs_id = this.fqs_id;
            $.each(ps_obj.avg_score,function(index) {
              if (this.fqs_is_calculator == 'Y' && parseFloat(this.sfa_fqs_id) == parseFloat(current_fqs_id) ) {
                var ps_score = (parseFloat(this.sfa_val_int_avg) / 5) * parseFloat(this.fqs_weight);
                score_sum = score_sum + ps_score;
                $('#person_evaluate_details_table tbody').append(
                  '<tr>' +
                    '<td>'+this.fqs_description+'</td>' +
                    '<td><center>'+parseFloat(this.sfa_val_int_avg).toFixed(2)+'</center></td>' +
                    '<td><center>'+this.fqs_weight+'</center></td>' +
                    '<td><center>'+ps_score.toFixed(2)+'</center></td>' +
                  '</tr>'
                );
              }
            });
          });
        }
      });
      $('#person_evaluate_details_table tbody').append(
        '<tr class="info" role="row">' +
          '<td colspan="3">คะแนนรวม</td>' +
          '<center><td>'+score_sum.toFixed(2)+'</td></center>' +
        '</tr>'
      );
      $('#person_evaluate_details_modal').modal('show');
    });

    $('.dataTable').each(function(index, el) {
      $('.dataTables_filter input').eq(index).attr('placeholder','Search...');
      $('.panel-ctrls').eq(index).append($('.dataTables_filter').eq(index).addClass("pull-right")).find("label").addClass("panel-ctrls-center");
      $('.panel-ctrls').eq(index).append($('.dataTables_length').eq(index).addClass("pull-left")).find("label").addClass("panel-ctrls-center");
      $('.panel-footer').eq(index).append($(".dataTable+.row").eq(index));
    });

  });
</script>
