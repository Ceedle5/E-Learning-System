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
									<h6 class="card-title mb-0">List of Suppliers</h6>
									<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-animation="bounce" data-target="#newModal">
									<i class="fa fa-plus-circle"></i> Add New</button>
							</div>
							<div class="table-responsive">
								<table style="width: 100%;" id="mTable" 
									class="table table-hover table-striped table-bordered dt-responsive nowrap">
									<thead>
										<tr>
											<th>Code</th>
											<th>Name</th>
											<th>Address</th>
											<th>TIN</th>
											<th>Action</th>		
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
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-body">				
				<div id="obBox">
					
					<div class="card mb-30">
						<div class="card-body pb-10">
						
							<div class="d-flex justify-content-between align-items-center mb-10">
								<h6 class="card-title mb-0">Supplier Profile</h6>	
							</div>
									
							<div class="card-body">																						
								<div class="form-row">
									<div class="col-md-3">
										<div class="position-relative form-group">
											<label for="code" class=""><b>Code</b>&nbsp;<font color="red">*</font></label>
											<input id="id" type="hidden">
											<input id="code" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
										</div>
									</div>
									<div class="col-md-3">
										<div class="position-relative form-group">
											<label for="short_name" class=""><b>Short Name</b>&nbsp;<font color="red">*</font></label>
											<input id="short_name" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
										</div>
									</div>									
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="name" class=""><b>Supplier Name</b>&nbsp;<font color="red">*</font></label>
											<input id="name" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
										</div>
									</div>
								</div>
								<div class="form-row">															
									<div class="col-md-9">
										<div class="position-relative form-group">
											<label for="address" class=""><b>Address</b></label>
											<input id="address" type="text" class="form-control">
										</div>
									</div>
									<div class="col-md-3">
										<div class="position-relative form-group">
											<label for="zipcode" class=""><b>Zip Code</b></label>
											<input id="zipcode" type="text" class="form-control">
										</div>
									</div>
								</div>
								<div class="form-row">														
									<div class="col-md-9">
										<div class="position-relative form-group">
											<label for="contact_name" class=""><b>Contact Name</b></label>
											<input id="contact_name" type="text" class="form-control">
										</div>
									</div>
									<div class="col-md-3">
										<div class="position-relative form-group">
											<label for="contact_no" class=""><b>Contact Number</b></label>
											<input id="contact_no" type="text" class="form-control">
										</div>
									</div>
								</div>								
								<div class="form-row">														
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="tax_id_number" class=""><b>Tax ID Number</b></label>
											<input id="tax_id_number" type="text" class="form-control">
										</div>
									</div>
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="tax_category" class=""><b>Tax Category</b></label>
											<select id="tax_category" class="form-control chosen-select">
												<option value="" disabled selected>Select Option</option>
												<option value="VATEXEMPT">VAT EXEMPT</option>
												<option value="VATABLE">VATABLE</option>
											</select>
										</div>
									</div>
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="inventory_type" class=""><b>Inventory Type</b></label>
											<select id="inventory_type" class="form-control chosen-select">
												<option value="" disabled selected>Select Option</option>
												<option value="TRADE">TRADE</option>
												<option value="NONTRADE">NONTRADE</option>
											</select>
										</div>
									</div>									
								</div>																	

							</div>
						
						</div>
					</div>
					
				</div>
				<div class="float-right">
					<br>
					<button type="button" class="btn btn-primary saveButton" onclick="save()">Save</button>
					<button type="button" class="btn btn-secondary closeButton" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>	
	</div>
</div>

<script type="text/javascript">
$(function() {
	listData()
	$('.closeButton').click(()=>{
		$('#newModal').modal('hide');
	})	
	
})

function view(id) {
	fetchData('newModal',baseUrl() + 'settings/suppliers/getDetail',{id:id})
}

function save(){
	sendData('newModal', baseUrl() + 'settings/suppliers/save', function(response) {
		// Callback:
		listData();
	});	
}

function listData(){
	
	if ($.fn.DataTable.isDataTable('#mTable')) {
            $('#mTable').DataTable().destroy();
    }	
	$('#mTable').DataTable({
		"ajax":{
			"url": baseUrl() + 'settings/suppliers/listData',
			"type": "POST",
		},
		"processing":true,
		"serverSide":true,
		"searching": true,
		"columns":[
			{"data": "code"},
			{"data": "name"},
			{"data": "address"},
			{"data": "tax_id_number"},
			{ "render": function(data, type, row) {
                    return `<center style="color:#16aaff"><i class="fa fa-search" onclick="view('${row.id}');"></i></center>`;
                } }
			
		],
	})
}	
</script>
<?= $this->render('partial/bottomlayout_view');?>