<!DOCTYPE html>
<html>
<head>
   <title> ทดสอบ HTML </title>
</head>
<body>

................ 1 .................. 
<br>   
   <table border="2">
      <tr>
         <td>ชื่อ: </td>
         <td><input type="text" name="name"></td>
      </tr>
      <tr>
         <td>อายุ: </td>
         <td> <input type="number" name="name"> </td>
      </tr>
      <tr>
         <td>เพศ: </td>
         <td> <input type="radio" name="sex" value="ผู้" placeholder="กรุณาเลือก"> ผู้ <input type="radio" name="sex" value="เมีย"> เมีย </td>
      </tr>
      <tr> 
         <td>ไฟล์ที่เกี่ยวข้อง: </td>
         <td> <input type="file" id="myFile"> </td>
      </tr>
         <td>ประเภท: </td>
         <td>  <select>
                  <option selected="กรุณาเลือก"> กรุณาเลือก </option>
                  <option value="ทนไฟ"> ทนไฟ</option>
                  <option value="กันเวท"> กันเวท </option>
               </select> 
         </td>
      </tr>
      <tr>
         <td align="right" colspan="2">
            <input name="cancle" type="reset" value="ยกเลิก"> <input name="submit" type="submit" value="บันทึก">
         </td>
      </tr>
   </table>

<br><br><br>
 ................ 2 ..................  
<br>
<hr>
   <a href="http://www.google.com" target="_blank"><input name="google" type="button" value="ไปกูเกิ้ล">
   </a>
   <a href="https://www.disneyclips.com/imagesnewb/images/tigger-heart.png" target="_blank"><img align="right" src="https://www.disneyclips.com/imagesnewb/images/tigger-heart.png" >
   </a>


<br><br><br>
 ................ 3 ..................  
<br>
<hr>
   <h2>Move</h2>
   <OL value="1"> 
      <LI><input type="text" name="name"><br>
      <LI><input type="text" name="name"><br>
      <LI><input type="text" name="name"><br>
   </OL>
   <hr>
   <input name="submit" type="submit" value="ไปต่อ">
<br><br><br>
 ................ 4 ..................  
<br>

   <table border="1">
   <thead>
      <!-- แถว 1 -->
      <tr>
         <td rowspan="2" align="center" > <b>ลำดับ </td>
         <td colspan="2" align="center"> <b>จำนวน </td>
      </tr>
      <!-- แถว 2 -->
      <tr>
         <td align="center"> <b>2015</b> </td>
         <td align="center"> <b>2016</b> </td>
      </tr>
   </thead>
      <!-- แถว 3 -->
   <tbody>
      <tr>
         <td align="center"> 1 </td>
         <td align="left"> <b><i>321</i></b> </td>
         <td > 122 </td>   
      </tr>
      <!-- แถว 4 -->
      <tr>
         <td align="center"> 2 </td>
         <td> <b>11</b> </td>
         <td> 5 </td>
      </tr>
      <!-- แถว 5 -->
      <tr>
         <td align="center"> 3 </td>
         <td> <u>2</u> </td>
         <td> <b><i>444</i></b> </td>
      </tr>
      <!-- แถว 6 -->
      <tr>
         <td align="center"> 4 </td>
         <td> 11 </td>
         <td> <b>15</b> </td>
      </tr>
      <!-- แถว 7 -->
      <tr>
         <td align="center"> 5 </td>
         <td> <b>7</b> </td>
         <td> 4 </td>
      </tr>
      <!-- แถว 8 -->
      <tr>
         <td align="center"> 6 </td>
         <td> <b>144</b> </td>
         <td> 6 </td>
      </tr>
      <!-- แถว 9 -->
      <tr>
         <td align="center"> 7 </td>
         <td> <b>57</b> </td>
         <td> <u>3</u> </td>
      </tr>
      <!-- แถว 10 -->
      <tr>
         <td align="center"> 8 </td>
         <td> <b>54</b> </td>
         <td> 4 </td>
      </tr>
      <!-- แถว 11 -->
      <tr>
         <td> <b>รวม</b> </td>
         <td colspan="2" align="center"> 1210 </td>
      </tr>
   </tbody>
   </table>



<br><br><br>
 ................ 5 ..................  
<br>
   Casey <br>
   Move  <br> 
   <UL>
      <LI> Toxic </LI>
      <LI> Facade </LI>
      <LI> Thief </LI>
      <LI> Trick Room </LI>
   </UL>
   
   Pippi <br>
   Move  <br> 
   <UL>
      <LI> Encore </LI>
      <LI> Metronome </LI>
      <LI> Gravity </LI>
      <LI> Sleep Talk </LI>
   </UL>

