<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?= $this->lang->line('project_meta_tittle'); ?> | Reports </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content=" " name="author" />
    <link rel="stylesheet" href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" />
    <?php $this->load->view('common/dashhead'); ?>
</head>
<body>
 <?php $this->load->view('common/dashheader'); ?>
     <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>By Third Party Inspection</h2>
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
                                <label for="">Department</label>
                                <select name="dpt_id" id="dpt_id" class="form-control form-select" onchange="filter_prolist()">
                                    <option value="">Select Department</option>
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
                                <select name="project_id" id="project_id"   class="form-control form-select">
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
                        <!-- ./col -->
                        <div class="col">
                            <div class="btn-toolbar mt-4">
                                <button class="btn btn-primary submitBtn" onclick="ajax_by_dpt_data()">Submit</button>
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

                                    <a href="javascript:void(0)" title="Export Pdf" onclick="downloadpdf()"
                                        class="btn btn-danger btn-sm"><i class="fa fa-file-pdf-o" aria-hidden="true"></i><span class="btn-text">Export PDF</span></a>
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

        <script>
            let table = new DataTable('#table1', {
                "autoWidth": false,

            });

            document.addEventListener('DOMContentLoaded', function() {
                // let table = new DataTable('#table1', {
                //     "autoWidth": false
                // });

                table.on('click', 'tbody td p', function() {
                    let cellContent = $(this).html();
                    // var show_char = 20;
                    // var content = $(this).text();
                    // if (content.length > show_char) {
                    //     $('table.insideBorder tr td span.btnPopup').hide();
                    // } else {
                    //     $('table.insideBorder tr td span.btnPopup').show();
                    // }
                    // Update the content of the target element
                    document.getElementById('toolTipData').innerHTML = cellContent;
                });
            });

            function filter_prolist() {
                var dpt_id = $('#dpt_id').val();
                if (dpt_id != '') {
                    //$(".pay_frequency_tbl").show();
                }
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('Reports/filter_prolist'); ?>",
                    data: {
                        dpt_id: dpt_id
                    },
                    success: function(response) {
                        $('#project_id').html(response);
                        jQuery('.insideBorder').click(function() {
                            jQuery(this).click(function() {
                                console.log(jQuery(this).html())
                            });
                        });
                    }
                })
            }

            function ajax_by_dpt_data() {
                $("#err_msg").html('');
                var dpt_id = $('#dpt_id').val();
                var project_id = $('#project_id').val();
                //alert(dpt_id);
                if (dpt_id == '' && project_id == '') {
                    $("#err_msg").html('Seletct any department or project');
                } else {
                    $('#filterLoader').show();
                    $.ajax({
                        type: "POST",
                        url: "<?php echo base_url('Reports/ajax_by_tpi_data'); ?>",
                        data: {
                            dpt_id: dpt_id,
                            project_id: project_id
                        },
                        success: function(response) {

                            response = JSON.parse(response);
                            $('#table1_div').html(response.html);
                            $('#filterLoader').hide();
                            let table = new DataTable('#table1', {
                                "autoWidth": false,

                            });
                        }
                    })
                }
            }

            function downloadpdf() {
                var dpt_id = $('#dpt_id').val();
                var project_id = $('#project_id').val();
                var url = "<?php echo base_url('Reports/reportsByTpiPdf?dpt_id='); ?>" + dpt_id + "&project_id=" +
                    project_id;
                window.open(url, '_blank');
            }

            function downloadexcel() {
                var dpt_id = $('#dpt_id').val();
                var project_id = $('#project_id').val();
                var url = "<?php echo base_url('Reports/reportsByTpiExcel?dpt_id='); ?>" + dpt_id + "&project_id=" +
                    project_id;
                window.open(url, '_blank');
            }
        </script>

        <script>
            jQuery(document).ready(function() {
                jQuery(".insideBorder tbody td").click(function() {
                    jQuery('#toolTipData').html(jQuery(this).html())
                });
            })
        </script>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">TPI Observations</h5>
                        <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button> -->
                    </div>
                    <div class="modal-body">
                        <div id="toolTipData">

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                    </div>
                </div>
            </div>
        </div>
</body>

</html>