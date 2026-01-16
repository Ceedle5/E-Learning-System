$(function() {
	$('.chosen-select').chosen();
	$('.chosen-select-deselect').chosen({ allow_single_deselect: true });
});	
		
function alphabethCapital(str){
	
	var exp = /^[\u00F1A-Za-z _]*[\u00F1A-Za-z][\u00F1A-Za-z _]*$/
	
	return str.toUpperCase().replace(/[^\A-Za-zÑñ ]/,'');
	
}

function alphabethOnly(str){
	
	var exp = /^[\u00F1A-Za-z _]*[\u00F1A-Za-z][\u00F1A-Za-z _]*$/
	
	return str.replace(/[^\A-Za-zÑñ ]/,'');
	
}		

function initializePhone(id){
	var cleavePhone = new Cleave('#'+id, {
		phone: true,
		phoneRegionCode: 'PH'
	});
}

function initializeDate(id){
	var cleavePhone = new Cleave('#'+id, {
		date: true,
		delimiter: '/',
		datePattern: ['m', 'd', 'Y']
	});
}

function initializeNum(id){
	var cleaveNum = new Cleave('#'+id, {
		numeral: true,
		numeralThousandsGroupStyle: 'thousand'
	});
}

function initializeFB(id){
	var cleavePhone = new Cleave('#'+id, {
		prefix: 'facebook.com',
		delimiter: '/',
		blocks: [12,35],
		uppercase: false
	});
}

function validateField(id){
	if ($('#'+id).val() == '') {
		$('#'+id).css({ border: '1px solid red' });
	}
	else {
		$('#'+id).css({ border: '' });
	}
}

function validateChosen(chosenId){
	if ($('#'+ chosenId).val() == null) {
		$('#'+ chosenId +'_chosen').css({ 'border': '1px solid red', 'border-radius': '.40rem' });
	}
	else {
		$('#'+ chosenId +'_chosen').css({ 'border': '', 'border-radius': '.25rem' });
	}
}

function validateMobile(id){
	mobile = $('#'+id).val();
	
	if (mobile.replace(/\s/g,'').length != 11) {
		$('#'+id).css({ border: '1px solid red' });
	}
	else {
		$('#'+id).css({ border: '' });
	}
}

function message(icon,message,duration){
	 const Toast = Swal.mixin({
		toast: true,
		position: 'top-center',
		showConfirmButton: false,
		timer: duration,
		timerProgressBar: true
	})

	Toast.fire({
		icon: icon,
		title: message
	})
	return false;		
}

function changeEvent(divSrc,closeOpen,param){
	$('#'+divSrc).change(()=>{
		var val = $('#'+divSrc).chosen().val();
		
		if(param.includes(val)){
			$('.'+closeOpen).show();
		} else {
			$('.'+closeOpen).hide();
		}
	});				
}


function loadDropdown(id,data,url){
	var callBack = function(d){
		$('#'+id).html('');
		$('#'+id).append('<option value="" selected disabled></option>');

		for(i=0;i< d.length;i++){
		   $('#'+id).append('<option value="'+d[i].id+'">'+d[i].name+'</option>');
		}
		
		$('#'+id).trigger("chosen:updated");	

	}
	ajax(url,data,callBack);		
}

function ajax(a,t,c){$.ajax({type:"POST",url:a,dataType:"JSON",data:t,success:function(a){c(a)}})}

function readFile(source,destination,label,destSize,destFile,fileType){
	
	var allowedFile = ['image/jpeg','image/png'];
	
	$('#'+source).change(function(){
		var file_data = $('#'+source).prop('files')[0];
		if(file_data != undefined) {
 
			if(allowedFile.includes(file_data.type)){
				
				var form_data = new FormData();
				$(this).next('#'+label).html(file_data.name);
				 
				convertToBase64(this,destination);
				form_data.append('#'+source, file_data);
				$('#'+destSize).val(file_data.size);
				$('#'+destFile).val(file_data.name);
				$('#'+fileType).val(file_data.type);
				
			} else {
			
				message('error','Attachment should be image file.',3000)
				$("#"+source).val('');
				$(this).next('#'+label).html('Choose file');
				return false;			
					
			}
			
		}		
	});		
}

function convertToBase64(evt,id) {
  var f = evt.files[0];
  var reader = new FileReader();

	reader.onload = function(e) {
		var binaryData = e.target.result;
		
		var image = new Image();
		  
		image.onload=function()
		{
			if(image.width > 520){var width = 520;} else {var width = image.width;}			  
			if(image.height > 680){var height = 680;} else {var height = image.height;}
			  
			var canvas=document.createElement("canvas");
			var context=canvas.getContext("2d");			  
			canvas.width=width;
			canvas.height=height;
			context.drawImage(image,0,0,image.width,image.height,0,0,canvas.width,canvas.height);
			  
			var base64String = canvas.toDataURL('image/jpeg', 1).replace('data:image/jpeg;base64,','');
			document.getElementById(id).value = base64String;				  
		}		
		image.src=binaryData;
		
	}

	reader.readAsDataURL(evt.files[0]);  
}

function readDoc(source,destination,label,destSize,destFile,fileType){
	
	var allowedFile = ['image/jpeg','image/png'];
	
	$('#'+source).change(function(){
		var file_data = $('#'+source).prop('files')[0];
		if(file_data != undefined) {
 
			if(allowedFile.includes(file_data.type)){
				
				var form_data = new FormData();
				$(this).next('#'+label).html(file_data.name);
				 
				docToBase64(this,destination);
				form_data.append('#'+source, file_data);
				$('#'+destSize).val(file_data.size);
				$('#'+destFile).val(file_data.name);
				$('#'+fileType).val(file_data.type);
				
			} else {
			
				message('error','Attachment should be image file.',3000)
				$("#"+source).val('');
				$(this).next('#'+label).html('Choose file');
				return false;			
					
			}
			
		}		
	});		
}

function docToBase64(evt,id) {
  var f = evt.files[0];
  var reader = new FileReader();

	reader.onload = function(e) {
		var binaryData = e.target.result;
		var base64String = window.btoa(binaryData);
		document.getElementById(id).value = base64String;			
	}

	reader.readAsBinaryString(evt.files[0]);  
}

function formatNumber(nStr){
	 nStr += '';
	 var x = nStr.split('.');
	 var x1 = x[0];
	 var x2 = x.length > 1 ? '.' + x[1] : '';
	 var rgx = /(\d+)(\d{3})/;
	 while (rgx.test(x1)) {
	  x1 = x1.replace(rgx, '$1' + ',' + '$2');
	 }
	 return x1 + x2;
}


