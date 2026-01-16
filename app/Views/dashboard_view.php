<?= $this->render('partial/header'); ?>


<style>
	:root {
		--bs-primary: #dc3545;
		--bs-secondary: #6c757d;
		--bs-success: #198754;
		--bs-warning: #ffc107;
		--bs-danger: #dc3545;
		--primary-red: #dc3545;
		--dark-red: #b02a37;
		--light-red: #f8d7da;
		--accent-red: #c82333;
	}

	body {
		font-family: 'Poppins', sans-serif;
		background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
		min-height: 100vh;
	}

	.page-title {
		font-size: 2rem;
		font-weight: 700;
		color: #212529;
		margin-bottom: 2rem;
		position: relative;
		padding-bottom: 0.75rem;
		font-family: 'Roboto Slab', serif;
	}

	.page-title::after {
		content: '';
		position: absolute;
		bottom: 0;
		left: 0;
		width: 80px;
		height: 4px;
		background: linear-gradient(90deg, var(--primary-red), var(--accent-red));
		border-radius: 2px;
	}

	.kpi-card {
		background: #ffffff;
		border-radius: 16px;
		padding: 1.75rem;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07), 0 1px 3px rgba(0, 0, 0, 0.06);
		transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
		border: 1px solid transparent;
		position: relative;
		overflow: hidden;
		height: 100%;
	}

	.kpi-card::before {
		content: '';
		position: absolute;
		top: 0;
		left: 0;
		right: 0;
		height: 4px;
		background: linear-gradient(90deg, var(--primary-red), var(--accent-red));
		transform: scaleX(0);
		transform-origin: left;
		transition: transform 0.3s ease;
	}

	.kpi-card:hover {
		transform: translateY(-4px);
		box-shadow: 0 12px 24px rgba(220, 53, 69, 0.15), 0 4px 8px rgba(0, 0, 0, 0.1);
		border-color: var(--light-red);
	}

	.kpi-card:hover::before {
		transform: scaleX(1);
	}

	.kpi-icon {
		width: 64px;
		height: 64px;
		border-radius: 14px;
		background: linear-gradient(135deg, var(--primary-red), var(--accent-red));
		display: flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
		box-shadow: 0 4px 12px rgba(220, 53, 69, 0.25);
	}

	.kpi-icon i {
		font-size: 1.75rem;
		color: white;
	}

	.kpi-value {
		font-size: 2rem;
		font-weight: 700;
		color: #212529;
		line-height: 1.2;
		margin-bottom: 0.25rem;
	}

	.kpi-label {
		font-size: 0.875rem;
		color: #6c757d;
		font-weight: 500;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}

	.section-title {
		font-size: 1.5rem;
		font-weight: 700;
		color: #212529;
		margin-bottom: 1.5rem;
		font-family: 'Roboto Slab', serif;
	}

	.chart-card {
		background: #ffffff;
		border-radius: 16px;
		padding: 2rem;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07), 0 1px 3px rgba(0, 0, 0, 0.06);
		border: 1px solid #dee2e6;
		height: 100%;
	}

	.chart-title {
		font-size: 1.125rem;
		font-weight: 600;
		color: #212529;
		margin-bottom: 1.5rem;
		text-align: center;
	}

	.chart-container {
		position: relative;
		height: 280px;
	}

	.table-card {
		background: #ffffff;
		border-radius: 16px;
		padding: 2rem;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07), 0 1px 3px rgba(0, 0, 0, 0.06);
		border: 1px solid #dee2e6;
	}

	.table thead th {
		background: linear-gradient(135deg, #f8f9fa, #e9ecef);
		padding: 1rem;
		font-weight: 600;
		color: #212529;
		font-size: 0.875rem;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		border-bottom: 2px solid var(--primary-red);
		border-top: none;
	}

	.table tbody td {
		padding: 1rem;
		vertical-align: middle;
	}

	.table tbody tr {
		transition: background-color 0.2s ease;
	}

	.table tbody tr:hover {
		background-color: #fff5f5;
	}

	.badge {
		padding: 0.5rem 1rem;
		border-radius: 20px;
		font-size: 0.8125rem;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 0.3px;
	}

	.badge-status {
		background: linear-gradient(135deg, #198754, #157347);
		color: white;
		border: none;
	}

	.badge-completed {
		background: linear-gradient(135deg, var(--primary-red), var(--accent-red));
		color: white;
		border: none;
	}

	.badge-warning {
		background: linear-gradient(135deg, #ffc107, #ffb300);
		color: #000;
		border: none;
	}

	.btn-red {
		background: linear-gradient(135deg, var(--primary-red), var(--accent-red));
		color: white;
		padding: 0.875rem 2rem;
		border-radius: 10px;
		border: none;
		font-size: 1rem;
		font-weight: 600;
		cursor: pointer;
		transition: all 0.3s ease;
		display: inline-flex;
		align-items: center;
		gap: 0.5rem;
		text-decoration: none;
		box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
	}

	.btn-red:hover {
		transform: translateY(-2px);
		box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
		background: linear-gradient(135deg, var(--accent-red), var(--dark-red));
		color: white;
	}

	.btn-red i {
		font-size: 1.125rem;
	}
</style>
<div class="main-panel">
	<div class="content-wrapper">
		<div class="container-fluid">

			<div class="row">
				<div class="col-lg-12 height-card box-margin">
					<div class="card">
						<div class="card-body">

							<div class="tab-content">
								<h4 class="page-title">Training Overview</h4>

								<div class="row g-4 mb-5">
									<div class="col-md-6 col-lg-3">
										<div class="kpi-card">
											<div class="d-flex align-items-center">
												<div class="kpi-icon me-3">
													<i class="fa fa-book"></i>
												</div>
												<div>
													<div class="kpi-value">12</div>
													<div class="kpi-label">Total Trainings</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-3">
										<div class="kpi-card">
											<div class="d-flex align-items-center">
												<div class="kpi-icon me-3">
													<i class="fa fa-users"></i>
												</div>
												<div>
													<div class="kpi-value">184</div>
													<div class="kpi-label">Active Learners</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-3">
										<div class="kpi-card">
											<div class="d-flex align-items-center">
												<div class="kpi-icon me-3">
													<i class="fa fa-line-chart"></i>
												</div>
												<div>
													<div class="kpi-value">78%</div>
													<div class="kpi-label">Completion Rate</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-3">
										<div class="kpi-card">
											<div class="d-flex align-items-center">
												<div class="kpi-icon me-3">
													<i class="fa fa-certificate"></i>
												</div>
												<div>
													<div class="kpi-value">96</div>
													<div class="kpi-label">Certificates Issued</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<!-- DONUT CHARTS -->
								<!-- <h5 class="section-title">Training Analytics</h5>
								<div class="row g-4 mb-5">
									<div class="col-lg-4">
										<div class="chart-card">
											<h6 class="chart-title">Completion Status</h6>
											<div class="chart-container">
												<canvas id="completionChart"></canvas>
											</div>
										</div>
									</div>

									<div class="col-lg-4">
										<div class="chart-card">
											<h6 class="chart-title">Department Distribution</h6>
											<div class="chart-container">
												<canvas id="departmentChart"></canvas>
											</div>
										</div>
									</div>

									<div class="col-lg-4">
										<div class="chart-card">
											<h6 class="chart-title">Training Categories</h6>
											<div class="chart-container">
												<canvas id="categoryChart"></canvas>
											</div>
										</div>
									</div>
								</div> -->

								<!-- RECENT ACTIVITY -->
								<h5 class="section-title">Recent Training Activity</h5>

								<div class="table-card">
									<div class="table-responsive">
										<table class="table mb-0">
											<thead>
												<tr>
													<th>Training</th>
													<th>Department</th>
													<th>Assigned</th>
													<th>Status</th>
												</tr>
											</thead>
											<tbody>
												<tr>
													<td>Customer Service Excellence</td>
													<td>Sales</td>
													<td>120 Users</td>
													<td><span class="badge badge-status">Ongoing</span></td>
												</tr>
												<tr>
													<td>Code of Conduct</td>
													<td>All Departments</td>
													<td>184 Users</td>
													<td><span class="badge badge-completed">Completed</span></td>
												</tr>
												<tr>
													<td>Leadership Mastery</td>
													<td>Management</td>
													<td>36 Users</td>
													<td><span class="badge badge-warning">Low Completion</span></td>
												</tr>
												<tr>
													<td>Data Security Fundamentals</td>
													<td>IT</td>
													<td>48 Users</td>
													<td><span class="badge badge-status">Ongoing</span></td>
												</tr>
												<tr>
													<td>Advanced Excel Skills</td>
													<td>Finance</td>
													<td>28 Users</td>
													<td><span class="badge badge-completed">Completed</span></td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>

								<!-- <div class="mt-4 text-end">
									<a href="upload.html" class="btn-red">
										<i class="fa fa-upload"></i> Upload New Training
									</a>
								</div> -->

								
							</div>



						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>





<div class="modal fade" id="upload_attachment_modal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form id="uploadAttachmentForm" enctype="multipart/form-data">
				<div class="modal-header text-white">
					<h5 class="modal-title">
						<i class="fa fa-upload me-2"></i> Upload Corrected Document
					</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

				</div>
				<div class="modal-body">
					<input type="hidden" name="transactionID" id="uploadTransactionID"
						value="<?= isset($vendor['transactionID']) ? $vendor['transactionID'] : '' ?>">

					<div class="alert alert-info">
						<strong><i class="fa fa-info-circle"></i> Notice:</strong><br>
						This will be added to your existing documents and resubmitted for approval.
					</div>



					<div class="form-group">
						<label>Select Corrected File <span class="text-danger">*</span></label>
						<input type="file" name="attachment" class="form-control"
							id="fileInput" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>

					</div>

					<!-- <div class="form-group">
                        <label>Remarks (Optional)</label>
                        <textarea name="remarks" class="form-control" rows="3"
                            placeholder="Enter any remarks about the corrections made..."></textarea>
                    </div> -->
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">
						<i class="fa fa-times"></i> Close
					</button>
					<button type="submit" class="btn btn-primary" id="uploadBtn">
						<i class="fa fa-upload"></i> Upload & Resubmit
					</button>
				</div>
			</form>
		</div>
	</div>
</div>


<script>
	$('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
		localStorage.setItem('activeTab', $(e.target).attr('href'));
	});

	var activeTab = localStorage.getItem('activeTab');
	if (activeTab) {
		$('.nav-tabs a[href="' + activeTab + '"]').tab('show');
	}
</script>


<?= $this->render('partial/bottomlayout_view'); ?>