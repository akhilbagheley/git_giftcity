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
                    <h2>AA, Tender & Work Order Status Report</h2>
					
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

									<div class="switch">
										<label for="lead1" class="option lead">Lead Department</label>
										<label for="executive1" class="option executive">Executive Agency</label>
										<div class="slider"></div>
									</div>
								</div>

                            </div>
                        </div>
					
					
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="" id="labelId">Lead Department</label>
                               <select name="dpt_id" id="dpt_id" class="form-control form-select" onchange="filter_prolist()" multiple>
                                     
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
                        
                        <div class="col">
                            <div class="btn-toolbar mt-4">
                                <button class="btn btn-primary submitBtn" onclick="ajax_by_dpt_data()">Submit</button>
								 <button class="btn btn-warning ClearFilter" id="ClearFilter">Clear Filter</button>
                            </div>
                        </div>
                        <div class="col-12">
                            <span id="err_msg" class="text-danger"></span>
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
	
	
	<!-- Modal -->
        <div class="modal simastha-modal fade" id="projectModal" tabindex="-1" aria-labelledby="projectModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="projectModalLabel">Project List</h5>
                        <button type="button" class="close" data-dismiss="modal">×</button>
                    </div>
                    <div class="modal-body  table-grid-view">
                        <div class="table-responsive"  id="modalContent">
							<div class="text-center p-3">
                            <span class="spinner-border text-primary" role="status"></span> Loading...
                        </div>
						</div>
                        
                    </div>
                </div>
            </div>
        </div>

 
    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js') ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
<script>
$(document).on('click', '.viewProjects', function() {
   
    var departmentID = $(this).data('id');
    var type = $(this).data('type');

    var myModal = new bootstrap.Modal(document.getElementById('projectModal'));
    myModal.show();

    $('#modalContent').html('<div class="text-center p-3"><span class="spinner-border text-primary" role="status"></span> Loading...</div>');

    $.ajax({
        url: "<?= base_url('ReportsSection/getAgencyAndProjectDetail') ?>",
        type: "POST",
        data: {
            dpt_id: departmentID,
            mantri: 1,
            dep_type: type
        },
        success: function(response) {
            $('#modalContent').html(response);
        },
        error: function() {
            $('#modalContent').html('<div class="alert alert-danger">Error loading data.</div>');
        }
    });
});

$(document).ready(function() {
    $('input[name="role1"]').on('change', function() {
        let type = $(this).val();
        let mantri = 1;
		if(type=='department'){
			var textLavel = 'Lead Department';
			$("#labelId").text('Lead Department');
		}else{
			$("#labelId").text('Executive Agency');
			var textLavel = 'Executive Agency';
		}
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
				const dropdownConfigs = {
					'#dpt_id': 'Select '+textLavel,
					'#project_id': 'Select Project'
				};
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

    // Initialize multiselects (for both dpt_id and project_id)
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
</script>

	   <script>
            let table = new DataTable('#table1', {
                // "scrollX": true,
                // "autoWidth": false,
            });

            function filter_prolist() {
                var dpt_id = $('#dpt_id').val();
                if (dpt_id != '') {
                    //$(".pay_frequency_tbl").show();
                }
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('ReportsSection/filter_prolist_with_mantri_aproved'); ?>",
                    data: {
                        dpt_id: dpt_id,
                        mantri: 1
                    },
                    success: function(response) {
                        $('#project_id').html(response);
                    }
                })
            }

            function ajax_by_dpt_data() {

                $("#err_msg").html('');
                var dpt_id = $('#dpt_id').val();
                var project_id = $('#project_id').val();
                var dep_type = $('input[name="role1"]:checked').val();
                if (dpt_id == '' && project_id == '') {
                    $("#err_msg").html('Seletct any department or project');
                } else {
                    loader(1);
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url('ReportsSection/AjaxMinisterialCommitteeDevelopmentWorkStatus'); ?>",
                        data: {
                            dpt_id: dpt_id,
							dep_type: dep_type,
                            //project_id: project_id
                        },
                        success: function(response) {
							loader(0);
                            response = JSON.parse(response);
                            $('#table1_div').html(response.html);
                            $('#filterLoader').hide();
                            let table = new DataTable('#table1', {
                                // scrollX: true,
                                "autoWidth": false,
                            });
                        }
                    })
                }
            }

            function downloadpdf() {
                var dpt_id = $('#dpt_id').val();
                var project_id = $('#project_id').val();
				var dep_type = $('input[name="role1"]:checked').val();
                var url = "<?php echo base_url('ReportsSection/PdfMinisterialCommitteeDevelopmentWorkStatus?dpt_id='); ?>" + dpt_id + "&dep_type=" +
                    dep_type;
                window.open(url, '_blank');
            }

            function downloadexcel() {
                var dpt_id = $('#dpt_id').val();
                var project_id = $('#project_id').val();
				var dep_type = $('input[name="role1"]:checked').val();
                var url = "<?php echo base_url('ReportsSection/MinisterialCommitteeDevelopmentWorkStatusExcel?dpt_id='); ?>" + dpt_id + "&dep_type=" +
                    dep_type;
                window.open(url, '_blank');
            }
        </script>




</body>

</html>