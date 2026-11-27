<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');
class MediaDashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__Construct();
        $this->load->model('Media_dashboard_model');
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }

        isUserLoggedIn();
        //testing
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        $this->load->model('CommonMdl');
        $this->load->model('PMISModel');
        isUserLoggedIn();
        $this->load->library('form_validation');
        $this->load->library('upload');
    }
     private function _buildFilterSql($district_id, $department_id, $agency_id, $project_id)
    {
        $filterSql = "";

        if (!empty($district_id)) {
            $districts = (array)$district_id;
            $conditions = [];
            foreach ($districts as $id) {
                $id = (int)$id;
                $conditions[] = "FIND_IN_SET($id, p.project_districts_id)";
            }
            $filterSql .= " AND (" . implode(" OR ", $conditions) . ")";
        }

        if (!empty($department_id)) {
            $ids = implode(",", array_map('intval', (array)$department_id));
            $filterSql .= " AND p.project_department_id IN ($ids)";
        }

        if (!empty($agency_id)) {
            $ids = implode(",", array_map('intval', (array)$agency_id));
            $filterSql .= " AND p.executing_agency_id IN ($ids)";
        }

        if (!empty($project_id)) {
            $ids = implode(",", array_map('intval', (array)$project_id));
            $filterSql .= " AND p.project_id IN ($ids)";
        }

        return $filterSql;
    }

    public function index()
    {
        $this->load->model('Media_dashboard_model');
        //filter
        $user_id = $this->session->userdata('cv_user_id');
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);
        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['projectList'] = $this->PMISModel->getProjects($user_id);

        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');

        //1. Media section
        $data['count_list_media'] = $this->Media_dashboard_model->getStats($user_id, $district_id, $department_id, $agency_id, $project_id);
        //2. Agency wise photo count for chart in media dashboard
        $data['agency_wise_photo'] = $this->Media_dashboard_model->agencyWisePhoto($user_id, $district_id, $department_id, $agency_id, $project_id);
        $agencyNames = [];
        $photoCounts = [];
        if (!empty($data['agency_wise_photo'])) {
            foreach ($data['agency_wise_photo'] as $row) {
                $agencyNames[] = $row->agency_name;
                $totalPhotos[] = (int)$row->total_photos;
                // +(int)$row->activity_photos;
            }
        }
        $data['agencyNames'] = json_encode($agencyNames);
        $data['photoCounts'] = json_encode($totalPhotos);

        //3. Project wise photo count for chart in media dashboard
        //4. this also for Project wise photo table
        $data['all_media_data'] = $this->Media_dashboard_model->getProjects($user_id);

        $projectNames = [];
        $projectPhotos = [];
        $projectIDs = [];

        if (!empty($data['all_media_data'])) {
            foreach ($data['all_media_data'] as $row) {
                $projectNames[] = $row->project_title;
                $projectPhotos[] = (int)$row->uploadedByPMIS + (int)$row->uploadedByMobile + (int)$row->uploadedInActivityTotal;
                $projectIDs[] = $row->project_id;
            }
        }

        $data['projectNames'] = json_encode($projectNames);
        $data['projectPhotos'] = json_encode($projectPhotos);
        $data['projectIDs'] = json_encode($projectIDs);

        // all the data for total media, web , mobile and activity
        $data['projects'] = $this->Media_dashboard_model->getProjectPhotoOverview($user_id, $district_id, $department_id, $agency_id, $project_id);

        $this->load->view('media-dashboard/Media_Dashboard', $data);
    }

    public function mediaDashboarAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');

        //1. Media section
        $data['count_list_media'] = $this->Media_dashboard_model->getStats($user_id, $district_id, $department_id, $agency_id, $project_id);
        //2. Agency wise photo count for chart in media dashboard
        $data['agency_wise_photo'] = $this->Media_dashboard_model->agencyWisePhoto($user_id, $district_id, $department_id, $agency_id, $project_id);
        $agencyNames = [];
        $photoCounts = [];   //

        if (!empty($data['agency_wise_photo'])) {
            foreach ($data['agency_wise_photo'] as $row) {
                $agencyNames[] = $row->agency_name;
                $photoCounts[] = (int)$row->total_photos;
            }
        }

        $data['agencyNames'] = $agencyNames;
        $data['photoCounts'] = $photoCounts;

        //3. Project wise photo count for chart in media dashboard
        //4. this also for Project wise photo table
        $data['all_media_data'] = $this->Media_dashboard_model->getProjects($user_id, $district_id, $department_id, $agency_id, $project_id);

        $projectNames = [];
        $projectPhotos = [];
        $projectIDs = [];

        if (!empty($data['all_media_data'])) {
            foreach ($data['all_media_data'] as $row) {
                $projectNames[] = $row->project_title;
                $projectPhotos[] = (int)$row->uploadedByPMIS + (int)$row->uploadedByMobile + (int)$row->uploadedInActivityTotal;
                $projectIDs[] = $row->project_id;
            }
        }

        $data['projectNames']  = $projectNames;
        $data['projectPhotos'] = $projectPhotos;
        $data['projectIDs']    = $projectIDs;

        // all the data for total media, web , mobile and activity
        $data['projects'] = $this->Media_dashboard_model->getProjectPhotoOverview($user_id, $district_id, $department_id, $agency_id, $project_id);

        $response = [
            '_html'        => $this->load->view('media-dashboard/media_dashboard_ajax', $data, true),
            'agencyNames'  => $agencyNames,
            'photoCounts'  => $photoCounts,
            'projectNames' => $projectNames,
            'projectPhotos' => $projectPhotos,
            'projectIDs'  => $projectIDs,


        ];
        return $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    public function filterAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id_f');
        $type = $this->input->post('type');

        $response = [];

        if ($type == 'reset') {

            header('Content-Type: application/json');

            $districtList   = $this->PMISModel->getDistrict($user_id);
            $departmentList = $this->PMISModel->getDepartment($user_id, null);
            $agencyList     = $this->PMISModel->getAgency($user_id, null, null);
            $projectList    = $this->PMISModel->getProjects($user_id, null, null, null);

            // District
            $districtHtml = '<option value="">Select District</option>';
            foreach ($districtList as $row) {
                $districtHtml .= '<option value="' . $row->district_id . '">' . $row->district_name . '</option>';
            }

            // Department
            $departmentHtml = '<option value="">Select Department</option>';
            foreach ($departmentList as $row) {
                $departmentHtml .= '<option value="' . $row->department_id . '">' . $row->department . '</option>';
            }

            // Agency
            $agencyHtml = '<option value="">Select Agency</option>';
            foreach ($agencyList as $row) {
                $agencyHtml .= '<option value="' . $row->agency_id . '">' . $row->agency . '</option>';
            }

            // Project
            $projectHtml = '<option value="">Select Project</option>';
            foreach ($projectList as $row) {
                $projectHtml .= '<option value="' . $row->project_id . '">' . $row->project_title . '</option>';
            }

            echo json_encode([
                'success'    => true,
                'district'   => $districtHtml,
                'department' => $departmentHtml,
                'agency'     => $agencyHtml,
                'project'    => $projectHtml
            ]);
            exit;
        }



        if ($type == 'department') {
            $departmentList = $this->PMISModel->getDepartment($user_id, $district_id);
            $agencyList = $this->PMISModel->getAgency($user_id, $district_id, null);
            $projectList = $this->PMISModel->getProjects($user_id, $district_id, null, null);

            $departmentHtml = '';
            if (!empty($departmentList)) {
                $departmentHtml = '<option value="">Select Department</option>';
                foreach ($departmentList as $dataVal) {
                    $departmentHtml .= '<option value="' . htmlspecialchars($dataVal->department_id) . '">' . htmlspecialchars($dataVal->department) . '</option>';
                }
            } else {
                $departmentHtml = '<option value="">Department not found</option>';
            }

            $agencyHtml = '';
            if (!empty($agencyList)) {
                $agencyHtml = '<option value="">Select Agency</option>';
                foreach ($agencyList as $dataVal) {
                    $agencyHtml .= '<option value="' . htmlspecialchars($dataVal->agency_id) . '">' . htmlspecialchars($dataVal->agency) . '</option>';
                }
            } else {
                $agencyHtml = '<option value="">Agency not found</option>';
            }

            $projectHtml = '';
            if (!empty($projectList)) {
                $projectHtml = '<option value="">Select Project</option>';
                foreach ($projectList as $dataVal) {
                    $projectHtml .= '<option value="' . htmlspecialchars($dataVal->project_id) . '">' . htmlspecialchars($dataVal->project_title) . '</option>';
                }
            } else {
                $projectHtml = '<option value="">Project not found</option>';
            }

            $response = [
                'department' => $departmentHtml,
                'agency' => $agencyHtml,
                'project' => $projectHtml
            ];

            echo json_encode($response);
        } elseif ($type == 'agency') {
            $agencyList = $this->PMISModel->getAgency($user_id, $district_id, $department_id);
            $projectList = $this->PMISModel->getProjects($user_id, $district_id, $department_id, null);

            $agencyHtml = '';
            if (!empty($agencyList)) {
                $agencyHtml = '<option value="">Select Agency</option>';
                foreach ($agencyList as $dataVal) {
                    $agencyHtml .= '<option value="' . htmlspecialchars($dataVal->agency_id) . '">' . htmlspecialchars($dataVal->agency) . '</option>';
                }
            } else {
                $agencyHtml = '<option value="">Agency not found</option>';
            }

            $projectHtml = '';
            if (!empty($projectList)) {
                $projectHtml = '<option value="">Select Project</option>';
                foreach ($projectList as $dataVal) {
                    $projectHtml .= '<option value="' . htmlspecialchars($dataVal->project_id) . '">' . htmlspecialchars($dataVal->project_title) . '</option>';
                }
            } else {
                $projectHtml = '<option value="">Project not found</option>';
            }

            $response = [
                'agency' => $agencyHtml,
                'project' => $projectHtml
            ];

            echo json_encode($response);
        } elseif ($type == 'project') {
            $projectList = $this->PMISModel->getProjects($user_id, $district_id, $department_id, $agency_id);

            $projectHtml = '';
            if (!empty($projectList)) {
                $projectHtml = '<option value="">Select Project</option>';
                foreach ($projectList as $dataVal) {
                    $projectHtml .= '<option value="' . htmlspecialchars($dataVal->project_id) . '">' . htmlspecialchars($dataVal->project_title) . '</option>';
                }
            } else {
                $projectHtml = '<option value="">Project not found</option>';
            }

            $response = [
                'project' => $projectHtml
            ];

            echo json_encode($response);
        }
    }
    public function departmentAjax()
    {
        $user_id = (int) $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id_f');
        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'projects_by_department_page' => ''

        ];
        if ($user_id > 0) {
            $stats = $this->Media_dashboard_model->getDepartmentWiseProjectCount($user_id, $district_id, $department_id, $agency_id, $project_id);
            if (!empty($stats)) {
                $res['status'] = 1;
                $res['msg']    = 'Got the data';
                $res['Departments_wise_Projects_Count']   = $stats;
                $res['projects_by_department_page'] = $this->load->view('media-dashboard/Departments_wise_Projects_Count', $res, TRUE);
            } else {
                $res['msg'] = 'No departments found';
            }
        } else {
            $res['msg'] = 'Invalid user';
        }
        echo json_encode($res);
        exit;
    }

    public function agencyAjax()
    {
        $user_id = (int) $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id_f');
        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'projects_by_department_page' => ''

        ];
        if ($user_id > 0) {
            $stats = $this->Media_dashboard_model->getAgencyWiseProjectCount($user_id, $district_id, $department_id, $agency_id, $project_id);
            if (!empty($stats)) {
                $res['status'] = 1;
                $res['msg']    = 'Got the data';
                $res['Agency_wise_Projects_Count']   = $stats;
                $res['projects_by_agency_page'] = $this->load->view('media-dashboard/Agency_wise_Projects_Count', $res, TRUE);
            } else {
                $res['msg'] = 'No departments found';
            }
        } else {
            $res['msg'] = 'Invalid user';
        }
        echo json_encode($res);
        exit;
    }
     public function photoAndVideoAjax()
    {


        $data['ProjectPhotoAndVideoData'] = $this->getPhotoAndVideo();

        $data['title'] = 'Photo and Video Ajax';
        $html = $this->load->view('primary_dashboard/photoAndVideo', $data, true);
        echo $html;
    }

     public function getPhotoAndVideo($condi = '')
    {
         $user_id = (int) $this->session->userdata('cv_user_id');
         $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $project_id);

        $sqlProjectPhotoAndVideo = "SELECT  p.project_id, p.project_title, a.agency_name,
                                        CASE   WHEN dd.project_id IS NOT NULL THEN 'Uploaded'
                                            ELSE 'Pending'
                                        END AS status,
                                        dd.photo_title,
                                        dd.photo_name,
                                        dd.created_on AS photo_created_on,
                                        u.user_full_name AS created_by
                                    FROM tbl_project p
                                    JOIN tbl_agency a  ON p.executing_agency_id = a.agency_id
                                    LEFT JOIN (SELECT d1.* FROM tbl_project_photo d1
                                        INNER JOIN ( SELECT  project_id, MAX(created_on) AS latest_date
                                            FROM tbl_project_photo
                                            GROUP BY project_id
                                        ) d2 ON d1.project_id = d2.project_id
                                            AND d1.created_on = d2.latest_date
                                    ) dd ON p.project_id = dd.project_id
                                    LEFT JOIN tbl_user u ON dd.created_by = u.user_id
                                      JOIN tbl_user_project up ON up.project_id = p.project_id
                WHERE up.user_id = {$user_id} AND up.allowed_status = 1 $condi AND dd.photo_name !='' $filterSql  GROUP BY p.project_id ";
        $data['ProjectPhotoAndVideoData'] = $this->CommonMdl->rawQueryObj($sqlProjectPhotoAndVideo);
        return $data;
    }


    public function projectListAjax()
    {
        $user_id = (int) $this->session->userdata('cv_user_id');

        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id_f');

        $context_type = $this->input->post('context_type');
        $context_id = $this->input->post('context_id');

        $res = [
            'status' => 0,
            'msg' => 'Something went wrong!',
            'project_list_Department_list_page' => ''
        ];

        if ($user_id <= 0) {
            $res['msg'] = 'Invalid user';
            echo json_encode($res);
            exit;
        }

        $stats = [];

        if ($context_type === 'department' && !empty($context_id)) {
            $stats = $this->Media_dashboard_model->getProjectsByDepartment($user_id, $context_id, $district_id, $department_id, $agency_id, $project_id);
        } elseif ($context_type === 'agency' && !empty($context_id)) {
            $stats = $this->Media_dashboard_model->getProjectsByAgency($user_id, $context_id, $district_id, $department_id, $agency_id, $project_id);
        } elseif (!empty($department_id)) {
            // Fallback to old behavior if context not provided
            $stats = $this->Media_dashboard_model->getProjectsByDepartment($user_id, $department_id[0]);
        } elseif (!empty($agency_id)) {
            $stats = $this->Media_dashboard_model->getProjectsByAgency($user_id, $agency_id[0]);
        }

        if (!empty($stats)) {
            $res['status'] = 1;
            $res['msg'] = 'Got the data';
            $res['Project_list'] = $stats;
            $res['project_list_Department_list_page'] = $this->load->view('media-dashboard/Project_list_OnClickDepartment', ['Project_list' => $stats], TRUE);
        } else {
            $res['msg'] = 'No Project List found';
        }

        echo json_encode($res);
        exit;
    }

    public function noPhotoAjax()
    {
        $user_id = (int) $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');
        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'no_photo_page' => ''
        ];
        if ($user_id > 0) {
            $stats = $this->Media_dashboard_model->getStats($user_id, $district_id, $department_id, $agency_id, $project_id);
            if (!empty($stats['list_no_photo'])) {
                $res['status'] = 1;
                $res['msg']    = 'Got the data';
                $res['all_media_data']   = $stats['list_no_photo'];
                $res['no_photo_page'] = $this->load->view('media-dashboard/No_photo_uploade_project_list', $res, TRUE);
            } else {
                $res['msg'] = 'No project found';
            }
        } else {
            $res['msg'] = 'Invalid user';
        }
        echo json_encode($res);
        exit;
    }

    public function todayPhotoAjax()
    {
        $user_id = (int) $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');
        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'no_photo_page' => ''
        ];
        if ($user_id > 0) {
            $stats = $this->Media_dashboard_model->getStats($user_id, $district_id, $department_id, $agency_id, $project_id);
            if (!empty($stats['uploaded_today'])) {
                $res['status'] = 1;
                $res['msg']    = 'Got the data';
                $res['all_media_data']   = $stats['uploaded_today'];
                $res['today_photo_page'] = $this->load->view('media-dashboard/media_uploaded_since_7_15_days_list', $res, TRUE);
            } else {
                $res['msg'] = 'No project found';
            }
        } else {
            $res['msg'] = 'Invalid user';
        }
        echo json_encode($res);
        exit;
    }
    public function yesterdayPhotoAjax()
    {
        $user_id = (int) $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');
        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'no_photo_page' => ''
        ];
        if ($user_id > 0) {
            $stats = $this->Media_dashboard_model->getStats($user_id, $district_id, $department_id, $agency_id, $project_id);
            if (!empty($stats['uploaded_yesterday'])) {
                $res['status'] = 1;
                $res['msg']    = 'Got the data';
                $res['all_media_data']   = $stats['uploaded_yesterday'];
                $res['yesterday_photo_page'] = $this->load->view('media-dashboard/media_uploaded_since_7_15_days_list', $res, TRUE);
            } else {
                $res['msg'] = 'No project found';
            }
        } else {
            $res['msg'] = 'Invalid user';
        }
        echo json_encode($res);
        exit;
    }

    public function totalProjectAjax()
    {
        $user_id = (int)$this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');
        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'no_photo_page' => ''
        ];
        if ($user_id > 0) {
            $stats = $this->Media_dashboard_model->getProjects($user_id, $district_id, $department_id, $agency_id, $project_id);
            if (!empty($stats)) {
                $res['status'] = 1;
                $res['msg']    = 'Got the data';
                $res['total_project_wise_photo']   = $stats;
                $res['total_project_wise_photo_page'] = $this->load->view('media-dashboard/Total_project_list_wise_photo', $res, TRUE);
            } else {
                $res['msg'] = 'No departments found';
            }
        } else {
            $res['msg'] = 'Invalid user';
        }
        echo json_encode($res);
        exit;
    }

    public function projectUnderExecutionAjax()
    {
        $user_id = (int) $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');
        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'no_photo_page' => ''
        ];
        if ($user_id > 0) {
            $stats = $this->Media_dashboard_model->getStats($user_id, $district_id, $department_id, $agency_id, $project_id);
            if (!empty($stats['projects_under_execution'])) {
                $res['status'] = 1;
                $res['msg']    = 'Got the data';
                $res['all_media_data']   = $stats['projects_under_execution'];
                $res['project_under_execution_page'] = $this->load->view('media-dashboard/Project_under_exection_list', $res, TRUE);
            } else {
                $res['msg'] = 'No project found';
            }
        } else {
            $res['msg'] = 'Invalid user';
        }
        echo json_encode($res);
        exit;
    }

    public function mediaUploadedin7DaysAjax()
    {
        $user_id = (int)$this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');
        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'no_photo_page' => ''
        ];
        if ($user_id > 0) {
            $days = $this->input->post('days');
            if ($days == 7) {
                $stats = $this->Media_dashboard_model->getStats($user_id, $district_id, $department_id, $agency_id, $project_id);
                $res['list'] = $stats['list_pending_7_days'];
            } elseif ($days == 15) {
                $stats = $this->Media_dashboard_model->getStats($user_id, $district_id, $department_id, $agency_id, $project_id);
                $res['list'] = $stats['list_pending_15_days'];
            }
            elseif ($days == 1) {
                $stats = $this->Media_dashboard_model->getStats($user_id, $district_id, $department_id, $agency_id, $project_id);
                $res['list'] = $stats['uploaded_today'];
            }
            elseif ($days == 2) {
                $stats = $this->Media_dashboard_model->getStats($user_id, $district_id, $department_id, $agency_id, $project_id);
                $res['list'] = $stats['uploaded_yesterday'];
            }
            if (!empty($res['list'])) {
                $res['status'] = 1;
                $res['msg'] = 'Success';
                $res['pending_photo_page'] = $this->load->view('media-dashboard/media_uploaded_since_7_15_days_list', $res, TRUE);
            } else {
                $res['msg'] = 'No records found for the selected period.';
            }
        } else {
            $res['msg'] = 'Session expired. Please log in again.';
        }
        echo json_encode($res);
    }

    public function projectwiseMediaAjax()
    {
        $user_id = (int)$this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');
        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'no_photo_page' => ''
        ];
        if ($user_id > 0) {
            $stats = $this->Media_dashboard_model->getProjects($user_id, $district_id, $department_id, $agency_id, $project_id);
            if (!empty($stats)) {
                $res['status'] = 1;
                $res['msg']    = 'Got the data';
                $res['project_wise_photo']   = $stats;
                $res['project_wise_photo_page'] = $this->load->view('media-dashboard/Project_wise_media_list', $res, TRUE);
            } else {
                $res['msg'] = 'No departments found';
            }
        } else {
            $res['msg'] = 'Invalid user';
        }
        echo json_encode($res);
        exit;
    }


    public function noMediaProjectWise()
    {
        $user_id = (int)$this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');

        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');

        $context_type = $this->input->post('context_type');
        $context_id = $this->input->post('context_id');

        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'no_photo_page' => ''
        ];

        if ($user_id <= 0) {
            $res['msg'] = 'Invalid user';
            echo json_encode($res);
            exit;
        }

        $stats = [];

        if ($context_type === 'department' && !empty($context_id)) {
            $stats = $this->Media_dashboard_model->getNoMediaProjectByDepartemnt($user_id, $context_id, $district_id, $department_id, $agency_id, $project_id);
        } elseif ($context_type === 'agency' && !empty($context_id)) {
            $stats = $this->Media_dashboard_model->getNoMediaProjectByAgency($user_id, $context_id, $district_id, $department_id, $agency_id, $project_id);
        } elseif (!empty($department_id) && is_array($department_id)) {
            // Fallback to array handling
            $stats = $this->Media_dashboard_model->getNoMediaProjectByDepartemnt($user_id, $department_id[0]);
        } elseif (!empty($agency_id) && is_array($agency_id)) {
            $stats = $this->Media_dashboard_model->getNoMediaProjectByAgency($user_id, $agency_id[0]);
        }

        if (!empty($stats)) {
            $res['status'] = 1;
            $res['msg'] = 'Got the data';
            $res['all_media_data'] = $stats;
            $res['no_media_project_wise_page'] = $this->load->view('media-dashboard/No_photo_uploade_project_list', $res, TRUE);
        } else {
            $res['msg'] = 'No Project List found';
        }

        echo json_encode($res);
        exit;
    }

    public function noMediaUpdatedInLast7Days()
    {
        $user_id = (int)$this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');

        // FIX: Added context parameters
        $context_type = $this->input->post('context_type');
        $context_id = $this->input->post('context_id');

        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'no_photo_page' => ''
        ];

        if ($user_id <= 0) {
            $res['msg'] = 'Invalid user';
            echo json_encode($res);
            exit;
        }

        $stats = [];

        // FIX: Use context_type to determine which method to call
        if ($context_type === 'department' && !empty($context_id)) {
            $stats = $this->Media_dashboard_model->getNoMediaUploadedSince7DaysDepartmentwise($user_id, $context_id, $district_id, $department_id, $agency_id, $project_id);
        } elseif ($context_type === 'agency' && !empty($context_id)) {
            $stats = $this->Media_dashboard_model->getNoMediaUploadedSince7DaysAgencytwise($user_id, $context_id, $district_id, $department_id, $agency_id, $project_id);
        } elseif (!empty($department_id) && is_array($department_id)) {
            $stats = $this->Media_dashboard_model->getNoMediaUploadedSince7DaysDepartmentwise($user_id, $department_id[0]);
        } elseif (!empty($agency_id) && is_array($agency_id)) {
            $stats = $this->Media_dashboard_model->getNoMediaUploadedSince7DaysAgencytwise($user_id, $agency_id[0]);
        }

        if (!empty($stats)) {
            $res['status'] = 1;
            $res['msg'] = 'Got the data';
            $res['list'] = $stats;
            $res['media_uploaded_since_7_15_days_list_page'] = $this->load->view('media-dashboard/media_uploaded_since_7_15_days_list', $res, TRUE);
        } else {
            $res['msg'] = 'No Project List found';
        }

        echo json_encode($res);
        exit;
    }

    public function get_projects_json()
    {
        $user_id = (int)$this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');

        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'no_photo_page' => ''
        ];
        if ($user_id > 0) {
            $stats = $this->Media_dashboard_model->getProjectPhotoOverview($user_id, $district_id, $department_id, $agency_id, $project_id);
            if (!empty($stats)) {
                $res['status'] = 1;
                $res['msg']    = 'Got the data';
                $res['total_photo']   = $stats;
                $res['total_photo_page'] = $this->load->view('media-dashboard/Media_show', $res, TRUE);
            } else {
                $res['msg'] = 'No project found';
            }
        } else {
            $res['msg'] = 'Invalid user';
        }
        echo json_encode($res);
        exit;
    }

    public function get_proeject_wise_photo_json()
    {
        $user_id = (int)$this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $project_id = $this->input->post('project_id');

        $res = [
            'status'      => 0,
            'msg'         => 'Something went wrong!',
            'list' => [],
            'no_photo_page' => ''
        ];
        if ($user_id > 0) {
            $project_id = $this->input->post('project_id');
            $stats = $this->Media_dashboard_model->getAllMediaProjectWist($user_id, $project_id);
            if (!empty($stats)) {
                $res['status'] = 1;
                $res['msg']    = 'Got the data';
                $res['project_photo']   = $stats;
                $res['total_photo_page'] = $this->load->view('media-dashboard/Media_show', $res, TRUE);
            } else {
                $res['msg'] = 'No project found';
            }
        } else {
            $res['msg'] = 'Invalid user';
        }
        echo json_encode($res);
        exit;
    }
}
