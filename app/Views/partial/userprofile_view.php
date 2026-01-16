<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.8/clipboard.min.js"></script>
<link rel="stylesheet" type="text/css" href="../assets/css/sweetalert2.css">
<link rel="stylesheet" type="text/css" href="../assets/font-awesome/css/font-awesome.min.css">
<style>
.menu-header-image{
    filter:grayscale(100%);
}
/* .fa-calendar{
    color:red;
} */
.avatar{
border-radius:50%;
border:3px solid #dc3545;
width: 80px;
height: 80px;
}
</style>
<?php
    $this->db = \Config\Database::connect();
    $this->session = \Config\Services::session();
    $this->session->start();

    $id = session()->get('UserID');
    $str = "SELECT * FROM profile WHERE Uid = '$id'";

    $query = $this->db->query($str);{
        foreach ($query->getResult() as $row) {?>
            <?php
                $profile_pic = $row->Path;
            ?>
    <?php }
    }
?>
<div class="widget-content-wrapper">
    <div class="widget-content-left">
        <div class="btn-group">
            <a data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="p-0 btn">
                                <?php if(!empty($profile_pic)){ ?> 
                                    <img class="rounded-circle" src="<?= base_url($profile_pic); ?>" alt="avatar" width="42">
                                <?php }else{ ?>
                                    <img class="rounded-circle" src="<?= asset_url().'/images/avatars/defaultred.png';?>" alt="avatar" width="42">
                                <?php } ?>
                <i class="fa fa-angle-down ml-2 opacity-8"></i>
            </a>
            <div class="widget-content-left  ml-3 header-user-info">
                <div class="widget-heading"><?= session()->get('FirstName');?></div>
                <div class="widget-subheading"><?= session()->get('UserRole');?></div>
            </div>
            <div tabindex="-1" role="menu" aria-hidden="true" class="rm-pointers dropdown-menu-lg dropdown-menu dropdown-menu-right">
                <div class="dropdown-menu-header">
                    <div class="dropdown-menu-header-inner" style="background-color:red">
                        <div class="menu-header-image opacity-2" style="background-image: url('assets/images/logo-inverse.png');"></div>
                        <div class="menu-header-content text-left">
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">

                                    <div class="widget-content-left mr-3">
                                        <div class="avatar-icon-wrapper avatar-icon-xl avatar-icon">
                                        <?php if(!empty($profile_pic)){ ?> 
                                            <img src="<?= base_url($profile_pic); ?>" alt="avatar" >
                                        <?php }else{ ?>
                                            <img src="<?= asset_url().'/images/avatars/defaultred.png';?>" alt="avatar" >
                                        <?php } ?>
                                        </div>
                                    </div>
                                    <div class="widget-content-left">
                                        <div class="widget-heading"><?= session('FirstName'); ?></div>
                                        <div class="widget-subheading opacity-8"><?= session('UserRole'); ?></div>
                                    </div>
                                    <div class="widget-content-right mr-2">
                                        <a href="<?= site_url('login/logout'); ?>">
                                            <button class="btn-pill btn-shadow btn-shine btn btn-focus">Logout</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="scroll-area-xs" style="height: 150px;">
                    <div class="scrollbar-container ps">
                        <ul class="nav flex-column">
                            <li class="nav-item-header nav-item"><b>Activity</b>
                            </li>
                            <li class="nav-item">
                                <a href="<?=site_url('Profile'); ?>" style="margin-left:15px">Change Profile</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('ChangePassword'); ?>" style="margin-left:15px">Change Password
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= strtolower(session('Permalink')); ?>" style="margin-left:15px">Permalink</a>
                                <input type="text" readonly value="<?= session('Permalink');?>" id="link" style="margin-left:5px"> 
                                <button onclick="copyLink();" class="btn-danger"><i class="fa fa-clipboard"></i> Copy Url</button>
                            </li>
                            
                            <span id="copyMessage" style="display:none; margin-left:15px"><b>Link copied to clipboard!</b></span>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="widget-content-left  ml-3 header-user-info">
        <div class="widget-heading">
            <?= session('fullName'); ?>
        </div>
        <div class="widget-subheading">
            <?= session('shortName'); ?>
        </div>
    </div>
    <!-- <div class="widget-content-right header-user-info ml-3">
        <button type="button" class="btn-shadow p-1 btn btn-danger btn-sm show-toastr-example">
            <i class="fa text-white fa-calendar pr-1 pl-1" style="color:#d92550"></i>
        </button>
    </div> -->
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.8/clipboard.min.js"></script>
<script>
    function changePass() {
        window.location.href = "<?= site_url('ChangePassword/change_pass'); ?>";
    }

    function copyLink() {
            const linkInput = document.getElementById('link');
            linkInput.select();
            document.execCommand('copy');
            // alert('Link copied to clipboard: ' + linkInput.value);
            console.log(linkInput);
            if(true){
                // message('success','Link copied to clipboard' + linkInput.value,2000);
                // Swal.fire({
                //     position: 'top-center',
				// 	icon: 'success',
				// 	// title: 'Link Copied!!' + linkInput.value,
                //     text: 'Link copied to clipboard ' + linkInput.value,
				// 	timer: 2000
                // });
                $('#copyMessage').show();
                setTimeout(function(){
                    $('#copyMessage').hide();
                }, 2000);
            }else{
                message('error','An error occured', 1500);
            }

        }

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

</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>



