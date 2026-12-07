<!DOCTYPE html>
<html>
<head>
	<title> ทดสอบ CSS </title>
</head>
<body>

-------- 1 --------- <br>
<style>

	#columLevel{
		text-align: right;
		font-size: 22px;
	}
	#columDOB{
		text-align: center;
		font-weight: bold;
	}


	.G:hover {
	    background-color: green;
	    color: white;
	}
	.F:hover {
	    background-color: red;
	    color: white;
	}
	.E:hover {
	    background-color: yellow;
	    color: black;
	}
	.W:hover {
	    background-color: blue;
	    color: white;
	}
	.N:hover {
	    background-color: pink;
	    color: white;
	}
	.D:hover {
	    background-color: black;
	    color: white;
	}	



	div.I {
		position: absolute;
		background-color: red;
	    top: 50px;
	    left: 50px;
	    width: 10px;
	    height: 10px;
	    margin-top:0mm;
		margin-left:0mm;
	}
	div.BHO {
		position: absolute;
		top: 50px;
	    left: 50px;
	    margin-top: 40.783137mm;
	    margin-left: -73.965868mm;
	    background-color: orange;
	    color: black;
	}
	div.NC {
	    margin-top: 100px;
	    margin-bottom: 100px;
	    margin-right: 150px;
	    margin-left: 80px;
	    background-color: blue;
	    color: yellow;
	}
	div.HS {
	    margin-top: 100px;
	    margin-bottom: 100px;
	    margin-right: 150px;
	    margin-left: 80px;
	    background-color: gray;
	    color: yellow;
	}
	div.TAC {
	    margin-top: 100px;
	    margin-bottom: 100px;
	    margin-right: 150px;
	    margin-left: 80px;
	    background-color: green;
	    color: yellow;
	}
	#gym{
		width:55mm;
	}

</style>

<table width="50%" border="1" cellspacing="0">
	<thead>
		<tr>
			<td align="center"> Name </td>
			<td align="center"> Date of birth </td>
			<td align="center"> Gender </td>
			<td align="center"> Level </td>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td style="height: 99px; color: blue"> Obama </td>
			<td style="height: 99px; color: blue" id="columDOB"> 1961-08-09 </td>
			<td style="height: 99px; color: blue"> M </td>
			<td style="height: 99px; color: blue" id="columLevel"> 99 </td>
		</tr>
		<tr>
			<td style="height: 80px; color: blue"> Harry Potter </td>
			<td style="height: 80px; color: blue" id="columDOB"> 1980-07-31 </td>
			<td style="height: 80px; color: blue"> M </td>
			<td style="height: 80px; color: blue" id="columLevel"> 80 </td>
		</tr>
		<tr>
			<td style="height: 67px; color: red"> Moon Light </td>
			<td style="height: 67px; color: red" id="columDOB"> 2002-08-13 </td>
			<td style="height: 67px; color: red"> F </td>
			<td style="height: 67px; color: red" id="columLevel"> 67 </td>
		</tr>
		<tr>
			<td style="height: 100px; color: blue"> Chan-ocha </td>
			<td style="height: 100px; color: blue" id="columDOB"> 1954-03-21 </td>
			<td style="height: 100px; color: blue"> M </td>
			<td style="height: 100px; color: blue" id="columLevel"> 100 </td>
		</tr>
		<tr>
			<td style="height: 32px; color: blue"> Satoshi </td>
			<td style="height: 32px; color: blue" id="columDOB"> 2001-05-09 </td>
			<td style="height: 32px; color: blue"> M </td>
			<td style="height: 32px; color: blue" id="columLevel"> 32 </td>
		</tr>
		<tr>
			<td style="height: 100px; color: red"> Super Girl </td>
			<td style="height: 100px; color: red" id="columDOB"> 1963-04-17 </td>
			<td style="height: 100px; color: red"> F </td>
			<td style="height: 100px; color: red" id="columLevel"> 100 </td>
		</tr>
	</tbody>
</table>

<br>-------- 2 --------- <br>

<table width="50%" border="1" cellspacing="0">
	<thead>
		<tr>
			<td align="center"> ประเภท </td>
			<td align="center"> สีพื้นหลัง </td>
			<td align="center"> สีตัวอักษร </td>
		</tr>
	</thead>
	<tbody>
		<tr class="G">
		<td><a> Grass </a></td>
			<td> สีเขียว </td>
			<td> ขาว </td></a>
		</tr>
		<tr class="F">
			<td> Fire </td>
			<td> สีแดง </td>
			<td> ขาว </td>
		</tr>
		<tr class="E">
			<td> Electric </td>
			<td> สีเหลือง </td>
			<td> ดำ </td>
		</tr>
		<tr class="W">
			<td> Water </td>
			<td> สีน้ำเงิน </td>
			<td> ขาว </td>
		</tr>
		<tr class="N">
			<td> Normal </td>
			<td> สีชมพู </td>
			<td> ขาว </td>
		</tr>
		<tr class="D">
			<td> Dragon </td>
			<td> สีดำ </td>
			<td> ขาว </td>
		</tr>
	</tbody>
</table>

<br>-------- 3 --------- <br>
	<div class="col-md-12">
		<div class="I">
			<br>(0,0)
		</div>
		<div class="BHO" id="gym">
			Barack Hussein Obama II <br>
			(40.783137,-73.965868)
		</div>
		<div class="NC">
			Nijo Castle <br>
			(34.992678,135.759618)
		</div>
		<div class="HS">
			Hogwarts School <br>
			(51.506912,-0.12699)
		</div>
		<div class="TAC">
			Thai Army Club <br>
			(13.72521,100.499036)
		</div>
	</div>


	<table class="some_style">
<thead>
    <tr>
        <th>column one</th>
                    <th>column two</th>
                                <th>column three</th>
    </tr>
</thead>
<tbody>
    <tr>
        <td>data one</td>
                    <td>data two</td>
                                <td>data three</td>
    </tr>
</tbody>
</body>
</html> 