<!DOCTYPE html>
<html>
  <head>
    <script type="text/javascript">

    function input1() {
      var i;
      i = document.getElementById('in1').value;
      document.getElementById('out1').value = i;


    }

    function sum() {
      document.getElementById('id').value
      document.getElementById('id').value

      document.get
    }

    function clickbutt(num) {

      var i;
      var n;
      i = document.getElementById('out').innerHTML += num;
      n = i.length;
      alert(n);
      if(n >= 3)
      {
        document.getElementById('butt').disabled = true;

      }

    }
    </script>
    <meta charset="utf-8">

  </head>
  <body>
    (onkeyup)input 1 <input id="in1" type="text" name="" value="" onkeyup="input1();"><br>
    out 1 <input id="out1" type="text" name="" value="" disabled>
    <br>
    <br>
    num 1 <input id="num1" type="text" name="" value="">
    num 2 <input id="num2" type="text" name="" value="">
    sum <input id="sum" type="text" name="" value="">
    <br>
    <br>
    <br>
    <br>
    <br>

    <div id="">

    <button  type="button" value="1" name="button" onclick="clickbutt(1);">1</button>
    <button  type="button" value="2" name="button" onclick="clickbutt(2);">2</button>
    <button  type="button" value="3" name="button" onclick="clickbutt(3);">3</button>
    <button  type="button" value="4" name="button" onclick="clickbutt(4);">4</button>
    <button  type="button" value="5" name="button" onclick="clickbutt(5);">5</button><br>
    <button  type="button" value="6" name="button" onclick="clickbutt(6);">6</button>
    <button  type="button" value="7" name="button" onclick="clickbutt(7);">7</button>
    <button  type="button" value="8" name="button" onclick="clickbutt(8);">8</button>
    <button  type="button" value="9" name="button" onclick="clickbutt(9);">9</button>
    <button  type="button" value="0" name="button" onclick="clickbutt(0);">0</button>
  </div>

    <br><br>
    <p id="out"></p>
    <input id="butt" type="text" name="" value="">
  </body>

</html>
