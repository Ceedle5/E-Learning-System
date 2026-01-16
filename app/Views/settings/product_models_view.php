<?= $this->render('partial/header');?> 

<div class="main-panel">
	<div class="content-wrapper">
		<div class="container-fluid">

			<div class="card mb-30">
				<div class="card-body pb-10">
					<div class="d-flex justify-content-between align-items-center mb-10">
						<h6 class="card-title mb-0"><b><font color="red"> List of Products </font></b></h6>
						<button type="  " class="btn btn-outline-primary" data-toggle="modal" data-animation="bounce" onclick="viewModal()">
							<i class="fa fa-plus-circle"></i> Add New</button>
					</div>
					<div class="table-responsive">
						<table style="width: 100%;" id="mTable" class="table table-hover table-striped table-bordered dt-responsive nowrap">
							<thead>
								<tr>
								<th><font color="red">Brand</font></th>
									<th><font color="red">Product type</font></th>
									<th><font color="red">Model code</font></th>
									<th><font color="red">Model name</font></th>
									<!-- <th><font color="red">Engine Number</font></th>
									<th><font color="red">Chassis Number</font></th> -->
									<th><font color="red">Action</font></th>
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

<!-- Modal for Adding New Product -->
<!-- Modal for Adding New Product -->
<div class="modal fade" id="newModal" tabindex="-1" oncontextmenu="return false;" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-body">
				<div id="obBox">
					<!-- modal card -->
					<div class="card">
						<div id="headingOne" class="card-header p-1" style="height:30px;">
							<button type="button" data-toggle="collapse" data-target="#collapse1" aria-expanded="true"
								aria-controls="collapse1" class="text-left m-0 p-0 btn btn-link btn-block">
								<h6 class="m-0 p-0"><b><font color="red">Product Information</font></b></h6>
							</button>
						</div>

						<div data-parent="#accordion" id="collapse1" aria-labelledby="headingOne" class="collapse show">
							<div class="card-body">

								<!-- Product Information Form -->
								<div class="d-flex justify-content-between align-items-center mb-10">
								<h4 class="card-title mb-0"><b><font color="red">Product Details:</font></b></h4>
								</div>

								<div class="form-row">
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="brand" class=""><b>Brand &nbsp;<font color="red">*</font></b></label>
											<input id="id" type="hidden" value="0">
											<select id="brand" data-mandatory="1" class="form-control chosen-select"></select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="product_type" class=""><b>Product Type&nbsp;<font color="red">*</font></b></label>
											<select id="product_type" data-mandatory="1" class="form-control chosen-select"></select>
										</div>
									</div>
								</div> 
								

								<div class="form-row">
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="code" class=""><b>Model Code&nbsp;<font color="red">*</font></b></label>
											<input id="code" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control"
												placeholder="Enter Model Code here..">
										</div>
									</div>
									<div class="col-md-6">
										<div class="position-relative form-group">
											<label for="name" class=""><b>Model Name&nbsp;<font color="red">*</font></b></label>
											<input id="name" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control"
												placeholder="Enter Model Name here..">
										</div>
									</div>

									<!-- <div class="col-md-3">
										<div class="position-relative form-group">
											<label for="chassis_num" class=""><b>Chassis Number&nbsp;<font color="red">*</font></b></label>
											<input id="chassis_num" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control"
												placeholder="Enter Chassis Number here..">
										</div>
									</div> -->
									<!-- <div class="col-md-3">
										<div class="position-relative form-group">
											<label for="engine_num" class=""><b>Engine Number&nbsp;<font color="red">*</font></b></label>
											<input id="engine_num" type="text" data-mandatory="1"
												onkeyup="javascript:this.value=this.value.toUpperCase()" class="form-control"
												placeholder="Enter Engine Number here..">
										</div>
									</div> -->
								</div>
								 
								<div class="d-flex justify-content-between align-items-center mb-10">
								<h4 class="card-title mb-0"><b><font color="red">Product Media:</font></b></h4>
								</div>
								
								<!-- Dynamic Color and Photo Table -->
								<table class="table table-bordered" id="colorPhotoTable">
									<thead>
										<tr>
											<th><b><font color= "red">Color</font></b></th>
											<th><b><font color= "red">Photo</font></b></th>
											<th><b><font color= "red">Preview</font></b></th>
											<th><b><font color= "red">Action</font></b></th>
										</tr>
									</thead>
									<tbody id="colorPhotoContainer">
										<!-- Dynamic rows will be appended here -->
									</tbody>
								</table>
								<!-- End of Dynamic Color and Photo Table -->

								<!-- Add New Colors and Photos Button -->
								<button type="button" class="btn btn-outline-primary" id="addColorPhotoRow">
									<i class="fa fa-plus-circle"></i> Add New Color and Photos
								</button>

							</div>
						</div>
					</div>

				</div>

				<div class="float-right">
					<button class="btn btn-outline-primary saveButton" onclick="save()"><i class="fa fa-save"></i>&nbsp;Save</button>
				   
					<button type="button" class="btn btn-outline-danger closeButton" data-dismiss="modal">Close</button>
				</div>

			</div>
		</div>
	</div>
