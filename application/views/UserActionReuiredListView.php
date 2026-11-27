<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?= $page_title ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2><?= $page_title ?></h2>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="main-body-content">
                <div class="activity-list-view">
                    <div class="table-responsive">
                        <table id="project" class="table table-striped table-bordered create_task_table_list project">
                            <thead>
                                <tr>
                                    <th style="width:5%;">S.No.</th>
                                    <th style="width:15%;">Action Type</th>
                                    <th>Action Required</th>
                                    <th style="width: 16%">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $user_activities = get_user_alertNotification($this->session->userdata('cv_user_id'), '1') ?>
                                <?php if (isset($user_activities) && !empty($user_activities)) {
                                    $i = 1;
                                    foreach ($user_activities as $user_activity) { ?>
                                        <td><?= $i ?></td>
                                        <td><?= $user_activity->action_type ?></td>
                                        <td><?= $user_activity->action ?></td>
                                        <td><?= date('d-m-Y', strtotime($user_activity->created_on)) ?></td>

                                        </tr>
                                <?php $i++;
                                    }
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php $this->load->view('common/dashfooter'); ?>
    <!-- <script src="https://themesbrand.com/skote/layouts/assets/js/pages/tasklist.init.js"></script>
        <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>

        <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
        <script src="https://themesbrand.com/skote/layouts/vertical/assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
 
        <script src="js/table-responsive.init.js"></script>
-->
    <!-- JAVASCRIPT -->
    <?php $this->load->view('common/dashfoot'); ?>
    <!-- DataTables JS -->
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>


    <!-- <script type="text/javascript">
$(function() {
    $('#project').DataTable({
        pagingType: "simple_numbers",
        language: {
            search: "",
            searchPlaceholder: "Type Keywords"
        },
        dom: '<"row"<"float-start col-md-6"f><"float-end col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
    });
});
</script> -->


    <script type="text/javascript">
        $(function() {
            $('#project').DataTable({
                pagingType: "simple_numbers",
                language: {
                    search: "",
                    searchPlaceholder: "Type Keywords"
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".dataTables_length .custom-select-sm").removeClass('custom-select');
        });
    </script>



</body>

</html>