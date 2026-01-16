<?= $this->render('partial/header');?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-treegrid@0.3.0/css/jquery.treegrid.css">
<script src="https://cdn.jsdelivr.net/npm/jquery-treegrid@0.3.0/js/jquery.treegrid.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/bootstrap-table.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.6/dist/extensions/treegrid/bootstrap-table-treegrid.min.js"></script>

<div class="main-panel">
	<div class="content-wrapper">
		<div class="container-fluid">
			<div class="card mb-30">
				<div class="card-body pb-10">
					<div class="d-flex justify-content-between align-items-center mb-10">
							<h6 class="card-title mb-0"><b><font color= "red">System Menus</font></b></h6>
							<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-animation="bounce" data-target="#newModal">
							<i class="fa fa-plus-circle"></i> Add Menu</button>
					</div>
					<div class="table-responsive">					
						<table id="table" style="width: 100%" 
							class="table table-hover table-striped table-bordered dt-responsive nowrap"></table>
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
								<h6 class="m-0 p-0"><b><font color= "red">Menu Management</font></b></h6>
							</button>
						</div>
						<div data-parent="#accordion" id="collapse1" aria-labelledby="headingOne" class="collapse show">
							<div class="card-body">
																																
								<div class="form-row">
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="parent_id" class=""><b>Parent ID&nbsp;<font color="red">*</font></b></label>
											<select id="parent_id" data-mandatory="1" class="form-control chosen-select"></select>
										</div>
									</div>												
								</div>
								<div class="form-row">
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="menu_name" class=""><b>Menu Name&nbsp;<font color="red">*</font></b></label>
											<input id="menu_name" data-mandatory="1" type="text" maxlength="125" class="form-control">
                                            <input id="menu_id" type="hidden">
										</div>
									</div>
									<div class="col-md-3">
										<div class="position-relative form-group">
											<label for="icon" class=""><b>Icon&nbsp;<font color="red">*</font></b></label>
											<select id="icon" data-mandatory="1" class="form-control chosen-select"></select>
										</div>
									</div>
									<div class="col-md-3">
										<div class="position-relative form-group">
											<label for="sort_order" class=""><b>Sort Order&nbsp;<font color="red">*</font></b></label>
											<input id="sort_order" data-mandatory="1" value="0" type="text" class="form-control numberInput">
										</div>
									</div>									
								</div>
								<div class="form-row">
									<div class="col-md-9">
										<div class="position-relative form-group">
											<label for="path" class=""><b>Path&nbsp;<font color="red">*</font></b></label>
											<input id="path" data-mandatory="1" type="text" class="form-control">
										</div>
									</div>
									<div class="col-md-3">
										<div class="position-relative form-group">
											<label for="is_active" class=""><b>Status&nbsp;<font color="red">*</font></b></label>
											<select id="is_active" data-mandatory="1" class="form-control">
												<option value="1">Active</option>
												<option value="0">Inactive</option>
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
					<button class="btn btn-outline-primary saveButton" onclick="save()"><i class="fa fa-save"></i>&nbsp;Save</button>
					<button type="button" class="btn btn-secondary closeButton" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>	
	</div>
</div>

<script type="text/javascript">
var $table = $('#table');
$(function() {
	$('.chosen-select').chosen();
	$('.chosen-select-deselect').chosen({ allow_single_deselect: true });
	$('.closeButton').click(()=>{
		$('#newModal').modal('hide');
	})	

	getDropdown('icon', baseUrl() + 'menus_8055/icondropdown');
	getDropdown('parent_id', baseUrl() + 'menus_8055/dropdown');

	loadMenus();

	decimalNumberOnly('.numberInput')
	
	$table.on('click-row.bs.table', function (e, row, $element, field) {
		if (field === 'is_active') {
			view(row.menu_id)
			getDropdown('parent_id', baseUrl() + 'menus_8055/dropdown',row.parent_id);
		}  
	});	
});

 function statusFormatter(value, row, index) {
    if (value === 1) {
      return '<span class="label text-primary">Active&nbsp;&nbsp;<i class="fa fa-search text-primary"></i></span>';
    }
    return '<span class="label text-warning">Inactive&nbsp;&nbsp;<i class="fa fa-search text-warning"></i></span>';
  }
  
function save(){
	sendData('newModal', baseUrl() + 'menus_8055/save', function(response) {
		loadMenus();
		$('#newModal').modal('hide');
	});	
}

function view(id) {
	fetchData('newModal',baseUrl() + 'menus_8055/getDetail',{id:id})
}

// function loadMenus(){
// 	var url = baseUrl() + 'menus_8055/listmenu';
// 	var data = {};
// 	var callBack = function(d){
		
// 		if ($table.bootstrapTable) {
//             $table.bootstrapTable('destroy');
//         }
		
// 		$table.bootstrapTable({
// 		  data: d,
// 		  idField: 'menu_id',
// 		  showColumns: false,
// 		  columns: [
// 			{ field: 'menu_id', title: 'Menu ID' },
// 			{ field: 'menu_name', title: 'Menu Name' },
// 			{ field: 'is_active', title: 'Status', sortable: true, align: 'center', formatter: 'statusFormatter' }
// 		  ],
// 		  treeShowField: 'menu_name',
// 		  parent_idField: 'parent_id',
// 		  onPostBody: function() {
// 			var columns = $table.bootstrapTable('getOptions').columns;
// 			if (columns && columns[0][1].visible) {
// 			  $table.treegrid({
// 				treeColumn: 1,
// 				onChange: function() {
// 				  $table.bootstrapTable('resetView');
// 				}
// 			  });
// 			}
// 		  }
// 		});
// 	$('.fixed-table-loading').hide()	
// 	}
// 	ajax(url,data,callBack);		
//  } 

function loadMenus() {
    var url = baseUrl() + 'menus_8055/listmenu';
    var data = {};  // Add any necessary data if needed
    
    var callBack = function(d) {
        if ($table.bootstrapTable) {
            $table.bootstrapTable('destroy');
        }

        $table.bootstrapTable({
            data: d.data,  // Assuming data is wrapped in 'data' from your controller
            idField: 'menu_id',
            columns: [
                { field: 'menu_id', title: 'Menu ID' },
                { field: 'menu_name', title: 'Menu Name' },
                { field: 'is_active', title: 'Status', sortable: true, align: 'center', formatter: 'statusFormatter' }
            ],
            treeShowField: 'menu_name',
            parent_idField: 'parent_id',
            onPostBody: function() {
                var columns = $table.bootstrapTable('getOptions').columns;
                if (columns && columns[0][1].visible) {
                    $table.treegrid({
                        treeColumn: 1,
                        onChange: function() {
                            $table.bootstrapTable('resetView');
                        }
                    });
                }
            }
        });
        $('.fixed-table-loading').hide();
    };

    // Make a POST request
    $.post(url, data, callBack, 'json');
}




</script>

<?= $this->render('partial/bottomlayout_view');?>