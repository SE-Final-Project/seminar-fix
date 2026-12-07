<!DOCTYPE html>
<html>
<head>
	<title>รายละเอียดโปเกมอน</title>
</head>
<body>
<form action="/action_page.php" method="get">
	<div class="panel">

		<div class="row">
			<center>
				<table bordercolor="black" style="width:50%" border="2">
					<tbody>
						<tr>
							<td>ชื่อ:</td>
							<td>
								<input type="text" name="name">
							</td>
						</tr>
						<tr>
							<td>อายุ:</td>
							<td>
								<input type="number" name="name">
							</td>
						</tr>
						<tr>
							<td>เพศ:</td>
							<td>
								 <input type="radio" name="gender" value="male" > ผู้
								  <input type="radio" name="gender" value="female" checked> เมีย
							</td>
						</tr>
						<tr>
							<td>ไฟล์ที่เกี่ยวข้อง:</td>
							<td>
								<input type="file" id="myFile">
							</td>
						</tr>
							<td>ประเภท:</td>
							<td>
								<select>
									<option>กรุณาเลือก</option>
									<option selected>ทนไฟ</option>
									<option>กันเวท</option>
								</select>
							</td>
						</tr>
						<tr>
							<td colspan="2">
								<button  class="pull-right ">บันทึก</button>
								<button type="reset"  class="pull-right ">ยกเลิก</button>
							</td>
						</tr>
					</tbody>
				</table>
			</center>
		</div>
	</div>
</form>

<!-- ข้อที่ 2 -->
<div class="panel">

	<div class="row">
		<div class="col-md-12">
			<form action="http://google.com">
			    <button href="http://www.google.co.th" type="submit" value="Go to Google">ไปกูเกิ้ล</button>
			    <a href="https://cdn.pixabay.com/photo/2016/10/05/13/12/icewolf-as-canvas-1716638_960_720.jpg" target="_blank">
			    	<img class="pull-right" src="https://cdn.pixabay.com/photo/2016/10/05/13/12/icewolf-as-canvas-1716638_960_720.jpg" alt="HTML5 Icon" >
			    </a>
			</form>
		</div>

	</div>
</div>

<!-- ขอที่ 3 --> 
<div class="panel">
	<form action="/action_page.php">
		<div class="row">
			<div class="col-md-12">
			<h2>Move</h2>
				<ol>
					<li><input type="text" name="name[0]"></li>
					<li><input type="text" name="name[1]"></li>
					<li><input type="text" name="name[2]"></li>
				</ol>
				<input type="text" name="id" value="7" hidden>
			</div>
			<div class="col-md-12">
				<button type="submit" value="Submit">ไปต่อ</button>
			</div>
		</div>
	</form>
</div>

<!-- ขอที่ 4 --> 
<div class="panel">

	<div class="row">
		<center>
			<table border="2" bordercolor="black">
				<thead>
					<tr>
						<th rowspan="2"><b><center>ลำดับ</center></b></th>
						<th colspan="2"><b><center>จำนวน</center></b></th>
					</tr>
					<tr>
						<th><b><center>2015</center></b></th>
						<th><b><center>2016</center></b></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><center>1</center></td>
						<td><b><i>321</i></b></td>
						<td>122</td>
					</tr>
					<tr>
						<td><center>2</center></td>
						<td><b>11</b></td>
						<td>5</td>
					</tr>
					<tr>
						<td><center>3</center></td>
						<td><u>2</u></td>
						<td><b><i>444</i></b></td>
					</tr>
					<tr>
						<td><center>4</center></td>
						<td>11</td>
						<td><b>15</b></td>
					</tr>
					<tr>
						<td><center>5</center></td>
						<td><b>7</b></td>
						<td>4</td>
					</tr>
					<tr>
						<td><center>6</center></td>
						<td><b>144</b></td>
						<td>6</td>
					</tr>
					<tr>
						<td><center>7</center></td>
						<td><b>57</b></td>
						<td><u>3</u></td>
					</tr>
					<tr>
						<td><center>8</center></td>
						<td><b>54</b></td>
						<td>4</td>
					</tr>
					<tr>
						<td>รวม</td>
						<td colspan="2"><center>1210</center></td>
					</tr>
				</tbody>
			</table>
		</center>
	</div>
	<br>	
</div>

<!-- ขอที่ 5 --> 
<div class="panel">

	<div class="row">
		<div class="col-md-12">
		<h2>Casey</h2>
		<h2>Move</h2>
				<ul>
				  <li>Toxic</li>
				  <li>Facade</li>
				  <li>Thief</li>
				  <li>Trick Room</li>
				</ul>  
		<h2>Pippi</h2>
		<h2>Move</h2>
				<ul>
				  <li>Encore</li>
				  <li>Metronome</li>
				  <li>Gravity</li>
				  <li>Sleep Talk</li>
				</ul>  
		</div>
	</div>
