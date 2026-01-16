<?= $this->render('partial/header');?>

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="container-fluid">

							<div class="card mb-30">
							<div class="card-body pb-10">
								<div class="d-flex justify-content-between align-items-center mb-10">
										<h6 class="card-title mb-0">Banner</h6>
										<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-animation="bounce" onclick="openModal()" id="view_modal">
										<i class="fa fa-plus-circle"></i> Add New</button>
								</div>
								<div class="table-responsive">
								   <table id="promo_table" class="table table-hover table-striped table-bordered dt-responsive nowrap">
									  <thead>
										 <tr class="text-center">
											<th class="text-center">Banner</th>
											<th class="text-center">Banner Type</th>
											<th class="text-center">Effective From</th>
											<th class="text-center">Effective Until</th>
											<th class="text-center">Action</th>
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
	  
      <!-- The Modal -->
      <div id="myModal" class="modal">
         <span class="close">&times;</span>
         <img class="modal-content" id="img01">
         <div id="caption"></div>
      </div>
      <div class="modal fade" id="promo_modal" tabindex="-1" aria-labelledby="myModalLabel" oncontextmenu="return false;" role="dialog" aria-hidden="true">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-body">
                  <div id="obBox">
                     <div class="card">
                        <div class="card-body">
                           <div class="form-row">
                              <div class="col-md-12">
                                 <div class="main-card mb-12 card">
                                    <div class="position-relative form-group" style="margin:20px;">
                                       <label for="bannerType" class=""><b>Banner Type&nbsp;<font style="color:red">*</font></b></label>
                                       <select id="bannerType" class="form-control chosen-select">
                                          <option value="" selected disabled>Select Banner</option>
                                          <option value="forObok">For Obok</option>
                                          <option value="forHandler">For Handler</option>
                                       </select>
                                    </div>
                                    <div class="row" style="margin:2px">
                                    <div class="col-md-6">
                                       <label for=""><b>Effective From&nbsp;<font style="color:red">*</font></b></label>
                                       <input type="date" class="form-control" id="validFrom">
                                    </div>
                                    <div class="col-md-6">
                                       <label for=""><b>Effective Until&nbsp;<font style="color:red">*</font></b></label>
                                       <input type="date" class="form-control" id="validUntil">
                                    </div>
                                    </div>
                                    <div class="card-body">
                                       <div id="fileUpload" class="dropzone"></div>
                                       <div id="uploadFileInput" hidden>
                                          <input type="file" id="uploadFileImage" class="form-control" accept="Image/.png Image/.jpg Image/.jpeg Image/.gif Image/.mp4">
                                       </div>
                                       <textarea rows="1" id="description" class="form-control autosize-input" 
                                          style="height: 77px;" placeholder="Description..."></textarea>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-12">
                                 <div class="card">
                                    <div class="card-body">
                                       <img class="card-img-top" id="previeImage" src="">
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="float-right">
                     <br>
                     <div id="pub_button">
                        <button class="btn btn-outline-primary" id="savePromo" ><i class="fa fa-save"></i>&nbsp;Publish</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                     </div>
                     <div id="update_button">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade" id="pop-upModal" tabindex="-1" role="dialog" aria-labelledby="pop-upModalLabel" aria-hidden="true">
         <div class="modal-dialog" role="document">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="pop-upModalLabel"></h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                  </button>
               </div>
               <div class="modal-body">
                  <div id="contentImg" ></div>
               </div>
            </div>
         </div>
      </div>

<script src="../assets/dropzone/dropzone.js"></script>

