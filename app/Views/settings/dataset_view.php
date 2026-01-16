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
				
					  <!-- Nav tabs -->
					  <ul class="nav flex-column flex-md-row nav-tabs" id="myTab" role="tablist">
						<li class="nav-item" role="presentation">
						  <a class="nav-link active" id="keyTab" data-bs-toggle="collapse" href="#collapseTab1" role="tab" aria-controls="collapseTab1" aria-expanded="true">Dataset Keys</a>
						</li>
						<li class="nav-item" role="presentation">
						  <a class="nav-link" id="valueTab" data-bs-toggle="collapse" href="#collapseTab2" role="tab" aria-controls="collapseTab2" aria-expanded="false">Dataset Values</a>
						</li>
					  </ul>
					  
					  <!-- Tab panes (Collapse content) -->
					  <div class="tab-content mt-0">
						<div class="collapse show" id="collapseTab1" data-bs-parent=".tab-content">
						  <div class="card card-body">
							
							<div class="card mb-30">
								<div class="card-body pb-10">
									<div class="d-flex justify-content-between align-items-center mb-10">
											<h6 class="card-title mb-0"><b><font color= "red">List of Dataset Keys</font></b></h6>
											<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-animation="bounce" data-target="#newKeys">
											<i class="fa fa-plus-circle"></i> Add New</button>
									</div>
									<div class="table-responsive">
										<table style="width: 100%;" id="keyTable" 
											class="table table-hover table-striped table-bordered dt-responsive nowrap">
											<thead>
												<tr>
													<th><b><font color= "red">Code</font></b></th>
													<th><b><font color= "red">Name</font></b></th>
													<th><b><font color= "red">Description</font></b></th>
													<th><b><font color= "red">Action</font></b></th>		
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
						<div class="collapse" id="collapseTab2" data-bs-parent=".tab-content">
						  <div class="card card-body">
							<div class="card mb-30">
								<div class="card-body pb-10">
									<div class="d-flex justify-content-between align-items-center mb-10">
											<h6 class="card-title mb-0"><b><font color= "red">List of Dataset Values</font></b></h6>
											<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-animation="bounce" data-target="#newValues">
											<i class="fa fa-plus-circle"></i> Add New</button>
									</div>
									<div class="form-row">
										<div class="col-md-4">
											<div class="position-relative form-group">
												<label for="keyid" class=""><b>Dataset Key</b>&nbsp;<font color="red">*</font></label>
												<select id="keyid" data-mandatory="1" class="form-control chosen-select"></select>
											</div>
										</div>								
									</div>
									<div class="table-responsive">
										<table style="width: 100%;" id="valueTable" 
											class="table table-hover table-striped table-bordered dt-responsive nowrap">
											<thead>
												<tr>
													<th><b><font color= "red">Code</font></b></th>
													<th><b><font color= "red">Name</font></b></th>
													<th><b><font color= "red">Category</font><b></th>
													<th><b><font color= "red">Action</font></b></th>		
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
					
                </div>
            </div>
		</div>
		
<div class="modal fade" id="newKeys" tabindex="-1" oncontextmenu="return false;" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-body">					
				<div class="card mb-30">
					<div class="card-body pb-10">
						<div class="d-flex justify-content-between align-items-center mb-10">
							<h6 class="card-title mb-0">Dataset Keys</h6>	
						</div>
								
						<div class="card-body">																						
							<div class="form-row">
								<div class="col-md-4">
									<div class="position-relative form-group">
										<label for="code" class=""><b>Code</b>&nbsp;<font color="red">*</font></label>
										<input name="id" type="hidden">
										<input id="code" type="text" data-mandatory="1"
											onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
									</div>
								</div>								
								<div class="col-md-8">
									<div class="position-relative form-group">
										<label for="name" class=""><b>Name</b>&nbsp;<font color="red">*</font></label>
										<input id="name" type="text" data-mandatory="1"
											onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
									</div>
								</div>
							</div>
							<div class="form-row">															
								<div class="col-md-12">
									<div class="position-relative form-group">
										<label for="address" class=""><b>Description</b></label>
										<textarea id="description" class="form-control"></textarea>
									</div>
								</div>
							</div>
							
						</div>
					
					</div>
				</div>
				<div class="float-right">
					<br>
					<button type="button" class="btn btn-primary saveButton" onclick="saveKeys()">Save</button>
					<button type="button" class="btn btn-secondary closeButton" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>	
	</div>
</div>

