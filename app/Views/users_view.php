<?= $this->render('partial/header');?>
<style>
	.modal-header { padding: .7rem; }
	.modal-fotter { padding: .7rem; }
	.dataTables_wrapper { padding-bottom: 0px; }
</style>

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="container-fluid">

							<div class="card mb-30">
								<div class="card-body pb-10">
									<div class="d-flex justify-content-between align-items-center mb-10">
										<h6 class="card-title mb-0"><b><font color= "red">List of Users</font></b></h6>
										<button type="button" class="btn btn-outline-primary waves-effect waves-light float-right mb-3" data-toggle="modal" data-animation="bounce" data-target="#usrModal">
										<i class="fa fa-plus-circle"></i> Add New User</button>
									</div>
									<div class="table-responsive">
										<table style="width: 100%;" id="uTable" 
											class="table table-hover table-striped table-bordered dt-responsive nowrap">
											<thead>
												<tr>
													<th><b><font color= "red"> Employee No</font></b></th>
													<th><b><font color= "red">Employee Name</font></b></th>
													<th><b><font color= "red">User Name</font></b></th>
													<th><b><font color= "red">Role</font></b></th>
													<th><b><font color= "red">Status</font></b></th>
													<th><b><font color= "red">Locked</font></b></th>
													<th><b><font color= "red">Action</font></b></th>
												</tr>
											</thead>
										</table>
									</div>	
								</div>	
							</div>
		
                   </div>
				</div>
			</div>

<div class="modal fade" id="usrModal" tabindex="-1" oncontextmenu="return false;" 
	role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-body">				
				<div id="obBox">
					<div class="card">
						<div class="card-body">

							<div class="form-row">
								<div class="col-md-4">
									<div class="position-relative form-group">
										<label for="user_role" class=""><b>Role&nbsp;<font color="red">*</font></b></label>
										<select id="user_role" data-mandatory="1" class="form-control chosen-select"></select>
									</div>
								</div>							
							</div>	
							<div class="form-row">
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="company" class=""><b>Company&nbsp;<font color="red">*</font></b></label>
										<select id="company" data-mandatory="1" class="form-control chosen-select"></select>
									</div>
								</div>
								<!--
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="default_branch" class=""><b>Branch&nbsp;<font color="red">*</font></b></label>
										<select id="default_branch" data-mandatory="1" class="form-control chosen-select"></select>
									</div>
								</div>
								-->
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="position" class=""><b>Position&nbsp;<font color="red">*</font></b></label>
										<select id="position" data-mandatory="1" class="form-control chosen-select"></select>
									</div>
								</div>	
								<!--
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="reports_to" class=""><b>Immediate Superior&nbsp;<font color="red">*</font></b></label>
										<select id="reports_to" data-mandatory="1" class="form-control chosen-select"></select>
									</div>
								</div>
								-->	
							</div>							
							<div class="form-row">
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="employee_no" class=""><b>Employee No&nbsp;<font color="red">*</font></b></label>
										<input id="employee_no" type="text" data-mandatory="1"
											onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control" 
											placeholder="Enter employee no here..">
										<input id="user_id" type="hidden">	
									</div>
								</div>
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="first_name" class=""><b>First Name&nbsp;<font color="red">*</font></b></label>
										<input id="first_name" type="text" data-mandatory="1"
											onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control" 
											placeholder="Enter first name here..">

									</div>
								</div>
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="middle_name" class=""><b>Middle Nme</b></label>
										<input id="middle_name" type="text" 
											onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control" 
											placeholder="Enter middlename here..">
									</div>
								</div>								
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="last_name" class=""><b>Last Name&nbsp;<font color="red">*</font></b></label>
										<input id="last_name" type="text" data-mandatory="1"
											onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control" 
											placeholder="Enter lastname here..">
									</div>
								</div>
							</div>	
							<div class="form-row">
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="email" class=""><b>Email&nbsp;<font color="red">*</font></b></label>
										<input id="email" type="text" data-mandatory="1" 
												class="form-control" placeholder=ex.jhondoe@gmail.com>
									</div>
								</div>
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="mobile_nbr" class=""><b>Mobile Number&nbsp;<font color="red">*</font></b></label>
										<input id="mobile_nbr" type="text" data-mandatory="1"
											class="form-control" placeholder="09*********" 
											onkeypress="return event.charCode >= 48 && event.charCode <= 57">
									</div>
								</div>
								<div class="col-md-3">
									<div class="position-relative form-group">
										<label for="user_name" class=""><b>User Name&nbsp;<font color="red">*</font></b></label>
										<input id="user_name" type="text" data-mandatory="1" data-uneditable="1"
											onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control" 
											placeholder="Enter username here..">
									</div>
								</div>								
								<div class="col-md-3 clPassword">
									<div class="position-relative form-group">
										<label for="user_password" class=""><b>Password</b></label>
										<input id="user_password" data-ignore="1" data-restricted="1" readonly type="text" class="form-control">
									</div>
								</div>
							</div>
														
						</div>
						
					</div>			
				</div>
				<div class="float-right">
					<br>
					<button class="btn btn-primary" id="saveUser" onclick="save()">Save</button>
					<button class="btn btn-primary" id="resetPassword" onclick="reset()">Initialize Password</button>
					<button type="button" class="btn btn-secondary closeButton" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>	
	</div>
