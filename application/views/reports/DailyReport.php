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
                    <h2>Daily Report</h2>
                </div>
                <!-- Breadcrumb menu -->
            </div>
        </div>
        <div class="container-fluid">
            <div class="reports__page">
                
                <div class="card shadow">
				  <div class="card-header text-center">
					<div class="w-100"><h2><?= $this->lang->line('project_meta_tittle'); ?></h2></div>
					<div class="w-100">Project Monitoring Information System</div>
					<div class="w-100 mt-4"><h2>Overall Summary</h2></div>
				  </div>
				</div>
				
				<div class="card shadow rounded-4 monitoring-card">
                    <div class="card-body">
                        <div class="table-responsive table-grid-view reports__table__list" >
						  <table class="table table-bordered table-sm align-middle">
							  <thead>
								<tr>
								  <th>S No</th>
								  <th>Type</th>
								  <th>Category Totals</th>
								  <?php foreach ($summary as $row): ?>
									<th><?= $row['district_name'] ?></th>
								  <?php endforeach; ?>
								</tr>
							  </thead>
							  <tbody>
								<?php
								// All the metric keys you want to show (must match your SQL aliases)
								$metrics = [
                                  'division_pending'     	=> $this->lang->line('simhasth_committee_approval') . ' Pending',
                                  'cs_pending'				=> $this->lang->line('cs_committee_approval') . ' Pending',
                                  'mantri_pending'			=> $this->lang->line('mantri_parishad_approval') . ' Pending',
								  'dpr_pending'				=> 'DPR Under Preparation (Days Since Mantri Parishad Approval)',
								  'dpr_not_rquired'			=> 'Marked DPR Not Required',
								  'tender_successful_pending'=> 'Tender Without DPR',
                                  'tender_published'		=> 'Tender Not Published',
								  'tech_eval_pending'		=> 'Technical Evaluation Pending (Tender Closing Date Passed)',
								  'fin_eval_pending'		=> 'Pending Financial Evaluation',
								  'project_plan_pending'	=> 'Project Plan Not Updated (WO Issued) ',
								  'no_physical_progress'	=> 'No Physical Progress (WO Issued)',
								  'fin_sanction_pending'	=> 'Physical Progress behind Schedule (Not Working)',
								  'physical_progress'		=> 'Physical Progress Without Work Order',
								  'loi_pending'				=> 'KML Upload Pending (Not Working)',
								];
								
								?>
								
						<?php
							   $total_all = 0;
							   $ditrict = [];
								foreach ($metrics as $key => $label):
								  foreach ($summary as $dist) {
									$total_all += (int)$dist[$key];
									if(isset($ditrict[$dist['district_name']])){
									$ditrict[$dist['district_name']] += (int)$dist[$key];
									}else{
									$ditrict[$dist['district_name']] = (int)$dist[$key];	
									}
								  }
								 endforeach; 
								 
							?>
								
								
								
								<tr>
								  <td></td>
								  <td>District Totals</td>
								  <td><strong><?= $total_all ?></strong></td>

								  <?php foreach ($summary as $dist): 
								   
								  ?>
									<td class=""><?= !empty($ditrict[$dist['district_name']])?$ditrict[$dist['district_name']]:'' ?></td>
								  <?php endforeach; ?>
								</tr>
								<?php
								$sno = 1;
								foreach ($metrics as $key => $label):
								  $total = 0;
								  foreach ($summary as $dist) {
									$total += (int)$dist[$key];
								  }
								?>
								<tr>
								  <td><?= $sno++ ?></td>
								  <td class="clickForMoreDetails" data-key="<?=$key?>" style="cursor:pointer"><?= $label ?></td>
								  <td><strong><?= $total ?></strong></td>

								  <?php foreach ($summary as $dist): 
									$val = (int)$dist[$key];
									// Color logic
									$class = 'bg-green';
									if ($val > 0 && $val <= 3) $class = 'bg-yellow';
									if ($val > 3) $class = 'bg-red';
								  ?>
									<td class="<?= $class ?>"><?= $val ?></td>
								  <?php endforeach; ?>
								</tr>
								<?php endforeach; ?>
							  </tbody>
							</table>
        
                        </div>
                    </div>
                </div>
				
				
				<!--<div class="card shadow">
				  <div class="card-header text-center">
					<div class="w-100"><h2>Ujjain Simhasth 2028</h2></div>
					<div class="w-100">Project Monitoring Information System</div>
					<div class="w-100 mt-4"><h2>Divisional Committee Approval Pending</h2></div>
				  </div>
				</div>-->
				
				<div class="card shadow rounded-4 monitoring-card">
                    <div class="card-body">
                        <div class="table-responsive table-grid-view reports__table__list" id="putHTML" >
						  
        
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

	// const today = new Date().toISOString().split("T")[0];
    // document.getElementById("from_date").setAttribute("max", today);
    // document.getElementById("to_date").setAttribute("max", today);


$(".clickForMoreDetails").click(function(){
	var keydata = $(this).data('key');
	$.ajax({
           url: "<?= base_url('ReportsSection/getReportData') ?>",
            type: "POST",
            data: {
                keydata: keydata,
                '<?= $this->security->get_csrf_token_name(); ?>': "<?= $this->security->get_csrf_hash(); ?>"
            },
            success: function(response) {
                $('#putHTML').html(response);
				 $('html, body').animate({
        scrollTop: $('#putHTML').offset().top
    }, 600);
            },
            error: function() {
                alert("Something went wrong. Please try again.");
            }
        });
	
	
});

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
        url: "<?= base_url('ReportsSection/AjaxProjectLastRemark'); ?>",
        data: {
            dpt_id: dpt_id,
            dep_type: dep_type,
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
                var url = "<?php echo base_url('ReportsSection/PdfProjectLastRemark?dpt_id='); ?>" + dpt_id + "&project_id=" +
                    project_id + '&dep_type='+dep_type;
                window.open(url, '_blank');
            }

            function downloadexcel() {
                var dpt_id = $('#dpt_id').val();
                var project_id = $('#project_id').val();
				var dep_type = $('input[name="role1"]:checked').val();
                var url = "<?php echo base_url('ReportsSection/ProjectLastRemarkExcel?dpt_id='); ?>" + dpt_id + "&project_id=" +
                    project_id + '&dep_type='+dep_type;
                window.open(url, '_blank');
            }
        </script>




</body>

</html>