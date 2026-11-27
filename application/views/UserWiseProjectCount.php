<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Agency Wise Project Photos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
   <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>
   


<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main>

     <div class="container-fluid"> 
                    
                        <div class="">
                            <div class="table-responsive mb-0">
                                

                                <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                    <thead>
                                        <tr>
                                            <th width="6%" class="text-center"><?= $this->lang->line('s_no'); ?>.</th>
                                            <th class="text-left" width="20%">User Name</th>
                                            <th width="">Designation</th>
                                            <th class="text-left" width="20%">Agency Name</th>
                                            <th width="">Mobile Number</th>
                                            <th width="">Email-ID</th>
                                            <th width="">Project Alloted</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody id="ajax_list">

                                        <?php if (isset($dataList) && !empty($dataList)) {
                                            $i = 1;
                                            foreach ($dataList as $user) { ?>
                                                <tr class="text-left ">
                                                    <td class="text-center"><?= $i ?> </td>
                                                    <td class="text-left"><?= $user->user_full_name ?></td>
                                                    <td class="text-left"><?= $user->user_designation ?></td>
                                                    <td class="text-center"><?= $user->agency_name ?></td>
                                                    <td class="text-center"><?= $user->user_mobile ?></td>
                                                    <td class="text-center"><?= $user->user_email ?></td>
                                                    <td class="text-center"><?= $user->project_alloted ?></td>
                                                </tr>
                                        <?php $i++;
                                            }
                                        } ?>
                                    </tbody>
                                </table>
                                <!-- </div> -->

                            </div>
                        </div> 
        </div>







    </main>

<?php $this->load->view('common/dashfooter'); ?>
<?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>    <!-- Init js -->
<script src="<?= base_url('assets/public/js/table-responsive.init.js'); ?>"></script>


<script>
    setTimeout(function() {
        $(".alert-dismissable").hide();
    }, 5000);

    $(".parentInput").change(function() {
        if (this.checked) {
            console.log($(this).parents('fieldset').find('.children'));

            $(this).parents('fieldset').find('.children').attr('checked', 'checked');

            //Do stuff
        } else {
            $(this).parents('fieldset').find('.children').removeAttr('checked');

        }

    });


    $(".children").change(function() {
        if (this.checked) {
            $(this).attr('checked', 'checked');
        } else {

            $(this).removeAttr('checked');

        }
    });
</script>






<script type="text/javascript">
    $(function() {
        $("#agency").dataTable({
            pagingType: "simple_numbers",
            language: {
                searchPlaceholder: "Type keywords"
            },
                dom: '<"row"<"col-md-6"B><"col-md-6 text-end"f>>t<"row"<"col-md-6"i><"col-md-6"p>>',
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: 'Export Excel',
                        title: 'Photo_Data'
                    }
                ]
        });
    });
 
</script>


<script>
    $(".form-control").click(function() {
        $(this).parents(".bmd-form-group").siblings(".bmd-label-floating").addClass("is-focused");
    });

    $('#toggleFilter').click(function(event) {
        $('.filter_prodcuts').slideToggle();
    });
</script>

<script>
    $(function() {
        $("[name=agency_length]").removeClass('custom-select');
    });
</script>

</body>

</html>