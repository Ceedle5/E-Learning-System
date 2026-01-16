<!doctype html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="description" content="">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Required meta tags -->

	<title>FFE </title>

	<!-- Favicon -->
	<link rel="icon" href="../assets/img/core-img/favicon.png">

	<!-- Master Stylesheet CSS -->
	<link rel="stylesheet" href="../assets/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
	<link rel="stylesheet" href="../assets/style.css">

	<style>
		.progress-bar-container {
			padding-top: 160px;
			padding-left: 65px;
			height: 45px;
			overflow: hidden;
			z-index: 999;
		}

		.motorcycle-icon {
			position: relative;
			top: 50%;
			left: 0;
			font-size: 25px;
			color: red;
			transform: translateY(-100%);
			transition: left 1s ease-in-out;
			z-index: 10;
		}

		/* Particle effect for sideways emission */
		.particle {
			position: absolute;
			width: 8px;
			height: 8px;
			background-color: #ff5a00;
			border-radius: 50%;
			opacity: 0.8;
			animation: emitSideParticles 1.5s ease-in-out forwards;
		}

		@keyframes emitSideParticles {
			0% {
				transform: translateX(0px) scale(1);
				opacity: 1;
			}

			100% {
				transform: translateX(-50px) scale(0.5);
				/* Moves to the left (-50px) */
				opacity: 0;
				/* Fades out */
			}
		}
	</style>
</head>

