$('[data-toggle="datepicker"]').datepicker();

function getLocation() {
	if (navigator.geolocation) {
		navigator.geolocation.getCurrentPosition(getPosition);
	}
}

function getPosition(position) {
	var lat  = position.coords.latitude;
	var lng = position.coords.longitude;
	$('#lat').val(lat);
	$('#lng').val(lng);	
}	
	
//$('#register').prop('disabled',false);		
getLocation();


$(document).ready(()=>{
	
	$('.clSpouse').hide();
	$('.clAnak').hide();
	$('.clOrgMember').hide();
	$('.clDealerPending').hide();
	$('.clExistingMotor').hide();
	$('.clRelative').hide();
	$('.clPermanent').hide();
	$('.clotherDtl').hide();
	$('.clForeignPlace').hide();
	$('.clBranch').hide();
	$('.clPurpose').hide();
	
	initializePhone('RefMobile_1');
	initializePhone('RefMobile_2');
	initializePhone('RefMobile_3');
	initializePhone('MobileNbr');
	initializeDate('BirthDate');
	initializeNum('NetPay');
	initializeNum('AnakEdad_1');
	
	$('#MaritalStatus').change(()=>{
		var val = $('#MaritalStatus').val();
		$('#Provider').empty();

		if(parseFloat(val) == 1 || parseFloat(val) == 5){
			$('.clSpouse').show();
			$('#Provider').append(	'<option value="" disabled selected>Select Income Provider</option>'+
									'<option value="P">Principal Borrower</option>'+
									'<option value="S">Spouse of Principal Borrower</option>'
								).trigger("chosen:updated");
		}else{
			$('.clSpouse').hide();
			$('#SFirstName').val('');
			$('#SMiddleName').val('');
			$('#SLastName').val('');
			$('#Provider').append(	'<option value="" disabled selected>Select Income Provider</option>'+
									'<option value="P" selected>Principal Borrower</option>'
								).trigger("chosen:updated");	
		}

	});
	
	$('#Provider').append(	'<option value="" disabled selected>Select Income Provider</option>'+
									'<option value="P" selected>Principal Borrower</option>'
								).trigger("chosen:updated");			
	
	changeEvent('MayAnak','clAnak',['Meron']);
	changeEvent('IsPermanent','clPermanent',['2']);
	changeEvent('OrgMember','clOrgMember',['Yes']);
	changeEvent('SariliMotor','clExistingMotor',['Meron']);
	changeEvent('DealerAppl','clDealerPending',['Approved','Disapproved']);
	changeEvent('RGCRelative','clRelative',['Meron']);			

	$('#regLoader').hide();
	
	$('.clInquire').click(()=>{
		$('#register').prop('disabled',false);
	});

	loadCountry();
	loadProvince('Province');
	loadProvince('PProvince');
	loadProvince('RefProvince_1');
	loadProvince('RefProvince_2');
	loadProvince('RefProvince_3');
	loadProvince('WProvince');
	loadProvince('BProvince');
	
	loadFamExp();
	loadGovtID('GovtID');
	loadTerm('Term');
	loadTime();
				
	$('#Nationality').change(()=>{
		if($('#Nationality').chosen().val()=='PH'){
			$('.clForeignPlace').hide();
			$('.clLocalPlace').show();
		}else{
			$('.clForeignPlace').show();
			$('.clLocalPlace').hide();
		}
	})
	
	$('#viewBranch').click(()=>{
		$('#branchModal').modal('show');
	})
	
	$('#BProvince').change(()=>{
		loadCity($('#BProvince').chosen().val(),'BCity');
	})			
	
	$('#Province').change(()=>{
		loadCity($('#Province').chosen().val(),'City');
		loadBranch($('#Province').chosen().val());
	})

	$('#City').change(()=>{
		loadBrgy($('#City').chosen().val(),'Barangay');
	})
	
	$('#PProvince').change(()=>{
		loadCity($('#PProvince').chosen().val(),'PCity');
	})

	$('#PCity').change(()=>{
		loadBrgy($('#PCity').chosen().val(),'PBarangay');
	})
	
	$('#RefProvince_1').change(()=>{
		loadCity($('#RefProvince_1').chosen().val(),'RefCity_1');
	})

	$('#RefCity_1').change(()=>{
		loadBrgy($('#RefCity_1').chosen().val(),'RefBarangay_1');
	})	
	
	$('#RefProvince_2').change(()=>{
		loadCity($('#RefProvince_2').chosen().val(),'RefCity_2');
	})

	$('#RefCity_2').change(()=>{
		loadBrgy($('#RefCity_2').chosen().val(),'RefBarangay_2');
	})	

	$('#RefProvince_3').change(()=>{
		loadCity($('#RefProvince_3').chosen().val(),'RefCity_3');
	})

	$('#RefCity_3').change(()=>{
		loadBrgy($('#RefCity_3').chosen().val(),'RefBarangay_3');
	})
	
	$('#WProvince').change(()=>{
		loadCity($('#WProvince').chosen().val(),'WCity');
	})

	$('#WCity').change(()=>{
		loadBrgy($('#WCity').chosen().val(),'WBarangay');
	})	
	
	$('#SourceType').change(()=>{
		loadOccupation($('#SourceType').chosen().val());
	})

	$('#Occupation').change(()=>{
		loadOccupationFields($('#SourceType').chosen().val(),$('#Occupation').chosen().val());
	})

	loadBrand();
	
	$('#RProvince').change(()=>{
		loadBranch($('#RProvince').chosen().val());
	})
	
	$('#Brand').change(()=>{
		loadModel($('#Brand').chosen().val(),$('#BranchCode').val(),'Model');
	})
	
	$('#Term').change(()=>{
		minDP();
	})
	
	$('#Model').change(()=>{
		minDP();
	})
	dpRange.oninput = function() {
		var bip = Math.abs($('#Model option:selected').data('bip'));
		var name = Math.abs($('#Term option:selected').data('name'));
		var rate = Math.abs($('#Term option:selected').data('rate'));
		
		var num = formatNumber(this.value);
		$('#desiredDP').html(num);
		$('#Downpayment').val(this.value);
		var emi = Math.ceil(((bip-this.value) * (1+((rate/12/100)*name)))/name);
		$('#emi').val(emi); 
		console.log(emi);
	}

	$('#PaymentTerms').change(()=>{
		if($('#PaymentTerms').val()==1){
			$('.clInstallment').hide();
		}else{
			$('.clInstallment').show();
		}
	})	

	$('#Purpose').change(()=>{
		if($('#Purpose').val()=='Others'){
			$('.clPurpose').show();
		}else{
			$('.clPurpose').hide();
		}
	})
		
	$('#saveFinancial').click(()=>{
		validateChosen('Provider');
		validateChosen('SourceType');
		validateChosen('Occupation');
		validateField('NetPay');

		validateField('WHouseNbr');
		validateField('WStreet');
		validateChosen('WProvince');
		validateChosen('WCity');
		validateChosen('WBarangay');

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
				
				if($('#'+ fields[x]).val() == '' || $('#'+ fields[x]).val() == false){
					val += val + 1;
				}
			}
		}

		if( $('#Provider').val() == null || $('#SourceType').val() == null || $('#Occupation').val() == null || 
			$('#NetPay').val() == '' || $('#WHouseNbr').val() == '' || $('#WStreet').val() == '' || 
			$('#WProvince').val() == null || $('#WCity').val() == null || $('#WBarangay').val() == null  || val >0
		){

			message('error','Please complete required fields!',3000);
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

		processLivelihood(items);		
	})	
		
	$('#saveApplication').click(()=>{

		validateField('Branch');
		validateChosen('Brand');
		validateChosen('Model');
		validateChosen('DeliveryMode');
		validateChosen('DeliveryTime');
		validateField('DeliveryDate');
		
		if($('#PaymentTerms').val()==2){
			validateChosen('Term');
		}

		if( $('#Branch').val() == '' 
			|| $('#Brand').val() == null 
			|| $('#Model').val() == null 
			|| $('#Term').val() == null 
			|| $('#DeliveryMode').val() == null 
			|| $('#DeliveryTime').val() == null 
			|| $('#DeliveryDate').val() == ''
			|| $('#DeliveryDate').val() == null 					
			|| $('#Downpayment').val() == '' 
			|| $('#Downpayment').val() == '0'
		){
			message('error','Please complete required fields!',3000);
			return false;
		} else{

			processUnitDetails();
		}				
	})
		
});

