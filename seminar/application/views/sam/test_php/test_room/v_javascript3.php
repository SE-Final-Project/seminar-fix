<script type="text/javascript">
$( document ).ready(function() {
	//*********** จากรูปแบบ syntax ที่แสดง นิสิตสามารถเปลี่ยนแปลงได้ตามความถนัด ******************
	
	
	//สำหรับเขียนโปรแกรม javascript_lev3 ข้อ 1	
	
	$("#input").on("keyup", function() {
		var maxlength = 10;
		var display = document.getElementById("input").value;
		if (display.length > maxlength ) {
			$("#output").val("อักขระเกิน"); 
			$("#input").val("");
		}else{
			$("#output").val(display); 
		}	
		
	});

	
	/*****************************/
	//สำหรับเขียนโปรแกรม javascript_lev3 ข้อ 2
	$("#input_event").on("mousedown", function() {
		var val = document.getElementById("input_event").value;
		if(val == ""){
			$( this ).css("background-color","#fbe8e5");
			$( this ).css("border-color","#f69988");
		}else{
			$( this ).css("background-color","white");
			$( this ).css("border-color","#e0e0e0");
		}
	});
	
	$("input[name='topping']").on("click", function() {
		var checkbox = $("input[name='topping']");
		//console.log(checkbox);
		var val = 10;
		$.each(checkbox,function(index,chk){
			if ( chk.checked ) {
				//console.log("checked: "+ val);
				val += parseFloat(chk.value);
			}
		});
		$("#ans_lev_3_3").val(val);
	});
	
	
	/*****************************/
});

</script>


<div class="panel">
	<div class="panel-body no-padding">
		<div class="table-responsive">
			<div class="panel-heading">
                    <h2>#javascript Level 3</h2>
            </div>
			
			<div class="panel-body">
				<table class="table table-hover table-striped mb0">
					<thead>
						<tr><th colspan="4" >เขียนโปรแกรมในไฟล์ v_javascript3.php เท่านั้น </th></tr>
						<tr>
							<th width="5%">ลำดับ</th>							
							<th width="60%">คำอธิบาย</th>
							<th width="35%">การแสดงผล</th>
						</tr>
					</thead>
					<tbody>
						<!-- javascript_lev3_1 --------------------->
						<tr>
							<td>1</td>
							<td><code>3 คะแนน</code></td>								
							<td>
								ให้รับค่าจากพร้อมทั้งแสดงผล ค่าที่ได้จากการพิมพ์ ภายในพื้นที่แสดงผล <code>พร้อมกัน</code>
								โดยมีเงื่อนไขดังนี้ 
								<ul>
									<li type="none" >1.1 กรณีอักขระที่ระบุเข้ามา <code> มากกว่า 10 อักขระ </code></li>
									<li> >>> ให้แสดงผล ภายในพื้นที่แสดงผลที่รับเข้า ว่า "อักขระเกิน" </li> 
									<li> >>> และแทนที่ข้อมูลที่ระบุเข้ามาจาก tag input เป็นค่าว่าง " " </li>
									<li type="none">1.2 กรณีอักขระที่ระบุเข้ามา <code> น้อยกว่าหรือเท่ากับ 10 อักขระ </code></li>
									<li> >>> ให้แสดงผล ค่าที่ได้จากการพิมพ์ ภายในพื้นที่แสดงผล</li>
								</ul>
								
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;input type="text" name="input" id="input"/&gt;
&lt;input readonly type="text" name="output" id="output"/&gt;									
								</code></pre>
								</blockquote>
							</td>
							<td>
								<blockquote>
									
									<h5>รับค่า</h5>
									<input type="text" name="input" id="input" class="form-control" />
									
									<h5>แสดงผล</h5>
									<input readonly type="text" name="output" id="output" class="form-control"/>
									
								</blockquote>
							</td>
						</tr>
						
						
						
						<!-- javascript_lev3_2 --------------------->
						<tr>
							<td>2</td>
							<td><code>3 คะแนน</code></td>	
							<td>
								ให้ตรวจสอบค่าจากช่องรับค่าที่เตรียมไว้ ซึ่งตรวจสอบค่าเมื่อ <code> วางเมาส์ </code> ที่ช่องรับค่า <br/> 
								หาก<code> ไม่มีข้อมูลใดๆ </code> ให้แสดงสีพื้นหลัง background-color #fbe8e5 และสีกรอบ border-color #f69988 ของช่องรับค่า <br/> 
								แต่ถ้า <code> มีข้อมูล </code>ให้แสดงสีพื้นหลัง สีขาว และสีกรอบของช่องรับค่าเป็นสี #e0e0e0
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;input type="text" name="input_event" id="input_event" class="form-control"/&gt;								
								</code></pre>
								</blockquote>
								
							</td>
							<td>
								
								<blockquote>
									<h5>แสดงผล</h5>
									<div class="col-sm-8">
										<input type="text" name="input_event" id="input_event" class="form-control"/>
									</div>
								</blockquote>
							</td>
						</tr>
						
						
						<!-- javascript_lev3_3 --------------------->
						<tr>
							<td>3</td>	
							<td><code>4 คะแนน</code></td>	
							<td>
								รับค่าจาก Topping ที่ต้องการเพิ่มจากการคลิก ซึ่งมี <code>ราคาตั้งต้น 10 ฿ </code>โดย <code>คำนวณค่าเพิ่ม จากราคาของแต่ละ Topping ที่เลือก </code> และแสดงผลภายในพื้นที่ที่เตรียมไว้
								
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;input type="checkbox" name="topping" id="mushrooms" value="5" /&gt; mushrooms (5)
&lt;input type="checkbox" name="topping" id="onions" value="5" /&gt; onions (5)
&lt;input type="checkbox" name="topping" id="black_olives" value="7" /&gt; black olives (7)
&lt;input type="checkbox" name="topping" id="sausage" value="10" /&gt; sausage (10)
&lt;input type="checkbox" name="topping" id="pepperoni" value="10" /&gt; pepperoni (10)

