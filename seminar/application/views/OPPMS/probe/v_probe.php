<style>
   td {
   text-align:center;
   }
   thead {
   font-weight:bold;
   }
   input {
   width: 100px;
   text-align: right;
   }
</style>

<div class="grid_3">
   <div class="da-panel-widget ppm_shadow">
      <div class="da-panel-content">
         <form style="padding-top:23px;" class="da-form" method="post" action="#">
         <!--	<fieldset class="da-form-inline"> -->
         <div id="" class="">
            <div class="da-form-row" style="padding-top: 0px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p></p>
               </div>
               <div class="da-form-col-2-8">
                  <p></p>
               </div>
               <div class="da-form-col-1-8">
                  <center>
                     <p> SIZE </p>
                  </center>
               </div>
               <div class="da-form-col-1-8">
                  <center>
                     <p> TIME </p>
                  </center>
               </div>
            </div>
            <!-- Add -->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Added Size (A):</p>
               </div>
               <div class="da-form-col-2-8">
                  <p>A = BA + PA</p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="A_SIZE" value="<?php echo $A; ?>" disabled>
               </div>
            </div>
            <!-- Estimated Proxy Size -->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Estimated Proxy Size (E):</p>
               </div>
               <div class="da-form-col-2-8">
                  <p>E = BA + PA + M</p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="E_SIZE" value="<?php echo $E; ?>" disabled>
               </div>
            </div>
            <!-- PROBE estimating basis used: (A, B, C, or D) -->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>PROBE estimating basis used: (A, B, C, or D) </p>
               </div>
               <div class="da-form-col-2-8">
                  <p> </p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="PROBE_SIZE" value="<?php echo $PROBE_size; ?>" disabled>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="PROBE_TIME" value="<?php echo $PROBE_time; ?>" disabled>
               </div>
            </div>
            <!-- Correlation: (r2)-->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p> Correlation:</p>
               </div>
               <div class="da-form-col-2-8">
                  <p>r<sup>2</sup> </p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="R_SIZE" value="<?php echo number_format(pow($r_size,2),4); ?>" disabled>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="R_TIME" value="<?php echo number_format(pow($r_time,2),4); ?>" disabled>
               </div>
            </div>
            <!-- Regression Parameters:-->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Regression Parameters:</p>
               </div>
               <div class="da-form-col-2-8">
                  <p> B<sub>0</sub> (size and time)</p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="B0_SIZE" value="<?php echo $b0_size; ?>" disabled>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="B0_TIME" value="<?php echo $b0_time; ?>" disabled>
               </div>
            </div>
            <!-- Regression Parameters:-->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Regression Parameters: </p>
               </div>
               <div class="da-form-col-2-8">
                  <p> B<sub>1</sub> (size and time)</p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" nname="B1_SIZE" value="<?php echo $b1_size; ?>" disabled>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="B1_TIME" value="<?php echo $b1_time; ?>" disabled>
               </div>
            </div>
            <!-- Projected Added and Modified Size (P):-->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Projected Added and Modified Size (P):</p>
               </div>
               <div class="da-form-col-2-8">
                  <p> P = B<sub>0size</sub> + B<sub>1size</sub> * E</p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="P_SIZE" value="<?php echo $P; ?>" disabled>
               </div>
            </div>
            <!-- Estimated Total Size (T): -->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Estimated Total Size (T): </p>
               </div>
               <div class="da-form-col-2-8">
                  <p>T = P + B - D - M + R </p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="T" value="<?php echo $T; ?>" disabled>
               </div>
            </div>
            <!-- Estimated Total New Reusable (NR):-->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Estimated Total New Reusable (NR):</p>
               </div>
               <div class="da-form-col-2-8">
                  <p>(sum of NR items) </p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="Reusable" value="<?php echo $reusable; ?>" disabled>
               </div>
            </div>
            <!-- Estimated Total Development Time: -->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Estimated Total Development Time: </p>
               </div>
               <div class="da-form-col-2-8">
                  <p> Time = B<sub>0time</sub> + B<sub>1time</sub> * E  </p>
               </div>
               <div class="da-form-col-1-8">
                  <p></p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="Time" value="<?php echo $Time; ?>" disabled>
               </div>
            </div>
            <!-- Prediction Range: -->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Prediction Range:</p>
               </div>
               <div class="da-form-col-2-8">
                  <p>  Range </p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="del_act" value="<?php echo $rang_size; ?>" disabled>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="del_act" value="<?php echo $rang_time; ?>" disabled>
               </div>
            </div>
            <!-- Upper Prediction Interval: -->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Upper Prediction Interval: </p>
               </div>
               <div class="da-form-col-2-8">
                  <p> UPI = P + Range</p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="del_act" value="<?php echo $upi_size; ?>" disabled>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="del_act" value="<?php echo $upi_time; ?>" disabled>
               </div>
            </div>
            <!-- Lower Prediction Interval-->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Lower Prediction Interval:</p>
               </div>
               <div class="da-form-col-2-8">
                  <p> LPI = P - Range  </p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="del_act" value="<?php echo $lpi_size; ?>" disabled>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="del_act" value="<?php echo $lpi_time; ?>" disabled>
               </div>
            </div>
            <!-- Prediction Interval Percent: -->
            <div class="da-form-row" style="padding-top: 14px;padding-left: 0px;padding-right: 0px;padding-bottom: 0px;">
               <div class="da-form-col-3-8">
                  <p>Prediction Interval Percent: </p>
               </div>
               <div class="da-form-col-2-8">
                  <p> </p>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="del_act" value="<?php echo $pip; ?>" disabled>
               </div>
               <div class="da-form-col-1-8">
                  <input type="text" name="del_act" value="<?php echo $pip; ?>"  disabled>
               </div>
            </div>
         </div>
         <!-- tab 1-->
      </div>
   </div>
</div>
