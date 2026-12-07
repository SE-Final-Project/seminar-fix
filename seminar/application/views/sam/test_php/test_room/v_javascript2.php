<script type="text/javascript">
$( document ).ready(function() {
	javascript_lev2_1();	
	javascript_lev2_3();
	javascript_lev2_4();	
	javascript_lev2_6();	
});


//สำหรับเขียนโปรแกรม javascript_lev2 ข้อ 1
function javascript_lev2_1(){	
	/* ...Code area... */
	var tag = document.getElementById("ele_input").tagName;
	document.getElementById("ele_input").value = tag;
}//end fn javascript_lev2_1

//สำหรับเขียนโปรแกรม javascript_lev2 ข้อ 2
function javascript_lev2_2(){	
	/* ...Code area... */
	//รับค่าของ radio ที่ถูก checked และแสดงผลในพื้นที่ที่เตรียมไว้
	var radio_val = $("input[type='radio']:checked").attr("value");	
	$("#ans_lev2_2").text(radio_val);	
}//end fn javascript_lev2_2

//สำหรับเขียนโปรแกรม javascript_lev2 ข้อ 3
function javascript_lev2_3(){	
	/* ...Code area... */
	var val = "js";
	$("select#ele_selected option").each(function() { this.selected = (this.value == val ); });
}//end fn javascript_lev2_3


//สำหรับเขียนโปรแกรม javascript_lev2 ข้อ 4
function javascript_lev2_4(){	
	/* ...Code area... */
	$("#ele_select").removeClass("form-control");
	$("#ele_select").select2();
}//end fn javascript_lev2_4

//สำหรับเขียนโปรแกรม javascript_lev2 ข้อ 5
function javascript_lev2_5(){	
	/* ...Code area... */
	var display = "";
	console.log($("input[type='checkbox']:checked").length);
	var obj = $("input[type='checkbox']:checked");
	$.each(obj,function(index,chk){
		display += chk.value + " , ";
	});
	
	$("#ans_lev2_5").text(display);	
}//end fn javascript_lev2_5


//สำหรับเขียนโปรแกรม javascript_lev2 ข้อ 6
function javascript_lev2_6(){	
	/* ...Code area... */
	$("#select_date").datepicker({
		format: 'dd/mm/yyyy'
	});
}//end fn javascript_lev2_6
</script>


<div class="panel">
	<div class="panel-body no-padding">
		<div class="table-responsive">
			<div class="panel-heading">
                    <h2>#javascript Level 2</h2>
            </div>
			<div  class="alert alert-info">
				12 คะแนน ประกอบด้วย 6 ข้อ  [ข้อละ 2 คะแนน]
			</div>
			<div class="panel-body">
				<table class="table table-hover table-striped mb0">
					<thead>
						<tr><th colspan="4" >เขียนโปรแกรมในไฟล์ v_javascript2.php เท่านั้น </th></tr>
						<tr>
							<th width="5%">ลำดับ</th>							
							<th width="10%">คะแนน</th>
							<th width="50%">คำอธิบาย</th>
							<th width="25%">การแสดงผล</th>
							<th width="10%">ฟังก์ชัน JS</th>
						</tr>
					</thead>
					<tbody>
						<!-- javascript_lev2_1 --------------------->
						<tr>
							<td>1</td>	
							<td><code>2 คะแนน</code></td>		
							<td>
								หา <code>tag html</code> ของ element ที่เตรียมไว้ และ <code>แสดงผลชื่อ tag html</code> ที่ได้ ภายใน element ดังกล่าว
								
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;input type="text" name="ele_input" id="ele_input" placeholder="Default Input" value="" /&gt;									
								</code></pre>
								</blockquote>
							</td>
							<td>
								
								<blockquote>
									<h5>แสดงผล</h5>
									<input type="text" class="form-control" name="ele_input" id="ele_input" placeholder="Default Input" value="" />
									
								</blockquote>
							</td>
							<td>
								javascript_lev2_1
							</td>
						</tr>
						
						
						<!-- javascript_lev2_2--------------------->
						<tr>
							<td>2</td>
							<td><code>2 คะแนน</code></td>		
							<td>
								หา <code>ค่าของ tag radio</code> ที่ถูก checked  และแสดงผลใน <code>tag label</code> ที่เตรียมไว้
								
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>

&lt;input type="radio" name="ele_radio" id="radio_little" value="Little น้อย" &gt; น้อย
input type="radio" name="ele_radio" id="radio_middle" value="Middle ปานกลาง" &gt; ปานกลาง
input type="radio" name="ele_radio" id="radio_much" value="Much มาก" &gt; มาก

