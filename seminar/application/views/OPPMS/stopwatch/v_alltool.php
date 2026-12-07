<!--Stylesheet -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/css/OPPMS_CSS/OPPMs_style_temp.css">
<!-- Chosen Plugin -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/chosen/chosen.jquery.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/chosen/chosen.css" media="screen" />
<!-- Demo JavaScript Files -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/elastic/jquery.elastic.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>js/demo/demo.form.js"></script>
<!-- jGrowl Plugin -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jgrowl/jquery.jgrowl.css" media="screen" />
<script>
	
	function Stopwatch(sec,id){
		function Time(seconds){
			this.seconds = seconds;
			this.GetTimerSec = function(){
				return this.seconds;
			}
			this.GetHours = function(){
				if(this.seconds >= 3600){
					return parseInt(((this.seconds / 3600)).toString());
				}else{
					return 0;
				}
			}
			this.GetMinutes = function(){
				if(this.seconds >= 60){
					return parseInt(((this.seconds / 60)%60).toString());
				}else{
					return 0;
				}
			}
			this.GetSeconds = function(){
				return this.seconds % 60;
			}
			this.GetTextHTML = function(){
				return this.GetTimerSec()+" -- "+("0"+this.GetHours()).slice(-2) +":"+ ("0"+this.GetMinutes()).slice(-2) +":"+ ("0"+this.GetSeconds()).slice(-2);
			}
			this.RunTime = function(){
				this.seconds += 1;
			}
			this.GetInstanceObject = function(){
				return this;
			}
		}
		this.obj_time = new Time(sec);
		this.control_time = 0;
		this.id_html = id;
		this.RunTime = function(){
			this.control_time = setInterval(this.do,1000,this.obj_time.GetInstanceObject(),this.id_html);
		}
		this.do = function(obj,id){
			obj.RunTime();
			$("#"+id).html(obj.GetTextHTML());
		}
		this.StopRunTime = function(){	
			clearInterval(this.control_time);
		}
	}
	var obj = [];
	var i = 0;
	function InsertDefect(){
		id = "stopwatch_time"+i;
		obj.push(new Stopwatch(0,id));
		$("#defect_time").append("<div id='"+id+"'></div><button onclick='obj["+i+"].RunTime()' >asd</button>");
		i++;
	}
</script>
<div id="da-content-area">
	<div class="grid_4" >						
		<div class="da-panel-widget ppm_shadow">
			<h1 class="ppms_h1">เด็กมันเอา</h1>
			
		</div>  
	</div>
	<div class="grid_4" >						
		<div class="da-panel-widget ppm_shadow">
			<h1 class="ppms_h1">เครื่องมือ เด็กมันเอา</h1>
			<button id="stopwatch_run" onclick="InsertDefect()">กด add</button>
			<hr>
			<div id="defect_time" >	
				
			</div>
			<div id = "containers">
			</div>
		</div>  
	</div>
</div>
