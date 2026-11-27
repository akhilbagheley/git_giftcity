<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Third Party Quality Audit Report</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>

</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-0">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Third Party Quality Audit Report</h2>
                    <div class="btn-toolbar">
                        <?php
                        $user_agency_id = $this->session->userdata('cv_agency_id');
                        $accessMenu = userPermissionAllMenue();
                        if ((!empty($accessMenu)) && ($accessMenu->add_tpi == 1)) { ?>
                            <a href="<?php echo base_url('TPI/manage_tpi'); ?>" class="btn btn-primary"><i class="fa fa-plus"></i><span class="btn-text">Create TPI Record</span></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-body-content py-3 tpi-page-view">
            <div class="container-fluid">
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">Quality Audit Report List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive table-grid-view mobile-table-view custom_scrollbar">
                            <table class="table table-bordered table-hover" id="piInspection">
                                <thead class="header-dark">
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Department</th>
                                        <th>Project ID / Code</th>
                                        <th>Project Name</th>
                                        <th>Assigned Users</th>
                                        <th>TPI Code</th>
                                        <th>TPI Conducted Premises</th>
                                        <th>Quality Audit / Plan Date</th>
                                        <th>Report Submitted on</th>
                                        <th>Is SCADA Available</th>
                                        <th>Material Testing</th>
                                        <th>Quality Audit Status</th>
                                        <th>Deviation Identified</th>
                                        <th>Last Updated on</th>
                                        <th>View TPI Document</th>
                                        <th>View ATR Document</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($tpiList)) {
                                        $i = 0;
                                        foreach ($tpiList as $datVal) {
                                            $i++;
                                            $isReportSubmitted = !empty($datVal->tpi_id); // TPI submit check
                                    ?>
                                            <tr>
                                                <td data-title="S.No."><?php echo $i; ?></td>
                                                <td data-title="Department"><?php echo !empty($datVal->agency_name) ? $datVal->agency_name : 'N/A'; ?></td>
                                                <td data-title="Project ID"><?php echo $datVal->project_code; ?></td>
                                                <td data-title="Project Name"><?php echo $datVal->project_title; ?></td>

                                                <!-- Total Assigned Users Badge -->
                                                <td data-title="Assigned Users">
                                                    <span class="badge badge-info" style="font-size: 12px; padding: 5px 8px;">
                                                        <i class="fa fa-users"></i> <?php echo $datVal->total_assigned_users; ?> User(s)
                                                    </span>
                                                </td>

                                                <td data-title="TPI Code">
                                                    <?php echo $isReportSubmitted ? $datVal->tpi_code : '<span class="text-muted">Not Generated</span>'; ?>
                                                </td>

                                                <td data-title="TPI Conducted Premises">
                                                    <?php echo $isReportSubmitted ? $datVal->tpi_premises : 'N/A'; ?>
                                                </td>

                                                <td data-title="Inspection Date">
                                                    <?php
                                                    if ($isReportSubmitted && !empty($datVal->inspection_date)) {
                                                        echo date('d-m-Y', strtotime($datVal->inspection_date));
                                                    } else if (!empty($datVal->plan_start_date)) {
                                                        echo '<span class="text-primary" title="Plan Date">Plan: ' . date('d-m-Y', strtotime($datVal->plan_start_date)) . '</span>';
                                                    } else {
                                                        echo 'N/A';
                                                    }
                                                    ?>
                                                </td>

                                                <td data-title="Report Submitted On">
                                                    <?php echo ($isReportSubmitted && !empty($datVal->created_on)) ? date('d-m-Y', strtotime($datVal->created_on)) : 'N/A'; ?>
                                                </td>

                                                <td data-title="Is SCADA Available">
                                                    <?php
                                                    if ($isReportSubmitted) {
                                                        echo ($datVal->scada_available == 1) ? 'Yes' : 'No';
                                                    } else {
                                                        echo 'N/A';
                                                    }
                                                    ?>
                                                </td>

                                                <td data-title="Material Testing">
                                                    <?php
                                                    if ($isReportSubmitted) {
                                                        echo ($datVal->material_testing == 1) ? 'Yes' : 'No';
                                                    } else {
                                                        echo 'N/A';
                                                    }
                                                    ?>
                                                </td>

                                                <!-- Status Badge Check -->
                                                <td data-title="Inspection Status">
                                                    <?php
                                                    if ($isReportSubmitted) {
                                                        if ($datVal->inspection_status == 1) {
                                                            echo '<span class="badge badge-warning">In-progress</span>';
                                                        } else if ($datVal->inspection_status == 2) {
                                                            echo '<span class="badge badge-info">Completed</span>';
                                                        } else if ($datVal->inspection_status == 3) {
                                                            echo '<span class="badge badge-success">Verified</span>';
                                                        } else if ($datVal->inspection_status == 4) {
                                                            echo '<span class="badge badge-danger">Delayed</span>';
                                                        }
                                                    } else {
                                                        echo '<span class="badge badge-secondary" style="background-color:#6c757d; color:#fff; padding:4px 8px;">Pending</span>';
                                                    }
                                                    ?>
                                                </td>

                                                <td data-title="Deviation Identified">
                                                    <?php
                                                    if ($isReportSubmitted) {
                                                        echo ($datVal->deviation_identified == 1) ? 'Yes' : 'No';
                                                    } else {
                                                        echo 'N/A';
                                                    }
                                                    ?>
                                                </td>

                                                <td data-title="Last Updated on">
                                                    <?php echo ($isReportSubmitted && !empty($datVal->updated_on)) ? date('d-m-Y', strtotime($datVal->updated_on)) : 'N/A'; ?>
                                                </td>

                                                <!-- Document Counts -->
                                                <?php
                                                if ($isReportSubmitted) {
                                                    $observationDocCount = $this->CommonMdl->observationDocCount($datVal->tpi_id);
                                                    $childObservationDocCount = $this->CommonMdl->childObservationDocCount($datVal->tpi_id);
                                                } else {
                                                    $observationDocCount = 0;
                                                    $childObservationDocCount = 0;
                                                }
                                                ?>

                                                <td data-title="View TPI Document">
                                                    <?php if ($isReportSubmitted) { ?>
                                                        <button type="button" class="btn btn-primary btn-sm tpiObservationBtn" onclick="observationDocModel(<?php echo $datVal->tpi_id; ?>);"><?= $observationDocCount ?></button>
                                                    <?php } else {
                                                        echo '-';
                                                    } ?>
                                                </td>

                                                <td data-title="View ATR Document">
                                                    <?php if ($isReportSubmitted) { ?>
                                                        <button type="button" class="btn btn-primary btn-sm tpiObservationBtn" onclick="observationDocModel(<?php echo $datVal->tpi_id; ?>);"><?= $childObservationDocCount ?></button>
                                                    <?php } else {
                                                        echo '-';
                                                    } ?>
                                                </td>

                                                <!-- Action Column -->

                                                <td data-title="Action">
                                                    <div class="act-toolbar-tbl">
                                                        <?php if ($isReportSubmitted) { ?>
                                                            <!-- Case 1: Report Submitted (View / Edit / Delete) -->
                                                            <a class="text-primary icon-bt" href="<?php echo base_url('TPI/view_only_tpi/' . $datVal->tpi_id); ?>" title="View TPI">
                                                                <i class="fa fa-eye"></i>
                                                            </a>

                                                            <?php if ($datVal->inspection_status != 3) {
                                                                $tpiObservation_edit_cound = $this->CommonMdl->fetchNumRows('tbl_tpi_observation', array('is_delete' => 0, 'observation_status <= ' => 1, 'tpi_id' => $datVal->tpi_id, 'agency_id' => $user_agency_id));
                                                                if ($tpiObservation_edit_cound > 0 || @$accessMenu->add_tpi != 0) { ?>
                                                                    <a class="text-success icon-bt" href="<?php echo base_url('TPI/manage_tpi/' . $datVal->tpi_id); ?>" title="Edit TPI">
                                                                        <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                                                    </a>
                                                            <?php }
                                                            } ?>

                                                            <?php if ((!empty($accessMenu)) && ($accessMenu->delete_tpi == 1) && $datVal->inspection_status != 3) { ?>
                                                                <a class="text-danger icon-bt" href="javascript:void(0);" title="Delete TPI" data-toggle="modal" data-target="#DelTabModal" onclick="setDeleteTpiId(<?php echo $datVal->tpi_id; ?>);">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            <?php } ?>

                                                        <?php } else { ?>
                                                            <!-- Case 2: Pending Report -->
                                                            <?php
                                                            // Condition: 'add_tpi' permission honi chahiye AND Logged-in User plan me assigned hona chahiye
                                                            if (!empty($accessMenu->add_tpi) && $accessMenu->add_tpi == 1 && $datVal->is_assigned_to_me > 0) {
                                                            ?>
                                                                <a class="btn btn-sm btn-success" href="<?php echo base_url('TPI/manage_tpi/' . $datVal->plan_id); ?>" title="Add Report">
                                                                    <i class="fa fa-plus"></i> Add Report
                                                                </a>
                                                            <?php } else { ?>
                                                                <span class="badge badge-light" style="color: #6c757d; border: 1px solid #ccc;">Not Assigned</span>
                                                            <?php } ?>
                                                        <?php } ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="17" class="text-center text-muted">No quality audit plans found.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal 4 -->
        <div class="modal fade simastha-modal" id="tpiObservation" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content tpiObservationText" id="tpiObservationHtml">

                </div>
            </div>
        </div>
        <!-- Modal 3 -->
        <div class="modal fade simastha-modal" id="DelTabModal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content tpi-edit-content">
                    <div class="modal-body tpiedit-body">
                        <div class="popupsame1">
                            <i class="fa fa-info-circle inforcirccle" aria-hidden="true"></i>
                            <p>Are you sure you want to delete?</p>
                            <div class="functionOnBtn">
                                <input type="hidden" name="delete_tpi_id" id="delete_tpi_id" value="">
                                <button class="closeYes" id="deleteTpiBtn"><i class="fa fa-check-circle-o"
                                        aria-hidden="true"></i>Confirm</button>
                                <button class="closeNo" data-dismiss="modal" id="closeTpiDelModel"><i
                                        class="fa fa-times-circle-o" aria-hidden="true"></i>Close</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot'); ?>
    <!-- DataTables JS -->
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script>
        // set observation deleted id here-------------------------------
        function setDeleteTpiId(delete_tpi_id) {
            $("#delete_tpi_id").val(delete_tpi_id);
        }

        // delete observation accordion here ----------------------------
        $(document).on("click", "#deleteTpiBtn", function() {
            var tpi_id = $('#delete_tpi_id').val();
            if (tpi_id != '') {
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('TPI/delete_tpi'); ?>",
                    data: {
                        tpi_id: tpi_id
                    },
                    success: function(response) {
                        response = JSON.parse(response);
                        console.log('listtttttttttttt');
                        console.log(response.status);
                        if (response.status == 1) {
                            swal({
                                title: response.msg,
                                html: '',
                                type: 'success'
                            }).then((result) => {
                                if (result.value) {
                                    window.location.href =
                                        "<?php echo base_url('TPI/listing'); ?>";
                                    $('#closeTpiDelModel').trigger('click');
                                }
                            })
                        }
                    }
                });
            }
        });


        // Show observation modal form here------------------------------
        function observationDocModel(tpi_id) {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('TPI/observation_doc_model_ajax'); ?>",
                data: {
                    tpi_id: tpi_id
                },
                success: function(response) {
                    response = JSON.parse(response);
                    $('#tpiObservationHtml').html(response.html);
                    $('#tpiObservation').modal('show');
                }
            })
        }
    </script>

    <script>
        $(document).ready(function() {
            var table = $('#piInspection').DataTable({
                scrollX: true,
                scrollCollapse: true,
                paging: true,
                autoWidth: false,
                deferRender: true,

                fixedColumns: {
                    leftColumns: 4
                },
                "pagingType": "simple_numbers",
                language: {
                    searchPlaceholder: "Search by name"
                },
                dom: '<"dt-header"<"dt-left"f><"dt-right"l>>t<"dt-footer"<"dt-left"i><"dt-right"p>>',
                columnDefs: [{
                        width: "30px",
                        targets: 0
                    },
                    {
                        width: "120px",
                        targets: 1
                    },
                    {
                        width: "90px",
                        targets: 2
                    },
                    {
                        width: "180px",
                        targets: 3
                    },
                    {
                        targets: '_all',
                        width: "110px"
                    }
                ],

                initComplete: function() {
                    var api = this.api();
                    $('#piInspection').css({
                        'table-layout': 'fixed',
                        'width': '100%'
                    });
                    setTimeout(function() {
                        api.columns.adjust();
                    }, 300);
                },

                drawCallback: function() {
                    this.api().columns.adjust();
                }
            });

            $(window).on('resize', function() {
                table.columns.adjust();
            });
            table.on('order.dt search.dt page.dt', function() {
                setTimeout(function() {
                    table.columns.adjust();
                }, 100);
            });
        });
    </script>

</body>

</html>