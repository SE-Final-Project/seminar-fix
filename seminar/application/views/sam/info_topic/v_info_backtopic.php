<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<script type="text/javascript" src="<?php echo base_url();?>assets/plugins/form-typeahead/typeahead.bundle.min.js"> </script>
<html>
<body>
<?php
 /*SE seminar and assess management system
 * Create by: Ungkrit Jullawut
 * Date: 25-9-2016*/
/* icons */
$imgAdd = array(
   "src" => base_url().$this->config->item("img_add"),
    "width" => "16",
    "height" => "16"
);
?>
<!-- Input  -->


<script type="text/javascript">
var i =0;

$(document).ready(function(){
$('.add_sub').on('click',function(){
	var sub =  " <div class=\"form-group\" ><label class=\"col-sm-4 control-label\">ผู้แต่ง</label> ";
		sub += " <div class=\"col-sm-6\" id=\"new_author\"> "
		sub += " <input type=\"text\" id=\"um_authorfunc\" class=\"form-control\" name=\"sms_author\" required></div> ";
		sub += " <a class=\"btn btn-danger btn-ml del_sub \" title=\"ลบข้อมูล\"  class=\"da-tooltip-s link\" ><i class=\"ti ti-close\"></i></a> </div> ";
		$(".test1").append(sub);
});

$('textarea.autosize').autosize({append: "\n"});
$("#e1, #e2").select2({width: '100%'}); // select name
	$("#e1").on('change',function(){
		$("#id_year").val($("option:selected",this).data("year")+543);

		var txt = $(this).val();
		var request = $.ajax({
	  	url: "<?php echo base_url();?>index.php/sam/student_backtopic/insert_data",
	  	method: "POST",
	  	data: { txt : txt }
		});

	}); // Show years

	var val1 = '<?php echo $a;?>';
	var val2 = JSON.parse(val1);
	var title = [];
	var source = [];
	var index1 = [];
	var year = [];
	var author = [];
	var intro = [];
	$.each(val2.rs_prep,function(index,val){
		title.push(val.pre_title);
		source.push(val.pre_source);
		index1.push(val.pre_index);
		year.push(val.pre_year);
		author.push(val.pre_author);
		intro.push(val.pre_intro);
	});

	$('#um_titlefunc').each(function(index,val){
		$(this).typeahead({
		  hint: true,
		  highlight: true,
		  minLength: 1
		},
		{
		  name: 'states',
		  displayKey: 'value',
		  source: substringMatcher(title)
		});
	});
	$('#um_sourcefunc').each(function(index,val){
		$(this).typeahead({
		  hint: true,
		  highlight: true,
		  minLength: 1
		},
		{
		  name: 'states',
		  displayKey: 'value',
		  source: substringMatcher(source)
		});
	});
	$('#um_indexfunc').each(function(index,val){
		$(this).typeahead({
		  hint: true,
		  highlight: true,
		  minLength: 1
		},
		{
		  name: 'states',
		  displayKey: 'value',
		  source: substringMatcher(index1)
		});
	});
	$('#um_yearfunc').each(function(index,val){
		$(this).typeahead({
		  hint: true,
		  highlight: true,
		  minLength: 1
		},
		{
		  name: 'states',
		  displayKey: 'value',
		  source: substringMatcher(year)
		});
	});
	$('#um_authorfunc').each(function(index,val){
		$(this).typeahead({
		  hint: true,
		  highlight: true,
		  minLength: 1
		},
		{
		  name: 'states',
		  displayKey: 'value',
		  source: substringMatcher(author)
		});
	});
	$('#um_introfunc').each(function(index,val){
		$(this).typeahead({
		  hint: true,
		  highlight: true,
		  minLength: 1
		},
		{
		  name: 'states',
		  displayKey: 'value',
		  source: substringMatcher(intro)
		});
	});

$("#test").keyup(function(){
	var txt = $(this).val();
	var request = $.ajax({
	  url: "<?php echo base_url();?>index.php/sam/student_backtopic/test_ajax",
	  method: "POST",
	  data: { txt : txt }
	});

	request.done(function( msg ) {
	  $( "#log" ).html( msg );
	});
});
});


function add_country(){
	 //ประเทศ
	 var subcountry ="<br><select name=\"country[]\" class=\"form-control\"><option value=\"\" disabled selected=\"\">เลือก</option>";
	 <?php
		//if(count($rs_country)>0){
			//foreach($rs_country as $country){
		?>
	  subcountry +="<option value=\"<?php //echo $country['country_id'];?>\" ><?php //echo $country['country_name'];?></option>";
	  <?php
			//}
		//}
	  ?>
	  subcountry +="</select>";
	 $("#country").append(subcountry);
}

function add_author_input(){
	var sub_author = "<input type=\"text\" class=\"form-control\" name=\"sms_author[]\" id=\"um_authorfunc\" ></input>";
	$("#new_author").append(sub_author);
}

var substringMatcher = function(strs) {
  return function findMatches(q, cb) {
	var matches, substrRegex;

	// an array that will be populated with substring matches
	matches = [];

	// regex used to determine if a string contains the substring `q`
	substrRegex = new RegExp(q, 'i');

	// iterate through the pool of strings and for any string that
	// contains the substring `q`, add it to the `matches` array
	$.each(strs, function(i, str) {
	  if (substrRegex.test(str)) {
		// the typeahead jQuery plugin expects suggestions to a
		// JavaScript object, refer to typeahead docs for more info
		matches.push({ value: str });
	  }
	});

	cb(matches);
  };
};