-- พื้นที่การแสดงผล --
&lt;input readonly type="text" name="ans_lev_3_3" id="ans_lev_3_3" /&gt;
								</code></pre>
								</blockquote>
								
								
							</td>
							<td>
								<div class="col-sm-8">
									<div class="radio block">
									<label><input type="checkbox" name="topping" id="mushrooms" value="5" /> mushrooms (5)</label>
									</div>
									<div class="radio block">
									<label><input type="checkbox" name="topping" id="onions" value="5" /> onions (5)</label>
									</div>
									<div class="radio block">
									<label><input type="checkbox" name="topping" id="black_olives" value="7" /> black olives (7)</label>
									</div>
									<div class="radio block">
									<label><input type="checkbox" name="topping" id="sausage" value="10" /> sausage (10)</label>
									</div>
									<div class="radio block">
									<label><input type="checkbox" name="topping" id="pepperoni" value="10" /> pepperoni (10)</label>
									</div>
								</div>
								<div class="col-sm-8">
								<blockquote>
									<h5>แสดงผล</h5>
									<input readonly type="text" name="ans_lev_3_5" id="ans_lev_3_5" value="10" />
								</blockquote>
								</div>
							</td>
						</tr>
						
						
						
						
						
						
					</tbody>
				</table>
			
			</div>
		</div>
	</div>
</div>











<!-- javascript_lev3_3 --------------------
						<tr>
							<td>3</td>
							<td>
								ให้ แสดงค่าวันที่ในรูปแบบ<code> วัน/เดือน/ปี</code> โดยที่ วัน และเดือน แสดง 2 ตำแหน่ง และ ปี แสดง 4 ตำแหน่ง
								รวมทั้ง <u>แสดงไฮไลท์ หรือ มาร์ก </u> <code>วันที่ปัจจุบัน</code> บนปฏิทินที่กำหนด (datepicker)
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;div class="input-group input-daterange" data-date-language="th-th" data-provide="datepicker" &gt;
	&lt;input type="text" class="form-control" name="select_date" id="select_date"/&gt;
