<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class Mom extends MY_Controller
{

    public function __construct()
    {
       
        parent::__Construct(); 
        $this->load->model('CustomMdl');
      
    }
    //Activity Status Chart 2022-08-26
 

    public function index()
    {
        $data = array();
       

              $meetingType =  $this->CommonMdl->getResult('tbl_meeting_type', '*', array('status' => 1,'is_deleted' =>'no'), array('col_name' => 'meeting_type_name', 'order' => 'asc'));
              $data['meetingType'] =  $meetingType;


              $CategoryType =  $this->CommonMdl->getResult('tbl_meeting_categories', '*', array('status' => 1), array('col_name' => 'name', 'order' => 'asc'));
              $data['CategoryType'] =  $CategoryType;

               $customQry = "SELECT tbl_meetings.*,tbl_meeting_type.meeting_type_name
			                 FROM tbl_meetings
                            LEFT JOIN tbl_meeting_type ON tbl_meetings.meeting_type = tbl_meeting_type.id
                            WHERE tbl_meetings.status='1' and  tbl_meetings.is_deleted='no' ORDER BY tbl_meetings.meeting_date DESC ";
                $data['meetingList'] = $this->CommonMdl->rawQuery($customQry);





		$sqlCount = "SELECT c.id AS category_id,c.name AS category_name,COUNT(m.id) AS total_meetings
					 FROM tbl_meeting_categories c	
					 LEFT JOIN tbl_meetings m 	ON m.category_type = c.id 
					 AND m.is_deleted = 'no'
					 GROUP BY c.id, c.name
					 ORDER BY c.id";
		$data['summaryCount'] = $this->CommonMdl->rawQuery($sqlCount);
		
		// privilege added by avlok on 08-07-2025
        $data['login_user_privilege'] = $this->CommonMdl->getRow('tbl_user_privilege', '*', array('user_id' => $this->session->userdata('cv_user_id')));
        // privilege added by avlok on 08-07-2025 ends here
		
		
        $this->load->view('mom/index', $data);
    }




        public function addEditMom() {
			
            $id        = $this->input->post('id');
            $operation = $this->input->post('operation');
			$document_name = '';

            // Common validation (you can move to form_validation)
            if (empty($this->input->post('meeting_type')) || empty($this->input->post('meeting_date'))) {
                echo json_encode(['status'=>0,'message'=>'All required fields must be filled']);
                exit;
            }
            
			
			$config['upload_path'] = 'uploads/rod/';
			$path = $config['upload_path'];

			$config['allowed_types'] = 'pdf';
			$config['max_size'] = 20480 ; // 20 MB
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			
			
			  if (!empty($_FILES['document']['name'])) {
                if (!$this->upload->do_upload('document')) {
                    echo json_encode(['status'=>0,'message'=>$this->upload->display_errors('', '')]);
					echo "aaaa";
                    exit;
                }
                $file = $this->upload->data();
                $document_name = $file['file_name'];
            }
			
		
            // Prepare data
            $data = [
                'meeting_type'         => $this->input->post('meeting_type'),
                'category_type'         => $this->input->post('category_type'),
                'meeting_date'         => $this->input->post('meeting_date'),
               // 'meeting_release_date' => $this->input->post('meeting_release_date'),
                'subject'              => $this->input->post('subject'),
                'remark'               => $this->input->post('remark'),
                'status'               => '1',
                'updated_on'           => date("Y-m-d H:i:s"),
                'updated_by'           => $this->session->userdata('cv_user_id'),
            ];
            if ($document_name) {
                $data['document'] = $document_name;
            }

            if ($operation === 'edit' && !empty($id)) {
                // Update
                $where = ['id' => $id];
                 $res = $this->CommonMdl->updateData($data,$where,'tbl_meetings');
                 echo json_encode(['status'=>1, 'message'=>'Meeting updated successfully.']);
            } else {
                // Insert
                $data['created_on'] = date("Y-m-d H:i:s");
                $data['created_by'] = $this->session->userdata('cv_user_id');
                $res = $this->CommonMdl->insertRow($data, 'tbl_meetings');
                echo json_encode(['status'=>1, 'message'=>'successfully added.']);
            }
            exit;
        }
		
		function filterMeetingData(){
			
			  $category_type   = $this->input->post('category_type');
			  $type   = $this->input->post('meetingType');
			  $date   = $this->input->post('meetingDate');
			  $rdate  = $this->input->post('releaseDate');
			  $subject= $this->input->post('subject');

			$this->db->select('m.*, t.meeting_type_name, c.name as category_name')
         ->from('tbl_meetings m')
         ->join('tbl_meeting_type t', 'm.meeting_type = t.id', 'left')
         ->join('tbl_meeting_categories c', 'm.category_type = c.id', 'left')
         ->where(['m.status' => 1, 'm.is_deleted' => 'no']);

			if ($type = $this->input->post('meetingType')){
                $this->db->where('m.meeting_type', $type);
			}

			if ($category_type = $this->input->post('category_type')){
                $this->db->where('m.category_type', $category_type);
			}
				
		
			if ($this->input->post('meetingDate')) {
				$date = date('Y-m-d', strtotime($this->input->post('meetingDate')));
				$this->db->where('m.meeting_date', $date);
			}
			
			
			if ($sub = $this->input->post('subject'))
				$this->db->like('m.subject', $sub);

			$this->db->order_by('m.id', 'DESC');
			$rows = $this->db->get()->result();
			
			$login_user_privilege = $this->CommonMdl->getRow('tbl_user_privilege', '*', array('user_id' => $this->session->userdata('cv_user_id')));

			  $html = '';
			  if ($rows) {
				  $count = 1;
				foreach ($rows as $meetingListData) {
				 $html .= '<tr>'
						. "<td>{$count}</td>"
						. "<td>{$meetingListData->category_name}</td>"
						. "<td>{$meetingListData->meeting_type_name}</td>"
						. "<td>{$meetingListData->subject}</td>"
						. "<td>" . date('d-M-Y', strtotime($meetingListData->meeting_date)) . "</td>"
						. '<td>'
						. '<div class="pdf-btn-view">';
					if (!empty($meetingListData->document)) {
						$html .= '<a href="' . base_url('uploads/rod/' . $meetingListData->document) . '" target="_blank" title="Click here to view PDF">'
							. '<i class="far fa-file-pdf"></i> View Document'
							. '</a>';
					}
					$html .= '</div>'
						. '</td>'
						. '<td>'
						. '<div class="act-edit-btn pdf-btn-view">';
					if ($login_user_privilege && $login_user_privilege->edit_mom == 1) { 
						$html .= '<a href="javascript:void(0)" class="editMomBtn text-success" '
						. 'data-meeting_id="' . htmlspecialchars($meetingListData->id, ENT_QUOTES, 'UTF-8') . '" '
						. 'data-category_type="' . htmlspecialchars($meetingListData->category_type, ENT_QUOTES, 'UTF-8') . '" '
						. 'data-meeting_type="' . htmlspecialchars($meetingListData->meeting_type, ENT_QUOTES, 'UTF-8') . '" '
						. 'data-meeting_date="' . htmlspecialchars($meetingListData->meeting_date, ENT_QUOTES, 'UTF-8') . '" '
						. 'data-meeting_release_date="' . htmlspecialchars($meetingListData->meeting_release_date, ENT_QUOTES, 'UTF-8') . '" '
						. 'data-subject="' . htmlspecialchars($meetingListData->subject, ENT_QUOTES, 'UTF-8') . '" '
						. 'data-remark="' . htmlspecialchars($meetingListData->remark, ENT_QUOTES, 'UTF-8') . '" '
						. 'data-document_url="' . base_url('uploads/rod/' . $meetingListData->document) . '">'
						. '<i class="fa fa-edit"></i>'
						. '</a>';
					}

					if ($login_user_privilege && $login_user_privilege->delete_mom == 1) { 
						$html .= '<a href="javascript:void(0)" class="deleteMeeting" onclick="deleteMeeting(' . (int)$meetingListData->id . ')" data-backdrop="static" '
						. 'data-keyboard="false" title="Delete Mom Type">'
						. '<i class="fa fa-trash color_red"></i>'
						. '</a>';
					}
					$html .= '</div>'
						. '</td>'
						. '</tr>';
				}
			  } else {
				$html = '<tr><td colspan="4">No records found.</td></tr>';
			  }

          echo $html;
		}

   
   
  
  public function deleteMeeting()
	{
		$data = array(
			'is_deleted' => 'yes',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);
		$data = $this->security->xss_clean($data);
		$res = $this->CommonMdl->updateData($data, array('id' => $this->input->post('id')), 'tbl_meetings');
		if ($res) {
			// Start Insert User activities in user audit log table
			$meeting = $this->CommonMdl->getRow('tbl_meetings', '*', array('id' => $this->input->post('id')));
			$user_audit_log_data = array(
				'action_on' => 'Meeting ',
				'action_type' => 'delete',
				'action' => 'You have deleted the activity ' . $meeting->subject . '.',
				'description' => json_encode((array) $meeting),
			);
			add_user_audit_log($user_audit_log_data);
			// End Insert User activities in user audit log table

			echo json_encode(['status' => 1, 'message' => 'Meeting Type deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}
  
  

 public function ManagemomType( $id = 0)
    {
		$data['category'] =  $this->CommonMdl->getResult('tbl_meeting_type', $clms = '*', array('is_deleted' => 'no'), array('col_name' => 'id', 'order' => 'asc'));
		if ($id != 0) {
			//echo $id; die;
			$data['edit_mom_type'] = $this->CommonMdl->getRow('tbl_meeting_type', '*', array('id' => $id));
			//echo $this->db->last_query(); die;
			if (empty($data['edit_mom_type'])) {
				redirect('mom/ManagemomType');
			}
		}

		 $CategoryType =  $this->CommonMdl->getResult('tbl_meeting_categories', '*', array('status' => 1), array('col_name' => 'name', 'order' => 'asc'));
        $data['CategoryType'] =  $CategoryType;
		// print_data($data);
		$this->load->view('mom/MomTypeAddEditView', $data);
        
    }  
	
	public function insertAndUpdateMomTypeData($category_id = 0)
	{
		if (isset($_POST['id']) && !empty($_POST['id'])) {
			$existing_category = $this->CommonMdl->getRow('tbl_meeting_type', '*', array('meeting_type_name' => $this->input->post('meeting_type_name'), 'id !=' => $this->input->post('id')));
			if (empty($existing_category)) {
				$data = array(
					'meeting_type_name' => trim($this->input->post('meeting_type_name')),
					'category_type' => trim($this->input->post('category_type')),
					'status' => $this->input->post('status'),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);
				
				$existing_category = $this->CommonMdl->getRow('tbl_meeting_type', '*', array('id' => $_POST['id']));

				$response = $this->CommonMdl->updateData($data, array('id' => $this->input->post('id')), 'tbl_meeting_type');

				if ($response) {

					// Start Insert User activities in user audit log table
					$action_count = 0;
					$user_audit_log_action = '';
					if ($existing_category->meeting_type_name != $data['meeting_type_name'] || $existing_category->status != $data['status']) {

						$break = '';
						$user_audit_log_action = ' fields ';

						if ($existing_category->meeting_type_name != $data['meeting_type_name']) {
							$user_audit_log_action .= $break . 'Name from ' . $existing_category->meeting_type_name . ' to ' . $data['meeting_type_name'] . ' ';
							$break = 'and ';
							$action_count++;
						}


						if ($existing_category->status != $data['status']) {
							$user_audit_log_action .= $break . 'Status from ' . (($existing_category->status == 1) ? 'Active' : 'Inactive') . ' to ' . (($data['status'] == 1) ? 'Active' : 'Inactive') . ' ';
							$break = 'and ';
							$action_count++;
						}

						$audit_log_msg = 'You have updated the ' . $user_audit_log_action . ' in the Category ' . $existing_category->meeting_type_name . '.';

						if ($action_count < 2) {
							$audit_log_msg = str_replace("fields", "", $audit_log_msg);
						}

						$user_audit_log_data = array(
							'action_on' => 'Category',
							'action_type' => 'update',
							'action' => $audit_log_msg,
							'description' => json_encode($existing_category),
						);
						add_user_audit_log($user_audit_log_data);
					}

					// End Insert User activities in user audit log table
					$message = 'Mom Type has been updated successfully.';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'Mom Type name already exists';
				$this->session->set_flashdata('meeting_type_name', $this->input->post('meeting_type_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		} else {

          if(!empty($this->input->post('meeting_type_name'))){
			$existing_category = $this->CommonMdl->getRow('tbl_meeting_type', '*', array('meeting_type_name' => trim($this->input->post('meeting_type_name') ?? '')));
			if (empty($existing_category)) {
				$data = array(
					'meeting_type_name' => trim($this->input->post('meeting_type_name') ?? ''),
					'category_type' => trim($this->input->post('category_type') ?? ''),
					'status' => $this->input->post('status'),
					'created_on' => date("Y-m-d H:i:s"),
					'updated_on' => date("Y-m-d H:i:s"),
					'updated_by' => $this->session->userdata('cv_user_id')
				);

				$response =  $this->CommonMdl->insertRow($data, 'tbl_meeting_type');

				if ($response) {

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'Mom Type',
						'action_type' => 'create',
						'action' => 'You have added new Mom Type ' . $data['meeting_type_name'] . '.',
						'description' => json_encode($data),
					);
					add_user_audit_log($user_audit_log_data);
					// End Insert User activities in user audit log table

					$message = 'Mom Type has been added successfully';
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				$message = 'Mom Type name already exists';
				$this->session->set_flashdata('meeting_type_name', $this->input->post('meeting_type_name'));
				$this->session->set_flashdata('is_error', 1);
			}
		  }
		}

		$this->session->set_flashdata('message', $message);
		redirect('mom/ManagemomType');
	}
	
	public function deleteMomType()
	{
		$data = array(
			'is_deleted' => 'yes',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);
		$data = $this->security->xss_clean($data);

		$res = $this->CommonMdl->updateData($data, array('id' => $this->input->post('id')), 'tbl_meeting_type');
		if ($res) {


			// Start Insert User activities in user audit log table
			$momType = $this->CommonMdl->getRow('tbl_meeting_type', '*', array('id' => $this->input->post('id')));
			$user_audit_log_data = array(
				'action_on' => 'MoM Type ',
				'action_type' => 'delete',
				'action' => 'You have deleted the activity ' . $momType->meeting_type_name . '.',
				'description' => json_encode((array) $momType),
			);
			add_user_audit_log($user_audit_log_data);
			// End Insert User activities in user audit log table

			echo json_encode(['status' => 1, 'message' => 'Mom Type deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}


	}

public function getMeetingTypeByCategory()
{
    $category = $this->input->post('category_type');
    
    // Example: fetch meeting types according to category
    $meetingTypes = $this->CommonMdl->getResult('tbl_meeting_type','*', ['category_type' => $category]);

    echo json_encode($meetingTypes);
}






}

//Meeting function end here