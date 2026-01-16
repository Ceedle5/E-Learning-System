$(document).ready(() => {

	$('#finishButton').click(()=>{
		$('#deliveryModal').modal('show');
	})

	readFile('ProfilePic','picBase64','label1','picSize','picFileName','picFileType');
	readFile('IDCard','cardBase64','label2','cardSize','cardFileName','cardFileType'); 
	readDoc('Proof','proofBase64','proofLbl','proofSize','proofFileName','proofFileType'); 

	$("#prev-btn").hide();
	
	$('#wizard').smartWizard({
		selected: 0,
		transitionEffect: 'fade',
		toolbarSettings: {
			toolbarPosition: 'none',
			showNextButton: true, // show/hide a Next button
			showPreviousButton: true,
			labelFinish:'Submit Application'
		}		
		/*,
		keyNavigation:true, // Enable/Disable keyboard navigation(left and right keys are used if enabled)
		autoAdjustHeight:true, // Automatically adjust content height
		cycleSteps: false, // Allows to cycle the navigation of steps
		backButtonSupport: false,
,
		labelFinish:'Finish'
		*/
	});
		
	// External Button Events
	$("#reset-btn").on("click", function () {
		// Reset wizard
		$('#wizard').smartWizard("reset");
		return true;
	});

	$("#prev-btn").on("click", function () {
		// Navigate previous
		$('#wizard').smartWizard("prev");
		return true;
	});

	$("#next-btn").on("click", function () {
		// Navigate next
		$('#wizard').smartWizard("next");
		return true;
	});

	$("#wizard").on("leaveStep", function(e, anchorObject, stepNumber, stepDirection) {
		//return confirm("Do you want to leave the step "+stepNumber+"?");

		switch(stepNumber){
			case 0:
				// validateField('Gender');
				validateChosen('Gender');
				validateField('FirstName');
				validateField('MiddleName');
				validateField('LastName');
				validateField('BirthDate');
				// validateField('Nationality');
				validateChosen('Nationality');						
				// validateField('MaritalStatus');
				validateChosen('MaritalStatus');
				validateMobile('MobileNbr');
				validateField('Facebook');
				
				if($('#Nationality').val() == 'PH'){
					validateChosen('BProvince');
					validateChosen('BCity');
				}else if($('#Nationality').val() != 'PH' && $('#Nationality').val() != null){
					validateField('PlaceOfBirth');
				}
				
				if($('#MaritalStatus').val() == 1 || $('#MaritalStatus').val() == 5){
					validateField('SFirstName');
					validateField('SMiddleName');
					validateField('SLastName');	

					if($('#SFirstName').val() == '' || $('#SMiddleName').val() == '' || $('#SLastName').val() == ''){
						message('error','Please complete required fields!',3000);
						return false;
					}
				}
				
				if($('#Nationality').val()=='PH'){
					placeBirth = $('#BCity option:selected').text().concat($('#BProvince option:selected').text());
				}else{
					placeBirth = $('#PlaceOfBirth').val();
				}						
				
				if($('#Gender').val() == null
					|| $('#FirstName').val()== ''
					|| $('#MiddleName').val()== ''
					|| $('#LastName').val()== ''
					|| $('#BirthDate').val()== ''
					|| $('#Nationality').val()== null
					|| placeBirth == ''
					|| ($('#Nationality').val() == 'PH' && ($('#BProvince').val() == null || $('#BCity').val() == null))
					|| $('#MaritalStatus').val()== null
					|| $('#MobileNbr').val().replace(/\s/g,'').length != 11
					|| $('#Facebook').val()== 'facebook.com/'
				){
					message('error','Please complete required fields!',3000);
					return false;
				}else if ($('#MobileNbr').val().replace(/\s/g,'').length != 11){
					message('error','Invalid mobile number!',3000);
					return false;
				}else{
					
					processBasicInfo();
					$('#progress').css("width","20%");
					$('#progress').attr('aria-valuenow','20');								
				}

				break;
			
			case 1:
				//validateField('HouseNbr');
				validateField('Street');
				validateField('Landmark');

				validateChosen('Province');
				validateChosen('City');
				validateChosen('Barangay');
				validateChosen('HouseType');
				validateChosen('Ownership');
				validateChosen('AddrLength');
				validateChosen('IsPermanent');
				validateChosen('IsRehistrado');
				validateChosen('IsFamStays');
				validateChosen('DaysStays');

				if(	$('#Province').val() == null 
					|| $('#City').val() == null 
					|| $('#Barangay').val() == null
					|| $('#HouseType').val() == null
					|| $('#Ownership').val() == null
					|| $('#AddrLength').val() == null
					|| $('#IsPermanent').val() == null
					|| $('#IsRehistrado').val() == null
					|| $('#IsFamStays').val() == null
					|| $('#Street').val() == ''
					|| $('#Landmark').val() == ''
					|| $('#DaysStays').val() == null
				){
					message('error','Please complete required fields!',3000);
					return false;
				}else if($('#curAddLat').val() == '' || $('#curAddLng').val() == ''){
					message('error','Please show in the map your present address!',3000);
					return false;					
				}
				
				if($('#IsPermanent').chosen().val() == '2'){
					//validateField('PHouseNbr');
					//validateField('PStreet');

					validateChosen('PProvince');
					validateChosen('PCity');
					validateChosen('PBarangay');
					validateChosen('PHouseType');
					validateChosen('POwnership');
					validateChosen('PAddrLength');
					validateChosen('PDaysStays');
					
					//$('#PHouseNbr').val() == '' || $('#PStreet').val() == ''
					
					if( $('#PProvince').val() == null
						|| $('#PCity').val() == null
						|| $('#PBarangay').val() == null
						|| $('#PHouseType').val() == null
						|| $('#POwnership').val() == null
						|| $('#PAddrLength').val() == null
						|| $('#PDaysStays').val() == null
						
					){
						message('error','Please complete required fields!',3000);
						return false;
					}
				}

				processAddr();
				$('#progress').css({width:"30%"});
				$('#progress').attr('aria-valuenow','30');

				break;
			
			case 2:
				//MayAnak,AnakBilang,AnakEdad_1,AnakLevel_1,AnakWork_1
			
				validateChosen('MayAnak');
				if($('#MayAnak').val() == null){
					message('error','Please complete required fields!',3000);
					return false;
				}
				else if($('#MayAnak').val() == 'Meron'){
					//validateField('AnakBilang');

					var mgaAnak = [];
					var anakCount = parseInt($('#anakCount').val());
					//var declared = parseInt($('#AnakBilang').val());
					var counter = 0;
					for(a=1;a <= anakCount;a++)
					{
						if($('#AnakName_'+ a).val() != ''
							|| $('#AnakEdad_'+ a).val() != ''
							|| $('#AnakLevel_'+ a).val() != null
							|| $('#AnakWork_'+ a).val() != null
						){
							var anak = { name : $('#AnakName_'+ a).val() 
										,age  : $('#AnakEdad_'+ a).val()
										,level: $('#AnakLevel_'+ a).chosen().val()
										,work : $('#AnakWork_'+ a).chosen().val()
										};
							mgaAnak.push(anak);	
							counter += counter + 1;
							
						} else {
							validateField('AnakName_'+ a);
							validateField('AnakEdad_'+ a);
							validateChosen('AnakLevel_'+ a);
							validateChosen('AnakWork_'+ a);
							message('error','All fields are mandatory.',2000);
							return false;
						}
						
					}
					/*
					if(declared > anakCount){
						message('error','Kumpletuhin ang listahan ng mga anak.',3000);
						return false;
					}
					*/
					//if(anakCount>0){
						processAnak(mgaAnak,anakCount);	
					//}
											
				}
				$('#progress').css("width","40%");
				$('#progress').attr('aria-valuenow','40');
				
				break;
						
			case 3:

				for(a=1;a <= 1;a++){					
					validateField('RefName_'+a);
					validateChosen('RefRel_'+a);
					validateMobile('RefMobile_'+a);
					validateChosen('RefProvince_'+a);
					validateChosen('RefCity_'+a);
					validateChosen('RefBarangay_'+a);
				}
				
				if($('#RefMobile_1').val().replace(/\s/g,'').length != 11){
					message('error','Invalid mobile number!',3000);
					return false;
				}
			
				else if( $('#RefName_1').val() == '' || $('#RefMobile_1').val().replace(/\s/g,'').length != 11 || $('#RefRel_1').val() == null ||
					$('#RefProvince_1').val() == null || $('#RefCity_1').val() == null || $('#RefBarangay_1').val() == null){

					message('error','Please enter at least 1 Character Reference!',3000);
					return false;
				} else {
					
					var references = [];
					
					for(a=1;a <= 3;a++)
					{
						if($('#RefName_'+ a).val() != ''){
							var ref = {  name : $('#RefName_'+ a).val() 
										,mobile  : $('#RefMobile_'+ a).val().replace(/\s/g,'')
										,relationship: parseInt($('#RefRel_'+ a).chosen().val())
										,province : parseInt($('#RefProvince_'+ a).chosen().val())
										,city : parseInt($('#RefCity_'+ a).chosen().val())
										,barangay : parseInt($('#RefBarangay_'+ a).chosen().val())
										};
							references.push(ref);
						}						
					}
					
					processReference(references);	
					$('#progress').css("width","50%");
					$('#progress').attr('aria-valuenow','50');	
				}

				break;
			
			case 4:
	
				validateChosen('OrgMember');
				validateChosen('DealerAppl');
				validateChosen('SariliMotor');
				validateChosen('RGCRelative');
				validateChosen('OrgHelp');
				validateChosen('Purpose');
				validateChosen('DealerName');
				validateChosen('MotorDealer');
				validateChosen('MotorStatus');
				validateField('RGCRelativeName');
				validateField('OrgName');
				validateField('OtherPurpose');
				
				if( $('#OrgMember').val() == null
					|| ($('#OrgMember').val() == 'Yes' && ($('#OrgName').val() == '' || $('#OrgHelp').val() == null))
					|| $('#DealerAppl').val() == null 
					|| (['Approved','Disapproved'].includes($('#DealerAppl').val()) == true && $('#DealerName').val() == null)
					|| $('#SariliMotor').val() == null
					|| ($('#SariliMotor').val() == 'Meron'	&& ($('#MotorStatus').val() == null || $('#MotorDealer').val() == null))	
					|| $('#RGCRelative').val() == null 
					|| ($('#RGCRelative').val() == 'Meron' && $('#RGCRelativeName').val() == '')
					|| ($('#Purpose').val() == 'Others'	&& ($('#OtherPurpose').val() == ''))
				){

					message('error','Please complete required fields!',3000);
					return false;
				}
					
					
					var org = {OrgMember : $('#OrgMember').val(), OrgName : $('#OrgName').val(), OrgHelp: $('#OrgHelp').chosen().val()};
					var application = {DealerAppl : $('#DealerAppl').val(), DealerName : $('#DealerName').val()};
					var existingUnit = {SariliMotor : $('#SariliMotor').val(), 
										MotorStatus : $('#MotorStatus').val(), MotorDealer: $('#MotorDealer').chosen().val()};
					var rgcRelative = {RGCRelative : $('#RGCRelative').val(), RGCRelativeName : $('#RGCRelativeName').val()};				
					
					var purpose = {Purpose : $('#Purpose').val(), OtherPurpose : $('#OtherPurpose').val()};
					
					var json = {'organization': [org], 'application': [application], 
									'exisiting_unit': [existingUnit], 'rgc_relative': [rgcRelative], 'purpose': [purpose]};
					
					processOtherInfo(json);	
				

					$('#progress').css("width","60%");
					$('#progress').attr('aria-valuenow','60');
				break;
			
			case 5:
				//ProfilePic,GovtID,CardNbr,IDCardPic
				validateField('ProfilePic');
				validateChosen('GovtID');
				validateField('CardNbr');
				validateField('IDCard');

				if(uid == 0){
					if($('#ProfilePic').val() == ''){
						message('error','Please Upload Profile Picture!',3000);
						return false;
					} 

					if($('#GovtID').val() == null || $('#CardNbr').val() == null){
						message('error','Please complete required fields!',3000);
						return false;
					}

					if($('#IDCard').val() == ''){
						message('error','Please Upload Card Id!',3000);
						return false;
					}					
				}

				processPictures();

				$('#progress').css("width","70%");
				$('#progress').attr('aria-valuenow','70');
				break;
			
			case 6:
		
				validateChosen('Provider');
				validateChosen('SourceType');
				validateChosen('Occupation');
				validateField('NetPay');

				validateField('WHouseNbr');
				validateField('WStreet');
				validateChosen('WProvince');
				validateChosen('WCity');
				validateChosen('WBarangay');
				validateChosen('Industry');

				var fields = $('#inpOtherDtl').val().split(',');
				var val = 0;

				for(var x = 1; x < fields.length; x++){
					
					if($('#'+fields[x]).data('mandatory') == 1 && fields[x] != '0'){
						//$('#'+ids[i]).data('type')
						switch($('#'+fields[x]).data('type')){
							case 'option':
								validateChosen(fields[x]);
								break;
							case 'checkbox':
								validateChosen(fields[x]);
								break;
							default:
								validateField(fields[x]);
								break;
						}
						
						if($('#'+ fields[x]).val() == '' || ($('#'+ fields[x]).val() == null || $('#'+ fields[x]).val() == false){
							val += val + 1;
						}
					}
				}
		
				var fileChk = [null,'WALA'];
				
				var uid = <?php echo (isset($_GET['uid'])) ? intval(substr($this->input->get('uid'),1)) : 0; ?>				
				if(uid == 0){
					
					if( $('#Provider').val() == null || $('#SourceType').val() == null || $('#Occupation').val() == null || 
						$('#NetPay').val() == '' || $('#WHouseNbr').val() == '' || $('#WStreet').val() == '' || 
						$('#WProvince').val() == null || $('#WCity').val() == null || $('#WBarangay').val() == null  || val >0
						|| $('#Sideline').val() == null  || $('#ProofType').val() == null || $('#Industry').val() == null ||
						(fileChk.indexOf($('#ProofType').val()) === -1 && $('#proofBase64').val()=='')
						//(($('#ProofType').val() != null && $('#ProofType').val() != 'WALA') || $('#proofBase64').val()=='')
					){

						message('error','Please complete required fields!',3000);
						return false;
					}					
					
				}else{
					if( $('#Provider').val() == null || $('#SourceType').val() == null || $('#Occupation').val() == null || 
						$('#NetPay').val() == '' || $('#WHouseNbr').val() == '' || $('#WStreet').val() == '' || 
						$('#WProvince').val() == null || $('#WCity').val() == null || $('#WBarangay').val() == null  || val >0
						|| $('#Sideline').val() == null || $('#Industry').val() == null 
					){

						message('error','Please complete required fields!',3000);
						return false;
					}					
				}				

				if($('#offAddLat').val() == '' || $('#offAddLng').val() == ''){
					message('error','Please show in the map your office address!',3000);
					return false;					
				}
								
					var items = [];
					
					for(var x = 1; x < fields.length; x++)
					{
						if(fields[x] != '0'){
							var item = { fieldName : fields[x],fieldValue : $('#'+ fields[x]).val() };
							items.push(item);							
						}
								
					}						

				processLivelihood(items,1);

				$('#progress').css("width","80%");
				$('#progress').attr('aria-valuenow','80');
				break;
			
			case 7:

				//inpFamExp
				var ids = $('#inpFamExp').val().split(',');
				var val = 0;

				for(var x = 1; x < ids.length; x++){
					if(ids[x] != '0'){
						validateField(ids[x]);
						if($('#'+ids[x]).val() == ''){
							val += val + 1;
						}						
					}

				}
				
				if(val>0){
					message('error','Please complete required fields!',3000);
					return false;
				}else{
					var expenses = [];
					
					for(var x = 1; x < ids.length; x++)
					{
						if(ids[x] != '0'){
							var exp = { expenseID : ids[x].split('_')[1],amount : $('#'+ ids[x]).val().split(',').join(''), proof : null };
							expenses.push(exp);		
						}						
					}						

					processExpenses(expenses);

					$('#progress').css("width","90%");
					$('#progress').attr('aria-valuenow','90');	
					//$("#prev-btn").hide();
					//$("#prev-next").hide();
					//$('.clearfix').hide();							
				}

				break;
			
			case 8:
				$('#progress').css("width","100%");
				$('#progress').attr('aria-valuenow','100');
				break;
		}
	});	

	$("#wizard").on("showStep", function(e, anchorObject, stepNumber, stepDirection) {
		if(stepNumber > 0){
			$("#prev-btn").show();
		}else{
			$("#prev-btn").hide();
		}
	});
				
});
