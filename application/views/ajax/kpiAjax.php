<div class="activityBox">
	<div class="card_header">
		<h4 class="mt-2" style=""><span class="headingSub">Project Highlights</span></h4>
	</div>
	<!-- KPI -->
<div class="card kpis">
	<div class="card-body">
		
			<div class="clickNumber">
				<p>Click on the numbers to view the listing.</p>
			</div>


			<div class="row">
				<div class="col-lg-7">
					<div class="projectHighlight">
						<h4>Activities</h4>
						<div class="otherAc">
							<div class="inncircle">
								<div class="primageBorder">
									<div class="card newBorderAdd">
										<div class="card-body p-2 col_fourth  m-0">
											<div class="">
												<img src="<?= base_url('assets/public/images/dashboard/icons-01.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
												<p class="mb-0  font-weight-bold">Activities started which were scheduled to start in last<select class="mr-2 d-inline kpi-block-select" data-id="1"><option value="1" <?=($daysBefore==1)? 'selected' : ''?>>1</option><option value="7" <?=($daysBefore==7)? 'selected' : ''?>>7</option> <option value="15" <?=($daysBefore==15)? 'selected' : ''?>>15</option> <option value="30"  <?=($daysBefore==30)? 'selected' : ''?>>30</option></select>Days</p>
											</div>
											<a href="<?=($activity_started_in_last_n_days) ? base_url('dashboard/kpi/1/'.$daysBefore.'/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title activity_started_in_last_n_days"><?=number_format_custom($activity_started_in_last_n_days)?></h3></a>
										</div>
									</div>
								</div>
								<div class="primageBorder">
									<div class="card newBorderAdd">
										<div class="card-body p-2 col_fourth m-0">
											<div class="">
												<img src="<?= base_url('assets/public/images/dashboard/icons-05.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
												<p class="mb-0  font-weight-bold">Activities moved from ontime to delayed in last <select class="mr-2 d-inline kpi-block-select" data-id="5"><option value="1" <?=($daysBefore==1)? 'selected' : ''?>>1</option><option value="7" <?=($daysBefore==7)? 'selected' : ''?>>7</option> <option value="15" <?=($daysBefore==15)? 'selected' : ''?>>15</option> <option value="30"  <?=($daysBefore==30)? 'selected' : ''?>>30</option></select>Days</p>
											</div>

											<a href="<?=($activity_ontime_to_delayed_n_days) ? base_url('dashboard/kpi/5/'.$daysBefore.'/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title activity_ontime_to_delayed_n_days"><?=number_format_custom($activity_ontime_to_delayed_n_days)?></h3></a>         						

										</div>
									</div>
								</div>
								
								<div class="primageBorder">
									<div class="card newBorderAdd">
										<div class="card-body p-2 col_fourth m-0">
											<div class="">
												<img src="<?= base_url('assets/public/images/dashboard/icons-03.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
												<p class="mb-0  font-weight-bold">Activities delay more than  <select class="mr-2 d-inline kpi-block-select" data-id="3"><option value="1" <?=($daysBefore==1)? 'selected' : ''?>>1</option><option value="7" <?=($daysBefore==7)? 'selected' : ''?>>7</option> <option value="15" <?=($daysBefore==15)? 'selected' : ''?>>15</option> <option value="30"  <?=($daysBefore==30)? 'selected' : ''?>>30</option></select>Days</p>
											</div>

											<a href="<?=($activity_delayed_by_n_days) ? base_url('dashboard/kpi/3/'.$daysBefore.'/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title activity_delayed_by_n_days"><?=number_format_custom($activity_delayed_by_n_days)?></h3></a>


										</div>
									</div>
								</div>
								<div class="primageBorder">
									<div class="card newBorderAdd">
										<div class="card-body p-2 col_fourth m-0">
											<div class="">
												<img src="<?= base_url('assets/public/images/dashboard/icons-04.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
												<p class="mb-0  font-weight-bold">Activities moved from delayed to ontime in last <select class="mr-2 d-inline kpi-block-select" data-id="4"><option value="1" <?=($daysBefore==1)? 'selected' : ''?>>1</option><option value="7" <?=($daysBefore==7)? 'selected' : ''?>>7</option> <option value="15" <?=($daysBefore==15)? 'selected' : ''?>>15</option> <option value="30"  <?=($daysBefore==30)? 'selected' : ''?>>30</option></select><BR>Days</p>
											</div>

											<a href="<?=($activity_delayed_to_ontime_n_days) ? base_url('dashboard/kpi/4/'.$daysBefore.'/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title activity_delayed_to_ontime_n_days"><?=number_format_custom($activity_delayed_to_ontime_n_days)?></h3></a>


										</div>
									</div>
								</div>
								
								<div class="primageBorder">
									<div class="card newBorderAdd">
										<div class="card-body p-2 col_fourth  m-0">
											<div class="">
												<img src="<?= base_url('assets/public/images/dashboard/icons-02.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
												<p class="mb-0  font-weight-bold">Activities which didn't start but were scheduled to start in last  <select class="mr-2 d-inline kpi-block-select" data-id="2"><option value="1" <?=($daysBefore==1)? 'selected' : ''?>>1</option><option value="7" <?=($daysBefore==7)? 'selected' : ''?>>7</option> <option value="15" <?=($daysBefore==15)? 'selected' : ''?>>15</option> <option value="30"  <?=($daysBefore==30)? 'selected' : ''?>>30</option></select>Days</p>
											</div>

											<a href="<?=($activity_scheduled_but_not_started_in_last_n_days) ? base_url('dashboard/kpi/2/'.$daysBefore.'/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title activity_scheduled_but_not_started_in_last_n_days"><?=number_format_custom($activity_scheduled_but_not_started_in_last_n_days)?></h3></a>

										</div>
									</div>
								</div>




								<div class="primageBorder">
									<div class="card newBorderAdd">
										<div class="card-body p-2 col_fourth m-0">
											<div class="">
												<img src="<?= base_url('assets/public/images/dashboard/icons-06.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
												<p class="mb-0  font-weight-bold">No. of task/activity timeline update request in last <select class="mr-2 d-inline kpi-block-select" data-id="6"><option value="1" <?=($daysBefore==1)? 'selected' : ''?>>1</option><option value="7" <?=($daysBefore==7)? 'selected' : ''?>>7</option> <option value="15" <?=($daysBefore==15)? 'selected' : ''?>>15</option> <option value="30"  <?=($daysBefore==30)? 'selected' : ''?>>30</option></select>Days</p>
											</div>

											<a href="<?=($change_request_in_last_n_days) ? base_url('dashboard/kpi/6/'.$daysBefore.'/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title change_request_in_last_n_days"><?=number_format_custom($change_request_in_last_n_days)?></h3></a>


										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="projectHighlight financeService">
						<h4>Financials</h4>
						<div class="otherAc">
								<div class="inncircle">
									<div class="primageBorder">
										<div class="card newBorderAdd">
											<div class="card-body p-2 col_fourth m-0">
												<div class="">
													<img src="<?= base_url('assets/public/images/dashboard/icons-07.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
													<p class="mb-0  font-weight-bold"> Invoices raised </p>
												</div>
												<a href="<?=(@$financialData['raised_invoice_count']) ? base_url('dashboard/finance_kpi/invoice_raised/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title open_delayed_tickets"><?=number_format_custom(@$financialData['raised_invoice_count'])?></h3></a>
											</div>
										</div>
									</div>

									<div class="primageBorder">
										<div class="card newBorderAdd">
											<div class="card-body p-2 col_fourth m-0">
												<div class="">
													<img src="<?= base_url('assets/public/images/dashboard/icons-08.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
													<p class="mb-0  font-weight-bold">Invoice Amount </p>
												</div>
												<a href="<?=(@$financialData['invoice_amount']) ? base_url('dashboard/finance_kpi/invoice_amount/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title open_delayed_tickets"><?=number_format_custom(@$financialData['invoice_amount'])?></h3></a>
											</div>
										</div>
									</div>

									<div class="primageBorder">
										<div class="card newBorderAdd">
											<div class="card-body p-2 col_fourth m-0">
												<div class="">
													<img src="<?= base_url('assets/public/images/dashboard/icons-09.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
													<p class="mb-0  font-weight-bold">Invoice Pending </p>
												</div>
												<a href="<?=(@$financialData['pending_invoice_count']) ? base_url('dashboard/finance_kpi/invoice_pending/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title open_delayed_tickets"><?=number_format_custom(@$financialData['pending_invoice_count'])?></h3></a>
											</div>
										</div>
									</div>

									<div class="primageBorder">
										<div class="card newBorderAdd">
											<div class="card-body p-2 col_fourth m-0">
												<div class="">
													<img src="<?= base_url('assets/public/images/dashboard/icons-10.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
													<p class="mb-0  font-weight-bold">Invoice Approved </p>
												</div>
												<a href="<?=(@$financialData['approved_invoice_count']) ? base_url('dashboard/finance_kpi/invoice_approved/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title open_delayed_tickets"><?=number_format_custom(@$financialData['approved_invoice_count'])?></h3></a>
											</div>
										</div>
									</div>

									<div class="primageBorder">
										<div class="card newBorderAdd">
											<div class="card-body p-2 col_fourth m-0">
												<div class="">
													<img src="<?= base_url('assets/public/images/dashboard/icons-11.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
													<p class="mb-0  font-weight-bold">Cost Allocated </p>
												</div>
												<a href="<?=(@$financialData['total_cost_allocated']) ? base_url('dashboard/DashboardActivityListing/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title open_delayed_tickets"><?=number_format_custom(@$financialData['total_cost_allocated'])?></h3></a>
											</div>
										</div> 
									</div> 

									<div class="primageBorder">
										<div class="card newBorderAdd">
											<div class="card-body p-2 col_fourth m-0">
												<div class="">
													<img src="<?= base_url('assets/public/images/dashboard/icons-12.svg') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
													<p class="mb-0  font-weight-bold">Expenditure incurred </p>
												</div>
												<a href="<?=(@$financialData['total_expenditure_incurred']) ? base_url('dashboard/DashboardActivityListing/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title open_delayed_tickets"><?=number_format_custom(@$financialData['total_expenditure_incurred'])?></h3></a>
											</div>
										</div>
									</div>
								</div>
						</div>
					</div>

				</div>
				
			</div>
		
		<div class="allCircle">
			<div class="inncircle">
	<!----new kpi addd--start---->