</div>

<!-- ขอที่6 --> 
<div class="panel">

	<div class="row">
		<div class="col-md-5">
			<table border="1" bordercolor="black">
				<tr>
					<td>
						<table>
							<tr>
								<td>S</td>
								<td>M</td>
							</tr>
						</table>
					</td>
					<td rowspan="2" valign="bottom">B</td>
					<td rowspan="3" valign="bottom">
						<table border="1" bordercolor="black">
							<tr>
								<td>T</td>
							</tr>
							<tr>
								<td>H</td>
							</tr>
						</table>
					</td>
					<td>X</td>
					<td rowspan="4" valign="top">
						<table border="1" bordercolor="black">
							<tr>
								<td>P</td>
							</tr>
							<tr>
								<td>O</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td><center>C</center></td>
					<td rowspan="2">J</td>
				</tr>
				<tr>
					<td colspan="2" align="right">F</td>
				</tr>
				<tr>
					<td colspan="4">
						<center>
							<table border="1" bordercolor="black">
								<tr>
									<td>I</td>
									<td>U</td>
									<td>M</td>
									<td>O</td>
								</tr>
							</table>
						</center>
					</td>
				</tr>
			</table>
		</div>
	</div>
</div>
<form action="/action_page.php" method="get">
	<div class="panel">
		<div class="row">
			<div class="col-md-12">
				<table border="2" bordercolor="black" style="width:50%">
					<tr>
						<td>Name: </td>
						<td>
							<input type="text" name="name1" value="แมวส้ม" disabled>
						</td>
					</tr>
					<tr>
						<td>Weight: </td>
						<td>
							<input type="number" name="Weight" step="10">
						</td>
					</tr>
					<tr>
						<td>Height</td>
						<td>
							<input type="number" name="height" step="10">
						</td>
					</tr>
					<tr>
						<td>Sex: </td>
						<td>
							Female<input type="radio" name="female"> Male<input type="radio" name="male">
						</td>
					</tr>
					<tr>
						<td>Location: </td>
						<td>
							<input type="checkbox" name="Prontera">Prontera <br>
							<input type="checkbox" name="Payon">Payon <br>
							<input type="checkbox" name="Geffen">Geffen <br>
						</td>
					</tr>
					<tr>
						<td>Type: </td>
						<td>
							<select>
								<option selected>--Select--</option>
								<option>Bug</option>
								<option>Dark</option>
								<option>Dragon</option>
								<option>Fire</option>
								<option>Water</option>
								<option>Green</option>
							</select>
						</td>
					</tr>
					<tr>
						<td colspan="2">
							<center>
								<button type="reset" value="Reset">Reset</button>
								<button>Save</button>
							</center>
						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
</form>

<div class="panel">
	<div class="row">
		<div class="col-md-12">
			<center>
				<table border="2" bordercolor="black">
					<tr>
						<td>
						    <img src="https://img.pokemondb.net/artwork/squirtle.jpg" alt="HTML5 Icon" style="width:100px;height:100px;">
						</td>
						<td>
						    <img src="https://img.pokemondb.net/artwork/wartortle.jpg" alt="HTML5 Icon" style="width:100px;height:100px;">
						</td>
						<td>
						    <img src="https://img.pokemondb.net/artwork/blastoise.jpg" alt="HTML5 Icon" style="width:100px;height:100px;" >
						</td>
					</tr>
					<tr>
						<td>
							<p><a href="https://pokemondb.net/pokedex/squirtle" target="_blank"><center><u>Squirtle</u></center></a></p>
						</td>
						<td>
							<p><a href="https://pokemondb.net/pokedex/wartortle" target="_blank"><center><u>Wartortle</u></center></a></p>
						</td>
						<td>
							<p><a href="https://pokemondb.net/pokedex/blastoise" target="_blank"><center><u>Blastoise</u></center></a></p>
						</td>
					</tr>
					<tr>
						<td><center><i>1'8" (0.51m)</i></center></td>
						<td><center><i>3'3" (0.99m)</i></center></td>
						<td><center><i>5'3" (1.60m)</i></center></td>
					</tr>
					<tr>
						<td><center><u>19.8 lbs (9.0 kg)</u></center></td>
						<td><center><u>49.6 lbs (22.5 kg)</u></center></td>
						<td><center><u>188.5 lbs (85.5 kg)</u></center></td>
					</tr>
					<tr>
						<td><center><font color="red">Male</font></center></td>
						<td><center><font color="red">Female</font></center></td>
						<td><center><font color="red">Female</font></center></td>
					</tr>
				</table>
			</center>
		</div>
	</div>
</div>

</body>
</html>
<!--ข้อที่1-->