<body oncontextmenu="return true">
	<section class="vh-100">
		<div class="container py-5 h-100">
			<div class="row d-flex justify-content-center align-items-center h-100">
				<div class="col col-xl-10">
					<div class="card" style="border-radius: 1rem;">
						<div class="row g-0">
							<div class="col-md-6 col-lg-5 d-none d-md-block sidecolor ">
								<div class="progress-bar-container mb-0">
									<div class="progress-bar-smoke"></div>
									<i class="fas fa-motorcycle motorcycle-icon"></i>
								</div>
								<img class="img-fluid logo-image" style="padding-left:100px;" align="center" id="imglogo" src="../assets/images/ffe7.png">
							</div>
							<div class="col-md-6 col-lg-7 d-flex align-items-center">
								<div class="card-body p-4 p-lg-5 text-black">

									<div class="d-flex mb-1 pb-1 logo-ecps justify-content-center align-items-center">
										<h5 style="font-weight: bold"><b>
												<font color="red">FFE</font>
											</b> </h5>
									</div>

									<div class="form-outline mb-4">
										<label class="form-label" for="userName">Username</label>
										<input name="UserName" id="UserName" placeholder="Username" type="text"
											class="form-control" />

									</div>

									<div class="form-outline mb-4">
										<label class="form-label" for="Password">Password</label>
										<div class="input-group mb-3">
											<input name="Password" id="Password" placeholder="Password here..." type="Password" class="form-control" />
											<!-- <button class="btn" type="button" id="showpass">Show <i class="fa fa-eye"></i></button> -->
										</div>

									</div>
									<!-- <a href="javascript:void(0)" style="font-size: 12px;" id="showpass">Show <i class="fas fa-eye"></i></a> -->
									<div class="pt-1 mb-4">
										<button class="btn btn-lg btn-block btn-primary text-white" id="LoginUser">Login</button>
									</div>

								</div>
							</div>
						</div>
					</div>
					<div class="text-center  text-black opacity-8 mt-3">Copyright © FFE <?= date('Y') ?></div>
				</div>
			</div>
		</div>
	</section>

	<!-- ======================================
    ********* Page Wrapper Area End ***********
    ======================================= -->

	<!-- Plugins Js -->
	<script type="text/javascript" src="../assets/js/jquery.3.4.1.js"></script>
	<script type="text/javascript" src="../assets/js/crypto-js.min.js"></script>
	<script src="../assets/js/popper.min.js"></script>
	<script src="../assets/js/bootstrap.min.js"></script>
	<script src="../assets/js/bundle.js"></script>

	<!-- Active JS -->
	<script src="../assets/js/default-assets/active.js"></script>
	<script type="text/javascript" src="../assets/js/sweetAlert2.js"></script>
	<script type="text/javascript" src="../assets/js/util.js"></script>
	<script>
		const particleInterval = 200;
		let iconPosition = 0;
		const stepSize = 10;
		const maxPosition = 250;

		function moveMotorcycle() {
			iconPosition += stepSize;
			if (iconPosition > maxPosition) {
				iconPosition = 0; // Reset position if it goes beyond max
			}
			$('.motorcycle-icon').css('left', iconPosition + 'px');
		}

		function emitParticles() {
			const motorcycle = $('.motorcycle-icon');
			const progressContainer = $('.progress-bar-container');

			const leftPos = motorcycle.position().left - 10;
			const topPos = motorcycle.position().top + (motorcycle.height() / 2);

			const particle = $('<div class="particle"></div>');
			particle.css({
				left: leftPos,
				top: topPos
			});
			progressContainer.append(particle);

			setTimeout(() => particle.remove(), 1500);
		}

		$('#userName, #Password').on('input', function() {
			moveMotorcycle();
		});

		setInterval(emitParticles, particleInterval);
		$(document).ready(function() {
			var url = "<?= site_url(); ?>";
			let eKey = '';
			fetchKey(url).then(key => {
				eKey = key;
			}).catch(error => console.error('Error fetching key:', error));
			/*
			var show = true; 
			$('#showpass').click(function() {
				if (show) {
					$('#Password').attr('type', 'text');
					$('#showpass').html('Hide <i class="fa fa-eye-slash"></i>');
				} else {
					$('#Password').attr('type', 'Password');
					$('#showpass').html('Show <i class="fa fa-eye"></i>');
				}
				show = !show;
			}); */

			// $('#LoginUser').click(function() {
			// 	var url = "<?= site_url('login/authenticate'); ?>";
			// 	var data = {
			// 		UserName: encryptData($('#UserName').val(), eKey),
			// 		Password: encryptData($('#Password').val(), eKey)
			// 	};

			// 	if ($('#UserName').val() == '') {
			// 		message('warning', 'Please fill in Username!', 3000);
			// 		return false;
			// 	}

			// 	if ($('#Password').val() == '') {
			// 		message('warning', 'Please fill in Password!', 3000);
			// 		return false;
			// 	}

			// 	var callBack = function(d) {
			// 		if (d.verified == false) {
			// 			message('error', d.message, 3000);
			// 			return false;
			// 		} else {
			// 			const Toast = Swal.mixin({
			// 				toast: true,
			// 				position: 'top-center',
			// 				showConfirmButton: false,
			// 				timer: 1500,
			// 				timerProgressBar: true,
			// 				didClose: () => {
			// 					window.location.replace(d.page);
			// 				}
			// 			});

			// 			Toast.fire({
			// 				icon: 'success',
			// 				title: 'Welcome ' + d.EmployeeName + '!'
			// 			})

			// 		}

			// 	}

			// 	ajax(url, data, callBack);
			// });

			$('#LoginUser').click(function() {
				var url = "<?= site_url('login/authenticate'); ?>";
				var data = {
					UserName: encryptData($('#UserName').val(), eKey),
					Password: encryptData($('#Password').val(), eKey)
				};
				var callBack = function(d) {
					if (d.verified == false) {
						message('error', d.message, 3000);
						return false;
					} else {
						const Toast = Swal.mixin({
							toast: true,
							position: 'top-center',
							showConfirmButton: false,
							timer: 1500,
							timerProgressBar: true,
							onClose: () => {
								window.location.replace(d.page);
							}
						})

						Toast.fire({
							icon: 'success',
							title: 'Welcome ' + d.EmployeeName + '!'
						})
					}

				}


				if ($('#mobileNbr').val() == '') {
					message('warning', 'Please fill in Mobile Number!', 3000);
					return false;
				}

				if ($('#Password').val() == '') {
					message('warning', 'Please fill in Password!', 3000);
					return false;
				}

				ajax(url, data, callBack);


			});


			var show = true;

			$('#showpass').click(function() {
				if (show) {
					$('#Password').attr('type', 'text');
					$(this).html('Hide <i class="fas fa-eye-slash"></i>');
					show = false;
				} else {
					$('#Password').attr('type', 'Password');
					$(this).html('Show <i class="fas fa-eye"></i>');
					show = true;
				}

			});

		});
	</script>

</body>



</html>