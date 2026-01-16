<?= $this->render('partial/header');?>
<div class="main-panel">
	<div class="content-wrapper">
		<div class="container-fluid">
			<div class="card mb-30">
				<div class="card-body pb-10">
					<div class="d-flex justify-content-between align-items-center mb-10">
							<h6 class="card-title mb-0">System Menus</h6>
							<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-animation="bounce" data-target="#newModal">
							<i class="fa fa-plus-circle"></i> Add Menu</button>
					</div>

					<!-- Dito ilalagay mga codes and add more here -->

					


				</div>
			</div>

		</div>
	</div>
</div>	
			

<script type="text/javascript">

$(function() {
	$('.chosen-select').chosen();
	$('.chosen-select-deselect').chosen({ allow_single_deselect: true });
	
});

</script>

<?= $this->render('partial/bottomlayout_view');?>