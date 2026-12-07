<style media="screen">
	td:not(.total):not(.screen){
		height: 100px;
    width: 100px;
		border: 1px solid black;
		text-align: center;
		font-size: 50px;
		cursor: pointer;
	}
	.total{
		height: 100px;
		width: 100px;
		border: 1px solid black;
		text-align: center;
		font-size: 50px;
	}
	.screen{
		height: 100px;
		width: 100px;
		border: 1px solid black;
		text-align: right;
		font-size: 50px;
		background-color: #C7C7C7;
	}
	tr{
		border: 1px solid black;
	}
	.numeric{
		background-color: #C7C7C7;
		transition: background-color .5s;
	}
	.numeric:hover{
		background-color: #E7E7E7;
	}
	.operator{
		background-color: #FDCC17;
		transition: background-color .5s;
	}
	.operator:hover{
		background-color: #FFE95B;
	}
	.total{

	}
</style>
<script type="text/javascript">
	$(document).ready(function(){
		var num1 = '';
		var num2 = '';
		var total = '';
		var poerator_is_clicked = false;
		var operator_tmp;
		$(document).on("click","input[name = 'number']",function(e){
			if(poerator_is_clicked){
				num2 += $(this).val();
				$('#screen_span').text(num2);
			}else{
				num1 += $(this).val();
				$('#screen_span').text(num1);
			}
		});
		$('#sum_btn').on('click',function(){
			// operator_tmp = '+';
			operator_tmp = $(this).val();
			// $('#screen_span').append(' '+operator_tmp+' ');
			poerator_is_clicked = true;
		});
		$('#lm_btn').on('click',function(){
			// operator_tmp = '+';
			operator_tmp = $(this).val();
			// $('#screen_span').append(' '+operator_tmp+' ');
			poerator_is_clicked = true;
		});
		$('#koon_btn').on('click',function(){
			// operator_tmp = '+';
			operator_tmp = $(this).val();
			// $('#screen_span').append(' '+operator_tmp+' ');
			poerator_is_clicked = true;
		});
		$('#harn_btn').on('click',function(){
			// operator_tmp = '+';
			operator_tmp = $(this).val();
			// $('#screen_span').append(' '+operator_tmp+' ');
			poerator_is_clicked = true;
		});
		$('#C_btn').on('click',function(){
			// operator_tmp = '+';
			num1 = '';
			num2 = '';			
			$('#screen_span').text('0');
			poerator_is_clicked = false;
		});
		$('#total').on('click',function(){
			if(operator_tmp == '+'){
				total = parseFloat(num1) + parseFloat(num2);

			}else if(operator_tmp == '-'){
				total = parseFloat(num1) - parseFloat(num2);

			}else if(operator_tmp == '*'){
				total = parseFloat(num1) * parseFloat(num2);

			}else if(operator_tmp == '/'){
				total = parseFloat(num1) / parseFloat(num2);

			}
			$('#screen_span').text(total);
			poerator_is_clicked = false;
			num1 = total;
			num2 = '';

		});
	});


	//level 1-5
	$(document).ready(function() {
	    var message = $('textarea').val();
	    $('#text_area').text(message);
	    $('#btn_danger').hide();//1-6
	    $('#ans_lev1_7').addClass("btn-primary");//1-7
	    $('#ans_lev1_8').css("border-color", "#33cc33");//1-8
	    
	    var tag = $('#ele_input').prop("tagName");
	    $('#ele_input').val(tag);//2-1
	    //console.log(tag);

	    var val = "js";
		$("select#ele_selected option").each(function() { 
			this.selected = (this.value == val ); 
			console.log(this.selected);
		});//2-3
		$("#ele_select").removeClass("form-control");
		$('#ele_select').select2();

		$( "#select_date" ).datepicker({
			format: 'dd/mm/yyyy'
		});//2-6

		$( "#input" ).keyup(function() {
			var text = $('#input').val();
			if(text.length < 11){
				$('#output').val(text);
			}else{
				$('#output').val("อักขระเกิน");
				$('#input').val("");
			 // alert(text);
			}
		});//3-1
		$(document).ready(function(){
			$("#ans_lev_3_5").hover(function(){
				if($("#ans_lev_3_5").val()){
					$("#ans_lev_3_5").css("border-style", "solid");
		        	$("#ans_lev_3_5").css("border-color", "#e0e0e0");
		        	$("#ans_lev_3_5").css("background-color", "#fff");
		        }else{
		        	$("#ans_lev_3_5").css("border-style", "solid");
		        	$("#ans_lev_3_5").css("background-color", "#fbe8e5");
		        	$("#ans_lev_3_5").css("border-color", "#f69988");
		        }
		    });
	    });//3-2

	    $(document).ready(function(){
	    	var num = 10;
	    	var text = document.getElementsByName("topping").value;
			var index = document.getElementsByName("topping").length;

			//var check = document.getElementById("ans_lev2_5");
			$("#mushrooms").click(function(){
				num += parseFloat(document.getElementById("mushrooms").value);
				$('#ans_lev_3_3').val(num);
			});	
			$("#onions").click(function(){
				num += parseFloat(document.getElementById("onions").value);
				$('#ans_lev_3_3').val(num);
			});	
	    	$("#black_olives").click(function(){
				num += parseFloat(document.getElementById("black_olives").value);
				$('#ans_lev_3_3').val(num);
			});	
			$("#sausage").click(function(){
				num += parseFloat(document.getElementById("sausage").value);
				$('#ans_lev_3_3').val(num);
			});	
			$("#pepperoni").click(function(){
				num += parseFloat(document.getElementById("pepperoni").value);
				$('#ans_lev_3_3').val(num);
			});	
	    });//3-3ถ้ามีcheced เป็น true ถ้าไม่มี checked เป็น faul

	});

	//level 2-2
	function javascript_lev2_2(){
		var radio_val = $("input[type='radio']:checked").attr("value");	
		$("#ans_lev2_2").text(radio_val);	
	}
	function javascript_lev2_5(){
		document.getElementById("ans_lev2_5").innerHTML = "";
		var text = document.getElementsByName("ele_skill").value;
		var index = document.getElementsByName("ele_skill").length;
		var check = document.getElementById("ans_lev2_5");
		for(var i = 0 ; i < index ; i++){
			if(document.getElementsByName("ele_skill")[i].checked){
				if(i == 0){
					check.innerHTML += document.getElementsByName("ele_skill")[i].value;
				}else{
					check.innerHTML += ", " + document.getElementsByName("ele_skill")[i].value;
				}
			}
		}
		//alert(check);
	}
