<?= $this->render('partial/header');?>
   <style>
    .btn{
      border: none;
  /* color: white; */
  padding: 5px 40px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  /* font-size: 16px; */
  margin: 4px 2px;
  cursor: pointer;
    }
    .checkbox{
      margin-left: 25px;
    }

.password-container{
  width: 400px;
  position: relative;
}
.password-container input[type="password"],
.password-container input[type="text"]{
  width: 100%;
  padding: 12px 36px 12px 12px;
  box-sizing: border-box;
}
.fa-eye{
  position: absolute;
  top: 62%;
  /* left: 96%; */
  right: 4%;
  cursor: pointer;
  color: dark;
}
    </style>
    
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="container-fluid">
						<div class="card mb-30">
							<div class="card-body pb-10">
							<div class="d-flex justify-content-between align-items-center mb-10">
								<h6 class="card-title mb-0">Change Password</h6>
							</div>
						  <form action="">
							<div class="row">
							  <div class="password-container col-md-12">
								<div class="position-relative form-group">
								  <label for=""><b>Current Password&nbsp;</b><font color="red">*</font></label>
								  <input type="password" id="currentPassword" class="form-control" placeholder="Enter your current password here..">
								  <i class="fa fa-eye" id="eye" title="Show Password">Show</i>
								</div>
							  </div>
							  <div class="password-container col-md-12">
								<div class="position-relative form-group">
								  <label for=""><b>New Password&nbsp;</b><font color="red">*</font></label>
								  <input type="password" id="newPassword" class="form-control" placeholder="Enter your new password here..">
								  <i class="fa fa-eye" id="eyenew" title="Show Password">Show</i>
								</div>
							  </div>
							  <div class="password-container col-md-12">
								<div class="position-relative form-group">
								  <label for=""><b>Confirm New Password&nbsp;</b><font color="red">*</font></label>
								  <input type="password" id="confirmnewPassword" class="form-control" placeholder="Confirm new password..">
								  <i class="fa fa-eye" id="eyeconfirm" title="Show Password">Show</i>
								</div>
							  </div>
							</div>
						  </form>
						  <div class="text-center">
							<button type="button" class="btn btn-primary" id="changepass" value="Change Password">Submit</button>
						  </div>	
						</div>
                   </div>
				</div>
			</div>	
	
<script type="text/javascript">



$( "#changepass" ).on( "click", function(){
  if($('#currentPassword').val() == "" || $('#newPassword').val() == "" || $('#confirmnewPassword').val() == ""){
      message('error','All fields are mandatory!',2000);
      return false;
  }else if($('#newPassword').val() != $('#confirmnewPassword').val()){
      message('error','Password didn`t Match!',2000);
      return false;
      }else{
          changePasswordDetails();                        }
})		

                      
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

function changePasswordDetails(){
  $.ajax({
    url: "<?= site_url('ChangePassword/update_password');?>",
    type: "POST",
    data: {
      new_pass : $('#newPassword').val(),
    },
    dataType: "JSON",
    success: function(data){
      if(data.status == 1){
        message('success','Password Updated Successfully..',3000);
        setTimeout(function(){
          location.reload();
        },3000);
        // window.location.href = "<?= site_url('login/logout');?>";
      }else{
        message('error','Ooops.. Something went wrong...',2000);
       return false;
      }
    }
  });
}

eye.addEventListener("click", function(){
  var passwordInput = document.querySelector("#currentPassword");
  var eye = document.querySelector("#eye");
  const type = currentPassword.getAttribute('type') === 'password' ? 'text' : 'password';
  currentPassword.setAttribute('type', type);
  this.classList.toggle('fa-eye-slash');
  var buttonText = currentPassword.getAttribute('type') === 'password' ? 'Show' : 'Hide';
  this.textContent = buttonText;
})

eyenew.addEventListener("click", function(){
  var eye = document.querySelector("#eyenew");
  var passwordInput = document.querySelector("#newPassword");
  const type = newPassword.getAttribute('type') === 'password' ? 'text' : 'password';
  newPassword.setAttribute('type', type);
  this.classList.toggle('fa-eye-slash');
  var buttonText = newPassword.getAttribute('type') === 'password' ? 'Show' : 'Hide';
  this.textContent = buttonText;
})

eyeconfirm.addEventListener("click", function(){
  var eyeconfirm = document.querySelector("#eyeconfirm");
  var passwordInput = document.querySelector("#confirmnewPassword");
  const type = confirmnewPassword.getAttribute('type') === 'password' ? 'text' : 'password'
  confirmnewPassword.setAttribute('type', type);
  this.classList.toggle('fa-eye-slash');
  var buttonText = confirmnewPassword.getAttribute('type') === 'password' ? 'Show' : 'Hide';
  this.textContent = buttonText;
  
})
</script>
<?= $this->render('partial/bottomlayout_view');?>
