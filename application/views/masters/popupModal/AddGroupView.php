<div id="add-group" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2 align-items-center" style="background: #6a0d0c">
                <h4 class="modal-title text-white mb-0 font-size-14">Create Group</h4>
                <button type="button" class="close1 bg-transparent border-0 p-0 font-size-24" data-dismiss="modal" style="color: #fff;">&times;</button>
            </div>
            <div class="modal-body">
                <form action="">
                    <?php if(!empty($this->session->flashdata('message'))){ ?>
                    <div class="alert alert-primary alert-dismissable" role="alert">
                        <?php echo $this->session->flashdata('message'); unset($_SESSION['message']); ?> 
                    </div> 
                    <?php  } ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="group_name">Group Name*</label>
                                <input type="text" class="form-control" id="group_name" name="group_name" placeholder="Enter Group Name" required>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="projectline" style="position: relative;">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0 font-size-18 bg-white ">
                                        Project Selection
                                    </h4>
                                </div>
                                <hr class="Projecthr">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group row align-items-center">
                                <label class="col-2 m-0">Primary</label>
                                <div class="col-8">
                                    <select class="form-control" id="project_primary" name="project_primary">
                                        <option value="0" selected>Select Project</option>
                                        <option value="1">Project 1</option>
                                    </select>
                                </div>
                                <div class="col-2 d-flex align-items-center">
                                    <a href="" class="bg-transparent border-0 color_red font-size-18"><i class="fa fa-trash"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group row align-items-center">
                                <label class="col-2 m-0">Secondary</label>
                                <div class="col-8">
                                    <select class="form-control" id="project_primary" name="project_primary">
                                        <option value="0" selected>Select Project</option>
                                        <option value="1">Project 1</option>
                                    </select>
                                </div>
                                <div class="col-2 d-flex align-items-center">
                                    <a href="" class="bg-transparent border-0 color_red font-size-18"><i class="fa fa-trash"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group row align-items-center">
                                <label class="col-2 m-0">Secondary</label>
                                <div class="col-8">
                                    <select class="form-control" id="project_primary" name="project_primary">
                                        <option value="0" selected>Select Project</option>
                                        <option value="1">Project 1</option>
                                    </select>
                                </div>
                                <div class="col-2 d-flex align-items-center">
                                    <a href="" class="bg-transparent border-0 color_green font-size-18 mr-3"><i class="fa fa-plus"></i></a>
                                    <a href="" class="bg-transparent border-0 color_red font-size-18"><i class="fa fa-trash"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn bgOrange">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div> 
