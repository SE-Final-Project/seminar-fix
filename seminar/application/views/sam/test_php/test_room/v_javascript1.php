<?php 
//echo "javascript_lev1_ 1";
?>

<script type="text/javascript">
$( document ).ready(function() {
	javascript_lev1_1();
	javascript_lev1_2();
	javascript_lev1_3();
	javascript_lev1_4();
	javascript_lev1_5();
	javascript_lev1_6();
	javascript_lev1_7();
	javascript_lev1_8();
	
});


//สำหรับเขียนโปรแกรม javascript_lev1 ข้อ 1
function javascript_lev1_1(){	
	var txt_change = "myName";
	/* ...Code area... */
	document.getElementById("ele_btn").innerHTML = txt_change;
	$('#ele_btn').text('Jiranun');
	
}//end fn javascript_lev1_1

//สำหรับเขียนโปรแกรม javascript_lev1 ข้อ 2
function javascript_lev1_2(){	
	var txt_change = "Software Engineering";
	/* ...Code area... */
	//document.getElementById("ele_footer").innerHTML = txt_change;
	$("#ele_tile").text(txt_change);
	
}//end fn javascript_lev1_2

//สำหรับเขียนโปรแกรม javascript_lev1 ข้อ 3
function javascript_lev1_3(){	
	/* ...Code area... */
	var ele_input = document.getElementsByName("ele_ques")[0].value;
	var ele_ques = $("input[name='ele_ques']").val();
	console.log("ele_ques: " + ele_input);
	//เขียนโค้ดเพื่อรับค่าจาก tag input ชื่อ ele_ques 
	
	//var ele_input = ""; //โดยแก้บรรทัดนี้เพียงบรรทัดเดียว
	// ******สิ้นสุดการเขียนโค้ด************ 
	$("[name='ans_lev1_3']").val(ele_input);	
}//end fn javascript_lev1_3

//สำหรับเขียนโปรแกรม javascript_lev1 ข้อ 4
function javascript_lev1_4(){	
	/* ...Code area... */
	//เขียนโค้ดเพื่อหาค่าจาก html element 'ID' 
	var ele_input = document.getElementById("btn0").value;
		ele_input += document.getElementById("btn0").value; 
		ele_input += document.getElementById("btn0").value; 
	
	// ******สิ้นสุดการเขียนโค้ด************ 
	$("#ans_lev1_4").text(ele_input);	
}//end fn javascript_lev1_4

//สำหรับเขียนโปรแกรม javascript_lev1 ข้อ 5
function javascript_lev1_5(){	
	/* ...Code area... */
	var ele_textarea = document.getElementsByTagName("textarea")[0].value; //โดยแก้บรรทัดนี้เพียงบรรทัดเดียว
	
	$("#ans_lev1_5").text(ele_textarea);	
}//end fn javascript_lev1_5



//สำหรับเขียนโปรแกรม javascript_lev1 ข้อ 6
function javascript_lev1_6(){	
	/* ...Code area... */
	$("#btn_danger").hide();
		
}//end fn javascript_lev1_6



//สำหรับเขียนโปรแกรม javascript_lev1 ข้อ 7
function javascript_lev1_7(){	
	/* ...Code area... */
	$("#ans_lev1_7").addClass("btn-primary");
	document.getElementById("ans_lev1_7").classList.add("btn-primary");
}//end fn javascript_lev1_7

//สำหรับเขียนโปรแกรม javascript_lev1 ข้อ 8
function javascript_lev1_8(){	
	/* ...Code area... */
	$("#ans_lev1_8").css("border-color", "#33cc33");
}//end fn javascript_lev1_8
</script>