</script>
<div class="col-md-12">
	<table>
		<tbody>
			<tr>
				<td class="screen" id="screen" colspan="5"><span id="screen_span">0</span></td>
			</tr>
			<tr>
				<td class="numeric" id="num7"><input type="button" name = "number" value="7"></td>
				<td class="numeric" id="num8"><input type="button" name = "number" value="8"></td>
				<td class="numeric" id="num9"><input type="button" name = "number" value="9"></td>
				<td class="operator" ><input type="button"  id="koon_btn" value="*"></td>
				<td class="operator" ><input type="button"  id="harn_btn" value="/"></td>
			</tr>
			<tr>
				<td class="numeric" id="num4"><input type="button" name = "number" value="4"></td>
				<td class="numeric" id="num5"><input type="button" name = "number" value="5"></td>
				<td class="numeric" id="num6"><input type="button" name = "number" value="6"></td>
				<td class="operator" ><input type="button" id="sum_btn" value="+"></td>
				<td class="operator" ><input type="button"  id="lm_btn" value="-"></td>
			</tr>
			<tr>
				<td class="numeric" id="num1"><input type="button" name = "number" value="1"></td>
				<td class="numeric" id="num2"><input type="button" name = "number" value="2"></td>
				<td class="numeric" id="num3"><input type="button" name = "number" value="3"></td>
				<td class="operator"id="total" rowspan="2" colspan="2">=</td>
			</tr>
			<tr>
				<td class="operator" id="clear_btn"><input type="button"  id="C_btn" value="C"></td>
				<td class="numeric" id="num0"><input type="button" name = "number" value="0"></td>
				<td class="operator" id="floting_point"><input type="button" name = "number" value="."></td>
			</tr>
		</tbody>
	</table>
	<br>
	<br>
	<br>
	level 1 -5
	<br>
	<textarea disabled cols="30" rows="3">"Hello !!"</textarea>
	<div id="text_area"></div>
	<br>
	<br>
	<br>
	level 1-6
	<br>
	<ul class="demo-btns">
		<li><a id="btn_primary" class="btn btn-primary">Primary</a></li>
		<li><a id="btn_success" class="btn btn-success">Success</a></li>
		<li><a id="btn_danger" class="btn btn-danger">Danger</a></li>
	</ul>
	<br>
	<br>
	<br>
	level 1-7
	<div class="btn-group">
        <button type="button" id="ans_lev1_7" name="ans_lev1_7" class="btn">Hello World</button>
	</div>
	<br>
	<br>
	<br>
	level 1-8
	<input type="text" class="form-control" id="ans_lev1_8" name="ans_lev1_8" />
	<br>
	<br>
	<br>
	level 2-1
	<input type="text" class="form-control" name="ele_input" id="ele_input" placeholder="Default Input" value="" />
	<br>
	<br>
	<br>
	level 2-2
	<div class="col-sm-8">
		<div class="radio block"><label><input type="radio" name="ele_radio" id="radio_little" value="Little น้อย" onclick="javascript_lev2_2();"> น้อย</label></div>
		<div class="radio block"><label><input type="radio" name="ele_radio" id="radio_middle" value="Middle ปานกลาง" onclick="javascript_lev2_2();"> ปานกลาง</label></div>
		<div class="radio block"><label><input type="radio" name="ele_radio" id="radio_much" value="Much มาก"onclick="javascript_lev2_2();" > มาก</label></div>
	</div>
	<h5>แสดงผล</h5>
		<label id="ans_lev2_2" ></label>
	<br>
	<br>
	<br>
	level 2-3
	<select name="ele_selected" id="ele_selected" class="form-control">
		<option value="null" >--- skill ---</option>
		<option value="css" >CSS</option>
		<option value="html">HTML</option>
		<option value="sql">SQL</option>
		<option value="js">JavaScript</option>
		<option value="php" >PHP</option>
	</select>
	<br>
	<br>
	<br>
	level 2-4
	<select name="ele_select" id="ele_select" class="form-control">
		<option>CSS</option>
		<option>HTML</option>
		<option>SQL</option>
		<option>JavaScript</option>
		<option>PHP</option>
	</select>
	<br>
	<br>
	<br>
	level 2-5
	<div class="col-sm-8">
		<div class="checkbox block"><label><input type="checkbox" name="ele_skill" value="css" > CSS</label></div>
		<div class="checkbox block"><label><input type="checkbox" name="ele_skill" value="html"> HTML</label></div>
		<div class="checkbox block"><label><input type="checkbox" name="ele_skill" value="sql"> SQL</label></div>
		<div class="checkbox block"><label><input type="checkbox" name="ele_skill" value="js"> JavaScript</label></div>
		<div class="checkbox block"><label><input type="checkbox" name="ele_skill" value="php"> PHP</label></div>
	</div>
	<div class="col-sm-8">
		<button onclick="javascript_lev2_5()" >แสดงผล</button>
		
		<blockquote>
			<h5>แสดงผล</h5>
			<label id="ans_lev2_5" ></label>
		</blockquote>
	</div>
	<br>
	<br>
	<br>
	
	<div class="col-sm-8">
		level 2-6
		<blockquote>
			<h5>วันที่ : </h5>
			
			<div >
				<input type="text" class="form-control" name="select_date" id="select_date" >
			</div>
		</blockquote>
	</div>
	<br>
	<br>
	<br>
	
	<div class="col-sm-8">
		level 3-1
		<blockquote>			
			<h5>รับค่า</h5>
			<input type="text" name="input" id="input" class="form-control" />
			
			<h5>แสดงผล</h5>
			<input readonly type="text" name="output" id="output" class="form-control"/>
			
		</blockquote>
	</div>
	<br>
	<br>
	<br>
	<div class="col-sm-8">
		level 3-2
	<blockquote>
		<h5>แสดงผล</h5>
		<input type="text" name="ans_lev_3_5" id="ans_lev_3_5" />
	</blockquote>
	</div>
	<br>
	<br>
	<br>
	<div class="col-sm-8">
		level 3-3
		<div class="radio block">
		<label><input type="checkbox" name="topping" id="mushrooms" value="5" /> mushrooms (5)</label>
		</div>
		<div class="radio block">
		<label><input type="checkbox" name="topping" id="onions" value="5" /> onions (5)</label>
		</div>
		<div class="radio block">
		<label><input type="checkbox" name="topping" id="black_olives" value="7" /> black olives (7)</label>
		</div>
		<div class="radio block">
		<label><input type="checkbox" name="topping" id="sausage" value="10" /> sausage (10)</label>
		</div>
		<div class="radio block">
		<label><input type="checkbox" name="topping" id="pepperoni" value="10" /> pepperoni (10)</label>
		</div>
	</div>
	<div class="col-sm-8">
	<blockquote>
		<h5>แสดงผล</h5>
		<input readonly type="text" name="ans_lev_3_3" id="ans_lev_3_3" />
	</blockquote>
	</div>
</div>
