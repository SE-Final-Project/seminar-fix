<html>
<header>
</header>
<body>
<center>
<form action="assess_poppy/insert" method="post" >
ชื่อที่ใช้แสดง <input type="text" name="af_topic" value=""/><br>
ชื่อตามรายงาน <input type="text" name="af_name" value=""/><br>
รายละเอียด<input type="text" name="af_detail" value=""/><br>
คำชี้แจง <input type="text" name="af_explains" value=""/><br>
คำขึ้นต้นส่วน <select name="af_ts_id" id="af_ts_id" class="form-control">
			<?php foreach( $rssec->result() as $row){?>
			<option value="<?php echo $row->ts_id ;?>"><?php echo $row->ts_id ;?></option>
			<?php }?>	
		</select>
		
		<input type="submit"  value="ตกลง	"  />
</form>
<table border = "1" width = "100%">
	<thead>
		<th>ลำดับ</th>
		<th>รายการ</th>
		<th>วันที่ปรับปรุง</th>
		<th>เครื่องมือ</th>
	</thead>
	
	<?php $count = 1; 
		foreach( $rsass->result() as $row){
	?>
      <td> <?php echo $count ;?> </td>
      <td> <?php echo $row->af_name ;?> "-" <?php echo $row->af_topic ;?></td> 
      <td> <?php  echo $row->af_date; ?> </td>
      <td>ลบ</td>
	  <td>แก้ไข</td>

	<?php $count++; 
	}
	
	?>
	
</table>
</center>
</body>
</html>