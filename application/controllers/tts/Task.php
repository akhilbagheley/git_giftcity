<?php

defined('BASEPATH') or exit('Not direct script access allowed');

class Task extends MY_Controller
{
	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			redirect('login');
		}
		$this->load->model('CustomMdl');
	}

	// Task List data
	public function TTSTasks()
	{
		$data['tasks'] = $this->CommonMdl->getResult(
			'tbl_tts_task',
			$clms = '*',
			array('tts_task_delete_status' => 'no'),
			array('col_name' => 'tts_task_id', 'order' => 'desc')
		);

		if ($data['tasks']) {
			foreach ($data['tasks'] as $key => $value) {
				$project = $this->CommonMdl->getRow('tbl_project', 'project_id,project_title', array('project_id' => $value->project_id));
				$data['tasks'][$key]->project_id = $project->project_title;

				if ($data['tasks'][$key]->project_track_id != null && $data['tasks'][$key]->project_track_id != 0) {
					$track = $this->CommonMdl->getRow('tbl_project_track', 'project_track_title', array('project_track_id' => $value->project_track_id));
					$data['tasks'][$key]->project_track_id = $track->project_track_title;
				}

				if ($data['tasks'][$key]->project_task_id != null && $data['tasks'][$key]->project_task_id != 0) {
					$taskdata = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $value->project_task_id));
					$data['tasks'][$key]->project_task_id = $taskdata->task_title;
				}

				// $category =	$this->CommonMdl->getRow('tbl_tts_task_category','tts_category_title',array('tts_category_id'=>$value->tts_category_id));
				// $data['tasks'][$key]->tts_category_id = $category->tts_category_title;

				$user = $this->CommonMdl->getRow('tbl_user', 'user_full_name', array('user_id' => $value->tts_task_assigned_to));
				$data['tasks'][$key]->tts_task_assigned_to = $user->user_full_name;

				$priority = $this->CommonMdl->getRow('tbl_tts_task_priority', 'tts_task_priority_title', array('tts_task_priority_id' => $value->tts_task_priority_id));
				$data['tasks'][$key]->tts_task_priority_id = $priority->tts_task_priority_title;
			}
		}

		// print_data($data['tasks']);
		$this->load->view('tts/TaskListView', $data);
	}

	public function filter_prolist()
	{
		$projectArr = array();
		$html = '';
		$dpt_id = trim($_POST['dpt_id']);
		if ($dpt_id != 0 && $dpt_id != '') {
			$projectArr = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
		} else {
			$projectArr = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		}
		if (!empty($projectArr)) {
			$html = '<option value="">Select project</option>';
			foreach ($projectArr as $dataVal) {
				$dataVal = (object)$dataVal;
				$html .= '<option value="' . $dataVal->project_id . '">' . $dataVal->project_title . '</option>';
			}
		} else {
			$html = '<option value="">Project not found </option>';
		}

		$html .= '';
		echo $html;
	}

	// Load Create task form 
	public function createTask()
	{
		$data['projects'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		$data['tts_task_priorities'] = $this->CommonMdl->getResult('tbl_tts_task_priority', 'tts_task_priority_id,tts_task_priority_title', array('tts_task_priority_status' => 1));
		$this->load->view('tts/AddTaskView', $data);
	}


	// Insert & Update Task
	public function insertAndUpdateTask($tts_task_id = 0)
	{

		if (isset($_POST['task_submit']) && !empty($_POST['task_submit'])) {
			if (isset($_FILES['tts_task_document'])) {
				$tts_task_document = '';
				$this->upload->initialize(set_upload_options(TTS_TASK_DOCUMENT));
				if ($this->upload->do_upload('tts_task_document')) {
					$tts_task_document = $this->upload->data();
				}
			}


			$data = array(
				'project_id' => $this->input->post('project_id'),
				'project_track_id' => ($this->input->post('project_track_id') != '') ? $this->input->post('project_track_id') : null,
				'project_task_id' => ($this->input->post('project_task_id') != '') ? $this->input->post('project_task_id') : null,
				'agency_id' => trim($this->input->post('agency_id')),
				'tts_task_due_date' => date('Y-m-d', strtotime($this->input->post('tts_task_due_date'))),
				'tts_task_assigned_to' => trim($this->input->post('tts_task_assigned_to')),
				'ticket_type' => trim($this->input->post('ticket_type')),
				'tts_task_title' => trim($this->input->post('tts_task_title')),
				'tts_task_description' => trim($this->input->post('tts_task_description')),
				'tts_task_document' => isset($tts_task_document['file_name']) ? $tts_task_document['file_name'] : '',
				'tts_task_priority_id' => $this->input->post('tts_task_priority_id'),
				'tts_task_status_id' => $this->input->post('tts_task_status_id'),

				'inspection_id' => $this->input->post('inspection_id'),
				// 'inspection_date' => date('Y-m-d', strtotime($this->input->post('inspection_date'))),
				// 'inspection_report_date' => date('Y-m-d', strtotime($this->input->post('inspection_report_date'))),
				'inspection_date' => !empty($this->input->post('inspection_date')) ? date('Y-m-d', strtotime($this->input->post('inspection_date'))) : null,
				'inspection_report_date' => !empty($this->input->post('inspection_report_date')) ? date('Y-m-d', strtotime($this->input->post('inspection_report_date'))) 					: null,
				'tts_task_status_id_type' => $this->input->post('tts_task_status_id_type'),

				'contract_agreement' => $this->input->post('contract_agreement'),
				'gfc_drawing' => $this->input->post('gfc_drawing'),
				'concrete_design' => $this->input->post('concrete_design'),
				'site_order_book' => $this->input->post('site_order_book'),
				'material_testing_report' => $this->input->post('material_testing_report'),
				'tp_register' => $this->input->post('tp_register'),
				'stage_passing_register' => $this->input->post('stage_passing_register'),
				'bar_bending_schedule' => $this->input->post('bar_bending_schedule'),
				'pour_card' => $this->input->post('pour_card'),
				'created_on' => date("Y-m-d H:i:s"),
				'created_by' => $this->session->userdata('cv_user_id')
			);
			// print_data($data);

			if (isset($_POST['tts_task_id']) && !empty($_POST['tts_task_id'])) {


				//Update
				$TaskDtl = $this->CommonMdl->getRow('tbl_tts_task', '*', array('tts_task_id' => $this->input->post('tts_task_id')));
				// Remarks & Remarks Document Data Insert

				if (!empty($_POST['tts_task_status_remarks'])) {

					if (isset($_FILES['tts_task_status_doc'])) {
						$tts_task_status_doc = '';
						$this->upload->initialize(set_upload_options(TTS_TASK_DOCUMENT));
						if ($this->upload->do_upload('tts_task_status_doc')) {
							$tts_task_status_doc = $this->upload->data();
						}
					}

					if (empty($data['tts_task_document'])) {
						unset($data['tts_task_document']);
					}
					unset($data['created_on']);
					unset($data['created_by']);
					$data['updated_on'] = date("Y-m-d H:i:s");
					$data['updated_by'] = $this->session->userdata('cv_user_id');
					$today_date = date('Y-m-d');

					if (!$this->input->post('project_id')) {
						unset($data['project_id']);
					}
					if (!$this->input->post('project_track_id')) {
						unset($data['project_track_id']);
					}
					if (!$this->input->post('project_task_id')) {
						unset($data['project_task_id']);
					}
					if (!$this->input->post('agency_id')) {
						unset($data['agency_id']);
					}
					if (!$this->input->post('tts_task_due_date')) {
						unset($data['tts_task_due_date']);
					}
					if (!$this->input->post('tts_task_assigned_to')) {
						unset($data['tts_task_assigned_to']);
					}
					if (!$this->input->post('tts_task_description')) {
						unset($data['tts_task_description']);
					}
					if (!$this->input->post('tts_task_title')) {
						unset($data['tts_task_title']);
					}
					if (!$this->input->post('tts_task_priority_id')) {
						unset($data['tts_task_priority_id']);
					}

					//### Start Stores message column of tts task status history #######	
					$tts_task_data = $this->CommonMdl->getRow('tbl_tts_task', '*', array('tts_task_id' => $_POST['tts_task_id']));
					$message = '';

					//if (userPermission('update_tts_task')) {
					//if ($data['project_id'] != $tts_task_data->project_id || $data['project_track_id'] != $tts_task_data->project_track_id || $data['project_task_id'] != $tts_task_data->project_task_id || (strtotime($data['tts_task_due_date']) != strtotime($tts_task_data->tts_task_due_date)) || $data['tts_task_assigned_to'] != $tts_task_data->tts_task_assigned_to || $data['tts_task_title'] != $tts_task_data->tts_task_title || $data['tts_task_description'] != $tts_task_data->tts_task_description || $data['tts_task_priority_id'] != $tts_task_data->tts_task_priority_id || $data['tts_task_status_id'] != $tts_task_data->tts_task_status_id) {

					$break = '';
					$message = 'Updated ';

					$remarks_count = 0;

					if (isset($data['project_id']) && $data['project_id'] != '' && $data['project_id'] != $tts_task_data->project_id) {
						$project1 = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $tts_task_data->project_id));
						$project2 = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $data['project_id']));
						$message .= 'Project Name from ' . $project1->project_title . ' to ' . $project2->project_title . ' ';
						$break = 'and ';
						$remarks_count++;
					}

					if (isset($data['project_task_id']) && $data['project_task_id'] != '' && $data['project_task_id'] != $tts_task_data->project_task_id) {
						$taskdata1 = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $tts_task_data->project_task_id));

						$taskdata2 = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $data['project_task_id']));

						$message .= $break . 'CV Task from ' . $taskdata1->task_title . ' to ' . $taskdata2->task_title . ' ';
						$break = 'and ';
						$remarks_count++;
					}

					if (isset($data['tts_task_due_date']) && $data['tts_task_due_date'] != '' && strtotime($data['tts_task_due_date']) != strtotime($tts_task_data->tts_task_due_date)) {
						$message .= $break . 'Due date from ' . date('d-m-Y', strtotime($tts_task_data->tts_task_due_date)) . ' to ' . date('d-m-Y', strtotime($data['tts_task_due_date'])) . ' ';
						$break = 'and ';
						$remarks_count++;
					}

					if (isset($data['tts_task_assigned_to']) && $data['tts_task_assigned_to'] != '' && $data['tts_task_assigned_to'] != $tts_task_data->tts_task_assigned_to) {
						$user1 = $this->CommonMdl->getRow('tbl_user', 'user_full_name', array('user_id' => $tts_task_data->tts_task_assigned_to));
						$user2 = $this->CommonMdl->getRow('tbl_user', 'user_full_name', array('user_id' => $data['tts_task_assigned_to']));

						$message .= $break . 'Assigned user from ' . $user1->user_full_name . ' to ' . $user2->user_full_name . ' ';
						$break = 'and ';
						$remarks_count++;
					}

					if (isset($data['tts_task_title']) && $data['tts_task_title'] != '' && $data['tts_task_title'] != $tts_task_data->tts_task_title) {
						$message .= $break . 'Ticket Name from ' . $tts_task_data->tts_task_title . ' to ' . $data['tts_task_title'] . ' ';
						$break = 'and ';
						$remarks_count++;
					}

					if (isset($data['tts_task_description']) && $data['tts_task_description'] != '' && $data['tts_task_description'] != $tts_task_data->tts_task_description) {
						$message .= $break . 'Description from ' . $tts_task_data->tts_task_description . ' to ' . $data['tts_task_description'] . ' ';
						$break = 'and ';
						$remarks_count++;
					}

					if (isset($data['tts_task_priority_id']) && $data['tts_task_priority_id'] != '' && $data['tts_task_priority_id'] != $tts_task_data->tts_task_priority_id) {
						$priority1 = $this->CommonMdl->getRow(
							'tbl_tts_task_priority',
							'tts_task_priority_title',
							array('tts_task_priority_id' => $tts_task_data->tts_task_priority_id)
						);

						$priority2 = $this->CommonMdl->getRow('tbl_tts_task_priority', 'tts_task_priority_title', array('tts_task_priority_id' => $data['tts_task_priority_id']));

						$message .= $break . 'Priority from ' . $priority1->tts_task_priority_title . ' to ' . $priority2->tts_task_priority_title . ' ';
						$break = 'and ';
						$remarks_count++;
					}

					if (isset($data['tts_task_status_id']) && $data['tts_task_status_id'] != '' && $data['tts_task_status_id'] != $tts_task_data->tts_task_status_id) {
						$task_status1 = $this->CommonMdl->getRow('tbl_tts_task_status', 'tts_task_status_title', array('tts_task_status_id' => $tts_task_data->tts_task_status_id));

						$task_status2 = $this->CommonMdl->getRow('tbl_tts_task_status', 'tts_task_status_title', array('tts_task_status_id' => $data['tts_task_status_id']));

						$message .= $break . 'Status from ' . $task_status1->tts_task_status_title . ' to ' . $task_status2->tts_task_status_title . ' ';
						$break = 'and ';
						$remarks_count++;
					}

					## add for doc control message here----------
					$doc_control_msg = '';
					if ($TaskDtl->contract_agreement == 0 && $this->input->post('tts_task_status_id') == 1) {
						$doc_control .= $break . ' added Contract Agreement doc ';
						$break = 'and ';
					}
					if ($TaskDtl->gfc_drawing == 0 && $this->input->post('gfc_drawing') == 1) {
						$doc_control .= $break . ' added GFC Drawing doc ';
						$break = 'and ';
					}
					if ($TaskDtl->concrete_design == 0 && $this->input->post('concrete_design') == 1) {
						$doc_control .= $break . ' added Concrete Design doc ';
						$break = 'and ';
					}
					if ($TaskDtl->site_order_book == 0 && $this->input->post('site_order_book') == 1) {
						$doc_control .= $break . ' added Site order book doc ';
						$break = 'and ';
					}
					if ($TaskDtl->material_testing_report == 0 && $this->input->post('material_testing_report') == 1) {
						$doc_control .= $break . ' added Material Testing report doc ';
						$break = 'and ';
					}
					if ($TaskDtl->tp_register == 0 && $this->input->post('tp_register') == 1) {
						$doc_control .= $break . ' added T&P Register doc ';
						$break = 'and ';
					}
					if ($TaskDtl->stage_passing_register == 0 && $this->input->post('stage_passing_register') == 1) {
						$doc_control .= $break . ' added Stage Passing Register doc ';
						$break = 'and ';
					}
					if ($TaskDtl->bar_bending_schedule == 0 && $this->input->post('bar_bending_schedule') == 1) {
						$doc_control .= $break . ' added Bar Bending Schedule doc ';
						$break = 'and ';
					}
					if ($TaskDtl->pour_card == 0 && $this->input->post('pour_card') == 1) {
						$doc_control .= $break . ' added Pour Card doc ';
						$break = 'and ';
					}

					if ($TaskDtl->contract_agreement == 1 && $this->input->post('tts_task_status_id') == 0) {
						$doc_control .= $break . ' removed Contract Agreement doc ';
						$break = 'and ';
					}
					if ($TaskDtl->gfc_drawing == 1 && $this->input->post('gfc_drawing') == 0) {
						$doc_control .= $break . ' removed GFC Drawing doc ';
						$break = 'and ';
					}
					if ($TaskDtl->concrete_design == 1 && $this->input->post('concrete_design') == 0) {
						$doc_control .= $break . ' removed Concrete Design doc ';
						$break = 'and ';
					}
					if ($TaskDtl->site_order_book == 1 && $this->input->post('site_order_book') == 0) {
						$doc_control .= $break . ' removed Site order book doc ';
						$break = 'and ';
					}
					if ($TaskDtl->material_testing_report == 1 && $this->input->post('material_testing_report') == 0) {
						$doc_control .= $break . ' removed Material Testing report doc ';
						$break = 'and ';
					}
					if ($TaskDtl->tp_register == 1 && $this->input->post('tp_register') == 0) {
						$doc_control .= $break . ' removed T&P Register doc ';
						$break = 'and ';
					}
					if ($TaskDtl->stage_passing_register == 1 && $this->input->post('stage_passing_register') == 0) {
						$doc_control .= $break . ' removed Stage Passing Register doc ';
						$break = 'and ';
					}
					if ($TaskDtl->bar_bending_schedule == 1 && $this->input->post('bar_bending_schedule') == 0) {
						$doc_control .= $break . ' removed Bar Bending Schedule doc ';
						$break = 'and ';
					}
					if ($TaskDtl->pour_card == 1 && $this->input->post('pour_card') == 0) {
						$doc_control .= $break . ' removed Pour Card doc ';
						$break = 'and ';
					}
					if ($remarks_count == 0) {
						$message = '';
					}

					if ($doc_control != '') {
						$message .= ' ' . $doc_control;
					}
					//}
					//} else {
					// if ($this->input->post('tts_task_status_id') != $tts_task_data->tts_task_status_id) {
					// 	// $message = 'Updated ';

					// 	$task_status1 = $this->CommonMdl->getRow('tbl_tts_task_status', 'tts_task_status_title', array('tts_task_status_id' => $tts_task_data->tts_task_status_id));

					// 	$task_status2 = $this->CommonMdl->getRow(
					// 		'tbl_tts_task_status',
					// 		'tts_task_status_title',
					// 		array('tts_task_status_id' => $this->input->post('tts_task_status_id'))
					// 	);

					// 	$message .= 'Status from ' . $task_status1->tts_task_status_title . ' to ' . $task_status2->tts_task_status_title . ' ';
					// }
					//}
					//## End Stores message column of tts task status history #######

					$data['tts_task_status_id'] = $this->input->post('tts_task_status_id');
					// if task status is already delayed and due date is increased during edit task from today date then status is updated as ongoing task
					if ($data['tts_task_status_id'] == 2 && $data['tts_task_due_date'] >= $today_date) {
						$data['tts_task_status_id'] = 1;
					}
					$data['tts_task_status_doc'] =   isset($tts_task_status_doc['file_name']) ? $tts_task_status_doc['file_name'] : '';
					$data['tts_task_status_remarks'] = isset($_POST['tts_task_status_remarks']) ? $_POST['tts_task_status_remarks'] : '';
					$data['updated_on'] = date("Y-m-d H:i:s");
					$data['updated_by'] = $this->session->userdata('cv_user_id');

					if (empty($tts_task_status_doc['file_name'])) {
						unset($data['tts_task_status_doc']);
					}

					$remarksdata = array(
						'tts_task_id' => $this->input->post('tts_task_id'),
						'tts_task_status_id' => $this->input->post('tts_task_status_id'),
						'tts_task_status_doc' => isset($tts_task_status_doc['file_name']) ? $tts_task_status_doc['file_name'] : '',
						'tts_task_status_remarks' => trim($this->input->post('tts_task_status_remarks')),
						'tts_task_status_msg' => $message,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id'),
					);
					$response1 = $this->CommonMdl->insertRow($remarksdata, 'tbl_tts_task_status_history');

					$existing_tts_task = $this->CommonMdl->getRow('tbl_tts_task', '*', array('tts_task_id' => $_POST['tts_task_id']));

					$response = $this->CommonMdl->updateData($data, array('tts_task_id' => $this->input->post('tts_task_id')), 'tbl_tts_task');

					//Notification
					$notification_message = 'has updated the <strong>' . $TaskDtl->tts_task_title . '</strong>';
					if ($TaskDtl->tts_task_status_id != $this->input->post('tts_task_status_id')) {
						$fromStatus = $this->CommonMdl->getRow('tbl_tts_task_status', 'tts_task_status_title', array('tts_task_status_id' => $TaskDtl->tts_task_status_id));
						$toStatus = $this->CommonMdl->getRow(
							'tbl_tts_task_status',
							'tts_task_status_title',
							array('tts_task_status_id' => $this->input->post('tts_task_status_id'))
						);
						$notification_message .= ' status from ' . $fromStatus->tts_task_status_title . ' to ' . $toStatus->tts_task_status_title . ' ';
					}
					$notification_url = 'tts/task/insertandupdatetask/' . encrypt($TaskDtl->tts_task_id);
					$notificationData = array(
						'project_id' => $TaskDtl->project_id,
						'task_id' => ($TaskDtl->project_task_id != '') ? $TaskDtl->project_task_id : null,
						// 'tts_category_id' => $TaskDtl->tts_category_id,
						'tts_task_id' => $this->input->post('tts_task_id'),
						'tts_task_status_id' => $this->input->post('tts_task_status_id'),
						'notification_doc' => isset($tts_task_status_doc['file_name']) ? $tts_task_status_doc['file_name'] : '',
						'notification_other' => trim($this->input->post('tts_task_status_remarks')),
						'notification_subject' => 'Ticket Updated',
						'notification_message' => $notification_message,
						'notification_for' => 'Ticket',
						'notification_url' => $notification_url,
						'created_on' => date("Y-m-d H:i:s"),
						'created_by' => $this->session->userdata('cv_user_id'),
					);
					$notification_id = $this->CommonMdl->insertRow($notificationData, 'tbl_notification');
					if (!empty($notification_id)) {
						if ($TaskDtl->tts_task_assigned_to != $this->session->userdata('cv_user_id') && $TaskDtl->created_by != $this->session->userdata('cv_user_id')) {
							$notificationRead = array();
							//foreach($notifyUserList as $userVal){
							$notificationRead[0] = array(
								'notification_id' => $notification_id,
								'user_id' => $TaskDtl->tts_task_assigned_to,
								'read_on' => date("Y-m-d H:i:s"),
							);

							$notificationRead[1] = array(
								'notification_id' => $notification_id,
								'user_id' => $TaskDtl->created_by,
								'read_on' => date("Y-m-d H:i:s"),
							);

							//}

						} else if ($TaskDtl->tts_task_assigned_to == $this->session->userdata('cv_user_id')) {
							$notificationRead[1] = array(
								'notification_id' => $notification_id,
								'user_id' => $TaskDtl->created_by,
								'read_on' => date("Y-m-d H:i:s")
							);
						} else {
							$notificationRead[1] = array(
								'notification_id' => $notification_id,
								'user_id' => $TaskDtl->tts_task_assigned_to,
								'read_on' => date("Y-m-d H:i:s")
							);
						}

						$this->CommonMdl->insertinBatch($notificationRead, 'tbl_notification_recipient');
					}
					//End Notification

					if ($response) {

						// Start Insert User activities in user audit log table
						$action_count = 0;
						$user_audit_log_action = '';
						// if ($data['project_id'] != $existing_tts_task->project_id || $data['project_track_id'] != $existing_tts_task->project_track_id || $data['project_task_id'] != $existing_tts_task->project_task_id || (strtotime($data['tts_task_due_date']) != strtotime($existing_tts_task->tts_task_due_date)) || $data['tts_task_assigned_to'] != $existing_tts_task->tts_task_assigned_to || $data['tts_task_title'] != $existing_tts_task->tts_task_title || $data['tts_task_description'] != $existing_tts_task->tts_task_description || $data['tts_task_priority_id'] != $existing_tts_task->tts_task_priority_id || $data['tts_task_status_id'] != $existing_tts_task->tts_task_status_id || $existing_tts_task->agency_id != $data['agency_id'] || isset($data['tts_task_document'])) {
						$break = '';
						$user_audit_log_action = ' fields ';

						if (isset($data['project_id']) && $data['project_id'] != '' && $data['project_id'] != $existing_tts_task->project_id) {
							$existing_project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $existing_tts_task->project_id));
							$new_project = $this->CommonMdl->getRow('tbl_project', 'project_title', array('project_id' => $data['project_id']));
							$user_audit_log_action .= 'Project name from ' . $existing_project->project_title . ' to ' . $new_project->project_title . ' ';
							$break = 'and ';
							$action_count++;
						}

						if (isset($data['project_task_id']) && $data['project_task_id'] != '' && $data['project_task_id'] != $existing_tts_task->project_task_id) {
							$existing_task = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $existing_tts_task->project_task_id));

							$new_task = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $data['project_task_id']));

							$user_audit_log_action .= $break . 'CV Task from ' . $existing_task->task_title . ' to ' . $new_task->task_title . ' ';
							$break = 'and ';
							$action_count++;
						}

						if (isset($data['agency_id']) && $data['agency_id'] != '' && $existing_tts_task->agency_id != $data['agency_id']) {
							$existing_agency = $this->CommonMdl->getRow('tbl_agency', 'agency_name', array('agency_id' => $existing_tts_task->agency_id));

							$new_agency = $this->CommonMdl->getRow('tbl_agency', 'agency_name', array('agency_id' => $data['agency_id']));

							$user_audit_log_action .= $break . 'agency from ' . $existing_agency->agency_name . ' to ' . $new_agency->agency_name . ' ';
							$break = 'and ';
							$action_count++;
						}

						if (isset($data['tts_task_due_date']) && $data['tts_task_due_date'] != '' &&  strtotime($data['tts_task_due_date']) != strtotime($existing_tts_task->tts_task_due_date)) {
							$user_audit_log_action .= $break . 'Due date from ' . date('d-m-Y', strtotime($existing_tts_task->tts_task_due_date)) . ' to ' . date('d-m-Y', strtotime($data['tts_task_due_date'])) . ' ';
							$break = 'and ';
							$action_count++;
						}

						if (isset($data['tts_task_assigned_to']) && $data['tts_task_assigned_to'] != '' && $data['tts_task_assigned_to'] != $existing_tts_task->tts_task_assigned_to) {
							$existing_user = $this->CommonMdl->getRow('tbl_user', 'user_full_name', array('user_id' => $tts_task_data->tts_task_assigned_to));
							$new_user = $this->CommonMdl->getRow('tbl_user', 'user_full_name', array('user_id' => $data['tts_task_assigned_to']));

							$user_audit_log_action .= $break . 'Assigned user from ' . $existing_user->user_full_name . ' to ' . $new_user->user_full_name . ' ';
							$break = 'and ';
							$action_count++;
						}

						if (isset($data['tts_task_title']) && $data['tts_task_title'] != '' && $data['tts_task_title'] != $existing_tts_task->tts_task_title) {
							$user_audit_log_action .= $break . 'Ticket name from ' . $existing_tts_task->tts_task_title . ' to ' . $data['tts_task_title'] . ' ';
							$break = 'and ';
							$action_count++;
						}

						if (isset($data['tts_task_description']) && $data['tts_task_description'] != '' &&  $data['tts_task_description'] != $existing_tts_task->tts_task_description) {
							$user_audit_log_action .= $break . 'Description from ' . $existing_tts_task->tts_task_description . ' to ' . $data['tts_task_description'] . ' ';
							$break = 'and ';
							$action_count++;
						}

						if (isset($data['tts_task_priority_id']) && $data['tts_task_priority_id'] != '' && $data['tts_task_priority_id'] != $existing_tts_task->tts_task_priority_id) {
							$existing_priority = $this->CommonMdl->getRow(
								'tbl_tts_task_priority',
								'tts_task_priority_title',
								array('tts_task_priority_id' => $existing_tts_task->tts_task_priority_id)
							);

							$new_priority = $this->CommonMdl->getRow('tbl_tts_task_priority', 'tts_task_priority_title', array('tts_task_priority_id' => $data['tts_task_priority_id']));

							$user_audit_log_action .= $break . 'Priority from ' . $existing_priority->tts_task_priority_title . ' to ' . $new_priority->tts_task_priority_title . ' ';
							$break = 'and ';
							$action_count++;
						}

						if (isset($data['tts_task_status_id']) && $data['tts_task_status_id'] != '' && $data['tts_task_status_id'] != $existing_tts_task->tts_task_status_id) {
							$existing_task_status = $this->CommonMdl->getRow('tbl_tts_task_status', 'tts_task_status_title', array('tts_task_status_id' => $existing_tts_task->tts_task_status_id));

							$new_tts_task = $this->CommonMdl->getRow('tbl_tts_task_status', 'tts_task_status_title', array('tts_task_status_id' => $data['tts_task_status_id']));

							$user_audit_log_action .= $break . 'Status from ' . $existing_task_status->tts_task_status_title . ' to ' . $new_tts_task->tts_task_status_title . ' ';
							$break = 'and ';
							$action_count++;
						}

						if (isset($data['tts_task_document'])) {
							$user_audit_log_action .= $break . 'ATS document ';
							$break = 'and ';
							$action_count++;
						}

						$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the ATS Ticket ' . $existing_tts_task->tts_task_title . '.';

						if ($action_count < 2) {
							$audit_log_msg = str_replace("fields", "", $audit_log_msg);
						}

						if ($action_count > 0) {

							$user_audit_log_data = array(
								'action_on' => 'ATS Ticket',
								'action_type' => 'update',
								'action' => $audit_log_msg,
								'description' => json_encode($existing_tts_task),
							);

							add_user_audit_log($user_audit_log_data);
						}


						// }


						// End Insert User activities in user audit log table

						$message = 'Ticket has been updated successfully.';
					} else {
						$message = 'Something Went Wrong';
					}

					$this->session->set_flashdata('message', $message);
					redirect('tts/task/ttstaskslist');
				}
			} else {
				//Insert 
				$data['tts_task_status_id'] = 1;
				$response = $this->CommonMdl->insertRow($data, 'tbl_tts_task');
				$TaskDtl = $this->CommonMdl->getRow('tbl_tts_task', '*', array('tts_task_id' => $response));



				//Notification
				$notification_message = 'has assigned you the <strong>' . $TaskDtl->tts_task_title . '</strong> ';
				$notification_url = 'tts/task/insertandupdatetask/' . encrypt($TaskDtl->tts_task_id);
				$notificationData = array(
					'project_id' => $TaskDtl->project_id,
					'task_id' => ($TaskDtl->project_task_id != '') ? $TaskDtl->project_task_id : null,

					'tts_task_id' => $TaskDtl->tts_task_id,
					'tts_task_status_id' => $TaskDtl->tts_task_status_id,
					'notification_doc' => isset($tts_task_document['file_name']) ? $tts_task_document['file_name'] : '',
					'notification_other' => trim($this->input->post('tts_task_status_remarks')),
					'notification_subject' => 'Ticket Assigned',
					'notification_message' => $notification_message,
					'notification_for' => 'Ticket',
					'notification_url' => $notification_url,
					'created_on' => date("Y-m-d H:i:s"),
					'created_by' => $this->session->userdata('cv_user_id'),
				);
				$notification_id = $this->CommonMdl->insertRow($notificationData, 'tbl_notification');
				if (!empty($notification_id)) {
					$notificationRead = array(
						'notification_id' => $notification_id,
						'user_id' => $TaskDtl->tts_task_assigned_to,
						'read_on' => date("Y-m-d H:i:s")
					);
					$this->CommonMdl->insertRow($notificationRead, 'tbl_notification_recipient');
				}
				//End Notification

				if ($response) {

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'ATS Ticket',
						'action_type' => 'create',
						'action' => 'You have created new ATS Ticket ' . $data['tts_task_title'] . '.',
						'description' => json_encode($data),
					);
					add_user_audit_log($user_audit_log_data);
					// End Insert User activities in user audit log table

					$message = 'Ticket has been added successfully.';
				} else {
					$message = 'Something Went Wrong';
				}
			}
			$this->session->set_flashdata('message', $message);
			redirect('tts/task/ttstaskslist');
		} else {
			if (decrypt($tts_task_id) != 0) {
				$data['edit_task'] = $this->CommonMdl->getRow('tbl_tts_task', '*', array('tts_task_id' => decrypt($tts_task_id)));
				// print_data($data['edit_task']);

				$activityArr = $this->CommonMdl->getResult('tbl_project_task_activity', '*', ['project_task_id' => $data['edit_task']->project_task_id, 'activity_delete_status' => 'no', 'project_id' => $data['edit_task']->project_id]);

				// print_data($activityArr[0]);
				if (isset($activityArr) && !empty($activityArr)) {
					$activity = json_decode(activitySnapshot($activityArr[0]));
					// print_data($activity);

					$data['activityDataArr'] = $activity;
				}
				// print_data($activityDataArr);

				if ($data['edit_task']->project_track_id != null && $data['edit_task']->project_track_id != 0) {
					$data['project_tracks'] = $this->CommonMdl->getResult('tbl_project_track', '*', array('project_id' => $data['edit_task']->project_id));
				} else {
				}

				if ($data['edit_task']->project_task_id != null && $data['edit_task']->project_task_id != 0) {
					$whr = array(
						($data['edit_task']->project_track_id == null || $data['edit_task']->project_track_id == 0) ? 'project_id' : 'project_track_id' => ($data['edit_task']->project_track_id == null || $data['edit_task']->project_track_id == 0) ? $data['edit_task']->project_id : $data['edit_task']->project_track_id,
						'task_delete_status' => 'no',
						'project_task_parent_id' => 0
					);

					$data['project_tasks'] = $this->CommonMdl->getResult('tbl_project_task', 'project_task_id,task_title,task_end_date', $whr, array('col_name' => 'sort_order', 'order' => 'asc'));
				}

				$data['projects'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

				// Get all users who have assigned project
				$data['users'] = $this->CommonMdl->getUsersOfAgencyByProject($data['edit_task']->agency_id, $data['edit_task']->project_id, true);

				// Get all agencies who have assigned project
				$agenciesAval = $this->CommonMdl->getResult('tbl_project_agency', '*', array('project_id' => $data['edit_task']->project_id));
				$data['agencies'] = [];
				foreach ($agenciesAval as $key => $value) {
					$singleAgency = $this->CommonMdl->getRow('tbl_agency', '*', array('agency_id' => $value->agency_id));
					array_push($data['agencies'], $singleAgency);
				}

				$data['tts_task_priorities'] = $this->CommonMdl->getResult('tbl_tts_task_priority', 'tts_task_priority_id,tts_task_priority_title', array('tts_task_priority_status' => 1));

				// get ATS Ticket status
				$data['tts_task_status'] = $this->CommonMdl->getResult('tbl_tts_task_status', 'tts_task_status_id,tts_task_status_title', array('tts_task_status' => 1));

				// if ATS Ticket status is DELAYED then DELAYED & COMPLETED is displayed in edit form
				if ($data['edit_task']->tts_task_status_id == 2) {
					unset($data['tts_task_status'][0]);
				}
				// if ATS Ticket status is NOT DELAYED then ONGOING & COMPLETED is displayed in edit form
				if ($data['edit_task']->tts_task_status_id != 2) {
					unset($data['tts_task_status'][1]);
				}

				$data['tts_user_role_status'] = ($this->session->userdata('cv_tts_role_id') != 1 && $this->session->userdata('cv_tts_role_id') != 0);

				// Observations History of ATS Ticket
				$data['TTSTaskObservationHistory'] = $this->CommonMdl->getTTSTaskObservationHistory(decrypt($tts_task_id));
			} else {
				// Redirect when ATS Ticket Id is not found
				redirect('tts/task/ttstaskslist');
			}

			// print_data($data);
			$this->load->view('tts/AddTaskView', $data);
		}
	}

	public function projectTracksAjax()
	{
		$project_id = $this->input->post('project_id');
		$data['project_tracks'] = $this->CommonMdl->getResult('tbl_project_track', '*', array('project_id' => $project_id));
		if (!empty($data['project_tracks'])) {
			$html['_html'] = $this->load->view('tts/ajax/TrackDropdownAjax', $data, true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
		} else {
			echo "0";
		}
	}

	//  GET AGENCIES BASED ON PROJECT ID
	public function projectAgencyAjax()
	{
		$project_id = $this->input->post('project_id');

		$data['project_agency'] = $this->CommonMdl->getAgencyListByProjectId($project_id);

		$data['project_id'] = $project_id;

		$html['_html'] = $this->load->view('tts/ajax/AgencyDropdownAjax', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}
	//  GET AGENCIES BASED ON PROJECT ID


	//  GET USERS OF AGENCY BASED ON AGENCY ID
	public function AgencyUsersAjax()
	{
		$agency_id = $this->input->post('agency_id');
		$project_id = $this->input->post('project_id');
		// $data['users'] = $this->CommonMdl->getResult('tbl_user','*',array('agency_id'=>$agency_id,'user_status'=> 1,'user_type='=> 'cv','user_delete_status'=>'no','user_id!='=>$this->session->userdata('cv_user_id')));

		$data['users'] = $this->CommonMdl->getUsersOfAgencyByProject($agency_id, $project_id, false);
		// echo $this->db->last_query();
		// print_data($data['users']);

		$html['_html'] = $this->load->view('tts/ajax/UsersDropdownAjax', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}
	//  GET USERS OF AGENCY BASED ON AGENCY ID

	public function projectTasksAjax()
	{
		$project_id = '';
		$project_track_id = '';

		if ($this->input->post('project_id')) {
			$project_id = $this->input->post('project_id');
			$data['project_tasks'] = $this->CommonMdl->getResult(
				'tbl_project_task',
				'project_task_id,task_title',
				array('project_id' => $project_id, 'task_delete_status' => 'no', 'project_task_parent_id' => 0),
				array('col_name' => 'sort_order', 'order' => 'asc')
			);
		}
		if ($this->input->post('project_track_id')) {
			$project_track_id = $this->input->post('project_track_id');
			$data['project_tasks'] = $this->CommonMdl->getResult(
				'tbl_project_task',
				'project_task_id,task_title',
				array('project_track_id' => $project_track_id, 'task_delete_status' => 'no', 'project_task_parent_id' => 0),
				array('col_name' => 'sort_order', 'order' => 'asc')
			);
		}

		$html['_html'] = $this->load->view('tts/ajax/TaskDropdownAjax', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}

	public function deleteTask()
	{
		//print_data($_POST);
		$data = array(
			'tts_task_delete_status' => 'yes',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);

		$data = $this->security->xss_clean($data);
		$existing_tts_task = $this->CommonMdl->getRow('tbl_tts_task', '*', array('tts_task_id' => $_POST['tts_task_id']));
		$res = $this->CommonMdl->updateData($data, array('tts_task_id' => $this->input->post('tts_task_id')), 'tbl_tts_task');

		if ($res) {

			// Start Insert User activities in user audit log table
			$user_audit_log_data = array(
				'action_on' => 'ATS Ticket',
				'action_type' => 'delete',
				'action' => 'You have deleted the ATS Ticket ' . $existing_tts_task->tts_task_title . '.',
				'description' => json_encode($existing_tts_task),
			);
			add_user_audit_log($user_audit_log_data);
			// End Insert User activities in user audit log table

			echo json_encode(['status' => 1, 'message' => 'Ticket deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}

	public function ttsTasksList()
	{
		$dpt_id = '';
		if ($this->input->get('q')) {
			if (!empty($this->input->get('dpt_id'))) {
				$dpt_id = $this->input->get('dpt_id');
			}
		}
		$ttsCondArr['project_ids'] = array();
		$userProList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
		if (!empty($userProList)) {
			foreach ($userProList as $proVal) {
				array_push($ttsCondArr['project_ids'], $proVal->project_id);
			}
		} else {
			array_push($ttsCondArr['project_ids'], '0');
		}
		if ($this->input->get('q')) {
			//print_r($_GET); die;
			$data['project_id'] = array();
			if (!empty($this->input->get('project_id'))) {
				$data['project_id'] = array($this->input->get('project_id'));
			} else {
				$data['project_id'] = $ttsCondArr['project_ids'];
			}
			if (!empty($this->input->get('due_start_date'))) {
				$data['due_start_date'] = $this->input->get('due_start_date');
			} else {
				$data['due_start_date'] = '';
			}
			if (!empty($this->input->get('due_end_date'))) {
				$data['due_end_date'] = $this->input->get('due_end_date');
			} else {
				$data['due_end_date'] = '';
			}

			if (!empty($this->input->get('task_status'))) {
				$data['task_status'] = $this->input->get('task_status');
			} else {
				$data['task_status'] = '';
			}

			if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
				$created_by = 0;
			} else {
				$created_by = $this->session->userdata('cv_user_id');
			}
			$data['created_by'] = $created_by;
			$data['tasks'] = $this->CustomMdl->filterTtsTask($data);
		} else {
			if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
				$created_by = 0;
			} else {
				$created_by = $this->session->userdata('cv_user_id');
			}

			$ttsCondArr['created_by'] = $created_by;

			$data['tasks'] = $this->CustomMdl->getTTSTasks($ttsCondArr);
		}
		// print_data($data['tasks']);
		if ($data['tasks']) {
			foreach ($data['tasks'] as $key => $value) {
				$project = $this->CommonMdl->getRow('tbl_project', 'project_code,project_id,project_title', array('project_id' => $value->project_id));
				if (trim($project->project_code) != '') {
					$data['tasks'][$key]->project_title = $project->project_code . "-" . $project->project_title;
				} else {
					$data['tasks'][$key]->project_title = $project->project_title;
				}

				if ($data['tasks'][$key]->project_track_id != null && $data['tasks'][$key]->project_track_id != 0) {
					$track = $this->CommonMdl->getRow('tbl_project_track', 'project_track_title', array('project_track_id' => $value->project_track_id));
					$data['tasks'][$key]->project_track_title = $track->project_track_title;
				}

				if ($data['tasks'][$key]->project_task_id != null && $data['tasks'][$key]->project_task_id != 0) {
					// print_data($value);
					$taskdata = $this->CommonMdl->getRow('tbl_project_task', 'task_title', array('project_task_id' => $value->project_task_id));
					// print_data($taskdata);
					if (!empty($taskdata)) {
						$data['tasks'][$key]->project_task_title = $taskdata->task_title;
					}
				}

				$user = $this->CommonMdl->getRow('tbl_user', 'user_full_name', array('user_id' => $value->tts_task_assigned_to));
				$data['tasks'][$key]->tts_task_assigned_to = $user->user_full_name;
				if (!empty($value->agency_id)) {
					$agency = $this->CommonMdl->getRow('tbl_agency', 'agency_name', array('agency_id' => $value->agency_id));
					$data['tasks'][$key]->agency_name = $agency->agency_name;
				} else {
					$data['tasks'][$key]->agency_name = '-';
				}

				$assignedByUser = $this->CommonMdl->getRow('tbl_user', 'user_full_name', array('user_id' => $value->created_by));
				$data['tasks'][$key]->tts_task_assigned_by = $assignedByUser->user_full_name;

				$priority = $this->CommonMdl->getRow('tbl_tts_task_priority', 'tts_task_priority_title', array('tts_task_priority_id' => $value->tts_task_priority_id));
				$data['tasks'][$key]->tts_task_priority_title = $priority->tts_task_priority_title;

				$tts_task_status = $this->CommonMdl->getRow('tbl_tts_task_status', 'tts_task_status_title', array('tts_task_status_id' => $value->tts_task_status_id));
				$data['tasks'][$key]->tts_task_status_title = $tts_task_status->tts_task_status_title;
			}
		}
		$data['tts_task_status'] = $this->CommonMdl->getResult(
			'tbl_tts_task_status',
			'tts_task_status_title,tts_task_status_id',
			array('tts_task_status' => 1),
			array('col_name' => 'tts_task_status_title', 'order' => 'asc')
		);

		$data['projects'] = $projects = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$dpt_ids = "";
		if (!empty($projects)) {
			foreach ($projects as $proVal) {
				if ($proVal->project_department_id != '') {
					$dpt_ids .= $proVal->project_department_id . ',';
				}
			}
		}
		$dpt_ids = rtrim($dpt_ids, ',');
		if ($dpt_ids != '') {
			$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND agency_id IN ($dpt_ids) order by agency_name asc");
		}
		$this->load->view('tts/TaskMasterView', $data);
	}


	public function tts_task_add_view()
{
    $this->db->select('
        plan.id as audit_plan_id,
        plan.quality_audit_category_id,
        plan.audit_stage_id,
        plan.project_id,
        plan.start_date,
        plan.end_date,
        plan.status as plan_status,
        
        p.project_title,
        p.project_department_id,
        p.executing_agency_id,
        p.project_category_id,
        p.proposed_tentative_cost,
        p.physical_progress,
        
        dept.agency_name as lead_department_name,
        exec_agency.agency_name as executing_agency_name,
        
        step.step_name as audit_stage_name,
        step.stage_number,

        cat.name as quality_audit_category_name,

        /* Multiple User IDs & Names (Comma Separated) */
        GROUP_CONCAT(DISTINCT pu.user_id) as assigned_user_ids,
        GROUP_CONCAT(DISTINCT u.user_full_name SEPARATOR ", ") as assigned_user_names
    ');

    // Main Table
    $this->db->from('tbl_quality_audit_plan plan');

    // Joins
    $this->db->join('tbl_project p', 'p.project_id = plan.project_id', 'left');
    $this->db->join('tbl_agency dept', 'dept.agency_id = p.project_department_id', 'left');
    $this->db->join('tbl_agency exec_agency', 'exec_agency.agency_id = p.executing_agency_id', 'left');
    $this->db->join('tbl_quality_audit_cat_step step', 'step.id = plan.audit_stage_id', 'left');
    $this->db->join('tbl_quality_audit_category cat', 'cat.id = plan.quality_audit_category_id', 'left');

    /* New Joins for Multiple Assigned Users */
    $this->db->join('tbl_quality_audit_plan_users pu', 'pu.audit_plan_id = plan.id', 'left');
    $this->db->join('tbl_user u', 'u.user_id = pu.user_id', 'left'); // Adjust table & column name if different

    // Conditions
    $this->db->where('plan.status', 1);
    $this->db->where('p.is_deleted', 0);

    /* Grouping & Ordering */
    $this->db->group_by('plan.id'); // Duplicate rows prevent karne ke liye
    $this->db->order_by('plan.id', 'DESC');

    $data['Project_QA_Plan'] = $this->db->get()->result_array();
    $this->load->view('tts_task/tts_task_add_view', $data);
}

	public function QualityAuditForm()
	{

		$data['QualityAuditCat'] = $this->CommonMdl->rawQueryObj("Select * From tbl_quality_audit_category WHERE status = 1 order by name asc");
		$data['QualityAuditUser'] = $this->CommonMdl->rawQueryObj("Select * From tbl_user WHERE user_status = 1 order by user_full_name asc");
		$this->load->view('tts_task/qulaity-audit-plan-form', $data);
	}

	public function getProjectsByCategory()
	{
		$category_id = $this->input->post('category_id'); // CodeIgniter (use $_POST['category_id'] for raw PHP)

		if (!empty($category_id)) {
			// 1. Projects Query
			$this->db->select('
        p.project_id, 
        p.project_title, 
        p.project_department_id, 
        p.executing_agency_id, 
        p.project_category_id,
        p.proposed_tentative_cost,
        p.physical_progress,
        dept.agency_name as lead_department_name,
        exec_agency.agency_name as executing_agency_name
    ');
			$this->db->from('tbl_project_quality_audit_category map');
			$this->db->join('tbl_project p', 'p.project_id = map.project_id');
			$this->db->join('tbl_agency dept', 'dept.agency_id = p.project_department_id', 'left');
			$this->db->join('tbl_agency exec_agency', 'exec_agency.agency_id = p.executing_agency_id', 'left');

			$this->db->where('map.category_id', $category_id);
			$this->db->where('map.status', 1);
			$this->db->where('p.is_deleted', 0);
			$projects = $this->db->get()->result_array();

			// 2. Quality Audit Category Steps Query
			$this->db->select('id, stage_number, step_name');
			$this->db->from('tbl_quality_audit_cat_step');
			$this->db->where('category_id', $category_id);
			$this->db->where('status', 1);
			$this->db->order_by('stage_number', 'ASC'); // Sequence order ke liye
			$steps = $this->db->get()->result_array();

			echo json_encode([
				'status' => 'success',
				'data' => $projects,
				'steps' => $steps
			]);
		} else {
			echo json_encode(['status' => 'error', 'data' => []]);
		}
	}

	// 1. UPDATE / SAVE AUDIT PLAN (Supports both Insert & Update)
	public function save_audit_plan()
	{
		$audit_plan_id = $this->input->post('audit_plan_id'); // Hidden input se aayega

		$this->form_validation->set_rules('quality_audit_category_id', 'Category', 'required');
		$this->form_validation->set_rules('project_id', 'Project', 'required');
		$this->form_validation->set_rules('audit_stage', 'Audit Stage', 'required');
		$this->form_validation->set_rules('user_id[]', 'Assigned Users', 'required');

		if ($this->form_validation->run() == FALSE) {
			echo json_encode([
				'status' => 'error',
				'message' => validation_errors()
			]);
			return;
		}

		$this->db->trans_start();

		$data = [
			'quality_audit_category_id' => $this->input->post('quality_audit_category_id'),
			'project_id'                => $this->input->post('project_id'),
			'audit_stage_id'            => $this->input->post('audit_stage'),
			'start_date'                => $this->input->post('start_date') ? $this->input->post('start_date') : NULL,
			'end_date'                  => $this->input->post('end_date') ? $this->input->post('end_date') : NULL,
			'status'                    => 1,
		];

		if (!empty($audit_plan_id)) {
			// UPDATE MODE
			$data['updated_by']   = $this->session->userdata('cv_user_id') ?? 1;
			$data['updated_date'] = date('Y-m-d H:i:s');
			
			$this->db->where('id', $audit_plan_id);
			$this->db->update('tbl_quality_audit_plan', $data);

			// Mapping Table se puraane Users delete karein taaki naye array se sync ho sake
			$this->db->where('audit_plan_id', $audit_plan_id)->delete('tbl_quality_audit_plan_users');
		} else {
			// INSERT MODE
			$data['created_by']   = $this->session->userdata('cv_user_id') ?? 1;
			$data['created_date'] = date('Y-m-d H:i:s');
			
			$this->db->insert('tbl_quality_audit_plan', $data);
			$audit_plan_id = $this->db->insert_id();
		}

		// Insert Multiple Users in Mapping Table
		$assigned_users = $this->input->post('user_id');
		if (!empty($assigned_users) && is_array($assigned_users)) {
			$user_batch_data = [];
			foreach ($assigned_users as $uid) {
				$user_batch_data[] = [
					'audit_plan_id' => $audit_plan_id,
					'user_id'       => $uid,
					'created_at'    => date('Y-m-d H:i:s')
				];
			}
			$this->db->insert_batch('tbl_quality_audit_plan_users', $user_batch_data);
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === TRUE) {
			$msg = !empty($this->input->post('audit_plan_id')) ? 'Quality Audit Plan updated successfully!' : 'Quality Audit Plan saved successfully!';
			echo json_encode(['status' => 'success', 'message' => $msg]);
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Failed to process request. Please try again.']);
		}
	}

// 2. FETCH DATA FOR EDIT (AJAX Response)
public function get_audit_plan_by_id()
{
    $id = $this->input->post('id');
    if (empty($id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
        return;
    }

    $plan = $this->db->get_where('tbl_quality_audit_plan', ['id' => $id])->row_array();
    
    if ($plan) {
        // Fetch assigned user IDs array
        $users = $this->db->select('user_id')->get_where('tbl_quality_audit_plan_users', ['audit_plan_id' => $id])->result_array();
        $plan['assigned_users'] = array_column($users, 'user_id');
        echo json_encode(['status' => 'success', 'data' => $plan]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data not found']);
    }
}

// 3. DELETE AUDIT PLAN (Soft Delete)
public function delete_audit_plan()
{
    $id = $this->input->post('id');
    if (!empty($id)) {
        // Soft delete plan
        $updated = $this->db->where('id', $id)->update('tbl_quality_audit_plan', ['status' => 0]);
        
        if ($updated) {
            echo json_encode(['status' => 'success', 'message' => 'Quality Audit Plan deleted successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete record.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID.']);
    }
}
}
