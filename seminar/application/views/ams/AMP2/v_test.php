<html>

<form action="adddb" method="post">
	เพิ่ม
	<input type ="text" name="Name"  />	
	<input type="submit"  value="ตกลง	"  /> 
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