<div class="panel">
	<div class="panel-body no-padding">
		<div class="table-responsive">
			<div class="panel-heading">
                  <h2>#javascript Level 1</h2>
            </div>
			<div  class="alert alert-info">
				8 คะแนน ประกอบด้วย 8 ข้อ  [ข้อละ 1 คะแนน]
			</div>
			<div class="panel-body">			
				<table class="table table-hover table-striped mb0">
					<thead>
						<tr><th colspan="4" >เขียนโปรแกรมในไฟล์ v_javascript1.php เท่านั้น </th></tr>
						<tr>
							<th width="5%">ลำดับ</th>							
							<th width="10%">คะแนน</th>
							<th width="50%">คำอธิบาย</th>
							<th width="25%">การแสดงผล</th>
							<th width="10%">ฟังก์ชัน JS</th>
						</tr>
					</thead>
					<tbody>
						<!-- javascript_lev1_1 --------------------->
						<tr>
							<td>1</td>	
							<td><code>1 คะแนน</code></td>	
							<td>
								แทนที่ชื่อของปุ่ม  <span class="text-danger">New Label</span> ด้วยชื่อของนิสิต เช่น  <span class="text-danger">yourName</span>
								
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;button name="ele_btn" id="ele_btn" &gt;New Label&lt;/button&gt;
								</code></pre>
								</blockquote>
							</td>
							<td>
								<button class="btn btn-primary" name="ele_btn" id="ele_btn" >New Label</button>
							</td>
							<td>
								javascript_lev1_1
							</td>
						</tr>
						
						<!-- javascript_lev1_2--------------------->
						<tr>
							<td>2</td>		
							<td><code>1 คะแนน</code></td>	
							<td>
								แทนที่การแสดงผล  <span class="text-danger">change text</span> เป็นคำว่า <span class="text-danger">Software Engineering</span>
								
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;div class="info-tile"&gt;
	&lt;div class="tile-body"&gt;
		&lt;span id="ele_tile" &gt;change text&lt;/span&gt;
	&lt;/div&gt;
	&lt;div class="tile-footer"&gt;
		&lt;span&gt;TSP&lt;/span&gt;
	&lt;/div&gt;
&lt;/div&gt;
								</code></pre>
								</blockquote>
								
								
							</td>
							<td>
								<div class="info-tile">
									<div class="tile-body"><span id="ele_tile" >change text</span></div>
									<div class="tile-footer"><span>TSP</span></div>
								</div>
							</td>
							<td>
								javascript_lev1_2
							</td>
						</tr>
						
						<!-- javascript_lev1_3 --------------------->
						<tr>
							<td>3</td>
							<td><code>1 คะแนน</code></td>	
							<td>
								หาค่าจาก tag input จาก <code> ชื่อ </code> ele_ques เพื่อแสดงค่าในช่องว่างที่เตรียมไว้
								
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;input readonly type="text" name="ele_ques" value="TSP"/&gt;
	&lt;span class="input-group-addon"&gt; มีค่า &lt;/span&gt;
&lt;input readonly type="text" name="ele_ans"/&gt;

								</code></pre>
								</blockquote>
							</td>
							<td>
								<div class="input-group" >
									<input readonly type="text" class="form-control" name="ele_ques" value="TSP"/>
									<span class="input-group-addon"> มีค่า </span>
									<input readonly type="text" class="form-control" name="ans_lev1_3"/>
								</div>
								
								
							</td>
							<td>
								javascript_lev1_3
							</td>
						</tr>
						
						<!-- javascript_lev1_4 --------------------->
						<tr>
							<td>4</td>
							<td><code>1 คะแนน</code></td>	
							<td>
								หาค่า html element จาก attribute <code>ID</code> ตามรหัสนิสิต 3 หลักสุดท้ายของตนเอง 
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>								
&lt;button type="button" id="btn0" value="0" &gt;0&lt;/button&gt;
&lt;button type="button" id="btn1" value="1" &gt;1&lt;/button&gt;
&lt;button type="button" id="btn2" value="2" &gt;2&lt;/button&gt;
&lt;button type="button" id="btn3" value="3" &gt;3&lt;/button&gt;
&lt;button type="button" id="btn4" value="4" &gt;4&lt;/button&gt;
&lt;button type="button" id="btn5" value="5" &gt;5&lt;/button&gt;
&lt;button type="button" id="btn6" value="6" &gt;6&lt;/button&gt;
&lt;button type="button" id="btn7" value="7" &gt;7&lt;/button&gt;
&lt;button type="button" id="btn8" value="8" &gt;8&lt;/button&gt;
&lt;button type="button" id="btn9" value="9" &gt;9&lt;/button&gt;
                               </code></pre>
								</blockquote>
								
							</td>
							<td>
								<div class="btn-group">
									<button type="button" id="btn0" value="0" class="btn">0</button>
                                    <button type="button" id="btn1" value="1" class="btn">1</button>
                                    <button type="button" id="btn2" value="2" class="btn">2</button>
                                    <button type="button" id="btn3" value="3" class="btn">3</button>
                                    <button type="button" id="btn4" value="4" class="btn">4</button>
                                </div>                                                  
                                <div class="btn-group">                                 
									<button type="button" id="btn5" value="5" class="btn">5</button>
                                    <button type="button" id="btn6" value="6" class="btn">6</button>
                                    <button type="button" id="btn7" value="7" class="btn">7</button>
                                    <button type="button" id="btn8" value="8" class="btn">8</button>
                                    <button type="button" id="btn9" value="9" class="btn">9</button>
                                </div>
								
								<blockquote>
									<h5>แสดงผล</h5>
									<label id="ans_lev1_4" ></label>
								</blockquote>
							</td>
							<td>
								javascript_lev1_4
							</td>
						</tr>
						
						<!-- javascript_lev1_5 --------------------->
						<tr>
							<td>5</td>
							<td><code>1 คะแนน</code></td>	
							<td>
								หาค่า html element จาก แท็ก html <code>&lt;textarea/&gt;</code>
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;textarea disabled cols="30" rows="3"&gt;'ฉันเป็นนิสิตสาขาวิชาวิศวกรรมซอฟต์แวร์'&lt;/textarea&gt;
								</code></pre>
								</blockquote>
								
							</td>
							<td>
								<textarea disabled cols="30" rows="3">'ฉันเป็นนิสิตสาขาวิชาวิศวกรรมซอฟต์แวร์'</textarea>
								
								<blockquote>
									<h5>แสดงผล</h5>
									<label id="ans_lev1_5" ></label>
								</blockquote>
							</td>
							<td>
								javascript_lev1_5
							</td>
						</tr>
						<!-- javascript_lev1_6 --------------------->
						<tr>
							<td>6</td>
							<td><code>1 คะแนน</code></td>	
							<td>
								
								<blockquote>
								<h5>ให้ทำการ <code>ซ่อนปุ่มสีแดง</code> ออกจากการแสดงผล</h5>
								<pre><code>
