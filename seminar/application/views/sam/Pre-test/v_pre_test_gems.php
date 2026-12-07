<!--
class = . ใช้ได้หลายที่
id = # ใช้ที่เดียว ตัวเดียว
tag ex.(div p h1 h2 ...) = ทั้งหมดของ tag นั้น ๆ (ทั้ง page)
การต่อ string [php .] [java +]
= แทนค่า , == เปรียบเทียบค่า
-->
<?php $Colors = array("Red","Blue","Green"); ?>
<style>
	.name {
		font-style: italic;
		color: Blue;
	}
	.GBord {
		border: solid Green;
	}
	.RBord {
		border: solid Red;
	}
</style>

<div class="row">
	<div class="col-md-12">
		<table border="1" width="700" height="500" align="Center">
			<tr><!-- row1 -->
				<td colspan="6" align="center">6</td>
				<td rowspan="3" align="center">3</td>
			</tr>
			<tr><!-- row2 -->
				<td rowspan="2" colspan="2"  align="center">4</td>
				<td rowspan="5"  align="center">5</td>
				<td colspan="3" align="center">3</td>
			</tr>
			<tr><!-- row3 -->
				<td rowspan="1" align="center">1</td>
				<td rowspan="1" align="center">1</td>
				<td rowspan="1" align="center">1</td>
			</tr>
			<tr><!-- row4 -->
				<td rowspan="3" align="center">3</td>
				<td rowspan="3" align="center">3</td>
				<td colspan="4" align="center">4</td>
			</tr>
			<tr><!-- row5 -->
				<td rowspan="2" align="center">2</td>
				<td rowspan="2" align="center">2</td>
				<td rowspan="2" align="center">2</td>
				<td rowspan="4" align="center">4</td>
			</tr>
			<tr><!-- row6 -->
				<!-- No Need -->
			</tr>
			<tr><!-- row7 -->
				<td colspan="3" align="center">3</td>
				<td rowspan="2" colspan="3" align="center">6</td>
			</tr>
			<tr><!-- row8 -->
				<td rowspan="3" align="center">3</td>
				<td rowspan="1" align="center">1</td>
				<td rowspan="1" align="center">1</td>
			</tr>
			<tr><!-- row9 -->
				<td colspan="4" align="center">4</td>
				<td colspan="1" align="center">1</td>
				<td colspan="1" align="center">1</td>
			</tr>
			<tr><!-- row10 -->
				<td colspan="6" align="center">6</td>
			</tr>
		</table>
	</div>
</div><br>

<!-- JavaScript Calculator -->
	<script type="text/javascript">
	$(document).ready(function() {
		var FirstNum=0;
		var SecondNum=0;
		var result;
		/*
		var number;
		$('#btn1').on('click', function(){
			$('#display1').empty();
			$('#display1').append(
				'<table  border="1">'+
				'<tr>'+
				'<td> '+ number +' </td>'+
				'</tr>'+
				'</table>'
				);
			number++;
			$('#display1').show();
			$('#content2').hide();
		});
		*/

		//เลขตัวที่ 1
		$('#input1').on('keyup', function(){
			$('#content1').empty();
			$('#content1').append($(this).val());
			//result = $(this).val();
		});

		//เลขตัวที่ 2
		$('#input2').on('keyup', function(){
			$('#content2').empty();
			$('#content2').append($(this).val());
			//result = $(this).val();
		});

		//คำนวณผล +บวก+
		$('#btnCalAdd').on('click', function(){
			$('#display1').empty();
			//ใช้ parseInt ในการคำนวณเลข นอก append
			result = parseInt($('#input1').val()) + parseInt($('#input2').val());
			$('#display1').append(
				'<table  border="1">'+
				'<tr>'+
				'<td> '+ result +' </td>'+
				'</tr>'+
				'</table>'
			);
		});

		//คำนวณผล -ลบ-
		$('#btnCalSubt').on('click', function(){
			$('#display2').empty();
			result = parseInt($('#input1').val()) - parseInt($('#input2').val());
			$('#display2').append(
				'<table  border="1">'+
				'<tr>'+
				'<td> '+ result +' </td>'+
				'</tr>'+
				'</table>'
			);
		});

		//คำนวณผล *คูณ*
		$('#btnCalMult').on('click', function(){
			$('#display3').empty();
			result = parseInt($('#input1').val()) * parseInt($('#input2').val());
			$('#display3').append(
				'<table  border="1">'+
				'<tr>'+
				'<td> '+ result +' </td>'+
				'</tr>'+
				'</table>'
			);
		});

		//คำนวณผล /หาร/
		$('#btnCalDivi').on('click', function(){
			$('#display4').empty();
			result = parseInt($('#input1').val()) / parseInt($('#input2').val());
			$('#display4').append(
				'<table  border="1">'+
				'<tr>'+
				'<td> '+ result +' </td>'+
				'</tr>'+
				'</table>'
			);
		});


	});

	</script>
<!-- End of JavaScript Calculator -->
<!-- Calculator -->
<div class="row" >
		<div class="col-md-2">
			<!--
			<button id='btn1' type="button" name="button">click me!</button>
			-->
			<input id='input1' type="number" name="" value="">
			<div id='content1' style="background-color:lightgray;"></div>
		</div>

		<div class="col-md-2">
			<input id='input2' type="number" name="" value="">
			<div id='content2' style="background-color:pink"></div>
		</div>

		<div class="col-md-2">
			<button id='btnCalAdd' type="button" name="button"> + </button>
			<div id='display1' style="background-color:#F3F3F3"></div>
			<br>

			<button id='btnCalSubt' type="button" name="button"> - </button>
			<div id='display2' style="background-color:#F3F3F3"></div>
			<br>

			<button id='btnCalMult' type="button" name="button"> * </button>
			<div id='display3' style="background-color:#F3F3F3"></div>
			<br>

			<button id='btnCalDivi' type="button" name="button"> / </button>
			<div id='display4' style="background-color:#F3F3F3"></div>
			<br>

		</div>
</div>
<!-- End of Calculator -->

<table border="1" width="400" align="Center">
	<?php foreach ($rs_all_person_data->result() as $key => $value): ?>
		<tr>
			<td><?php echo $value->ps_name; ?></td>
			<td><?php echo $value->ss_year; ?></td>
		</tr>
	<?php endforeach; ?>
</table>
