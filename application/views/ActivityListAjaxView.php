<?php if(isset($activiltyList) && !empty($activiltyList)){ ?>
     <div class="">
            <div class="">
                <div class="mb-4">
                    <div class="form-group mb-0 add_multiple_task">
                        <div class="row " style="display: flex;align-items: center;">
                             <div class="col-md-2">
                                <label class="col-form-label">Reference Id</label>
                            </div>
                            <div class="col-md-3">
                                <label class="col-form-label">Activity Name</label>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label">Activity Date</label>
                            </div>
                            <div class="col-md-2">
                                <label class="col-form-label">Critical</label>
                            </div>
                            <div class="col-md-1"></div>
                             <?php
                                  foreach ($activiltyList as $activilty) { ?>
                            <div class="col-md-2 mb-3">
                                 <input type="text" class="inner form-control activity_title" value="<?=$activilty->activity_ref_id;?>" readonly />
                            </div>

                            <div class="col-md-3 mb-3">
                                 <input type="text" class="inner form-control activity_title" value="<?=$activilty->activity_title;?>" readonly />
                            </div>
                           
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" value="<?=date('d-m-Y', strtotime($activilty->activity_start_date));?>"  readonly/>
                                    <input type="text" class="form-control" value="<?=date('d-m-Y', strtotime($activilty->activity_end_date));?>" readonly />
                                </div>

                            </div>
                            <div class="col-md-2 mb-3">
                                <select class="form-control">
                                    <option value="no" <?=($activilty->activity_critical=="no")? 'selected' : ''?> disabled> No</option>
                                    <option value="yes" <?=($activilty->activity_critical=="yes")? 'selected' : ''?> disabled> Yes</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                        <ul class="list-inline " style="margin-bottom: 20px;">
                                            <li class="list-inline-item">
                                             
                                                 <a href="javascript:void(0);" type="button" onclick="delete_activity('<?=$activilty->project_task_activity_id;?>','<?=$activilty->project_task_id;?>')"><li class="list-inline-item"><i class="fas fa-trash color_red"></i></li></a>
                                            </li>
                                           
                                        </ul>
                                    </div>
                                <?php } ?>

                            <!-- <label class="col-form-label col-lg-2">Activity Name</label>
                            <div class="col-lg-10 ml-md-auto padd-0">
                                <div class="mb-3 row align-items-center">
                                    <div class="col-md-3">
                                        <input type="text" class="inner form-control activity_title" rowcount="1" id="activity_title1" name="activity_title[]" placeholder="Activity Name..."/>

                                        <span id="error_activity_title1" class="text-danger"></span>
                                    </div>

                                    <div class="col-md-8">
                                        <div class=" row">
                                            <label class="col-form-label col-lg-3">Activity Date</label>
                                            <div class="col-lg-9">
                                                <div class="input-daterange input-group" data-provide="datepicker">
                                                    <input type="text" class="form-control" placeholder="Start Date" id="activity_start_date1" name="activity_start_date[]" />
                                                    <input type="text" class="form-control" placeholder="End Date" id="activity_end_date1" name="activity_end_date[]" />
                                                </div>
                                                <span id="error_date1" class="text-danger"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-1 pl-0">
                                        <ul class="list-inline add_delete_activity">
                                            <li class="list-inline-item">
                                                <a href="javascript:void(0)" type="button" class="btn btn-danger"><i class="fas fa-trash"></i></a>
                                            </li>
                                           
                                        </ul>
                                    </div>

                                </div>
                            </div> -->
                        </div>

                    </div>
                </div>
            </div>
        </div>
<?php } ?>
        <div class="row">
            <div class="col-md-12">
                <div class="add_more_activities mb-3 mt-2">
                    <a href="javascript:void(0);" class="btn btn-raised btn-sm filter_btn" id="toggleAddActivities" style="background-color: #0084bf;
    color: #ffffff;    margin-bottom: 0;
    font-size: 11px;
    margin: 0 2px;
    text-transform: capitalize;
    font-weight: 300;
    border-radius: 2px;">Add Activity</a>
                </div>
            </div>
        </div>



    <form class="" id="insert_activity" style="display: none;">
        <div class="">
            <div class="">
                <div class="mb-4">
                    <div class="form-group mb-0 add_multiple_task" id="add_grneral_data">
                        <div class="row " style="display: flex;">
                            <div class="col-md-2 mb-3">
                            <input type="text" class="inner form-control activity_ref_id" id="activity_ref_id1" name="activity_ref_id[]" placeholder="Reference Id"/>
                            <span id="error_activity_ref_id1" class="text-danger"></span>
                            </div>
                            <div class="col-md-3 mb-3">
                                        <input type="text" class="inner form-control activity_title" rowcount="1" id="activity_title1" name="activity_title[]" placeholder="Activity Name"/>
                                        <input type="hidden" name="rowcount[]" value="1">

                                        <span id="error_activity_title1" class="text-danger"></span>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <!-- <label class="col-form-label">Activity Date</label> -->
                                <div class="input-daterange input-group" data-provide="datepicker">
                                    <input type="text" class="form-control" placeholder="Start Date" id="activity_start_date1" name="activity_start_date[]" />
                                    <input type="text" class="form-control" placeholder="End Date" id="activity_end_date1" name="activity_end_date[]" />
                                </div>
                                <span id="error_date1" class="text-danger"></span>
                            </div>
                            <div class="col-md-2 mb-3">
                                <select class="form-control" class="activity_critical" name="activity_critical[]" id="activity_critical1">
                                    <option value="no"> No</option>
                                    <option value="yes"> Yes</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                        <ul class="list-inline add_delete_activity" style="margin-bottom: 20px;">
                                            
                                            <li class="list-inline-item">
                                                <a href="javascript:void(0)" class="btn btn-success add_subTask" id="add_grneral"><i class="fas fa-plus"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                            <!-- <label class="col-form-label col-lg-2">Activity Name</label> -->
                            <!-- <div class="col-lg-10 ml-md-auto padd-0">
                                <div class="mb-3 row align-items-center">
                                    <div class="col-md-3">
                                        <input type="text" class="inner form-control activity_title" rowcount="1" id="activity_title1" name="activity_title[]" placeholder="Activity Name..."/>

                                        <span id="error_activity_title1" class="text-danger"></span>
                                    </div>

                                    <div class="col-md-8">
                                        <div class=" row">
                                            <label class="col-form-label col-lg-3">Activity Date</label>
                                            <div class="col-lg-9">
                                                <div class="input-daterange input-group" data-provide="datepicker">
                                                    <input type="text" class="form-control" placeholder="Start Date" id="activity_start_date1" name="activity_start_date[]" />
                                                    <input type="text" class="form-control" placeholder="End Date" id="activity_end_date1" name="activity_end_date[]" />
                                                </div>
                                                <span id="error_date1" class="text-danger"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-1 pl-0">
                                        <ul class="list-inline add_delete_activity">
                                            
                                            <li class="list-inline-item">
                                                <a href="javascript:void(0)" class="btn btn-success add_subTask" id="add_grneral"><i class="fas fa-plus"></i></a>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div> -->
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-end">
            <div class="col-lg-12 text-center">
                <ul class="list-inline">
                    <li class="list-inline-item">
                        <img id="load_icon" src="<?=base_url('assets/public/loading_icon.gif');?>" class="menu-icon">
                        <a class="btn btn-primary saveActivity">Save</a>
                    </li>   
                </ul>
            </div>
        </div>
    </form>

    <script>
        $(".saveActivity").show();
        $("#load_icon").hide();
    </script>

    <script>
      $(document).ready(function() {
        function addProductSpec (clickBtn, container) {
            var i = 1;
            $('#'+clickBtn).click(function(event) {
                i++;
                var data = '<div class="row row_append ' +clickBtn+'-'+i+'"> <div class="col-lg-12 ml-md-auto padd-0"> <div class=" row align-items-center appendRow"><div class="col-md-3 mb-3"><input type="text" class="inner form-control activity_ref_id" id="activity_ref_id'+i+'" name="activity_ref_id[]" placeholder="Refrence id"/><span id="error_activity_ref_id'+i+'" class="text-danger"></span></div> <div class="col-md-3 mb-3"> <input type="text" class="inner form-control activity_title" rowcount="'+i+'" id="activity_title'+i+'" name="activity_title[]" placeholder="Activity Name"/> <input type="hidden" name="rowcount[]" value="'+i+'"><span id="error_activity_title'+i+'" class="text-danger"></span> </div> <div class="col-lg-4 mb-3"> <div class="input-daterange input-group" data-provide="datepicker"> <input type="text" class="form-control" placeholder="Start Date" id="activity_start_date'+i+'" name="activity_start_date[]" /> <input type="text" class="form-control" placeholder="End Date" id="activity_end_date'+i+'" name="activity_end_date[]" /> </div> <span id="error_date'+i+'" class="text-danger"></span> </div> <div class="col-md-2 mb-3"> <select class="form-control" class="activity_critical" id="activity_critical'+i+'" name="activity_critical[]"> <option value="no"> No</option> <option value="yes"> Yes</option> </select> </div><div class="col-md-1"><ul class="list-inline add_delete_activity" style="margin-bottom: 20px;"><li class="list-inline-item"><a href="javascript:void(0)" class="btn btn-danger delete_subTask btn-block btn_del_sm btn-delete" id="'+clickBtn+'-'+i+'"><i class="fas fa-trash"></i></a></li></ul></div> </div> </div> </div>';
                $('#'+container).append(data);
            }); 
        }
        $('body').on('click', '.btn-delete', function() {
            var btnId = $(this).attr('id');
            $("." +btnId+"").remove();
        }); 

        addProductSpec('add_grneral','add_grneral_data');

    });
</script>

<script>
    $('#toggleAddActivities').click(function(event) {
                    $('#insert_activity').slideToggle();                


                });

    $.fn.toggleHTML = function(a, b) {
    this.html(function(_, html){
        return html === a  ? b : a;
    })
}

$('#toggleAddActivities').click(function(){
    $('#toggleAddActivities').toggleHTML('Add Activity','Remove Activity');
})
</script>