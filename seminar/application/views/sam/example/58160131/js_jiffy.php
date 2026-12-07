 
 <script type="text/javascript">
  // เขียน Code js ในนี้เท่านั้น
  // สร้าง function ในนี้แล้ว
  // เมื่อกดปุ่มตกลงจะทำการเด้ง alert box ข้อความ
  // ชื่อจริง นามสกุล
    //โจทย์นุ้งพรินซ์
	function myFunction(){
		var name = document.getElementsByName('firstname')[0].value;
		var lname = document.getElementById('lastname').value;
		alert(name + " " + lname);
	}

	/*function oneFunction(){
		var run_num = document.getElementById("input_num").value;
		for (x=0;x<=run_num;x++) {
			for (y=1;y<=run_num;y++) {
				if(x<y){
					document.write("p");
				}else{
					document.write("*");
				}
			}
			document.write("<br>");
		}
    }*/

</script>

<input type="text" name="firstname" value=" " > <br>
<input type="text" name="lastname" value=" " id="lastname" > <br>

<input onclick="myFunction()" type="submit" name=" " value="ตกลง">

<!--<br>
<br>
------------- 1 --------------<br>
<input type="number" name="" id="input_num">
<input type="submit" onclick="oneFunction()" value="รับค่า">-->





