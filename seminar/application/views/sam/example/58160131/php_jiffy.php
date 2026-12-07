<table>
  <?php foreach ($rs_preson_in_session->result() as $key => $value): ?>
    <tr>
      <td><?php echo $value->ps_ss_id; ?></td>
      <td><?php echo $value->ps_name; ?></td>
    </tr>
  <?php endforeach; ?>
</table>