&lt;ul class="demo-btns"&gt;
	&lt;li&gt;&lt;a id="btn_primary" class="btn btn-primary"&gt;Primary&lt;/a&gt;&lt;/li&gt;
	&lt;li&gt;&lt;a id="btn_success" class="btn btn-success"&gt;Success&lt;/a&gt;&lt;/li&gt;
	&lt;li&gt;&lt;a id="btn_danger" class="btn btn-danger"&gt;Danger&lt;/a&gt;&lt;/li&gt;
&lt;/ul&gt;
								</code></pre>
								</blockquote>
								
							</td>
							<td>
								
								<blockquote>
									<h5>แสดงผล</h5>
									
									<div>
									<ul class="demo-btns">
										<li><a id="btn_primary" class="btn btn-primary">Primary</a></li>
										<li><a id="btn_success" class="btn btn-success">Success</a></li>
										<li><a id="btn_danger" class="btn btn-danger">Danger</a></li>
									</ul>
									</div>
								</blockquote>
							</td>
							<td>
								javascript_lev1_6
							</td>
						</tr>
						
						<!-- javascript_lev1_7 --------------------->
						<tr>
							<td>7</td>
							<td><code>1 คะแนน</code></td>	
							<td>
								
								<blockquote>
								<h5>ให้นิสิตเพิ่มลักษณะการแสดงผลของปุ่มที่กำหนด โดยการ <code> เพิ่มคลาส (addClass) btn-primary </code></h5>
								<pre><code>
&lt;button type="button" id="ans_lev1_7" name="ans_lev1_7" class="btn"&gt;Hello World&lt;/button&gt;
								</code></pre>
								</blockquote>
								
							</td>
							<td>
								
								<blockquote>
									<h5>แสดงผล</h5>
									
									<div class="btn-group">
                                        <button type="button" id="ans_lev1_7" name="ans_lev1_7" class="btn">Hello World</button>
									</div>
								</blockquote>
							</td>
							<td>
								javascript_lev1_7
							</td>
						</tr>
						
						<!-- javascript_lev1_8 --------------------->
						<tr>
							<td>8</td>
							<td><code>1 คะแนน</code></td>	
							<td>
								
								<blockquote>
								<h5>ให้นิสิตเพิ่มลักษณะการแสดงผลของ element ที่กำหนดให้ โดย <code>ใส่กรอบ </code>ให้ element  ด้วยโค้ดสี 33cc33 </h5>
								<pre><code>
&lt;input type="text" class="form-control" id="ans_lev1_8" name="ans_lev1_8" /&gt;
								</code></pre>
								</blockquote>
								
							</td>
							<td>
								
								<blockquote>
									<h5>แสดงผล</h5>
										<input type="text" class="form-control" id="ans_lev1_8" name="ans_lev1_8" />
									
								</blockquote>
							</td>
							<td>
								javascript_lev1_8
							</td>
						</tr>
						
					</tbody>
				</table>
			</div>
		</div>

	</div>
</div>