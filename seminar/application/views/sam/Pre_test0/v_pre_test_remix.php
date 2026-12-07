<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>js_test</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script>

    </script>
    <script>
      $(document).ready(function(){
        $("#num2").on("keyup",function(){
          var val = $('#num2').val(); // ' ' , " " มีผล
          $("#onnum2").html(val);
        }); // on...keyup
      });//ready
    </script>
    <!-- ///////////////^^ พิมเลขตาม 1 2 ^^/////////////// -->
    <script>
      $(document).ready(function(){
        $("#plus").on("mouseover",function(){
          var val = $('#plus').val(); // ' ' , " " มีผล
          $("#mouse_on").html(val);
        }); // on...keyup
      });//ready
      $(document).ready(function(){
        $("#sub").on("mouseover",function(){
          var val = $('#sub').val(); // ' ' , " " มีผล
          $("#mouse_on").html(val);
        }); // on...keyup
      });//ready
      $(document).ready(function(){
        $("#muil").on("mouseover",function(){
          var val = $('#muil').val(); // ' ' , " " มีผล
          $("#mouse_on").html(val);
        }); // on...keyup
      });//ready
    </script>
    <script>
      function pluss(){
        // var val = $('#plus').val();
        // $("#mouse_on").html(val);
        var num1 = parseFloat(document.getElementById('num1').value);
        var num2 = parseFloat(document.getElementById('num2').value);
        var sum = num1+num2;
        $("#sum1").html(sum);
      }
      function subb(){
        // var val = $('#sub').val();
        // $("#mouse_on").html(val);
        var num1 = parseFloat(document.getElementById('num1').value);
        var num2 = parseFloat(document.getElementById('num2').value);
        var sum = num1-num2;
        $("#sum2").html(sum);
      }
      function muill(){
        // var val = $('#muil').val();
        // $("#mouse_on").html(val);
        var num1 = parseFloat(document.getElementById('num1').value);
        var num2 = parseFloat(document.getElementById('num2').value);
        var sum = num1*num2;
        $("#sum3").html(sum);
      }
    </script>
    <!-- clack -->

  </head>

  <body>
    <form class="" action="index.html" method="post">
      เลข1<input type="text" name="" id="num1"></input>
      <br>
      เลข2<input type="text" name="" id="num2"></input>
      <input type="reset" name="" value="reset">
    </form>

    <table border="1">
      <tbody>
        <tr>
          <td><div id="onnum1"></div></td>
          <td><div id="mouse_on"></div></td>
          <td><div id="onnum2"></div></td>
        </tr>
        <tr >
          <td><input onclick="pluss()" type="button" name="" value="+" id="plus"></td>
          <td><input onclick="subb()" type="button" name="" value="-" id="sub"></td>
          <td><input onclick="muill()" type="button" name="" value="*" id="muil"></td>
        </tr>
        <tr>
          <td><div id="sum1"></div></td>
          <td><div id="sum2"></td>
          <td><div id="sum3"></td>
        </tr>
      </tbody>
    </table>
  </body>
</html>


<br>
<br>
<br>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>js_test2</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script>
    $(document).ready(function(){
      $("#onon").on("click",function(){
        //var val = $('#tel').val(); // ' ' , " " มีผล
        var val1 = document.getElementById('tel').value;
        var val2 = document.getElementById('see').value;
        document.getElementById(val1).style.background = val2;
      }); // on...keyup
    });//ready
    </script>
  </head>

  <body>
    แถว: <input type="text" name="" value="" id="tel">
    สี:<input type="text" name="" value="" id="see">
    <input type="button" name="" value="ตกลง" id="onon">
    <table border="1">
      <tr id="r1">
        <td>r1</td>
        <td>โก</td>
      </tr>
      <tr id="r2">
        <td>r2</td>
        <td>เมน</td>
      </tr>
      <tr id="r3">
        <td>r3</td>
        <td>เนะ</td>
      </tr>
    </table>
  </body>
</html>



<br>
<br>
<br>

<html>

<html>
<head>
 <title>Test_java</title>

<!-- อย่าลืมแก้ไขพาร์ทเรียก avenxo นะจร๊ -->
<script type="text/javascript">
function Save() {
  // แก้ไขในส่วนนี้ในกรณีที่เลือกใช้ javascript
}

$(document).ready(function(){
  $("#Button_save").on("click", function() {
// แก้ไขในส่วนนี้ในกรณีที่เลือกใช้ Jquery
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
    <div id="demo">
    </div>
    ค่า BMI = <input type="button" name="" value="" id="Bm">

  </div>
</div>
</div>

</body>



</html>