</div>


<!-- Modal for viewing product details -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
	<div class="modal-content">
		<div class="modal-body">
			<center>
				<img id="modalImage" src="" class="img-fluid" alt="Full Image">
			</center>
			<h6><b>Colors and Photos:</b></h6>
			<table class="table table-bordered" id="colorPhotoTable">
				<thead>
					<tr>
						<th>Color</th>
						<th>Photo</th>
					</tr>
				</thead>
				<tbody id="colorPhotoContainer">
					<!-- Color and photo rows will be populated here -->
				</tbody>
			</table>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Close</button>
		</div>
	</div>
</div>
</div>


<!-- Modal for viewing the full image -->
<div class="modal fade modal-lg" id="imageModal" style="z-index:9999;"
tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
	<div class="modal-content">
		<div class="modal-body" style="height:450px; overflow-y:auto">
			<center>
				<img id="modalImage" src="" class="img-fluid" alt="Full Image">
			</center>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
		</div>						
	</div>
</div>
</div>


<script type="text/javascript">
	$(function() {
loadModels()
$('.closeButton').click(()=>{
	$('#newModal').modal('hide');
})	


// Initialize chosen-select for existing dropdowns
$('.chosen-select').chosen();
$('.chosen-select-deselect').chosen({ allow_single_deselect: true });

// Load dropdowns for brand, category, product type
getDropdown('brand', baseUrl() + 'settings/datasets/dropdown', { category: 'BRAND' });
getDropdown('product_type', baseUrl() + 'settings/datasets/dropdown', { category: 'PRODUCT_TYPE' });

// Add event listener for adding new color/photo row
$('#addColorPhotoRow').click(function() {
	addColorPhotoRow();
	console.log("clicked");
});


loadModels();
});

let colorRowIndex = 0; // Track index for unique IDs

function addColorPhotoRow(data) {
    colorRowIndex++; // Increment index for unique ID
	// $('#colorPhotoContainer').empty();
    // Add new row dynamically
    var newRow = `
        <tr class="color-photo-row">
            <td style="width: 180px;">
                <select id="color_${colorRowIndex}" class="form-control color-select dynamic-dropdown" data-mandatory="1" style="width: 100%;">
                    <!-- Populate color options here -->
                </select>
            </td>
            <td style="width: 280px;">
                <input type="file" id="file_${colorRowIndex}" class="form-control photo-input" onchange="convertToBase64(this)">
                <input type="hidden" class="photo-base64" id="base64_${colorRowIndex}">
                <input type="hidden" class="photo-extension" id="extension_${colorRowIndex}">
            </td>
            <td>
                <img src="" class="img-fluid photo-preview" style="display:none; width: auto; height: auto;">
            </td>

            <td style="width: 150px; text-align: center;">
				<button type="button" class="btn btn-outline-danger removeColorPhotoRow"
					style="cursor:pointer; transition: all 0.3s ease;"
					onmouseover="this.style.backgroundColor='#b30000'; this.style.transform='scale(1.1)';"
					onmouseout="this.style.backgroundColor='transparent'; this.style.transform='scale(1)';">
					<i class="fa fa-trash"></i>
				</button>
			</td>

			
        </tr>
    `;

    $('#colorPhotoContainer').append(newRow);
    getDropdown(`color_${colorRowIndex}`, baseUrl() + 'settings/datasets/dropdown', { category: 'PRODUCT_COLORS' });


    // Populate the image preview and base64 data (if applicable)
    if (data != null && data.length > 0) {
        data.forEach(item => {
            const row = $(`#color_${colorRowIndex}`).closest('tr');
            const imagePath = baseUrl() + item.image_path;

            // Set hidden values for base64 and extension
            row.find('.photo-base64').val(item.image_path); // Save image path as base64 (if needed)
            row.find('.photo-extension').val(item.image_path.split('.').pop()); // File extension

            // Show image preview
            row.find('.photo-preview').attr('src', imagePath).show();

			
			setTimeout(() => {
				$('#color_'+colorRowIndex).val(item.color_code).trigger("chosen:updated")
        	}, 1000);
       
		});
    }

    // Re-initialize chosen for the dynamically created dropdown
    initializeChosen();

    // Attach event listener for removing the row
    $('.removeColorPhotoRow').click(function() {
        $(this).closest('tr').remove();
    });
}

// add this to clear dropdowns, photo and text
$('#newModal').on('show.bs.modal', function (e) {
    $(this).find('input, select, textarea').val('');  // Clear all input fields
    $(this).find('input[type="file"]').val(null); // Clear file inputs
	$('.chosen-select').val('').trigger('chosen:updated');
	    $('#colorPhotoContainer img').attr('src', '');
});

    // Clear rows when modal opens (without adding a new row)
    $('#newModal').on('show.bs.modal', function () {
        $('#colorPhotoContainer').empty(); // Clears previous rows
        colorRowIndex = 0; // Reset index
    });


