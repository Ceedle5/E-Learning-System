function name_field_chars(char_code){

	if(char_code >= 33 && char_code <= 38){
		return false;
	}

	if(char_code >= 40 && char_code <= 44){
		return false;
	}

	if(char_code >= 46 && char_code <= 64){
		return false;
	}

	if(char_code >= 91 && char_code <= 96){
		return false;
	}

	if(char_code >= 123 && char_code <= 191){
		return false;
	}

	return true;
}


function CheckMobileNum(value, fld='') {
	var contact_no = value; //$("#MobileNbr").val();
	// console.log(contact_no)

	var contact_no_length = contact_no.toString().length;
	// var contact_no_string = contact_no.toString();
	var contact_no_initial = contact_no.substring(0, 1);

	// if(contact_no == ''){
	if(validateBlank(contact_no)){
		// console.log('blank contact');
		message_alert('warning', 'Invalid Mobile Number', fld);
		return false;
	}

	if(contact_no_length != 10 && contact_no_length != 0){
		message_alert('warning', 'Incomplete Mobile Number', fld);
		return false;
	}

	if(contact_no_initial != '9' && contact_no_length != 0){
		message_alert('warning','Your mobile number is invalid, please enter in this format: 9000000000', fld);
		return false;
	}

	// console.log('oks contact');
	return true;
}

function validateBlank(value){
	if(value == '' || value == undefined || value == null){
		return true;
	} else {
		if(value.toString().trim() == ''){
			return true;
		} else {
			return false;
		}
	}
}

function validateEmail(email){
	// returning true means invalid email pattern
	var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	if (!emailPattern.test(email)) {
		return true;
	}
	return false;
}

function generateKey(length=12, is_numeric=false) {
    let result = '';
    let characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    if(is_numeric){
    	characters = '0123456789';
    }
    const charactersLength = characters.length;
    let counter = 0;
    while (counter < length) {
      result += characters.charAt(Math.floor(Math.random() * charactersLength));
      counter += 1;
    }
    return result;
}

function convertImgToBase64(input, destination='', img_div='') {
	if(validateBlank(destination)){
		return false;
	}

	if (input.files && input.files[0]) {

		var reader = new FileReader();

		// if(docName == "ProfilePic"){
		// 	var thumbNail = '#updQuo1';
		// 	var imageLink = '#updQuo2';
		// }else if (docName == "IDCard"){
		// 	var thumbNail = '#updQuo3';
		// 	var imageLink = '#updQuo4';
		// }

		reader.readAsDataURL(input.files[0]);
		reader.onload = function(event) {

			const image = document.createElement('img');
			image.src = event.target.result;

			image.onload=function(e)
			{
				const canvas = document.createElement('canvas');
				const MAX_WIDTH = 300;
				const scaleSize = MAX_WIDTH / e.target.width;
				canvas.width = MAX_WIDTH;
				canvas.height = e.target.height * scaleSize;
				// canvas.width = canvas.naturalWidth;
				// canvas.height = canvas.naturalHeight;

				const ctx = canvas.getContext('2d');
				var string = canvas.toDataURL();

				ctx.drawImage(e.target, 0,0, canvas.width, canvas.height);

				const srcEncoded = ctx.canvas.toDataURL('image/jpeg');

				// console.log(srcEncoded);
				// return srcEncoded;
	 			$('#'+destination).val(srcEncoded);

	 			if(!validateBlank(img_div)){
	 				var img_html = '<img src="'+srcEncoded+'" height="150" width="225" class="img-thumbnail" />';
	 				$('#'+img_div).html(img_html);
	 			}

			}
			// image.src=file;
		}
	}
}

function getFormattedDate(date) {
	var year = date.getFullYear();

	var month = (1 + date.getMonth()).toString();
	month = month.length > 1 ? month : '0' + month;

	var day = date.getDate().toString();
	day = day.length > 1 ? day : '0' + day;

	return month + '/' + day + '/' + year;
}

$(document).ready(function(){

	$('body')
	.on('keydown keypress keyup', '.name-field', function(e){
		this.value = this.value.replace(/[^a-zA-Z '.-]/g, '')
	})
	.on('keydown keypress keyup', '.number-field', function(e){
		this.value = this.value.replace(/[^\d]/, '')
	})
	.on('keydown keypress keyup', '.currency-field', function(e){
		this.value = this.value.replace(/[^\d .]/, '')
	})
	.on('keydown keypress keyup', '.alphanumeric-field', function(e){
		this.value = this.value.replace(/[^a-zA-Z0-9 '.-]/g, '')
	})
	.on('keydown keypress keyup', '.contact-no-field', function(e){
		this.value = this.value.replace(/[^0-9 -]/g, '')
	});

});