<div class="modal fade" id="newValues" tabindex="-1" oncontextmenu="return false;" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-body">					
				<div class="card mb-30">
					<div class="card-body pb-10">
						<div class="d-flex justify-content-between align-items-center mb-10">
							<h6 class="card-title mb-0">Dataset Values</h6>	
						</div>
								
						<div class="card-body">	
							<div class="form-row">
								<div class="col-md-4">
									<div class="position-relative form-group">
										<label for="category" class=""><b>Category</b>&nbsp;<font color="red">*</font></label>
										<select name="category" id="category" data-mandatory="1" class="form-control chosen-select"></select>
									</div>
								</div>								
							</div>						
							<div class="form-row">
								<div class="col-md-4">
									<div class="position-relative form-group">
										<label for="code" class=""><b>Code</b>&nbsp;<font color="red">*</font></label>
										<input id="id" type="hidden">
										<input id="code" type="text" data-mandatory="1"
											onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
									</div>
								</div>								
								<div class="col-md-8">
									<div class="position-relative form-group">
										<label for="name" class=""><b>Name</b>&nbsp;<font color="red">*</font></label>
										<input id="name" type="text" data-mandatory="1"
											onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control">
									</div>
								</div>
							</div>							
						</div>
					
					</div>
				</div>
				<div class="float-right">
					<br>
					<button type="button" class="btn btn-primary saveButton" onclick="saveValues()">Save</button>
					<button type="button" class="btn btn-secondary closeButton" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>	
	</div>
</div>

<script type="text/javascript">
  document.querySelectorAll('#myTab .nav-link').forEach(function(tab) {
    tab.addEventListener('click', function() {
      document.querySelectorAll('#myTab .nav-link').forEach(function(link) {
        link.classList.remove('active');
      });
      this.classList.add('active');
    });
  });
  
$(function() {
	$('.chosen-select').chosen();
	$('.chosen-select-deselect').chosen({ allow_single_deselect: true });
	
	listKeys()
	$('.closeButton').click(()=>{
		$('#newKeys').modal('hide');
		$('#newValues').modal('hide');
	})

	$('#valueTab').click(function(){
		getDropdown('category', baseUrl() + 'settings/datasetkeys/dropdown');
		getDropdown('keyid', baseUrl() + 'settings/datasetkeys/dropdown');
		listValues()
	})
	
	$('#keyTab').click(function(){
		//listKeys()
	})
	
	$('#keyid').change(function(){
		listValues()
	})	
	
})

function view(id,entity) {
	
	if(entity == 'datasetkeys'){
		fetchData('newKeys',baseUrl() + 'settings/'+entity+'/getDetail',{id:id})
		$('#newKeys').modal('show');
	}else if(entity == 'datasets'){
		fetchData('newValues',baseUrl() + 'settings/'+entity+'/getDetail',{id:id})
		$('#newValues').modal('show');
	}
}

function saveKeys(){
	sendData('newKeys', baseUrl() + 'settings/datasetkeys/save', function(response) {
		// Callback:
		listKeys();
	});	
}

function saveValues(){
	

	sendData('newValues', baseUrl() + 'settings/datasets/save', function(response) {
		// Callback:
		listValues();
	});	
}


function listKeys(){
	
	if ($.fn.DataTable.isDataTable('#keyTable')) {
            $('#keyTable').DataTable().destroy();
    }	
	$('#keyTable').DataTable({
		"ajax":{
			"url": baseUrl() + 'settings/datasetkeys/listData',
			"type": "POST",
		},
		"processing":true,
		"serverSide":true,
		"searching": true,
		"columns":[
			{"data": "code"},
			{"data": "name"},
			{"data": "description"},
			{ "render": function(data, type, row) {
                  

                    return `<center style="color:red">
								<i class="fa fa-search" 
                            style="color:red; cursor:pointer; transition: all 0.3s ease;" 
                            onmouseover="this.style.color='#b30000'; this.style.transform='scale(1.2)';" 
                            onmouseout="this.style.color='red'; this.style.transform='scale(1)';" 
                            onclick="view('${row.id}','datasetkeys')"></i>
                    </center>`;

                } }
			
		],
	})
}
function listValues(){
	
	if ($.fn.DataTable.isDataTable('#valueTable')) {
            $('#valueTable').DataTable().destroy();
    }	
	$('#valueTable').DataTable({
		"ajax":{
			"url": baseUrl() + 'settings/datasets/listData',
			"type": "POST",
			"data" : {category: $('#keyid').val()}
		},
		"processing":true,
		"serverSide":true,
		"searching": true,
		"columns":[
			{"data": "code"},
			{"data": "name"},
			{"data": "category"},
			{ "render": function(data, type, row) {

					return `<center style="color:red">
								<i class="fa fa-search" 
                            style="color:red; cursor:pointer; transition: all 0.3s ease;" 
                            onmouseover="this.style.color='#b30000'; this.style.transform='scale(1.2)';" 
                            onmouseout="this.style.color='red'; this.style.transform='scale(1)';" 
                            onclick="view('${row.id}','datasets')"></i>
                    </center>`;

                } }
			
		],
	})
}	
</script>
<?= $this->render('partial/bottomlayout_view');?>