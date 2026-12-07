 <!--<table border="1">
	<tr>
		<td>ps_id</td>
		<td>ps_code</td>
		<td>ps_name</td>
		<td>year</td>
	</tr>
	<?php 
		foreach($sms_person->result() as $row){	
	?>
	
	<tr>
		<td><?php echo $row->ps_id ;?></td>
		<td><?php echo $row->ps_code; ?></td>
		<td><?php echo $row->ps_name; ?></td>
		<td><?php echo $row->ss_year; ?></td>	
	</tr>
	<?php	} ?>
	
 </table>-->
 <style>
	td{
		border: solid 1px black;
	}
 </style>
 
 <script>
	$(document).ready(function() {
		
		get_std();
		
		function get_std(){
			$.post("<?php echo site_url()?>"+"/sam/Pre_test_petch/get_std_ajax",{
				
			}, function(result) {
				var data = JSON.parse(result);
				$('#table1_tbody').empty();
				$.each(data, function(index){
					$('#table1_tbody').append(
						"<tr>"+
							"<td>"+this.ps_code+"</td>"+
							"<td>"+this.ps_name+"</td>"+
						"</tr>"
					);
				});
			});
		}
		
	});
 </script>

<table style="display:block">
	<thead>
		<tr>
			<td>รหัสนิสิต</td>
			<td>ชื่อ</td>
		</tr>
	</thead>
	<tbody id="table1_tbody">
	
	</tbody>
</table>