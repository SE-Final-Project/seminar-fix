<?php 
/*
		Description for edit tamplate  
		Last Update By : Phakphum Sangsuri
		Last Update : 10/9/2560
*/
?>
<style>
	.sortabledialog { 
		list-style-type: none; 
		margin: 0; 
		padding: 0; 
		width: 60%; 
	}
	.sortabledialog li { 
		margin: 0 5px 5px 5px; 
		padding: 5px; 
		font-size: 1.2em; 
		height: 1.5em;
		background-color: #CCFFFF;
		border-radius: 5%;
	}
  </style>
<form id="edit_template" class="da-form">
	<div class="da-form-inline">
		<div class="da-form-row">
			<label>ชื่อเทมเพลต :</label>
				<div class="da-form-item">	
					<input id="nametemplateofedit" name="template_edit" type="text" placeholder="ชื่อเทมเพลต" value="<?php echo $all_in_template[0]->tmp_name; ?>" />
					<input id="idtemplate" type="hidden" value="<?php echo $all_in_template[0]->tmp_id ;?>" />
					<input class="da-button gray"  style="float: right; width: 25%;" type="button" value="เพิ่ม PSP" onclick="showaddpsp()"/>
				</div>
			
		</div>
		<div class="da-form-row" style="display: none;" id="viewaddpsp" >
			<label> กรุณาเลือก :</label>
				<div class="da-form-item">
					<select id="selectBoxdialog">
						
						<?php foreach($psp_type as $psp){ ?>
							<option value="<?php echo $psp->pspt_id ;?>"><?php echo $psp->pspt_name; ?></option>
						<?php } ?>
					</select>
					<img style="width: 8%; cursor:pointer;" src="<?php echo base_url()."images/icons/color/add.png";?>" onclick="addpsp()"/>
				</div>
				
		</div>
		<div class="da-form-row">
				<ul class="sortabledialog">
					<?php $i=1; foreach($all_in_template as $row){ if(isset($row->pspt_name)){?>
						<li>
							<?php echo $row->pspt_name; ?>
							<input type="hidden" value="<?php echo $row->pspt_id; ?>" name="type_psp"/>
							<img id="psp_<?php echo $i;?>" style="width: 7%; float: right; cursor: pointer;" src="<?php echo base_url()."images/icons/color/delete.png";?>" onclick="deletepsp(<?php echo $i;?>)" />
						</li>
					<?php ++$i;}} ?>
				</ul>
		</div>
	</div>
</div>
	<script>
	var count = 6;
  $(document).ready(function(){
	$('#edit_template').validate({ 
		rules: {
			template_edit: {
				required: true
			}
		}
	});
  
  });
  $(".sortabledialog").sortable();
  
		
  function showaddpsp(){
	 $("#viewaddpsp").slideToggle("slow");
  }
  
  function addpsp(){
	var SelectBox = document.getElementById("selectBoxdialog");
	var SelectedValue = SelectBox.options[SelectBox.selectedIndex].value;
	var SelectedName = SelectBox.options[SelectBox.selectedIndex].text;
	
	$(".sortabledialog").append("<li>"+SelectedName+"<input type='hidden' value='"+SelectedValue+"' name='type_psp'>"+
						    "<img id='psp_"+count+"'style='width: 7%; float: right; cursor: pointer;' src='<?php echo base_url();?>images/icons/color/delete.png'"+
							"onclick='deletepsp()'/> </li>");		
	++count;
	}
	
  function deletepsp(id){
	$("#psp_"+id).parent().remove();
  }
   
</script>