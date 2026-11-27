<?php
defined('BASEPATH') or exit('No direct script access allowed');
error_reporting(1);

class Bulkupload extends CI_Controller
{
    public $excelLevel;
    public function __construct()
    {
        parent::__construct();
        if (!$this
            ->session
            ->userdata('cv_user_id'))
        {
            redirect('login');
        }
        $this->excelLevel = 7;
    }
    public function index()
    {
        $data['projects'] = $this
            ->CommonMdl
            ->getResult('tbl_project', $clms = '*', array(
            'project_type' => 'cv',
            'project_status' => '1'
        ));
        $data['stages'] = $this
            ->CommonMdl
            ->getResult('tbl_project_stage', $clms = '*', array(
            'stage_status' => '1'
        ));
        $this
            ->load
            ->view('BulkTaskUpload', $data);
    }

    public function product_bulk_upload()
    {
        $this
            ->load
            ->library('Excel');
        $projectId = $this
            ->input
            ->post('project');
        $stageId = $this
            ->input
            ->post('stage');
        $this->excelLevel = ($this
            ->input
            ->post('hierarchy')) ? $this
            ->input
            ->post('hierarchy') : $this->excelLevel;
        if (isset($_FILES["excelUpload"]["name"]))
        {
            $path = $_FILES["excelUpload"]["tmp_name"];
            $object = PHPExcel_IOFactory::load($path);
            $isvalid = 1;
            $isInvalidMsg = "";

            $finalData = [];
            $trackId = '';
            $prevLevel = 0;
            foreach ($object->getWorksheetIterator() as $worksheet)
            {
                $highestRow = $worksheet->getHighestRow();
                $highestColumn = $worksheet->getHighestColumn();
                $activityCount = 0;
                $taskCount = 0;
                for ($row = 2;$row <= $highestRow;$row++)
                {
                    $data['projectId'] = $projectId;
                    $data['stageId'] = $stageId;
                    $data['type'] = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                    $trackColIndex = 2;
                    $levelLimit = $trackColIndex + $this->excelLevel;
                    $startDayCol = $levelLimit + 1;
                    $endDateDayCol = $startDayCol + 1;
                    $activityCol = $endDateDayCol + 1;
                    $activityIDcol = $activityCol + 1;
                    //$l[1]=$l[2]=$l[3]=$l[4]=$l[5]=$l[6] = "";
                    $l = [];
                    $data['currentTask'] = '';
                    $i = 1;
                    for ($col = ($trackColIndex + 1);$col <= $levelLimit;$col++)
                    {
                        $l[$i] = $worksheet->getCellByColumnAndRow($col, $row)->getValue();
                        if (trim($l[$i]) != "")
                        {
                            $data['currentTask'] = trim($l[$i]);
                            $data['level'] = $i;
                        }
                        $i++;
                    }

                    $data['start_date'] = $worksheet->getCellByColumnAndRow($startDayCol, $row)->getValue();
                    $data['start_date'] = trim(date('Y-m-d', strtotime(PHPExcel_Style_NumberFormat::toFormattedString($data['start_date'], 'YYYY-MM-DD'))));

                    $data['end_date'] = $worksheet->getCellByColumnAndRow($endDateDayCol, $row)->getValue();
                    $data['end_date'] = trim(date('Y-m-d', strtotime(PHPExcel_Style_NumberFormat::toFormattedString($data['end_date'], 'YYYY-MM-DD'))));
                    $data['activity_id'] = trim($worksheet->getCellByColumnAndRow($activityCol, $row)->getValue());
                    $data['activity'] = trim($worksheet->getCellByColumnAndRow($activityIDcol, $row)->getValue());
                    // $taskCount = (!$activityCount) ? ($row -  ($activityCount + 1)) : ($row -  ($activityCount + 2));
                    $data['type'] = trim($data['type']);
                    if ($data['type'] == 'TASK')
                    {
                        if (!$activityCount)
                        {
                            $data['parentId'] = $finalData[$row - 1]['id'];
                        }
                        else
                        {
                            if ($prevLevel != $data['level'])
                            {
                                for ($level = 1;$level <= count($finalData);$level++)
                                {
                                    $pre = $finalData[$row - $level]['level'];
                                    if ($pre == $data['level'] && $data['type'] == 'TASK')
                                    {
                                        $data['parentId'] = $finalData[$row - ($level) ]['parentId'];
                                        break;
                                    }
                                }
                            }
                            else
                            {
                                $data['parentId'] = $finalData[$row - ($activityCount + 1) ]['parentId'];
                            }
                        }
                        $activityCount = 0;
                    }
                    else
                    {
                        $activityCount = $activityCount + 1;
                    }

                    $data['id'] = $row;
                    $data['activityCount'] = $activityCount;
                    $parentIdIndex = ($activityCount) ? $row - $activityCount : ($row - 1);
                    $parentIdIndexTask = $taskCount;
                    if (trim($l[1]) != "")
                    {
                        $trackId = trim($worksheet->getCellByColumnAndRow(2, $row)->getValue());
                        $data['parentId'] = '';
                        $taskCount = 0;
                    }
                    else
                    {
                        if ($data['type'] == 'ACTIVITY')
                        {
                            $data['parentId'] = $finalData[$parentIdIndex]['id'];
                        }
                    }
                    $data['track'] = $trackId;
                    $prevLevel = $data['level'];
                    $finalData[$row] = $data;
                    ## VALIDATIONS
                    if ($data['type'] == 'TASK')
                    {
                        if (trim($l[1]) != "")
                        {
                            $count = $this
                                ->CommonMdl
                                ->fetchNumRows('tbl_project_track', ['project_id' => $projectId]);
                            if ($count && trim($data['track']) == "")
                            {
                                $isvalid = 0;
                                $isInvalidMsg = "Track is required in row " . $row;
                                break;
                            }
                        }
                        $columnIndex = $worksheet->getCellByColumnAndRow($levelLimit, 1)->getValue();
                        if ($columnIndex != 'L-' . $this->excelLevel)
                        {
                            $isvalid = 0;
                            $isInvalidMsg = "In valid hierarchy level, column " . 'L-' . $this->excelLevel . " not found.";
                            break;
                        }
                        if ($data['currentTask'] == "")
                        {
                            $isvalid = 0;
                            $isInvalidMsg = "Task name can not be empty in row " . $row;
                            break;
                        }
                        if ($data['start_date'] == "")
                        {
                            $isvalid = 0;
                            $isInvalidMsg = "Start date can not be empty in row " . $row;
                            break;
                        }
                        if ($data['end_date'] == "")
                        {
                            $isvalid = 0;
                            $isInvalidMsg = "Start date can not be empty in row " . $row;
                            break;
                        }
                    }
                    else if ($data['type'] == 'ACTIVITY')
                    {
                        if ($data['activity'] == "")
                        {
                            $isvalid = 0;
                            $isInvalidMsg = "Activity name can not be empty in row " . $row;
                            break;
                        }
                        /* if($data['activity_id']==""){
                        $isvalid = 0;
                        $isInvalidMsg = "Activity ID can not be empty in row ".$row;
                        break;
                        } */
                        if ($data['start_date'] == "")
                        {
                            $isvalid = 0;
                            $isInvalidMsg = "Start date can not be empty in row " . $row;
                            break;
                        }
                        if ($data['end_date'] == "")
                        {
                            $isvalid = 0;
                            $isInvalidMsg = "Start date can not be empty in row " . $row;
                            break;
                        }
                    }
                    else
                    {
                        $isvalid = 0;
                        $isInvalidMsg = "Data type not allowed in row " . $row;
                    }

                }
                if (!$isvalid)
                {
                    break;
                }
            }
            //echo "<pre>";print_r($finalData);exit;
            if (!$isvalid)
            {
                $this
                    ->session
                    ->set_flashdata('error', $isInvalidMsg);
            }
            else
            {
                $this
                    ->db
                    ->trans_begin();

                $finalData = [];
                $insertedData = [];
                $isvalid = 1;
                $isInvalidMsg = "";
                $currentDate = date('Y-m-d');
                $trackId = '';
                $prevLevel = 0;
                foreach ($object->getWorksheetIterator() as $worksheet)
                {
                    $highestRow = $worksheet->getHighestRow();
                    $highestColumn = $worksheet->getHighestColumn();
                    $activityCount = 0;
                    for ($row = 2;$row <= $highestRow;$row++)
                    {
                        $data['projectId'] = $projectId;
                        $data['type'] = trim($worksheet->getCellByColumnAndRow(1, $row)->getValue());
                        $trackColIndex = 2;
                        $levelLimit = $trackColIndex + $this->excelLevel;
                        $startDayCol = $levelLimit + 1;
                        $endDateDayCol = $startDayCol + 1;
                        $activityCol = $endDateDayCol + 1;
                        $activityIDcol = $activityCol + 1;
                        $l = [];
                        $data['currentTask'] = '';
                        $i = 1;
                        for ($col = ($trackColIndex + 1);$col <= $levelLimit;$col++)
                        {
                            $l[$i] = $worksheet->getCellByColumnAndRow($col, $row)->getValue();
                            if (trim($l[$i]) != "")
                            {
                                $data['currentTask'] = trim($l[$i]);
                                $data['level'] = $i;
                            }
                            $i++;
                        }
                        $data['start_date'] = $worksheet->getCellByColumnAndRow($startDayCol, $row)->getValue();
                        $data['start_date'] = trim(date('Y-m-d', strtotime(PHPExcel_Style_NumberFormat::toFormattedString($data['start_date'], 'YYYY-MM-DD'))));

                        $data['end_date'] = $worksheet->getCellByColumnAndRow($endDateDayCol, $row)->getValue();
                        $data['end_date'] = trim(date('Y-m-d', strtotime(PHPExcel_Style_NumberFormat::toFormattedString($data['end_date'], 'YYYY-MM-DD'))));
                        $data['activity_id'] = trim($worksheet->getCellByColumnAndRow($activityCol, $row)->getValue());
                        $data['activity'] = trim($worksheet->getCellByColumnAndRow($activityIDcol, $row)->getValue());

                        if ($data['type'] == 'TASK')
                        {
                            if (!$activityCount)
                            {
                                $data['parentId'] = $finalData[$row - 1]['id'];
                            }
                            else
                            {
                                if ($prevLevel != $data['level'])
                                {
                                    for ($level = 1;$level <= count($finalData);$level++)
                                    {
                                        $pre = $finalData[$row - $level]['level'];
                                        if ($pre == $data['level'] && $data['type'] == 'TASK')
                                        {
                                            $data['parentId'] = $finalData[$row - ($level) ]['parentId'];
                                            break;
                                        }
                                    }
                                }
                                else
                                {
                                    $data['parentId'] = $finalData[$row - ($activityCount + 1) ]['parentId'];
                                }
                            }
                            $activityCount = 0;
                        }
                        else
                        {
                            $activityCount = $activityCount + 1;
                        }
                        $data['id'] = $row;
                        $data['activityCount'] = $activityCount;
                        $parentIdIndex = ($activityCount) ? $row - $activityCount : ($row - 1);
                        if (trim($l[1]) != "")
                        {
                            $trackId = trim($worksheet->getCellByColumnAndRow(2, $row)->getValue());
                            if ($trackId != "")
                            {
                                $track = $this
                                    ->CommonMdl
                                    ->getRow('tbl_project_track', '*', ['project_track_title' => $trackId]);
                                $trackId = $track->project_track_id;
                            }
                            $data['parentId'] = '';
                        }
                        else
                        {
                            if ($data['type'] == 'ACTIVITY')
                            {
                                $data['parentId'] = $finalData[$parentIdIndex]['id'];
                            }
                        }
                        $data['track'] = $trackId;
                        $prevLevel = $data['level'];
                        if ($data['type'] == 'TASK')
                        {
                            ## INSERT IN TASK
                            $dataToInsertInTask['project_task_parent_id'] = trim($data['parentId']);
                            $dataToInsertInTask['project_id'] = trim($data['projectId']);
                            $dataToInsertInTask['project_stage_id'] = trim($data['stageId']);
                            $dataToInsertInTask['project_track_id'] = trim($data['track']);
                            $dataToInsertInTask['sort_order'] = 1;
                            $dataToInsertInTask['task_title'] = trim($data['currentTask']);
                            $dataToInsertInTask['task_start_date'] = trim($data['start_date']);
                            $dataToInsertInTask['task_end_date'] = trim($data['end_date']);
                            $dataToInsertInTask['created_on'] = $currentDate;
                            $dataToInsertInTask['created_by'] = $this
                                ->session
                                ->userdata('cv_user_id');
                            $dataToInsertInTask['updated_on'] = $currentDate;
                            $dataToInsertInTask['updated_by'] = $this
                                ->session
                                ->userdata('cv_user_id');
                            $insertTask = $this
                                ->CommonMdl
                                ->insertRow($dataToInsertInTask, 'tbl_project_task');
                            if ($insertTask)
                            {
                                $data['id'] = $insertTask;
                                $updateTask = $this
                                    ->CommonMdl
                                    ->updateData(['sort_order' => $insertTask], ['project_task_id' => $insertTask], 'tbl_project_task');
                            }
                            else
                            {
                                $isvalid = 0;
                                $isInvalidMsg = "Something went worng.";
                                break;
                            }

                        }
                        else if ($data['type'] == 'ACTIVITY')
                        {
                            ## INSERT IN ACTIVITY
                            $dataToInsertInActivity['project_task_id'] = trim($data['parentId']);
                            $dataToInsertInActivity['project_id'] = trim($data['projectId']);
                            $dataToInsertInActivity['project_stage_id'] = trim($data['stageId']);
                            $dataToInsertInActivity['project_track_id'] = trim($data['track']);
                            $dataToInsertInActivity['activity_ref_id'] = trim($data['activity_id']);
                            $dataToInsertInActivity['activity_title'] = trim($data['activity']);
                            $dataToInsertInActivity['activity_start_date'] = trim($data['start_date']);
                            $dataToInsertInActivity['activity_end_date'] = trim($data['end_date']);
                            $dataToInsertInActivity['created_on'] = $currentDate;
                            $dataToInsertInActivity['created_by'] = $this
                                ->session
                                ->userdata('cv_user_id');
                            $dataToInsertInActivity['updated_on'] = $currentDate;
                            $dataToInsertInActivity['updated_by'] = $this
                                ->session
                                ->userdata('cv_user_id');
                            $insertTask = $this
                                ->CommonMdl
                                ->insertRow($dataToInsertInActivity, 'tbl_project_task_activity');
                            if ($insertTask)
                            {
                                $data['id'] = $insertTask;
                            }
                            else
                            {
                                $isvalid = 0;
                                $isInvalidMsg = "Something went worng.";
                                break;
                            }

                        }
                        $finalData[$row] = $data;
                    }

                    if (!$isvalid)
                    {
                        break;
                    }
                }
                if (!$isvalid)
                {
                    $this
                        ->db
                        ->trans_rollback();
                    $this
                        ->session
                        ->set_flashdata('error', $isInvalidMsg);
                }
                else
                {
                    $this
                        ->db
                        ->trans_commit();
                    $this
                        ->session
                        ->set_flashdata('success', 'Data inserted successfully');
                }
            }
            redirect('bulkupload/index');
        }
    }
    public function updatetaskactivities()
    {
        $this
            ->load
            ->view('BulkuploadData');
    }
    public function changetaskactivities()
    {
        $error = [];
        $this
            ->load
            ->library('Excel');
        if (isset($_FILES["excelUpload"]["name"]))
        {
            $path = $_FILES["excelUpload"]["tmp_name"];
            $object = PHPExcel_IOFactory::load($path);
            $isError = 0;
            $msg = '';
            foreach ($object->getWorksheetIterator() as $worksheet)
            {
                $highestRow = $worksheet->getHighestRow();
                $highestColumn = $worksheet->getHighestColumn();

                for ($row = 2;$row <= $highestRow;$row++)
                {
                    $data['snAsId'] = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                    $data['type'] = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                    $data['updated_start_date'] = (trim($worksheet->getCellByColumnAndRow(14, $row)->getValue())) ? trim(date('Y-m-d', strtotime(PHPExcel_Style_NumberFormat::toFormattedString($worksheet->getCellByColumnAndRow(14, $row)->getValue() , 'YYYY-MM-DD')))) : '';
                    $data['updated_end_date'] = (trim($worksheet->getCellByColumnAndRow(15, $row)->getValue())) ? trim(date('Y-m-d', strtotime(PHPExcel_Style_NumberFormat::toFormattedString($worksheet->getCellByColumnAndRow(15, $row)->getValue() , 'YYYY-MM-DD')))) : '';
                    $data['activity_progress'] = $worksheet->getCellByColumnAndRow(16, $row)->getValue();

                    if ($data['type'] == 'TASK')
                    {
                        $task_data = [];
                        if (!empty($data['updated_start_date']))
                        {
                            $task_data['task_start_date'] = trim($data['updated_start_date']);
                        }

                        if (!empty($data['updated_end_date']))
                        {
                            $task_data['task_end_date'] = trim($data['updated_end_date']);
                        }

                        if (!empty($data['updated_start_date']) && !empty($data['updated_end_date']))
                        {
                            
                            if ((strtotime($data['updated_start_date'])) > (strtotime($data['updated_end_date'])))
                            {
                                //     $this->session->set_flashdata('error', 'End date is greater than start date in Task on row '.$row);
                                $msg = 'End date is greater than start date in Activity on row ' . $row;
                                $isError = 1;
                                break;
                            }
                        }
                    }

                    if ($data['type'] == 'ACTIVITY')
                    {
                        $activity_data = [];

                        if (!empty($data['updated_start_date']))
                        {
                            $activity_data['activity_start_date'] = trim($data['updated_start_date']);
                        }

                        if (!empty($data['updated_end_date']))
                        {
                            $activity_data['activity_end_date'] = trim($data['updated_end_date']);
                        }

                        if (!empty($data['activity_progress']))
                        {
                            $activity_data['activity_progress'] = trim($data['activity_progress']);
                        }

                        if (!empty($data['updated_start_date']) && !empty($data['updated_end_date']))
                        {

                            if ((strtotime($data['updated_start_date'])) > (strtotime($data['updated_end_date'])))
                            {
                                $msg = 'End date is greater than start date in Activity on row ' . $row;
                                $isError = 1;
                                // $this->session->set_flashdata('error', 'End date is greater than start date in Activity on row '.$row);
                                break;
                            }
                        }

                        if (!empty($data['updated_start_date']) && !empty($data['updated_end_date']) && !empty($data['activity_progress']))
                        {

                            if ((strtotime($data['updated_start_date'])) > (strtotime($data['updated_end_date'])))
                            {
                                $msg = 'End date is greater than start date in Activity on row ' . $row;
                                $isError = 1;
                                break;
                            }
                        }
                    }
                }
            }

            if (!$isError)
            {

                foreach ($object->getWorksheetIterator() as $worksheet)
                {
                    $highestRow = $worksheet->getHighestRow();
                    $highestColumn = $worksheet->getHighestColumn();

                    for ($row = 2;$row <= $highestRow;$row++)
                    {
                        $data['snAsId'] = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                        $data['type'] = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                        $data['updated_start_date'] = (trim($worksheet->getCellByColumnAndRow(14, $row)->getValue())) ? trim(date('Y-m-d', strtotime(PHPExcel_Style_NumberFormat::toFormattedString($worksheet->getCellByColumnAndRow(14, $row)->getValue() , 'YYYY-MM-DD')))) : '';
                        $data['updated_end_date'] = (trim($worksheet->getCellByColumnAndRow(15, $row)->getValue())) ? trim(date('Y-m-d', strtotime(PHPExcel_Style_NumberFormat::toFormattedString($worksheet->getCellByColumnAndRow(15, $row)->getValue() , 'YYYY-MM-DD')))) : '';
                        $data['activity_progress'] = $worksheet->getCellByColumnAndRow(16, $row)->getValue();

                        if ($data['type'] == 'TASK')
                        {
                            $task_data = [];
                            if (!empty($data['updated_start_date']))
                            {
                                $task_data['task_start_date'] = trim($data['updated_start_date']);
                            }

                            if (!empty($data['updated_end_date']))
                            {
                                $task_data['task_end_date'] = trim($data['updated_end_date']);
                            }

                            if (!empty($task_data))
                            {
                                $update = $this
                                    ->CommonMdl
                                    ->updateData($task_data, array(
                                    'project_task_id' => $data['snAsId']
                                ) , 'tbl_project_task');
                                // $this->session->set_flashdata('success', 'Data Updated successfully');
                                
                            }
                        }

                        if ($data['type'] == 'ACTIVITY')
                        {
                            $activity_data = [];

                            if (!empty($data['updated_start_date']))
                            {
                                $activity_data['activity_start_date'] = trim($data['updated_start_date']);
                            }

                            if (!empty($data['updated_end_date']))
                            {
                                $activity_data['activity_end_date'] = trim($data['updated_end_date']);
                            }

                            if (!empty($data['activity_progress']))
                            {
                                $activity_data['activity_progress'] = trim($data['activity_progress']);
                            }

                            if (!empty($activity_data))
                            {
                                $update2 = $this
                                    ->CommonMdl
                                    ->updateData($activity_data, array(
                                    'project_task_activity_id' => $data['snAsId']
                                ) , 'tbl_project_task_activity');
                                // $this->session->set_flashdata('success', 'Data Updated successfully');
                                
                            }
                            $msg = "Data inserted Successfully";

                        }
                    }
                }
            }
            if (!$isError)
            {
                $this
                    ->session
                    ->set_flashdata('success', $msg);
            }
            else
            {
                $this
                    ->session
                    ->set_flashdata('error', $msg);
            }
            redirect('bulkupload/updatetaskactivities');
        }
    }

}

