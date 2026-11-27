<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?=$page_title?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead');?>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
      		<link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>

      <style type="text/css">
          .dataTables_length{text-align: right;}
          .dataTables_filter{text-align: left !important; width:250px;}
           .dataTables_filter input{ width:200px !important;}
           body[data-layout=horizontal] .page-content{
        margin-top: 47px !important;
}
hr.Projecthr {
    left: 149px;
    border: 1px solid #ff9f00;
    width: 73%;
    position: absolute;
    top: -5px;
}
#project th {
    background: #002160 !important;;
    color: white;
}
      </style>


    <body >

        <div id="layout-wrapper">
            <?php $this->load->view('common/dashheader');?>
            <div class="main-content">
                <div class="page-content">
                    <div class="container-fluid">
                        <div class="projectline topspace-20" style="position: relative;">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0 font-size-18"><?=$page_title?></h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="<?=base_url('dashboard');?>">Home</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);"><?=$page_title?></a></li>
                                        </ol>
                                    </div>
                                </div>
                            <hr class="Projecthr">
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="">
                                            <div class="table-responsive mb-0">
                                                <table id="project" class="datatable table table-striped table-bordered create_task_table_list project">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center" style="width:5%;" >S.No.</th>
                                                            <th class="text-center" style="width:15%;">Action On</th>
                                                            <th >Action</th>
                                                            <th class="text-center" style="width: 16%">Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $user_activities = get_user_activities($this->session->userdata('cv_user_id')) ?> 
                                                            <?php if (isset($user_activities) && !empty($user_activities)) {
                                                                $i = 1;
                                                                    foreach ($user_activities as $user_activity) { ?>
                                                                    <td class="text-center"><?=$i?></td>
                                                                    <td ><?=$user_activity->action_on?></td>
                                                                    <td ><?=$user_activity->action?></td>
                                                                    <td style="width: 16%;" class="text-center"><?=date('d-m-Y g:i A', strtotime($user_activity->created_on))?></td>

                                                                </tr>
                                                            <?php $i++;
                                                        } } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    <?php $this->load->view('common/dashfooter');?>    
                    </div>
                </div>
            </div>
        <?php $this->load->view('common/dashfoot');?>
                <script src="https://themesbrand.com/skote/layouts/assets/js/pages/tasklist.init.js"></script>
                <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
                
                <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>                <script src="https://themesbrand.com/skote/layouts/vertical/assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>

                <!-- Init js -->
                <script src="js/table-responsive.init.js"></script>

                <script type="text/javascript">
                   
                    $(function(){
                        $("#project").dataTable({
                             "pagingType": "simple_numbers",
                              language: {
                                    searchPlaceholder: "Type Keywords"
                                },
                                 "dom": '<"row"<"pull-left col-md-6"f><"pull-right col-md-6"l>>t<"row"<"col-md-6"i><"col-md-6"p>>'
                        });
                      })
                
                </script>

                 <script>
                 $( document ).ready(function() {
                     $(".dataTables_length .custom-select-sm").removeClass('custom-select'); 
                  });
                 

                </script>

                 


                
            </body>
            </html>