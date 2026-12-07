<?PHP
	include(dirname(dirname(__FILE__))."/v_sam_main.php");
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.7.1/locales/bootstrap-datepicker.th.min.js"></script>

<style media="screen">
  .cpp{
    color: #9E3FE3;
  }
  .cb{
    color: #4A7AE7;
  }
  .cg{
    color: #41EE06;
  }
  .cr{
    color: #B82305;
  }
  .cy{
    color: #DFDC24;
  }
  .co{
    color: #F58412;
  }
</style>

<div class="panel" data-widget='{"draggable": "false"}'>
	<div id="div_top_table" class="panel-heading panel-primary">
		<i class="fa fa-cogs"></i>&nbsp;<b>Development Manual</b> build_1.0.3.20170906
	</div>
	<div class="panel-body" style=" border: 1px solid #fafafa;">
    <div class="row">
      <div class="col-md-12">
        <div class="panel-heading" style="background-color: #e4f6ff;color:#000000">
          Manual list
          <div class="panel-ctrls">
            <div id="example_filter" class="dataTables_filter pull-right"></div>
            <div class="dataTables_length pull-left" id="example_length"></div>
          </div>
        </div>
        <table id = "mydata_table" class="table table-striped table-bordered clickable" cellspacing="0" width="100%">
  				<thead>
  					<tr role="row">
              <th width="10%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>Index</strong></th>
              <th width="80%"><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>Manual name</strong></th>
              <th width="10%" style='text-align:center;'><strong style='color:<?php $this->config->item('coop_font_color_th')?>'>Operator</strong></th>
  					</tr>
  				</thead>
  				<tbody>
            <?php $i = 1; ?>
            <tr>
              <td style='text-align:center;'><?php echo $i++; ?></td>
              <td>รับ/ส่ง ข้อมูลด้วย JQuery และ JSON</td>
              <td style='text-align:center;'><a id="button_open_MVC_JQuery_JSON" class="btn btn-primary tooltips" title="Show Details" )=""><i class="fa fa-desktop"></i></a></td>
            </tr>
            <tr>
              <td style='text-align:center;'><?php echo $i++; ?></td>
              <td>datepicker</td>
              <td style='text-align:center;'><a id="button_open_datepicker" class="btn btn-primary tooltips" title="Show Details" )=""><i class="fa fa-desktop"></i></a></td>
            </tr>
            <tr>
              <td style='text-align:center;'><?php echo $i++; ?></td>
              <td>JQuery</td>
              <td style='text-align:center;'><a id="button_open_JQuery" class="btn btn-primary tooltips" title="Show Details" )=""><i class="fa fa-desktop"></i></a></td>
            </tr>
            <tr>
              <td style='text-align:center;'><?php echo $i++; ?></td>
              <td>ตารางข้อมูล datatable</td>
              <td style='text-align:center;'><a id="button_open_datable" class="btn btn-primary tooltips" title="Show Details" )=""><i class="fa fa-desktop"></i></a></td>
            </tr>
  				</tbody>
  			</table>
  		</div>
    </div>
  </div>
</div>

<script type="text/javascript">

  $(document).ready(function() {

    $('#button_open_datable').on('click', function(){
      $('#div_datatable').fadeIn(1000);
      $('html, body').animate({
          scrollTop: $("#div_datatable").offset().top
      }, 1000);
    });
    $('#button_close_datable').on('click', function(){
      $('#div_datatable').fadeOut(1000);
    });

    $('#button_open_JQuery').on('click', function(){
      $('#div_JQuery').fadeIn(1000);
      $('html, body').animate({
          scrollTop: $("#div_JQuery").offset().top
      }, 1000);
    });
    $('#button_close_JQuery').on('click', function(){
      $('#div_JQuery').fadeOut(1000);
    });

    $('#button_open_datepicker').on('click', function(){
      $('#div_datepicker').fadeIn(1000);
      $('html, body').animate({
          scrollTop: $("#div_datepicker").offset().top
      }, 1000);
    });
    $('#button_close_datepicker').on('click', function(){
      $('#div_datepicker').fadeOut(1000);
    });

    $('#button_open_MVC_JQuery_JSON').on('click', function(){
      $('#div_MVC_JQuery_JSON').fadeIn(1000);
      $('html, body').animate({
          scrollTop: $("#div_MVC_JQuery_JSON").offset().top
      }, 1000);
    });
    $('#button_close_MVC_JQuery_JSON').on('click', function(){
      $('#div_MVC_JQuery_JSON').fadeOut(1000);
    });

  });

