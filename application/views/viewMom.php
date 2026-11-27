<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<title>MoM | Suvidha Centre</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<?php $this->load->view('common/dashhead'); ?>
		<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker.css" rel="stylesheet" type="text/css" /> -->
		<!-- bhavika css -->
		<link href="<?= base_url('assets/public/css/bootstrap-datepicker.min.css'); ?>" rel="stylesheet" type="text/css">
		<link href="<?= base_url('assets/public/css/bootstrap-timepicker.min.css'); ?>" rel="stylesheet" type="text/css">
		<link href="<?= base_url('assets/public/css/select2.min.css'); ?>" rel="stylesheet" />
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
		<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
		<script type="text/javascript" src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>
		<link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
		<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		
		<style>
			
			/*new style meena 01-09-2022*/
			button.export_btn {background: #005bac;color: #fff;padding: 4px 15px;border-radius: 7px;font-size: 17px;cursor: pointer;border: none;margin-top: 10px;}
			#export_rod_popup.modal{background: #0000008c !important;}
			#export_rod_popup .modal-header {background:#6a0d0c !important;display: block;padding: 7px;}
			#export_rod_popup .modal-header h4{font-size: 15px;color: white;text-align: left;}
			#export_rod_popup .close{color: white;opacity: 1;font-size: 19px;}
			#export_rod_popup .modal-content{border:none;}
			#export_rod_popup .modal-body{padding:7px;padding-bottom: 20px;}
			#export_rod_popup .set_pd{padding:0px 15px 0px 15px;}
			.btn_export{background: #6a0d0c !important;color: white;padding: 5px 10px 5px 10px;border:none;border-radius: 7px;}
			#export_rod_popup .modal-dialog{margin-top:10rem;}
			.btn_re{background: #e96d6b;padding: 5px 10px 5px 10px;border: none;border-radius: 7px;}
			#export_rod_popup .modal-dialog {max-width: 392px!important;}
			.page-content {
			background: #fff;
			}
			.viewmom_expand {
			background: #002160;
			color: #fff;
			padding: 10px 35px;
			font-size: 14px;
			height: 45px;
			}
			.fright {
			float: right;
			cursor: pointer;
			}
			.paragr {
			margin-bottom: 9px;
			}
			.card-header {
			background: #e96d6b;
			border-radius: 40%;
			}
			.accordian_box {
			background: white;
			padding: 10px 40px 25px;
			}
			.accordian_box .card {
			border-radius: 15px;
			}
			.accordian_box .card-body {
			-webkit-box-flex: 1;
			-ms-flex: 1 1 auto;
			flex: 1 1 auto;
			min-height: 1px;
			padding: 1.25rem;
			padding: 15px 100px;
			background: #fff;
			}
			.mon_active {
			background: #002160 !important;
			color: #fff !important;
			}
			.de_active {
			background: #D2DFFF;
			color: black;
			letter-spacing: 1px;
			font-size: 16px;
			padding: 5px 5px !important;
			font-weight: 400;
			margin-left: 3px;
			margin-right: 3px;
			cursor: pointer;
			}
			.active {
			/* background: #ff6600 !important; */
			color: white !important;
			}
			.ml_10 {
			margin-left: 6px;
			}
			.date_cr {
			color: #01011c;
			font-size: 17px;
			font-weight: 500;
			}
			.meeting_txt {
			color: #000;
			font-size: 15px;
			margin-bottom: 0px
			}
			.actions_btn .fas,
			.actions_btn .fa {
			font-size: 18px;
			margin-top: -4px;
			}
			/* .fa-angle-down::after {
			flex-shrink: 0;
			width: 1.25rem;
			height: 1.25rem;
			margin-left: auto;
			content: "";
			background-image: url(data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23212529'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e);
			background-repeat: no-repeat;
			background-size: 1.25rem;
			transition: transform .2s ease-in-out;
			}
			.fa-angle-down:not(.collapsed)::after {
			background-image: url(data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%230c63e4'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e);
			transform: rotate(-180deg); 
			}  */
			.fa-angle-down:before {
			content: "\f107";
			}
			/*.md-accordion .card .card-header a:not(.collapsed) .rotate-icon {
			-webkit-transform: rotate(180deg);
			transform: rotate(180deg);
			color: #fbf300;
			} */
			[aria-expanded="true"] .rotate-icon{
			color: #fbf300;
			
			}
			[aria-expanded="false"] .rotate-icon{
			color: #82f529;
			-webkit-transform: rotate(180deg);
			transform: rotate(180deg);
			}
			.card-header i {
			float: right;
			}
			.document_bx {
			width: 100px;
			height: 20px;
			background: #89a5e5;
			display: inline-block;
			margin-left: 5px;
			margin-bottom: 0px;
			}
			.upl_paragr {
			margin-bottom: 0px;
			}
			.upload_mom {
			border: 1px solid #273067;
			height: 46px;
			}
			.line_heit {
			/* line-height: 46px; */
			}
			input#rod_date {
			background: white!important;
			}
			.upload_txt {
			background: #002160;
			color: #fff;
			padding: 4px 15px;
			border-radius: 7px;
			font-size: 14px;
			margin-left: 55px;
			cursor: pointer;
			}
			.card-header h5 {
			text-align: center;
			color: #fff;
			font-size: 20px;
			font-weight: 500;
			}
			.m_date {
			font-size: 14px;
			color: #0b1030;
			}
			.line_heit .input-group {
			width: 200px;
			margin-left: 20px;
			margin-top: 4px;
			}
			.line_heit .input-group-text {
			height: 37px;
			}
			.card-header h5 i {
			color: #82f529;
			}
			.accordian_box p {
			/*    margin-bottom: 10px;
			height: 13px !important;*/
			}
			.greed_ht {
			line-height: 13px;
			height: 17px;
			margin-top: 7px;
			}
			.accordian_box .card {
			margin-bottom: 10px;
			}
			.m_dates p {
			margin-bottom: 8px !important;
			height: 10px !important;
			}
			.scrolrr {
			overflow: auto;
			max-height: auto;
			min-height: 220px;
			overflow-x: hidden;
			margin-top: 8px;
			}
			.scrolrr::-webkit-scrollbar {
			width: 6px;
			}
			.scrolrr::-webkit-scrollbar-thumb {
			background: #094b93;
			border-radius: 20px;
			}
			.scrolrr::-webkit-scrollbar-track {
			background: #e7e7e7;
			}
			.ml_20 {
			margin-left: -28px;
			padding-right: 0px;
			}
			.accordian_box .card-header {
			background: #002160;
			border-radius: 40%;
			margin-top: 7px !important;
			border-top-right-radius: 7px !important;
			border-top-left-radius: 7px !important;
			}
			.accordian_box .card {
			background-color: #fff0;
			}
			.mx_width {
			max-width: 140px;
			padding: 5px;
			margin-bottom: 7px;
			font-size: 14px;
			color: black;
			letter-spacing: 1px;
			font-size: 16px;
			padding: 5px 5px !important;
			font-weight: 400;
			margin-left: 3px;
			margin-right: 3px;
			cursor: pointer;
			}
			.bg-gray{    border: 1px solid #3c0447 !important;}
			.focus_month {
			/* outline-width: 2px;
			outline-style: solid;
			outline-color: #e76a69; */
			outline-width: 2px;
			outline-style: solid;
			/* outline-color: #0c0d7d; */
			color: #f7f7f7;
			background: #0c0d7d;
			}
			.scrolrr .not_font li {
			font-size: 19px;
			}
			.meeting_txt .m_txt {
			border-bottom: 1px solid #a4a5cd;
			font-size: 16px;
			font-weight: 600;
			}
			.loaderss {
			text-align: center !important;
			position: absolute;
			top: -2px;
			left: 0;
			}
			.legent_information .leged_info {
			position: absolute;
			padding: 0;
			margin: 0;
			list-style: none;
			display: -webkit-box;
			display: -ms-flexbox;
			display: flex;
			top: -4px;
			right: -8px;
			width: 285px;
			}
			.legent_information .leged_info li .blue {
			background: #6a0d0c !important;
			}
			.legent_information .leged_info li .green {
			background: #e99660;
			}
			.legent_information .leged_info li .incicator {
			width: 14px;
			height: 14px;
			margin: 0 5px 0 0;
			display: block;
			border-radius: 2px;
			-webkit-box-shadow: var(--bs-sm);
			box-shadow: var(--bs-sm);
			}
			.legent_information .leged_info li {
			display: -webkit-box;
			display: -ms-flexbox;
			display: flex;
			font-size: 14px;
			font-weight: 600;
			color: #333333;
			margin: 4px 3px;
			line-height: 15px;
			}
			button.export_btn{background: #ff9f00!important;}
			.modal-backdrop {
			background-color: #0000006b;
			z-index:-1;
			}
			.del_cnl {
			position: relative;
			}
			.close_crosss {
			color: #fff;
			font-size: 11px !important;
			background: #000000b8;
			height: 11px;
			width: 10px;
			/* padding: 1px; */
			text-align: center;
			/* line-height: 13px!important; */
			border-radius: 10px;
			cursor: pointer;
			position: absolute;
			right: 2px;
			top: 0;
			text-align: center;
			line-height: 9px;
			}
			.close_crosss a{color: #fff;}
			.mrgin_tp {
			margin-top: 30px;
			}
			[data-toggle="collapse"] .fa:before {   
			content: "\f139";
			}
			[data-toggle="collapse"].collapsed .fa:before {
			content: "\f13a";
			}
			input#rod_file {
			background: none !important;
			color: black !important;
			}
			::-webkit-input-placeholder {
			color:black !important;
			}
			
			::-moz-placeholder {
			color:black !important;
			}
			
			::-ms-placeholder {
			color:black !important;
			}
			
			::placeholder {
			color:black !important;
			}





			.dropify-wrapper {
    height: 48px;
    border: 0px;
    background: none;
}

.dropify-wrapper .dropify-message {
    height: 45px;
}

.dropify-wrapper .dropify-message span.file-icon {
    font-size: 16px !important;
    color: #005bae;
    display: flex;
    align-items: center;
    height: 38px;
}

.dropify-font-upload:before, .dropify-wrapper .dropify-message span.file-icon:before {}

input#rod_file {
    width: 100% !important;
    line-height: 0px !important;
}

.dropify-wrapper .dropify-message p {
    line-height: 16px;
    font-size: 12px;
    padding-left: 7px;
}
.dropify-font-upload:before, .dropify-wrapper .dropify-message span.file-icon:before {
    font-family: "Font Awesome 5 Free";
    content: "\f382";
    font-weight: 700;
    font-size: 30px;
        color: #ff9f00;
}
.dropify-wrapper:hover{
	background-image: none !important;
}
.dropify-wrapper .dropify-preview {
    background: #f1f1f1;
    height: 44px;
}

.dropify-font-file:before {
    font-size: 32px;
}

.dropify-wrapper .dropify-preview .dropify-render i {
    font-size: 12px;
}

.dropify-wrapper .dropify-preview .dropify-render .dropify-extension {
    font-size: 6px !important;
}

.dropify-wrapper .dropify-clear {
    left: 65px;
    bottom: 6px;
    top: 8px;
    width: 86px;
    height: 28px;
    padding: 0px;
}

span.dropify-filename-inner {
    font-size: 0px;
}

.dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner p.dropify-infos-message::before {
    background: none;
}

.line_heit .input-group-text {
   
    font-size: 19px;
}

input#rod_date {
    box-shadow: none !important;
    border-radius: 0px !important;
    height: 36px;
    border: 1px solid #ced4da !important;
}
.datepicker table tr td .active.disabled, .datepicker table tr td.active, .datepicker table tr td.active.disabled:hover, .datepicker table tr td.active:hover, .datepicker table tr td.selected, .datepicker table tr td.selected.disabled, .datepicker table tr td.selected.disabled:hover, .datepicker table tr td.selected:hover, .datepicker table tr td.today, .datepicker table tr td.today.disabled, .datepicker table tr td.today.disabled:hover, .datepicker table tr td.today:hover {
    background: #005bae !important;
}

#export_rod_popup input.form-control {
    box-shadow: none !important;
    border-radius: 0px !important;
    border: 1px solid #ced4da !important;
}
body button.swal2-confirm.swal2-styled {
    background: #005caf !important;
}.swal2-popup .swal2-styled:focus {
    box-shadow: none !important;
}
.fade:not(.show) {
    opacity: 1;
}
.meeting_schedule_action5 .tooltip {
    top: 21px !important;
  
}
.forUploadTool .tooltip-arrow::after {
    content: "\f0dd";
    font-family: fontawesome;
    position:absolute;
    top:28px;
    left:50%;
    transform: translate(-50%, -50%);
    font-size:16px;
    color:black;
}
.forUploadTool .tooltip-arrow{
    position:relative;
}
			
.dropify-wrapper{
	height: 44px !important;;
    border-radius: 20px !important;;
    margin-top: 0px !important;;
}
		</style>
		<body>
			<!-- Begin page -->
			<div id="layout-wrapper">
				<!-- <div id="preloader">
					<div id="status">
					<div class="spinner-chase">
					<div class="chase-dot"></div>
					<div class="chase-dot"></div>
					<div class="chase-dot"></div>
					<div class="chase-dot"></div>
					<div class="chase-dot"></div>
					<div class="chase-dot"></div>
					</div>
					</div>
				</div> -->
				<?php $this->load->view('common/dashheader'); ?>
				<!-- </div>  -->
				<!-- ============================================================== -->
				<!-- Start right Content here -->
				<!-- ============================================================== -->
				<div class="main-content">
					<div class="page-content">
						<div class="card-body bg-gray container mt-3">
							<div class="upload_mom">
								<form method="post" enctype="multipart/form-data">
									<div class="row">
										<div class="col-md-7">
											<div class="row">
												<div class="col-md-4">
													<p class="upl_paragr viewmom_expand"> Upload MoM
													</div>
													<div class="col-md-8 line_heit d-flex"> 
														<span class="upl_paragr m_date"> Meeting Date </span>
														<div class="input-group">
															<input type="text" class="form-control" id="rod_date" value="" name="rod_date" placeholder="dd-mm-yyyy" data-date-format="dd-mm-yyyy" data-provide="datepicker" data-date-autoclose="true">
															<div class="input-group-append">
																<span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
															</div>
															<div id="error_rod_date" style="display: none;"></div>
														</div>
														<div class="input-group">
															<input type="text" placeholder="Enter Subject" class="form-control" id="meeting_subject" value="" name="meeting_subject" >
															<div id="error_meeting_subject" style="display: none;"></div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-md-5">
												<div class="row">
													<div class="col-md-6 line_heit">
														<p class="upl_paragr m_date">
															<input class="dropify" type="file" id="rod_file" value="" name="rod_file" style="line-height:22px;width:280px;">
														</p>
														<div id="error_rod_file_empty" style="margin-top:-15px;display: none;"></div>
														<div id="error_rod_file" style="line-height:20px;margin-left: -97px;width:400px;display: none;"></div>
													</div>
													<div class="col-md-6 line_heit forUploadTool">
														<p class="upl_paragr" title="Click to upload file" style="margin-top: 10px;"> 
															<span class="upload_txt" id="upload_rod">Upload </span> 
														</p>
														<div class="text-center loaderss" style="display:none;"> <img src="<?php echo base_url('assets/images/loader2.gif'); ?>" style="width:17%;object-fit:cover;"></div>
													</div>
												</div>
											</div>
										</div>
									</form>
								</div>
								<div class="row mt-3">
									<div class="col-md-6">
										<p class="paragr"> <span class="viewmom_expand">View MoM </span></p>
									</div>
									<div class="col-md-6">
										<div class="legent_information">
											<ul class="leged_info">
												<li><span class="incicator blue "></span>Current Month</li>
												<!-- <li ><span class="incicator orange "></span>In Progress </li> -->
												<li><span class="incicator green "></span>Selected Month</li>
											</ul>
										</div>
										<p class="paragr fright" style="display:none;"> <span class="viewmom_expand">Expand all <i class="fas fa-arrow-down rotate-icon" style="color:#82f528;"></i> | Collapse all <i class="fas fa-arrow-up rotate-icon" style="color:#fbf300;"></i></span>
										</p>
									</div>
								</div>
								<div class="accordian_box">
									<div id="countryTab"></div>
								</div>
								<div class="col-md-12 col-lg-12 text-center">
									<button class="export_btn" data-toggle="modal" data-target="#export_rod_popup">Export MoM</button>
								</div>
							</div>
						</div>
					</div>
					<!-- END layout-wrapper -->
					<!----popup---start------->
					<div class="modal in" id="ppt_modal" role="dialog" style="display: none;" aria-hidden="false">
						<div class="modal-dialog" style="max-width:965px!important;">
							<!-- Modal content-->
							<div class="modal-content">
								<div class="">
									<a href="http://demopwc.in/centralvista/dev-prod/uploads/meeting_file/pptx143.pptx" class="btn" id="downloadSlide" style="color: black; opacity: 1; position: absolute; right: 22px; z-index: 99999 !important; top: -9px; background: white; width: 28px; height: 28px; border-radius: 50%;" download=""><i class="fa fa-download" style="position: absolute; top: 6px; left: 6px; font-size: 13px"></i></a>
									<button type="button" class="close" data-dismiss="modal" style=" color: black; opacity: 1; position: absolute; right: -12px; z-index: 99999 !important; top: -9px; background: white; width: 28px; height: 28px;border-radius: 50%;">×</button>
								</div>
								<iframe id="iframeid" height="570px" width="965px" title="description" src="https://view.officeapps.live.com/op/view.aspx?src=http://demopwc.in/centralvista/dev-prod/uploads/meeting_file/pptx143.pptx"></iframe>
							</div>
						</div>
						<div class="modal-backdrop in"></div>
					</div>
					<!------Popup end ------>
					<div class="modal fade" id="export_rod_popup" role="dialog">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header">
									<div class="row">
										<div class="col-md-11 col-lg-11">
											<h4 class="modal-title">Export MoM</h4>
										</div>
										<div class="col-md-1 col-lg-1">
											<button type="button" class="close" data-dismiss="modal">&times;</button>
										</div>
									</div>
								</div>
								<div class="modal-body">
									<div class="d-flex set_pd">
										<div class="col-md-4 mt-2"> 
											<span class="upl_paragr m_date">Start Date </span>
										</div>
										<div class="col-md-8">
											<div class="input-group">
												<input type="text" class="form-control" id="startDate" value="" name="startDate" placeholder="dd-mm-yyyy" data-date-format="dd-mm-yyyy" data-provide="datepicker" data-date-autoclose="true">
												<div class="input-group-append">
													<span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
												</div>
												<div id="error_startDate" style="display: none;"></div>
											</div>
										</div>
									</div>
									<div class="d-flex set_pd mt-4">
										<div class="col-md-4 mt-2"> 
											<span class="upl_paragr m_date">End Date </span>
										</div>
										<div class="col-md-8">
											<div class="input-group">
												<input type="text" class="form-control" id="endDate" value="" name="endDate" placeholder="dd-mm-yyyy" data-date-format="dd-mm-yyyy" data-provide="datepicker" data-date-autoclose="true">
												<div class="input-group-append">
													<span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
												</div>
												<div id="error_endDate" style="display: none;"></div>
											</div>
										</div>
									</div>
									<div class="row set_pd mt-4">
										<div class="col-md-2"></div>
										<div class="col-md-4">
											<div class="radio">
												<input class="with-gap" type="radio" name="orderBymeeting" value="ASC" checked> <label>Ascending</label>
											</div>
										</div>
										<div class="col-md-4">
											<div class="radio">
												<input class="with-gap" type="radio" name="orderBymeeting" value="DESC"> <label>Descending</label>
											</div>
										</div>
										<div class="col-md-2"></div>
										<div class="col-md-12 text-center">
											<button id="cancelExportRodClick" name="cancel" class="btn-danger btn_re" value="1">Cancel</button>
											<button class="btn_export" id="exportRodClick">Export</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- JAVASCRIPT -->
				<?php $this->load->view('common/dashfoot'); ?>
				<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.9.4/jquery.dataTables.min.js"></script>
				<script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
				<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment-with-locales.js"></script>
				<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
				<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script> -->
				<!-- bhavika js -->
				<script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
				<script src="<?= base_url('assets/public/js/bootstrap-timepicker.min.js'); ?>"></script>
				<script src="<?= base_url('assets/public/js/select2.min.js'); ?>"></script>
				<script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
				<script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
				<!-- Init js -->
				<script type="text/javascript">
						$(document).ready(function(){
					
					$('.dropify').dropify();
					
				});
				</script>
				<script>
					$('#rod_date').datepicker({
						endDate: '0d'
					});
					$('#upload_rod').click(function() {
						var rod_date = $('#rod_date').val();
						var meeting_subject = $.trim($('#meeting_subject').val());
						var rod_file = $('#rod_file').val();
						if (rod_date == '') {
							$('#error_rod_date').css("display", "block");
							$('#error_rod_date').text('Please enter MoM Date').css("color", "red");
							return false;
							} else {
							$('#error_rod_date').css("display", "none");
							$('#error_rod_date').text('');
						}
						if(meeting_subject==''){
							$('#error_meeting_subject').css("display", "block");
							$('#error_meeting_subject').text('Please enter subject').css("color", "red");
							return false;
						}else{
							$('#error_meeting_subject').css("display", "none");
							$('#error_meeting_subject').text('');
						}
						if (rod_file == '') {
							$('#error_rod_file_empty').css("display", "block");
							$('#error_rod_file_empty').text('Please enter MoM file').css("color", "red");
							return false;
							} else {
							$('#error_rod_file_empty').css("display", "none");
							$('#error_rod_file_empty').text('');
						}
						var ext = $('#rod_file').val().split('.').pop().toLowerCase();
						if ($.inArray(ext, ['pdf', 'pptx', 'pptm', 'ppt']) == -1) {
							$('#error_rod_file').css("display", "block");
							$('#error_rod_file').text('Only PPT,PPTM,PPTX and PDF supported').css("color", "red");
							return false;
							} else {
							$('#error_rod_file').css("display", "block");
							$('#error_rod_file').text('');
						}
						var form = $("#rodForm");
						var formData = new FormData(form[0]);
						formData.append('rod_date', rod_date);
						formData.append('rod_file', $('#rod_file')[0].files[0]);
						formData.append('meeting_subject', meeting_subject);
						$('#upload_rod').hide();
						$('.loaderss').css("display", "block");
						var allow_url = '<?php echo base_url('dashboard/saveRod'); ?>';
						$.ajax({
							type: 'POST',
							url: allow_url,
							data: formData,
							contentType: false,
							processData: false,
							async: true,
							}).done(function(response) {
							getCOuntryTab();
							$('#rod_date').val('');
							$('#rod_file').val('');
							$('#upload_rod').show();
							$('.loaderss').css("display", "none");
							var res = JSON.parse(response);
							if (res.status == 1) {
								swal('', res.message, 'success');
							}
						});
					});
					function getCOuntryTab() {
						$.ajax({
							type: 'POST',
							url: '<?php echo base_url('dashboard/getCountry'); ?>'
							}).done(function(response) {
							$('#countryTab').html(response['_html']);
							<?php if(isset($presentYear) && !empty($presentYear)){?>
								collapseFunction(<?= ($presentYear) ? $presentYear : '' ?>, 0);
								
							<?php }?>
						});
					}
					$(document).ready(function() {
						getCOuntryTab();
						/*$(document).click('.viewmom_expand', function(){
							var accordians = $('.accordion');
							$.each(accordians, function(i,v){
							//$(v).find('.card-header').trigger('click');
							$(v).find('.card-header').find('a').attr('aria-expanded', 'true');
							$(v).find('.collapse').addClass('show');
							})
						}); */
					});
					function collapseFunction(year, id) {
						var year = year;
						var id = id;
						
						
						$.ajax({
							type: 'POST',
							url: '<?php echo base_url('dashboard/getMonthRod'); ?>',
							data: {
								year: year
							}
							}).done(function(response) {
							$('#collapseOne' + id).html(response['_html']);
							rodFunction(<?=date('m');?>, <?=date('Y');?>);
						});
					}
					function rodFunction(month, year) {
						
						var month = month;
						var year = year;
						$.ajax({
							type: 'POST',
							url: '<?php echo base_url('dashboard/getRod'); ?>',
							data: {
								month: month,
								year: year
							}
							}).done(function(response) {
							$('.month_div_class').removeClass("focus_month");
							//	$('.month_' + month).addClass("focus_month");
							$('#roddatabyajax' + year).html(response['_html']);
						});
					}
					
					function delete_rod(doc,doc_key) {
						
						var doc=doc;
						var doc_key=doc_key;
						
						var allow_url = '<?php echo base_url('dashboard/deleteRod'); ?>';
						swal({
							//title: 'Are you sure?',
							text: "Are you sure you want to delete document ?",
							type: 'warning',
							showCancelButton: true,
							confirmButtonColor: '#3085d6',
							cancelButtonColor: '#d33',
							confirmButtonText: 'Ok'
							}).then((result) => {
							if (result.value) {
								$.ajax({
									type: 'POST',
									url: allow_url,
									data: {
										doc: doc
									},
									}).done(function(response) {
									response = JSON.parse(response);
									swal('', response.msg, 'success');
									//$('#'+doc_key).remove();
									if(response.is_all_deleted==1){
										console.log(doc_key, '1');
										console.log($('.doc_'+doc_key))
										$('.'+doc_key).parents('.row').remove();
										}else{
										console.log(doc_key, "2");
										console.log($('#'+doc_key))
										$('#'+doc_key).remove();
									}
									// if(data_row == 0){
									// 	rodFunction(1, year);
									// }
								});
							}
						})
					}
					
					function pptModalClick(srcfile) {
						$("#iframeid").attr("src", srcfile);
						$('#ppt_modal').modal({ 
							backdrop: "static"
						});
						var linkToArray = srcfile.split("src=");
						$('#downloadSlide').attr('href', linkToArray[1]);
						
					}
					
					
					$('#startDate').focusout(function(){
						$('#startDate').val('');
						$('#error_startDate').hide();
					});
					
					$('#endDate').focusout(function(){
						$('#endDate').val('');
						$('#error_endDate').hide();
					});
					
					
					$('#exportRodClick').click(function(){
						var startDate = $('#startDate').val();
						var endDate = $('#endDate').val();
						
						if(startDate ==''){
							$('#error_startDate').show();
							$('#error_startDate').html('Please enter start date').css("color","red");
							return false;
							}else{
							$('#error_startDate').hide();
						}
						
						if(endDate ==''){
							$('#error_endDate').show();
							$('#error_endDate').html('Please enter end date').css("color","red");
							return false;
							}else{
							$('#error_endDate').hide();
						}
						
						var startDateAfterEnter = startDate.split('-');
						var final_startDate = startDateAfterEnter[2] + '/' + startDateAfterEnter[1] + '/' + startDateAfterEnter[0];
						var final_startDate_timestemp = new Date(final_startDate).getTime();
						
						var endDateAfterEnter = endDate.split('-');
						var final_endDate = endDateAfterEnter[2] + '/' + endDateAfterEnter[1] + '/' + endDateAfterEnter[0];
						var final_endDate_timestemp = new Date(final_endDate).getTime();
						if (final_startDate_timestemp > final_endDate_timestemp) {
							$('#error_endDate').show();
							$('#error_endDate').html('End Date cannot prior than start date').css("color","red");
							return false;
							}else{
							$('#error_endDate').hide();
						}
						
						
						var orderBymeeting=$("input[name='orderBymeeting']:checked").val();
						window.location = '<?= base_url()?>dashboard/exportRod/' + startDate + '/' + endDate + '/' + orderBymeeting;
					});
					
					$('#cancelExportRodClick').click(function () { 
						$('#export_rod_popup').modal('hide');
					});
					
					
					$('#endDate').datepicker({
						endDate: "today"
						
					});
					$('body').on('click','.month_div_class.de_active', function(){
						                  console.log(this);  
						                 $('.month_div_class').removeClass("mon_active");
						                 $(this).addClass("mon_active");
					            });
				</script>
			</body>
		</html>																			