<script type="text/javascript">
      $('#promo_table').DataTable({
         
         "ajax": {
            "url": "<?= site_url('Banner/getPromoTest');?>",
            "type": "POST"

         },
         "pageLength": 10,
         "processing": true,
         "serverSide": true,
         "columnDefs":[
            {targets: [0,1,2,3,4],className: 'text-center',},
         ],
         "columns": [
            {
               "render": function(data, type, row, meta){
                  return `<img loading="lazy" id="datashowimage" onclick="Popup_image('${row.Path}')" src="../${row.Path}" class="rounded" width="45"  height="45" class="center">`;
               }
            } ,
            {
               "render": function(data, type, row, meta){

                  return `<span class="badge ${row.Promos.substring(3) === 'Obok' ? 'badge-danger' : 'badge-dark'}">${row.Promos.substring(3)}</span>` 
               }
               },
            {
               "render": function(data, type, row, meta){
                  return `<span>${row.ValidFrom}</span>`
               }
            },
            {
               "render": function(data, type, row, meta){
                  return `<span>${row.ValidUntil}</span>`
               }
            },
            {
               "render" : function(data, type, row, meta){
                  return `<i onclick="viewPromo('${row.RPID}','${row.Promos}','${row.ValidFrom}'
               ,'${row.ValidUntil}','${row.Description}','../${row.Path}');" class="fa fa-pencil text-info"></i>`;
                              }
            }
         ],
            "searching": true,
            "responsive": true,
            "retrieve": true,

});
         
   function openModal(){
   $("#bannerType").val('');
   $("#validFrom").val('');
   $("#validUntil").val('');
   $("#description").val('');
   
   $("#fileUpload").removeAttr('hidden', 'hidden');
   $("#uploadFileInput").attr('hidden', 'hidden');
   $("#pub_button").removeAttr('hidden','hidden');
   $("#update_button").empty();
   $("#promo_modal").modal('show');
}
         
   Dropzone.autoDiscover = false;
               
   $(document).ready(function(){


   var url = "<?= site_url('banner/saveBanner');?>";
      var fileUpload = new Dropzone("#fileUpload", {
      url: url,
      method: 'POST',
      paramName: "file",
      autoProcessQueue: false,
      uploadMultiple: true, // upload files in a single request
      parallelUploads: 10, // use it with uploadMultiple
      maxFilesize: 100, // MB
      maxFiles: 5,   
      acceptedFiles: ".jpg, .png, .mp4, .gif, .jpeg",
      addRemoveLinks: true,
      // Language Strings
      dictFileTooBig: "File is to big",
      dictInvalidFileType: "Invalid File Type",
      dictCancelUpload: "Cancel",
      dictRemoveFile: "Remove",
      dictMaxFilesExceeded: "Only jpg and png are allowed",
      dictDefaultMessage: "Click or Drop image here to upload",
      previewsContainer: ''
      });
      
      });
      
      Dropzone.options.fileUpload = {
         init: function() {
         var fileUpload = this;
      $("#savePromo").on('click', function() {
         
         if($('#bannerType').val() == "" || 
            $('#validFrom').val() == "" || 
            $('#validUntil').val() == "" || 
            $('#description').val() == "") {
               message('error','All fields are mandatory!',3000);
               return false;
            }
         
         if (fileUpload.files != '') {
         fileUpload.processQueue();
         }else{
            $("#fileUpload").submit();
            }

      })  
      
      this.on("sending", function(file, xhr, formData) {
         formData.append('BannerType', $('#bannerType').val());
         formData.append('ValidFrom', $('#validFrom').val());
         formData.append('ValidUntil', $('#validUntil').val());
         formData.append('Description', $('#description').val());
      });
         //checkFile
      this.on("maxfilesexceeded", function(file){
         alert("No more files please!");
         fileUpload.removeFile(file);
         $('#previeImage').attr('src', '');
      });
         // on add file
      this.on("addedfile", function(file) {
         var reader = new FileReader();
         reader.onload = function()
         {
            var output = document.getElementById('previeImage');
            output.src = reader.result;
         }
         reader.readAsDataURL(file);
      });
         // on error
      this.on("error", function(file, response) {
         console.log(response);
         message('error','An error occurred while publishing!',3000);
      });
         // on start
      this.on("sendingmultiple", function(file) {
         // console.log(file);
      });
         // on success
      this.on("successmultiple", function(file,data) {
         var responce = JSON.parse(data);
         if(responce.success == 'success') {
         $('#Message').text(responce.Message);
         $('#previeImage').attr('src', '../assets/banner/'+responce.Image+'');
         fileUpload.removeAllFiles(file);
         $('#description').val('');
         message('success','Successfully published!',3000);
         setTimeout(function(){
            window.location.href = "<?= site_url('Banner');?>";
         },3000);
         $("#promo_modal").modal('hide');
            
         }

      });
      }
   };	

	  function message(icon,message,duration){
		 const Toast = Swal.mixin({
			toast: true,
			position: 'top-center',
			showConfirmButton: false,
			timer: duration,
			timerProgressBar: true
			   })

			Toast.fire({
			icon: icon,
			title: message
		 })
			return false;		
		 }	
      
      function loadBannerList(){
         $.ajax({
            url: "<?= site_url('banner/getBannerList');?>",
            type: "GET",
            dataType: "JSON",
            success: function(data){
            console.log(data);
            if(data.promo_list == 0){
         
            }else{
               generatePromoData(data.promo_list);
            }
            }
         })
      }

      function viewPromo(id,promo,validFrom,validUntil,description,img){
         $("#bannerType").val(promo);
         $("#validFrom").val(validFrom);
         $("#validUntil").val(validUntil);
         $("#description").val(description);
         $("#previeImage").attr('src',img);
         $("#pub_button").attr("hidden", "hidden");
         $("#update_button").empty();
         $("#fileUpload").attr('hidden', 'hidden');
         $("#uploadFileInput").removeAttr('hidden', 'hidden');
         $("#update_button").append(`<button class="btn btn-info" onclick="updatePromo(${id});">Update</button>
         <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>`);
         
         $("#promo_modal").modal('show');
         // console.log(validFrom);
      }                

      function updatePromo(id){
      
      if($('#bannerType').val() == "" || $('#validFrom').val() == "" || $('#validUntil').val() == "" || $('#description').val() == "" || $('#uploadFileImage').val() == "") {
         message('error','All fields are mandatory!',3000);
         return false;
      }else{
         
         var banner = $('#bannerType').val();
         var validfrom = $('#validFrom').val() ;
         var validTo = $('#validUntil').val();
         var descrip = $('#description').val();
         
         var fd = new FormData();
         var files = $('#uploadFileImage')[0].files[0];
         fd.append('file', files);
         fd.append('logo', banner);
         fd.append('valid', validfrom);
         fd.append('invalid', validTo);
         fd.append('topic', descrip);
         fd.append('emp', id);
         console.log(files);
         $.ajax({
            url: "<?= site_url('banner/updateBannerDetails');?>",
            type: 'post',
            data: fd,
            contentType: false,
            processData: false,
            success: function(data){
                  Swal.fire({
                     position: 'top',
                     icon: 'success',
                     title: 'Promo Updated Successfully',
                     showConfirmButton: false,
                     timer: 2000
                  });
                  setTimeout(function(){
                     window.location.href = "<?= base_url('banner');?>";
                  },2000);
                        
               },
            });
         }
      } 
         //Pop-up Image //
      function Popup_image(path){
         // console.log(str)
         //  width="470"  height="480"
         $('#contentImg').empty()
         $('#pop-upModal').modal('show')
         
         $('#contentImg').append(`<img src="../${path}" class="d-block w-100">`);         
      }

   </script>
<?= $this->render('partial/bottomlayout_view');?>