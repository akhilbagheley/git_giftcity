<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

defined('BASEPATH') or exit('Not direct script access allowed');

class  Usersmaster extends MY_Controller
{

	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			redirect('login');
		}
		isUserLoggedIn();
		$this->load->model('CustomMdl');
	}



      public function Users()
	{
		$data['agencies'] =  $this->CommonMdl->getResult('tbl_agency');

		if ($this->input->get('q')) {
			$sql = " SELECT u.*,ud.designation_name, ud.gift_level
					FROM tbl_user u
					LEFT JOIN tbl_user_designation ud ON ud.id = u.user_designation_id AND ud.is_deleted = 0
					WHERE  u.user_delete_status = 'no' AND u.agency_id = $this->session->userdata('cv_agency_id')
					ORDER BY u.user_id DESC
				";
			$data['users'] = $this->CommonMdl->rawQueryObj($sql);

			foreach ($data['users'] as $key => $user) {
				$agency = $this->CommonMdl->getRow('tbl_agency', 'agency_name', array('agency_id' => $user->agency_id));
				$data['users'][$key]->agency_id = $agency->agency_name;

				$createdBy = $this->CommonMdl->getRow('tbl_user', 'user_name', array('user_id' => $user->created_by));
				$data['users'][$key]->createdby = $createdBy->user_name;
			}
			$html['_html'] = $this->load->view('masters/ajax/UserListAjax', $data, true);
			return $this->output->set_content_type('application/json')->set_output(json_encode($html));
			//print_data($data['users']);
		} else {
			//print_data($this->session->userdata());
			if ($this->session->userdata('cv_tts_role_id') == 1) {

			$sql = " SELECT u.*,ud.designation_name, ud.gift_level
					FROM tbl_user u
					LEFT JOIN tbl_user_designation ud ON ud.id = u.user_designation_id AND ud.is_deleted = 0
					WHERE u.user_type = 'cv' AND u.user_delete_status = 'no'
					ORDER BY u.user_id DESC
				";
			} else {

			$sql = " SELECT u.*,ud.designation_name, ud.gift_level
					FROM tbl_user u
					LEFT JOIN tbl_user_designation ud ON ud.id = u.user_designation_id AND ud.is_deleted = 0
					WHERE u.user_type = 'cv' AND u.user_delete_status = 'no' AND u.agency_id = $this->session->userdata('cv_agency_id')
					ORDER BY u.user_id DESC
				";
			}


			

				$data['users'] = $this->CommonMdl->rawQueryObj($sql);



			foreach ($data['users'] as $key => $user) {
				$agency = $this->CommonMdl->getRow('tbl_agency', 'agency_name', array('agency_id' => $user->agency_id));
				$data['users'][$key]->agency_id = $agency->agency_name;

				$createdBy = $this->CommonMdl->getRow('tbl_user', 'user_name', array('user_id' => $user->created_by));
				$data['users'][$key]->createdby = $createdBy->user_name;
			}

		}
		$this->load->view('users-master/UserListView', $data);
	}

	public function insertAndUpdateUserData($user_id = 0)
	{
		if (isset($_POST['user_submit']) && !empty($_POST['user_submit'])) {
			if (isset($_FILES['user_image'])) {
				$user_image = '';
				$this->upload->initialize(set_upload_options(PROFILE_IMAGE));
				if ($this->upload->do_upload('user_image')) {
					$user_image = $this->upload->data();
				}
			}

			$data = array(
				'agency_id' => $this->input->post('agency_id'),
				'user_full_name' => trim($this->input->post('user_full_name')),
				'user_name' => trim($this->input->post('user_name')),
				'user_email' => trim($this->input->post('user_email')),
				'user_mobile' => trim($this->input->post('user_mobile')),
				'user_password' => md5($this->input->post('user_password')),
				'user_designation_id' => trim($this->input->post('user_designation_id')),
				'user_image' => isset($user_image['file_name']) ? $user_image['file_name'] : '',
				'show_all_pro' => $this->input->post('show_all_pro'),
				'auto_update_projects' => $this->input->post('auto_update_projects'),
				'user_status' => $this->input->post('user_status'),
				'created_on' => date("Y-m-d H:i:s"),
				'updated_on' => date("Y-m-d H:i:s"),
				'created_by' => $this->session->userdata('cv_user_id'),
				'updated_by' => $this->session->userdata('cv_user_id')
			);

			if (isset($_POST['user_id']) && !empty($_POST['user_id'])) {
				if (isset($_POST['tts_admin']) && !empty($_POST['tts_admin'])) {
					$data['tts_role_id'] = $this->input->post('tts_admin');
				}
			} else {
				$data['tts_role_id'] = ($this->input->post('tts_admin')) ? $this->input->post('tts_admin') : '2';
			}


			$privilageData = $this->getPrivilegeData();
            $privilageData['user_id'] = $this->input->post('user_id');


			if (isset($_POST['user_id']) && !empty($_POST['user_id'])) {

				//Update
				unset($data['created_by']);
				if (empty($data['user_image'])) {
					unset($data['user_image']);
				}
				if (empty($this->input->post('user_password'))) {
					unset($data['user_password']);
				}
				unset($data['created_on']);

				$exisiting_projects = $this->CommonMdl->getResultArray('tbl_user_project', 'project_id', array('user_id' => $this->input->post('user_id')), '');
				$exist_project = array();
				foreach ($exisiting_projects as $key => $value) {
					$exist_project[] = $value['project_id'];
				}

				$delete = $this->CommonMdl->deleteRecord('tbl_user_project', array('user_id' => $this->input->post('user_id')));
				if ($delete) {
					$user_projects_data = array();
					$new_project_ids = array();
					$projects = $this->input->post('project_id');
					// print_data($projects);
					if (!empty($projects)) {
						foreach ($projects as $key => $value) {
							$new_project_ids[] = (int) $value;
							$user_projects_data[] = array(
								'user_id' => $this->input->post('user_id'),
								'project_id' => $value,
								'allowed_status' => 1
							);
						}
						$response2 = $this->CommonMdl->insertinBatch($user_projects_data, 'tbl_user_project');
					}
					$user_detail = $this->CommonMdl->getRow('tbl_user', '*', array('user_id' => $this->input->post('user_id')));

					
					$response1 = $this->CommonMdl->updateData($data, array('user_id' => $this->input->post('user_id')), 'tbl_user');

					$count = $this->CommonMdl->fetchNumRows('tbl_user_privilege', array('user_id' => $this->input->post('user_id')), '');

					if ($this->input->post('user_id') != $this->session->userdata('cv_user_id')) {

						if ($count > 0) {
							$this->CommonMdl->updateData($privilageData, array('user_id' => $this->input->post('user_id')), 'tbl_user_privilege');
						} else {
							$this->CommonMdl->insertRow($privilageData, 'tbl_user_privilege');
						}
					}

					if ($response1) {

						// Start Insert User activities in user audit log table
						$action_count = 0;
						$user_audit_log_action = '';
						if ($user_detail->agency_id != $data['agency_id'] || $user_detail->user_full_name != $data['user_full_name'] || $user_detail->user_name != $data['user_name'] || $user_detail->user_email != $data['user_email']  || $user_detail->user_mobile != $data['user_mobile']   || $user_detail->user_designation != $data['user_designation']  || $user_detail->user_status != $data['user_status'] || !empty($this->input->post('user_password')) || isset($data['user_image']) || !empty(array_diff($exist_project, $new_project_ids))  || !empty(array_diff($new_project_ids, $exist_project))) {
							$break = '';
							$user_audit_log_action = ' fields ';


							if ($user_detail->user_full_name != $data['user_full_name']) {

								$user_audit_log_action .= $break . 'Full name from ' . $user_detail->user_full_name . ' to ' . $data['user_full_name'] . ' ';
								$break = 'and ';
								$action_count++;
							}

							if ($user_detail->user_name != $data['user_name']) {
								$user_audit_log_action .= $break . 'username from ' . $user_detail->user_name . ' to ' . $data['user_name'] . ' ';
								$break = 'and ';
								$action_count++;
							}

							if ($user_detail->user_email != $data['user_email']) {
								$user_audit_log_action .= $break . 'email from ' . $user_detail->user_email . ' to ' . $data['user_email'] . ' ';
								$break = 'and ';
								$action_count++;
							}

							if ($user_detail->user_mobile != $data['user_mobile']) {
								$user_audit_log_action .= $break . 'mobile from ' . $user_detail->user_mobile . ' to ' . $data['user_mobile'] . ' ';
								$break = 'and ';
								$action_count++;
							}


							if ($user_detail->user_designation != $data['user_designation']) {
								$user_audit_log_action .= $break . 'Designation from ' . $user_detail->user_designation . ' to ' . $data['user_designation'] . ' ';
								$break = 'and ';
								$action_count++;
							}


							if ($user_detail->agency_id != $data['agency_id']) {
								$existing_agency = $this->CommonMdl->getRow('tbl_agency', 'agency_name', array('agency_id' => $user_detail->agency_id));

								$new_agency = $this->CommonMdl->getRow('tbl_agency', 'agency_name', array('agency_id' => $data['agency_id']));

								$user_audit_log_action .= $break . 'agency from ' . $existing_agency->agency_name . ' to ' . $new_agency->agency_name . ' ';
								$break = 'and ';
								$action_count++;
							}

							if ($user_detail->user_status != $data['user_status']) {
								$user_audit_log_action .= $break . 'status from ' . (($user_detail->user_status == 1) ? 'Active' : 'Inactive') . ' to ' . (($data['user_status'] == 1) ? 'Active' : 'Inactive') . ' ';
								$break = 'and ';
								$action_count++;
							}

							if (isset($data['user_image'])) {

								$user_audit_log_action .= $break . 'profile image ';
								$break = 'and ';
								$action_count++;
							}


							if (array_diff($exist_project, $new_project_ids)) {

								$project_names = $this->CommonMdl->getUserProjectNames(array_diff($exist_project, $new_project_ids));
								$names = '';
								// print_data($project_names);
								foreach ($project_names as $key => $value) {
									$connecter = ', ';
									$names = ($names != "") ? $names . $connecter . $value['project_title'] : $value['project_title'];
								}

								if (count(array_diff($exist_project, $new_project_ids)) < 2) {
									$user_audit_log_action .= $break . $names . ' is deleted in the project ';
								} else {
									$user_audit_log_action .= $break . $names . ' are deleted in the project ';
								}
								$break = 'and ';
								$action_count++;
							}

							if (array_diff($new_project_ids, $exist_project)) {
								$project_names = $this->CommonMdl->getUserProjectNames(array_diff($new_project_ids, $exist_project));
								$names = '';
								foreach ($project_names as $key => $value) {
									$connecter = ', ';
									$names = ($names != "") ? $names . $connecter . $value['project_title'] : $value['project_title'];
								}
								if (count(array_diff($new_project_ids, $exist_project)) < 2) {
									$user_audit_log_action .= $break . $names . ' is added in the project ';
								} else {
									$user_audit_log_action .= $break . $names . ' are added in the project ';
								}

								$break = 'and ';
								$action_count++;
							}

							if (!empty($this->input->post('user_password'))) {

								$user_audit_log_action .= $break . 'Password is changed ';
								$break = 'and ';
								$action_count++;
							}


							if ($_POST['user_id'] == $this->session->userdata('cv_user_id')) {
								$user_audit_log_action = 'You have updated the ' . $user_audit_log_action . 'in your profile ';
							} else {
								$user_audit_log_action = 'You have updated the ' . $user_audit_log_action . 'in the profile of ' . $data['user_full_name'];
							}


							if ($action_count < 2) {
								$user_audit_log_action = str_replace("fields", "", $user_audit_log_action);
							}

							$user_audit_log_data = array(
								'action_on' => 'User',
								'action_type' => 'update',
								'action' =>  $user_audit_log_action,
								'description' => json_encode($user_detail),
							);

							add_user_audit_log($user_audit_log_data);
						}


						// End Insert User activities in user audit log table



						$message = 'User has been updated successfully';
					} else {
						$message = 'Something Went Wrong';
					}
				} else {
					$message = 'Something Went Wrong';
				}
			} else {
				//Insert

				$last_insert_id =  $this->CommonMdl->insertRow($data, 'tbl_user');
				if ($last_insert_id) {
					$privilageData['user_id'] = $last_insert_id;
				}

				//print_data($privilageData);

				$this->CommonMdl->insertRow($privilageData, 'tbl_user_privilege');
				$user_projects_data = array();
				$projects = $this->input->post('project_id');
				if (!empty($projects)) {
					foreach ($projects as $key => $value) {
						$user_projects_data[] = array(
							'user_id' => $last_insert_id,
							'project_id' => $value
						);
					}

					$response = $this->CommonMdl->insertinBatch($user_projects_data, 'tbl_user_project');
				}
				if ($response) {
					$message = 'User has been added successfully.';

					// Start Insert User activities in user audit log table
					$user_audit_log_data = array(
						'action_on' => 'User',
						'action_type' => 'create',
						'action' => 'You have added new user ' . $data['user_full_name'] . '.',
						'description' => json_encode($data),
					);

					add_user_audit_log($user_audit_log_data);
					// End Insert User activities in user audit log table

				} else {
					$message = 'Something Went Wrong';
					$message = 'User has been added successfully.';
				}
			}
			$this->session->set_flashdata('message', $message);
			redirect('Usersmaster/insertAndUpdateUserData/' . encrypt($_POST['user_id']));
		} else {
			

			$data['agencies'] =  $this->CommonMdl->getResult('tbl_agency');
			if (decrypt($user_id) != '' && decrypt($user_id) != 0) {
				$u_id = decrypt($user_id);
				$data['user_privilege'] = $this->CommonMdl->getRow('tbl_user_privilege', '*', array('user_id' => decrypt($user_id)));
				$customQry = "SELECT tbl_project_fund_milestone_approver.project_id, tbl_project.project_title FROM tbl_project_fund_milestone_approver
					LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_fund_milestone_approver.project_id
					WHERE tbl_project_fund_milestone_approver.is_delete=0 AND tbl_project_fund_milestone_approver.approver_id=$u_id GROUP BY tbl_project_fund_milestone_approver.project_id";
				$data['user_pro_mile_approver'] = $this->CommonMdl->rawQueryObj($customQry);

				$data['user'] = $this->CommonMdl->getRow('tbl_user', '*', array('user_id' => decrypt($user_id)));
				$data['agency_name'] = $this->CommonMdl->getRow('tbl_agency', 'agency_name', array('agency_id' => $data['user']->agency_id));
				$user_projects = array();
				$user_projectsdata = $this->CommonMdl->getResult('tbl_user_project', '*', array('user_id' => decrypt($user_id)));

				
				$projects_data = [];
				$agency_id = $data['user']->agency_id ?? null;
				$show_all = $data['user']->show_all_pro ?? 0;
				$is_admin = userPermission('tts_admin') == 1;

				$base_sql = "SELECT tbl_project.* FROM tbl_project_agency
             				 RIGHT JOIN tbl_project ON tbl_project.project_id = tbl_project_agency.project_id";

				$where_clauses = [];

				if (!$show_all) {
					$where_clauses[] = "tbl_project_agency.agency_id = " . (int)$agency_id;
				}

				if (!$is_admin) {



					$where_clauses[] = "tbl_project.project_status=1";
				}

				if (!empty($where_clauses)) {
					$base_sql .= " WHERE " . implode(" AND ", $where_clauses);
				}

				$base_sql .= " GROUP BY tbl_project.project_id ";

				$projects_data = $this->CommonMdl->rawQueryObj($base_sql);

				$createdBy = $this->CommonMdl->getRow('tbl_user', 'user_name', array('user_id' => $data['user']->created_by));

				$data['user']->createdby = $createdBy->user_name;

				foreach ($user_projectsdata as $key => $value) {
					$user_projects[$key] = $value->project_id;
				}

				$data['agency_projects'] = $projects_data;

				$data['user_projects'] = array_unique($user_projects);

				if (empty($data['user'])) {
					redirect('Usersmaster/insertAndUpdateUserData');
				}
			}

			$data['login_user_privilege'] = $this->CommonMdl->getRow('tbl_user_privilege', '*', array('user_id' => $this->session->userdata('cv_user_id')));
			$data['user_designation'] = $this->CommonMdl->getResult('tbl_user_designation', '*', array('is_deleted' => 0));

			$this->load->view('users-master/UserAddView', $data);
		}
	}

	public function deleteUser()
	{
		//print_data($_POST);
		$data = array(
			'user_delete_status' => 'yes',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);

		//$data = $this->security->xss_clean($data);
		$res = $this->CommonMdl->updateData($data, array('user_id' => $this->input->post('user_id')), 'tbl_user');

		if ($res) {

			// Start Insert User activities in user audit log table
			$username = '';
			$userdetail = $this->CommonMdl->getRow('tbl_user', '*', array('user_id' => $this->input->post('user_id')));
			if ($userdetail) {
				$username = $userdetail->user_full_name;
			}

			$user_audit_log_action = 'You have deleted the user ' . $username . '.';

			$user_audit_log_data = array(
				'action_on' => 'User',
				'action_type' => 'delete',
				'action' =>  $user_audit_log_action,
				'description' => json_encode($userdetail),
			);

			add_user_audit_log($user_audit_log_data);
			// End Insert User activities in user audit log table

			echo json_encode(['status' => 1, 'message' => 'User deleted successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}


    public function agencyProjectsAjax()
	{
		$this->load->model('CustomMdl');
		$agency_id = $this->input->post('agency_id');
		$show_all_pro = $this->input->post('show_all_pro');
		
		$projects_data =  $this->CustomMdl->getAgencyProject($agency_id, $show_all_pro);
		
		if (count($projects_data)) {
			echo json_encode($projects_data);
		} else {
			echo 0;
		}
	}


    public function check_unique()
	{

		//print_data($_POST);

		$cond = '';

		if ($this->input->post('user_email') && $this->input->post('user_id') == '') {

			$cond = array('user_email' => $this->input->post('user_email'));
		} else if ($this->input->post('user_email') && $this->input->post('user_id') != '') {

			$cond = array('user_email' => $this->input->post('user_email'), 'user_id!=' => $this->input->post('user_id'));
		} else if ($this->input->post('user_mobile') && $this->input->post('user_id') == '') {

			$cond = array('user_mobile' => $this->input->post('user_mobile'));
		} else if ($this->input->post('user_mobile') && $this->input->post('user_id') != '') {

			$cond = array('user_mobile' => $this->input->post('user_mobile'), 'user_id!=' => $this->input->post('user_id'));
		} else if ($this->input->post('user_name') && $this->input->post('user_id') == '') {

			$cond = array('user_name' => $this->input->post('user_name'));
		} else if ($this->input->post('user_name') && $this->input->post('user_id') != '') {

			$cond = array('user_name' => $this->input->post('user_name'), 'user_id!=' => $this->input->post('user_id'));
		}

		$res = $this->CommonMdl->fetchNumRows('tbl_user', $cond, '');

		if ($res > 0) {
			echo "1";
		} else {
			echo "2";
		}
	}





        public function UserDistrictMapping() {

                $data['users'] =$this->CommonMdl->getResult('tbl_user', $clms = '*', $whr = array('user_delete_status'=>'no'), array('col_name' => 'user_full_name', 'order' => 'acs'));
                $data['districts'] = $this->CommonMdl->getResult('tbl_districts', $clms = '*', $whr = '', array('col_name' => 'district_name ', 'order' => 'acs'));

                $this->load->view('users-master/user-district-mapping.php', $data);
        }

         public function UserDistrictMappingList()
            {
            $userId = $this->session->userdata('cv_user_id');
                $whereCondi = '';
                //==================Apply Search Filter ==========================
            
               
                $whereCondi .= " AND tbl_user_district_mapping.is_deleted = 0";
                    $sqlUserProject = "SELECT tbl_user_district_mapping.*,tbl_districts.district_name,tbl_user.user_full_name as officer_name, 
                                    tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation , 
                                     tbl_user.user_email ,  tbl_user.user_mobile
                                    FROM tbl_user_district_mapping 
                                    JOIN tbl_user on tbl_user.user_id = tbl_user_district_mapping.user_id
                                    JOIN tbl_districts on tbl_districts.id = tbl_user_district_mapping.district_id
                                    WHERE  1  $whereCondi
                                    ORDER BY tbl_user_district_mapping.id DESC";    
            // echo $sqlUserProject;
                $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
                //print_data($data);die;
                return  $this->load->view('users-master/user-list-district-mapping', $data);

            }


        public function addUserDistrictMapping() { 
                if($this->input->post()) {
                     $this->load->library('form_validation');
                        $this->form_validation->set_rules('district_id', 'District', 'trim|required|integer');
                        $this->form_validation->set_rules('user_id', 'User', 'trim|required|integer');

                        if ($this->form_validation->run() == FALSE) {
                            echo json_encode([
                                'status' => '0',
                                'message' => validation_errors()
                            ]);
                            return;
                        }
                    $user_id = $this->input->post('user_id');
                    $district_id = $this->input->post('district_id');
                    $data = [
                        'user_id' => $user_id,
                        'district_id' => $district_id,
                        'created_on' => date("Y-m-d H:i:s"),
                        'updated_on' => date("Y-m-d H:i:s"),
                        'created_by' => $this->session->userdata('cv_user_id'),
                        'updated_by' => $this->session->userdata('cv_user_id')
                    ];
                    $inserted =  $this->CommonMdl->insertRow($data, 'tbl_user_district_mapping');
                      if ($inserted) {
                            echo json_encode(['status' => '1']);
                        } else {
                            echo json_encode(['status' => '0', 'message' => 'Database insert failed.']);
                        }
                  
                }
               
        }


        public function deleteUserDistrictMapping($id)
         {
            $userId = $this->session->userdata('cv_user_id');
            if ($this->input->is_ajax_request()) {
                $id = (int)$id;
                $data = [
                  'is_deleted' => 1,
                    'updated_on' => date("Y-m-d H:i:s"),
                    'updated_by' =>$userId,
                ];
                $this->db->where('id', $id);
                $this->db->update('tbl_user_district_mapping', $data);

                echo json_encode(['status' => '1', 'message' => 'Deleted successfully']);
            } else {
                show_404(); // or redirect if needed
            }
        } 
        
        
        public function statusUpdateUserDistrictMapping(){
                $id = $this->input->post('id');
                $currentStatus = $this->input->post('status');

                $newStatus = ($currentStatus == 1) ? 0 : 1;

                $this->db->where('id', $id);
                $updated = $this->db->update('tbl_user_district_mapping', ['status' => $newStatus]);

                if($updated){
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false]);
                }
        }

      
		public function privialgeModal()
	{
		$user_id = $this->input->post('user_id');
		$data['user_privilege'] = $this->CommonMdl->getRow('tbl_user_privilege', '*', array('user_id' => $user_id));
		$data['login_user_privilege'] = $this->CommonMdl->getRow('tbl_user_privilege', '*', array('user_id' => $this->session->userdata('cv_user_id')));
		$data['user'] = $this->CommonMdl->getRow('tbl_user', '*', array('user_id' => $user_id));
		$data['agency_name'] = $this->CommonMdl->getRow('tbl_agency', 'agency_name', array('agency_id' => $data['user']->agency_id));
		$customQry = "SELECT tbl_project_fund_milestone_approver.project_id, tbl_project.project_title FROM tbl_project_fund_milestone_approver
			LEFT JOIN tbl_project ON tbl_project.project_id = tbl_project_fund_milestone_approver.project_id
			WHERE tbl_project_fund_milestone_approver.is_delete=0 AND tbl_project_fund_milestone_approver.approver_id=$user_id GROUP BY tbl_project_fund_milestone_approver.project_id";
		$data['user_pro_mile_approver'] = $this->CommonMdl->rawQueryObj($customQry);

		//print_data($data['login_user_privilege']);
		$html['_html'] = $this->load->view('users-master/UserPrivilegeAjax', $data, true);
		return $this->output->set_content_type('application/json')->set_output(json_encode($html));
	}


	
	public function assignUserPrivialge()
	{


		$data = array(
			'tts_role_id' => ($this->input->post('tts_admin')) ? $this->input->post('tts_admin') : '2',
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id')
		);
		//$data = $this->security->xss_clean($data);
		//	print_data($data);
		$this->CommonMdl->updateData($data, array('user_id' => $this->input->post('user_id')), 'tbl_user');
		//Data array for privilage

		$privilageData = $this->getPrivilegeData();
        $privilageData['user_id'] = $this->input->post('user_id');

		


		$count = $this->CommonMdl->fetchNumRows('tbl_user_privilege', array('user_id' => $this->input->post('user_id')), '');

		if ($count > 0) {
			$res = $this->CommonMdl->updateData($privilageData, array('user_id' => $this->input->post('user_id')), 'tbl_user_privilege');
		} else {
			$res = $this->CommonMdl->insertRow($privilageData, 'tbl_user_privilege');
		}

		if ($res) {
			echo json_encode(['status' => 1, 'message' => 'Privilege updated successfully.']);
			exit;
		} else {
			echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
			exit;
		}
	}
        
	private function getPrivilegeData()
	{
		return array(
			'add_task' => $this->input->post('add_task') ?: '0',
			'edit_task' => $this->input->post('edit_task') ?: '0',
			'delete_task' => $this->input->post('delete_task') ?: '0',

			'add_activity' => $this->input->post('add_activity') ?: '0',
			'edit_activity' => $this->input->post('edit_activity') ?: '0',
			'delete_activity' => $this->input->post('delete_activity') ?: '0',

			'add_update_project_plan' => $this->input->post('add_update_project_plan') ?: '0',
			'update_physical_progress' => $this->input->post('update_physical_progress') ?: '0',
			'increase_progress' => $this->input->post('increase_progress') ?: '0',
			'decrease_progress' => $this->input->post('decrease_progress') ?: '0',

			'add_agency' => $this->input->post('add_agency') ?: '0',
			'update_agency' => $this->input->post('update_agency') ?: '0',
			'delete_agency' => $this->input->post('delete_agency') ?: '0',

			'add_project' => $this->input->post('add_project') ?: '0',
			'update_project' => $this->input->post('update_project') ?: '0',
			'update_project_feature' => $this->input->post('update_project_feature') ?: '0',
			'delete_project' => $this->input->post('delete_project') ?: '0',

			'add_project_oth_dependencies' => $this->input->post('add_project_oth_dependencies') ?: '0',
			'add_project_location_coordinate' => $this->input->post('add_project_location_coordinate') ?: '0',
			'add_project_contact_info' => $this->input->post('add_project_contact_info') ?: '0',
			'add_project_dependencies' => $this->input->post('add_project_dependencies') ?: '0',
			'add_fund_breakup' => $this->input->post('add_fund_breakup') ?: '0',
			'add_project_work_process' => $this->input->post('add_project_work_process') ?: '0',
			'add_project_tender' => $this->input->post('add_project_tender') ?: '0',
			'add_project_tech_adminstrative' => $this->input->post('add_project_tech_adminstrative') ?: '0',
			'add_project_land_acquisition' => $this->input->post('add_project_land_acquisition') ?: '0',
			'add_project_detailed_report' => $this->input->post('add_project_detailed_report') ?: '0',
			'add_project_approval' => $this->input->post('add_project_approval') ?: '0',

			'add_user' => $this->input->post('add_user') ?: '0',
			'update_user' => $this->input->post('update_user') ?: '0',
			'delete_user' => $this->input->post('delete_user') ?: '0',

			'add_stage' => $this->input->post('add_stage') ?: '0',
			'update_stage' => $this->input->post('update_stage') ?: '0',

			'add_category' => $this->input->post('add_category') ?: '0',
			'update_category' => $this->input->post('update_category') ?: '0',
			'delete_category' => $this->input->post('delete_category') ?: '0',

			'create_tts_task' => $this->input->post('create_tts_task') ?: '0',
			'update_tts_task' => $this->input->post('update_tts_task') ?: '0',
			'delete_tts_task' => $this->input->post('delete_tts_task') ?: '0',

			'add_dms' => $this->input->post('add_dms') ?: '0',
			'view_dms' => $this->input->post('view_dms') ?: '0',

			'tts_admin' => $this->input->post('tts_admin') ?: '2',

			'add_update_milestone' => $this->input->post('add_update_milestone') ?: '0',
			'add_update_invoice' => $this->input->post('add_update_invoice') ?: '0',
			'approve_reject_invoice' => $this->input->post('approve_reject_invoice') ?: '0',

			'add_tp_qa_plan' => $this->input->post('add_tp_qa_plan') ?: '0',
			'edit_tp_qa_plan' => $this->input->post('edit_tp_qa_plan') ?: '0',
			'delete_tp_qa_plan' => $this->input->post('delete_tp_qa_plan') ?: '0',
			'add_tp_qa_category' => $this->input->post('add_tp_qa_category') ?: '0',
			'add_tp_qa_map_project_cat' => $this->input->post('add_tp_qa_map_project_cat') ?: '0',

			'add_tpi' => $this->input->post('add_tpi') ?: '0',
			'delete_tpi' => $this->input->post('delete_tpi') ?: '0',

			'view_report' => $this->input->post('view_report') ?: '0',
			'download_report' => $this->input->post('download_report') ?: '0',

			'view_mom' => $this->input->post('view_mom') ?: '0',
			'add_mom' => $this->input->post('add_mom') ?: '0',
			'edit_mom' => $this->input->post('edit_mom') ?: '0',
			'delete_mom' => $this->input->post('delete_mom') ?: '0',
			'view_delay_monitoring' => $this->input->post('view_delay_monitoring') ?: '0',
			'add_delay_monitoring_remark' => $this->input->post('add_delay_monitoring_remark') ?: '0',

			'view_map' => $this->input->post('view_map') ?: '0',

			'add_default_kml' => $this->input->post('add_default_kml') ?: '0',
			'edit_default_kml' => $this->input->post('edit_default_kml') ?: '0',
			'delete_default_kml' => $this->input->post('delete_default_kml') ?: '0',
			'project_list' => $this->input->post('project_list') ?: '0',

			'csr_menu' => $this->input->post('csr_menu') ?: '0',
			'csr_add_item' => $this->input->post('csr_add_item') ?: '0',
			'csr_edit_item' => $this->input->post('csr_edit_item') ?: '0',
			'csr_item_list' => $this->input->post('csr_item_list') ?: '0',
			'csr_sponser_list' => $this->input->post('csr_sponser_list') ?: '0',
			'csr_contactus_list' => $this->input->post('csr_contactus_list') ?: '0',

			'add_kml_category' => $this->input->post('add_kml_category') ?: '0',
			'edit_kml_category' => $this->input->post('edit_kml_category') ?: '0',
			'delete_kml_category' => $this->input->post('delete_kml_category') ?: '0',

			'raised_demand' => $this->input->post('raised_demand') ?: '0',
			'edit_raised_demand' => $this->input->post('edit_raised_demand') ?: '0',
			'delete_raised_demand' => $this->input->post('delete_raised_demand') ?: '0',
			'process_demand' => $this->input->post('process_demand') ?: '0',
			'edit_process_demand' => $this->input->post('edit_process_demand') ?: '0',
			'demand_view_demand_summary' => $this->input->post('demand_view_demand_summary') ?: '0',
			'edit_raise_process_demand_summary' => $this->input->post('edit_raise_process_demand_summary') ?: '0',
			'view_demand' => $this->input->post('view_demand') ?: '0',

			'inspection' => $this->input->post('inspection') ?: '0',
			'add_new_inspection' => $this->input->post('add_new_inspection') ?: '0',
			'allotted_inspection' => $this->input->post('allotted_inspection') ?: '0',
			'submit_inspection_report' => $this->input->post('submit_inspection_report') ?: '0',
			'project_wise_inspection_summary' => $this->input->post('project_wise_inspection_summary') ?: '0',
			'officer_wise_inspection_summary' => $this->input->post('officer_wise_inspection_summary') ?: '0',
			'action_taken_inspection' => $this->input->post('action_taken_inspection') ?: '0',
			'action_taken_approval_inspection' => $this->input->post('action_taken_approval_inspection') ?: '0',
			'action_taken_inspection_review' => $this->input->post('action_taken_inspection_review') ?: '0',
			'action_taken_closure' => $this->input->post('action_taken_closure') ?: '0',

			'view_photo_video' => $this->input->post('view_photo_video') ?: '0',
			'upload_photo_video' => $this->input->post('upload_photo_video') ?: '0',
			'edit_photo_video' => $this->input->post('edit_photo_video') ?: '0',
			'delete_photo_video' => $this->input->post('delete_photo_video') ?: '0',

			'view_bhumipoojan' => $this->input->post('view_bhumipoojan') ?: '0',
			'add_bhumipoojan' => $this->input->post('add_bhumipoojan') ?: '0',
			'edit_bhumipoojan' => $this->input->post('edit_bhumipoojan') ?: '0',
			'delete_bhumipoojan' => $this->input->post('delete_bhumipoojan') ?: '0',

			'dashboard' => $this->input->post('dashboard') ?: '0',
			'officer_dashboard' => $this->input->post('officer_dashboard_menu') ?: '0',

			'project_remarks' => $this->input->post('project_remarks') ?: '0',
			'project_docuemnts' => $this->input->post('project_docuemnts') ?: '0',
			'project_photos' => $this->input->post('project_photos') ?: '0',
			'project_nocs' => $this->input->post('project_nocs') ?: '0',
			'project_is_critical_input' => $this->input->post('project_is_critical_input') ?: '0',

			'manuals' => $this->input->post('manuals') ?: '0',
			'daily_status_report' => $this->input->post('daily_status_report') ?: '0',
			'project_photos_notification' => $this->input->post('project_photos_notification') ?: '0',

			'add_project_review_menu' => $this->input->post('add_project_review_menu') ?: '0',
			'add_project_review_comment' => $this->input->post('add_project_review_comment') ?: '0',
			'mark_for_review' => $this->input->post('mark_for_review') ?: '0',
			'verify_project_plan' => $this->input->post('verify_project_plan') ?: '0',

			'add_review_remark' => $this->input->post('add_review_remark') ?: '0',
			'edit_review_remark' => $this->input->post('edit_review_remark') ?: '0',
			'delete_review_remark' => $this->input->post('delete_review_remark') ?: '0',

			'cm_dashboard' => $this->input->post('cm_dashboard') ?: '0',
			'ps_dashboard' => $this->input->post('ps_dashboard') ?: '0',
			'officer_dashboard_menu' => $this->input->post('officer_dashboard_menu') ?: '0',
			'simhasth_fund_dashboard' => $this->input->post('simhasth_fund_dashboard') ?: '0',
			'atr_dashboard' => $this->input->post('atr_dashboard') ?: '0',

			'scn_menu' => $this->input->post('scn_menu') ?: '0',
			'add_scn' => $this->input->post('add_scn') ?: '0',
			'edit_scn' => $this->input->post('edit_scn') ?: '0',
			'delete_scn' => $this->input->post('delete_scn') ?: '0',

			'invoice_dashboard' => $this->input->post('invoice_dashboard') ?: '0',
			'add_invoice' => $this->input->post('add_invoice') ?: '0',
			'edit_invoice' => $this->input->post('edit_invoice') ?: '0',
			'process_invoice' => $this->input->post('process_invoice') ?: '0',
			'delete_invoice' => $this->input->post('delete_invoice') ?: '0',

			'projectRanking' => $this->input->post('projectRanking') ?: '0',

			'instruction_menu' => $this->input->post('instruction_menu') ?: '0',
			'instruction_complete' => $this->input->post('instruction_complete') ?: '0',
			'add_instruction' => $this->input->post('add_instruction') ?: '0',
			'edit_instruction' => $this->input->post('edit_instruction') ?: '0',
			'delete_instruction' => $this->input->post('delete_instruction') ?: '0',
			'view_instruction' => $this->input->post('view_instruction') ?: '0',

			'created_on' => date("Y-m-d H:i:s"),
			'updated_on' => date("Y-m-d H:i:s"),
			'updated_by' => $this->session->userdata('cv_user_id'),
			'created_by' => $this->session->userdata('cv_user_id')
		);
	}



}

