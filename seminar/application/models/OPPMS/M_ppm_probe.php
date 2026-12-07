<?php
	/*
		Description for Controller/Model/View :
		Last Update By : Piyabut Normphachit
		Last Update : 03/15/2017
	*/
?>
<?php
	include_once('Da_ppm_probe.php');
	class M_ppm_probe extends Da_ppm_probe {

	//###########################################################################
    /*
        Funtion Name : GetAllPartAdditionWithProjectID
		Creater : Piyabut Normphachit
		Last Edit By :
		Last Update : 4/18/2017 3.32
		Role : get probe value
		Referent : -
		Variable :
    */
    public function GetAllPartAdditionWithProjectID(){
			$sql = "SELECT * FROM
			".$this->oppms->database.".ppm_parts_additions
			INNER JOIN ".$this->oppms->database.".ppm_psp ON ppm_parts_additions.pa_psp_id = ppm_psp.psp_id
			INNER JOIN ".$this->oppms->database.".ppm_program ON ppm_psp.psp_pg_id = ppm_program.pg_id
			INNER JOIN ".$this->oppms->database.".ppm_project ON ppm_project.pj_id = ppm_program.pg_pj_id
			WHERE ppm_project.pj_id = ?";
		  $query = $this->oppms->query($sql,array($this->pj_id));
			//echo $this->oppms->last_query();
			return $query;
		} // dfh_id4
	//###########################################################################
	//###########################################################################
		/*
		Funtion Name : GetPlanAddAndModifySize
		Creater : Piyabut Normphachit
		Last Edit By :
		Last Update : 4/18/2017 3.32
		Role : get probe value
		Referent : -
		Variable :
		*/
		public function GetPlanAddAndModifySize(){
			$sql = "SELECT pg_id,(psp_addition_e + psp_modify_e) as pams FROM
			".$this->oppms->database.".ppm_psp
			INNER JOIN ".$this->oppms->database.".ppm_program ON ppm_psp.psp_pg_id = ppm_program.pg_id
			INNER JOIN ".$this->oppms->database.".ppm_project ON ppm_project.pj_id = ppm_program.pg_pj_id
			WHERE ppm_project.pj_id = ?
			GROUP BY pg_id";
			$query = $this->oppms->query($sql,array($this->pj_id));
			//echo $this->oppms->last_query();
			return $query;
		} //
	//###########################################################################
	//###########################################################################
		/*
		Funtion Name : GetActualAddAndModifySize
		Creater : Piyabut Normphachit
		Last Edit By :
		Last Update : 4/18/2017 3.32
		Role : get probe value
		Referent : -
		Variable :
		*/
		public function GetActualAddAndModifySize(){
			$sql = "SELECT pg_id,(psp_addition_a + psp_modify_a) as aams FROM
			".$this->oppms->database.".ppm_psp
			INNER JOIN ".$this->oppms->database.".ppm_program ON ppm_psp.psp_pg_id = ppm_program.pg_id
			INNER JOIN ".$this->oppms->database.".ppm_project ON ppm_project.pj_id = ppm_program.pg_pj_id
			WHERE ppm_project.pj_id = ?
			GROUP BY pg_id";
			$query = $this->oppms->query($sql,array($this->pj_id));
			//echo $this->oppms->last_query();
			return $query;
		} //
	//###########################################################################

	//###########################################################################
		/*
		Funtion Name : GetActualHour
		Creater : Piyabut Normphachit
		Last Edit By :
		Last Update : 4/18/2017 3.32
		Role : get probe value
		Referent : -
		Variable :
		*/
		public function GetActualHour(){
			$sql = "SELECT pg_id,TIME_TO_SEC(psp_time_a)/3600 as t_hour FROM
			".$this->oppms->database.".ppm_psp
			INNER JOIN ".$this->oppms->database.".ppm_program ON ppm_psp.psp_pg_id = ppm_program.pg_id
			INNER JOIN ".$this->oppms->database.".ppm_project ON ppm_project.pj_id = ppm_program.pg_pj_id
			WHERE ppm_project.pj_id = ?
			GROUP BY pg_id";

			$query = $this->oppms->query($sql,array($this->pj_id));
			//echo $this->oppms->last_query();
			return $query;
		} //
	//###########################################################################

	//###########################################################################
		/*
		Funtion Name : GetAllProbe
		Creater : Piyabut Normphachit
		Last Edit By :
		Last Update : 4/18/2017 3.32
		Role : get probe value
		Referent : -
		Variable :
		*/
		//
		public function GetAllProbe(){
			$sql = "SELECT a.pg_id,TIME_TO_SEC(ppm_psp_a.psp_time_a)/3600 as t_hour ,(ppm_psp_a.psp_addition_a + ppm_psp_a.psp_modify_a) as aams ,
			(ppm_psp_a.psp_addition_e + ppm_psp_a.psp_modify_e) as pams,
			COALESCE(SUM(pa_a.pa_size_e),0) as PA , COALESCE(ppm_psp_a.psp_loc_base,0) as BA,
			COALESCE(ppm_psp_b.psp_modify_e,0) as M
			FROM ".$this->oppms->database.".ppm_parts_additions AS pa_a
			RIGHT JOIN ".$this->oppms->database.".ppm_psp AS ppm_psp_a ON pa_a.pa_psp_id = ppm_psp_a.psp_id
			RIGHT JOIN ".$this->oppms->database.".ppm_program AS a ON ppm_psp_a.psp_pg_id = a.pg_id
			LEFT JOIN ".$this->oppms->database.".ppm_program AS b ON a.pg_id = b.pg_pg_id
			LEFT JOIN ".$this->oppms->database.".ppm_psp AS ppm_psp_b ON b.pg_id = ppm_psp_b.psp_pg_id
			WHERE ";
			$numItems = count($arr);
			foreach ($this->pg_id as $key => $value) {
				if($key === 0) {
    			$sql = $sql."a.pg_id = ".$value." ";
  			}else{
					$sql = $sql." OR a.pg_id = ".$value;
				}
			}
			$sql = $sql." GROUP BY a.pg_id";
			$query = $this->oppms->query($sql,array());
			return $query;

		} //
	//###########################################################################

	//###########################################################################
		/*
		Funtion Name : GetBaseLocByPgID
		Creater : Piyabut Normphachit
		Last Edit By :
		Last Update : 4/18/2017 3.32
		Role : get probe value
		Referent : -
		Variable :
		*/
		public function GetBaseLocByPgID(){
			$sql = "SELECT psp_loc_a,psp_modify_e FROM
			".$this->oppms->database.".ppm_psp
			INNER JOIN ".$this->oppms->database.".ppm_program ON ppm_psp.psp_pg_id = ppm_program.pg_id
			WHERE ppm_program.pg_id = ?";

			$query = $this->oppms->query($sql,array($this->pg_id));
			//echo $this->oppms->last_query();
			return $query;
		} //
	//###########################################################################
	}
?>
