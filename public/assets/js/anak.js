$(document).ready(() => {

		$('#anakCount').val(1);
		var anakCount = 1;		
		$("#addAnak").click(()=> {
			anakCount++;
			if(anakCount>20){
				return false;
			} else if(anakCount<=1){
				anakCount = 1;
			}
			
			$("#divAnak").append('<div class="form-row" id="divR'+anakCount+'">'
									+'<div class="col-md-3">'
										+'<div class="position-relative form-group">'
										+'	<label for="AnakName_'+anakCount+'" class="">'
										+'	<span>'+anakCount+'.&nbsp;</span>Pangalan ng Anak</label>'
										+'	<input id="AnakName_'+anakCount+'" onkeyup="javascript:this.value=alphabethCapital(this.value);" type="text" class="form-control">'
									+'	</div>'
									+'</div>'
									
									+'<div class="col-md-3">'
									+'	<div class="position-relative form-group">'
										+'	<label for="AnakEdad_'+anakCount+'" class="">Edad ng Anak (Taong Gulang)</label>'
										+'	<input id="AnakEdad_'+anakCount+'" type="text" class="form-control">'
									+'	</div>'
									+'</div>'

									+'<div class="col-md-3">'
										+'<div class="position-relative form-group">'
											+'<label for="AnakLevel_'+anakCount+'" class="">'
												+'Baitang sa Eskwela o Naabot sa Eskwela</label>'
											+'<select id="AnakLevel_'+anakCount+'" class="form-control chosen-select">'
												+'<option value="" selected disabled>-Select-</option>'
												+'<option value="9">Elementary Level</option>'
												+'<option value="7">High School Level</option>'
												+'<option value="3">College Level</option>'
												+'<option value="2">College Graduate</option>'
												+'<option value="13">Hindi nag-aaral</option>'
											+'</select>'
										+'</div>'
									+'</div>'										
									
									
									
									+'<div class="col-md-3">'
										+'<div class="position-relative form-group">'
											+'<label for="AnakWork_'+anakCount+'" class="">Nagtatrabaho na ba ang anak?</label>'
											+'<select id="AnakWork_'+anakCount+'" class="form-control chosen-select">'
												+'<option value="" selected disabled>-Select-</option>'
												+'<option value="1">Oo</option>'
												+'<option value="2">Hindi</option>'
											+'</select>'
										+'</div>'
									+'</div>'
									
								+'</div>');
					
			$('#anakCount').val(anakCount);
			initializeNum('AnakEdad_'+anakCount);

		});
		
		$("#removeAnak").click(()=> {
			if(anakCount<=1){
				anakCount = 2;
			}			
					
			$("#divR" + anakCount).remove();
			anakCount--;
			$('#anakCount').val(anakCount);
		});

});