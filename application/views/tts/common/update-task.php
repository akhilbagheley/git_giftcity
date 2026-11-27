<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Update Task</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/dashhead.php'; ?>

    <!-- Summernote css -->
    <link href="css/summernote-bs4.min.css" rel="stylesheet" type="text/css" />

</head>
<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

            <!-- <div id="preloader">
                <div id="status">
                    <div class="spinner-chase">
                        <div class="chase-dot"></div>
                        <div class="chase-dot"></div>
                        <div class="chase-dot"></div>
                        <div class="chase-dot"></div>
                        <div class="chase-dot"></div>
                        <div class="chase-dot"></div>
                    </div>
                </div>
            </div> -->
            
            <?php include 'includes/dashheader.php'; ?> 

            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0 font-size-18">Update Task</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                                            <li class="breadcrumb-item"><a href="created-task.php">Created Task</a></li>
                                            <li class="breadcrumb-item active">Update Task</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <p></p>
                                        <form class="">
                                            <div data-repeater-list="" class="outer">
                                                <div class="outer">
                                                    <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">Select Agency</label>
                                                        <div class="col-lg-4">
                                                            <select class="form-control">
                                                                <option value="" disabled selected>Select Agency</option>
                                                                <option value="1">Agency 1</option>
                                                                <option value="2">Agency 2</option>
                                                                <option value="3">Agency 3</option>
                                                            </select>
                                                        </div>
                                                        <label for="taskname" class="col-form-label col-lg-2">Select Project</label>
                                                        <div class="col-lg-4">
                                                            <select class="form-control">
                                                                <option value="" disabled selected>Select Project</option>
                                                                <option value="1">Project 1</option>
                                                                <option value="2">Project 2</option>
                                                                <option value="3">Project 3</option>
                                                            </select>
                                                        </div>
                                                        </div>

                                                        <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">Select Track</label>
                                                        <div class="col-lg-4">
                                                             <select class="form-control">
                                                                <option value="" disabled selected>Select Track</option>
                                                                <option value="1">Track 1</option>
                                                                <option value="2">Track 2</option>
                                                                <option value="3">Track 3</option>
                                                            </select>
                                                        </div>
                                                        <label for="taskname" class="col-form-label col-lg-2">Select Task</label>
                                                        <div class="col-lg-4">
                                                            <select class="form-control">
                                                                <option value="" disabled selected>Select Task</option>
                                                                <option value="1">Task 1</option>
                                                                <option value="2">Task 2</option>
                                                                <option value="3">Task 3</option>
                                                            </select>
                                                        </div>
                                                        </div>

                                                        <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">Select Sub Task</label>
                                                        <div class="col-lg-4">
                                                            <select class="form-control">
                                                                <option value="" disabled selected>Select Sub Task</option>
                                                                <option value="1">Sub Task 1</option>
                                                                <option value="2">Sub Task 2</option>
                                                                <option value="3">Sub Task 3</option>
                                                            </select>
                                                        </div>
                                                        <label for="taskname" class="col-form-label col-lg-2">Select Activity</label>
                                                        <div class="col-lg-4">
                                                            <select class="form-control">
                                                                <option value="" disabled selected>Select Activity</option>
                                                                <option value="1">Activity 1</option>
                                                                <option value="2">Activity 2</option>
                                                                <option value="3">Activity 3</option>
                                                            </select>
                                                        </div>
                                                        </div>
                                                        </div>

                                                        <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">Task Title</label>
                                                        <div class="col-lg-4">
                                                              <input id="" name="" type="text" class="form-control" placeholder="Enter Task Title">
                                                        </div>
                                                        <label for="taskname" class="col-form-label col-lg-2">Due Date</label>
                                                        <div class="col-lg-4">
                                                              <div class="input-daterange datePicker input-group" data-provide="datepicker">
                                                                <input type="text" class="form-control" placeholder="Due Date" name="" />
                                                            
                                                            </div>
                                                        </div>

                                                       <!--  <label for="taskname" class="col-form-label col-lg-2">Add Profile Picture</label>
                                                        <div class="col-lg-4">
                                                            <div class=" input-group">
                                                                <input type="file" class="custom-file-input" name="user_image" id="user_image" placeholder=".jpg, .png" />
                                                                <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label><span></span><br>
                                                                 <div id="" class="text-danger"></div>
                                                                </div>
                                                        </div> -->
                                                        </div>

                                                        <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">Assigned To</label>
                                                        <div class="col-lg-4">
                                                              <select class="form-control">
                                                                <option value="" disabled selected>Select Assigned To</option>
                                                                <option value="1">User 1</option>
                                                                <option value="2">User 2</option>
                                                                <option value="3">User 3</option>
                                                            </select>
                                                        </div>
                                                        <label for="taskname" class="col-form-label col-lg-2">Select Priority</label>
                                                        <div class="col-lg-4">
                                                              <select class="form-control">
                                                                <option value="" disabled selected>Select Priority</option>
                                                                <option value="1">Low</option>
                                                                <option value="2">Medium</option>
                                                                <option value="3">High</option>
                                                            </select>
                                                        </div>
                                                       
                                                        </div>
                                                        <div class="form-group row mb-3">
                                                        <label for="taskname" class="col-form-label col-lg-2">Task Description & Upload Document</label>
                                                        <div class="col-lg-6">
                                                              <textarea class="form-control" rows="4"></textarea>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <div class=" input-group">
                                                                <input type="file" class="custom-file-input" name="user_image" id="user_image" placeholder=".jpg, .png" />
                                                                <label class="custom-file-label" for="user_image"> Choose File (Only .jpg, .png )</label><span></span><br>
                                                                 <div id="" class="text-danger"></div>
                                                                </div>
                                                        </div>
                                                        
                                                       
                                                        </div>

                                                        <div class="row justify-content-end">
                                                <div class="col-lg-12 text-center mt-4">
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item">
                                                            <a class="btn btn-primary updateCreatedTask">Update Task</a>                     
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>
                                                    
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                
                <?php include 'includes/dashfooter.php'; ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        <!-- JAVASCRIPT -->
        <?php include 'includes/dashfoot.php'; ?>
        <!-- Summernote js -->
        <script src="js/summernote-bs4.min.js"></script>


        <script>
            $('.updateCreatedTask').click(function(event) {
                swal({
                    title : 'Task has been updated successfully',
                    html : '',
                    type: 'success'
                }).then((result) => {
                    if (result.value) {
                        window.location.href = "created-task.php";
                    }
                })

            }); 

$(".custom-file-input").on("change", function() {
  var fileName = $(this).val().split("\\").pop();
  $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
});
        </script>

    </body>
    </html>