function populateOccupationFields(d){
	$('#otherDtl').html('');
	$('#inpOtherDtl').val('');
	
	if(d.length>0){
		$('.clotherDtl').show();
	}else{
		$('.clotherDtl').hide();
	}
	
	d.sort(function (a, b) {
		return a.sortOrder.localeCompare(b.sortOrder);
	});

	var ids = '0';
	
	for(i=0;i< d.length;i++){
		ids += ','+d[i].fieldName; 
		
			switch (d[i].inputType){
				case 'text':
					$('#otherDtl').append(textField(d[i].fieldName,d[i].label,d[i].isMandatory,d[i].inputType));
					break;
				case 'date':
					$('#otherDtl').append(dateField(d[i].fieldName,d[i].label,d[i].isMandatory,d[i].inputType));
					break;
				case 'option':
					$('#otherDtl').append(optionField(d[i].fieldName,d[i].label,d[i].outputData,d[i].isMandatory,d[i].inputType));
					break;
				case 'number':
					$('#otherDtl').append(numField(d[i].fieldName,d[i].label,d[i].isMandatory,d[i].inputType));	
					break;
				case 'float':
					$('#otherDtl').append(floatField(d[i].fieldName,d[i].label,d[i].isMandatory,d[i].inputType));
					break;
				case 'checkbox':
					$('#otherDtl').append(checkboxField(d[i].fieldName,d[i].label,d[i].outputData,d[i].isMandatory,d[i].inputType));
					break;				
			}
		
	}
	
	$('#inpOtherDtl').val(ids);	
}

