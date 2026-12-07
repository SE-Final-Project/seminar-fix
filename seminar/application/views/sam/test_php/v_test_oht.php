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

<div class="col-md-12">
	<table>
		<tbody>
			<tr>
				<td class="screen" id="screen_operator"><span id="screen_operator_span"></span></td>
				<td class="screen" id="screen_num" colspan="4"><span id="screen_num_span">0</span></td>
			</tr>
			<tr>
				<td class="numeric" id="num7">7</td>
				<td class="numeric" id="num8">8</td>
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
