<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <!-- Required meta tags -->

    <title>FFE </title>

    <!-- Favicon -->
    <link rel="icon" href="../assets/img/core-img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- Plugins css -->
    <link rel="stylesheet" type="text/css" href="../assets/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap-chosen.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto+Slab:wght@600&display=swap" rel="stylesheet">



    <!-- Master Stylesheet CSS -->
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style2.css') ?>">


    <!-- <script src="https://cdn.tailwindcss.com"></script>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" /> -->

    <style>
        /* Default styles to be overridden dynamically */
    </style>
    <!-- Plugins Js -->
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/qrcode.js"></script>
    <script src="../assets/js/popper.min.js" data-no-source-map></script>
    <script src="../assets/js/bootrap5.0.2_min.js"></script>
    <script src="../assets/js/bundle.js"></script>
    <script src="../assets/js/default-assets/fullscreen.js"></script>
    <script src="../assets/js/sweetAlert2.js"></script>
    <script src="../assets/js/datatables.min.js"></script>
    <script src="../assets/js/chosen-jquery.js"></script>
    <script type="text/javascript" src="../assets/js/cleave/cleave.min.js"></script>
    <script src="../assets/js/axios.js"></script>
    <script src="../assets/js/util.js"></script>
    <script>
        const themeColors = {
            primary: "#3498db",
            secondary: "#2ecc71",
            success: "#1abc9c",
            warning: "#f1c40f",
            danger: "#e74c3c"
        };

        function applyTheme(colors) {
            const customStyles = `
					:root {
						--bs-primary: ${colors.primary};
						--bs-secondary: ${colors.secondary};
						--bs-success: ${colors.success};
						--bs-warning: ${colors.warning};
						--bs-danger: ${colors.danger};
					}
				`;
            const styleSheet = $('<style></style>').text(customStyles);
            $('head').append(styleSheet);
        }

        // Apply the theme colors
        applyTheme(themeColors);
    </script>




    <style>
        body {
            background-image: url('<?= site_url(); ?>assets/images/bg.png');
            background-size: cover;
            background-position: center;
        }

        .pdf-page {
            width: 100% !important;
            height: auto !important;
            max-width: 100%;
        }

        .heartbeat-wrapper {
            cursor: pointer;
            display: inline-flex;
            align-items: center;
        }

        .heartbeat-icon {
            color: #ff0000;
            font-size: 26px;
            animation: heartbeat 2.4s infinite;
        }

        @keyframes heartbeat {
            0% {
                transform: scale(1);
            }

            14% {
                transform: scale(1.3);
            }

            28% {
                transform: scale(1);
            }

            42% {
                transform: scale(1.3);
            }

            70% {
                transform: scale(1);
            }
        }


        .announcement-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 11px;
            font-weight: bold;
            min-width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            z-index: 1;
        }



        .heartbeat-wrapper {
            position: relative;
            display: inline-block;
        }
    </style>

</head>