-- พื้นที่การแสดงผล --
&lt;label id="ans_lev2_2" &gt;&lt;/label&gt;
								</code></pre>
								</blockquote>
								
							</td>
							<td>
								<div class="col-sm-8">
									<div class="radio block"><label><input type="radio" name="ele_radio" id="radio_little" value="Little น้อย" onclick="javascript_lev2_2();"> น้อย</label></div>
									<div class="radio block"><label><input type="radio" name="ele_radio" id="radio_middle" value="Middle ปานกลาง" onclick="javascript_lev2_2();"> ปานกลาง</label></div>
									<div class="radio block"><label><input type="radio" name="ele_radio" id="radio_much" value="Much มาก"onclick="javascript_lev2_2();" > มาก</label></div>
								</div>
								<div class="col-sm-8">
								<blockquote>
									<h5>แสดงผล</h5>
									<label id="ans_lev2_2" ></label>
								</blockquote>
								</div>
							</td>
							<td>
								javascript_lev2_2
							</td>
						</tr>
						
						
						<!-- javascript_lev2_3 --------------------->
						<tr>
							<td>3</td>
							<td><code>2 คะแนน</code></td>		
							<td>
								ให้เปลี่ยนแปลงค่าที่เลือก เป็น <code>เลือกตัวเลือก JavaScript	</code>							
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;select  name="ele_selected" id="ele_selected"&gt;
									&lt;option value="null" &gt;--- skill ---&lt;/option&gt;
									&lt;option value="css" &gt;CSS&lt;/option&gt;
									&lt;option value="html"&gt;HTML&lt;/option&gt;
									&lt;option value="sql"&gt;SQL&lt;/option&gt;
									&lt;option value="js"&gt;JavaScript&lt;/option&gt;
									&lt;option value="php"&gt;PHP&lt;/option&gt;
								&lt;/select&gt;
								</code></pre>
								</blockquote>
							</td>
							<td>
								<select name="ele_selected" id="ele_selected" class="form-control">
									<option value="null" >--- skill ---</option>
									<option value="css" >CSS</option>
									<option value="css">HTML</option>
									<option value="sql">SQL</option>
									<option value="js">JavaScript</option>
									<option value="php" >PHP</option>
								</select>
							</td>
							<td>
								javascript_lev2_3
							</td>
						</tr>
						
						<!-- javascript_lev2_4 --------------------->
						
						<tr>
							<td>4</td>
							<td><code>2 คะแนน</code></td>		
							<td>
								ให้เปลี่ยนการแสดงผล <code>element select </code> ให้อยู่ในรูปแบบ <code> ตัวเลือกที่สามารถค้นหาได้  </code>(select2)
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;select class="form-control" name="ele_select" id="ele_select"&gt;
									&lt;option&gt;CSS&lt;/option&gt;
									&lt;option&gt;HTML&lt;/option&gt;
									&lt;option&gt;SQL&lt;/option&gt;
									&lt;option&gt;JavaScript&lt;/option&gt;
									&lt;option&gt;PHP&lt;/option&gt;
								&lt;/select&gt;
								</code></pre>
								</blockquote>
								
							</td>
							<td>
								<select name="ele_select" id="ele_select" class="form-control">
									<option>CSS</option>
									<option>HTML</option>
									<option>SQL</option>
									<option>JavaScript</option>
									<option>PHP</option>
								</select>
							</td>
							<td>
								javascript_lev2_4
							</td>
						</tr>
						<!-- javascript_lev2_5 --------------------->
						<tr>
							<td>5</td>	
							<td><code>2 คะแนน</code></td>		
							<td>
								หา <code> ค่าจาก element ที่ checked </code> และแสดงผลค่าที่ได้ทั้งหมดภายในพื้นที่ที่เตรียมไว้
								ภายหลังจากการคลิกปุ่ม เช่น เลือก SQL และ HTML จะแสดงผล sql, html เป็นต้น
								
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;input type="checkbox" name="ele_skill" value="css" &gt; CSS
&lt;input type="checkbox" name="ele_skill" value="html"&gt; HTML
&lt;input type="checkbox" name="ele_skill" value="sql"&gt; SQL
&lt;input type="checkbox" name="ele_skill" value="js"&gt; JavaScript
&lt;input type="checkbox" name="ele_skill" value="php"&gt; PHP

-- พื้นที่การแสดงผล --
&lt;label id="ans_lev2_5" &gt;&lt;/label&gt;
								</code></pre>
								</blockquote>
								
								
							</td>
							<td>
								<div class="col-sm-8">
										<div class="checkbox block"><label><input type="checkbox" name="ele_skill" value="css" > CSS</label></div>
										<div class="checkbox block"><label><input type="checkbox" name="ele_skill" value="html"> HTML</label></div>
										<div class="checkbox block"><label><input type="checkbox" name="ele_skill" value="sql"> SQL</label></div>
										<div class="checkbox block"><label><input type="checkbox" name="ele_skill" value="js"> JavaScript</label></div>
										<div class="checkbox block"><label><input type="checkbox" name="ele_skill" value="php"> PHP</label></div>
								</div>
								<div class="col-sm-8">
									<button onclick="javascript_lev2_5()" >แสดงผล</button>
									
									<blockquote>
										<h5>แสดงผล</h5>
										<label id="ans_lev2_5" ></label>
									</blockquote>
								</div>
							</td>
							<td>
								javascript_lev2_5
							</td>
						</tr>
						
						<!-- javascript_lev2_6 -------------------->
						<tr>
							<td>6</td>
							<td><code>2 คะแนน</code></td>		
							<td><code>2 คะแนน</code></td>	
							<td>
								ให้แสดงผลปฏิทินที่กำหนดให้ ในรูปแบบ datepicker และเมื่อเลือกวันที่ต้องการ ให้แสดงผลในรูปแบบ dd/mm/yyyy
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>

	&lt;input type="text" class="form-control" name="select_date" id="select_date"/&gt;

								</code></pre>
								</blockquote>
								
							</td>
							<td>
								
								<blockquote>
									<h5>วันที่ : </h5>
									
									<div >
										<input type="text" class="form-control" name="select_date" id="select_date"  />
									</div>
								</blockquote>
							</td>
						</tr>
						
					</tbody>
				</table>
			
			</div>
		</div>
	</div>
</div>