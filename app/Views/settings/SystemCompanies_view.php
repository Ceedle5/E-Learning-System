<?= $this->render('partial/header');?>	
<style>
    .item{
        width:100%;
    }
    .avatar{
        border-radius:50%;
        border:3px solid #dc3545;
        width: 80px;
        height: 80px;
    }
</style>
		<div class="main-panel">
            <div class="content-wrapper">
                <div class="container-fluid">
				
					<div class="card mb-30">
						<div class="card-body pb-10">
							<div class="d-flex justify-content-between align-items-center mb-10">
									<h6 class="card-title mb-0"><b><font color="red">List of System Companies</font></b></h6>
									<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-animation="bounce" data-target="#newModal">
									<i class="fa fa-plus-circle"></i> Add New</button>
							</div>
							<div class="table-responsive">
								<table style="width: 100%;" id="mTable" 
									class="table table-hover table-striped table-bordered dt-responsive nowrap">
									<thead>
										<tr>
											<th><b><font color="red">Company Code</font></b></th>
											<th><b><font color="red">Company Name</font></b></th>
											<th><b><font color="red">Address</font></b></th>
											<th><b><font color="red">ZIP CODE</font></b></th>
											<th><b><font color="red">TIN</font></b></th>
									      <th><b><font color="red">Contact Person</font></b></th>
											<th><b><font color="red">Contact Number</font></b></th>
											<th><b><font color="red">Action</font></b></th>		
										</tr>
									</thead>
									<tbody>

									</tbody>										
								</table>
							</div>	
						</div>
					</div>
					
					
                </div>
            </div>
		</div>
		
<div class="modal fade" id="newModal" tabindex="-1" oncontextmenu="return false;" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" style="max-width: 50%;">
		<div class="modal-content">
			<div class="modal-body">				
				<div id="obBox">
					
					<div class="card mb-30">
						<div class="card-body pb-10">
						
							<div class="d-flex justify-content-between align-items-center mb-10">
								<h4 class="card-title mb-0"><b><font color="red">Company Profile</font></b></h4>	
							</div>
							<div class="card-body">	

							<div class="d-flex justify-content-between align-items-center mb-10">
								<h4 class="card-title mb-0"><b><font color="red">Company Identification</font></b></h4>	
							</div>

								<div class="form-row">
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="code" class=""><b>Company Code</b>&nbsp;<font color="red">*</font></label>
											<input id="id" type="hidden">
											<input id="code" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
										</div>
									</div>
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="name" class=""><b>Company Name</b>&nbsp;<font color="red">*</font></label>
											<input id="name" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
										</div>
									</div>

									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="tax_id_number" class=""><b>TIN</b>&nbsp;<font color="red">*</font></label>
											<input id="tax_id_number" type="text" 
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
										</div>
									</div> 	
								</div>

								
							<div class="d-flex justify-content-between align-items-center mb-10">
								<h4 class="card-title mb-0"><b><font color="red">Company Address Information</font></b></h4>	
							</div>


								<div class="form-row">
									<div class="col-md-6">
									<div class="position-relative form-group">
											<label for="address" class=""><b>Company Address</b>&nbsp;<font color="red">*</font></label>
											<input id="address" type="text" class="form-control">
										</div>
									</div>
									<div class="col-md-6">
									 <div class="position-relative form-group">
											<label for="zipcode" class=""><b>Zip Code</b>&nbsp;<font color="red">*</font></label>
											<input id="zipcode" type="int" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
										</div>
									</div>
	                    </div>

							  <div class="d-flex justify-content-between align-items-center mb-10">
								<h4 class="card-title mb-0"><b><font color="red">Contact Details</font></b></h4>	
						   	</div>

                       
								<div class="form-row">
									<div class="col-md-6">
									<div class="position-relative form-group">
											<label for="contact_person" class=""><b>Contact Person</b>&nbsp;<font color="red">*</font></label>
											<input id="contact_person" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
										</div>
									</div> 	
							
									<div class="col-md-6">
									<div class="position-relative form-group">
											<label for="contact_number" class=""><b>Contact Number</b>&nbsp;<font color="red">*</font></label>
											<input id="contact_number" type="text" 
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
										</div>
									</div>
									
								</div>
								
							</div>
						</div>
					</div>
				</div>

				<div class="float-right">
					<br>
					<button type="button" class="btn btn-outline-primary saveButton" onclick="save()">Save</button>
					<button type="button" class="btn btn-outline-primary closeButton" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>	
	</div>
</div>

<script type="text/javascript">
$(function() {
	listCompany()
	$('.closeButton').click(()=>{
		$('#newModal').modal('hide');
	})	
})

function save(){
	sendData('newModal', baseUrl() + 'settings/companies/save', function(response) {
		// Callback:
		listCompany();
	});	
}

function view(id) {
	fetchData('newModal',baseUrl() + 'settings/companies/getDetail',{id:id})
}

function listCompany(){
	
	if ($.fn.DataTable.isDataTable('#mTable')) {
            $('#mTable').DataTable().destroy();
    }	
	$('#mTable').DataTable({
		"ajax":{
			"url": baseUrl() + 'settings/companies/listDatatables',
			"type": "POST",
		},
		"processing":true,
		"serverSide":true,
		"searching": true,
		"columns":[
			{"data": "code"},
			{"data": "name"},
			{"data": "address"},
			{"data": "zipcode"},
			{"data": "tax_id_number"},
			{"data": "contact_person"},
			{"data": "contact_number"},
			
			{ "render": function(data, type, row) {
                    return `<center style="color:red"><i class="fa fa-search" onclick="view('${row.id}');"></i></center>`;
					

					
                } }
			
		],
	})
}	
</script>
<?= $this->render('partial/bottomlayout_view');?>