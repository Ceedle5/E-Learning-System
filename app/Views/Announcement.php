<?= $this->render('partial/header'); ?>

<style>
    :root {
        --bs-primary: #3498db;
        --bs-secondary: #2ecc71;
        --bs-success: #1abc9c;
        --bs-warning: #f1c40f;
        --bs-danger: #e74c3c;
    }

    .char-counter {
        display: block;
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }

    .char-counter.warning {
        color: var(--bs-warning);
        font-weight: 500;
    }

    .char-counter.danger {
        color: var(--bs-danger);
        font-weight: bold;
    }

    .info-badge {
        display: block;
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.25rem;
        font-style: italic;
    }

    .chosen-container-multi .chosen-choices {
        min-height: 42px;
        padding: 4px;
    }

    .chosen-container-multi .chosen-choices li.search-choice {
        background: linear-gradient(to bottom, #3498db 0%, #2980b9 100%);
        border: 1px solid #2980b9;
        color: white;
        padding: 4px 24px 4px 8px;
        margin: 3px 3px 3px 0;
        border-radius: 4px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .chosen-container-multi .chosen-choices li.search-choice .search-choice-close {
        background-position: right -11px;
        opacity: 0.8;
    }

    .chosen-container-multi .chosen-choices li.search-choice .search-choice-close:hover {
        opacity: 1;
    }

    .chosen-container-active.chosen-with-drop .chosen-choices {
        border-color: #66afe9;
    }

    /* Better visual feedback for empty state */
    .chosen-container-multi .chosen-choices .search-field input[type="text"] {
        height: 30px;
        line-height: 30px;
    }

    /* File preview styling */
    #filePreview {
        display: none;
        margin-top: 1rem;
        padding: 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        background: #f8f9fa;
    }

    #filePreview.show {
        display: block;
    }


    /* Bootstrap 5 + Chosen fix */
    .chosen-container {
        display: block !important;
        width: 100% !important;
    }

    .chosen-container-multi .chosen-choices {
        min-height: 38px;
        padding: 4px 8px;
    }

    .chosen-container-multi .chosen-results .result-selected {
        display: list-item !important;
    }

    .chosen-container .chosen-drop {
        z-index: 2000;
    }

