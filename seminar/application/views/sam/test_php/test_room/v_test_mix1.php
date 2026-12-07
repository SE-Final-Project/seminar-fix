
<style media="screen">
.mydiv{
  width: 500px;
  height: 500px;
  background: red;
  margin-left: 50px;
  padding-left: 50px;
  padding-top: 50px;
  box-shadow: 10px 20px 40px 50px #888888;
  border-radius: 60%;
  transition: 1s;
  animation-name: test1;
  animation-duration: 5s;
 <!--animation-timing-function: ease;
 animation-fill-mode: forwards; -->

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
	border-radius: 5%;
	transform: rotate(200deg); /* Standard syntax */
	 transform: rotateY(500deg); /* Standard syntax */
  }
  100% {
   margin-left: 500px;
   border-radius: 5%;
     transform: rotate(200deg); /* Standard syntax */
	 transform: rotateY(1000deg); /* Standard syntax */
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
   <!-- <img src="http://se.buu.ac.th/webse/wp-content/uploads/2014/08/caption1.jpg" alt="" class="imgcss"> -->
  </div>
</div>
<br>
<div class="box">


</div>