&lt;/div&gt;
								</code></pre>
								</blockquote>
								
							</td>
							<td>
								
								<blockquote>
									<h5>วันที่ : </h5>
									<div class="col-sm-8">
										<div class="input-group input-daterange" data-date-language="th-th" data-provide="datepicker" >
											<input type="text" class="form-control" name="select_date" id="select_date"/>
											
										</div>
									</div>
									
								</blockquote>
							</td>
						</tr>
						-->
						
						<!-- javascript_lev3_4--------------------
						<tr>
							<td>4</td>
							<td>
								ให้รับค่ารสชาติ <code> ice cream</code>และจะสามารถเลือก <code>sauce</code> ได้ ตามลำดับ <br/>
								โดยที่เมื่อ <code> เปลี่ยนรสชาติ ice cream </code>  ส่วนที่เป็น <code> sauce จะถูกให้เลือกใหม่ทุกครั้ง</code>  <br/>
								และเมื่อไม่ได้เลือก รสชาติ ice cream จะไม่แสดงข้อมูลส่วนที่เป็นตัวเลือก sauce <br/>
								
								<blockquote>
								<h5>HTML element</h5>
								<pre><code>
&lt;h5&gt;ice cream :&lt;/h5&gt;
&lt;select name="select_ice_cream" id="select_ice_cream"&gt;
	&lt;option value="" &gt;--- ice cream ---&lt;/option&gt;
	&lt;option value="Chocolate"&gt;Chocolate&lt;/option&gt;
	&lt;option value="Strawbery"&gt;Strawbery&lt;/option&gt;
	&lt;option value="Cookies'n Cream"&gt;Cookies'n Cream&lt;/option&gt;
	&lt;option value="Coconut Milk"&gt;Coconut Milk&lt;/option&gt;
	&lt;option value="Bubble Gum"&gt;Bubble Gum&lt;/option&gt;
&lt;/select&gt;

&lt;h5&gt;sauce :&lt;/h5&gt;
&lt;select name="select_sauce" id="select_sauce"&gt;
	&lt;option value="" &gt;--- sauce ---&lt;/option&gt;
	&lt;option value="Chocolate"&gt;Chocolate Sauce&lt;/option&gt;
	&lt;option value="Blackberry"&gt;Blackberry Sauce&lt;/option&gt;
	&lt;option value="Caramel"&gt;Caramel Sauce&lt;/option&gt;
	&lt;option value="Peanut Butter"&gt;Peanut Butter Sauce&lt;/option&gt;
&lt;/select&gt;

								</code></pre>
								</blockquote>
							</td>
							<td>								
								<div class="col-sm-8">
								<blockquote>
									<h5>ice cream :</h5>
									<select name="select_ice_cream" id="select_ice_cream">
										<option value="" >--- ice cream ---</option>
										<option value="Chocolate">Chocolate</option>
										<option value="Strawbery">Strawbery</option>
										<option value="Cookies'n Cream">Cookies'n Cream</option>
										<option value="Coconut Milk">Coconut Milk</option>
										<option value="Bubble Gum">Bubble Gum</option>
									</select>
								
									<h5>sauce :</h5>
									<select name="select_sauce" id="select_sauce">
										<option value="" >--- sauce ---</option>
										<option value="Chocolate">Chocolate Sauce</option>
										<option value="Blackberry">Blackberry Sauce</option>
										<option value="Caramel">Caramel Sauce</option>
										<option value="Peanut Butter">Peanut Butter Sauce</option>
									</select>
								
								</blockquote>
								</div>
							</td>
						</tr>
						-->