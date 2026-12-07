
/*
กำหนดคลาสให้ required 
*/
window.ParsleyConfig = {
	  successClass: 'has-success'
	, errorClass: 'has-error'
	, errorElem: '<span></span>'
	, errorsWrapper: '<span class="help-block" ></span>'
	, errorTemplate: "<span></span>"
	, classHandler: function(el) {
		return el.$element.closest(".form-group");
	}
};

/*
window.ParsleyConfig = {
  errorClass: 'has-error',
  successClass: 'has-success',
  classHandler: function (ParsleyField) {
    return ParsleyField.$element.parents('.form-group');
  },
  errorsContainer: function (ParsleyField) {
    return ParsleyField.$element.parents('.form-group');
  },
  errorsWrapper: '<span class="help-block">',
  errorTemplate: '<div></div>'
}
*/


/*
รายละเอียด : ตรวจสอบให้ใส่ตัวเลขเท่านั้น
การใช้ :  onKeyPress="return Numbers(event)"
*/
function Numbers(e){
	var keynum;
	var keychar;
	var numcheck;
	if(window.event) {// IE
	  keynum = e.keyCode;
	}
	else if(e.which) {// Netscape/Firefox/Opera
	  keynum = e.which;
	}
	if(keynum == 13 || keynum == 8 || typeof(keynum) == "undefined"){
			return true;
	}
	keychar= String.fromCharCode(keynum);
	numcheck =  /^[0-9]*(\.?)[0-9]*$/; // อยากจะพิมพ์อะไรได้มั่ง เติม regular expression ได้ที่ line นี้เลยคับ
	//calc(); //ทำการคำนวนงบประมาณอัตโนมัติ

	return numcheck.test(keychar);
}


/*
รายละเอียด : ตรวจสอบให้ใส่ภาษาไทย
การใช้ :  onkeyup="isThaichar(this.value)"
*/
function isThaichar(str,obj){  
	var orgi_text="ๅภถุึคตจขชๆไำพะัีรนยบลฃฟหกดเ้่าสวงผปแอิืทมใฝ๑๒๓๔ู฿๕๖๗๘๙๐ฎฑธํ๊ณฯญฐฅฤฆฏโฌ็๋ษศซฉฮฺ์ฒฬฦ 0123456789๐๑๒๓๔๕๖๗๘๙";  
	var str_length=str.length;  
	var str_length_end=str_length-1;  
	var isThai=true;  
	var Char_At="";  
	for(i=0;i<str_length;i++){  
		Char_At=str.charAt(i);  
		if(orgi_text.indexOf(Char_At)==-1){  
			isThai=false;  
		}     
	}  
	if(str_length>=1){  
		if(isThai==false){  
			obj.value=str.substr(0,str_length_end);  
		}  
	}  
	return isThai; // ถ้าเป็น true แสดงว่าเป็นภาษาไทยทั้งหมด  
} //end fn isThaichar


/*
รายละเอียด : ตรวจสอบให้ใส่ภาษาอังกฤษ
การใช้ :  onkeyup="isEnglishchar(this.value)"
*/

function isEnglishchar(str,obj){     
	var orgi_text="abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890 ._-";     
	var str_length=str.length;     
	var str_length_end=str_length-1;  
	var isEnglish=true;  
	var Char_At="";  
	for(i=0;i<str_length;i++){  
		Char_At=str.charAt(i);  
		if(orgi_text.indexOf(Char_At)==-1){  
			isEnglish=false;  
		}     
	}  
	if(str_length>=1){  
		if(isEnglish==false){  
			obj.value=str.substr(0,str_length_end);  
		}  
	}     
	return isEnglish;   
}//end fn isEnglishchar

