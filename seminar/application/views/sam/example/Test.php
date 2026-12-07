<!--
<style>
.btn.ope{
	background-color:red;
}
</style>
<select id="sel1">
	<option value="1">1</option>
	<option value="2">2</option>
</select>
<select id="sel2">
	<option>123123123123123123</option>
</select>
<textarea id="txt"></textarea>
<textarea id="txt2"></textarea>

<div class="tempest">
<button class="btn ope">click</button>
</div>
<button id='jj' >click2</button>
<ul id="list">
</ul>

<script type="text/javascript">
	$(document).ready(function(){
		$('#sel1').on('change',function(){
			// $('.tempest').attr('style','border:1px solid black');
			if($(this).val()==1){
				$('#sel2').hide();
			}else{
				$('#sel2').show();
			}
		});
		$('#txt').on('keyup',function(){
			$('#txt2').val($(this).val());
		});
		$('.tempest > .btn.ope').on('click',function(){
			var menuId = $( "ul.nav" ).first().attr( "id" );
			var request = $.ajax({
			  url: "<?php //echo base_url().'index.php/sam/Group/test_ajax';?>",
			  method: "POST",
			  data: { id : 'zxczxcxzc', param2:'zxczxczxc' },
			  dataType: "html"
			});
			 
			request.done(function( msg ) {
			  $('#list').append('<li>'+msg+'</li>');
			  
			});
			 
			request.fail(function( jqXHR, textStatus ) {
			  alert( "Request failed: " + textStatus );
			});
		});
		
	});
</script>
-->

 1. 
	<table border="2">
		<tr>
			<th>ชื่อ : </th>
			<td><input type="text" name="name"></td>
		</tr>
		<tr>
			<th>อายุ : </th>
			<td><input type="number" name="age"></td>
		</tr>
		<tr>
			<th>เพศ : </th>
			<td><input type="radio" name="gender" value="male">ผู้ชาย
				<input type="radio" name="gender" value="female" checked="">ผู้หญิง </td>
		</tr><tr>
			<th>ไฟล์ที่เกี่ยวข้อง : </th>
			<td><input type="file" name="uplode"></td>
		</tr>
		<tr>
			<th>ประเภท : </th>
			<td><select name="value"> 
					<option value="">กรุณาเลือก</option>
					<option value="">ทนไฟ</option>
					<option value="">กันเวท</option>
					</select> </td>
		</tr>

		<tr align="right">
			
			<td colspan="2"><button type="button">ยกเลิก</button>
				<button type="button">ตกลง</button></td>
		</tr>

	</table>
	<br>


	<br>	<br>	<br>
<a href="https://www.google.co.th/"><input type="button" value="ไปกูเกิ้ล">
<div align="right">
	<a href="http://staytalk.com/wp-content/uploads/2015/07/Minion-มินเนี่ยน-3.jpg?2aca1e"  >
	<img src="http://staytalk.com/wp-content/uploads/2015/07/Minion-มินเนี่ยน-3.jpg?2aca1e"></a>
 </div>
 

 <!-- 3. -->








<table border="2">
	<tr>
		<th rowspan="2">ลำดับ</th>
		<th colspan="2">จำนวน</th>
	</tr>
	<tr>
		<td><b>2015</b></td>
		<td><b>2016</b></td>
	</tr>
	<tr>
		<th>1</th>
		<td><b><i>321</i></b></td>
		<td>122</td>
	</tr>
	<tr>
		<th>2</th>
		<td><b>11</b></td>
		<td>5</td>
	</tr>
	<tr>
		<th>3</th>
		<td><ins>2</ins></td>
		<td><b><i>444</i></b></td>
	</tr>
</table>
	<br>	<br>	<br>	<br>



<h2>Casey <br> Move</h2>

	<ul>
		<li> Toxic</li>
		<li> Facade</li>
		<li> Thief</li>
	</ul>
 
 	<br>	<br>	<br>


 
<table border="2">
	<tr>
		<th> 
			<table border="2">
			<th>S</th>
			<th>M</th>
			</table>
		</th>

		<td rowspan="3">B</td>
		<td rowspan="2"> 
			<table border="2">
				<td>T</td>
			</table>
		</td>

	</tr>
	<tr>
		<th colspan="4">C</th>
		<td rowspan="5"> 
			<table border="2">
			<td>H</td>
			</table>
		</td>
	</tr>
	
