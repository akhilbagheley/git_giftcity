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
       
      </style>
	  </head>
	  <body>
      <!-- ============================================================== -->
      <!-- Start right Content here -->
      <!-- ============================================================== -->
	  <div class="main-content">
	  
	  
         <div class="page-content">
            <div class="container-fluid">

            	<!-- breadcrum -->

            	<div class="row">
		            <div class="col-12">
		               <div class="page-title-box d-flex align-items-center justify-content-between">
			                <h4 class="mb-0 font-size-18">Dashboard</h4>
							 
							<div class="input-group col-6 mb-0">
							  <input type="text" class="form-control" placeholder="Recipient's username" aria-label="Sreach" aria-describedby="basic-addon2">
							  <div class="input-group-append">
							    <button class="btn btn-primary" style="font-size: 19px;    padding: 6px 9px 0 10px;" type="button"><i class="bx bx-search" ></i></button>
							  </div>
							</div>
                                
		                  	<div class="page-title-right">
		                     	<ol class="breadcrumb m-0">
		                        	<li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
		                        	<li class="breadcrumb-item">Dashboard</li>
		                     	</ol>
		                  </div>
		               </div>
		            </div>
		         </div>

         <!-- breadcrum -->


			         <div class="row">			         	
			         	<div class="col-md-12" >
     						<div class="card boxshadow">
         						<div class="card-body  text-center">
         							
         						</div>
         					</div>  
     					</div>
			         </div>
              
            </div>
            <!-- end row -->
         </div>
         <!-- container-fluid -->
      </div>
      <!-- End Page-content -->
     
      <!-- Modal -->
      <?php $this->load->view('common/dashfooter');?>
	  <?php $this->load->view('common/dashfoot');?>
	  
	 
      
	  
      

       

     
	  </body>
</html>