</script>

<style>
  #col1{

  }
  #col2{
    color: #e6e6e6;
  }
  #col3{
	color: #e6e6e6;
      }
  #col4{
    color: #e6e6e6;
  }
  #col5{
    color: #e6e6e6;
  }
</style>



    <div class="panel panel-bluegray" data-widget='{"draggable": "false"}'>
      <div class="panel-heading">
        <h2>เพิ่มบทความย้อนหลัง </h2>
        <div class="panel-ctrls" data-actions-container="" ></div>
      </div>
      <div class="panel-editbox" data-widget-controls=""></div>
      <div class="panel-body">

    <form action="<?php echo site_url('sam/student_backtopic/insert_data'); ?>" method="post" class="form-horizontal row-border">
		<input type="hidden" name="pre_fw_id" value="4" />

		<div class="form-group">
				<label class="col-sm-4 control-label">ชื่อผู้ใช้</label>
				<div class="col-sm-6">
					<select id="e1" style="width:100% !important" class="populate" name="per_id" required >
						<option disabled selected="" value="">เลือก</option>
						<?php foreach($rs_umuser as $name){ if($name['ps_year'] < date('Y')){?>
						<option value="<?php echo $name['ps_id']; ?>" data-year="<?php echo $name['ps_year']; ?>" > <?php echo $name['ps_name']; ?> </option>
						<?php } } ?>
					</select>
				</div>
		</div> <!--end of user name-->

		<div class="form-group">
			<label class="col-sm-4 control-label">ปีการศึกษา</label>
			<div class="col-md-6" id="">
					<input type="text" readonly="eiei" class="form-control" id="id_year">
			</div>
			<br>
		</div>


		<div class="form-group"><!--เรื่อง-->
			<label for="txtarea1" class="col-sm-4 control-label">ชื่อบทความ</label>
			<div class="col-sm-6">
				<input input type="text" id="um_titlefunc" cols="20" rows="1" class="form-control autosize" name="pre_title" required></input>
			</div>
		</div><!--เรื่อง-->

		<div class="form-group"><!--ทีมา-->
			<label for="txtarea1" class="col-sm-4 control-label">ที่มา</label>
			<div class="col-sm-6">
				<textarea  type="txtarea1" id="um_sourcefunc" cols="20" rows="1" class="form-control autosize" name="pre_source" required ></textarea>
			</div>
		</div><!--ที่มา-->

		<div class="form-group"><!--index-->
			<label class="col-sm-4 control-label">คำสำคัญ</label>
			<div class="col-md-6">
				<input type="text" class="form-control" id="um_indexfunc" name="pre_index" required >
			</div>
		</div><!--index-->

		<div class="form-group"><!--ปีที่แต่ง-->
			<label class="col-sm-4 control-label">ปีที่แต่ง(ค.ศ.)</label>
			<div class="col-md-6">
				<input type="number" class="form-control" name="pre_year" id="um_yearfunc" min="1900" max="2100" required >
			</div><br>
		</div><!--ปีที่แต่ง-->
		<div class="form-group"><!--เดือน-->
			<label class="col-sm-4 control-label">เดือนที่พิมพ์</label>
			<div class="col-sm-6"	>
			<select name="pre_month" class="form-control" id="month" required>
					<option disabled selected="" value="">เลือก</option>
					<option value="1">มกราคม (January)</option>
					<option value="2">กุมภาพันธ์ (February)</option>
					<option value="3">มีนาคม (March)</option>
					<option value="4">เมษายน (April)</option>
					<option value="5">พฤษภาคม (May)</option>
					<option value="6">มิถุนายน (June)</option>
					<option value="7">กรกฎาคม (July)</option>
					<option value="8">สิงหาคม (August)</option>
					<option value="9">กันยายน (September)</option>
					<option value="10">ตุลาคม (October)</option>
					<option value="11">พฤศจิกายน (November)</option>
					<option value="12">ธันวาคม (December)</option>
			</select></div>
		</div><!--ปีที่แต่ง-->

		<div class="form-group test1" ><!--ผู้แต่ง-->
			<label class="col-sm-4 control-label">ผู้แต่ง</label>
			<div class="col-md-6" id="new_author">
			<input type="text" id="um_authorfunc" class="form-control" name="sms_author[]" required>
			</div>
			<a class="btn btn-primary tooltips add_sub" title="เพิ่มผู้แต่ง">เพิ่มผู้แต่ง</a>
			<br><br>
		</div>
		<div class="form-group"><!--บทคัดย่อ-->
			<label for="txtarea1" class="col-sm-4 control-label">บทคัดย่อ</label>
			<div class="col-md-6">
				<textarea  type="txtarea1" id=""  class="form-control autosize" name="pre_intro" required></textarea>
			</div><br>
		</div><!--บทคัดย่อ-->

		<div class="row"><!--ปุ่ม-->
			<div class="col-md-2"></div>
			<div class="col-md-2">
				<button type="reset" class="btn btn-block btn-default btn-lg">เคลียร์ข้อมูล</button>
				<a href="<?php echo base_url()."index.php/".$this->config->item('sms_folder')."student_topic"?>">
			</div>
			<div class="col-md-4"></div>
			<div class="col-md-2">

					<input type="hidden" name="st_id" id="st_id" value="">
					<input type="submit" class="btn btn-block btn-success btn-lg" value="บันทึก" >
			</div>
			<div class="col-md-2"></div>
		</div><!--ปุ่ม-->
    </form>
  </div>
</div>
</html>
