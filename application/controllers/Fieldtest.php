<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fieldtest extends MY_Controller {

    public function __construct() {
        parent::__construct();
       if (!$this->session->userdata('cv_user_id')) {
          redirect('login');
        }
        isUserLoggedIn();
        $this->load->model('CustomMdl');
    }

    
    public function manageAllotment() {
       $whereCondi = '';
       $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

        $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";   
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        $data['testingAgencyData'] =  $this->CommonMdl->getResult('tbl_agency', '*', array('agency_role_id' =>8), array('col_name' => 'agency_name', 'order' => 'asc'));
        $data['testingCategoryData'] =  $this->CommonMdl->getResult('tbl_project_field_test_category', '*', array('field_test_category_status' =>1,'is_deleted'=>'no'), array('col_name' => 'field_test_category_name', 'order' => 'asc'));
        $this->load->view('field-test/manage_allotment',$data);
    }

    public function get_officers_by_agency()
      {
          $agency_id = $this->input->post('agency_id');
          $officers =  $this->CommonMdl->getResult('tbl_user', '*', array('agency_id' =>$agency_id), array('col_name' => 'user_full_name', 'order' => 'asc'));
          echo json_encode($officers);
      }

   public function addTestingAllotment() {
          $userId = $this->session->userdata('cv_user_id');

          $this->load->library('form_validation');
          $this->form_validation->set_rules('project_id', 'Project', 'trim|required|integer');
          $this->form_validation->set_rules('officer_id', 'Officer', 'trim|required|integer');
          $this->form_validation->set_rules('agency_id', 'Agency', 'trim|required|integer');
          $this->form_validation->set_rules('testing_category_id', 'Testing Category', 'trim|required|integer');
          $this->form_validation->set_rules('testing_remark', 'Remark', 'trim|required');

          if ($this->form_validation->run() == FALSE) {
              echo json_encode([
                  'status' => '0',
                  'message' => validation_errors()
              ]);
              return;
          }

          // Prepare data
          $data = [
              'project_id'          => $this->input->post('project_id'),
              'officer_id'          => $this->input->post('officer_id'),
              'agency_id'           => $this->input->post('agency_id'),
              'testing_category_id' => $this->input->post('testing_category_id'),
              'testing_remark'      => $this->input->post('testing_remark'),
              'created_on'          => date('Y-m-d H:i:s'),
              'created_by'          => $userId,
              'updated_on'          => date("Y-m-d H:i:s"),
              'updated_by'          => $userId,
              'is_deleted'          => '0'
          ];

          $inserted = $this->CommonMdl->insertRow($data, 'tbl_project_testing_allotments');
          if ($inserted) {
              echo json_encode(['status' => '1']);
          } else {
              echo json_encode(['status' => '0', 'message' => 'Database insert failed.']);
          }
      }

     public function projectAllotmentList()
	  {
       $userId = $this->session->userdata('cv_user_id');
         $whereCondi = '';
        //==================Apply Search Filter ==========================
       
        if($this->session->userdata('cv_tts_role_id') !=1){
             $whereCondi .= " AND (tbl_project_testing_allotments.created_on = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
        }
         $whereCondi .= " AND tbl_project_testing_allotments.is_deleted = 0";
        
		    $sqlUserProject = "SELECT tbl_project_testing_allotments.*,tbl_project_field_test_category.field_test_category_name,tbl_agency.agency_name as testing_agency_name,tbl_project.project_title,tbl_user.user_full_name as officer_name, 
                            tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation,
                             (SELECT COUNT(*) 
                                FROM tbl_project_testing_allotments_reports tpar 
                                WHERE tpar.testing_allotments_id = tbl_project_testing_allotments.id
                                ) AS report_count
                          FROM tbl_project_testing_allotments 
                          JOIN tbl_project_field_test_category on tbl_project_field_test_category.id = tbl_project_testing_allotments.testing_category_id
                          JOIN tbl_agency on tbl_agency.agency_id = tbl_project_testing_allotments.agency_id
                          JOIN tbl_project on tbl_project.project_id = tbl_project_testing_allotments.project_id
                          JOIN tbl_user on tbl_user.user_id = tbl_project_testing_allotments.officer_id
            						  WHERE  1  $whereCondi
						  ORDER BY tbl_project_testing_allotments.id DESC";    
       // echo $sqlUserProject;
        $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        //print_data($data);die;
        return  $this->load->view('field-test/project_allotment_list', $data);

    }

     public function assignedTestingProject()
         {
          $userId = $this->session->userdata('cv_user_id');
          $data = array();
          $this->load->view('field-test/assigned_testing_project', $data);
        }


         public function assignedTestingProjectList()
         {
            $userId = $this->session->userdata('cv_user_id');
              $whereCondi = '';
              //==================Apply Search Filter ==========================
              $whereCondi .= " AND (tbl_project_testing_allotments.officer_id = " . $userId . " OR tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = " . $userId . " AND allowed_status = 1))";
              $whereCondi .= " AND tbl_project_testing_allotments.is_deleted = 0";   
            $sqlUserProject = "SELECT tbl_project_testing_allotments.*,tbl_project_field_test_category.field_test_category_name,tbl_agency.agency_name as testing_agency_name,tbl_project.project_title,tbl_user.user_full_name as officer_name, 
                              tbl_user.agency_id as officer_agency,tbl_user.user_designation as officer_designation,
                              (SELECT COUNT(*) 
                                FROM tbl_project_testing_allotments_reports tpar 
                                WHERE tpar.testing_allotments_id = tbl_project_testing_allotments.id
                                ) AS report_count
                            FROM tbl_project_testing_allotments 
                            JOIN tbl_project_field_test_category on tbl_project_field_test_category.id = tbl_project_testing_allotments.testing_category_id
                            JOIN tbl_agency on tbl_agency.agency_id = tbl_project_testing_allotments.agency_id
                            JOIN tbl_project on tbl_project.project_id = tbl_project_testing_allotments.project_id
                            JOIN tbl_user on tbl_user.user_id = tbl_project_testing_allotments.officer_id
                                WHERE  1  $whereCondi
                    ORDER BY tbl_project_testing_allotments.id DESC";    
              //echo $sqlUserProject;
              $data['AssignedProjectData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

            $userId = $this->session->userdata('cv_user_id');
          return   $this->load->view('field-test/assigned_testing_project_list', $data);
        }


        public function saveTestingReport() {
              $userId = $this->session->userdata('cv_user_id');
              $testing_allotments_id = $this->input->post('testing_allotments_id');
              $start_date = $this->input->post('start_date');
              $end_date   = $this->input->post('end_date');
              $remarks    = $this->input->post('testing_remarks');

              // File Upload Handling (example)
                $kml_file = '';
               if (isset($_FILES['location_kml']) ) {
                    $this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
                    if ($this->upload->do_upload('location_kml')) {
                      $kml_file = $this->upload->data('file_name');
                    }
                  }


                   $report_file = '';
                  if (isset($_FILES['testing_report']) ) {
                        $this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
                        if ($this->upload->do_upload('testing_report')) {
                          $report_file = $this->upload->data('file_name');
                        }
                      }
             
              // Save to DB
              $data = [
                  'testing_allotments_id'     => $testing_allotments_id,
                  'start_date'     => $start_date,
                  'end_date'       => $end_date,
                  'location_kml'   => $kml_file,
                  'testing_report' => $report_file,
                  'remarks'        => $remarks,
                  'created_on'     => date('Y-m-d H:i:s'),
                  'created_by'     => $userId,
                  'updated_on'     => date("Y-m-d H:i:s"),
                  'updated_by'     => $userId,
              ];
              $this->db->insert('tbl_project_testing_allotments_reports', $data);
               $report_id = $this->db->insert_id(); // get last inserted ID

              // 3. Handle multiple photos
              if (!empty($_FILES['testing_photos']['name'][0])) {
                  $files = $_FILES;
                  $count = count($_FILES['testing_photos']['name']);

                  for ($i = 0; $i < $count; $i++) {
                      $_FILES['photo']['name']     = $files['testing_photos']['name'][$i];
                      $_FILES['photo']['type']     = $files['testing_photos']['type'][$i];
                      $_FILES['photo']['tmp_name'] = $files['testing_photos']['tmp_name'][$i];
                      $_FILES['photo']['error']    = $files['testing_photos']['error'][$i];
                      $_FILES['photo']['size']     = $files['testing_photos']['size'][$i];

                      $this->upload->initialize(set_upload_options(LOCATION_DOCUMENT)); // folder for photos
                      if ($this->upload->do_upload('photo')) {
                          $photo_name = $this->upload->data('file_name');

                          $photo_data = [
                              'report_id'  => $report_id,
                              'photo_name' => $photo_name,
                              'created_by' => $userId,
                              'is_deleted' => 0,
                              'created_on' => date('Y-m-d H:i:s'),
                          ];
                          $this->db->insert('tbl_project_testing_report_photos', $photo_data);
                      }
                  }
              }

              echo json_encode(['status' => '1', 'message' => 'Saved successfully']);
          }



          public function getSubmittedReports() {
                $testing_allotments_id = $this->input->post('testing_allotments_id');

                $data['reports'] = $this->db->where('testing_allotments_id', $testing_allotments_id)
                                            ->get('tbl_project_testing_allotments_reports')
                                            ->result();

                $this->load->view('field-test/submitted_reports_modal_content', $data);
            }


          public function projectTestingAllotmentdelete($id)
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
                $this->db->update('tbl_project_testing_allotments', $data);

                echo json_encode(['status' => '1', 'message' => 'Deleted successfully']);
            } else {
                show_404(); // or redirect if needed
            }
        }


          public function testingview() {

            $whereCondi = '';
            $userId = $this->session->userdata('cv_user_id');
              $user_agency_Id = $this->session->userdata('cv_agency_id');
              $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
              $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

              $sqlUserProject = "SELECT tbl_project.project_id,tbl_project.project_title FROM tbl_project  WHERE  1  $whereCondi ORDER BY tbl_project.project_title ASC";   
              $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

              $data['testingAgencyData'] =  $this->CommonMdl->getResult('tbl_agency', '*', array('agency_role_id' =>8), array('col_name' => 'agency_name', 'order' => 'asc'));
              $data['testingCategoryData'] =  $this->CommonMdl->getResult('tbl_project_field_test_category', '*', array('field_test_category_status' =>1,'is_deleted'=>'no'), array('col_name' => 'field_test_category_name', 'order' => 'asc'));
              $this->load->view('field-test/testing-view',$data);
          }

         public function testingviewList()
          {
              $userId = $this->session->userdata('cv_user_id');
              $whereCondi = ''; 

              $whereCondi .= " AND tbl_project_testing_allotments.is_deleted = 0";

              $sqlUserProject = "SELECT tbl_project_testing_allotments.*, tbl_project_field_test_category.field_test_category_name,
                                tbl_agency.agency_name as testing_agency_name, tbl_project.project_title, tbl_user.user_full_name as officer_name,
                                tbl_user.agency_id as officer_agency, tbl_user.user_designation as officer_designation,
                                (SELECT COUNT(*) 
                                  FROM tbl_project_testing_allotments_reports tpar 
                                  WHERE tpar.testing_allotments_id = tbl_project_testing_allotments.id
                                ) AS report_count
                                FROM tbl_project_testing_allotments
                                JOIN tbl_project_field_test_category on tbl_project_field_test_category.id = tbl_project_testing_allotments.testing_category_id
                                JOIN tbl_agency on tbl_agency.agency_id = tbl_project_testing_allotments.agency_id
                                JOIN tbl_project on tbl_project.project_id = tbl_project_testing_allotments.project_id
                                JOIN tbl_user on tbl_user.user_id = tbl_project_testing_allotments.officer_id
                                WHERE 1 $whereCondi
                                ORDER BY tbl_project_testing_allotments.id DESC";    
              $data['listData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

              // Get KML/report data
              
              $whereReportCon = "";
              
                if (!empty($this->input->post('allotment_id'))) {
                    $allotmentId = (int)$this->input->post('allotment_id'); // ensure integer
                    $whereReportCon = " AND ptr.testing_allotments_id = $allotmentId";
                }

              $sqlReports = "SELECT ptr.*, pta.project_id, pta.testing_category_id, pta.agency_id AS allotment_agency_id,
                            ptc.field_test_category_name, a.agency_name AS testing_agency_name,
                            p.project_title, u.user_full_name AS officer_name, u.agency_id AS officer_agency,
                            u.user_designation AS officer_designation
                            FROM tbl_project_testing_allotments_reports ptr
                            JOIN tbl_project_testing_allotments pta ON pta.id = ptr.testing_allotments_id
                            JOIN tbl_project_field_test_category ptc ON ptc.id = pta.testing_category_id
                            JOIN tbl_agency a ON a.agency_id = pta.agency_id
                            JOIN tbl_project p ON p.project_id = pta.project_id
                            JOIN tbl_user u ON u.user_id = pta.officer_id
                            WHERE 1 $whereReportCon
                            ORDER BY ptr.id DESC";
              $data['testingReportData'] = $this->CommonMdl->rawQueryObj($sqlReports);

              // Render the table HTML separately
              $viewHtml = $this->load->view('field-test/testing-view-list', $data, true);

              // Prepare KML data for JS
              $kmlFiles = [];
              if (!empty($data['testingReportData'])) {
                  foreach ($data['testingReportData'] as $row) {
                      if (!empty($row->location_kml)) {
                          $kmlFiles[] = [
                              'location_data' => $row->location_kml,
                              'project_title' => $row->project_title,
                              'project_id' => $row->project_id
                          ];
                      }
                  }
              }

              echo json_encode([
                  'viewHtml' => $viewHtml,
                  'kmlFiles' => json_encode($kmlFiles)
              ]);
          }



          public function getTestingPhotos() {

              $whereCondiReport = ' ';
              if(!empty( $this->input->post('report_id'))){
                $reportId = $this->input->post('report_id');
                 $whereCondiReport .= ' report_id = ' . $reportId ;
              }
              $sqlphotos = "SELECT * FROM tbl_project_testing_report_photos WHERE 1 AND $whereCondiReport ORDER BY id DESC";
                $data['photos'] = $this->CommonMdl->rawQueryObj($sqlphotos);   
              
             echo $this->load->view('field-test/testing_photos_view', $data, true); // true returns as string
          }




}