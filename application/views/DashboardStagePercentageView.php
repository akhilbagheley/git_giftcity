<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>User-Dashboard</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta content="" name="description" />
      <meta content="pwc" name="author" />
      <!-- App favicon -->
      <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
      <link rel="stylesheet" href="<?=base_url('assets/public/css/theme1.css');?>"/>
      
      <?php $this->load->view('common/dashhead');?>
      <?php $this->load->view('common/dashheader');?>
      <style type="text/css">
        .card{height: 75px;          
          padding: 5px;
          }
          .card h5{color: #fff;}
          
        .align-items-center{margin: auto;}
        
    
    
       
    
      </style>
   </head>
   <body>
      <!-- ============================================================== -->
      <!-- Start right Content here -->
      <!-- ============================================================== -->
      <div class="main-content">
         <div class="page-content">
         
            <div class="container-fluid DepartmentList">   
              <div class="row">
                     <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                           <h4 class="mb-0 font-size-18"><strong>Project Name:</strong> <?=$projectT->project_title?><br><small><span class="project-title-text">Stage (<?php echo @$task_status; ?>)</span></small></h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                 <li class="breadcrumb-item"><a href="<?= base_url('dashboard/dashboardreporting') ?>">Dashboard</a></li>
                                 <li class="breadcrumb-item active">Projects (<?php echo @$task_status; ?>)</li>
                 <a href="<?= base_url('dashboard/projectwisetaskpercentage/'.@$this->uri->segment(3)) ?>" type="button" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
           
                              </ol>
                             
                           </div>
                        </div>
                     </div>
                  </div>
                <div class="row list_row">
                  <!-- card -->
          
        <?php 
        if(!empty($stage_list)){
        $status_type = $this->uri->segment(3);
        //echo decrypt($status_type);exit;
        foreach($stage_list as $proVal){ 

          $show='no'; $track='no'; $count=0;
          $pro_task_id_arr=array();
          foreach($task_data as $taskVal){ 
            if($proVal->project_stage_id == $taskVal['project_stage_id']){ 
              $count = $count+1; $show='yes';
              array_push($pro_task_id_arr, $taskVal['project_task_id']);
              if($taskVal['project_track_id'] != 0){ 
                $track='yes';
              }
            }
          }
          if($count > 0){           
            $pro_task_id_str = implode(",",$pro_task_id_arr);
          ?>
            <div class="col-lg-3 col-sm-12">
            <?php if($track=='no'){ 
              $encryptVal = p_encrypt_decrypt('encrypt', $pro_task_id_str);
            ?>
              <a href="<?php echo base_url('dashboard/taskreporting/'.decrypt(@$status_type).'/'.$encryptVal.'/percentage');?>" class="hyLink">
              <div class="card" style="background: <?=@$task_color;?>">
                <div class="align-items-center">
                  <div class="card-box text-center  ">       
                    <h5><?=ucwords($proVal->stage_name); ?> (<?=$count?>)</h5>
                  </div>
                </div>
              </div>
              </a>
            <?php }else{ ?>
              <a href="<?php echo base_url('dashboard/trackwisetaskpercentage/'.@$status_type.'/'.@@$this->uri->segment(4));  ?>" class="hyLink">
              <div class="card" style="background: <?=@$task_color;?>" >
                <div class="align-items-center">
                  <div class="card-box text-center  ">       
                    <h5><?=ucwords($proVal->stage_name); ?> (<?=$count?>)</h5>
                  </div>
                </div>
              </div>
              </a>
            <?php } ?>
            </div>
        <?php } } } ?>
                  <!-- card -->
              
                 
                </div>  
          </div>
         </div>
         <!-- container-fluid -->
      </div>
      <!-- End Page-content -->
      <!-- Modal -->
     <?php $this->load->view('common/dashfooter');?>
   <?php $this->load->view('common/dashfoot');?>
            <?php if(!count($task_data)){ ?>
        <script type="text/javascript">
          $(document).ready(function(){
            swal({
              title: "There are no tasks in <?php echo @$task_status; ?> category.",
              text: "",
              type: 'info',
              showCancelButton: false,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#3085d6',
              confirmButtonText: 'Go Back',
              allowOutsideClick: false
          }).then((result) => {
              if (result.value) {
                history.back(1);
              }
          })
        })
        </script>
      <?php } ?>
      </body>
</html>