</script>

<div id="div_datatable" style="display:none">
  <div class="panel" data-widget='{"draggable": "false"}'>
  	<div id="div_datatable_panal_heading" class="panel-heading panel-primary">
      <div class="col-md-6" align="left">
        <h2>ตารางข้อมูล datatable</h2>
      </div>
      <div class="col-md-6" align="right">
        <a id="button_close_datable" class="tooltips btn  btn-danger" title="" data-original-title="Close"><i class="ti ti-close"></i></a><center>
      </div>
    </div>
  	<div class="panel-body" style=" border: 1px solid #fafafa;">
      <div class="row">
        <div class="col-md-12">
          <p>datatable command</p>
          <figure class="highlight">
            <pre>
              <code class="language-html" data-lang="html">
<span><</span>script type="text/javascript">
  $(document).ready(function() {

    //การประกาศ datatable เพิ่ม ในกรณีที่ไม่ต้องการใช้ id="example"
    var mydata_table = $("#mydata_table").DataTable({
        "language": {
              "lengthMenu": "_MENU_",
              "zeroRecords": "<span><</span>center>ไม่พบรายการ<span><</span>center>",
              "info": "แสดงหน้าที่ _PAGE_ จากทั้งหมด _PAGES_ หน้า",
              "infoEmpty": "ไม่พบรายการ",
              "infoFiltered": "(พบข้อมูล _TOTAL_ รายการจากทั้งหมด _MAX_ รายการ)",
              "paginate": {
                "next": "ถัดไป",
                "previous": "ย้อนกลับ"
              }
        }
    });

    //_ หมายถึงตัวแปรหรือ id ของ datatable ที่ใช้
    _.clear(); //ลบข้อมูลเก่าในตารางทั้งทั้งหมด
    _.add(); //เพิ่มข้อมูลให้ datatable
    _.draw(); //วาดตารางจากข้อมูลที่มี จะใช้หลังจาก _.add(); แล้ว

  });
<span><</span>/script>
              </code>
            </pre>
          </figure>
        </div>
        <div class="col-md-12">
          <p>ตัวอย่างการนำไปใช้ datatable</p>
          <figure class="highlight">
            <pre>
              <code class="language-html" data-lang="html">
<span><</span>script type="text/javascript">
  $(document).ready(function() {

    //ตัวอย่างการ post แล้วให้ตารางเปลี่ยน
    //อาจใช้กรณีที่กดเปลี่ยนข้อมูลใน input แล้วต้องการให้ตารางเปลี่ยนอัตโนมัติ

    $('#input_id').on('change', function(){
      show_table();
    });

    function show_table() {
      var url = "<span><</span>?php echo site_url().'/sam/?/?; ?>"; //กำหนด url ที่จะไป run function ใน controler
      $.post(url, { //การ post ของ JQury
        //ข้อมูลทีส่งไป controler
      }, function(result) { //รับข้อมูลที่ได้กลับมาจาก controler ในตัวแปร result
        var data = JSON.parse(result); //แปลง result ที่เป็น object เป็น array แล้วเก็บใส่ตัวแปร data
        mydata_table.clear(); //ล้างตารางเก่า
        $.each(data,function(index) { //loop each เพื่อวนข้อมูลทีได้ //ตรง function(index) คือรับค่า index ของแต่ละ array
          mydata_table.row.add([ //เพิ่มข้อมูล 1 แถว //ขั้นด้วย , ในกรณีมีหลายตัวแปรใน array
            '<span><</span>center>'+(index+1)+'<span><</span>/center>', //สามารถใช้ index แบบนี้ได้เลย
            this.name, //ตัวอย่างข้อมูล this._ หมายถึงข้อมูลใน array ที่กำกังวนค่า ณ ขนะนั้น
            this.surname //ตัวแปรตัวสุดท้ายไม่มี , ขั้น
          ]);
        });//เพิ่มข้อมูลให้ datatable แล้ว
        mydata_table.draw();//วาดข้อมูลที่มี
      });
    }

  });
<span><</span>/script>
              </code>
            </pre>
          </figure>
        </div>
      </div>
    </div>
  </div>
</div>



