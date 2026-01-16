<?= $this->render('partial/header'); ?>

<style>
    :root {
        --primary-red: #ef4444;
        --dark-red: #dc2626;
        --light-red: #fee2e2;
        --accent-red: #fca5a5;
        --bg-light: #fff5f5;
        --card-bg: #ffffff;
        --text-dark: #1f2937;
        --text-muted: #6b7280;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.8;
        }
    }

    @keyframes shimmer {
        0% {
            background-position: -1000px 0;
        }

        100% {
            background-position: 1000px 0;
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .card-body h2 {
        font-size: 2rem;
        font-weight: 900;
        background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 0 2px 4px rgba(239, 68, 68, 0.1);
        margin-bottom: 0.5rem;
        filter: drop-shadow(0 2px 8px rgba(239, 68, 68, 0.2));
    }

    .card-body h2 i {
        color: var(--primary-red);
        animation: pulse 2s ease-in-out infinite;
        -webkit-text-fill-color: var(--primary-red);
    }

    .text-muted {
        color: var(--text-muted) !important;
        font-size: 1.1rem;
        font-weight: 400;
    }

    .bulletin-stats .badge {
        background: linear-gradient(135deg, var(--primary-red), var(--dark-red)) !important;
        font-size: 1.1rem !important;
        padding: 12px 28px !important;
        border-radius: 50px !important;
        font-weight: 700 !important;
        letter-spacing: 0.5px;
        box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3), 0 0 20px rgba(239, 68, 68, 0.2);
        animation: slideIn 1s ease-out 0.2s both;
    }

    .bulletin-stats .badge i {
        animation: pulse 2s ease-in-out infinite;
    }

    #bulletinLoader {
        padding: 80px 20px !important;
        animation: fadeIn 0.5s ease-out;
    }

    .spinner-border {
        width: 70px !important;
        height: 70px !important;
        border-width: 5px !important;
        border-color: rgba(239, 68, 68, 0.2) !important;
        border-right-color: var(--primary-red) !important;
        box-shadow: 0 0 20px rgba(239, 68, 68, 0.3);
    }

    #bulletinLoader p {
        color: var(--text-dark) !important;
        font-size: 1.1rem !important;
        font-weight: 600 !important;
        margin-top: 20px;
        animation: pulse 1.5s ease-in-out infinite;
    }

    #emptyState {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(254, 226, 226, 0.8));
        backdrop-filter: blur(10px);
        border: 2px solid rgba(239, 68, 68, 0.3);
        border-radius: 20px;
        padding: 60px 40px !important;
        margin: 40px auto;
        max-width: 600px;
        box-shadow: 0 20px 60px rgba(239, 68, 68, 0.15), inset 0 0 40px rgba(239, 68, 68, 0.05);
        animation: slideIn 0.8s ease-out 0.4s both;
    }

    #emptyState i {
        color: var(--primary-red) !important;
        filter: drop-shadow(0 0 20px rgba(239, 68, 68, 0.4));
        animation: float 3s ease-in-out infinite;
    }

    #emptyState h4 {
        color: var(--text-dark) !important;
        font-size: 2rem;
        font-weight: 700;
        margin-top: 20px;
        margin-bottom: 15px;
    }

    #emptyState p {
        color: var(--text-muted) !important;
        font-size: 1.1rem;
    }

    #announcementBulletinCarousel {
        position: relative;
        min-height: 400px;
        margin-top: 30px;
    }

    .carousel-indicators {
        margin-bottom: 0;
        gap: 10px;
    }

    .carousel-indicators [data-bs-target] {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background-color: rgba(239, 68, 68, 0.3);
        border: 2px solid var(--primary-red);
        transition: all 0.3s ease;
    }

    .carousel-indicators .active {
        background-color: var(--primary-red);
        transform: scale(1.3);
        box-shadow: 0 0 15px rgba(239, 68, 68, 0.6);
    }

    .announcement-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        padding: 0;
    }

    .announcement-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(254, 226, 226, 0.95));
        backdrop-filter: blur(10px);
        border-radius: 16px;
        border: 2px solid transparent;
        padding: 2rem;
        box-shadow: 0 15px 40px rgba(239, 68, 68, 0.15), inset 0 0 30px rgba(239, 68, 68, 0.03);
        transition: all 0.3s ease;
        animation: fadeIn 0.6s ease-in-out;
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .announcement-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(239, 68, 68, 0.1), transparent);
        transition: left 0.6s ease;
    }

    .announcement-card:hover::before {
        left: 100%;
    }

    .announcement-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary-red);
        box-shadow: 0 25px 60px rgba(239, 68, 68, 0.25), 0 0 40px rgba(239, 68, 68, 0.15);
    }

    .announcement-header {
        border-bottom: 3px solid var(--primary-red);
        padding-bottom: 1rem;
        margin-bottom: 1.2rem;
        box-shadow: 0 2px 10px rgba(239, 68, 68, 0.1);
    }

    .announcement-title {
        background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 800;
        font-size: 1.6rem;
        margin-bottom: 0.5rem;
        line-height: 1.4;
        letter-spacing: 0.5px;
        filter: drop-shadow(0 2px 4px rgba(239, 68, 68, 0.1));
    }

    .announcement-body {
        color: var(--text-dark);
        line-height: 1.8;
        font-size: 1rem;
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: rgba(254, 226, 226, 0.3);
        border-radius: 12px;
        border-left: 4px solid var(--primary-red);
        box-shadow: inset 0 2px 8px rgba(239, 68, 68, 0.05);
        flex-grow: 1;
        overflow-y: auto;
        max-height: 200px;
    }

    .announcement-body::-webkit-scrollbar {
        width: 8px;
    }

    .announcement-body::-webkit-scrollbar-track {
        background: rgba(254, 226, 226, 0.3);
        border-radius: 10px;
    }

    .announcement-body::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
        border-radius: 10px;
    }

    .announcement-body::-webkit-scrollbar-thumb:hover {
        background: var(--dark-red);
    }

    .announcement-meta {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        color: var(--text-muted);
        font-size: 0.85rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(239, 68, 68, 0.2);
        font-weight: 600;
        margin-top: auto;
    }

    .announcement-meta span {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .announcement-meta i {
        color: var(--primary-red);
        font-size: 1rem;
    }


    .attachment-preview {
        width: 100%;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
        display: block;
    }

    .attachment-preview img,
    .attachment-image {
        width: 100%;
        height: auto !important;
        max-height: none !important;
        object-fit: contain !important;
        display: block;
    }


    .attachment-image {
        width: 100%;
        height: auto;
        max-height: none;
        display: block;
        object-fit: contain;
        border-radius: 14px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .attachment-pdf {
        width: 100%;
        height: 520px;
        border: 1px solid #ddd;
        border-radius: 12px;
    }
    .attachment-preview img:hover {
        transform: scale(1.02);
    }

    .file-icon-wrapper {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(254, 226, 226, 0.9));
        padding: 1.5rem;
        border-radius: 8px;
        border: 2px solid rgba(239, 68, 68, 0.3);
        text-align: center;
        transition: all 0.3s ease;
    }

    .file-icon-wrapper:hover {
        border-color: var(--primary-red);
        box-shadow: 0 5px 15px rgba(239, 68, 68, 0.2);
        transform: translateY(-2px);
    }

    .file-icon-wrapper i {
        font-size: 2.5rem !important;
        margin-bottom: 0.75rem;
        filter: drop-shadow(0 0 10px currentColor);
    }

    .file-icon-wrapper p {
        color: var(--text-dark) !important;
        font-weight: 600;
        font-size: 0.9rem;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .announcements-badge {
        position: absolute;
        top: 1px;
        right: 15px;
        background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
        color: white;
        padding: 6px 15px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        animation: pulse 2s ease-in-out infinite;
        z-index: 10;
    }


    .read-more-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
        color: white !important;
        border: none;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        width: 100%;
        justify-content: center;
    }

    .read-more-btn:hover {
        background: linear-gradient(135deg, #f87171, var(--primary-red));
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
        color: white !important;
        text-decoration: none;
    }

    .read-more-btn i {
        font-size: 1rem;
        transition: transform 0.3s ease;
    }

    .read-more-btn:hover i {
        transform: translateX(3px);
    }

    @media (max-width: 1200px) {
        .announcement-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .announcement-cards-grid {
            grid-template-columns: 1fr;
        }

        .card-body h2 {
            font-size: 2rem;
        }

        .announcement-title {
            font-size: 1.25rem;
        }

        .announcement-body {
            font-size: 0.95rem;
        }

        #emptyState {
            padding: 40px 30px !important;
        }

        .announcement-card {
            padding: 1.5rem;
        }
    }

    .carousel-item {
        transition: none !important;
    }

    .carousel-inner {
        padding: 20px 4px !important;
    }

    .main-panel::after {
        content: '';
        position: fixed;
        bottom: 0;
        right: 0;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(239, 68, 68, 0.1), transparent);
        pointer-events: none;
        z-index: 0;
    }


    .carousel-item .announcement-card {
        opacity: 0;
        transform: translateX(80px);
    }

    .carousel-item.active .announcement-card {
        animation: cardSlideRTL 0.6s ease forwards;
    }

    .carousel-item.active .announcement-card:nth-child(1) {
        animation-delay: 0.1s;
    }

    .carousel-item.active .announcement-card:nth-child(2) {
        animation-delay: 0.25s;
    }

    .carousel-item.active .announcement-card:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes cardSlideRTL {
        from {
            opacity: 0;
            transform: translateX(80px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }


    .video-wrapper {
        width: 100%;
        max-width: 100%;
        aspect-ratio: 16 / 9;
        background: #000;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    }

    .attachment-video {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }


    .pdf-wrapper {
        width: 100%;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .pdf-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff5f5;
        padding: 10px 14px;
        border-bottom: 2px solid var(--primary-red);
        font-weight: 700;
        font-size: 0.9rem;
    }

    .pdf-label i {
        color: var(--primary-red);
        margin-right: 6px;
    }

    .attachment-pdf {
        width: 100%;
        height: 70vh;
        border: none;
    }

    @media (max-width: 768px) {
        .attachment-pdf {
            height: 55vh;
        }
    }


    /* Image Lightbox Modal */
#imagePreviewModal {
    position: fixed !important;
    inset: 0;
    z-index: 1060;
}

#imagePreviewModal .modal-dialog {
    max-width: 100vw;
    height: 100vh;
    margin: 0;
}

#imagePreviewModal .modal-content {
    height: 100vh;
    background: rgba(0, 0, 0, 0.85);
    border-radius: 0;
}