<body>
    <!-- Preloader -->
    <div id="preloader-area">
        <div class="lds-ripple">
            <div></div>
            <div></div>
        </div>
    </div>
    <!-- Preloader -->

    <!-- ======================================
    ******* Main Page Wrapper **********
    ======================================= -->

    <div class="main-container-wrapper">

        <!-- Top bar area -->
        <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
                <a class="navbar-brand brand-logo mr-5" href=""><img src="<?= site_url(); ?>assets/images/rgc.png" class="mr-2" alt="logo" /></a>
                <a class="navbar-brand brand-logo-mini" href=""><img src="<?= site_url(); ?>assets/images/rgc.png" alt="logo" /></a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-center justify-content-between">

                <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>

                <ul class="navbar-nav d-flex flex-grow-1">
                    

                    <a href="<?= site_url('AnnouncementBulletin') ?>" class="heartbeat-wrapper me-2 position-relative">
                        <i class="fa fa-bell-o heartbeat-icon"></i>
                        <span id="announcementCount" class="announcement-badge" style="display:none;"> 0</span>
                    </a>

                </ul>


                <?php
                $session = \Config\Services::session();
                $fullName = $session->get('EmployeeName') ?? 'User';
                $userRole = $session->get('position') ?? 'Role';
                ?>
                <li class="nav-item">
                    <!-- User Info Display -->
                <li class="nav-item d-flex align-items-center">
                    <label class="text-black"><i class="ti-people profile-icon"></i>
                        <i class="ti-people profile-icon"></i>
                        <?= esc($fullName) ?> - [<?= esc($userRole) ?>]
                    </label>
                </li>
                </li>





                <ul class="top-navbar-area navbar-nav navbar-nav-right">

                    <li class="nav-item nav-profile dropdown dropdown-animate">
                        <a class="nav-link dropdown-toggle" data-toggle="dropdown" data-target="#profileDropdown">
                            <!-- <img src="../assets/img/member-img/contact-2.jpg" alt="profile" /> -->
                            <?php if (!empty($profile_nav)): ?>
                                <?php foreach ($profile_nav as $path): ?>
                                    <img src="<?= esc(base_url($path)) ?>" id="profileNav" alt="profile" />
                                <?php endforeach; ?>
                            <?php else: ?>
                                <img src="<?= base_url('assets/img/member-img/contact-2.jpg'); ?>" id="profileNav" alt="profile" />
                            <?php endif; ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown profile-top" id="profileDropdown">
                            <a href="/MyProfile" class="dropdown-item"><i class="zmdi zmdi-account profile-icon" aria-hidden="true"></i> My profile</a>
                            <a href="/changepassword" class="dropdown-item">
                                <i class="zmdi zmdi-brightness-7 profile-icon" aria-hidden="true"></i> Change Password</a>
                            <a href="/login/logout" class="dropdown-item"><i class="ti-unlink profile-icon" aria-hidden="true"></i> Sign-out</a>
                        </div>
                    </li>
                </ul>
                <button class="navbar-toggler navbar-toggler-right d-xl-none align-self-center" type="button" data-toggle="offcanvas">
                    <span class="ti-layout-grid2"></span>
                </button>
            </div>
        </nav>


        <div class="container-fluid page-body-wrapper">
            <!-- Side Menu area -->
            <nav class="sidebar sidebar-offcanvas" id="sidebar">
                <ul class="nav">
                    <?= session('menuData'); ?>
                </ul>
            </nav>



            <div class="modal fade" id="heartbeatModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content overflow-hidden">
                        <div class="modal-header border-0 pb-0">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                            <div id="announcementContainer">
                                <div id="announcementLoader" class="text-center p-5">
                                    <div class="loading-spinner mb-3 mx-auto"></div>
                                    <p class="text-muted fw-bold">Gathering updates...</p>
                                </div>

                                <div id="announcementContent" class="d-none">
                                    <div id="announcementCarousel" class="carousel slide" data-bs-ride="false">
                                        <div class="carousel-inner" id="carouselInner">
                                        </div>



                                        <div class="carousel-indicators" id="carouselIndicators">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                $(function() {
                    var url = "<?= site_url(); ?>";
                    fetchModule(url);
                    $('#myModule').change(function() {
                        getMenus();

                    });
                });

                function getMenus(newUrl = null) {
                    var url = "<?= site_url('login/setModule'); ?>";
                    var data = {
                        module: $('#myModule').val()
                    };

                    var callBack = function(d) {
                        if (newUrl) {
                            window.location.href = newUrl;
                        } else {
                            window.location.href = window.location.href;
                        }
                    };

                    ajax(url, data, callBack);
                }

                async function fetchModule(url) {
                    const endpoint = url + 'module/fetchUserModule';
                    await delay(200);
                    const response = await fetch(endpoint);
                    const json = await response.text();
                    try {
                        const data = JSON.parse(json)
                        $('#myModule').html('');
                        $('#myModule').append(`<option value="" selected>-Select Module-</option>`);
                        var module = data.map(row => `<option value="${row.id}" ${row.isDefault === 1 ? 'selected' : ''}>${row.name}</option>`).join('');
                        $('#myModule').append(module);

                    } catch (error) {
                        throw error;
                    }
                }



                let modalOpen = false;
                let isFetching = false;
                let carouselInstance = null;
                let autoSlideInterval = null;

                checkAnnouncementCount();

                function checkAnnouncementCount() {
                    $.get('<?= site_url("Dashboard/check") ?>', function(res) {
                        const count = parseInt(res.count, 10);

                        if (count > 0) {
                            $('#announcementCount').text(count).show();
                            $('.heartbeat-icon').addClass('active');
                        } else {
                            $('#announcementCount').hide();
                            $('.heartbeat-icon').removeClass('active');
                        }
                    }, 'json');
                }

                $('#heartbeatModal').on('shown.bs.modal', function() {
                    modalOpen = true;
                    fetchAnnouncements(false);
                });

                $('#heartbeatModal').on('hidden.bs.modal', function() {
                    modalOpen = false;
                    stopAutoSlide();
                });

                function startAutoSlide() {
                    stopAutoSlide(); // Clear any existing interval

                    autoSlideInterval = setInterval(() => {
                        if (carouselInstance && modalOpen) {
                            carouselInstance.next();
                        }
                    }, 5000); // Auto-slide every 5 seconds
                }

                function stopAutoSlide() {
                    if (autoSlideInterval) {
                        clearInterval(autoSlideInterval);
                        autoSlideInterval = null;
                    }
                }

                function getAttachmentPreview(attachment) {
                    if (!attachment) return '';

                    const fileExt = attachment.split('.').pop().toLowerCase();
                    const fileName = attachment.split('/').pop();
                    const fileUrl = '<?= site_url() ?>' + attachment;

                    // Image preview
                    if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'].includes(fileExt)) {
                        return `
            <div class="mb-3">
                <img src="${fileUrl}" alt="${fileName}" class="img-fluid" style="max-height: 300px; border-radius: 8px; border: 1px solid #e2e8f0;">
            </div>
            <a href="${fileUrl}" target="_blank" class="btn btn-primary btn-sm mb-3">
                <i class="fa fa-download me-2"></i>Download Image
            </a>
        `;
                    }
                    // PDF preview
                    else if (fileExt === 'pdf') {
                        return `
            <div class="mb-3">
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <i class="fa fa-file-pdf-o fa-3x mb-2" style="color: #e74c3c;"></i>
                    <p class="mb-0">${fileName}</p>
                </div>
            </div>
            <a href="${fileUrl}" target="_blank" class="btn btn-primary btn-sm mb-3">
                <i class="fa fa-download me-2"></i>Download PDF
            </a>
        `;
                    }
                    // Video preview
                    else if (['mp4', 'webm', 'ogg', 'mov'].includes(fileExt)) {
                        return `
            <div class="mb-3">
                <video controls class="w-100" style="max-height: 300px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <source src="${fileUrl}" type="video/${fileExt}">
                    Your browser does not support the video tag.
                </video>
            </div>
            <a href="${fileUrl}" target="_blank" class="btn btn-primary btn-sm mb-3">
                <i class="fa fa-download me-2"></i>Download Video
            </a>
        `;
                    }
                    // Audio preview
                    else if (['mp3', 'wav', 'ogg', 'aac'].includes(fileExt)) {
                        return `
            <div class="mb-3">
                <audio controls class="w-100">
                    <source src="${fileUrl}" type="audio/${fileExt}">
                    Your browser does not support the audio tag.
                </audio>
            </div>
            <a href="${fileUrl}" target="_blank" class="btn btn-primary btn-sm mb-3">
                <i class="fa fa-download me-2"></i>Download Audio
            </a>
        `;
                    }
                    // Other file types
                    else {
                        let iconClass = 'fa-file';
                        let iconColor = '#64748b';

                        if (['doc', 'docx'].includes(fileExt)) {
                            iconClass = 'fa-file-word-o';
                            iconColor = '#2c3e50';
                        } else if (['xls', 'xlsx'].includes(fileExt)) {
                            iconClass = 'fa-file-excel-o';
                            iconColor = '#27ae60';
                        }

                        return `
            <div class="mb-3">
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <i class="fa ${iconClass} fa-3x mb-2" style="color: ${iconColor};"></i>
                    <p class="mb-0">${fileName}</p>
                </div>
            </div>
            <a href="${fileUrl}" target="_blank" class="btn btn-primary btn-sm mb-3">
                <i class="fa fa-download me-2"></i>Download File
            </a>
        `;
                    }
                }

                function fetchAnnouncements(silent = false) {
                    if (isFetching) return;
                    isFetching = true;

                    if (!silent) {
                        $('#announcementLoader').removeClass('d-none');
                        $('#announcementContent').addClass('d-none');
                        $('#carouselInner').html('');
                        $('#carouselIndicators').html('');
                    }

                    $.get('<?= site_url("Dashboard/list") ?>', function(data) {
                        if (!data || data.length === 0) {
                            $('#carouselInner').html('<div class="carousel-item active"><div class="text-center p-5 text-muted">All caught up! No new notifications.</div></div>');
                        } else {
                            // Build carousel slides
                            data.forEach((item, index) => {
                                const isActive = index === 0;
                                const isLatest = index === 0;
                                const attachmentPreview = getAttachmentPreview(item.Attachment);

                                const slideHtml = `
                    <div class="carousel-item ${isActive ? 'active' : ''}">
                        <div class="announcement-redesign p-4 p-md-5">
                            ${isLatest ? `
                                <div class="text-center mb-4">
                                    <div class="illustration-container mb-3">
                                        <i class="fa fa-bell fa-3x text-primary"></i>
                                    </div>
                                    <p class="text-uppercase text-muted small fw-bold mb-1">Latest Update</p>
                                </div>
                            ` : ''}
                            
                            <div class="text-center">
                                <h2 class="announcement-title mb-3 ${isLatest ? 'display-6' : 'h4'}">${item.Subject}</h2>
                                <div class="announcement-body text-secondary mb-4">${item.MessageBody}</div>
                                
                                ${attachmentPreview}
                                
                                <div class="text-muted extra-small">
                                    <i class="fa fa-calendar-alt me-1"></i> Posted on: ${item.MakerDate}
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                                $('#carouselInner').append(slideHtml);

                                // Add indicator
                                const indicatorHtml = `<button type="button" data-bs-target="#announcementCarousel" data-bs-slide-to="${index}" ${isActive ? 'class="active" aria-current="true"' : ''} aria-label="Slide ${index + 1}"></button>`;
                                $('#carouselIndicators').append(indicatorHtml);
                            });

                            // Initialize or reinitialize carousel
                            const carouselElement = document.getElementById('announcementCarousel');
                            if (carouselInstance) {
                                carouselInstance.dispose();
                            }
                            carouselInstance = new bootstrap.Carousel(carouselElement, {
                                interval: false, // Disable auto-slide initially, we'll control it manually
                                wrap: true,
                                touch: true
                            });

                            // Start auto-slide
                            startAutoSlide();

                            // Pause auto-slide on hover
                            $('#announcementCarousel').on('mouseenter', stopAutoSlide);
                            $('#announcementCarousel').on('mouseleave', startAutoSlide);
                        }

                        $('#announcementLoader').addClass('d-none');
                        $('#announcementContent').removeClass('d-none');
                        $('.heartbeat-icon').removeClass('active');
                        $('#announcementCount').hide();

                    }, 'json').always(() => {
                        isFetching = false;
                    });
                }
            </script>