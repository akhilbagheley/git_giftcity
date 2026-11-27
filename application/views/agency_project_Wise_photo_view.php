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
                            <div class="table-responsive mb-0 mt-3">
                                

                                <!-- <div class="table-responsive mb-0"> -->
                                <table id="agency" class="datatable table table-striped table-bordered task_table_list">
                                    <thead>
                                        <tr>
                                            <th width="6%" class="text-center"><?= $this->lang->line('s_no'); ?>.</th>
                                            <th class="text-left" width="20%">District(s)</th>
                                            <th class="text-left" width="20%">Agency Name</th>
                                            <th width="">Project Name</th>

                                            <th width="">Work Order Date</th>
                                            <th width="">Days Since WO</th>
                                            <th width="">Agreement Date</th>
                                            <th width="">Days Since Agreement</th>
                                            <th width="">Actual Physical Progress</th>
                                            <th width="">Expected Physical Progress</th>

                                            <th class="text-center">Uploaded By PMIS</th>
                                            <th class="text-center" width="13%">Uploaded By Mobile</th>
                                            <th class="text-center">Uploaded In Activity</th>

                                            <th class="text-center">Total Photos</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ajax_list">

                                        <?php if (isset($dataList) && !empty($dataList)) {
                                            $i = 1;
                                            foreach ($dataList as $user) { ?>
                                                <tr class="text-left ">
                                                    <td class="text-center"><?= $i ?> </td>
                                                    <?php 
                                                    $user->districtNames = '';
                                                    $getDistrictIDS = (!empty($user->project_districts_id) && $user->project_districts_id!='')?explode(",",$user->project_districts_id):[];
                                                    if(!empty($getDistrictIDS) && count($getDistrictIDS) > 0){
                                                        foreach($getDistrictIDS as $dkey=>$district){
                                                            if($dkey==0){
                                                                $user->districtNames .=getDistrictName($district);
                                                            }else{
                                                                $user->districtNames .=", ".getDistrictName($district);
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                    <td class="text-left"><?= $user->districtNames ?></td>
                                                    <td class="text-left"><?= $user->agency_name ?></td>
                                                    <td width="15%" class="text-center"><?= $user->project_title ?></td>



                                                    <td class="text-center"><?= ($user->work_order_issued_date!='' && $user->work_order_issued_date!='1970-01-01' && $user->work_order_issued_date!='0000-00-00')?date('d-m-Y',strtotime($user->work_order_issued_date)):'' ?></td>
                                                    <td class="text-center"><?= ($user->work_order_issued_date!='' && $user->work_order_issued_date!='1970-01-01' && $user->work_order_issued_date!='0000-00-00')?getDaysBetween2Dates($user->work_order_issued_date,date('Y-m-d')):'' ?></td>

                                                    <td class="text-center"><?= ($user->agreement_date!='' && $user->agreement_date!='1970-01-01' && $user->agreement_date!='0000-00-00')?date('d-m-Y',strtotime($user->agreement_date)):'' ?></td>
                                                    <td class="text-center"><?= ($user->agreement_date!='' && $user->agreement_date!='1970-01-01' && $user->agreement_date!='0000-00-00')?getDaysBetween2Dates($user->agreement_date,date('Y-m-d')):'' ?></td>

                                                    <td class="text-center"><?= $user->physical_progress ?></td>
                                                    <td class="text-center"><?= $user->requiredPhysicalPercentage ?></td>

                                                    <td class="text-center"><?= $user->uploadedByPMIS ?></td>
                                                    <td class="text-center"><?= $user->uploadedByMobile ?></td>
                                                    <td class="text-center"><?= $user->uploadedInActivityTotal ?></td>
                                                    <?php
                                                    $total =$user->uploadedByPMIS + $user->uploadedByMobile + $user->uploadedInActivityTotal;
                                                    ?>



                                                    <td class="text-center"><?= $total ?></td>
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