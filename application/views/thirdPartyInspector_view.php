<!doctype html>
<html lang="en">
	
	<head>
		<meta charset="utf-8" />
		<title>Dashboard</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta content="" name="description" />
		<meta content="pwc" name="author" />
		<!-- App favicon -->
		<link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/theme1.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/owl.carousel.min.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/owl.theme.default.min.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/jquery.fancybox.min.css'); ?>" />
		<link rel="stylesheet" href="<?= base_url('assets/public/css/style-new.css'); ?>" />
		
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />

		
		<?php $this->load->view('common/dashhead'); ?>
		<?php $this->load->view('common/dashheader'); ?>

 <style type="text/css">
	hr.Projecthr {
	    width: 100%;
	    margin-left: 0px;
	    margin-top: 0px;
	    position: absolute;
	    top: 10px;
	    left: 0px;
	    border: 1px solid #ff9f00;
	}
	.table-bordered thead th{
		    background: #6a0d0c;
		    color: white;
		   
		    padding: 8px 4px;
		    font-weight: 500;
		    text-align: center;
		    font-size: 11px;
	}
	.table-bordered tbody tr td {
	    font-size: 11px;
	    padding: 0px 6px;
	    text-align: center;
	}
</style>
<body>
	<div class="main-content">
		<div class="page-content">
			<div class="topspace-20" style="    position: relative;">
               <div class="page-title-box d-flex align-items-center justify-content-between">
                  <ul class="list-inline project_name_drop">
                     <li class="list-inline-item">
                        <h4 class="mb-0 font-size-16 text-nowrap">Third Party Inspection</h4>
                     </li>
                     <li class="list-inline-item"><a href="http://4.224.39.171/kumbh/dashboard/tpi_inner" id="" class="btn btn-raised btn-sm btn-success red-tooltip" title="Click to create Invoice"><i class="fas fa-plus"></i> <strong>Create TPI Record</strong></a></li>
                  </ul>
                  <div class="page-title-right">
                     <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="">Home</a></li>
                        <li class="breadcrumb-item active">TPI List</li>
                     </ol>
                  </div>
               </div>
               <hr class="Projecthr">
            </div>
            <div class="row">
            	 <div class="col-lg-12">
            	 	 <div class="card">
            	 	 	<div class="card-body">
            	 	 		<div class="table-responsive ">
            	 	 			<table class="table-bordered">
									<thead>
										<tr>
											<th>S.No.</th>
											<th style="width: 20%;">Department</th>
											<th style="width: 16%;">Project Name</th>
											<th style="width: 13%;">TPI Conducted Premises</th>
											<th style="width: 10%;">Inspection Date</th>
											<th style="width: 11%;">Inspection Status</th>
											<th>Last Updated on</th>
											<th>View Document</th>
											<th style="width: 9%;">Action</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td> 1 </td>
											
											<td class="text-left">Construction of runway &amp; other ancillary buildings</td>
											<td class="">Lorem Ipsum</td>
											<td class="">12-07-2023</td>
											<td class="">Active</td>
											<td class="">12-07-2023</td>
											<td class="">12-07-2023</td>
											<td><a title="Download TPI" class="downloadTpi"><i class="fa fa-download"></i> </a></td>
											<td><a title="View TPI" class="viewTpi"><i class="fa fa-eye color_blue"></i></a></td>
										</tr>
									</tbody>
            	 	 			</table>
            	 	 		</div>
            	 	 	</div>
            	 	 </div>
            	 </div>
            </div>
		</div>
	</div>



		
	
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-3d.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/gantt.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/data.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/drilldown.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/exporting.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/export-data.js"></script>
	<script type="text/javascript" src="<?= base_url('assets/public/highcharts/core'); ?>/modules/accessibility.js"></script>
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/highcharts-more.js"></script>
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/solid-gauge.js"></script>
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/heatmap.js"></script>
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/treemap.js"></script>		
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/xrange.js"></script>		
	<script src="<?= base_url('assets/public/highcharts/core'); ?>/modules/pattern-fill.js"></script>
	<script src="<?= base_url('assets/public/js/owl.carousel.min.js') ?>"></script>
	<script src="<?= base_url('assets/public/js/jquery.fancybox.min.js') ?>"></script>
	<script src="<?= base_url('assets/public/js/highchart-custom-event.js') ?>"></script>
	<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
  <!-- Resources -->
<!-- Resources -->
<script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
<script src="https://www.amcharts.com/lib/3/serial.js"></script>
<script src="https://www.amcharts.com/lib/3/plugins/export/export.min.js"></script>



</body>

</html>								