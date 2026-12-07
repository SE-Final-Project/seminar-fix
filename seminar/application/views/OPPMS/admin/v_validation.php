
<div >


	
	<table>
			<thead>
				<tr>
					<th>ลำดับ</th>
					<th>ภาษา</th>
					<th>ดำเนินการ</th>
				</tr>	
			</thead>

			<tbody id="te">

				<tr>

				</tr>
			</tbody>
	</table>


</div>
<script type="text/javascript">
	$(document).ready(function() {
		 $.ajax({
		 	url: "<?php echo base_url();?>index.php/admin_vali/data_lang_type",
		 	type:'get',
		 	success: function(result){
        	alert("tea");
        		
    	},
    	error:function(){
    		alert("Error");
    	}

    });
	});
</script>
