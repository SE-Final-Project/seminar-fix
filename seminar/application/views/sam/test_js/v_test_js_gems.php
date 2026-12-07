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
		var total;
		var num1 = '';
		var num2 = '';
		var operator_clicked = false;
		var operator_tmp;
		$(document).on("click","input[name = 'number']", function (e) {
			if(operator_clicked){
				// num2 = '';
				// num2_tmp = '';
				num2 += $(this).val();
				$('#screen_span').text(num2);
			} else {
				// $('#screen_span').text('');
				// num1 = '';
				// num1_tmp = '';
				num1 += $(this).val();
				$('#screen_span').text(num1);
			}
		});

		$('#sum_btn').on('click', function(){
			operator_tmp = '+';
			$('#scene_span').append(' '+operator_tmp+' ');
			operator_clicked = true;
		});

		$('#total').on('click', function(){
			if (operator_tmp == '+'){
				total = parseInt(num1) + parseInt(num2);
			}
			$('#screen_span').text(total);
			operator_clicked = false;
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
				<td class="numeric" id="num8"><input type="button" name="number" value="8"></td>
				<td class="numeric" id="num9"><input type="button" name="number" value="9"></td>
				<td class="operator"><input type="button" id="mul_btn" value="X"></td>
				<td class="operator"><input type="button" id="div_btn" value="/"></td>
			</tr>
			<tr>
				<td class="numeric" id="num4"><input type="button" name="number" value="4"></td>
				<td class="numeric" id="num5"><input type="button" name="number" value="5"></td>
				<td class="numeric" id="num6"><input type="button" name="number" value="6"></td>
				<td class="operator"><input type="button" id="sum_btn" value="+"></td>
				<td class="operator"><input type="button" id="sub_btn" value="-"></td>
			</tr>
			<tr>
				<td class="numeric" id="num1"><input type="button" name="number" value="3"></td>
				<td class="numeric" id="num2"><input type="button" name="number" value="2"></td>
				<td class="numeric" id="num3"><input type="button" name="number" value="1"></td>
				<td class="operator" id="total" rowspan="2" colspan="2">=</td>
			</tr>
			<tr>
				<td class="operator"id="clear_btn">C</td>
				<td class="numeric" id="num0"><input type="button" name="number" value="0"></td>
				<td class="operator"id="floting_point">.</td>
			</tr>
		</tbody>
	</table>
</div>