function convertToBase64(input) {
    let file = input.files[0];

    if (!file) return;

    let reader = new FileReader();
    reader.onload = function(e) {
        let base64Data = e.target.result.split(',')[1]; // Extract Base64
        let fileExtension = file.name.split('.').pop(); // Get file extension

        // Store Base64 and extension in hidden inputs
        let row = $(input).closest('tr');
        row.find('.photo-base64').val(base64Data);
        row.find('.photo-extension').val(fileExtension);

        console.log("Base64 Stored:", base64Data);  // Debugging
        console.log("Extension Stored:", fileExtension);

        // Display image preview
        row.find('.photo-preview').attr('src', e.target.result).show();
    };

    reader.readAsDataURL(file); // Convert to Base64
}



// Function to initialize chosen-select for dropdowns
function initializeChosen() {
	// Initialize chosen for newly appended rows
	$('.chosen-select').chosen({disable_search_threshold: 10});

	// When a color is selected, store the selected value
	$('.color-select').change(function() {
		var selectedColor = $(this).val();
		$(this).data('selected', selectedColor); // Store the selected color in data attribute
	});

	// After the row is appended and chosen is initialized, set the previously selected colors
	$('#colorPhotoContainer .color-photo-row').each(function() {
		var selectedColor = $(this).find('.color-select').data('selected');
		if (selectedColor) {
			$(this).find('.color-select').val(selectedColor).trigger('chosen:updated');  // Set the selected color
		}
	});
}

// Function to preview the selected photo
function previewPhoto(input) {
	var reader = new FileReader();
	reader.onload = function(e) {
		$(input).closest('tr').find('.photo-preview').attr('src', e.target.result).show();
	}
	reader.readAsDataURL(input.files[0]);
}


</script>
<script>


function save() {
    let productInfo = {
        brand: $('#brand').val(),
        product_type: $('#product_type').val(),
        code: $('#code').val(),
        name: $('#name').val(),
        variants: []
    };

    // Loop through each dynamically created row
    $('.color-photo-row').each(function (index) {
        let rowIndex = index + 1;

        let color = $(`#color_${rowIndex}`).val();
        let base64Data = $(`#base64_${rowIndex}`).val();
        let fileExtension = $(`#extension_${rowIndex}`).val();

        if (color && base64Data && fileExtension) {
            productInfo.variants.push({
                color: color,
                base64_file: base64Data,
                extension_file: fileExtension
            });
        }
    });

    console.log("Final Product Info:", productInfo); // Debugging output

    // Send data directly since images are already processed
    send(baseUrl() + 'Settings/Products/save', productInfo, true, function(response) {
        loadModels(); // Reload product list
        $('#newModal').modal('hide');
    });
}

function viewModal(){
	$('#newModal').modal('show');
	addColorPhotoRow();
}

function view(data) {
	$('#newModal').modal('show');
	var rowData = JSON.parse(decodeURIComponent(data)); 
	populateData('newModal',rowData);

	let endpoint =  baseUrl() + 'Settings/Products/getColors';

	//fetchData('newModal', baseUrl() + 'Settings/Products/getDetail', { id: rowData.id }),
       // fetchData('newModal', baseUrl() + 'Settings/Products/getModelImage', { id: id }),
        //fetchData('newModal', baseUrl() + 'Settings/Products/getColors', { id: rowData.code },false,()=>{})
		
		send(endpoint, { id: rowData.code }, false, (d) => {
			console.log(d); // Response from the server

			// Call addColorPhotoRow with the server response data
			addColorPhotoRow(d);
		});
  //  $('#id').val(id); // Set the hidden input field
}

function loadModels() {
if ($.fn.DataTable.isDataTable('#mTable')) {
	$('#mTable').DataTable().destroy();
}

$('#mTable').DataTable({
	"ajax": {
		"url": baseUrl() + 'Settings/Products/listDatatables',
		"type": "POST",
	},
	"processing": true,
	"serverSide": true,
	"searching": true,
	"columns": [
		{ "data": "brand" },
		// { "data": "category" },
		{ "data": "product_type" },
		{ "data": "code" },  // Model Code
		{ "data": "name" },  // Model Name
		// { "data": "engine_num" },  // Engine Number
		// { "data": "chassis_num" },  // Chassis Number
		{
			"render": function(data, type, row) {
				
				return `<center style="color:red">
								<i class="fa fa-search" 
                            style="color:red; cursor:pointer; transition: all 0.3s ease;" 
                            onmouseover="this.style.color='#b30000'; this.style.transform='scale(1.2)';" 
                            onmouseout="this.style.color='red'; this.style.transform='scale(1)';" 
                            onclick="view('${encodeURIComponent(JSON.stringify(row))}')"></i>
                    </center>`;
			}
		}
	]
});
}


</script>

<?= $this->render('partial/bottomlayout_view');?>

