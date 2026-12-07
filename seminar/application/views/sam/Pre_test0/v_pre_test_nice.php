<table border="1">
	<tr>
		<td>ps_id</td>
		<td>ps_code</td>
		<td>ps_name</td>
		<td>year</td>
	</tr>
	<?php 
		foreach($person->result() as $row){	
	?>
	
	<tr>
		<td><?php echo $row->ps_id ;?></td>
		<td><?php echo $row->ps_code; ?></td>
		<td><?php echo $row->ps_name; ?></td>
		<td><?php echo $row->ps_year; ?></td>	
	</tr>
	<?php	} ?>
	
 </table>