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
        /*.card{height: 75px;          
          padding: 5px;
          }
          .card h5{color: #fff;}
          
        .align-items-center{margin: auto;}
        */

 .card-box.text-center h5 {
    margin-bottom: 0px;
    color: white;
    padding: 9px;
    background: #9c9c9c;
    border-radius: 5px;
}

.card {
    margin-bottom: 10px !important;
}
body[data-layout=horizontal] .page-content {
    padding-top: 60px !important;
}
</style>
	 </head>
	 <body>
      <!-- ============================================================== -->
      <!-- Start right Content here -->
      <!-- ============================================================== -->
      <div class="main-content">
         <div class="page-content">
         
            <div class="container-fluid DepartmentList">   
              
                     <div class="projectline" style="position: relative;">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                           <h4 class="mb-0 font-size-18"><span>Projects (<?php echo @$task_status; ?>)</span></h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                              	<li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                 <li class="breadcrumb-item"><a href="<?= base_url('dashboard/dashboardreporting') ?>">Dashboard</a></li>
                                 <li class="breadcrumb-item active">Projects (<?php echo @$task_status; ?>)</li>
								 <a href="<?= base_url('dashboard/dashboardreporting') ?>" type="button" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
           
                              </ol>
                             
                           </div>
                        </div>
                        <hr class="Projecthr">
                     </div>
                  
                <div class="row list_row">
                  <!-- card -->
				  
			  <?php 
				if(!empty($project_list)){
				$status_type = $this->uri->segment(3);
				$ses_ref=0;
				foreach($project_list as $proVal){ 
					$proVal->project_id;
					$proVal->project_title;
					$show='no'; $track='no'; $count=0;
					$pro_task_id_arr=array();
					foreach($task_data as $taskVal){ 
						if($proVal->project_id == $taskVal['project_id']){ 
							$count = $count+1; $show='yes';
							array_push($pro_task_id_arr, $taskVal['project_task_activity_id']);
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
							// $ses_ref = $ses_ref+1;
							// $_SESSION['SEP_CASE'][$ses_ref]=$encryptVal;
						?>
							<a href="<?php echo base_url('dashboard/stagewiseactivitymodified/'.@$this->uri->segment(3).'/'.@$proVal->project_id);?>" class="hyLink">
							<div class="card" style="background: <?=@$task_color;?>">
								<div class="align-items-center">
									<div class="card-box text-center  ">       
										<h5><?=ucwords($proVal->project_title); ?> (<?=$count?>)</h5>
									</div>
								</div>
							</div>
							</a>
						<?php }else{ ?>
							<a href="<?php echo base_url('dashboard/stagewiseactivitymodified/'.@$this->uri->segment(3).'/'.@$proVal->project_id);  ?>" class="hyLink">
							<div class="card" style="background: <?=@$task_color;?>" >
								<div class="align-items-center">
									<div class="card-box text-center  ">       
										<h5><?=ucwords($proVal->project_title); ?> (<?=$count?>)</h5>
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
      
      </body>
</html>