<!-- <div class="primageBorder">
				<div class="card newBorderAdd">
					<div class="card-body p-2 col_fourth m-0">
						<div class="">
							
							<p class="mb-0  font-weight-bold">No. of activities where expenditure incurred is more than cost allocated </p>
						</div>
						<a href="<?=($open_delayed_tickets) ? base_url('dashboard/kpi/7/'.$daysBefore.'/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title open_delayed_tickets"><?=number_format_custom($open_delayed_tickets)?></h3></a>
					</div>
				</div>
			</div> -->

		<!-- 	<div class="primageBorder">
				<div class="card newBorderAdd">
					<div class="card-body p-2 col_fourth m-0">
						<div class="">
						
							<p class="mb-0  font-weight-bold">No. of activities where physical progress is 100% but cost allocated is less than expenditure incurred </p>
						</div>
						<a href="<?=($open_delayed_tickets) ? base_url('dashboard/kpi/7/'.$daysBefore.'/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title open_delayed_tickets"><?=number_format_custom($open_delayed_tickets)?></h3></a>
					</div>
				</div>
			</div>
 -->
			<!-- <div class="primageBorder">
				<div class="card newBorderAdd">
					<div class="card-body p-2 col_fourth m-0">
						<div class="">
							
							<p class="mb-0  font-weight-bold">No. of open delayed tickets  </p>
						</div>

						<a href="<?=($open_delayed_tickets) ? base_url('dashboard/kpi/7/'.$daysBefore.'/'.$project_id) : 'javascript:void(0)'?>"><h3 class="timer count-title open_delayed_tickets"><?=number_format_custom($open_delayed_tickets)?></h3></a>


					</div>
				</div>
			</div> -->