</style>
<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title"><i class="fa fa-bell"></i> Create Notification </h4>
                <div class="d-flex justify-content-between align-items-center mb-10">
                    <button type="button" class="btn btn-primary" id="po-action">
                        <span class="po-action-icon-container">
                            <i class="fa fa-plus-circle po-action-icon"></i>
                            &nbsp;<span class="po-action-label">Request</span>
                        </span>
                    </button>
                </div>
            </div>


            <div class="container-fluid mt-4" id="notificationFormWrapper">
                <div class="accordion accordion-flush" id="notificationAccordion">

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseOne" aria-expanded="true" aria-controls="flush-collapseOne">
                                General Information
                            </button>
                        </h2>
                        <div id="flush-collapseOne" class="accordion-collapse" aria-labelledby="flush-headingOne"
                            data-bs-parent="#notificationAccordion">
                            <div class="accordion-body">

                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <label class="fw-bold">Subject / Title&nbsp;<font color="red">*</font></label>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <input type="text" id="subject" name="subject" class="form-control"
                                            placeholder="Enter notification subject" maxlength="150" required>
                                        <span class="char-counter" id="subjectCounter">0/150</span>
                                    </div>
                                </div>

                                <!-- <div class="row mt-3">
                                    <div class="col-md-12">
                                        <label class="fw-bold">Message Body&nbsp;<font color="red">*</font></label>
                                    </div>
                                </div> -->

                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <label class="fw-bold"> Message Body <font color="red">*</font> </label>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <textarea id="messageBody" name="messageBody" class="form-control" rows="6" placeholder="Enter notification message" required> </textarea>
                                    </div>
                                </div>
                                <!-- 
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <textarea id="messageBody" name="messageBody" class="form-control"
                                            rows="6" placeholder="Enter notification message"
                                            maxlength="4000" required></textarea>
                                        <span class="char-counter" id="bodyCounter">0/4000</span>
                                    </div>
                                </div> -->

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label for="expiration" class="">Expiration Date</label>
                                        <input type="date" id="expiration" name="expiration" class="form-control"
                                            min="<?= date('Y-m-d') ?>">
                                        <span class="info-badge">Leave empty for no expiration</span>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingTwo">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseTwo"
                                aria-expanded="false"
                                aria-controls="flush-collapseTwo">
                                Targeting & Visibility
                            </button>
                        </h2>
                        <div id="flush-collapseTwo"
                            class="accordion-collapse collapse"
                            aria-labelledby="flush-headingTwo"
                            data-bs-parent="#notificationAccordion">
                            <div class="accordion-body">
                                <div class="row mb-2">
                                    <div class="col-12">
                                        <label class="fw-bold">Who can see this notification?</label>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="visibility" class="form-label">
                                            Visibility (User Roles)
                                        </label>
                                        <select id="visibility" name="visibility[]" class="chosen-select" multiple
                                            data-placeholder="Select roles or leave empty for all">
                                            <option value="head_office">Head Office</option>
                                            <option value="branches">All Branches</option>
                                            <option value="employees">All Employees</option>
                                            <!-- <option value="employee_spe">Employee Specific</option> -->
                                            <option value="branch_spe">Branch Specific</option>
                                        </select>
                                        <span class="info-badge">
                                            Select specific roles or leave empty for all users
                                        </span>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="branchSpecific" class="form-label"> Branch Specific </label>
                                        <select id="branchSpecific" name="branchSpecific[]" class="chosen-select" multiple data-placeholder="Select branches or leave empty for all"></select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Attachment -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                Attachment (Optional)
                            </button>
                        </h2>
                        <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree"
                            data-bs-parent="#notificationAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    <div class="col-lg-12 mt-5">
                                        <h5>
                                            <span>Upload Attachment</span>
                                            <sup>
                                                <i class="fa fa-question-circle" data-bs-toggle="tooltip" data-bs-title="Uploading a screenshot of your Grab/Lazada/Shopee address help us to easily verify your home/office address."></i>
                                            </sup>
                                        </h5>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <input type="file" name="fileInput" id="fileInput" class="form-control" style="margin-top: 10px;" accept="image/png, image/jpeg">
                                                <center><span id="fileInput"></span></center>
                                            </div>
                                            <div class="col-lg-6">

                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                </div>

                <input type="hidden" name="notification_id" id="notification_id">

                <div class="row mt-4 align-items-center">
                    <div class="d-flex justify-content-end gap-2">
                        <div class="col-md-4">
                            <button class="form-control btn btn-outline-danger" id="btnClearNotification">
                                <i class="fa fa-times"></i>&nbsp;Clear
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button class="form-control btn btn-primary" id="saveNotification">
                                <i class="fa fa-floppy-o"></i>&nbsp;Submit
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            <div class="container-fluid mt-4 d-none" id="notificationTableWrapper">
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">
                                <i class="fa fa-list"></i> Published Notifications
                            </h5>

                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped" id="notificationsTable">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Expiration</th>
                                        <th>Visibility</th>
                                        <th>Branch</th>
                                        <th>Date Created</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<script>
    $(document).ready(function() {

        $('.chosen-select').chosen({
            width: '100%'
        });


        // getDropdown('branchSpecific', 'Announcement/branchList');

        // $('#visibility').on('change', function() {
        //     const selected = $(this).val() || [];

        //     $('#branchSpecific') .val([]) .prop('disabled', true) .trigger('chosen:updated');

        //     if (selected.includes('head_office')) {
        //         getDropdown('branchSpecific', 'Announcement/branchListHeadOffice');
        //         $('#branchSpecific').prop('disabled', false);
        //         return;
        //     }

        //     if ( selected.includes('employees') || selected.includes('branches') || selected.includes('branch_spe')
        //     ) {
        //         getDropdown('branchSpecific', 'Announcement/branchList');
        //         $('#branchSpecific').prop('disabled', false);
        //         return;
        //     }
        // });

        $('#visibility').on('change', function() {
            const selected = $(this).val() || [];

            $('#branchSpecific').val([]).trigger('chosen:updated');

            let endpoint = null;

            if (selected.includes('head_office')) {
                endpoint = 'Announcement/branchListHeadOffice';
            } else if (selected.includes('branches')) {
                endpoint = 'Announcement/branchListExceptHeadOffice';
            } else if (selected.includes('employees') || selected.includes('branch_spe')) {
                endpoint = 'Announcement/branchList';
            }

            if (endpoint) {
                $('#branchSpecific').prop('disabled', false);
                getDropdown('branchSpecific', endpoint);
            } else {
                $('#branchSpecific').prop('disabled', true);
            }
        });
        // getDropdown('branchSpecific', 'Announcement/branchList');


        $('#messageBody').summernote({
            height: 220,
            minHeight: 150,
            maxHeight: 400,

            placeholder: 'Enter announcement message here...',

            dialogsInBody: true,
            disableResizeEditor: true,

            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                ['font', ['fontsize', 'fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['view', [ 'codeview']],
                ['insert', ['link']],
            ],

            fontSizes: ['5','10', '12', '14', '16', '18', '20', '24', '28'],
            fontNames: ['Arial', 'Calibri', 'Times New Roman', 'Verdana'],

            callbacks: {
                onPaste: function(e) {
                    let bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                    e.preventDefault();
                    document.execCommand('insertText', false, bufferText);
                },

                onKeyup: function() {
                    let content = $(this).summernote('code').replace(/<[^>]*>/g, '');
                    if (content.length > 3000) {
                        alert('Maximum 3000 characters only.');
                        $(this).summernote('undo');
                    }
                }
            }
        });

        $('#visibility').trigger('chosen:updated');
    });




    $(document).ready(function() {
        $('#subject').on('input', function() {
            updateCharCounter(this, 'subjectCounter', 150);
        });

        function updateCharCounter(input, counterId, maxLength) {
            const length = $(input).val().length;
            const counter = $('#' + counterId);
            counter.text(length + '/' + maxLength);

            counter.removeClass('warning danger');
            if (length > maxLength * 0.9) {
                counter.addClass('danger');
            } else if (length > maxLength * 0.75) {
                counter.addClass('warning');
            }
        }

        let selectedFile = null;

        $('#fileInput').on('change', function(e) {
            if (e.target.files.length > 0) {
                handleFileSelect(e.target.files[0]);
            }
        });

        function handleFileSelect(file) {
            if (file.size > 10485760) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Too Large',
                    text: 'File size exceeds 10MB limit.'
                });
                return;
            }

            selectedFile = file;
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            const fileName = file.name;
            const fileType = file.type;

            $('#fileName').text(fileName);
            $('#fileSize').text(fileSize + ' MB');

            let iconClass = 'fa-file';
            let iconColor = '#64748b';

            if (fileType.startsWith('image/')) {
                iconClass = 'fa-file-image-o';
                iconColor = '#3498db';
            } else if (fileType.includes('pdf')) {
                iconClass = 'fa-file-pdf-o';
                iconColor = '#e74c3c';
            }

            $('#filePreviewIcon i').attr('class', 'fa ' + iconClass).css('color', iconColor);
            $('#filePreview').addClass('show');
        }

        $('#removeFile').on('click', function() {
            selectedFile = null;
            $('#fileInput').val('');
            $('#filePreview').removeClass('show');
        });


        $('#saveNotification').on('click', function() {
            const subject = $('#subject').val().trim();
            const messageBody = $('#messageBody').summernote('code');

            if (!subject) {
                return message('error', 'Please enter a subject', 2000, true, '#subject');
            }

            if ($('#messageBody').summernote('isEmpty')) {
                return message('error', 'Please enter a message body', 2000, true);
            }


            const notificationData = {
                subject: subject,
                messageBody: messageBody,
                expiration: $('#expiration').val() || null,
                visibility: $('#visibility').val() || [],
                branches: $('#branchSpecific').val() || [],
                notification_id: $('#notification_id').val() || null
            };

            const formData = new FormData();
            formData.append('data', JSON.stringify(notificationData));

            const fileInput = $('#fileInput')[0];
            if (fileInput && fileInput.files && fileInput.files[0]) {
                formData.append('attachment', fileInput.files[0]);
            }

            showSavingMessage();

            $.ajax({
                url: baseUrl() + 'Announcement/save',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if (response.status === 'SUCCESS') {
                        message('success', response.msg || 'Notification saved successfully!', 2000, false);
                        clearNotificationForm();
                        $('#notification_id').val('');

                        if (typeof loadNotifications === 'function' && $('#notificationTableWrapper').is(':visible')) {
                            loadNotifications();
                        }
                    } else {
                        console.log(response);
                        message('error', response.msg || 'Failed to save notification', 2000, true);
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    console.error('Save error:', error);
                    message('error', 'Error saving notification', 2000, true);
                }
            });
        });

        function clearNotificationForm() {
            $('#subject').val('');
            $('#messageBody').summernote('code', '');
            $('#expiration').val('');
            $('#fileInput').val('');
            $('#notification_id').val('');

            $('#visibility').val([]).trigger('chosen:updated');
            $('#branchSpecific').val([]).trigger('chosen:updated');

            $('#subjectCounter').text('0/150');
        }

        $('#subject').on('input', function() {
            const length = $(this).val().length;
            $('#subjectCounter').text(length + '/150');
        });


        $('#btnClearNotification').on('click', function() {
            clearNotificationForm();
        });


        function displayNotification(data) {
            const notifHtml = `
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <h6><i class="fa fa-bell"></i> ${data.subject}</h6>
                            <div class="mb-1">${data.messageBody}</div>
                        <small class="text-muted">
                            <strong>Visibility:</strong> ${data.visibility} | 
                            <strong>Branches:</strong> ${data.branches}
                        </small>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
            $('#notificationsList').prepend(notifHtml);
        }

        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    });


    let showingTable = false;

    $('#po-action').on('click', function() {
        showingTable = !showingTable;

        if (showingTable) {
            $('#notificationFormWrapper').addClass('d-none');
            $('#notificationTableWrapper').removeClass('d-none');

            $('.po-action-label').text('Back');
            $('.po-action-icon')
                .removeClass('fa-plus-circle')
                .addClass('fa-backward');

            loadNotificationsTable();

        } else {
            $('#notificationTableWrapper').addClass('d-none');
            $('#notificationFormWrapper').removeClass('d-none');

            $('.po-action-label').text('Request');
            $('.po-action-icon')
                .removeClass('fa-backward')
                .addClass('fa-plus-circle');
        }
    });


    function loadNotificationsTable() {
        if ($.fn.DataTable.isDataTable('#notificationsTable')) {
            $('#notificationsTable').DataTable().ajax.reload();
            return;
        }

        $('#notificationsTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: '<?= site_url("Announcement/list") ?>',
                type: 'GET',
                dataSrc: 'data'
            },
            columns: [{
                    data: 'Subject'
                },
                {
                    data: 'Expiration'
                },
                {
                    data: 'Visibility'
                },
                {
                    data: 'Branch'
                },

                {
                    data: 'DateCreated'
                }

            ],
            order: [
                [4, 'desc']
            ]
        });
    }
</script>

<?= $this->render('partial/bottomlayout_view'); ?>