<div id="div_JQuery" style="display:none">
  <div class="panel" data-widget='{"draggable": "false"}'>
  	<div id="div_JQuery_panal_heading" class="panel-heading panel-primary">
      <div class="col-md-6" align="left">
        <h2>JQuery</h2>
      </div>
      <div class="col-md-6" align="right">
        <a id="button_close_JQuery" class="tooltips btn  btn-danger" title="" data-original-title="Close"><i class="ti ti-close"></i></a><center>
      </div>
    </div>
  	<div class="panel-body" style=" border: 1px solid #fafafa;">
      <div class="row">
        <div class="col-md-12">
          <p>JQuery Event</p>
          <figure class="highlight">
            <pre>
              <code class="language-html" data-lang="html">
<span><</span>script type="text/javascript">
  $(document).ready(function() {

    $("#id_in_html").on('change', function() { // เมื่อค่าของ id นั้น "เปลี่ยน" ไปแล้ว
      //รายการที่จะให้ทำ
    });

    $("#id_in_html").on('ifClicked', function() { // เมื่อกดคลิกภายใน id นี้แล้ว
      //รายการที่จะให้ทำ
    });

  });
<span><</span>/script>
              </code>
            </pre>
          </figure>
        </div>
        <div class="col-md-12">
          <p>JQuery Syntax</p>
          <figure class="highlight">
            <pre>
              <code class="language-html" data-lang="html">
<span><</span>script type="text/javascript">
  $(document).ready(function() {

    //แบบไม่มีรายการที่จะทำต่อภายใน function
    $('#id_in_html').function_name();
    $('.name_in_html').function_name();

    //แบบมีรายการที่จะทำต่อภายใน function
    $('#id_in_html').function_name({

    });
    $('.name_in_html').function_name({

    });

    //กำหนดค่าให้ tag input html
    $('#id_in_html').val(); //รับค่าของ id นั้น ๆ
    $('#id_in_html').val("test_data"); //กำหนดค่าของ id นั้น ๆ
    $('.name_in_html').val(); //ห้ามใช้  เพราะ name เปรียบเสมือน Array ไม่สามารถระบุค่าที่เฉพาะเจาะจงได้เหมือน id

    เพิ่ม-ลบ class ที่มีชื่อว่า has-error
    $("#id_in_html").addClass("has-error"); //เพิ่ม class ภายใน tag html
    $("#id_in_html").removeClass("has-error"); //ลบ class ภายใน tag html

    //การ Post ไป controler
    var url = /*URL ที่ต้องการ*/;
    $.post(url, {
      controler_variable : html_data //Ex. stdId : $('#stdId').val();
    }, function(result) {
      var data = JSON.parse(result);
      //รายการที่จะให้ทำหลัง post และได้รับการตอบกลับมาแล้ว
      //Ex.
      $('#id_in_html').val(data)
    });

    //each loop
    var tmp;
    $.each(data,function(index) {
      $('#id_in_html').val(""); //กำหนดค่าใน id ให้ว่าง
      $('#id_in_html').val(this.data);
      tmp = $(this).val(); //นำค่าของ array index นั้น ๆ ใส่ลงในตัวแปร test
      $('#id_in_html2').val(test);
    });

    //each loop แบบ Array 2 มิติ
    var tmp;
    $.each(data,function(index) {
      $.each(data[index],function(key) {
        $('#id_in_html').val(""); //กำหนดค่าใน id ให้ว่าง
        $('#id_in_html').val(this.data);
        tmp = $(this).val(); //นำค่าของ array index นั้น ๆ ใส่ลงในตัวแปร test
        $('#id_in_html2').val(test);
      });
    });

    //if else
    if(condition-เงื่อนไข) {
      //รายการที่จะให้ทำ
    }else{
      //รายการที่จะให้ทำ
    }
    //Ex.
    if(chk_valid == 0) {
      return true;
    }else{
      return false;
    }

  });
<span><</span>/script>
              </code>
            </pre>
          </figure>
        </div>
      </div>
    </div>
  </div>
</div>



<div id="div_datepicker" style="display:none">
  <div class="panel" data-widget='{"draggable": "false"}'>
  	<div id="div_datepicker_panal_heading" class="panel-heading panel-primary">
      <div class="col-md-6" align="left">
        <h2>datepicker</h2>
      </div>
      <div class="col-md-6" align="right">
        <a id="button_close_datepicker" class="tooltips btn  btn-danger" title="" data-original-title="Close"><i class="ti ti-close"></i></a><center>
      </div>
    </div>
  	<div class="panel-body" style=" border: 1px solid #fafafa;">
      <div class="row">
        <div class="col-md-12">
          <b>Code in view.php</b>
          <br><br>
          <?php
            $date = date("d/m/Y");
            $date_str_replace = str_replace('/', '-', $date);
            $today = date("d/m/Y", strtotime($date_str_replace . "+543 years"));
            $today_str_replace = str_replace('/', '-', $today);
            $yesterday = date('d/m/Y',strtotime($today_str_replace . "-1 days"));
            $tomorrow = date('d/m/Y',strtotime($today_str_replace . "+1 days"));
          ?>
          <input type='text' class='form-control datePicker' data-date-language="th-th" name='hi_date' id="hi_date" placeholder="กรุณาใส่วันที เช่น <?php echo $yesterday;?>"  value=''>
          <br>
          <figure class="highlight">
            <pre>
              <code class="language-html" data-lang="html">
