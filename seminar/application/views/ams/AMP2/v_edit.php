<html>

<form action="editdb?id=<?php echo $id; ?>" method="post">
	แก้ไข
	<input type ="text" name="Name" value="<?php echo $name; ?>"  />	
	<input type="submit"  value="แก้ไข	"  /> 
</form>

<table border ="1">

<tr><td>ลำดับ</td>
<td>ชื่อ</td>
<td></td>
<td></td>
  
</tr>
<?php foreach($idname->result() as $row){?>
<tr>
<td> <?php echo $row->ID; ?></td>       
<td> <?php echo $row->Name; ?></td> 
<td> <a href="deletedb? id=<?php echo $row->ID;?>">ลบ </a> </td>
<td> <a href="showedit? id=<?php echo $row->ID;?> & name=<?php echo $row->Name; ?>">แก้ไข </a> </td>
</tr>
<?php } ?>
</table>
	
</html>
