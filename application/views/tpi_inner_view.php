<!doctype html>
<html lang="en">
  <head>
        <meta charset="utf-8" />
        <title> TPI</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <?php //include 'includes/dashhead.php'; ?>
        <?php $this->load->view('common/dashhead');?>
        <!-- Summernote css -->
        <!-- <link href="css/summernote-bs4.min.css" rel="stylesheet" type="text/css" /> -->
        <link href="<?=base_url('assets/public/css/summernote-bs4.min.css');?>" rel="stylesheet" type="text/css" />
        <link href="<?=base_url('assets/public/css/fund_module.css');?>" rel="stylesheet" type="text/css" />
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
        <script type="text/javascript" src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>
        <link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
        <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" /> -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?=base_url('assets/public/css/demo.css');?>"/>
        <link href="<?=base_url('assets/public/css/style-new.css');?>" rel="stylesheet" type="text/css" />
        


<style type="text/css">
hr.Projecthr {
	    width: 100%;
	    margin-left: 0px;
	    margin-top: 0px;
	    position: absolute;
	    top: 10px;
	    left: 0px;
	    border: 1px solid #ff9f00;
	}


.selectInputDept input {
  box-shadow: none !important;
  border: 1px solid var(--primary-color)!important;
  font-size: 11px !important;
  border-radius: 5px !important;
 
}
.selectInputDept {

  margin: 13px 0px;
}
.selectInputDept.row {
  margin: 9px 0px;
  align-items: center;
}
.selectInputDept label {
  font-size: 12px;
  margin-bottom: 0px;
}
.uploadDocDropify .dropify-wrapper {
    padding: 0px !important;
    height: 41px;
    border: none;
}

.uploadDocDropify {
    position: relative;
}
.dropify-message {
    margin: 0px !important;
    left: 0px !important;
    top: 18px !important;
    width: 168px;
}
.dropify-wrapper .dropify-message {
  
    transform: translateY(-50%);
}
.uploadDocDropify .dropify-wrapper .dropify-message span.file-icon {
    display: flex;
    color: black;
    align-items: center;
  
}
.uploadDocDropify .dropify-font-upload:before, .uploadDocDropify .dropify-wrapper .dropify-message span.file-icon:before {
    font-size: 25px;
    color: var(--secondary-color);
    margin-right: 11px;
    content: "\f0ee";
    font-family: fontawesome;
}
.uploadDocDropify .dropify-wrapper .dropify-message p {
     margin-top: 0px;
    font-size: 11px;
    line-height: 17px;
    color: #1a1a1a !important;
    float: left;
    position: relative;
    display: block !important;
    font-weight: 500;
    font-family: Poppins;
}
.uploadDocDropify .dropify-wrapper .dropify-clear {
    left: unset;
    position: absolute;
    opacity: 1;
    border: none;
    font-size: 0px;
    padding: 0px;
    width: 12%;
    right: 27px;
    top: 19px;
}
.uploadDocDropify .dropify-wrapper .dropify-preview {
    background: #f1f1f1;
    border: 1px solid #d2d2d2;
    width: 100%;
}
.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos {
    opacity: 1;
    background: none;
    left: 27px;
    width: 100%;
}
.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner p {
    font-size: 10px;
    color: black;
    white-space: unset;
    line-height: 13px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    margin-top: -6px;
    margin-left: -10px;
}
.uploadDocDropify .dropify-wrapper .dropify-preview .dropify-infos .dropify-infos-inner p.dropify-infos-message {
    margin-top: 0px;
    display: none;
}

.dropify-wrapper .dropify-message p {}

.uploadDocDropify .dropify-wrapper .dropify-message .dropify-error {
    display: none !important;
}
label {
    font-size: 12px;
}
.selectInputDept textarea {
    box-shadow: none !important;
    border: 1px solid var(--primary-color)!important;
}
.remarks-history {
    padding-bottom: 0px;
    max-height: 195px;
    overflow: auto;
    padding-top: 0px;
}
#remark-list {
    padding-left: 0px;
    margin-bottom: 0px;
}

.remarks-history {
    padding-left: 0px;
}

.card-body.bg-gray.obsvText {
    border-radius: 0px 0px 9px 9px;
    padding-top: 8px;
    padding-bottom: 13px;
}

