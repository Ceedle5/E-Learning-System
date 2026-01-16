<?= $this->render('partial/header');?>

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="container-fluid">

							<div class="card mb-30">
								<div class="card-body pb-10">
								<div class="d-flex justify-content-between align-items-center mb-10">
										<h6 class="card-title mb-0">Price Matrix</h6>
										<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-animation="bounce" data-target="#newModal">
										<i class="fa fa-plus-circle"></i> Add New</button>
								</div>
								<div class="table-responsive">
								<table style="width: 100%;" id="mTable" class="table table-hover table-striped table-bordered dt-responsive nowrap">
									<thead>
										<tr>
											<th>Brand</th>	
											<th>Model Code</th>
											<th>Model Name</th>
											<th>Cash Price</th>
											<th>Installment Price</th>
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
					
					<div class="card">
						<div id="headingOne" class="card-header p-1" style="height:30px;">
							<button type="button" data-toggle="collapse" data-target="#collapse1" aria-expanded="true" 
									aria-controls="collapse1" class="text-left m-0 p-0 btn btn-link btn-block">
								<h6 class="m-0 p-0">Price Matrix</h6>
							</button>
						</div>
						<div data-parent="#accordion" id="collapse1" aria-labelledby="headingOne" class="collapse show">
							<div class="card-body">
																																
								<div class="form-row">
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="brand" class=""><b>Brand&nbsp;<font color="red">*</font></b></label>
											<select id="brand" data-mandatory="1" class="form-control chosen-select"></select>
										</div>
									</div>	
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="product_code" class=""><b>Model&nbsp;<font color="red">*</font></b></label>
											<select id="product_code" data-mandatory="1" class="form-control chosen-select"></select>
										</div>
									</div>												
								</div>
								<div class="form-row">
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="cash_price" class=""><b>Cash Price&nbsp;<font color="red">*</font></b></label>
											<input id="cash_price" data-mandatory="1" type="text" class="form-control numberInput">
										</div>
									</div>
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="installment_price" class=""><b>Installment Price&nbsp;<font color="red">*</font></b></label>
											<input id="installment_price" data-mandatory="1" type="text" class="form-control numberInput">
										</div>
									</div>
								</div>
								<div class="form-row">
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="downpayment" class=""><b>Minimum Downpayment&nbsp;<font color="red">*</font></b></label>
											<input id="downpayment" data-mandatory="1" type="text" class="form-control numberInput">
										</div>
									</div>
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="annual_addon_rate" class=""><b>Annual Add-on Rate&nbsp;<font color="red">*</font></b></label>
											<input id="annual_addon_rate" data-mandatory="1" type="text" class="form-control numberInput">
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
					<button type="button" class="btn btn-secondary closeButton" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>	
	</div>
</div>

<script type="text/javascript">

$(function() {
	$('.chosen-select').chosen();
	$('.chosen-select-deselect').chosen({ allow_single_deselect: true });
	$('.closeButton').click(()=>{
		$('#newModal').modal('hide');
	})	
	
	getDropdown('brand', baseUrl() + 'settings/datasets/dropdown',{category:'BRAND'});
	$('#brand').change(function(){
		getDropdown('product_code', baseUrl() + 'settings/products/dropdown',{brand:$('#brand').val()});
	})
	listData();
	

	decimalNumberOnly('.numberInput')
});

function save(){
	sendData('newModal', baseUrl() + 'settings/prices/save', function(response) {
		// Callback:
		listData();
	});	
}

function view(id) {
	fetchData('newModal',baseUrl() + 'settings/prices/getDetail',{id:id},true,function(data){
		getDropdown('product_code', baseUrl() + 'settings/products/dropdown',{brand:data.brand},function(){
			$('#product_code').val(data.product_code).trigger("chosen:updated");
		});	
	})
}

function listData(){
	if ($.fn.DataTable.isDataTable('#mTable')) {
		$('#mTable').DataTable().destroy();
	}

	$('#mTable').DataTable({
		"ajax":{
			"url": baseUrl() + 'settings/prices/listData',
			"type": "POST",
		},
		"processing":true,
		"serverSide":true,
		"searching": true,
		"columnDefs": [
			{"className": 'text-center', "targets":[0]},
		],
		"columns":[
			{"data": "brand_name"},
			{"data": "product_code"},
			{"data": "model_name"},
			{"data": "cash_price"},
			{"data": "installment_price"},
			{ "render": function(data, type, row) {
                    return `<center style="color:#16aaff"><i class="fa fa-search" onclick="view('${row.id}');"></i></center>`;
                } }
		],
	})	
}
</script>

<?= $this->render('partial/bottomlayout_view');?>