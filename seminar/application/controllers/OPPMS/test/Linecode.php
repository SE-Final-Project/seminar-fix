<?php
	include_once("Oppms_controller.php");
    class Linecode extends OPPMs_Controller{
	//###########################################################################
	/*
		Funtion Name :SettingLanguage
		Creater : PIyapan Nansathid
		Last Edit By :  
		Last Update : 22/08/2558 
		Role : show Language
		Referent : -
		Variable : -
					
	*/
		function __construct(){
			parent:: __construct();
			$this->load->model('OPPMS/M_ppm_defect_type');
			$this->load->model('OPPMS/Da_ppm_language');
		}
		   
	//############################################################################		
    //###########################################################################
    /*
        Funtion Name : index
		Creater : Anupun Suwankornkij
		Last Edit By :  Anupun Suwankornkij
		Last Update : 20/10/2558
		Role : -
		Referent : -
		Variable : -				
    */
        public function index(){
			$this->output('OPPMS/test/v_linecode');
			
		}
		public function calLOC( ) {
			$result = array();
			
			foreach ($_FILES as $each => $item){
				if( !$_FILES[$each]["tmp_name"])
					$loc = 0;
				else
					$loc = $this->clocCTVersion02dot2($_FILES[$each]["tmp_name"], $_FILES[$each]["name"]);
				array_push($result, $loc);
			}
			echo json_encode($result);
		}
		
		/*protected function clocCT( $path ) {
			$data = file_get_contents($path,NULL,NULL);
			$convert = explode("\n", $data);

			$total_line = count($convert);
			$loc = 0;

			$star_comment = false;

			for ($i=0;$i<count($convert);$i++) {
				
				$cloc = preg_replace('/\s+/', '', $convert[$i]);
				
				if ( $star_comment ) {
					$pos = strpos($cloc, "");
					if ($pos !== false) {
						$star_comment = false;
						$cloc = substr($cloc,$pos+2);
					}
					else continue;
				}else {
					$pos = $pos = strpos($cloc, "");
					
					if ($pos !== false) {
						$star_comment = true;
						$cloc = substr($cloc,0,$pos);
					}
				}
				
				if ( $cloc == "") {
					continue;
				}elseif ( $cloc == "{" || $cloc == "}" || $cloc == "{ " || $cloc == "} ") {
					continue;
				}elseif ( $cloc[0] == "/" && $star_comment == true) {
					$star_comment = false;
					continue;
				}elseif ( $cloc[0] == "/") {
					continue;
				}elseif ( $cloc[0] == "/" && $cloc[1] == "/" ) {
					continue;
				}elseif ( ($cloc[0] == "{") && ($cloc[1] == "/") && ($cloc[2] == "/") ) {
					continue;
				}elseif ( ($cloc[0] == "}") && ($cloc[1] == "/") && ($cloc[2] == "/") ) {
					continue;
				}
				$loc++;
			}
			return $loc;
		}*/
		
		protected function clocCTVersion02dot2( $path, $name ) {
			$data = file_get_contents($path,NULL,NULL);
			$convert = explode("\n", $data);
			
			$new_name = explode('.', $name);
			$lastOrder = $new_name[1];
			
			switch($lastOrder) {
				case "c":
				case "cpp":$total_line = count($convert);
							$loc = 0;

							$star_comment = false;

							for ($i=0;$i<count($convert);$i++) {
								
								//$cloc = preg_replace('/\s+/', '', $convert[$i]);
								$convert[$i] = trim($convert[$i]);
								
								$convert[$i] = str_replace('\"', '', $convert[$i]);
								$convert[$i] = preg_replace('/\"([^\"]*?)\"/', '', $convert[$i]);
								
								if ( $star_comment ) {
									$pos3 = strpos($convert[$i], "*/");
									if ($pos3 !== false) {
										$star_comment = false;
										$convert[$i] = substr($convert[$i],$pos3+2);
									}
									else continue;
								}else {
									$pos = strpos($convert[$i], "/*");
									if ($pos !== false) {
										//$star_comment = true;
										$pos2 = strpos($convert[$i], "*/");
										if ($pos2 !== false) {
											$swap = substr($convert[$i],0,$pos);
											$swap2 = substr($convert[$i],$pos2+2);
											$convert[$i] = $swap.$swap2;
											$i = $i-1;
											continue;
										}else {
											$star_comment = true;
											$convert[$i] = substr($convert[$i],0,$pos);
										}
									}
								}
								
								if ( $convert[$i] == "" || $convert[$i] == " " || empty($convert[$i])) {
									continue;
								}elseif ( $convert[$i] == "{" || $convert[$i] == "}" || $convert[$i] == "{ " || $convert[$i] == "} ") {
									continue;
								}elseif ( $convert[$i][0] == "/" && $star_comment == true) {
									$star_comment = false;
									continue;
								}elseif ( $convert[$i][0] == "/" && $convert[$i][1] == "/" ) {
									continue;
								}elseif ( ($convert[$i][0] == "{") ){
									$clone = preg_replace('/\s+/', '', $convert[$i]);
									if($clone[1] == "/" && $clone[2] == "/")
										continue;
								}elseif ( ($convert[$i][0] == "}")) {
									$clone = preg_replace('/\s+/', '', $convert[$i]);
									if($clone[1] == "/" && $clone[2] == "/")
										continue;
								}
								$loc++;
							}
							
							return $loc;
							break;
				case "hpp":	
				case "h":	$total_line = count($convert);
							$loc = 0;

							$star_comment = false;

							for ($i=0;$i<count($convert);$i++) {
								
								//$convert[$i] = preg_replace('/\s+/', '', $convert[$i]);
								$convert[$i] = trim($convert[$i]);
								
								if ( $star_comment ) {
									$pos3 = strpos($convert[$i], "*/");
									if ($pos3 !== false) {
										$star_comment = false;
										$convert[$i] = substr($convert[$i],$pos3+2);
									}
									else continue;
								}else {
									$pos = $pos = strpos($convert[$i], "/*");
									if ($pos !== false) {
										//$star_comment = true;
										$pos2 = $pos2 = strpos($convert[$i], "*/");
										if ($pos2 !== false) {
											$swap = substr($convert[$i],0,$pos);
											$swap2 = substr($convert[$i],$pos2+2);
											$convert[$i] = $swap.$swap2;
										}else {
											$star_comment = true;
											$convert[$i] = substr($convert[$i],0,$pos);
										}
										
										//$convert[$i] = substr($convert[$i],0,$pos);
									}
								}
								
								$pos = $pos = strpos($convert[$i], "public:");
								if ($pos !== false) {
									if($convert[$i] != "public:") {
										$loc++;
									}
								}
								$pos = $pos = strpos($convert[$i], "protected:");
								if ($pos !== false) {
									if($convert[$i] != "protected:") {
										$loc++;
									}
								}
								$pos = $pos = strpos($convert[$i], "private:");
								if ($pos !== false) {
									if($convert[$i] != "private:") {
										$loc++;
									}
								}
									
								
								if ( $convert[$i] == "") {
									continue;
								}elseif ( $convert[$i][0] == "#") {
									continue;
								}elseif ( $convert[$i] == "{" || $convert[$i] == "}" || $convert[$i] == "{ " || $convert[$i] == "} ") {
									continue;
								}elseif ( $convert[$i][0] == "/" && $star_comment == true) {
									$star_comment = false;
									continue;
								}elseif ( $convert[$i][0] == "/" && $convert[$i][1] == "/" ) {
									continue;
								}elseif ( ($convert[$i][0] == "{") && ($convert[$i][1] == "/") && ($convert[$i][2] == "/") ) {
									continue;
								}elseif ( ($convert[$i][0] == "}") && ($convert[$i][1] == "/") && ($convert[$i][2] == "/") ) {
									continue;
								}
								$loc++;
							}
							
							return $loc;
							break;
				case "html":
				case "php":	$total_line = count($convert);
							$loc = $total_line;
							return $loc;
							break;
				case "C#":	break;
				case "html":break;
				case "js":	break;
			}
		}
		
		public function testSubStr() {
			//$word = "xxxdbc 3/* xxxxxxx */Xbfdfdfj";
			
			$x = "make.cpp";
			
			$b = explode(".",$x);
			//echo $b[1];
			
			$word = "x/* rtrt*/c bbbbb";
			
			$pos = strpos($word, "/*");
			if ($pos !== false) {
				
				$pos2 = $pos2 = strpos($word, "*/");
				if ($pos2 !== false) {
					//$cloc = substr($cloc,$pos2);
					$swap = substr($word,0,$pos);
					$swap2 = substr($word,$pos2+2);
					$word = $swap.$swap2;
				}else {
					$word = substr($word,0,$pos);
				}
				
				//$cloc = substr($cloc,0,$pos);
			}
			
			echo $swap.$swap2."<br>";
			
			$t = "aasdasd c/* bbbs";
			$pos = $pos = strpos($t, "/*");
			$t = substr($t,0,$pos);
			//echo $t;
			
			
			$xyz = "	};	// abcdef";
			$xyz = trim($xyz);
			$clone = preg_replace('/\s+/', '', $xyz);
			echo $clone[0].$clone[1].$clone[2]."<br>";
			
			$ccc = 'cout? << "Hello/* \"World /* " << endl2 << "/*********/" << endl3; /* m393 */';
			$h1 = "/*";
			$h2 = "*/";
			
			$ccc = preg_replace('//', '', $ccc);
			//$ccc = preg_replace('/"/*"/', '', $ccc);
			//$ccc = str_replace('\"', '', $ccc);
			//$ccc = preg_replace('/\"([^\"]*?)\"/', '', $ccc);
			
			echo $ccc."<br>";
			//echo $word;
			//$word = "//**********************";
		}
		public function balder(){
			//$data['v_showall']=$this->load->view("OPPMS/test/v_showsub",$data,true);
			$this->output("OPPMS/estimate/v_part_addition",$data);
			
		}
	}
?>