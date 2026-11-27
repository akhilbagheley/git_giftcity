<ul class="list-group">
  <div class="headrow alert bg-gradient-light" data-toggle="collapse">
    <div class="row " style="display: initial;"> 
      <div class="col-md-1 text-left task-title float-left" style="padding-left: 0">
        <strong>Sr. No.</strong>
      </div>
      <div class="col-md-4 item-align-center float-left task-title" style="padding-left: 0">
        <strong>Task name</strong>
      </div>

      <div class="col-md-1 fix-width pull-right float-right text-center">
        <strong>Action</strong>

      </div>
      
      <div class="col-md-3 fix-width pull-right float-right text-center item-align-center">
        <strong>End date</strong>
      </div>
      <div class="col-md-3 fix-width pull-right float-right text-center item-align-center">
        <strong>Start date</strong> 
      </div>
      <div class="col-md-1 fix-width pull-right float-right text-center">
        <strong>Agency</strong>
      </div>
      
    </div>
  </div>


  <?php $i=0; if(isset($taskList) && !empty($taskList)){ 
    foreach ($taskList as $tasks) { $i++; ?>  

      <li class="d-block task-dynamic-<?=$tasks->project_task_id ?>"> 
        <div class="card alert bg-gradient-light" <?php if(isset($tasks->sub_task) && !empty($tasks->sub_task)){ echo 'data-toggle="collapse"'; } ?> >
          <div class="row" style="display: initial;"> 
            <div class="col-md-1 item-align-center float-left"><strong class="sno"><?=$i?></strong></div>
            <div class="col-md-4 task-title float-left">
              <strong><?=$tasks->task_title;?></strong>
            </div>

            <div class="col-md-1 fix-width pull-right">



              <a href="javascript:void(0)" class="text-success" data-toggle="modal" data-target="#add_task_model" data-backdrop="static" data-keyboard="false" onclick="addTaskPopup('<?=$tasks->project_task_id;?>', '<?=$i;?>')" title="Edit Task Structure" ><i class="fas fa-plus"></i></a>



			<?php if(userPermission('edit_task')){ ?>
              <a href="<?=base_url('taskactivity/edittaskview/'.encrypt($tasks->project_task_id))?>" class="text-success" title="Update Task Details"><i class="fas fa-edit "></i></a>
			<?php }  
			if(userPermission('delete_task')){ ?>
			  <a class="text-danger" onclick="deleteTask('<?=$tasks->project_task_id;?>')" title="Delete Task"><i class="fas fa-trash "></i></a>
			<?php } ?>
			 <?php
			if(!empty($linkedProList)){ ?>
			  <a  href="javascript:void(0)" data-toggle="modal" data-target="#dependencies" data-backdrop="static" data-keyboard="false" onclick="showDependencies('<?=$tasks->project_task_id;?>')" class="text-primary"><i class="fa fa-code-branch" title="Dependencies"></i></a>  
			<?php } ?>
		   </div>
          
            <div class="col-md-2 fix-width pull-right"><?=date('d-m-Y', strtotime($tasks->task_end_date));?></div>
            
              <div class="col-md-3 fix-width pull-right"><?=date('d-m-Y', strtotime($tasks->task_start_date));?></div>
              <div class="col-md-1 fix-width pull-right"><?=getAgencyNameByUserId($tasks->created_by);?></div>
          </div>
        </div>


        <?php if(isset($tasks->sub_task) && !empty($tasks->sub_task)){  

          print_subtasks($tasks->sub_task);

        } ?>

        <?php echo '</li>'; } }else{ ?>
          <div class="card alert bg-gradient-light">
            <div class="row">
              <div class="col-lg-12 text-center"><?='No Tasks Available'?></div>

            </div>
          </div>
        <?php }

        ?>

      </ul>



   

         <?php
        // Recursion function
       function print_subtasks($arr){  
        echo '<ul class="collapse in list-group">';
		$j=0;
        foreach ($arr as $key => $value) { $j++;
          ?>
          <li class="list-group-item d-block list-group-item-primary task-dynamic-<?=$value->project_task_id ?>">  <div class="card alert" <?php if(isset($value->sub_task) && !empty($value->sub_task)){ echo 'data-toggle="collapse"'; } ?>>
            <div class="row" style="display: initial;"> 
              <div class="offset-md-1 col-md-4 task-title float-left">
                <strong><?=$value->task_title;?></strong>
              </div>

              <div class="col-md-1 fix-width pull-right ml-auto">

                <a href="javascript:void(0)" class="text-success" data-toggle="modal" data-target="#add_task_model" data-backdrop="static" data-keyboard="false" onclick="addTaskPopup('<?=$value->project_task_id;?>', '<?=$j;?>')" title="Edit Task Structure"><i class="fas fa-plus "></i></a>

			<?php if(userPermission('edit_task')){ ?>
                <a href="<?=base_url('taskactivity/edittaskview/'.encrypt($value->project_task_id))?>" class="text-success" title="Update Task Details"><i class="fas fa-edit "></i></a>
            <?php }  
			if(userPermission('delete_task')){ ?>
				<a class="text-danger" onclick="deleteTask('<?=$value->project_task_id;?>')" title="Delete Task"><i class="fas fa-trash "></i></a>
            <?php } ?>
			  </div>
             
              <div class="col-md-3 fix-width pull-right ml-auto"><?=date('d-m-Y', strtotime($value->task_end_date));?></div>
              
               <div class="col-md-3 fix-width pull-right ml-auto"><?=date('d-m-Y', strtotime($value->task_start_date));?></div>
              <div class="col-md-1 fix-width pull-right"><?=getAgencyNameByUserId($value->created_by);?></div>
            </div>
          </div> 
          <?php if(isset($value->sub_task) && !empty($value->sub_task)){ 
            print_subtasks($value->sub_task); 
          } 
          ?>

        </li>

        <?php  
      }

      echo '</ul>';
    }  ?>