<!----new kpi addd--end---->

		<!-- 	<div class="primageBorder">
				<div class="card newBorderAdd">
					<div class="card-body p-2 col_fourth m-0">
						<div class=""> 
							
							<p class="mb-0  font-weight-bold">Air Quality Index (AQI) at the project site in current week</p>
						</div>
						
						<a href="<?=($wk0_no) ? 'javascript:void(0)' : 'javascript:void(0)'?>"><h3 class="timer count-title open_delayed_tickets"><?=$wk0_no?></h3></a>


					</div>
				</div>
			</div> -->

			</div>
						<div class="col-md-12" style="display: none;">
								<div class="card bg-soft-primary">
									<div class="card-body p-2 col_fourth m-0">

										<div class="col-md-2" style="display: flex;">
											<div class="d-flex align-items-center" style="">
												<img src="<?= base_url('assets/public/images/worker_new.png') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
												<p class="mb-0 font-weight-bold">Manpower Details</p>
											</div>

											
												<div class="col-md-10">
												<div class="row list-inline finance_listing mb-0" style="">
												<div class="col-md-4 d-flex align-items-center">
													<div class="single_manpower" style="">
													<span><strong>Onsite</strong></span>
													<h3 class="timer count-title onsite d-inline"> <?=number_format_custom($onsite)?></h3>
													
													<span><strong>Offsite</strong></span>
													<h3 class="timer count-title offsite d-inline"> <?=number_format_custom($offsite)?></h3>
												</div>
												</div>
												<div class="col-md-4 d-flex align-items-center">
													<div class="single_manpower" style="">
													<span><strong>Onsite</strong></span>
													<h3 class="timer count-title onsite d-inline"> <?=number_format_custom($onsite)?></h3>
													
													<span><strong>Offsite</strong></span>
													<h3 class="timer count-title offsite d-inline"> <?=number_format_custom($offsite)?></h3>
												</div>
												</div>
												<div class="col-md-4 d-flex align-items-center">
													<div class="single_manpower" style="">
													<span><strong>Onsite</strong></span>
													<h3 class="timer count-title onsite d-inline"> <?=number_format_custom($onsite)?></h3>
													
													<span><strong>Offsite</strong></span>
													<h3 class="timer count-title offsite d-inline"> <?=number_format_custom($offsite)?></h3>
												</div>
												</div>

												<!-- <div class="single_manpower" style="">
													<span><strong>Onsite</strong></span>
													<h3 class="timer count-title onsite d-inline"> <?=$onsite?></h3>
													
													<span><strong>Offsite</strong></span>
													<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
												</div>
												<div class="single_manpower" style="">
													<span><strong>Skilled</strong></span>
													<h3 class="timer count-title offsite d-inline"> <?=$skilled?></h3>

													<span><strong>Unskilled</strong></span>
													<h3 class="timer count-title offsite d-inline"> <?=$unskilled?></h3>
												</div>
												<div class="single_manpower">
													<span><strong>Technical Staff</strong></span>
													<h3 class="timer count-title offsite d-inline"> <?=$permanent?></h3>

													<span><strong>Work Force Vaccinated</strong></span>
													<h3 class="timer count-title offsite d-inline"> <?=$contractual?></h3>
												</div> -->
					         							<!-- <div class="single_manpower">
					         								<span><strong>Permanent</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$permanent?></h3>
					         							
					         								<span><strong>Contractual</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$contractual?></h3>
					         							</div> -->


					         						</div> 
					         					</div>

					         							<!-- <div class="row">
					         							<div class="col-md-3 d-flex align-items-center pl-0" style="border-right: 1px dashed #a7a5a5;max-width: fit-content;margin-right: 25px;padding-right: 25px;">
					         								<div class="single_manpower">
					         								<span><strong>Onsite</strong></span>
															<h3 class="timer count-title onsite d-inline"> <?=$onsite?></h3>
														</div>
					         							<div class="single_manpower">
					         								<span><strong>Offsite</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
					         							</div>
					         							</div>

					         							<div class="col-md-3 d-flex align-items-center pl-0" style="border-right: 1px dashed #a7a5a5;max-width: fit-content;margin-right: 25px;padding-right: 25px;">
					         								<div class="single_manpower">
					         								<span><strong>Skilled</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
					         							</div>
					         							<div class="single_manpower">
					         								<span><strong>Unskilled</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
					         							</div>
					         							</div>

					         							<div class="col-md-3 d-flex align-items-center pl-0 pr-0">
					         								<div class="single_manpower">
					         								<span><strong>Permanent</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
					         							</div>
					         							<div class="single_manpower">
					         								<span><strong>Contractual</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
					         							</div>
					         							</div>
					         						</div> -->
					         					</div>
					         						<!-- <div class="d-flex align-items-center">
						         						<img src="<?= base_url('assets/public/images/worker_new.png') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
						         						<p class="mb-0 font-weight-bold">No. of manpower employed</p>
						         					</div> -->
					         						<!-- <div class="d-flex justify-content-around mt-1">
					         							<div>
					         								<span><strong>Onsite</strong></span>
															<h3 class="timer count-title onsite d-inline"> <?=$onsite?></h3>
														</div>
					         							<div>
					         								<span><strong>Offsite</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
					         							</div>
					         							<div>
					         								<span><strong>Permanent</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
					         							</div>
					         							<div>
					         								<span><strong>Contractual</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
					         							</div>
					         							<div>
					         								<span><strong>Skilled</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
					         							</div>
					         							<div>
					         								<span><strong>Unskilled</strong></span>
					         								<h3 class="timer count-title offsite d-inline"> <?=$offsite?></h3>
					         							</div>
					         							

					         						</div> -->



					         					</div>
					         				</div>
					         </div>

	         			<div class="col-md-12" style="display: none;">
	         				<div class="card bg-soft-primary">
	         					<div class="card-body p-2 col_fourth m-0">

	         						<div class="row mr-0">
	         							<div class="col-md-2">
	         								<div class="d-flex align-items-center" style="">
	         									<img src="<?= base_url('assets/public/images/worker_new.png') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
	         									<p class="mb-0 font-weight-bold">Manpower Details</p>
	         								</div>
	         							</div>
	         							<div class="col-md-10 pr-0">
	         								<div class="row list-inline finance_listing mb-0">
	         										<div class="col-md-3 d-flex align-items-center" style="border-right: 1px dashed #888888;padding: 0 70px;">
	         											<div class="a" style="margin-right: 15px;text-align: center;">
	         											<span style="width: 0;position: relative;top: -5px;"><strong>Onsite</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="margin: 0;font-size: 30px;    display: block !important;"> <?=number_format_custom($onsite)?></h3>
	         										</div>
	         										<div class="b" style="text-align: center;">
	         											<span style="width: 0;position: relative;top: -5px;"><strong>Offsite</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="margin: 0;font-size: 30px;    display: block !important;"> <?=number_format_custom($offsite)?></h3>
	         										</div>
	         										</div>
	         										<!-- <div class="col-md-2 d-flex align-items-center">
	         											
	         										</div> -->
	         										<div class="col-md-3 d-flex align-items-center" style="border-right: 1px dashed #888888;padding: 0 70px;">
	         											<div class="a" style="margin-right: 15px;text-align: center;">
	         											<span style="width: 0;position: relative;top: -5px;"><strong>Skilled</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="margin: 0;font-size: 30px;    display: block !important;"> <?=number_format_custom($skilled)?></h3>
	         										</div>
	         										<div class="b" style="text-align: center;">
	         											<span style="width: 0;position: relative;top: -5px;"><strong>Unskilled</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="margin: 0;font-size: 30px;    display: block !important;"> <?=number_format_custom($unskilled)?></h3>
	         										</div>
	         										</div>
	         										<!-- <div class="col-md-2 d-flex align-items-center">
	         											
	         										</div> -->
	         										<div class="col-md-3 d-flex align-items-center" style="border-right: 1px dashed #888888;padding: 0 35px;height: 53px;">
	         											<span class="single_cat"><strong>Technical Staff</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="font-size: 30px;"> <?=number_format_custom($permanent)?></h3>
	         										</div>
	         										<div class="col-md-3 d-flex align-items-center" style="padding: 0 35px;height: 53px;">
	         											<span class="single_cat"><strong>Work Force Vaccinated</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="font-size: 30px;"> <?=number_format_custom($workforce_vaccinated)?></h3>
	         										</div>
	         										<!-- <div class="col-md-2 d-flex align-items-center">
	         											
	         										</div> -->
	         								</div>
	         							</div>
	         						</div>
	         					</div>
	         				</div>
	         			</div>

	         			<div class="col-md-12" style="display: none;">
	         				<div class="card bg-soft-primary">
	         					<div class="card-body p-2 col_fourth m-0">

	         						<div class="row">
	         							<div class="col-md-2">
	         								<div class="d-flex align-items-center" style="">
	         									<img src="<?= base_url('assets/public/images/finance.png') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
	         									<p class="mb-0 font-weight-bold">Employment and Financial Details</p>
	         								</div>
	         							</div>
	         							<div class="col-md-10">
	         								<div class="row list-inline finance_listing mb-0 justify-content-between">
	         									<!-- <li class="list-inline-item" style="width: 27%;"> -->
	         										<div class="col-md-4 d-flex align-items-center" style="border-right: 1px dashed #888888;padding: 0 35px;height: 53px;">
	         											<span class="single_cat"><strong>Employment generated (in man-days)</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="margin-left: 3px;font-size: 30px;"> <?=number_format_custom($employment_generated)?> </h3>
	         										</div>
	         									<!-- </li> -->
	         									<!-- <li class="list-inl ine-item" style="width: 27%;"> -->
	         										<div class="col-md-4 d-flex align-items-center" style="border-right: 1px dashed #888888;padding: 0 35px;height: 53px;">
	         											<span class="single_cat"><strong>Expenditure Incurred till date (in <i class="fas fa-rupee-sign"></i> Cr.)</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="font-size: 30px;"> <?=number_format_custom($financial_progress)?></h3>
	         										</div>
	         									<!-- </li> -->
	         									<!-- <li class="list-inline-item" style="width: 27%;"> -->
	         										<div class="col-md-4  d-flex align-items-center" style="padding: 0 35px;height: 53px;">
	         											<span class="single_cat"><strong>Days elapsed since Project start</strong></span>
	         											<h3 class="timer count-title offsite d-inline ml-auto" style="font-size: 30px;"> <?=number_format_custom($number_of_days)?></h3>
	         										</div>
	         									<!-- </li> -->
	         								</div>
	         							</div>
	         						</div>
	         					</div>
	         				</div>
	         			</div>

	         			<div class="col-md-12" style="display: none;">
	         				<div class="card bg-soft-primary">
	         					<div class="card-body p-2 col_fourth m-0">

	         						<div class="row">
	         							<div class="col-md-2">
	         								<div class="d-flex align-items-center">
	         									<img src="<?= base_url('assets/public/images/cement-new.png') ?>" height="50px" class="mr-2 my-2 p-2 bg-light rounded">
	         									<p class="mb-0 font-weight-bold">Materials Consumption Details</p>
	         								</div>
	         							</div>
	         							<div class="col-md-10">
	         								<div class="row list-inline finance_listing mb-0">
	         									<!-- <li class="list-inline-item" style="width: 38%;"> -->
	         										<div class="col-md-3 d-flex align-items-center" style="border-right: 1px dashed #888888;padding: 0 35px;height: 53px;">
	         											<span class="single_cat"><strong>Fly ash used <br>(in Cubic Meter)</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="margin-left: 1px;font-size: 30px;"> <?=number_format_custom($flyash_used)?></h3>
	         										</div>
	         									<!-- </li> -->
	         									<!-- <li class="list-inline-item" style="width: 38%;"> -->
	         										<div class="col-md-3 d-flex align-items-center" style="border-right: 1px dashed #888888;padding: 0 35px;height: 53px;">
	         											<span class="single_cat"><strong>Steel used <br>(in MT)</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="font-size: 30px;"> <?=number_format_custom($steel_used)?></h3>
	         										</div>
	         									<!-- </li> -->
	         									<!-- <li class="list-inline-item" style="width: 38%;"> -->
	         										<div class="col-md-3 d-flex align-items-center" style="border-right: 1px dashed #888888;padding: 0 35px;height: 53px;">
	         											<span class="single_cat"><strong>Cement used <br>(in MT)</strong></span>
	         											<h3 class="timer count-title offsite d-inline" style="font-size: 30px;"> <?=number_format_custom($cement_used)?></h3>
	         										</div>
	         									<!-- </li> -->
	         									<!-- <li class="list-inline-item" style="width: 38%;"> -->
	         										<div class="col-md-3 d-flex align-items-center" style="padding: 0 35px;height: 53px;">
	         											<span class="single_cat"><strong>C&D Waste <br>(in MT)</strong></span>
	         											<h3 class="timer count-title offsite d-inline ml-auto" style="font-size: 30px;"> <?=number_format_custom($cnd_waste)?></h3>
	         										</div>
	         									<!-- </li> -->
	         								</div>
	         							</div>
	         						</div>
	         					</div>
	         				</div>
	         			</div>


	         		</div>
	         	</div>
	         </div>

 
         <!-- KPI --> 
</div>






