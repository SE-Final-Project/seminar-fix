<style media="screen">
  td{
    border: solid 1px black;
    text-align: center;
    width: 35px;
    height: 20px;
    background-color: #FFFF;
    transition: border-color 0.5s,
      background-color .5s;
  }
  td:hover{
    border-color: green;
    background-color: lightblue;
  }
</style>
<table style="border: solid 1px black">
  <tr>
    <td>2</td>
    <td>9</td>
  </tr>
  <tr>
    <td>3</td>
    <td>16</td>
  </tr>
  <tr>
    <td>4</td>
    <td>25</td>
  </tr>
  <tr>
    <td>5</td>
    <td>?</td>
  </tr>
</table>


<br>

<table style="border: solid 1px black">
  <tr>
    <td colspan="6">6</td>
    <td rowspan="3">3</td>
  </tr><!--1-->
  <tr>
    <td colspan="2" rowspan="2">4</td>
    <td rowspan="5">5</td>
    <td colspan="3">3</td>
  </tr><!--2-->
  <tr>
    <td>1</td>
    <td>1</td>
    <td>1</td>
  </tr><!--3-->
  <tr>
    <td rowspan="3">3</td>
    <td rowspan="3">3</td>
    <td colspan="4">4</td>
  </tr><!--4-->
  <tr>
    <td rowspan="2">2</td>
    <td rowspan="2">2</td>
    <td rowspan="2">2</td>
    <td rowspan="4">4</td>
  </tr><!--5-->
  <tr>

  </tr><!--6-->
  <tr>
    <td colspan="3">3</td>
    <td colspan="3" rowspan="2">6</td>
  </tr><!--7-->
  <tr>
    <td rowspan="3">3</td>
    <td>1</td>
    <td>1</td>
  </tr><!--8-->
  <tr>
    <td colspan="4">4</td>
    <td>1</td>
    <td>1</td>
  </tr><!--9-->
  <tr>
    <td colspan="6">6</td>
  </tr><!--10-->
</table>

<table>
  <?php foreach ($rs_preson_in_session->result() as $key => $value): ?>
    <tr>
      <td><?php echo $value->ps_ss_id; ?></td>
      <td><?php echo $value->ps_name; ?></td>
    </tr>
  <?php endforeach; ?>
</table>
