<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Domain List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="pwc" name="author" />
    <!-- App favicon -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <link rel="stylesheet" href="<?= base_url('assets/public/css/demo.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/theme1.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/owl.carousel.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/owl.theme.default.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/jquery.fancybox.min.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/style-new.css'); ?>" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />

    <?php $this->load->view('common/dashhead'); 
    
    error_reporting(0);
    ?>

    <style type="text/css">
    
    </style>

<body style="padding-top: 10px!important;">
    <div class="">
        <div class="">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive ">
                                <table class="table-bordered" id="piInspection">
                                    <thead>
                                        <tr>
                                            <th style="width:0px;">S.No.</th>
                                            <th style="width:25%;">Domain Name</th>
                                            <th style="width: 15%;">Server IP</th>
                                            <th style="width: 15%;">Public IP</th>
                                            <th style="width:10%;">PHP Version</th>
                                            <th style="width: 10%;">Project Name</th>
											<th style="width: 5%;">Status</th>
                                            <th style="width: 10%;">Last Updated on</th>
                                            <th style="width: 10%;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($domainList)){ $i=0;
										foreach($domainList as $datVal){ $i++; ?>
                                        <tr>
                                            <td style="width:0px;"><?php echo $i; ?></td>
                                            <td class="text-left"><?= $datVal->domain_name; ?></td>
                                            <td class=""><?= $datVal->server_ip; ?></td>
                                            <td class=""><?= $datVal->public_ip; ?></td>
                                            <td class=""><?=$datVal->php_version;?></td>
                                            <td class=""><?=$datVal->project_name;?></td>
                                            <td class=""><?=($datVal->status==1)?'Active':'In-Active';?></td>
                                            <td class="">
                                                <?=date('d-m-Y',strtotime($datVal->last_ping)) ?>
                                            </td>
                                            <td class="">
                                                <?php if($datVal->status==1){ ?>
                                                    <button type="button" class="btn btn-danger" data-toggle="modal"  onclick="change_status('<?= $datVal->id; ?>','0');">In-Active</button>
                                                <?php }else{ ?>
                                                    <button type="button" class="btn btn-primary" data-toggle="modal"  onclick="change_status('<?= $datVal->id; ?>','1');">Active</button>
                                                <?php } ?>
                                                
                                            </td>
                                        </tr>
                                        <?php } }else{ ?>
                                        <tr>
                                            <td colspan="7">No Domain Found.</td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>





    <?php $this->load->view('common/dashfoot');?>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script> -->
    <!-- Summernote js -->
    <script src="<?=base_url('assets/public/js/bootstrap.min.js');?>"></script>
    <script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>
    <!-- form repeater js -->
    <script src="<?=base_url('assets/public/js/jquery.repeater.min.js');?>"></script>
    <script src="<?=base_url('assets/public/js/task-create.init.js');?>"></script>
    <!-- <script src="js/jquery.repeater.min.js"></script>
    <script src="js/task-create.init.js"></script> -->

    <!-- Resources -->
    <!-- Resources -->


    <!-- Modal 4 -->
    <div class="modal fade" id="tpiObservation" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content tpiObservationText" id="tpiObservationHtml">

            </div>
        </div>
    </div>

    <script>
    
    function change_status(domain_id,domain_status) {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('ApiInstance/update_domain_status'); ?>",
            data: {
                domain_id: domain_id,
                domain_status:domain_status
            },
            success: function(response) {
                response = JSON.parse(response);
                if(response.status==1){
                    swal({
                            title: response.msg,
                            html: '',
                            type: 'success'
                        }).then((result) => {
                            if (result.value) {
                                window.location.href =''
                            }
                        })
                }else{
                    swal({
                        title: response.msg,
                        html: '',
                        type: 'error'
                    })

                }
            }
        })
    }
    </script>

    
<script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready( function(){
    $(function(){
        $("#piInspection").dataTable({
            paging:false,
            "autoWidth": false ,
            //     "pagingType": "simple_numbers",
            language: {
                searchPlaceholder: "Search by name"
            },
            "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
        });
    })
});
</script>

</body>

</html>