<b>ส่วนที่ต้องประกาศไว้บน headr ของไฟล์ view เพื่อให้ datepicker ของเราเป็นภาษาไทย</b> <br>
  <span><</span>script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.7.1/locales/bootstrap-datepicker.th.min.js"><span><</span>/script>

<b>Code in tag php  // ไว้ประกาศตัวแปร php ให้ tag input</b> <br>
  <span><</span><span>?</span>php
    $date = date("d/m/Y");
    $date_str_replace = str_replace('/', '-', $date);
    $today = date("d/m/Y", strtotime($date_str_replace . "+543 years"));
    $today_str_replace = str_replace('/', '-', $today);
    $yesterday = date('d/m/Y',strtotime($today_str_replace . "-1 days"));
    $tomorrow = date('d/m/Y',strtotime($today_str_replace . "+1 days"));
  ?>
<br>
<b>Code in tag html</b> <br>
  <span><</span>input type='text' class='form-control datePicker' data-date-language="th-th" name='hi_date' id="hi_date" placeholder="กรุณาใส่วันที เช่น <span><</span><span>?</span>php echo $yesterday;?>"  value=''>
  <br>
<b>Code in js // ไว้ประกาศ class datepicker</b> <br>
  <span><</span>script type="text/javascript">
    $(document).ready(function() {
      $(".datePicker").datepicker({ autoclose:true });
    });
  <span><</span>/script>
              </code>
            </pre>
          </figure>
        </div>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  $(document).ready(function() {
    $(".datePicker").datepicker({ autoclose:true });
  });
</script>



<div id="div_MVC_JQuery_JSON" style="display:none">
  <div class="panel" data-widget='{"draggable": "false"}'>
  	<div id="div_MVC_JQuery_JSON_panal_heading" class="panel-heading panel-primary">
      <div class="col-md-6" align="left">
        <h2>รับ/ส่ง ข้อมูลด้วย JQuery และ JSON</h2>
      </div>
      <div class="col-md-6" align="right">
        <a id="button_close_MVC_JQuery_JSON" class="tooltips btn  btn-danger" title="" data-original-title="Close"><i class="ti ti-close"></i></a><center>
      </div>
    </div>
  	<div class="panel-body" style=" border: 1px solid #fafafa;">
      <div class="row">
        <div class="col-md-12">
          <b>Code in view.php</b>
          <figure class="highlight">
            <pre>
              <code class="language-html" data-lang="html">
