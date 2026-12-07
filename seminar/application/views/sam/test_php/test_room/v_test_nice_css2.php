<!DOCTYPE html>
<html>
<head>
    <title>CSS SKILL - 2</title>
	<style>
		h2{
			font-style: italic;
			font-weight: bold;
			text-align: center;
		}
		p::first-letter{
    		font-size: 200%;
    		color: red;
		}
		p{
			color:blue	
		}
		table 
		{
			border: 1px solid black;
		}
		th
		{
			background: antiquewhite;
		}
		tfoot
		{
			background: antiquewhite;
			text-align: right;
		}
	</style>
    <!-- แก้ตรงส่วนนี้เท่านั้น -->
    
    <!-- END SECTION -->
</head>
<body>
<h2>This is heading</h2>
<p>This is paragraph number 1</p>
<p>This is paragraph number 2</p>
    <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Username</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Mark</td>
                        <td>Otto</td>
                        <td>@mdo</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Jacob</td>
                        <td>Thornton</td>
                        <td>@fat</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Larry</td>
                        <td>the Bird</td>
                        <td>@twitter</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr ><td colspan="4">END</td></tr>
                </tfoot>
    </table>
</body>
</html>
<br>
<br>
<br>
<br>
<!--
<style type="text/css">
    /* แก้ตรงส่วนนี้เท่านั้น*/
	.td-a{
		background: blue;
		color: red;
		}
	#a2{
		text-align: center;
	}
	.td-g3{
		font-size:30px;
		text-decoration:underline;
		text-align: right;
	}
	
    /*----*/
</style>
<div class="panel">
    <br>
    <table border="1" width="30%" align="center">
        <tr>
            <td class="td-a">A1</td>
            <td>B1</td>
            <td>C1</td>
        </tr>
        <tr>
            <td class="td-a" id="a2">A2</td>
            <td>B2</td>
            <td id="c2">C2</td>
        </tr>
        <tr>
            <td class="td-a td-g3">A3</td>
            <td class="td-g3">B3</td>
            <td class="td-g3">C3</td>
        </tr>
    </table>
    <br>
</div>
<br>
<br>
<br>
<br>
<br>

-->
<style type="text/css">
/* แก้ตรงนี้เท่านั้น */
	.tr1:hover {
	    background-color: gray;
	}
	.tr2:hover {
		border: 5px solid green;
	}
	.td-g4:hover {
		font-size: 30px;
		text-align: center;
	}
/*----*/
</style>
<div class="panel">
    <br>
    <table border="1" width="30%" align="center">
        <tr class="tr1">
            <td class="td-a">A1</td>
            <td>B1</td>
            <td>C1</td>
        </tr>
        <tr class="tr2">
            <td class="td-a" id="a2">A2</td>
            <td>B2</td>
            <td id="c2">C2</td>
        </tr>
        <tr class="tr3">
            <td class="td-a td-g3">A3</td>
            <td class="td-g3">B3</td>
            <td class="td-g4">C3</td>
        </tr>
    </table>
    <br>
</div>
<br>
<br>
<br>
<br>
<br>
<br>
<style type="text/css">
/* แก้ตรงส่วนนี้เท่านั้น */
    #box1,#box2,#box3{
        margin-bottom: 0px;
        position: absolute;
        bottom: 0;
    }

    #box1{
        width: 250px;
        height: 300px;
        border:1px solid red;
		margin-left: 50px;
    }

    #box2{
        width: 200px;
        height: 250px;
        border:1px solid green;
		margin-left: 350px;
    }

    #box3{
        width: 300px;
        height: 200px;
        border:1px solid blue;
        margin-left: 650px;
		transition: 2s;
    }
	#box3:hover{
		height: 500px;
		background-color:blue;
	}
/* --- */
</style>
<div class="panel">
    <div style="width: 1000px;height: 500px;border:1px solid black;margin: auto;position: relative; ">
        <div id="box1"></div>
        <div id="box2"></div>
        <div id="box3"></div>
    </div>
</div>
<br>
<br>
<br>
<br>
<br>
<!DOCTYPE html>
<html>
<head>
    <title>CSS SKILL - 1</title>
	<link rel="stylesheet" type="text/css" href="my-style.css">
</head>
<body>
<h2>TABLE</h2>
    <table class="table table-hover m-n">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Username</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="success">
                        <td>1</td>
                        <td>Mark</td>
                        <td>Otto</td>
                        <td>@mdo</td>
                    </tr>
                    <tr class="warning">
                        <td>2</td>
                        <td>Jacob</td>
                        <td>Thornton</td>
                        <td>@fat</td>
                    </tr>
                    <tr class="danger">
                        <td>3</td>
                        <td>Larry</td>
                        <td>the Bird</td>
                        <td>@twitter</td>
                    </tr>
                </tbody>
    </table>
</body>
</html>
<br>
<br>
<br>
<br>
<br>
<br>

<style media="screen">
.mydiv{
  width: 500px;
  height: 500px;
  background: red;
  margin-left: 50px;
  padding-left: 50px;
  padding-top: 50px;
  box-shadow: 50px 50px 8px 10px #888888;
  border-radius: 10%;
  transition: 1s;
  animation-name: test1;
 animation-duration: 5s;

}
.imgcss{
  width: 200px;
  height: 80px;
  border-radius: 50%;
  animation-name: testimg;
 animation-duration: 5s;
 animation-timing-function: ease;
 animation-fill-mode: forwards;
}


@keyframes test1 {
  0% {

  }
  50% {
    margin-left: 500px;
    background-color: orange;
        border-radius: 50%;
		transform: rotate(20deg);
  }
  100% {
    margin-left: 500px;
    transform: scale(1.5);
    background-color: yellow;
  }
}

@keyframes testimg {
  0% {

  }
  50% {
    margin-left: 50px;
    margin-top: 70px;

  }
  100% {
    margin-left: 100px;
    margin-top: 130px;

    transform: scale(1.5);
  }
}

</style>
<div>
  <div class="mydiv">
    <img src="http://se.buu.ac.th/webse/wp-content/uploads/2014/08/caption1.jpg" alt="" class="imgcss">
  </div>
</div>
<br>
<div class="box">


</div>

