<style>
  #upload_wraper {

  }
  #uploads_file_program {
    height: 400px;
    border: 2px dashed #65b9ff;
    cursor: pointer;
    overflow: auto;
    z-index: -10000;
  }
  .dz-hidden-input {
    z-index: 10000;
  }
  .fileprogram {
    margin: 10px;
    width: 140px;
    height: 150px;
  }
  .dz-filename {
    overflow: hidden;
  }
  .delete_file {
    opacity: 0;
    position: absolute;
    font-weight: bold;
    background-color: red;
    padding: 7px;
    padding-left: 15px;
    padding-right: 15px;
    border-radius: 100%;
    right: 10%;
    top: 0%;
  }
  .delete_file:hover {
    opacity: 0.9;
    cursor: pointer;
  }
</style>
<link rel="stylesheet" type="text/css" href="<?php echo base_url("jQCloud/jqcloud.css"); ?>"></link>
<!-- <button id="button_uploads_file_program">อัปโหลดไฟล์</button> -->
<div id="words_process" class="jqcloud" style="background-color: white;width: 100%; height: 800px;"></div>
<!-- <div id="preview_file">
  <div class="fileprogram grid_1">
    <span class="delete_file" data-dz-remove>X</span>
    <div class="dz-preview dz-file-preview">
      <div class="img_file"><center><img src="<?php echo base_url("dropzone/temp.png"); ?>" /></center></div>
      <div class="fileprogress blue"></div>
      <div class="dz-details">
        <center><div class="dz-filename"><span data-dz-name>aaa.php</span></div></center>
      </div>
    </div>
  </div>
</div> -->

<!-- <div id="dialog_uploads_file_program">
  <div id="uploads_file_program" class="" style="">
  </div>
</div> -->
<script src="<?php echo base_url("dropzone/dropzone.js"); ?>"></script>
<!-- <script src="https://code.jquery.com/jquery-3.2.1.js"></script> -->
<script src="<?php echo base_url("jQCloud/jqcloud-1.0.4.js"); ?>"></script>
<script>
  $(document).ready(function(){
    var word_array = <?php echo json_encode($words); ?>;
    $("#words_process").jQCloud(word_array);
  });
  $(document).ready(function(){
    $("#uploads_file_program").dropzone({
      url: "<?php echo base_url("index.php/OPPMS/test/test_cloc/input_file"); ?>",
      paramName: "file",
      clickable: true,
      createImageThumbnails: false,
      previewTemplate: $("#preview_file").html(),
      init : function(){
        var myDropzone = this;
        var filedata = <?php echo json_encode($filedata->result()); ?>;
        $.each(filedata,function(index){
          myDropzone.emit("addedfile", this);
          $(myDropzone.element).children().last().find(".delete_file").attr("data-fileid",this.id);
        });
      },
      success: function(element,response){
        var data = JSON.parse(response);
        $(element.previewTemplate).find(".delete_file").attr("data-fileid",data.id);
      },
      uploadprogress:function(element,progress){
        var myprogress = $(element.previewTemplate).find(".fileprogress").progressbar({
  				value: progress
  			});
        if(progress == 100){
          $(myprogress).remove();
        }
      },
      removedfile: function(element){
        var id = $(element.previewTemplate).find(".delete_file").data("fileid");
        $.ajax({
          url: "<?php echo base_url("index.php/OPPMS/test/test_cloc/remove_file"); ?>",
          type: "post",
          data: {
            id : id
          },
          dataType: "json",
          success: function(response){
            $(element.previewTemplate).remove();
          },
          error: function(err){
            console.log(err);
          }
        });
      }
    });



    $("#dialog_uploads_file_program").dialog({
      autoOpen: false,
			title: "อัปโหลดไฟล์โปรแกรม",
			modal: true,
			width: "80%",
      height: "600",
			buttons: [{
					text: "ปิด",
					click: function() {
						$( this ).dialog( "close" );
			}}]
		});
    $("#button_uploads_file_program").click(function(){
      $("#dialog_uploads_file_program").dialog("option", {modal: true}).dialog("open");
    });
  });
</script>
