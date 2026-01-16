<?= $this->render('partial/header');?>

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="container-fluid">

							<div class="card mb-30">
								<div class="card-body pb-10">
								<div class="d-flex justify-content-between align-items-center mb-10">
										<h6 class="card-title mb-0"><b><font color= "red">List of Branches</font></b></h6>
										<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-animation="bounce" data-target="#newModal">
										<i class="fa fa-plus-circle"></i> Add New</button>
								</div>
								<div class="table-responsive">
								<table style="width: 100%;" id="mTable" class="table table-hover table-striped table-bordered dt-responsive nowrap">
									<thead>
										<tr>
											<th><b><font color= "red">Company</font></b></th>	
											<th><b><font color= "red">Branch Code</font></b></th>
											<th><b><font color= "red">Branch Name</font></b></th>
											<th><b><font color= "red">Address</font></b></th>
											<th><b><font color= "red">Province</font></b></th>
											<th><b><font color= "red">City</font></b></th>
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
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-body">				
				<div id="obBox">					
					<div class="card">
						<div id="headingOne" class="card-header p-1" style="height:30px;">
							<button type="button" data-toggle="collapse" data-target="#collapse1" aria-expanded="true" 
									aria-controls="collapse1" class="text-left m-0 p-0 btn btn-link btn-block">
								<h6 class="m-0 p-0">Branch Information</h6>
							</button>
						</div>
						<div data-parent="#accordion" id="collapse1" aria-labelledby="headingOne" class="collapse show">
							<div class="card-body">
																																
								<div class="form-row">
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="company_id" class=""><b>Company&nbsp;<font color="red">*</font></b></label>
											<select id="company_id" data-mandatory="1" class="form-control chosen-select"></select>
										</div>
									</div>
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="code" class=""><b>Branch Code&nbsp;<font color="red">*</font></b></label>
											<input id="code" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control" placeholder="Enter branch code here..">
										</div>
									</div>
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="name" class=""><b>Branch Name&nbsp;<font color="red">*</font></b></label>
											<input id="name" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control" placeholder="Enter branch name here..">
										</div>
									</div>
								</div>
								<div class="form-row">
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="address" class=""><b>Address</b></label>
											<input id="address" type="text" 
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control" placeholder="Enter branch code here..">
										</div>
									</div>
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="province" class=""><b>Province</b></label>
											<select id="province" class="form-control chosen-select"></select>
										</div>
									</div>
									<div class="col-md-4">
										<div class="position-relative form-group">
											<label for="city" class=""><b>City</b></label>
											<select id="city" class="form-control chosen-select"></select>
										</div>
									</div>
								</div>										
												
							</div>
						</div>
					</div>
							
				</div>
				<div class="float-right">
					<br>
					<button class="btn btn-outline-primary saveButton" onclick="save()"><i class="fa fa-save"></i>&nbsp;Save</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>	
	</div>
</div>

<script type="text/javascript">
$(function() {
	$('.chosen-select').chosen();
	$('.chosen-select-deselect').chosen({ allow_single_deselect: true });
	getDropdown('province',baseUrl() + 'settings/provinces/dropdown');
	listCompany();
	
	$('#province').change(function(){
		getDropdown('city',baseUrl() + 'settings/cities/dropdown',{province: $('#province').val()});
	})
	
	loadBranches();
});

function listCompany(){
	var url = baseUrl() + 'settings/companies/dropdown';
	getDropdown('company_id', url)		
}

function save(){
	sendData('newModal', baseUrl() + 'settings/branches/save', function(response) {
		// Callback:
		loadBranches();
	});	
}

function view(id) {
	fetchData('newModal',baseUrl() + 'settings/Branches/getDetail',{id:id})
}

function loadBranches(){
	if ($.fn.DataTable.isDataTable('#mTable')) {
		$('#mTable').DataTable().destroy();
	}
	
	$('#mTable').DataTable({
		"ajax":{
			"url": baseUrl() + 'settings/branches/listData',
			"type": "POST",
		},
		"processing":true,
		"serverSide":true,
		"searching": true,
		"columnDefs": [
			{"className": 'text-center', "targets":[0]},
		],
		"columns":[
			{"data": "company_name"},
			{"data": "code"},
			{"data": "name"},
			{"data": "address"},
			{"data": "province"},
			{"data": "city"},

			{ "render": function(data, type, row) {
                    return `<center style="color:red"><i class="fa fa-search" onclick="view('${row.id}');"></i></center>`;
                } }
		],
	})	
}

</script>

<?= $this->render('partial/bottomlayout_view');?>