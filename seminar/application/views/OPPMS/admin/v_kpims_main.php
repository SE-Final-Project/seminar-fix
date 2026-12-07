<link type="text/css" href="<?php echo base_url();?>/assets/plugins/summernote/dist/summernote.css" rel="stylesheet"> <!-- Summernote -->
<script type="text/javascript" src="<?php echo base_url();?>/assets/plugins/summernote/dist/summernote.js"></script> <!-- Summernote -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>application/views/sas/sweetalert.css">
<script src="<?php echo base_url();?>application/views/sas/sweetalert.min.js"></script>

<!-- PBMS JS MAIN -->
<script src="<?php echo base_url().$this->config->item("pbms_js");?>pbms_js.js"></script>
<link type="text/css" href="<?php echo base_url().$this->config->item("pbms_css");?>pbms_css.css" rel="stylesheet">

<!-- notify -->
<script type="text/javascript" src="<?php echo base_url() ?>assets/plugins/pines-notify/pnotify.min.js"></script>	
<link type="text/css" href="<?php echo base_url() ?>assets/plugins/pines-notify/pnotify.css" rel="stylesheet"> 


<!-- mark index number -->
<script type="text/javascript" src="<?php echo base_url() ?>assets/plugins/form-inputmask/jquery.inputmask.bundle.min.js"></script>  	
<!-- Input Masks Plugin -->
<script type="text/javascript" src="<?php echo base_url() ?>assets/demo/demo-mask.js"></script>



<!-- datepicker-thai Plugin -->
<script type="text/javascript" src="<?php echo base_url().$this->config->item("pbms_js");?>datepicker-th/bootstrap-datepicker.th.js"></script>
<script type="text/javascript" src="<?php echo base_url().$this->config->item("pbms_js");?>datepicker-th/bootstrap-datepicker-thai.js"></script>



<!-- Fixheader -->
<script src="<?php echo base_url().$this->config->item("pbms_js");?>fixheader/dataTables.fixedHeader.js"></script>
<script src="<?php echo base_url().$this->config->item("pbms_js");?>fixheader/dataTables.fixedHeader.min.js"></script>
<link type="text/css" href="<?php echo base_url().$this->config->item("pbms_css");?>fixheader/dataTables.fixedHeader.css" rel="stylesheet">
<link type="text/css" href="<?php echo base_url().$this->config->item("pbms_css");?>fixheader/dataTables.fixedHeader.min.css" rel="stylesheet" >


<!-- Bootstrap Toggle -->
<script type="text/javascript" src="<?php echo base_url().$this->config->item("pbms_js");?>bootstrap-toggle.min.js"></script>
<link type="text/css" href="<?php echo base_url().$this->config->item("pbms_css");?>bootstrap-toggle.min.css" rel="stylesheet">


<!-- typeahead.js -->

<script type="text/javascript" src="<?php echo base_url().$this->config->item("pbms_js");?>tagInput/bootstrap-tagsinput.min.js"></script>    		

<script type="text/javascript" src="<?php echo base_url().$this->config->item("pbms_js");?>tagInput/typeahead.js/typeahead.jquery.js"></script>   
<script type="text/javascript" src="<?php echo base_url().$this->config->item("pbms_js");?>tagInput/typeahead.js/bloodhound.js"></script>   

<link rel="stylesheet" href="<?php echo base_url().$this->config->item("pbms_js");?>tagInput/bootstrap-tagsinput.css">



<script type="text/javascript">
$( document ).ready(function() {
	$('.datepicker-th').datepicker({
		format: "dd/mm/yyyy",
		language: 'th',
		isBuddhist: true
	});
});



function tags_input(){
	/************* 2560-05-19********************/
	var unit_arr = new Bloodhound({		
	  datumTokenizer: Bloodhound.tokenizers.obj.whitespace('name'),
	  queryTokenizer: Bloodhound.tokenizers.whitespace,
	  prefetch: {
		url: "<?php echo site_url()."/".$this->config->item("pbms_module_project")."Manage_config/unit_option";?>",
		filter: function(list) {
		  return $.map(list, function(unit_name) {
			return { name: unit_name }; });
		}
	  }
	});
	unit_arr.initialize();
	
	$('input.tag').tagsinput({
		maxTags: 1,
		typeaheadjs: {
			name: 'unit_arr',
			displayKey: 'name',
			valueKey: 'name',
			source: unit_arr.ttAdapter()
		}
	});
	/*********************************/
}//end fn tags_input




</script>

<style style="text/css" >

		
.footer_freez{	
	padding:15px; 
	bottom:0px; 
	width:78.2%; 
	background-color:rgba(183, 183, 183, 0.64); 
	z-index: 1200;
	margin-left:21%;
}
.footer_freez2{	
	padding:15px; 
	bottom:0px; 
	width:94.2%; 
	background-color:rgba(183, 183, 183, 0.64); 
	z-index: 1200;
	margin-left:4.75%;
}
</style>

