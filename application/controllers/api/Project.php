<?php
defined('BASEPATH') or exit('No direct script access allowed');

require(APPPATH . '/libraries/REST_Controller.php');


class Project extends REST_Controller
{

    private $__queryStatus = FALSE;



    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('CustomMdl');
        $this->load->model('CommonMdl');
        //$this->load->model(array('api/LoginModal'));
    } //end constructor

    public function index()
    {
        show_404();
    } //end index function



    public function projectList_post()
    {
        $resp = array('status' => 0, 'message' => 'Something went wrong please try again', 'result' => (object) array());
        $userId = $this->input->post('userId');
        $limitPost = $this->input->post('limit');
        $pagePost  = $this->input->post('page');

        if (!empty($limitPost)) {
            $limit  = (int) $limitPost;
            $page   = !empty($pagePost) ? (int) $pagePost : 1;
            $offset = ($page - 1) * $limit;
        } else {
            // Agar limit nahi bheji toh saara data nikalne ke liye null set karein
            $limit  = null;
            $offset = null;
            $page   = 1; 
        }
        // -----------------------------


       $filters = array(
            'likes'  => array(),
            'wheres' => array()
        );
        $project_title  = $this->input->post('project_title '); // Maan lijiye user 'Bridge' search kar raha hai

        if (!empty($project_title)) {
            // Hum bata rahe hain ki 'project_title' column mein search karna hai
            $filters['likes']['tbl_project.project_title'] = $project_title ;
        }

        if (!empty($this->input->post('status'))) {
            $filters['wheres']['tbl_project.project_status'] = $this->input->post('status');
        }

        $totalCount = $this->CommonMdl->getUsersProjectCount($userId,'','','','','',$filters);

        $ProjectList =  $this->CommonMdl->getUsersProject($userId,'','','',$limit, $offset,$filters);
       
        $data['ProjectList'] = array();
        if (!empty($ProjectList)) {
            foreach ($ProjectList as $projectVal) {
                $conArray = array('department_id' => array($projectVal->project_department_id));
                $getProgressDetails = projectPhysicalProgressNew($projectVal->project_id, $conArray);
                $projectPhoto =  get_last_photo_task_activity_info($projectVal->project_id);
                if (!empty($getProgressDetails)) {
                    $projectVal->project_start_date = $getProgressDetails[0]['project_start_date'];
                    $projectVal->project_completion_date = $getProgressDetails[0]['project_completion_date'];
                } else {
                    $projectVal->project_start_date = '';
                    $projectVal->project_completion_date = '';
                }

                $projectVal->actualProgress   = isset($getProgressDetails[0]['actualProgress']) ? $getProgressDetails[0]['actualProgress'] : 0.00;
                $projectVal->expectedProgress = isset($getProgressDetails[0]['requiredPercentage']) ? $getProgressDetails[0]['requiredPercentage'] : 0.00;

                $projectVal->last_photo_updated_date = isset($projectPhoto['last_date']) ? $projectPhoto['last_date'] : '';
                $projectVal->total_photo_count = isset($projectPhoto['total_photos']) ? $projectPhoto['total_photos'] : '';
                $data['ProjectList'][] = $projectVal;
            }
        }
        // $data['total_records'] = $totalCount;
        // $data['current_page'] = (int)$page;
        // $data['total_pages'] = ceil($totalCount / $limit);

        $data['total_records'] = (int)$totalCount;
        $data['current_page'] = (int)$page;

        // 2. Division by Zero se bachne ke liye logic
        if ($limit && $limit > 0) {
            $data['total_pages'] = ceil($totalCount / $limit);
        } else {
            // Agar limit null hai (yani saara data ek hi page par hai)
            $data['total_pages'] = 1;
        }

        if (!empty($data['ProjectList'])) {
            $resp = array('status' => 1, 'message' => 'Success ', 'result' => (object) $data);
        }

        $this->response($resp, 200);
    }

    public function ProjectTaskList_post()
    {
        // 1. Initialize the default response
        $resp = array('status' => 0, 'message' => 'Something went wrong, please try again', 'result' => (object) array());
        $this->load->model('CustomMdl');

        // 2. Get Input Data from POST request
        $project_id       = $this->input->post('project_id');
        $project_stage_id = $this->input->post('project_stage_id');
        $project_track_id = $this->input->post('project_track_id');

        // 3. Basic Validation
        if (empty($project_id) || empty($project_stage_id)) {
            $resp['message'] = 'Project ID and Stage ID are required';
            return $this->response($resp, 200);
        }

        $inputArr = array(
            'project_id'       => $project_id,
            'project_stage_id' => $project_stage_id,
            'project_track_id' => $project_track_id
        );

        // 4. Fetch Data from Models
        $taskList      = $this->CustomMdl->getTaskWithSubDataByProjectIdNew($inputArr);
        $linkedProList = $this->CommonMdl->getDependenciesDetailByProId($project_id);



        // 5. Update taskList with progress snapshots
        // Humne yaha &$taskVal (reference) use kiya hai taaki $taskList array update ho sake
        if (!empty($taskList)) {
            foreach ($taskList as $key => &$taskVal) {
                // 1. Progress Snapshot lein
                $takListWithProgress = taskSnapshot($taskVal);

                $actual   = number_format($takListWithProgress['totalWeightageActivityProgress'] ?? 0, 2, '.', '');
                $required = number_format($takListWithProgress['totalWeightageActivityProgressRequired'] ?? 0, 2, '.', '');

                // 2. Agar task object hai, toh use rebuild karein sequence set karne ke liye
                if (is_object($taskVal)) {
                    $tempArray = (array) $taskVal; // Object ko array mein badlein
                    $newOrder  = array();

                    foreach ($tempArray as $k => $v) {
                        // Pehle purana data copy karein
                        $newOrder[$k] = $v;

                        // 3. Jaise hi agency_name mile, uske turant baad progress fields add karein
                        if ($k === 'agency_name') {
                            $newOrder['planactulaprogress']           = $actual;
                            $newOrder['planactulaprogressStartDate']  = date('Y-m-d');
                            $newOrder['planRequiredprogress']         = $required;
                            $newOrder['planRequiredprogressEndDate']  = date('Y-m-d', strtotime('-5 days'));
                        }
                    }

                    // 4. Task ko wapas object mein convert karke save karein
                    $taskVal = (object) $newOrder;
                }
            }
            unset($taskVal); // Reference break karein
        }


        // 6. Prepare the Result Data
        $data = array();
        $data['taskList']      = !empty($taskList) ? $taskList : array();
        $data['linkedProList'] = !empty($linkedProList) ? $linkedProList : array();

        // 7. Set Response
        if (!empty($data['taskList'])) {
            $resp = array(
                'status'  => 1,
                'message' => 'Success',
                'result'  => (object) $data
            );
        } else {
            $resp = array(
                'status'  => 0,
                'message' => 'No tasks found for this selection',
                'result'  => (object) $data
            );
        }

        // 8. Send the JSON response
        $this->response($resp, 200);
    }





    public function ProjectTaskActivityList_post()
    {
        // 1. Initialize the default response
        $resp = array('status'  => 0, 'message' => 'Something went wrong, please try again', 'result' => (object) array());

        // 2. Get Input Data from POST request
        $task_id = $this->input->post('task_id');

        // 3. Basic Validation: Check if task_id is provided
        if (empty($task_id)) {
            $resp['message'] = 'Task ID is required';
            return $this->response($resp, 200);
        }

        // 4. Fetch Activity List from CommonMdl
        $activityList = $this->CommonMdl->getResult(
            'tbl_project_task_activity',
            '*',
            array('project_task_id' => $task_id, 'activity_delete_status' => 'no'),
            array('col_name' => 'sortOrder', 'order' => 'asc')
        );


        $data = array();
        $data['activityList'] = !empty($activityList) ? $activityList : array();

        if (!empty($activityList)) {
            $resp = array('status'  => 1,   'message' => 'Success', 'result'  => (object) $data);
        } else {
            $resp = array('status'  => 0, 'message' => 'No activities found for this task',  'result'  => (object) $data);
        }

        return $this->response($resp, 200);
    }



    public function getEditActivityDetails_post()
    {
        // Default response structure
        $resp = array(
            'status' => 0,
            'message' => 'Something went wrong',
            'result' => new stdClass()
        );

        // 1. Input lena aur decrypt karna
        $activity_id_enc = $this->input->post('activity_id');
        if (empty($activity_id_enc)) {
            $resp['message'] = 'Activity ID is required';
            return $this->response($resp, 400);
        }

        $project_task_activity_id = $activity_id_enc;

        // 2. Activity Details nikalna
        $activityDetails = $this->CommonMdl->getRow('tbl_project_task_activity', '*', array('project_task_activity_id' => $project_task_activity_id));

        if (!$activityDetails) {
            $resp['message'] = 'Activity details not found';
            return $this->response($resp, 404);
        }

        $imgBaseUrl = base_url('uploads/activity_images/');
        if ($activityDetails) {
            // --- Full Path Logic for Images (1 to 5) ---
            for ($i = 1; $i <= 5; $i++) {
                $imgKey = "activity_image" . $i;
                if (!empty($activityDetails->$imgKey)) {
                    $activityDetails->$imgKey = $imgBaseUrl . $activityDetails->$imgKey;
                } else {
                    $activityDetails->$imgKey = "";
                }
            }

            // --- Full Path Logic for Videos (1 to 2) ---
            $imgBaseUrl = base_url('uploads/activity_videos/');
            for ($v = 1; $v <= 2; $v++) {
                $vidKey = "activity_video" . $v;
                if (!empty($activityDetails->$vidKey)) {
                    $activityDetails->$vidKey = $imgBaseUrl . $activityDetails->$vidKey;
                } else {
                    $activityDetails->$vidKey = null;
                }
            }
        }

        // 3. Project aur Budget calculation
        $project = $this->CommonMdl->getRow('tbl_project', 'project_title, project_budget_cost', array('project_id' => $activityDetails->project_id));
        $project_id = $activityDetails->project_id;

        // Baaki activities ka cost calculation
        $proFundData = $this->CommonMdl->rawQuery("SELECT SUM(cost_allocated) as total_cost_allocated, SUM(expenditure_incurred) as total_expenditure_incurred FROM tbl_project_task_activity where activity_delete_status='no' AND project_id=$project_id AND project_task_activity_id !=$project_task_activity_id");

        $allowCostAllocated = 0;
        if (!empty($proFundData)) {
            $total_cost_allocated = $proFundData[0]['total_cost_allocated'];
            if ($project && $project->project_budget_cost) {
                $allowCostAllocated = ($project->project_budget_cost - $total_cost_allocated);
            }
        }

        $activityDetails->project_name = $project ? $project->project_title : '';
        $activityDetails->allowCostAllocated = $allowCostAllocated;

        // 4. Track Details
        if (!empty($activityDetails->project_track_id)) {
            $track = $this->CommonMdl->getRow('tbl_project_track', 'project_track_title', array('project_track_id' => $activityDetails->project_track_id));
            $activityDetails->track_name = $track ? $track->project_track_title : 'No';
        } else {
            $activityDetails->track_name = 'No';
        }

        // 5. Task details aur Label (Task vs Subtask)
        $task = $this->CommonMdl->getRow('tbl_project_task', '*', array('project_task_id' => $activityDetails->project_task_id));
        if ($task) {
            $activityDetails->task_label = ($task->project_task_parent_id == 0) ? 'Task Name' : 'Subtask Name';
            $activityDetails->task_name = $task->task_title;
        }

        // 6. History
        $activityProgressHistory = $this->CommonMdl->getActivityObservationHistory($project_task_activity_id);

        // Define your base URL for documents
        $ActivityObservationBaseUrl = base_url('uploads/observation_document/');

        if (!empty($activityProgressHistory)) {
            foreach ($activityProgressHistory as $key => $row) {
                // Handle Remark Document URL
                if (!empty($row->remark_document)) {
                    $activityProgressHistory[$key]->remark_document = $ActivityObservationBaseUrl . $row->remark_document;
                } else {
                    $activityProgressHistory[$key]->remark_document = "";
                }
            }
        }

        // 7. Final Response construct karna
        $data['activityDetails'] = $activityDetails;
        $data['activityProgressHistory'] = $activityProgressHistory;

        $resp = array(
            'status' => 1,
            'message' => 'Success',
            'result' => $data
        );

        $this->response($resp, 200);
    }


    public function updateActivity_post()
    {

        $resp = array('status' => 0, 'message' => 'Something went wrong', 'result' => new stdClass());
        // 1. Mandatory Parameters Validation
        $activity_id = $this->input->post('project_task_activity_id');
        $userId = $this->input->post('userId'); // API mein session ki jagah userId parameter se lenge

        if (empty($activity_id) || empty($userId)) {
            $resp['message'] = 'Activity ID and User ID are required';
            return $this->response($resp, 400);
        }

        // Existing activity check
        $activity_exist_data = $this->CommonMdl->getRow('tbl_project_task_activity', '*', array('project_task_activity_id' => $activity_id));
        if (!$activity_exist_data) {
            $resp['message'] = 'Invalid Activity ID';
            return $this->response($resp, 404);
        }

        // 2. File Uploading (Images 1-5)
        $imageFields = ['activity_image1', 'activity_image2', 'activity_image3', 'activity_image4', 'activity_image5'];
        $uploadedImages = [];

        // foreach ($imageFields as $field) {
        //     if (isset($_FILES[$field]) && !empty($_FILES[$field]['name'])) {
        //         $this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
        //         if ($this->upload->do_upload($field)) {
        //             $uploadData = $this->upload->data();
        //             $uploadedImages[$field] = $uploadData['file_name'];

        //             // --- WebP Conversion Logic ---
        //             $sourcePath = $uploadData['full_path'];
        //             $webpPath = $uploadData['file_path'] . $uploadData['raw_name'] . '.webp';
        //             $fileExt = strtolower($uploadData['file_ext']);

        //             $img = null;
        //             if ($fileExt == '.jpg' || $fileExt == '.jpeg') $img = @imagecreatefromjpeg($sourcePath);
        //             elseif ($fileExt == '.png') $img = @imagecreatefrompng($sourcePath);

        //             if ($img && function_exists('imagewebp')) {
        //                 @imagewebp($img, $webpPath, 50);
        //                 imagedestroy($img);
        //             }

        //         }
        //     }
        // }
        // // Remark Document Upload
        // $remark_doc_name = '';
        // if (isset($_FILES['remark_document']) && !empty($_FILES['remark_document']['name'])) {
        //     $this->upload->initialize(set_upload_options(OBSERVATION_DOCUMENT));
        //     if ($this->upload->do_upload('remark_document')) {
        //         $remarkUpload = $this->upload->data();
        //         $remark_doc_name = $remarkUpload['file_name'];
        //     }
        // }
        // 3. Activity Completion Date Logic
        $progress = trim($this->input->post('activity_progress'));


        $activity_completed_on = '';
        $activity_completed_on = $activity_exist_data->activity_completed_on;

        if ($this->input->post('activity_completed_on') && $progress == 100 && $this->input->post('activity_completed_on') != '' && !empty($this->input->post('activity_completed_on'))) {
            $activity_completed_on = date('Y-m-d', strtotime($this->input->post('activity_completed_on')));
        }





        // 4. Prepare Update Data
        $activity_data = array(
            'activity_title'        => trim($this->input->post('activity_title')),
            'activity_ref_id'       => trim($this->input->post('activity_ref_id')),
            'activity_start_date'   => date('Y-m-d', strtotime($this->input->post('activity_start_date'))),
            'activity_end_date'     => date('Y-m-d', strtotime($this->input->post('activity_end_date'))),
            'activity_critical'     => trim($this->input->post('activity_critical')),
            'activity_progress'     => $progress,
            'expenditure_incurred'  => trim($this->input->post('expenditure_incurred')),
            'cost_allocated'        => trim($this->input->post('cost_allocated')),
            'activity_completed_on' => $activity_completed_on,
            'unit_of_measurement'   => trim($this->input->post('unit_of_measurement')),
            'actual_start_date'     => date('Y-m-d', strtotime($this->input->post('actual_start_date'))),
            'target_value'          => trim($this->input->post('target_value')),
            'updated_on'            => date("Y-m-d H:i:s"),
            'updated_by'            => $userId
        );

        // Dynamic Image update (Update only if new image uploaded)
        // foreach ($imageFields as $field) {
        //     if (isset($uploadedImages[$field])) {
        //         $activity_data[$field] = $uploadedImages[$field];
        //     }
        // }

        // if (isset($_FILES['activity_video1'])) {
        //     $activity_video1 = array();
        //     $this->upload->initialize(set_upload_options(ACTIVITY_VIDEO));
        //     if ($this->upload->do_upload('activity_video1')) {
        //         $activity_video1 = $this->upload->data();
        //         $activity_data['activity_video1'] = $activity_video1['file_name'];
        //     }
        // }
        // if (isset($_FILES['activity_video2'])) {
        //     $activity_video2 = array();
        //     $this->upload->initialize(set_upload_options(ACTIVITY_VIDEO));
        //     if ($this->upload->do_upload('activity_video2')) {
        //         $activity_video2 = $this->upload->data();
        //         $activity_data['activity_video2'] = $activity_video2['file_name'];
        //     }
        // }
        if($this->input->post('activity_image1') && !empty($this->input->post('activity_image1'))){
             $activity_data['activity_image1'] = trim($this->input->post('activity_image1'));
        }
        if($this->input->post('activity_image2') && !empty($this->input->post('activity_image2'))){
             $activity_data['activity_image2'] = trim($this->input->post('activity_image2'));
        }
         if($this->input->post('activity_image3') && !empty($this->input->post('activity_image3'))){
             $activity_data['activity_image3'] = trim($this->input->post('activity_image3'));
        }

        if($this->input->post('activity_image4') && !empty($this->input->post('activity_image4'))){
             $activity_data['activity_image4'] = trim($this->input->post('activity_image4'));
        }

        if($this->input->post('activity_image5') && !empty($this->input->post('activity_image5'))){
             $activity_data['activity_image5'] = trim($this->input->post('activity_image5'));
        }

        if($this->input->post('activity_video1') && !empty($this->input->post('activity_video1'))){
             $activity_data['activity_video1'] = trim($this->input->post('activity_video1'));
        }

        if($this->input->post('activity_video2') && !empty($this->input->post('activity_video2'))){
             $activity_data['activity_video2'] = trim($this->input->post('activity_video2'));
        }


        // 5. Database Transactions (Update)
        $response = $this->CommonMdl->updateData($activity_data, array('project_task_activity_id' => $activity_id), 'tbl_project_task_activity');

        if ($response) {
            // A. Insert Image Logs
            $img_log_batch = [];
            foreach ($uploadedImages as $key => $fileName) {
                $img_log_batch[] = [
                    'project_id'               => $activity_exist_data->project_id,
                    'project_task_activity_id' => $activity_id,
                    'image'                    => $fileName,
                    'image_no'                 => substr($key, -1),
                    'created_on'               => date("Y-m-d H:i:s"),
                    'created_by'               => $userId
                ];
            }
            if (!empty($img_log_batch)) $this->CommonMdl->insertinbatch($img_log_batch, 'tbl_task_activity_image_log');

            // B. Insert Remark / Observation History
            $remark_msg = $this->input->post('remark_message');
            $remark_document = $this->input->post('remark_document');

            $remark_document_clean = !empty($remark_document) ? $remark_document : '';

            if (!empty($remark_msg) || !empty($remark_doc_name)) {
                $remark_data = array(
                    'project_task_activity_id' => $activity_id,
                    'remark_message'           => trim($remark_msg),
                    'message'                  => 'Updated via API', // Isse aap dynamic message logic mein wrap kar sakte hain
                    'remark_document'          => $remark_document_clean,
                    'created_on'               => date("Y-m-d H:i:s"),
                    'updated_by'               => $userId,
                );
                $this->CommonMdl->insertRow($remark_data, 'tbl_observation_history');
            }

            // C. Hierarchy Update (Upward sync)
            if (function_exists('getActivityUpWardHierarchy')) {
                getActivityUpWardHierarchy($activity_id);
            }

            $resp['status'] = 1;
            $resp['message'] = 'Activity has been updated successfully.';
        }

        $this->response($resp, 200);
    }


    public function uploadActivityDocument_post()
    {
        $resp = array('status' => 0, 'message' => 'Something went wrong', 'result' => new stdClass());

        if (empty(trim($this->input->post('file_type')))) {
            $resp['message'] = 'Pass Valid file type';
            return $this->response($resp, 400);
        }

        $data = [];

        $imageFields = ['activity_image1', 'activity_image2', 'activity_image3', 'activity_image4', 'activity_image5'];
        $uploadedImages = [];

         $ActivityimgBaseUrl = base_url('uploads/activity_images/');
         $ActivityObservationBaseUrl = base_url('uploads/observation_document/');
         $videoBaseUrl = base_url('uploads/activity_videos/');
        

        if ($this->input->post('file_type')  && in_array($this->input->post('file_type'), $imageFields)) {
            foreach ($imageFields as $field) {
                // Check if the current field in the loop has a file selected
                if (isset($field) && $field == $this->input->post('file_type')) {
                    
                    $this->upload->initialize(set_upload_options(ACTIVITY_IMAGE));
                                              
                    if ($this->upload->do_upload('file_name')) {
                        $uploadData = $this->upload->data();
                        $data['file_name'] = $uploadData['file_name'];
                        $data['file_type'] = $this->input->post('file_type');
                        $data['file_full_path'] =  $ActivityimgBaseUrl.$uploadData['file_name'];

                        // --- WebP Conversion Logic ---
                        $sourcePath = $uploadData['full_path'];
                        $webpPath = $uploadData['file_path'] . $uploadData['raw_name'] . '.webp';
                        $fileExt = strtolower($uploadData['file_ext']);

                        $img = null;
                        if ($fileExt == '.jpg' || $fileExt == '.jpeg') {
                            $img = @imagecreatefromjpeg($sourcePath);
                        } elseif ($fileExt == '.png') {
                            $img = @imagecreatefrompng($sourcePath);
                        }

                        if ($img && function_exists('imagewebp')) {
                            @imagewebp($img, $webpPath, 50);
                            imagedestroy($img);
                        }

                         
                       
                    }

                }
            }
        } else if ($this->input->post('file_type') && $this->input->post('file_type') == 'remark_document') {
            if (isset($_FILES['file_name']) && !empty($_FILES['file_name']['name'])) {
                $this->upload->initialize(set_upload_options(OBSERVATION_DOCUMENT));
                if ($this->upload->do_upload('file_name')) {
                    $remarkUpload = $this->upload->data();
                    $data['file_name'] = $remarkUpload['file_name'];
                    $data['file_type'] = $this->input->post('file_type');
                    $data['file_full_path'] =  $ActivityObservationBaseUrl.$remarkUpload['file_name'];
                }
            }
        } else if ($this->input->post('file_type') && $this->input->post('file_type') == 'activity_video1') {

            if (isset($_FILES['file_name'])) {
                $file_name = array();
                $this->upload->initialize(set_upload_options(ACTIVITY_VIDEO));
                if ($this->upload->do_upload('file_name')) {
                    $file_name = $this->upload->data();
                    $data['file_name'] = $file_name['file_name'];
                    $data['file_type'] = $this->input->post('file_type');
                    $data['file_full_path'] =  $videoBaseUrl.$file_name['file_name'];
                }
            }
        } else if ($this->input->post('file_type') && $this->input->post('file_type') == 'activity_video2') {
            if (isset($_FILES['file_name'])) {
                $file_name = array();
                $this->upload->initialize(set_upload_options(ACTIVITY_VIDEO));
                if ($this->upload->do_upload('file_name')) {
                    $file_name = $this->upload->data();
                    $data['file_name'] = $file_name['file_name'];
                    $data['file_type'] = $this->input->post('file_type');
                    $data['file_full_path'] =  $videoBaseUrl.$file_name['file_name'];
                }
            }
        }
        if(!empty($data)){
            $resp = array('status' => 1, 'message' => 'File Uploded Successfully ', 'result' => (object)$data);

        }else{
            $resp = array('status' => 0, 'message' => 'Something went wrong', 'result' => new stdClass());

        }
        $this->response($resp, 200);
    }





    public function deleteActivityImage_post()
    {
        //print_r($_POST);die;
        $resp = array('status' => 0, 'message' => 'Something went wrong', 'result' => new stdClass());
        // 1. Collect inputs (ensure these are sent via POST)
        $project_task_activity_id = $this->input->post('project_task_activity_id');
        $file_column_name = $this->input->post('file_column_name'); // e.g., 'image1'

        // Safety check for required fields
        if (empty($project_task_activity_id) || empty($file_column_name)) {
            $resp['message'] = 'Missing required parameters';
            return $this->response($resp, 400);
        }

        // 2. Prepare update for the activity table (nulling out the specific image column)
        $updateData = array(
            $file_column_name  => '',
            'updated_on' => date("Y-m-d H:i:s"),
            'updated_by' => $this->input->post('userId') // In APIs, use posted user_id instead of session
        );

        // 3. Construct message for history (Plain text is better for Mobile Apps)
        $message = "Deleted image: " . $file_column_name;

        $remark_data = array(
            'project_task_activity_id' => $project_task_activity_id,
            'remark_message' => '',
            'message' => $message,
            'created_on' => date("Y-m-d H:i:s"),
            'updated_by' => $this->input->post('userId'),
        );

        // 4. Database Operations
        // a. Insert History
        $this->CommonMdl->insertRow($remark_data, 'tbl_observation_history');

        // b. Update the main table (clears the image field)
        $res = $this->CommonMdl->updateData($updateData, array('project_task_activity_id' => $project_task_activity_id), 'tbl_project_task_activity');



        // 5. API Response
        if ($res) {
            $resp = ['status' => 1, 'message' => 'Image deleted successfully'];
        } else {
            $resp = ['status' => 0, 'message' => 'Failed to update record'];
        }

        return $this->response($resp, 200);
    }
}//end class User