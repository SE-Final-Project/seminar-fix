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
<<script type="text/javascript">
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
</script>
<div class="col-md-12">
	<table>
		<tbody>
			<tr>
				<td class="screen" id="screen" colspan="5"><span id="screen_span">0</span></td>
			</tr>
			<tr>
				<td class="numeric" id="num7"><input type="button" name="number" value="7"></td>
				<td class="numeric" id="num8"><input type="button" name="number" value="8"></td></td>
				<td class="numeric" id="num9">9</td>
				<td class="operator"id="mul_btn">X</td>
				<td class="operator"id="div_btn">/</td>
			</tr>
			<tr>
				<td class="numeric" id="num4">4</td>
				<td class="numeric" id="num5">5</td>
				<td class="numeric" id="num6">6</td>
				<td class="operator"id="sum_btn">+</td>
				<td class="operator"id="sub_btn">-</td>
			</tr>
			<tr>
				<td class="numeric" id="num1">1</td>
				<td class="numeric" id="num2">2</td>
				<td class="numeric" id="num3">3</td>
				<td class="operator"id="total" rowspan="2" colspan="2">=</td>
			</tr>
			<tr>
				<td class="operator"id="clear_btn">C</td>
				<td class="numeric" id="num0">0</td>
				<td class="operator"id="floting_point">.</td>
			</tr>
		</tbody>
	</table>
</div>