a.btn-raised {
    background: var(--secondary-color);
    padding: 4px 15px;
    margin-bottom: 15px;
    border-radius: 9px;
}
.commentsSelect {
    height: 70px;
}

.Social {
    margin-top: 7px;
}
.invoiceUp {
    display: flex;
    align-items: center;
}

.uploadDocDropify {
    width: 50%;
}

ul.new_listing {
       padding-left: 0px;
    margin-bottom: 0px;
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    overflow-y: auto;
    height: 35px;
    overflow-x: hidden;
    grid-gap: 7px;
    grid-row-gap: 11px;
    padding-right: 12px;
}

ul.new_listing a {
    font-size: 18px;
    padding: 0px 4px;
    margin: 0px 3px;
    border-radius: 5px;
    color: var(--primary-color) !important;
}
a.crossIocn {
    position: absolute;
    left: 0px;
    top: 0px;
}

li.box_styles span {
    position: relative;
}
.crossIocn i {
    top: -17px !important;
    font-size: 8px !important;
    background: #ff000b !important;
    border-radius: 50% !important;
    padding: 1px 2px !important;
    color: #fff !important;
    height: 11px !important;
    left: 10px;
}
li.box_styles.relative {
    border: 1px solid silver;
}
.buttonSlink button {
    margin-right: 17px;
    margin-left: 8px;
    width: 100px;
}

.buttonSlink {
    text-align: center;
    padding-top: 30px;
    padding-bottom: 30px;
}
.selectInputDept .form-control {
    font-size: 11px !important;
}
textarea.form-control.tpiTextarea {
    height: 42px;
}
textarea.form-control.commentsSelect {
    height: 70px;
}
.slidebox.active {
	right: 0;
	box-shadow: -2px 0px 5px #0000006b;
	overflow-x: hidden;
	width: 439px;
}
.slidebox.active .single_project_report h4.card-title {
	background: var(--primary-color);
	padding: 12px 0;
	color: #fff;
	margin-bottom: 15px;

}
.overlay {
    position: absolute;
    right: 0;
    left: 0;
    top: 0;
    bottom: 0;
    background: #0000004f;
    z-index: 19;
    display: none;
    transition: .5s ease-in-out;
}
.overlay.active {
    display: block;
}
.user_img {
    float: left;
    width: 40px;
    position: relative;
    top: 3px;
}
.user_img img {
    width: 30px;
    border: 1px solid #ccc;
    border-radius: 20px;
}

.single_project_report #remark-list {
    padding-left: 18px;
    padding-right: 18px;
}

.single_project_report i.fa.fa-times {
    background: red;
    position: absolute;
    top: 0px;
    left: 1px;
    font-size: 13px;
    width: 25px;
    height: 25px;
    line-height: 21px;
}
.obvhistoru {
    width: 100%;
}
.selectInputDept .disabled {
    background: #d9d9d9 !important;
    border: 1px solid #a8a8a8 !important;
}