<span class="cpp">var</span> url = URL/output;                             //URL ที่จะเข้า function ใน controler
<span class="cpp">var</span> id3 = 0;
<span class="cr">$</span>.<span class="cb">post</span>(url, {
  id1 <span class="cb">: $</span>(<span class="cg">'#id1_in_html'</span>).<span class="cb">val</span>(),                 //ชื่อตัวแปรที่จะให้ controler : ค่าที่ต้องการจะนำเข้า
  id2 <span class="cb">: $</span>(<span class="cg">'#id2_in_html')</span>.<span class="cb">val</span>(),                 //ถ้าต้องการส่งตัวแปรมากกว่า 1 ตัว ต้องใส่ , ตามหลังของ id1
                                                  //ห้ามใส่ ; ตามหลัง function val() เด็ดขาด
  id3_to_controler : id3                          //ค่าที่จะนำเข้าสามารถใช้ตัวแปร javascript ได้
  }, <span class="cpp">function</span>(result){                              //function() เป็นส่วนหนึ่งของ $.post หมายถึงว่าให้ทำอะไรหลังจาก post ไปแล้ว
                                                  //ตัวแปร result คือข้อมูลที่ได้กลับมาจาก controler โดยข้อมูลจะอยู่ในรูปแบบของ JSON
  <span class="cpp">var</span> data = <span class="cy">JSON</span>.<span class="cb">parse</span>(result);                  //function JSON.parse(result) ใช้แปลงข้อมูลของตัวแปร result ที่อยู่ในรูปแบบของ JSON เป็น Array
                                                  //ตัวแปร data คือข้อมูลที่ถูกแปลงเป็น Array แล้ว สามารถนำไปใช้ได้เลย

  //สามารถนำ data มาใช้ได้ดังนี้ โดยสมมุติว่าได้รับค่า name จาก Controler

  //สามารถประมวลผลข้อมูลแบบ Array ได้ดังนี้
  <span class="cr">$</span>.<span class="cb">each</span>(data,<span class="cpp">function</span>(index){
    <span class="co">console</span>.<span class="cb">log</span>(<span class="cr">this</span>.<span class="cr">name</span>);                       //ใน $.each สามารถใช้ this ได้เพราะมันเข้าใจว่าข้อมูลที่มีอยู่คือตัวแปร data
  });
<script type="text/javascript">
  console.log();
</script>
  //ถ้าข้อมูลที่ได้มาเป็นเพียงแค่ค่า ๆ เดียว สามารถเขียนได้ดังนี้
  <span class="cb">$</span>(<span class="cg">'#name'</span>).<span class="cr">text</span>(data);                         //สมมุติว่าเรามี tag p ที่มี id ="name" หลังจากประมวลผลคำสั่งนี้แล้ว
                                                  //id="name" ของเราจะมีค่าตามที่ตัวแปร data ให้มา

  //ในบางครั้งเราจะสามารถใช้ data ได้เลย โดยไม่ต้องเขียน data.ชื่อตัวแปรใน array
  //เพราะค่าที่รับมาเพียงตัวเดียวจาก controler หลังจาก JSON.parse() แล้ว มันจะให้มาตัวเดียวเลย
  //ดังนั้น จงระมัดระวังในเรื่องของตัวแปรปกติ กับตัวแปร Array ด้วย
});//END $.post
              </code>
            </pre>
          </figure>
          <b>Code in controler.php</b>
          <figure class="highlight">
            <pre>
              <code class="language-html" data-lang="html">
<span class="cpp">function</span> <span class="cb">output</span>(){
  //การรับข้อมูลจากการ post ของ JQuery จะเหมือนการ post ของ html
  <span class="cr">$id1_in_controler</span> = <span class="cr">$this</span>-><span class="cr">input</span>->post(<span class="cg">'id1'</span>);
  <span class="cr">$id2_in_controler</span> = <span class="cr">$this</span>-><span class="cr">input</span>->post(<span class="cg">'id2'</span>);
  <span class="cr">$id3_in_controler</span> = <span class="cr">$this</span>-><span class="cr">input</span>->post(<span class="cg">'id3_to_controler'</span>);

  //สมสุมิว่าเรา Query ข้อมูล name จาก database แล้วเก็บลงในตัวแปร $data
  //จงจำไว้เสมอว่าข้อมูลที่ได้มาจาก database จะมาในรูปของ object "ไม่สามารถนำมาคำนวนได้"
  //$data->result(); เป็นการนำตัวแปร data ที่เป็น object มาแปลงเป็น Array

  //ในกรณีที่ต้องการปรับข้อมูลก่อนส่งออกไป view ต้องวน foreach ก่อน ดังนี้
  <span class="cpp">foreach</span>(<span class="cr">$data</span>->result() as <span class="cr">$key</span> => <span class="</span>">$value</span>){
    <span class="cpp">if</span>(<span class="cr">$value</span>-><span class="cr">name</span> == <span class="cg">"TSP"</span>){
      <span class="cr">$value</span>-><span class="cr">name</span> = <span class="cg">"TEAM#2"</span>;
    }
  }

  //ส่งข้อมูลออกจาก controler ไปให้ view
  <span class="cb">echo json_encode</span>(<span class="cr">$data</span>); //ในกรณีที่ data ใช้ result() ประมวลผลแล้ว
  <span class="cb">echo json_encode</span>(<span class="cr">$data</span>->result()); //ในกรณีที่ data ยังไม่ใช้ result() ประมวลผล

  //จงจำไว้ว่า json_encode จะเปลี่ยนข้อมูลของเราที่เป็น Array ใน controler ให้กลายเป็นรูปแบบของ JSON
  //จึงทำให้เราจำเป็นต้องใช้ JSON.parse(result) ใน view.php เพื่อแปลงข้อมูลกลับเป็น Array อีกครั้ง
}
              </code>
            </pre>
          </figure>
        </div>
      </div>
    </div>
  </div>
</div>
