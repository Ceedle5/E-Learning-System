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
						<h6 class="card-title mb-0"><b><font color="red">Menu Role Mapping</font></b></h6>
					</div>
					<div class="form-row">
						<div class="col-md-4">
							<div class="position-relative form-group">
								<label for="role" class=""><b>Role&nbsp;<font color="red">*</font></b></label>
								<select id="role" class="form-control chosen-select"></select>
							</div>
						</div>
						<!--	
						<div class="col-md-4">
							<div class="position-relative form-group">
								<label for="ModuleID" class=""><b>Module</b></label>
								<select id="ModuleID" class="form-control chosen-select"></select>
							</div>
						</div>	
						-->		
					</div>
					<div class="table-responsive">					
						<table id="table" style="width: 100%" class="table table-hover table-striped table-bordered dt-responsive nowrap"></table>
					</div>	
				</div>
			</div>

	</div>
</div>
			    
<script>
  var $table = $('#table');
  
  $(function() {
	$('.chosen-select').chosen();
	$('.chosen-select-deselect').chosen({ allow_single_deselect: true });
	
	getDropdown('role', baseUrl() + 'menurole/dropdown');  
	//getDropdown('ModuleID', baseUrl() + 'module/dropdown');  
    loadMenus()
	
	$('#role').change(()=>{
		$('#table').html('');		
		loadMenus();
	});

	//map button
	$table.on('click-row.bs.table', function (e, row, $element, field) {
		if (field === 'is_active') {
			save(row.menu_id, row.is_active === 1 ? 0 : 1);
		}  
	});
	
  });

  function statusFormatter(value, row, index) {
    if (value === 1) {
      return '<span class="label label-success">Mapped&nbsp;<i class="fa fa-link text-primary"></i></span>';
    }
    return '<span class="label label-default">Unmapped &nbsp;<i class="fa fa-cut text-warning""></i></span>';
  }
  
  function checkboxFormatter(value, row, index) {
      return {
        checked: row.is_active === 1
      };
   }

function save(menuId,isActive){
	let data = {role: $('#role').val(), menu_id	: menuId, is_active : isActive};
	
	let url = baseUrl() + 'menuRole/save';
	
	send(url,data,false,function(d){
		loadMenus();
	})
}

 function loadMenus(){
	var url = baseUrl() + 'menuRole/getMenus';
	var data = {role:$('#role').val()};
	var callBack = function(d){
		
		if ($table.bootstrapTable) {
            $table.bootstrapTable('destroy');
        }
		
		$table.bootstrapTable({
		  data: d,
		  idField: 'menu_id',
		  showColumns: false,
		  columns: [
			//{ field: 'ck', checkbox: false},
			{ field: 'menu_id', title: 'Menu ID' },
			{ field: 'menu_name', title: 'Menu Name' },
			{ field: 'is_active', title: 'Status', sortable: true, align: 'center', formatter: 'statusFormatter' }
		  ],
		  treeShowField: 'MenuName',
		  parentIdField: 'ParentID',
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
	$('.fixed-table-loading').hide()	
	}
	ajax(url,data,callBack);		
 } 
</script>
<?= $this->render('partial/bottomlayout_view');?>