</table>



tutor
<style >
	.my-tr{
		background-color: red;
	}
	tr:not(my-tr2)
	#my-td{
		font-size: 150%;
	}
	.p{
		text-align: center;
	}
	.c {
		color: blue;
    font-style: italic;
}

</style>

<table width="50%" border="2">
		<tr>
			<td align="center" rowspan="2">ลำดับ</td>
			<td class="c" align="right" rowspan="2">ชื่อ</td>
			<td align="center" colspan="2">ผลสอบ</td>
		</tr>
		<tr align="center">
			<td>ผ่าน</td>
			<td>ไม่ผ่าน</td>
		</tr>
		<tr class="p">
			<td colspan="4">Team</td>
		</tr>
		<tr>
			<td> .</td>
			<td> .</td>
			<td style="border-color: red;"> .</td>
			<td style="border-color: red;"> .</td>
		</tr>
		<tr>
			<td colspan="2">.</td>
			<td colspan="2">.</td>
		</tr>
	</table>

		<br>	<br>	<br>	<br>
		<!--
  
		SQL

	SELECT  ps_code,ps_name ,gp_master_name
	FROM  sms_person
	LEFT JOIN sms_group
	ON  ps_gp_id= gp_id 

	GROUP BY gp_master_name 
	ORDER BY ps_code ASC;

			เรียงตามพจนานุกรรม
	SELECT * FROM sms_group ORDER BY CONVERT (gp_master_name USING utf8)ASC
-->
	<br>	<br>	<br>	<br>	<br>

	<style media="screen">
			.t {
		   		border: solid 1px black;
		   		text-align: center;
		   		width: 35px;
		   		height: 20px;
		   transition: border 1s ,background-color 2s;
		}

		.t:hover {
		   border-color: red;
		   background-color: yellow;
		}
	</style>
	<table width="50%" border="2" align="center">
		<tr class="t">
			<td align="center" colspan="6">6</td>
			<td  align="center" rowspan="3" colspan="1">3</td>
		</tr>	<br>
		<tr class="t">
			<td align="center" colspan="2" rowspan="2">4</td>
			<td align="center" colspan="1" rowspan="5">5</td>
			<td align="center" colspan="3">3</td>
			
		</tr>
		<tr class="t">
			<td align="center" colspan="1">1</td>
			<td align="center" colspan="1">1</td>
			<td align="center" colspan="1">1</td>
		</tr>
		<tr class="t">
			<td align="center" rowspan="3" colspan="1">3</td>
			<td align="center" rowspan="3" colspan="1">3</td>
			<td align="center" colspan="4" rowspan="1">4</td>
		</tr>
		<tr class="t">
			<td align="center" rowspan="2" colspan="1">2</td>
			<td align="center" rowspan="2" colspan="1">2</td>
			<td align="center" rowspan="2" colspan="1">2</td>
			<td align="center" colspan="1" rowspan="4">4</td>
		</tr>
		<tr class="t">
			
		</tr>
		<tr class="t">
			<td align="center" colspan="3" rowspan="1">3</td>
			<td align="center" colspan="3" rowspan="2">6</td>
		</tr>
		<tr class="t">
			<td align="center" rowspan="3" colspan="1">3</td>
			<td align="center" colspan="1" rowspan="1">1</td>
			<td align="center" colspan="1" rowspan="1">1</td>
		</tr>
		<tr class="t">
			<td align="center" colspan="4" rowspan="1">4</td>
			<td align="center">1</td>
			<td align="center">1</td>
		</tr>
		<tr class="t">
			<td align="center" colspan="6" rowspan="1">6</td>
		</tr>
		<tr class="t">
			<td align="center" colspan="9" rowspan="1">กุ้ง จอย</td>
		</tr>
	</table>

	<br>	<br>	<br>	<br>
