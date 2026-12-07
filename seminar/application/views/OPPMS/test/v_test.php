<div class=''>
	<table>
		<thead>
			<tr>
				<th>Id Lang</th>
				<th>Name Lang</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($base_data->result() as $value){ ?>
					<tr>
						<td><?php echo $value->lang_id; ?></td>
						<td><?php echo $value->lang_name; ?></td>
					</tr>
			<?php }?>
		</tbody>
	</table>
</div>