function messageToApplicant(lcode){
	Swal.fire({
		  title: 'Congratulations! kayo ay nabigyan ng Special Privilege upang tumanggap ng mga Regalo, Big big Rebate at Give Aways sa pag-bili ninyo ng Motorsiklo sa ROPALI sa loob ng 30 days mula ngayon.',
		  icon: 'success',
		  text: "valid lamang ito hanggang May 31, 2020",
		  timer: 12000,
		  showConfirmButton: false,
		  timerProgressBar: true
		}).then((result) => {
			
			Swal.fire({
			  title: 'Para sa paniguradong availability ng model na napili ninyo, maari kayong mag bayad ng advance down payment na hindi bababa sa one thousand (1,000.00) pesos. Tignan ang mga listahan kung saan kayo pwedeng mag bayad ng advance payment.',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#D3D3D3',
			  confirmButtonText: 'Proceed',
			  cancelButtonText: 'Later'
			}).then((result) => {
			  if (result.value) {
					processLevel('Proceed');
					Swal.fire({
					  html:'<div class="main-card"><div class="card-body" style="margin-bottom:-20px;"><h5 class="card-title">Pay through Commericial Banks</h5><div class="row"><p><b>Account Name: ROPALI CORPORATION</b></p></div><div class="row"><p><b>LANDBANK Account: 0062-0363-03 </b></p></div><div class="row"><p><b>BDO Account: 00415-8015843</b></p></div></div><div class="card-body"><h5 class="card-title">Pay through Payment Centers</h5><div class="row"><p style="left:0px;"><b>Account Name: COUNTRY FUNDERS FINANCE CORPORATION (CFFC)</b></p></div><div class="row" style="margin-left:20px;"><p><b>Reference Number: '+lcode+'</b></p></div><div class="row" style= "margin-right:10px;"><div class="col-md-12" style= "margin-right:15px;"><img src="assets/images/centers/payment_centers.png" class="rounded" style="height:180px;"></div> </div></div>Note: CFFC is affiliate company of  ROPALI</div>',	
					  confirmButtonColor: '#3085d6',
					  confirmButtonText: 'Exit'
					}).then((result) => {
					  if (result.value) {
						  processLevel('Exit');
						  Swal.fire({
							  title: 'Maraming maraming Salamat po sa inyong pag tangkilik sa ROPALI Corporation.',
							  icon: 'success',
							  timer: 6000,
							  showConfirmButton: false,
							  timerProgressBar: true
							})
							
					  }
					})

			  }else if (result.dismiss === Swal.DismissReason.cancel) {
					processLevel('Later');
					thankYouMessage();
			  }
			})
		  
		})
					
}

function thankYouMessage(){
	  Swal.fire({
		  title: 'Maraming maraming Salamat po sa inyong pag tangkilik sa ROPALI Corporation!',
		  icon: 'success',
		  timer: 6000,
		  showConfirmButton: false,
		  timerProgressBar: true
		})	
}

function minDP(){
	
	var bip = Math.abs($('#Model option:selected').data('bip'));
	var name = Math.abs($('#Term option:selected').data('name'));
	var min = Math.abs($('#Term option:selected').data('min'));
	var base = Math.abs($('#Term option:selected').data('base'));
	var rate = Math.abs($('#Term option:selected').data('rate'));
	
	var rdp = base;
	if(bip>0 && name >0){
		var dp =  Math.ceil(((bip*min)/100))*100;
		var max = Math.floor(((bip*.5)/100))*100;
		if(dp>=base){
			rdp = dp;
		}
		
		$('#dpRange').attr("min",rdp);
		$('#dpRange').attr("max", max );
		$('#dpRange').val(rdp);
		$('#bip').val(bip);
		
		var emi = Math.ceil(((bip-rdp) * (1+((rate/12/100)*name)))/name);
		$('#emi').val(emi);
		console.log(emi);
		
		var num = formatNumber(rdp);
		$('#desiredDP').html(num);
		$('#Downpayment').val(rdp);
	}
	
}