<!--
 prince

	   <input type="text" name="num" id="num1">
    <button onclick="myFunction()">Try it</button>


    <h2>My First Web Page</h2>
    <p>My First Paragraph.</p>
    <input id="id_input" value="Palapol">
    <p id="demo"></p>
    <p id="print"></p>
    <button onclick="btn()">คลิก</button>
    <br>
    <br>

-->
    <!-- โจทย์ปริ้น 
    <input type="text" name="firstname" value="" id=""> <br>
    <input type="text" name="lastname" value="" id="lastname" > <br>
    <input type="submit" onclick="FunctionSubmit()" name="" value="ตกลง">
-->




<!--
<script>
	function Func() {
		var F = document.getElementsByName("firstname")[0].value;
		var L = document.getElementById("lastname").value;
	}
	alert(F+" "+L);
</script>

<input type="text" name="firstname" value="" id=""> <br>
    <input type="text" name="lastname" value="" id="lastname" > <br>
    <input type="submit" onclick="Func()" name="" value="ตกลง">

-->


<!--
			java
    <script>

        function myFunction(){
            
            var run_num = document.getElementById("num1").value;
            for (i = 0; i <= run_num; i++) {

                for (j = 1; j <= run_num; j++) {
                    if (i < j) {
                        document.write("P");
                    } else {
                        document.write("*");
                    }
                }


                document.write("<br>");

            }
            
            //เว้นวรรคเฉยๆ
            document.write("<br><br><br>");
            //เว้นวรรคเฉยๆ
            
           
            for (y = run_num; y > -1; y-) {
                for (p = 0;p < y;p++)
                     {
                    document.write("+");
                }
                for (u = run_num; u > y; u-) {
                    
                    document.write("*");

                }
                
                document.write("<br>");
            }
        }


        var name = document.getElementById("id_input").value;
        document.getElementById("demo").innerHTML = "Palapol";

        function btn(){
            var txt = "click fn";
            document.getElementById("print").innerHTML = txt;
        }

  

    </script>
    <input type="text" name="num" id="num1">
    <button onclick="myFunction()">Try it</button>
   

    <script>

        function myFunction(){
            
            var run_num = document.getElementById("num1").value;
            for (i = 0; i <= run_num; i++) {

                for (j = 1; j <= run_num; j++) {
                    if (i < j) {
                        document.write("P");
                    } else {
                        document.write("*");
                    }
                }


                document.write("<br>");

            }
            
            //เว้นวรรคเฉยๆ
            document.write("<br><br><br>");
            //เว้นวรรคเฉยๆ
            
           
            for (y = run_num; y > -1; y-) {
                for (p = 0;p < y;p++)
                     {
                    document.write("+");
                }
                for (u = run_num; u > y; u-) {
                    
                    document.write("*");

                }
                
                document.write("<br>");
            }
        }


        var name = document.getElementById("id_input").value;
        document.getElementById("demo").innerHTML = "Palapol";

        function btn(){
            var txt = "click fn";
            document.getElementById("print").innerHTML = txt;
        }

  

    </script>
<br>
<br>
<br>
<body>
    <input type="text" name="num" id="num1">
    <button onclick="myFunction()">Try it</button>
   
</body> -->





<style>
.L {
     text-align: right;
     font-size: 22px;
}
.D{
	 text-align: center;
	  font-weight: bold;
}
.G{

}
</style>
<table border="2"; width="50%">
  <tr>
    <th>Name</th>
    <th>Date of birth</th>
    <th>Gender</th>
    <th>Level</th>
  </tr>
  <tr style="height: 99px;">
    <td>Obama</td>
    <td class="D">1980-08-09</td>
    <td style="color: blue;">M</td>
    <td class="L">99</td>
  </tr>
  <tr style="height:  80px;">
    <td>Harry Potter</td>
    <td class="D">1980-07-31</td>
    <td style="color: blue;">M</td>
    <td class="L">80</td>
  </tr>
  <tr style="height:  67px">
  	<td>Moon Light</td>
    <td class="D">2002-08-13</td>
    <td style="color: red;">F</td>
    <td class="L">67</td>
  </tr>
</table>

<br><br><br><br><br>