.remarks-history ul#remark-list li:last-child {
    position: absolute;
    bottom: -12px;
    left: 50%;
    background: var(--secondary-color);
    padding-top: 6px;
    padding-bottom: 6px;
    color: white !important;
    border-radius: 10px;
    cursor: pointer;
    width: 115px;
    transform: translate(-50%);
}
.remarks-history ul li:last-child {
    margin-bottom: 0;
    text-align: center;
}
</style>
<body>
	  <!-- Begin page -->
        <div id="layout-wrapper">
            <?php $this->load->view('common/dashheader');?>
	<div class="main-content">
		<div class="page-content">
			<div class="container-fluid">
				<div class="projectline topspace-20">
	                <div class="page-title-box d-flex align-items-center justify-content-between">
	                    <h4 class="mb-0 font-size-18">Third Party Inspection</h4>
	                    <div class="page-title-right">
	                        <ol class="breadcrumb m-0">
	                            <li class="breadcrumb-item"><a href="=">Third Party Inspection</a></li>
	                            
	                            <!-- <li class="breadcrumb-item"><a href="http://4.224.39.171/kumbh/taskactivity/edittasklist/">Task List</a></li> -->
	                            <li class="breadcrumb-item active">Create TPI</li>
	                        </ol>
	                    </div>
	                </div>
	                <hr class="Projecthr">
	            </div>
	            <div class="card tpiinnerview">
	            	<div class="row">
	            		<div class="col-lg-5">
	            			<div class="selectInputDept row">
	            				<div class="col-md-3">
	            					<label class="form-label">Department</label>
	            				</div>
	            				<div class="col-lg-9">
	            					<select class="form-control" >
			            				<option>Select Department</option>
			            				<option>Department 1</option>
			            				<option>Department 2</option>
		            				</select>
	            				</div>
		            			
	            			</div>
	            			
	            		</div>
	            		<div class="col-lg-4">
	            			<div class="selectInputDept row">
	            				<div class="col-lg-2">
	            					<label for="taskname" class="form-label">Project</label>
	            				</div>
	            				<div class="col-lg-10">
	            					<select class="form-control">
			            				<option>Select Project</option>
			            				<option>Department 1</option>
			            				<option>Department 2</option>
			            			</select>
	            				</div>
	            				
		            			
		            		</div>
	            		</div>
	            		<div class="col-lg-3">
	            			<div class="selectInputDept row">
	            				<div class="col-lg-5">
	            					<label for="taskname" class="form-label">Inspection date</label>
	            				</div>
	            				<div class="col-lg-7">
	            					<input type="date" name="" class="form-control">
	            				</div>
	            				
	            				
	            			</div>
	            		</div>


	            		<div class="col-lg-5">
	            			<div class="selectInputDept row">
	            				<div class="col-md-3">
	            					<label class="form-label">Supervisor Name</label>
	            				</div>
	            				<div class="col-lg-9">
	            					<select class="form-control" >
			            				<option>Select Supervisor</option>
			            				<option>Supervisor 1</option>
			            				<option>Supervisor 2</option>
		            				</select>
	            				</div>
		            			
	            			</div>
	            			
	            		</div>
	            		<div class="col-lg-4">
	            			<div class="selectInputDept row">
	            				<div class="col-lg-2">
	            				
	            					<label for="taskname" class="form-label">Email</label>
	            				</div>
	            				<div class="col-lg-10">
	            					<input type="email" name="" class="form-control disabled">
	            				</div>
	            				
	            				
	            			</div>
	            		</div>
	            		
	            		<div class="col-lg-3">
	            			<div class="selectInputDept row">
	            				<div class="col-lg-4">
	            					<label for="taskname" class="form-label">Contact No.</label>
	            				</div>
	            				<div class="col-lg-8">
	            					<input type="tel" name="" class="form-control disabled">
	            				</div>
	            				
		            			
		            		</div>
	            		</div>
	            	
	            		
	            		
	            		
	            		<div class="col-lg-6">
	            			<div class="premised_tpi">
		            			<div class="selectInputDept row mb-3">
		            				<div class="col-lg-3" style="flex: 0 0 20.9%;">
		            					<label for="taskname" class="form-label">TPI Conducted Premises</label>
		            				</div>
		            				<div class="col-lg-9">
		            					<textarea class="form-control tpiTextarea"></textarea>
		            				</div>
		            				
		            			</div>
		            		</div>
	            			<div class="inspection_status">
		            			<div class="selectInputDept row mb-3">
		            				<div class="col-lg-3" style="flex: 0 0 20.9%;">
		            					<label for="taskname" class="form-label">Inspection Status</label>
		            				</div>
		            				<div class="col-lg-9">
		            					<select class="form-control">
			            					<option>Select Status</option>
			            					<option>In Progress</option>
			            					<option>Completed</option>
			            				</select>
		            				</div>
		            				
		            			</div>
		            		</div>
	            			<div class=" selectInputDept row mb-3">
	            				<div class="col-lg-3" style="    flex: 0 0 20.9%;">
                                    <label for="taskname" class="form-label">Comments</label>               
                                </div>
                                <div class="col-lg-9">
                                	<textarea id="" name="" type="text" class="form-control commentsSelect"></textarea>
                                </div>
	            				
	            			</div>
	            			<div class="uploadInvoice1">
	            				<div class="col-lg-12">
			            			<div class="row" style="    align-items: center;">
			            				<div class="col-lg-3">
			            					<label for="taskname" class="form-label">Upload File<div></div></label>
			            				</div>
			            				<div class="col-lg-7" style="    padding-left: 0px;">
			            					<div class="invoiceUp">
			            						<div class="uploadDocDropify">
			            							<input type="" name="" class="img-input dropify">
			            						</div>
			            						<div class="uploadDocScroll">
													<ul class="new_listing">
														<li class="box_styles relative">
															<span>
																<a href="#" target="_balnk">
																<i class="fa fa-file-o"></i>
																</a>
																<a href="" class="crossIocn">
																	<i class="fa fa-times" aria-hidden="true"></i>
																</a>
															</span>
														</li>
														<li class="box_styles relative">
															<span>
																<a href="#" target="_balnk">
																<i class="fa fa-file-o"></i>
																</a>
																<a href="" class="crossIocn">
																	<i class="fa fa-times" aria-hidden="true"></i>
																</a>
															</span>
														</li>
														<li class="box_styles relative">
															<span>
																<a href="#" target="_balnk">
																	<i class="fa fa-file-o"></i>
																</a>
																<a href="" class="crossIocn">
																	<i class="fa fa-times" aria-hidden="true"></i>
																</a>
															</span>
														</li>
														<li class="box_styles relative">
															<span>
																<a href="#" target="_balnk">
																<i class="fa fa-file-o"></i>
																</a>
																<a href="" class="crossIocn">
																	<i class="fa fa-times" aria-hidden="true"></i>
																</a>
															</span>
														</li>
														<li class="box_styles relative">
															<span>
																<a href="#" target="_balnk">
																	<i class="fa fa-file-o"></i>
																</a>
																<a href="" class="crossIocn">
																	<i class="fa fa-times" aria-hidden="true"></i>
																</a>
															</span>
														</li>
														<li class="box_styles relative">
															<span>
																<a href="#" target="_balnk">
																<i class="fa fa-file-o"></i>
																</a>
																<a href="" class="crossIocn">
																	<i class="fa fa-times" aria-hidden="true"></i>
																</a>
															</span>
														</li>
														<li class="box_styles relative">
															<span>
																<a href="#" target="_balnk">
																	<i class="fa fa-file-o"></i>
																</a>
																<a href="" class="crossIocn">
																	<i class="fa fa-times" aria-hidden="true"></i>
																</a>
															</span>
														</li>
													</ul>
			            						</div>
			            					</div>
			            					
			            				</div>
			            			</div>
	            				</div>
	            			</div>
	            		</div>
	            		<div class="col-lg-6 row">
	            			<div class="card Social" style="width: 100%;">
							   <div class="card-title Left-1 text-left Observation_History" style="margin-bottom: 0px; z-index: 1;">
							      Inspection History
							   </div>
							   <div class="card-body bg-gray obsvText">
							      <div class="">
							         <div class="remarks-history">
							            <ul id="remark-list">
							               <li class="comment clearfix" id="comment-1">
							                  <div class="comment-container clearfix">
							                     <div class="comment-details">
							                        <div class="posted-by clearfix">
							                           <h6>Inspection Supervisor <span class="" title=""> (Inspection Supervisor) </span></h6>
							                           <div class="user_info">
							                              <span class="usermail"><i class="fas fa-landmark"></i> Inspection Authority</span>
							                              <span class="usermail"><i class="fas fa-envelope"></i> supervisor@mela.com</span>
							                              <span class="timeago"><i class="fas fa-calendar-alt"></i> 12-07-2023</span>
							                           </div>
							                        </div>
							                        <p> 
							                           Third Party Inspection has been submitted by  the Inspection Supervisor  <br>Comment - Test						
							                        </p>
							                     </div>
							                  </div>
							               </li>
							               <li class="comment clearfix" id="comment-1">
							                  <div class="comment-container clearfix">
							                     <div class="comment-details">
							                        <div class="posted-by clearfix">
							                           <h6>Inspection Supervisor <span class="" title=""> (Inspection Supervisor) </span></h6>
							                           <div class="user_info">
							                              <span class="usermail"><i class="fas fa-landmark"></i> Inspection Authority</span>
							                              <span class="usermail"><i class="fas fa-envelope"></i> supervisor@mela.com</span>
							                              <span class="timeago"><i class="fas fa-calendar-alt"></i> 12-07-2023</span>
							                           </div>
							                        </div>
							                        <p> 
							                           Third Party Inspection has been submitted by  the Inspection Supervisor  <br>Comment - Test						
							                        </p>
							                     </div>
							                  </div>
							               </li>
							               <li class="comment clearfix" id="comment-1">
							                  <div class="comment-container clearfix">
							                     <div class="comment-details">
							                        <div class="posted-by clearfix">
							                           <h6>Inspection Supervisor <span class="" title=""> (Inspection Supervisor) </span></h6>
							                           <div class="user_info">
							                              <span class="usermail"><i class="fas fa-landmark"></i> Inspection Authority</span>
							                              <span class="usermail"><i class="fas fa-envelope"></i> supervisor@mela.com</span>
							                              <span class="timeago"><i class="fas fa-calendar-alt"></i> 12-07-2023</span>
							                           </div>
							                        </div>
							                        <p> 
							                           Third Party Inspection has been submitted by  the Inspection Supervisor  <br>Comment - Test						
							                        </p>
							                     </div>
							                  </div>
							               </li>
							               <li>
							                  <a style="color: white !important;" class="btn-raised">View All</a>
							               </li>
							            </ul>
							         </div>
							      </div>
							   </div>
							</div>
	            		</div>
	            		<div class="col-lg-12">
	            			<div class="buttonSlink">
	            				 <button class="btn btn-primary saveasdraft" title="Save as draft" type="button" >Save as draft</button>
	            				  <button class="btn btn-primary sumitdraft" title="Submit" type="button" >Submit</button>
	            			</div>
	            		</div>

	            		
	            	</div>
				</div>
			</div>
			<div class="slidebox">
			   <div class="">
			      <div class="single_project_report">
			         <i class="fa fa-times active"></i>
			         <div class="row" style="margin: 0px;">
			            <div class="obvhistoru">
			               <h4 class="card-title">Inspection History</h4>
			            </div>
			            <ul id="remark-list">
			               <li class="comment clearfix" id="">
			                  <div class="comment-container clearfix">
			                     <div class="comment-details">
			                        <div class="posted-by clearfix">
			                           <div class="user_img">
			                              <img src="http://4.224.39.171/kumbh/assets/public/images/dummy-user.png" alt="">
			                           </div>
			                          <h6>Inspection Supervisor <span class="" title=""> (Inspection Supervisor) </span></h6>
			                           <div class="user_info">
				                              <span class="usermail"><i class="fas fa-landmark"></i> Inspection Authority</span>
				                              <span class="usermail"><i class="fas fa-envelope"></i> supervisor@mela.com</span>
				                              <span class="timeago"><i class="fas fa-calendar-alt"></i> 12-07-2023</span>
				                        </div>
			                        </div>
			                        <p>
			                           User has updated Cost Allocated from  to 100000
			                        </p>
			                     </div>
			                  </div>
			                </li>
			            </ul>
			         </div>
			      </div>

			   </div>
			</div>
			 <div class="overlay"></div>
	</div>
</div>


    <?php $this->load->view('common/dashfoot');?>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script> -->
    <!-- Summernote js -->
    <!-- <script src="js/summernote-bs4.min.js"></script> -->
    <script src="<?=base_url('assets/public/js/summernote-bs4.min.js');?>"></script>
    <!-- form repeater js -->
    <script src="<?=base_url('assets/public/js/jquery.repeater.min.js');?>"></script>
    <script src="<?=base_url('assets/public/js/task-create.init.js');?>"></script>
    <!-- <script src="js/jquery.repeater.min.js"></script>
    <script src="js/task-create.init.js"></script> -->

<script>
    $(document).ready( function() {
        $(".dropify-message p").text("Click to upload a file");
    });
    $('.dropify').dropify();
</script>

<script type="text/javascript">
	$( document ).ready(function() {
		$('.btn-raised').on('click', function() {
			$('.slidebox, .overlay, .fa-times').addClass('active');
				console.log('hit');
			});
		$('.overlay, .fa-times').on('click', function() {
			$('.slidebox, .overlay, .fa-times').removeClass('active');
			});
		});
</script>

</body>

</html>								