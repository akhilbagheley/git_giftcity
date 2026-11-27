<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?= $this->lang->line('project_meta_tittle'); ?> | Reports </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content=" " name="author" />
    <link rel="stylesheet" href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" />
	<link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
</head>
<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Project Added/ Last Updated</h2>
                </div>
                <!-- Breadcrumb menu -->
            </div>
        </div>
        <div class="container-fluid">
            <div class="reports__page">
                <div class="filter__report form-layout form-group-label mb-2">
                    <div class="row">
					
						<div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="form-group">
								<label for="">&nbsp;</label>
                                <div class="switch-btn-toolbar mb-2">
									<input type="radio" name="role1" id="lead1" value="department" checked>
									<input type="radio" name="role1" id="executive1" value="agency">

									<div class="switch" style="width:300px;">
										<label for="lead1" class="option lead">Lead Department</label>
										<label for="executive1" class="option executive">Executive Agency</label>
										<div class="slider"></div>
									</div>
								</div>
                            </div>
                        </div>
					
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="" id="labelId">Department</label>
                                <select name="dpt_id" id="dpt_id" class="form-control form-select"  onchange="filter_prolist()" multiple>
                                    <?php if (!empty($departmentList)) {
                                        foreach ($departmentList as $dataVal) { ?>
                                            <option value="<?php echo $dataVal->agency_id; ?>">
                                                <?php echo $dataVal->agency_name; ?></option>
                                    <?php }
                                    } ?>

                                </select>
                                <span id="err_dpt_id"> </span> 
                            </div>
                        </div>
                        <!-- ./col -->
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="">Project</label>
                                 <select name="project_id"  class="form-control form-select"  id="project_id" multiple>
                                    <option value="">Select Project</option>
                                    <?php if (!empty($usersProjectList)) {
                                        foreach ($usersProjectList as $dataVal) { ?>
                                            <option value="<?php echo $dataVal->project_id; ?>">
                                                <?php echo $dataVal->project_title; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                                <span id="err_project_id"> </span>
                                 
                            </div>
                        </div>
						
						
						
						<div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="">From Date</label>
                                 <input type="date" name="from_date"  class="form-control"  id="from_date" >
                                <span id="err_from_date"> </span>
                            </div>
                        </div>
						
						
						<div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="">To Date</label>
                                <input type="date" name="to_date"  class="form-control"  id="to_date" >
                                <span id="err_to_date"> </span>
                                 
                            </div>
                        </div>
						
						
                        <!-- ./col -->
                        <div class="col">
                            <div class="btn-toolbar mt-4">
                                <button class="btn btn-primary submitBtn" onclick="ajax_by_dpt_data()">Submit</button>
								 <button class="btn btn-warning ClearFilter" id="ClearFilter">Clear Filter</button>
                            </div>
                        </div>
                        <div class="col-12">
                            <!--<span id="err_msg" class="text-danger"></span>-->
                        </div>
                    </div>
                </div>
                <div class="card shadow rounded-4 monitoring-card">
                    <div class="card-header">
                        <h2 class="card-title">List</h2>
                        <div class="btn-toolbar reports__exports__btns">
                            <div class="flexItemForPrint">
                                <?php
                                $accessMenu = userPermissionAllMenue();
                                if ((!empty($accessMenu)) && ($accessMenu->download_report == 1)) { ?>
                                    <a href="javascript:void(0)" title="Export Excel" onclick="downloadexcel()"
                                        class="btn btn-success btn-sm"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <span class="btn-text">Export Excel</span></a>

                                   <!--<a href="javascript:void(0)" title="Export Pdf" onclick="downloadpdf()"
                                        class="btn btn-danger btn-sm"><i class="fa fa-file-pdf-o" aria-hidden="true"></i><span class="btn-text">Export PDF</span></a>-->
                                    <!--<a href="" class="excelIocon"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>
												<a href="" class="printIocon"><i class="fa fa-print" aria-hidden="true"></i></a>-->
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive table-grid-view reports__table__list" id="table1_div">
                            <?php if (isset($html)) {
                                echo $html;
                            } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>


    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js') ?>"></script>

<script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
<script>

	const today = new Date().toISOString().split("T")[0];
    document.getElementById("from_date").setAttribute("max", today);
    document.getElementById("to_date").setAttribute("max", today);


$(document).ready(function() {
    $('input[name="role1"]').on('change', function() {
        let type = $(this).val();
        let mantri = '';
        let textLabel = (type === 'department') ? 'Lead Department' : 'Executive Agency';
        $("#labelId").text(textLabel);

        $.ajax({
            url: "<?= base_url('ReportsSection/getDepartmentOrAgency') ?>",
            type: "POST",
            data: {
                type: type,
                mantri: mantri,
                '<?= $this->security->get_csrf_token_name(); ?>': "<?= $this->security->get_csrf_hash(); ?>"
            },
            success: function(response) {
                $('#dpt_id').html(response);
                $('#dpt_id').multiselect('rebuild');
				filter_prolist();
				ajax_by_dpt_data();
            },
            error: function() {
                alert("Something went wrong. Please try again.");
            }
        });
    });
	
	 $("#ClearFilter").on('click', function() {
		$("#lead1").prop("checked",true);
		$('input[name="role1"]:checked').trigger('change');
	 });


    // Trigger once on page load
    $('input[name="role1"]:checked').trigger('change');

    // Initialize multiselects
    const dropdownConfigs = {
        '#dpt_id': 'Select Department',
        '#project_id': 'Select Project'
    };

    $.each(dropdownConfigs, function (id, placeholder) {
        $(id).multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            buttonWidth: '100%',
            nonSelectedText: placeholder,
            allSelectedText: 'All Selected',
            nSelectedText: 'selected'
        });
    });
});

// DataTable init
let table = new DataTable('#table1', { "autoWidth": false });

function filter_prolist() {
    var dpt_id = $('#dpt_id').val();
    var dep_type = $('input[name="role1"]:checked').val();
    $.ajax({
        type: "POST",
        url: "<?= base_url('ReportsSection/filter_prolist_with_mantri_aproved'); ?>",
        data: {
            dpt_id: dpt_id,
            dep_type: dep_type,
            mantri: '',
            '<?= $this->security->get_csrf_token_name(); ?>': "<?= $this->security->get_csrf_hash(); ?>"
        },
        success: function(response) {
            $('#project_id').html(response);
            $('#project_id').multiselect('rebuild');
        }
    });
}

function ajax_by_dpt_data() {
    $("#err_msg").html('');
    var dpt_id 		= $('#dpt_id').val();
    var project_id 	= $('#project_id').val();
    var from_date 	= $('#from_date').val();
    var to_date 	= $('#to_date').val();
    var dep_type 	= $('input[name="role1"]:checked').val();
	$('#table1_div').html('Loading Data');
    loader(1);
    $.ajax({
        type: "POST",
        url: "<?= base_url('ReportsSection/AjaxProjectAddedLastUpdated'); ?>",
        data: {
            dpt_id: dpt_id,
            dep_type: dep_type,
            from_date: from_date,
            to_date: to_date,
            project_id: project_id,
            '<?= $this->security->get_csrf_token_name(); ?>': "<?= $this->security->get_csrf_hash(); ?>"
        },
        success: function(response) {
            response = JSON.parse(response);
            $('#table1_div').html(response.html);
            loader(0);

            if ($.fn.DataTable.isDataTable('#table1')) {
                $('#table1').DataTable().clear().destroy();
            }

            let table = new DataTable('#table1', { "autoWidth": false });
			
        }
    });
}


            function downloadpdf() {
                var dpt_id = $('#dpt_id').val();
                var project_id = $('#project_id').val();
				var dep_type = $('input[name="role1"]:checked').val();
				var from_date 	= $('#from_date').val();
				var to_date 	= $('#to_date').val();
                var url = "<?php echo base_url('ReportsSection/PdfProjectAddedLastUpdated?dpt_id='); ?>" + dpt_id + "&project_id=" +
                    project_id + '&dep_type='+dep_type+"&from_date="+from_date+"&to_date="+to_date;
                window.open(url, '_blank');
            }

            function downloadexcel() {
                var dpt_id = $('#dpt_id').val();
                var project_id = $('#project_id').val();
				var from_date 	= $('#from_date').val();
				var to_date 	= $('#to_date').val();
				var dep_type = $('input[name="role1"]:checked').val();
                var url = "<?php echo base_url('ReportsSection/ProjectAddedLastUpdatedExcel?dpt_id='); ?>" + dpt_id + "&project_id=" +
                    project_id + '&dep_type='+dep_type+"&from_date="+from_date+"&to_date="+to_date;
                window.open(url, '_blank');
            }
        </script>




</body>

</html>