</div>

<script type="text/javascript">
$(function() {
	$('#resetPassword').hide()
	$('.chosen-select').chosen();
	$('.chosen-select-deselect').chosen({ allow_single_deselect: true });
	$('.closeButton').click(function(){
		$('#usrModal').modal('hide')
		$('#resetPassword').hide()
		$('#saveUser').show()
	})
	
	getDropdown('position', baseUrl() + 'settings/datasets/dropdown',{category:'POSITION'});
	getDropdown('company', baseUrl() + 'settings/companies/dropdown');
	getDropdown('reports_to', baseUrl() + 'users/dropdown');
	getDropdown('user_role', baseUrl() + 'users/getUserRoles');
	
	$('#company').change(function(){
		getDropdown('default_branch', baseUrl() + 'settings/branches/dropdownByCompany',{company:$('#company').val()});
	})
	
	listUsers()
	
});

function save(){
	sendData('usrModal', baseUrl() + 'users/save', function(response) {
		$('#user_password').val(response.password)
		listUsers()
	});	
}

function view(id) {
	fetchData('usrModal',baseUrl() + 'users/getDetail',{id:id},true,function(d){
		getDropdown('default_branch', baseUrl() + 'settings/branches/dropdownByCompany',{company:d.company},d.default_branch);
		$('#user_password').val('');
	})
	$('#resetPassword').hide()
	$('#saveUser').show()
}

function initialize(id) {
	fetchData('usrModal',baseUrl() + 'users/getDetail',{id:id},true,function(d){
		getDropdown('default_branch', baseUrl() + 'settings/branches/dropdownByCompany',{company:d.company},d.default_branch);
		readOnly('usrModal', true)
	})
	$('#resetPassword').show()
	$('#saveUser').hide()
	
}

function reset(){
	send(baseUrl() + 'users/resetPassword',{id:$('#user_id').val()},true, function (response) {
		$('#user_password').val(response.password)			
	});
}

function listUsers(){
	if ($.fn.DataTable.isDataTable('#uTable')) {
            $('#uTable').DataTable().destroy();
    }	
	$('#uTable').DataTable({
		"ajax":{
			"url": baseUrl() + 'users/listData',
			"type": "POST",
		},
		"processing":true,
		"serverSide":true,
		"searching": true,
		"columns":[
			{"data": "employee_no"},
			{"data": "name"},		
			{"data": "user_name"},
			{"data": "role_name"},
			{
                "data": "is_active",
                "render": function(data, type, row, meta) {
                    return `<center><span>${(data === '1') ? 'Active' : 'Inactive'}</span><center>`;
                }
            },			
			{
                "data": "is_locked",
                "render": function(data, type, row, meta) {
                    return `<center><span class="${(data === '1') ? 'fa fa-lock text-danger' : 'fa fa-unlock text-success'}">${(data === '1') ? '&nbsp;Locked' : ''}</span></center>`;
                }
            },
			{ "render": function(data, type, row) {
                    
                   
					return `<center style="color:red">
								<i class="fa fa-search" 
                            style="color:red; cursor:pointer; transition: all 0.3s ease;" 
                            onmouseover="this.style.color='#b30000'; this.style.transform='scale(1.2)';" 
                            onmouseout="this.style.color='red'; this.style.transform='scale(1)';" 
                           onclick="view('${row.id}')"></i>&nbsp;&nbsp;

							<i class="fa fa-key" 
									style="color:red; cursor:pointer; transition: all 0.3s ease;" 
									onmouseover="this.style.color='#b30000'; this.style.transform='scale(1.2)';" 
									onmouseout="this.style.color='red'; this.style.transform='scale(1)';" 
									title="Initialize Password" onclick="initialize('${row.id}')">
								</i>

							
								

							</center>`;


                } 
			}			
		],
	})
}
</script>

<?= $this->render('partial/bottomlayout_view');?>