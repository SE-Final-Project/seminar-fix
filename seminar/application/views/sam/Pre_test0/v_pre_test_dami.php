<table  class="table table-striped" border="1" cellspacing="0" width="500" height="200">
<thead>
	<tr>
		<th>ชื่อ</th>		
	</tr>
</thead>
<tbody>
<?php foreach($name->result() as $value){?> 
	<tr >
		<td><?php echo $value->ps_name; ?></td>
		<td><?php echo $value->ss_year; ?></td>
	</tr>
	<?php } ?>
</tbody>
</table>
<input type="number">
<button>HIDE</button>
<button>SHOW</button>
<button>TOGGLE</button>
