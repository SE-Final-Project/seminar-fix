<head>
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
            
           
            for (y = run_num; y > -1; y--) {
                for (p = 0;p < y;p++)
                     {
                    document.write("+");
                }
                for (u = run_num; u > y; u--) {
                    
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

        function FunctionSubmit(){
            var fname = document.getElementsByName("firstname")[0].value;
            var lname = document.getElementById("lastname").value;
            alert(fname+" "+lname);
        }

        // <!--ของอิหมวย-->
       

          function NAME(){
              var name = document.getElementById('name').value; // javascript
              var lname = document.getElementById('lname').value;
              var weight = document.getElementsByName('weight').value;

              
              if(name ==''|| lname == ''){
                alert("กรอกชื่อก่อนดิเห้ย!!");
                return false;
              }else {
                alert("ดีมาก เจ้ามนุษย์");
                return true;
              }
            }
    </script>
</head>
<body>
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

    <!-- โจทย์ปริ้น -->
    <input type="text" name="firstname" value="" id=""> <br>
    <input type="text" name="lastname" value="" id="lastname" > <br>
    <input type="submit" onclick="FunctionSubmit()" name="" value="ตกลง">

    <!--ของหมวย-->
    <br>
    <br>
    <form class="" action="#" method="post">
      ชื่อ : <input type="text" name="fname" value="" id="name"></input>
      นามสกุล : <input type="text" name="lname" value="" id="lname"></input>
      เพศ : <input type="radio" name="type" value="1">หญิง</input>
            <input type="radio" name="type" value="2">ชาย</input>
      ช่วงอายุ : <input type="checkbox" name="age" value="">
      น้ำหนัก : <input type="number" name="weight" value="" min="0" max="100">
      ส่วนสูง : <input type="password" name="height" value="">
      <select class="" name="">
        <option value="1">ครับ</option>
        <option value="2">ค่ะ</option>
      </select>
      <input type="submit" name="" value="บันทึก" onclick="return NAME()">
      <input type="reset" name="" value="reset">
    </form>

    <div id="nameline">
    </div>


</body>

<br>
<br>
<html>
<head>
 <title>Test_java2</title>
 <script>
 $(document).ready(function(){
// แก้ไขได้เฉพาะส่วนที่เป็นสคริป
    $("#butt").on("click",function(){
    var val1 = document.getElementById('te01').value;
    var val2 = document.getElementById('te02').value;
    document.getElementById("te1").value = val1;
    document.getElementById("te2").value = val2;
    
    }); // on...keyup
 });


</script>


</head>
<!-- ในส่วนของ body ไม่สามารถแก้ไขได้ -->
<body>
  <br>
  <div class="col-md-12">
        <div class="panel">
        <div class="panel-heading">
          กรอกข้อมูล
        </div>
            <div class="panel-body">
            เลข 1 <input type="text" name="" value="" id = "te01">
            เลข 2 <input type="text" name="" value="" id = "te02">
            <input type="button" value="เพิ่มค่า" id = "butt">
            <br>
            <br>
            เลข 1 <input type="text" name="" value="" id = "te1">
            เลข 2 <input type="text" name="" value="" id = "te2">
            </div>
        </div>
    </div>


</body>



</html>
<br>
<br>
<html>

<html>
<head>
 <title>Test_java</title>

<!-- อย่าลืมแก้ไขพาร์ทเรียก avenxo นะจร๊ -->
<script type="text/javascript">
// function Save() {
//   // แก้ไขในส่วนนี้ในกรณีที่เลือกใช้ javascript
//       var t1 = document.getElementById('t').value; 
//       var fname = document.getElementById('name2').value;
//       var lname = document.getElementById('Lname').value;
//       var age1 = document.getElementsByName('age').value;
//       var num1 = document.getElementById('Num').value;
//       var Hig1 = document.getElementById('Hig').value;
//       var sum1 = "adsasdasd";
//       document.getElementById('demo').value = Hig1;
//       var sum = num1 / ((Hig1/100)*(Hig1/100));
//        parseFloat(document.getElementById('Bm').value = sum.toFixed(1));
// }

$(document).ready(function(){
  $("#Button_save").on("click", function() {
// แก้ไขในส่วนนี้ในกรณีที่เลือกใช้ Jquery
    var age = document.querySelector('input[name="age"]:checked').value;
    var gen = document.querySelector('input[name="gender"]:checked').value;
    var name =  [$('#t').val(),
                  $('#name2').val(),
                  $('#Lname').val(),
                  gen,
                  age,
                  $('#Num').val(),
                  $('#Hig').val()]
    document.getElementById("demo1").innerHTML = name.toString();
    var num = parseFloat(document.getElementById('Num').value);
    var hig = parseFloat(document.getElementById('Hig').value);
    var val = num / ((hig/100) * (hig/100));
     $("#Bm").val(val);
});
});


</script>


</head>
<!-- ห้ามแก้ไขในส่วนของ body -->
<body>
  <br>
  <div class="col-md-12">
  <div class="panel">
    <div class="panel-heading">
      กรอกข้อมูล
    </div>
      <div class="panel-body">
  <form class="" action="#" method="post">
    <div class="col-md-1">
      คำนำหน้า <br>
    <select class="t" name="t" id = "t">
      <option value="">เลือก</option>
      <option value="นาย">นาย</option>
      <option value="นาง">นาง</option>
      <option value="นางสาว">นางสาว</option>
    </select>
  </div>
    <div class="col-md-2">
  ชื่อ <br>
  <input type="text" name="nameaa" value="" id= "name2">
  </div>
  <div class="col-md-2">
  นามสกุล <br>
  <input type="textarea" name="" value="" id= "Lname">
  </div>
  <div class="col-md-1">
  เพศ<br>
  <input type="radio" name="gender" value="Male"> ชาย <br>
  <input type="radio" name="gender" value="Female"> หญิง
</div>
<div class="col-md-2">
  ช่วงอาย <br>ุ
  <input type="checkbox" name="age" value="baby">  ทารก
  <input type="checkbox" name="age" value="teen">  วัยรุ่น
  <input type="checkbox" name="age" value="old">  ชรา
</div>
<div class="col-md-2">
  น้ำหนัก<br>
  <input type="number" name="Num" id = "Num" >
</div>
<div class="col-md-2">
  ส่วนสูง <br>
  <input type="number" name="Hig" id="Hig" >
</div>

<div class="row pull-right ">
<br>
  <input type="button" value="บันทึก" id="Button_save" onclick="Save()">
<input type="reset">
</div>
</form>

</div>
</div>
</div>


<div class="col-md-12">
<div class="panel">
  <div class="panel-heading">
   แสดงผล
  </div>
    <div class="panel-body">
    <p id="demo1">
    </p>
    ค่า BMI = <input type="button" name="" value="" id="Bm">

  </div>
</div>
</div>

</body>



</html>

