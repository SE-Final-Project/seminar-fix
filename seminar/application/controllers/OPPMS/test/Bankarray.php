<?php
	include_once("Oppms_controller.php");
    class Bankarray extends OPPMs_Controller{
		function index(){
			echo "	<html>
						<head>
						</head>
						<body>
							<form method='post' action='https://10.16.64.86/TSP56/index.php/OPPMS/test/a/b'>
							<input type='checkbox' name='test[]' value='kak'>
							<input type='checkbox' name='test[]' value='easy'>
							<input type='checkbox' name='test[]' value='dekpok'>
							<input type='checkbox' name='test[]' value='deknoise'>
							<select name='test2[]'>
								<option value='kak1'>kak1</option>
								<option value='kak2'>kak2</option>
								<option value='kak3'>kak3</option>
								<option value='kak4'>kak4</option>
								<option value='kak5'>kak5</option>
							</select>
							<select name='test2[]'>
								<option value='kak1'>kak1</option>
								<option value='kak2'>kak2</option>
								<option value='kak3'>kak3</option>
								<option value='kak4'>kak4</option>
								<option value='kak5'>kak5</option>
							</select>
							<input type='submit' >
							</form>
						</body>
					</html>
				 ";
		}
		function b(){
			echo "attribute of bank";
			echo "<pre>";
				print_r($this->input->post('test'));
			echo "</pre>";
			echo "<pre>";
				print_r($this->input->post('test2'));
			echo "</pre>";
		}
	}