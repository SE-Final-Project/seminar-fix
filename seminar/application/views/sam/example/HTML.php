<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style>
		.name{
			color: blue;
			font-style:italic;
		}
		.border{
			border: 3px solid red;

		}
		#team{
			text-align: center;
		}

		td {
		    transition: border 0.1s;
		}

		td:hover {
		    border: solid red;
		}
	</style>
</head>
<body>
<div class="panel">
	<div class="row">
			<table bordercolor="black" width="50%" border="2" align="center">
	
					<tr>
						<td rowspan="2" align="center" valign="top" &nbsp;>ลำดับ</td>
						<td rowspan="2" valign="top" align="right" class="name" &nbsp;>ชื่อ</td>
						<td colspan="2" align="center">ผลสอบ</td>
					</tr>
					<tr>
						<td align="center" width="10%">ผ่าน</td>
						<td align="center" width="10%">ไม่ผ่าน</td>
					</tr>

				<tbody>
					<tr>
						<td colspan="4" id="team"><b>Team</b></td>
					</tr>
					<tr>
						<td align="center" width="10%">&nbsp;</td>
						<td align="center" width="10%">&nbsp;</td>
						<td align="center" width="10%" style="border-top-color:green" class="border">&nbsp;</td>
						<td align="center" width="10%" style="border-top-color:green" class="border">&nbsp;</td>
					</tr>
					<tr>
						<td colspan="2">&nbsp;</td>
						<td colspan="2">&nbsp;</td>
					</tr>
				</tbody>
			</table>
	</div>
</div>
<div class="panel">
	<div class="row">
		<table bordercolor="black" width="50%" border="2" align="center">
			<tr>
				<td colspan="6" align="center">6</td>
				<td rowspan="3" align="center">3</td>
			</tr>
			<tr>
				<td rowspan="2" colspan="2" align="center" valign="bottom">4</td>
				<td rowspan="5" align="center">5</td>
				<td colspan="3" align="center">3</td>
			</tr>
			<tr>
				<td align="center">1</td>
				<td align="center">1</td>
				<td align="center">1</td>
			</tr>
			<tr>
				<td align="center" rowspan="3">3</td>
				<td align="center" rowspan="3">3</td>
				<td colspan="4" align="center">4</td>
			</tr>
			<tr>
				<td rowspan="2" align="center">2</td>
				<td rowspan="2" align="center">2</td>
				<td rowspan="2" align="center">2</td>
				<td rowspan="4" align="center">4</td>
			</tr>
			<tr>
				
			</tr>
			<tr>
				<td colspan="3" align="center">3</td>
				<td colspan="3" rowspan="2" align="center">6</td>
			</tr>
			<tr>
				<td rowspan="3" align="center">3</td>
				<td align="center">1</td>
				<td align="center">1</td>
			</tr>
			<tr>
				<td colspan="4" align="center">4</td>
				<td align="center">1</td>
				<td align="center">1</td>
			</tr>
			<tr>
				<td colspan="6" align="center">6</td>
			</tr>
		</table>
	</div>
</div>
</body>
</html>