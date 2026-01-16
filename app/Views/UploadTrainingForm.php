<?= $this->render('partial/header'); ?>

<style>


</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">
                            <i class="fa fa-upload"></i> Upload Training Material
                        </h4>
                       
                    </div>

                    <div class="container-fluid mt-4" id="trainingFormWrapper">
                        <div class="accordion accordion-flush" id="trainingAccordion">

                            <!-- Basic Information -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingOne">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseOne" aria-expanded="true" aria-controls="flush-collapseOne">
                                        Basic Information
                                    </button>
                                </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse show" aria-labelledby="flush-headingOne"
                                    data-bs-parent="#trainingAccordion">
                                    <div class="accordion-body">

                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <label class="fw-bold">Training Title&nbsp;<font color="red">*</font></label>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <input type="text" id="trainingTitle" name="trainingTitle" class="form-control"
                                                    placeholder="e.g. Customer Service Excellence" maxlength="150" required>
                                                <span class="char-counter" id="titleCounter">0/150</span>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <label class="fw-bold">Description&nbsp;<font color="red">*</font></label>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <textarea id="trainingDescription" name="trainingDescription" class="form-control"
                                                    rows="4" placeholder="Brief overview of the training material" required></textarea>
                                            </div>
                                        </div>

                                        <div class="row mt-3 g-3">
                                            <div class="col-md-6">
                                                <label for="materialType" class="fw-bold">Material Type&nbsp;<font color="red">*</font></label>
                                                <select id="materialType" name="materialType" class="form-select" required>
                                                    <option value="">Select material type</option>
                                                    <option value="video">Video</option>
                                                    <option value="pdf">PDF Document</option>
                                                    <option value="powerpoint">PowerPoint</option>
                                                    <option value="interactive">Interactive Module</option>
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="duration" class="fw-bold">Estimated Duration&nbsp;<font color="red">*</font></label>
                                                <input type="text" id="duration" name="duration" class="form-control"
                                                    placeholder="e.g. 45 minutes" required>
                                                <span class="info-badge">Approximate time to complete</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Content Upload -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseTwo"
                                        aria-expanded="false"
                                        aria-controls="flush-collapseTwo">
                                        Content Upload
                                    </button>
                                </h2>
                                <div id="flush-collapseTwo"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingTwo"
                                    data-bs-parent="#trainingAccordion">
                                    <div class="accordion-body">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <label class="fw-bold">Select File&nbsp;<font color="red">*</font></label>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <input type="file" name="trainingFile" id="trainingFile" class="form-control"
                                                    accept=".mp4,.pdf,.ppt,.pptx" required>
                                               
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <label class="fw-bold">Thumbnail Image (Optional)</label>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <input type="file" name="thumbnailFile" id="thumbnailFile" class="form-control"
                                                    accept="image/png, image/jpeg">
                                               
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                        Gamification Settings
                                    </button>
                                </h2>
                                <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree"
                                    data-bs-parent="#trainingAccordion">
                                    <div class="accordion-body">

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="xpReward" class="fw-bold">XP Reward&nbsp;<font color="red">*</font></label>
                                                <input type="number" id="xpReward" name="xpReward" class="form-control"
                                                    value="100" min="0" step="10" required>
                                                <span class="info-badge">Experience points earned upon completion</span>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="passingRequirement" class="fw-bold">Passing Requirement&nbsp;<font color="red">*</font></label>
                                                <select id="passingRequirement" name="passingRequirement" class="form-select" required>
                                                    <option value="">Select requirement</option>
                                                    <option value="watch_90">Watch / Read 90%</option>
                                                    <option value="exam">Exam Required (70% passing)</option>
                                                    <option value="both">Both Watch & Exam</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <label class="fw-bold">Certificate Template</label>
                                                <select id="certificateTemplate" name="certificateTemplate" class="form-select">
                                                    <option value="">No certificate</option>
                                                    <option value="standard">Standard Certificate</option>
                                                    <option value="advanced">Advanced Certificate</option>
                                                    <option value="excellence">Certificate of Excellence</option>
                                                </select>
                                                <span class="info-badge">Select certificate to be issued upon completion</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingFour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                        Assignment & Visibility
                                    </button>
                                </h2>
                                <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour"
                                    data-bs-parent="#trainingAccordion">
                                    <div class="accordion-body">

                                        <div class="row mb-2">
                                            <div class="col-12">
                                                <label class="fw-bold">Who should take this training?</label>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="targetAudience" class="form-label">Target Audience</label>
                                                <select id="targetAudience" name="targetAudience" class="form-select">
                                                    <option value="all">All Employees</option>
                                                    <option value="department">Specific Department</option>
                                                    <option value="branch">Specific Branch</option>
                                                    <option value="role">Specific Role</option>
                                                </select>
                                                <span class="info-badge">Define who can access this training</span>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="department" class="form-label">Department (if applicable)</label>
                                                <select id="department" name="department[]" class="chosen-select" multiple
                                                    data-placeholder="Select departments">
                                                    <option value="sales">Sales</option>
                                                    <option value="it">IT</option>
                                                    <option value="hr">Human Resources</option>
                                                    <option value="finance">Finance</option>
                                                    <option value="operations">Operations</option>
                                                    <option value="management">Management</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <label for="trainingStatus" class="form-label">Training Status</label>
                                                <select id="trainingStatus" name="trainingStatus" class="form-select">
                                                    <option value="draft">Save as Draft</option>
                                                    <option value="active">Publish & Make Available</option>
                                                    <option value="scheduled">Schedule for Later</option>
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="publishDate" class="form-label">Publish Date (if scheduled)</label>
                                                <input type="date" id="publishDate" name="publishDate" class="form-control"
                                                    min="<?= date('Y-m-d') ?>">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <input type="hidden" name="training_id" id="training_id">

                        <!-- Action Buttons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="help-text">
                                        <i class="fa fa-info-circle"></i> This training will be available for assignment after upload
                                    </span>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-outline-secondary" id="btnClearTraining">
                                            <i class="fa fa-times"></i> Clear
                                        </button>
                                        <button class="btn btn-outline-danger" id="btnSaveDraft">
                                            <i class="fa fa-floppy-o"></i> Save as Draft
                                        </button>
                                        <button class="btn btn-primary" id="saveTraining">
                                            <i class="fa fa-upload"></i> Upload Training
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="container-fluid mt-4 d-none" id="trainingTableWrapper">
                        <div class="card mt-4">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fa fa-list"></i> Published Trainings
                                    </h5>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped" id="trainingsTable">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Type</th>
                                                <th>Duration</th>
                                                <th>Status</th>
                                                <th>Date Created</th>
                                                <th>Actions</th>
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
    </div>
</div>

<script>
        $(document).ready(function() {
            $('.chosen-select').chosen({
                width: '100%'
            });

            $('#trainingTitle').on('input', function() {
                const length = $(this).val().length;
                $('#titleCounter').text(length + '/150');
            });

            $('#btnClearTraining').on('click', function() {
                if (confirm('Are you sure you want to clear all fields?')) {
                    $('#trainingFormWrapper')[0].reset();
                    $('#titleCounter').text('0/150');
                }
            });

            $('#btnSaveDraft').on('click', function() {
                alert('Training saved as draft');
            });

            $('#saveTraining').on('click', function() {
                alert('Training uploaded successfully!');
            });
        });
    </script>

<?= $this->render('partial/bottomlayout_view'); ?>