<button onclick="login()">login</button>
<script>
function login(){
	var usernameLog = "a";
	var passwordLog = "b";
	if(usernameLog != "" && passwordLog != ""){
		var check = check_id(usernameLog,passwordLog);
		console.log(check);
	}else{
		alert('F');
	}
}
function check_id(usernameLog,passwordLog){
	
	//var check = 500;
	var url = "<?php echo site_url()."/sam/TestMos/check_id"; ?>"
			$.post(url,{
				username : usernameLog,
				password : passwordLog
			},function(data){
				//data = JSON.parse(data);
				//console.log(data);
				check_data(data);
				
			});
	
}
function check_data(data){
	if(data == true){
		return true;
	}else{
		return false;
	}
}
</script>