<br><br><br>
 ................ 6 .................. <br>
 <table border="1">
   <!-- แถว 1 -->
    <tr>
       <td colspan="2"> 
         <table border="1">
            <tr>
               <td>S</td>
               <td>M</td>
            </tr>
         </table>
       </td>
       <td rowspan="2" valign="bottom"> B </td>
       <td rowspan="3" valign="bottom"> 
         <table border="1">
            <tr>
               <td> T </td>
            </tr>
            <tr>
               <td> H </td>
            </tr>
         </table>
       </td>
       <td> X </td>
    </tr>
    <!-- แถว 2 -->
    <tr>
       <td colspan="2" align="center"> C </td>
       <td rowspan="2"> J </td>
    </tr>
    <!-- แถว 3 -->
    <tr>
       <td colspan="3" align="right"> F </td>
    </tr>
    <!-- แถว 4 -->
    <tr>
       <td colspan="5">
         <center>
          <table border="1">
             <tr>
                <td> I </td>
                <td> U </td>
                <td> M </td>
                <td> O </td>
             </tr>
          </table>
         </center>
       </td>
    </tr>
 </table>









<br><br>
<style>
   .my-tr{
      background-color: red;
   }
   #my-id{
      font-size: 150%;
   }
   .name{
   		font-style: italic;
   		color: blue;
   }
</style>

      <table width="80%" width="50%" border="1">
         <tr>
            <td rowspan="2" align="center" valign="top"> ลำดับ </td> <!-- bottom ล่าง --> 
            <td colspan="2" align="center" > ผลสอบ </td>
         </tr>
         <tr> 
            <td align="center" width="20%">ผ่าน</td> 
            <td align="center" width="20%">ไม่ผ่าน</td> 
         </tr>
         <tr>
            <td style="border-color: green; " colspan = "4" id="my-id" align="center" > Team </td>  
         </tr>
         <tr>
            <td> . </td>
            <td> . </td>
            <td style="border-bottom-color: red; border-left-color: red; border-right-color: red; border-top-color: blue;"> . </td>
            <td style="border-color: red;"> . </td>
         </tr>
         <tr>
            <td colspan="2"> . </td>
            <td colspan="2"> . </td>
         </tr>
      </table>


<!--
<style> 
   td{
   	border:solid 1px black;
   	text-align: center;
   	width: 35px;
   	height: 20px;
   	transition: border 0.5s;
   }

   td:hover{
   	border-color: red;
   }
</style>
-->


      <br><br><br>

      <table width="100%" width="50%" border="1" cellspacing="0">
      	<!-- แถว 1 -->
      	<tr>
      		<td colspan="6" align="center"> 6 </td> 
            <td rowspan="3" align="center" > 3 </td>
      	</tr>

      	<!-- แถว 2 -->
      	<tr>
      		<td rowspan="2" colspan="2" align="center"> 4 </td> 
            <td rowspan="5" align="center" > 5 </td>
            <td colspan="3" align="center" > 3 </td>
      	</tr>

      	<!-- แถว 3 -->
      	<tr>
      		<td align="center"> 1 </td>
      		<td align="center"> 1 </td>
      		<td align="center"> 1 </td>
      	</tr>

      	<!-- แถว 4 -->
      	<tr>
      		<td rowspan="3" align="center"> 3 </td>
      		<td rowspan="3" align="center"> 3 </td>
      		<td colspan="4" align="center"> 4 </td>
      	</tr>

      	<!-- แถว 5 -->
      	<tr>
      		<td rowspan="2" align="center"> 2 </td>
      		<td rowspan="2" align="center"> 2 </td>
      		<td rowspan="2" align="center"> 2 </td>
      		<td rowspan="4" align="center"> 4 </td>
      	</tr>

      	<!-- แถว 6 -->
      	<tr>
      		
      	</tr>

      	<!-- แถว 7 -->
      	<tr>
      		<td colspan="3" align="center"> 3 </td>
      		<td rowspan="2" colspan="3" align="center"><div> 6 </div></td>
      	</tr>

      	<!-- แถว 8 -->
      	<tr>
      		<td rowspan="3" align="center"> 3 </td>
      		<td align="center"> 1 </td>
      		<td align="center"> 1 </td>
      	</tr>

      	<!-- แถว 9 -->
      	<tr>
      		<td colspan="4" align="center"> 4 </td>
      		<td align="center"> 1 </td>
      		<td align="center"> 1 </td>
      	</tr>

      	<!-- แถว 10 -->
      	<tr>
      		<td colspan="6" align="center"> 6 </td>
      	</tr>
      	
      </table>


      <br><br>

      <!-- I-Frame -->
      <iframe height="300px" width="100%" src="https://10.51.4.17/TSP58/se" name="iframe_a"></iframe>
      

</body>
</html>