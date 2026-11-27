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
                           <h4 class="mb-0 font-size-18">
                             <strong>Project Name:</strong> <?=$projectT->project_title?><br><small><span class="project-title-text">Tracks (<?php echo @$task_status; ?>)</span></small>
                           </h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?=base_url(''); ?>">Home</a></li>
                                 <li class="breadcrumb-item"><a href="<?=base_url('dashboard/dashboardreporting/'); ?>">Dashboard & Reporting</a></li>
                                 <li class="breadcrumb-item"><a href="<?=base_url('dashboard/projectreporting/'.@$this->uri->segment(3)); ?>">Projects </a></li>
                                 <li class="breadcrumb-item active">Tracks (<?php echo @$task_status; ?>)</li>
								 <a href="javascript:void(0)" type="button" onclick="window.history.go(-1);" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
							  </ol>
                           </div>
                        </div>
                     </div>
                  </div>
                <div class="row list_row">
                  <!-- card -->
				  
				<?php 
				if(!empty($track_list)){
					$status_type = decrypt(@$this->uri->segment(3));
					foreach($track_list as $trackVal){ 
						$trackVal->project_track_id;
						$trackVal->project_track_title;
						$show='no'; $track='no'; $count=0;
						$pro_task_id_arr=array();
						foreach($task_data as $taskVal){ 
							if($trackVal->project_track_id == $taskVal['project_track_id']){ 
								$count = $count+1; $show='yes';
								array_push($pro_task_id_arr, $taskVal['project_task_id']);
							}
						}
						// echo "<br>";
						// echo "<pre>"; print_r($pro_task_id_arr); 
					if($count > 0){						
					$pro_task_id_str = implode(",",$pro_task_id_arr);
					$encryptVal = p_encrypt_decrypt('encrypt', $pro_task_id_str);
				?>
						<div class="col-lg-3 col-sm-12">
							<a href="<?php echo base_url('dashboard/taskreporting/'.@$status_type.'/'.$encryptVal.'/taskdelayed');  ?>" class="hyLink">
								<div class="card " style="background: <?=@$task_color;?>" onclick="$('#task_frm<?=$trackVal->project_track_id; ?>').submit()">
									<div class="align-items-center">
										<div class="card-box text-center">
											<h5 data-toggle="tooltip" data-placement="top" title="Last Modified Date: <?= date('M j, Y',  strtotime($this->CommonMdl->getLastModifiedActivityByTrackID($trackVal->project_track_id)));?>"><?=ucwords($trackVal->project_track_title); ?> (<?=$count?>)</h5>
										</div>
									</div>
								</div>
							</a>
						</div>
				<?php } } } ?>		
                  <!-- card -->
				 
                  <!-- card -->
                    </div>
                  </div>
                 
                </div>  
          </div>
            
            
         </div>
         <!-- container-fluid -->
      </div>
      <!-- End Page-content -->
      <!-- Modal -->
     <?php $this->load->view('common/dashfooter');?>
	 <?php $this->load->view('common/dashfoot');?>
      
      </script>
      </body>
</html>