<style>
.b{
	border: solid 1px black;
		   		text-align: center;
		   		width: 35px;
		   		height: 20px;
		   transition: border 1s ,background-color 2s;
}
.b:hover{
	  background-color: green;
    color: white; 
}
.b2{
	border: solid 1px black;
		   		text-align: center;
		   		width: 35px;
		   		height: 20px;
		   transition: border 1s ,background-color 2s;
}
.b2:hover{
	  background-color:red ;
    color: white; 
}
.h{
	background-color: yellow;
	text-align: center;
}
</style>
<table border="2"; width="50%" align ="center">
  <tr class="h" >
    <th>ประเภท</th>
    <th>สีพื้นหลัง</th>
    <th>สีตัวอักษร</th>
  </tr>
  <tr class="b">
    <td>Grass</td>
    <td>สีเขียว</td>
    <td>ขาว</td>
  </tr>
  <tr class="b2">
    <td>Fire</td>
    <td>สีแดง</td>
    <td>ขาว</td>
  </tr>
  <tr>
  	<td>Electric</td>
    <td>สีเหลือง</td>
    <td>ดำ</td>
  </tr>
</table>
<br><br><br><br>


		HTML
		<form action="/action_page.php" method="get">
		<table border="2">
		<tr>
			<th>Name : </th>
			<td><input type="text" name="name"  disabled value="แมวส้ม"></td>
		</tr>
		<tr>
			<th>Weight : </th>
			<td><input type="text" name="weight"></td>
		</tr>
		<tr>
			<th>Height : </th>
			<td><input type="text" name="height"></td>
		</tr>
		<tr>
			<th>เพศ : </th>
			<td><input type="radio" name="gender" value="male">Female
				<input type="radio" name="gender" value="female">Male</td>
		</tr>
		<tr>
			<th>Descrition : </th>
			<td><textarea name="message"> </textarea></td>
		</tr>
		<tr>
			<th>Location : </th>
			<td><input type="checkbox" name="vehicle1" >Pronters<br>
 			 	<input type="checkbox" name="vehicle2" >Payon<br>
 			 	<input type="checkbox" name="vehicle3">Geffen
 			 </td>
		</tr>
			<tr>
			<th>Type : </th>
			<td><select name="select"> 
					<option value="">กรุณาเลือก</option>
					<option value="">ทนไฟ</option>
					<option value="">กันเวท</option>
					</select> </td>
		</tr>
		<tr align="right">
			
			<td colspan="2"><button type="reset" value="Reset">Reset</button>
				<button type="button">save</button></td>
		</tr>

		</form>
	</table>
	<br><br><br>



<table border="2" width="50%">
	<tr>
		<td><img src="https://images-na.ssl-images-amazon.com/images/G/01/aplusautomation/vendorimages/65fa961e-8f22-4fe6-a420-3c3c26dd2953.jpg._CB289161999__SL300__.jpg"></td>
		<td><img src="https://images-na.ssl-images-amazon.com/images/G/01/aplusautomation/vendorimages/65fa961e-8f22-4fe6-a420-3c3c26dd2953.jpg._CB289161999__SL300__.jpg"></td>
		<td><img src="https://images-na.ssl-images-amazon.com/images/G/01/aplusautomation/vendorimages/65fa961e-8f22-4fe6-a420-3c3c26dd2953.jpg._CB289161999__SL300__.jpg"></td>
	</tr>
	<tr>
		<td><a href="https://images-na.ssl-images-amazon.com/images/G/01/aplusautomation/vendorimages/65fa961e-8f22-4fe6-a420-3c3c26dd2953.jpg._CB289161999__SL300__.jpg">minion</a></td>
		<td><a href="https://images-na.ssl-images-amazon.com/images/G/01/aplusautomation/vendorimages/65fa961e-8f22-4fe6-a420-3c3c26dd2953.jpg._CB289161999__SL300__.jpg">minion</a></td>
		<td><a href="https://images-na.ssl-images-amazon.com/images/G/01/aplusautomation/vendorimages/65fa961e-8f22-4fe6-a420-3c3c26dd2953.jpg._CB289161999__SL300__.jpg">minion</a></td>
	</tr>
	<tr>
		
	</tr>
	<tr>
		
	</tr>
	<tr>
		
	</tr>
</table>