#imagePreviewModal .modal-body {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    padding: 0;
}

#imagePreviewModal img {
    max-width: 95vw;
    max-height: 95vh;
    object-fit: contain;
}




</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <div class="mb-3 mb-md-0">
                            <h2 class="mb-1">
                                <i class="fa fa-bullhorn me-2"></i>
                                BULLETIN
                            </h2>
                            <p class="text-muted mb-0">Stay updated with the latest news and updates</p>
                        </div>
                        <div class="bulletin-stats">
                            <span class="badge bg-primary rounded-pill fs-6 px-3 py-2">
                                <i class="fa fa-bell me-1"></i>
                                <span id="totalAnnouncements">0</span> Active
                            </span>
                        </div>
                    </div>

                    <div id="bulletinLoader" class="text-center p-5">
                        <div class="spinner-border text-primary mb-3" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-muted fw-bold">Loading announcements...</p>
                    </div>

                    <div id="emptyState" class="text-center p-5 d-none">
                        <i class="fa fa-wrench fa-4x mb-3"></i>
                        <h4 class="text-muted">No Announcements</h4>
                        <p class="text-muted">There are no active announcements at this time.</p>
                    </div>

                    <div id="announcementBulletinCarousel" class="carousel slide d-none" data-bs-ride="false">
                        <div class="carousel-inner" id="bulletinCarouselInner">
                        </div>

                        <div class="carousel-indicators position-relative mt-4 mb-3" id="bulletinCarouselIndicators">
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        let carouselInstance = null;
        let autoSlideInterval = null;
        let announcementsData = [];

        loadBulletinAnnouncements();

        function loadBulletinAnnouncements() {
            $('#bulletinLoader').removeClass('d-none');
            $('#emptyState').addClass('d-none');
            $('#announcementBulletinCarousel').addClass('d-none');

            $.get('<?= site_url("Dashboard/list") ?>', function(data) {
                if (!data || data.length === 0) {
                    $('#bulletinLoader').addClass('d-none');
                    $('#emptyState').removeClass('d-none');
                    $('#totalAnnouncements').text('0');
                } else {
                    announcementsData = data;
                    $('#totalAnnouncements').text(data.length);
                    buildCarouselCards(data);
                }
            }, 'json').fail(function(error) {
                console.error('Error loading announcements:', error);
                $('#bulletinLoader').addClass('d-none');
                $('#emptyState').removeClass('d-none');
            });
        }

        function buildCarouselCards(data) {
            $('#bulletinCarouselInner').html('');
            $('#bulletinCarouselIndicators').html('');

            const cardsPerSlide = 3;
            const totalSlides = Math.ceil(data.length / cardsPerSlide);

            for (let slideIndex = 0; slideIndex < totalSlides; slideIndex++) {
                const isActive = slideIndex === 0;
                const startIndex = slideIndex * cardsPerSlide;
                const endIndex = Math.min(startIndex + cardsPerSlide, data.length);
                const slideItems = data.slice(startIndex, endIndex);

                let cardsHtml = '';
                slideItems.forEach((item, itemIndex) => {
                    const globalIndex = startIndex + itemIndex;

                    cardsHtml += `
                        <div class="announcement-card">
                            ${globalIndex === 0 ? '<span class="announcements-badge"><i class="fa fa-star me-1"></i> Latest</span>' : ''}
                            
                            <div class="announcement-header">
                                <h3 class="announcement-title">${item.Subject}</h3>
                            </div>
                            
                            <div class="announcement-body">
                                ${item.MessageBody}
                            </div>
                            
                            
                            <div class="announcement-meta">
                                <span>
                                    <i class="fa fa-calendar"></i>
                                    Posted: ${item.MakerDate}
                                </span>
                                ${item.Expiration ? `
                                    <span>
                                        <i class="fa fa-clock-o"></i>
                                        Expires: ${item.Expiration}
                                    </span>
                                ` : ''}
                            </div>
                            
                            <button class="read-more-btn mt-3" onclick="showAnnouncementModal(${globalIndex})">
                                Read More <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>
                    `;
                });

                const slideHtml = `
                    <div class="carousel-item ${isActive ? 'active' : ''}">
                        <div class="announcement-cards-grid">
                            ${cardsHtml}
                        </div>
                    </div>
                `;

                $('#bulletinCarouselInner').append(slideHtml);

                const indicatorHtml = `
                    <button type="button" 
                            data-bs-target="#announcementBulletinCarousel" 
                            data-bs-slide-to="${slideIndex}" 
                            ${isActive ? 'class="active" aria-current="true"' : ''} 
                            aria-label="Slide ${slideIndex + 1}">
                    </button>
                `;
                $('#bulletinCarouselIndicators').append(indicatorHtml);
            }

            $('#bulletinLoader').addClass('d-none');
            $('#announcementBulletinCarousel').removeClass('d-none');

            const carouselElement = document.getElementById('announcementBulletinCarousel');
            if (carouselInstance) {
                carouselInstance.dispose();
            }

            carouselInstance = new bootstrap.Carousel(carouselElement, {
                interval: false,
                wrap: true,
                touch: true
            });

            startAutoSlide();

            $('#announcementBulletinCarousel').on('mouseenter', stopAutoSlide);
            $('#announcementBulletinCarousel').on('mouseleave', startAutoSlide);
        }

        function startAutoSlide() {
            stopAutoSlide();
            autoSlideInterval = setInterval(() => {
                if (carouselInstance) {
                    carouselInstance.next();
                }
            }, 5000);
        }

        function stopAutoSlide() {
            if (autoSlideInterval) {
                clearInterval(autoSlideInterval);
                autoSlideInterval = null;
            }
        }

        function getAttachmentPreview(fileUrl) {
            if (!fileUrl) return '';

            const fileExt = fileUrl.split('.').pop().toLowerCase();
            const fileName = fileUrl.split('/').pop();

            const imageExt = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
            const videoExt = ['mp4', 'webm', 'ogg', 'mov'];
            const audioExt = ['mp3', 'wav', 'aac', 'ogg'];

           if (imageExt.includes(fileExt)) {
                return `
                    <div class="attachment-preview mt-4 text-center">
                        <img 
                            src="${fileUrl}"
                            alt="${fileName}"
                            class="attachment-image clickable-image"
                            onclick="openImageModal('${fileUrl}', '${fileName}')"
                            loading="lazy">
                    </div>
                `;
            }

            if (fileExt === 'pdf') {
                return `
                    <div class="attachment-preview mt-4 pdf-wrapper">
                        
                        <div class="pdf-toolbar">
                            <span class="pdf-label">
                                <i class="fa fa-file-pdf-o"></i> PDF Preview
                            </span>

                            <a href="${fileUrl}" 
                            target="_blank" 
                            class="btn btn-sm btn-outline-danger">
                                <i class="fa fa-arrows-alt"></i> Fullscreen
                            </a>
                        </div>

                        <iframe
                            src="${fileUrl}#toolbar=0"
                            class="attachment-pdf"
                            loading="lazy">
                        </iframe>
                    </div>
                `;
            }


            if (videoExt.includes(fileExt)) {
                return `
                    <div class="attachment-preview mt-4 video-wrapper">
                        <video class="attachment-video" controls muted playsinline>
                            <source src="${fileUrl}">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                `;
            }


            if (audioExt.includes(fileExt)) {
                return `
            <div class="attachment-preview mt-4">
                <audio controls class="attachment-media">
                    <source src="${fileUrl}">
                    Your browser does not support the audio element.
                </audio>
            </div>
        `;
            }

            let iconClass = 'fa-file';
            let iconColor = '#64748b';

            if (['doc', 'docx'].includes(fileExt)) {
                iconClass = 'fa-file-word-o';
                iconColor = '#2980b9';
            } else if (['xls', 'xlsx'].includes(fileExt)) {
                iconClass = 'fa-file-excel-o';
                iconColor = '#27ae60';
            }

            return `
        <div class="attachment-preview mt-4 text-center">
            <a href="${fileUrl}" target="_blank"
               class="btn btn-outline-danger d-inline-flex align-items-center gap-2">
                <i class="fa ${iconClass}" style="color:${iconColor}"></i>
                ${fileName}
            </a>
        </div>
    `;
        }


        window.showAnnouncementModal = function(index) {
            const item = announcementsData[index];
            if (!item) return;

            const attachmentPreview = getAttachmentPreview(item.AttachmentUrl);


            const modalContent = `
                <div class="modal fade" id="announcementModal" tabindex="-1" aria-labelledby="announcementModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(254, 226, 226, 0.95)); border: 2px solid rgba(239, 68, 68, 0.3); border-radius: 16px;">
                            <div class="modal-header" style="border-bottom: 3px solid var(--primary-red);">
                                <h5 class="modal-title" id="announcementModalLabel" style="background: linear-gradient(135deg, var(--primary-red), var(--dark-red)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; font-size: 1.75rem;">${item.Subject}</h5>
                                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" style="padding: 2rem;">
                                <div style="color: var(--text-dark); line-height: 1.9; font-size: 1.1rem; margin-bottom: 2rem;">
                                    ${item.MessageBody}
                                </div>
                                
                                ${attachmentPreview}
                                
                                <div style="display: flex; flex-direction: column; gap: 0.75rem; color: var(--text-muted); font-size: 0.95rem; padding-top: 1.5rem; border-top: 1px solid rgba(239, 68, 68, 0.2); font-weight: 600;">
                                    <span style="display: flex; align-items: center; gap: 0.5rem;">
                                        <i class="fa fa-calendar" style="color: var(--primary-red);"></i>
                                        Posted: ${item.MakerDate}
                                    </span>
                                    ${item.Expiration ? `
                                        <span style="display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="fa fa-clock-o" style="color: var(--primary-red);"></i>
                                            Expires: ${item.Expiration}
                                        </span>
                                    ` : ''}
                                </div>
                            </div>
                            <div class="modal-footer" style="border-top: 1px solid rgba(242, 93, 93, 1);">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="background: linear-gradient(135deg, #ffb8b8ff, #ffb8b8ff); border: none; border-radius: 50px; padding: 10px 24px; font-weight: 700;">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;


            $('#announcementModal').remove();

            $('body').append(modalContent);
            const modal = new bootstrap.Modal(document.getElementById('announcementModal'));
            modal.show();

            $('#announcementModal').on('hidden.bs.modal', function() {
                $(this).remove();
            });
        };
    });


    carouselElement.addEventListener('slid.bs.carousel', function() {
        const cards = carouselElement.querySelectorAll(
            '.carousel-item.active .announcement-card'
        );

        cards.forEach(card => {
            card.style.animation = 'none';
            card.offsetHeight; 
            card.style.animation = '';
        });
    });



   function openImageModal(imageUrl, title = '') {
    // Remove any existing modal
    $('#imagePreviewModal').remove();

    const modalHtml = `
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content bg-dark">

                <!-- Close button -->
                <div class="modal-header border-0">
                    <button type="button" class="btn-close btn-close-white ms-auto" data-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body d-flex align-items-center justify-content-center p-0">
                    <img src="${imageUrl}" alt="${title}" class="img-fluid" style="max-height: 95vh; max-width: 95vw; object-fit: contain;">
                </div>

            </div>
        </div>
    </div>
    `;

    $('body').append(modalHtml);

    const modalEl = document.getElementById('imagePreviewModal');
    const modal = new bootstrap.Modal(modalEl, {
        backdrop: true,
        keyboard: true
    });

    modal.show();

    modalEl.addEventListener('hidden.modal', () => {
        $(modalEl).remove();
    });
}

</script>

<?= $this->render('partial/bottomlayout_view'); ?>