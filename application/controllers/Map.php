<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class  Map extends MY_Controller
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

    public function index()
    {
        $kmlFIlesData = array();
        $photoFIlesData = array();
        $defaultKmlArray = array();
        $user_id = $this->session->userdata('cv_user_id');

        $data['departentList'] = $this->CommonMdl->rawQueryObj("SELECT a.agency_id, a.agency_name	FROM tbl_agency a
                                    WHERE a.agency_status = 1 AND a.agency_role_id = 4
                                    AND (	a.agency_id IN (SELECT project_department_id FROM tbl_project)
                                            OR 
                                            a.agency_id IN (SELECT executing_agency_id FROM tbl_project)
                                        )
                                    ORDER BY a.agency_name ASC
                                ");
        $data['district_list'] = $this->CommonMdl->getProjectDistrictList();

        $projectListArr = $this->CommonMdl->rawQueryObj("SELECT tbl_project.project_category_id FROM tbl_project");
        $cateIds = '';
        $whereCate = '';
        $categoryIdArr = [];
        if (!empty($projectListArr)) {
            foreach ($projectListArr as $key => $project) {
                if ($project->project_category_id > 0) {
                    $categoryIdArr[] = $project->project_category_id;
                }
            }
        }
        $CategoryListArr = [];
        if (!empty($categoryIdArr)) {
            $categoryIduqiArr = array_unique($categoryIdArr);
            $cateIds = implode(',', $categoryIduqiArr);
            $whereCate .= " AND project_category_id IN ($cateIds)";
            $sqlCate = "SELECT * FROM `tbl_project_category` WHERE `category_status` = 1 AND `category_delete_status` = 'no' $whereCate";
            $CategoryListArr = $this->CommonMdl->rawQueryObj($sqlCate);
            if (!empty($CategoryListArr)) {
                foreach ($CategoryListArr as $deptData) {
                    $projectCategoryArr[$deptData->project_category_id] = $deptData->category_name;
                }
            }
        }
        $data['CategoryListArr'] = $CategoryListArr;



        $whereCondi = '';
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';

        $sqlNested = "SELECT  tbl_districts.id, tbl_districts.district_name, tbl_agency.agency_id, tbl_agency.agency_name, tbl_project.project_id, tbl_project.project_title, tbl_project.executing_agency_id FROM tbl_project
		LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.executing_agency_id
		INNER JOIN tbl_districts ON FIND_IN_SET(tbl_districts.id, tbl_project.project_districts_id)
		WHERE tbl_project.project_status = 1 AND tbl_project.project_districts_id <> '' $whereCondi ORDER BY tbl_districts.district_name DESC
		";
        $result = $this->CommonMdl->rawQueryObj($sqlNested);
        $dataArray = [];

        foreach ($result as $row) {
            $getKMLdata = $this->CommonMdl->getResult(
                'tbl_project_location_mapping',
                '*',
                array(
                    'project_id' => $row->project_id,
                    'location_file_type' => 'KML'
                ),
                array('col_name' => 'id', 'order' => 'desc')
            );

            $getPhotodata = $this->CommonMdl->getResult(
                'tbl_project_photo',
                '*',
                array(
                    'project_id' => $row->project_id,
                    'photo_latitude !=' => '',
                    'photo_longitude !=' => ''
                ),
                array('col_name' => 'id', 'order' => 'desc')
            );


            if (!empty($getKMLdata)) {
                $districtId = $row->id;
                $agencyId   = $row->agency_id;

                if (!isset($dataArray[$districtId])) {
                    $dataArray[$districtId] = [
                        'district_id'   => $districtId,
                        'district_name' => $row->district_name,
                        'agencies'      => []
                    ];
                }

                if (!isset($dataArray[$districtId]['agencies'][$agencyId])) {
                    $dataArray[$districtId]['agencies'][$agencyId] = [
                        'agency_id'   => $agencyId,
                        'agency_name' => $row->agency_name,
                        'projects'    => []
                    ];
                }

                $dataArray[$districtId]['agencies'][$agencyId]['projects'][] = [
                    'project_id'     => $row->project_id,
                    'project_title'  => $row->project_title,
                    'project_kmlData' => $getKMLdata,
                    'project_photoData' => $getPhotodata
                ];
                // foreach ($getKMLdata as $kml) {
                // 	$kml->project_title = getProjectNameById($kml->project_id);
                // 	$kmlFIlesData[] = $kml;
                // }
                // foreach ($getPhotodata as $photo) {
                // 	$photo->project_title = getProjectNameById($kml->project_id);
                // 	$photoFIlesData[] = $photo;
                // }
            }
        }

        $kmlCategoryData = $this->CommonMdl->getResult(
            'tbl_kml_category',
            '*',
            array(
                'category_status' => 1,
                'category_delete_status' => 'no'
            ),
            array('col_name' => 'kml_category_id', 'order' => 'asc')
        );
        if (!empty($kmlCategoryData) && count($kmlCategoryData) > 0) {
            foreach ($kmlCategoryData as $ckey => $category) {
                $defaultKml =     $this->CommonMdl->getResult(
                    'tbl_kml',
                    '*',
                    array(
                        'kml_status' => 1,
                        'category_delete_status' => 'no',
                        'kml_category_id' => $category->kml_category_id
                    ),
                    array('col_name' => 'id', 'order' => 'asc')
                );

                if (!empty($defaultKml)) {
                    $category->defaultKml = $defaultKml;
                    array_push($defaultKmlArray, $category);
                }
            }
        }


        $data['nestedDataArray'] = $dataArray;
        // print_data($dataArray);
        $data['defaultKmlArray'] = $defaultKmlArray;
        $data['kmlLocationData'] = json_encode($kmlFIlesData);
        $data['photoFIlesData'] = json_encode($photoFIlesData);
        $this->load->view('map/map', $data);
    }

    public function indexfiletrAjaxData()
    {
        $kmlFIlesData = array();
        $photoFIlesData = array();
        $defaultKmlArray = array();
        $user_id = $this->session->userdata('cv_user_id');
        $project_category = $this->input->post('project_category_id');
        $division_committee_approval = $this->input->post('division_committee_approval');
        $committee_approval = $this->input->post('committee_approval');
        $mantri_approval = $this->input->post('mantri_approval');
        $switchValue = $this->input->post('switchValue');
        $work_order_issued = $this->input->post('work_order_issued');


        $department_id = ($this->input->post('department_id') != '0') ? $this->input->post('department_id') : '';
        $project_districts_id = ($this->input->post('project_districts_id') != '0') ? $this->input->post('project_districts_id') : '';

        $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
        $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';

        $projectListArr = $this->CommonMdl->rawQueryObj("SELECT tbl_project.project_category_id FROM tbl_project");
        $cateIds = '';
        $whereCate = '';
        $categoryIdArr = [];
        if (!empty($projectListArr)) {
            foreach ($projectListArr as $key => $project) {
                if ($project->project_category_id > 0) {
                    $categoryIdArr[] = $project->project_category_id;
                }
            }
        }
        $CategoryListArr = [];
        if (!empty($categoryIdArr)) {
            $categoryIduqiArr = array_unique($categoryIdArr);
            $cateIds = implode(',', $categoryIduqiArr);
            $whereCate .= " AND project_category_id IN ($cateIds)";
            $sqlCate = "SELECT * FROM `tbl_project_category` WHERE `category_status` = 1 AND `category_delete_status` = 'no' $whereCate";
            $CategoryListArr = $this->CommonMdl->rawQueryObj($sqlCate);
            if (!empty($CategoryListArr)) {
                foreach ($CategoryListArr as $deptData) {
                    $projectCategoryArr[$deptData->project_category_id] = $deptData->category_name;
                }
            }
        }
        $data['CategoryListArr'] = $CategoryListArr;



        $whereCondi = '';
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . ' AND allowed_status = 1) ';




        if ($division_committee_approval != '') {
            $whereCondi .= " AND tbl_project.division_committee_approval = $division_committee_approval";
        }

        if ($committee_approval != '') {
            $whereCondi .= " AND tbl_project.committee_approval = $committee_approval";
        }

        if ($mantri_approval != '') {
            $whereCondi .= " AND tbl_project.mantri_approval = $mantri_approval";
        }

        if ($switchValue != '' && $switchValue == 223) {
            $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if ($switchValue != '' && $switchValue == 0) {
            $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if ($project_category != '' && $project_category != '--Select--') {
            $whereCondi .= " AND tbl_project.project_category_id=$project_category";
        }

        if ($work_order_issued != '') {
            $whereCondi .= " AND tbl_project.work_order_issued = $work_order_issued";
        }

        if ($sfc_efc_psc_type != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = '$sfc_efc_psc_type'";
        }
        if ($sfc_efc_psc_approvals != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_approvals = $sfc_efc_psc_approvals";
        }

        if (!empty($department_id)) {
            $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id  = $department_id)";
        }

        if (isset($project_districts_id) && $project_districts_id != '') {
            $whereCondi .= " AND tbl_project.project_districts_id = '$project_districts_id'";
        }




        $sqlNested = "SELECT  tbl_districts.id, tbl_districts.district_name, tbl_agency.agency_id, tbl_agency.agency_name, tbl_project.project_id, tbl_project.project_title, tbl_project.executing_agency_id FROM tbl_project
		LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.executing_agency_id
		INNER JOIN tbl_districts ON FIND_IN_SET(tbl_districts.id, tbl_project.project_districts_id)
		WHERE tbl_project.project_status = 1 AND tbl_project.project_districts_id <> '' $whereCondi ORDER BY tbl_districts.district_name DESC
		";
        $result = $this->CommonMdl->rawQueryObj($sqlNested);
        $dataArray = [];

        foreach ($result as $row) {
            $getKMLdata = $this->CommonMdl->getResult(
                'tbl_project_location_mapping',
                '*',
                array(
                    'project_id' => $row->project_id,
                    'location_file_type' => 'KML'
                ),
                array('col_name' => 'id', 'order' => 'desc')
            );

            $getPhotodata = $this->CommonMdl->getResult(
                'tbl_project_photo',
                '*',
                array(
                    'project_id' => $row->project_id,
                    'photo_latitude !=' => '',
                    'photo_longitude !=' => ''
                ),
                array('col_name' => 'id', 'order' => 'desc')
            );


            if (!empty($getKMLdata)) {
                $districtId = $row->id;
                $agencyId   = $row->agency_id;

                if (!isset($dataArray[$districtId])) {
                    $dataArray[$districtId] = [
                        'district_id'   => $districtId,
                        'district_name' => $row->district_name,
                        'agencies'      => []
                    ];
                }

                if (!isset($dataArray[$districtId]['agencies'][$agencyId])) {
                    $dataArray[$districtId]['agencies'][$agencyId] = [
                        'agency_id'   => $agencyId,
                        'agency_name' => $row->agency_name,
                        'projects'    => []
                    ];
                }

                $dataArray[$districtId]['agencies'][$agencyId]['projects'][] = [
                    'project_id'     => $row->project_id,
                    'project_title'  => $row->project_title,
                    'project_kmlData' => $getKMLdata,
                    'project_photoData' => $getPhotodata
                ];
                // foreach ($getKMLdata as $kml) {
                // 	$kml->project_title = getProjectNameById($kml->project_id);
                // 	$kmlFIlesData[] = $kml;
                // }
                // foreach ($getPhotodata as $photo) {
                // 	$photo->project_title = getProjectNameById($kml->project_id);
                // 	$photoFIlesData[] = $photo;
                // }
            }
        }

        $kmlCategoryData = $this->CommonMdl->getResult(
            'tbl_kml_category',
            '*',
            array(
                'category_status' => 1,
                'category_delete_status' => 'no'
            ),
            array('col_name' => 'kml_category_id', 'order' => 'asc')
        );
        if (!empty($kmlCategoryData) && count($kmlCategoryData) > 0) {
            foreach ($kmlCategoryData as $ckey => $category) {
                $defaultKml =     $this->CommonMdl->getResult(
                    'tbl_kml',
                    '*',
                    array(
                        'kml_status' => 1,
                        'category_delete_status' => 'no',
                        'kml_category_id' => $category->kml_category_id
                    ),
                    array('col_name' => 'id', 'order' => 'asc')
                );

                if (!empty($defaultKml)) {
                    $category->defaultKml = $defaultKml;
                    array_push($defaultKmlArray, $category);
                }
            }
        }


        $data['nestedDataArray'] = $dataArray;
        // print_data($dataArray);
        $data['defaultKmlArray'] = $defaultKmlArray;
        $data['kmlLocationData'] = json_encode($kmlFIlesData);
        $data['photoFIlesData'] = json_encode($photoFIlesData);

        if (!empty($dataArray)) {
            $res['projectListHtml'] = $this->load->view('map/mapFilterAjaxView', $data, true);
            $res['status'] = 1;
            $res['msg'] = 'projet found!!';
            echo json_encode($res);
            exit;
        } else {
            $res['projectListHtml'] = '';
            $res['status'] = 0;
            $res['msg'] = 'No Project Found';
            echo json_encode($res);
            exit;
        }
    }


    public function getFilteredKmlDaTa()
    {

        $user_id = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        $kmlFIlesData = array();
        $photoesData = array();
        $whereCondi .= ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . '  AND allowed_status = 1) ';
        $project_districts_id = $this->input->post('districtIDs');
        $agencyIDs = $this->input->post('agencyIDs');
        $projectIDs = $this->input->post('projectIDs');
        $kmlIDs = $this->input->post('kmlIDs');
        $checkPhotos = $this->input->post('checkPhotos');
        $category_IDs = $this->input->post('category_IDs');
        $category_Kml_IDs = $this->input->post('category_Kml_IDs');


        $project_category = $this->input->post('project_category_id');
        $division_committee_approval = $this->input->post('division_committee_approval');
        $committee_approval = $this->input->post('committee_approval');
        $mantri_approval = $this->input->post('mantri_approval');
        $switchValue = $this->input->post('switchValue');
        $work_order_issued = $this->input->post('work_order_issued');

        $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
        $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';

        $department_id = ($this->input->post('department_id') != '0') ? $this->input->post('department_id') : '';
        $project_districts_id_filter = ($this->input->post('project_districts_id') != '0') ? $this->input->post('project_districts_id') : '';

        if (!empty($project_districts_id)) {
            $whereCondi .= " AND (";
            $districtConds = [];
            foreach ($project_districts_id as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", tbl_project.project_districts_id)";
            }
            $whereCondi .= implode(" OR ", $districtConds) . ")";
        } else if (!empty($kmlIDs)) {
        } else if (!empty($category_IDs) || !empty($category_Kml_IDs)) {
            $categories = implode(',', $category_IDs);
            $categories = str_replace("Select,", "", $categories);
            if ($categories != '') {
                $whereCateCondi = " AND tbl_kml_category.kml_category_id IN($categories)";
            }
        } else if (!empty($checkPhotos) && $checkPhotos == 1) {
        } else {
            $data['kmlLocationData'] = json_encode($kmlFIlesData);
            $data['photoLocationData'] = json_encode($photoesData);
            echo json_encode($data);
            exit;
        }

        if (!empty($agencyIDs)) {
            $departmentIds = implode(',', $agencyIDs);
            $departmentIds = str_replace("Select,", "", $departmentIds);

            if ($departmentIds != '') {
                $whereCondi .= " AND  tbl_project.executing_agency_id IN($departmentIds)";
            }
        }
        if (!empty($projectIDs)) {
            $project_IDs = implode(',', $projectIDs);
            $project_IDs = str_replace("Select", "", $project_IDs);
            if ($project_IDs != '') {
                $whereCondi .= " AND  tbl_project.project_id IN($project_IDs)";
            }
        }

        if ($division_committee_approval != '') {
            $whereCondi .= " AND tbl_project.division_committee_approval = $division_committee_approval";
        }

        if ($committee_approval != '') {
            $whereCondi .= " AND tbl_project.committee_approval = $committee_approval";
        }

        if ($mantri_approval != '') {
            $whereCondi .= " AND tbl_project.mantri_approval = $mantri_approval";
        }

        if ($switchValue != '' && $switchValue == 223) {
            $whereCondi .= " AND FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if ($switchValue != '' && $switchValue == 0) {
            $whereCondi .= " AND NOT FIND_IN_SET(223, tbl_project.budget_type) ";
        }
        if ($project_category != '' && $project_category != '--Select--') {
            $whereCondi .= " AND tbl_project.project_category_id=$project_category";
        }
        if ($work_order_issued != '') {
            $whereCondi .= " AND tbl_project.work_order_issued = $work_order_issued";
        }

        if ($sfc_efc_psc_type != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_type = '$sfc_efc_psc_type'";
        }
        if ($sfc_efc_psc_approvals != '') {
            $whereCondi .= " AND tbl_project.sfc_efc_psc_approvals = $sfc_efc_psc_approvals";
        }

        if (!empty($department_id)) {
            $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id  = $department_id)";
        }

        if (isset($project_districts_id_filter) && $project_districts_id_filter != '') {
            $whereCondi .= " AND FIND_IN_SET(" . (int)$project_districts_id_filter . ", tbl_project.project_districts_id)";
        }

        if (!empty($project_districts_id) || !empty($agencyIDs) || !empty($projectIDs) || !empty($kmlIDs)) {

            $sqlNested = "SELECT  tbl_project.* FROM tbl_project
			WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted=0 $whereCondi ";
            $result = $this->CommonMdl->rawQueryObj($sqlNested);
        } else {
            $result = [];
        }

        $projectIds = [];
        foreach ($result as $row) {
            $projectIds[] = (int)$row->project_id;
        }
        $projectIds = array_values(array_unique(array_filter($projectIds)));

        if (!empty($projectIds) && !empty($kmlIDs)) {
            $kmlIDs = array_values(array_unique(array_filter(array_map('intval', $kmlIDs))));
            if (!empty($kmlIDs)) {
                $this->db->select('tbl_project_location_mapping.*, tbl_project.project_title');
                $this->db->from('tbl_project_location_mapping');
                $this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_location_mapping.project_id', 'left');
                $this->db->where('tbl_project_location_mapping.location_file_type', 'KML');
                $this->db->where_in('tbl_project_location_mapping.project_id', $projectIds);
                $this->db->where_in('tbl_project_location_mapping.id', $kmlIDs);
                $this->db->order_by('tbl_project_location_mapping.id', 'desc');
                $getKMLdata = $this->db->get()->result_array();
                if (!empty($getKMLdata)) {
                    foreach ($getKMLdata as $kml) {
                        array_push($kmlFIlesData, $kml);
                    }
                }
            }
        }

        if (!empty($category_Kml_IDs) && empty($category_IDs)) {
            $categoryKmlIds = array_values(array_unique(array_filter(array_map('intval', $category_Kml_IDs))));
            if (!empty($categoryKmlIds)) {
                $this->db->select('tbl_kml.*');
                $this->db->from('tbl_kml');
                $this->db->where('tbl_kml.category_delete_status', 'no');
                $this->db->where('tbl_kml.kml_status', 1);
                $this->db->where_in('tbl_kml.id', $categoryKmlIds);
                $this->db->order_by('tbl_kml.id', 'asc');
                $getKMLdata = $this->db->get()->result_array();
                if (!empty($getKMLdata)) {
                    foreach ($getKMLdata as $kml) {
                        $kml['project_title'] = '';
                        array_push($kmlFIlesData, $kml);
                    }
                }
            }
        } else if (!empty($category_IDs) && count($category_IDs) > 0) {
            $categories = implode(',', $category_IDs);
            $categories = str_replace("Select,", "", $categories);
            $whereCateCondi = " AND tbl_kml_category.kml_category_id IN($categories)";
            $kmlCategory = "SELECT  tbl_kml_category.* FROM tbl_kml_category WHERE tbl_kml_category.category_delete_status = 'no' AND tbl_kml_category.category_status=1 $whereCateCondi ";
            $result = $this->CommonMdl->rawQueryObj($kmlCategory);
            if (!empty($result) && count($result) > 0) {
                foreach ($result as $Cket => $category) {
                    $this->db->select('tbl_kml.*');
                    $this->db->from('tbl_kml');
                    $this->db->where('tbl_kml.kml_category_id', $category->kml_category_id);
                    $this->db->where('tbl_kml.category_delete_status', 'no');
                    $this->db->where('tbl_kml.kml_status', 1);
                    if (!empty($category_Kml_IDs)) {
                        $this->db->where_in('tbl_kml.id', $category_Kml_IDs);
                    }
                    $query = $this->db->get();
                    $getKMLdata = $query->result_array();
                    if (!empty($getKMLdata)) {
                        foreach ($getKMLdata as $kkey => $kml) {
                            $kml['project_title'] = '';
                            array_push($kmlFIlesData, $kml);
                        }
                    }
                }
            }
        }

        $data['kmlLocationData'] = json_encode($kmlFIlesData);
        if ($checkPhotos == 1) {
            $photoesData = $this->getphotoDatabyProject();
        }

        $data['photoLocationData'] = json_encode($photoesData);
        echo json_encode($data);
        exit;
    }

    public function getphotoDatabyProject()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $whereCondi = '';

        $kmlFIlesData = array();
        $photoLocationData = array();

        $whereCondi .= ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . '  AND allowed_status = 1) ';

        $project_districts_id = $this->input->post('districtIDs');
        $agencyIDs = $this->input->post('agencyIDs');

        $projectIDs = $this->input->post('projectIDs');
        $kmlIDs = $this->input->post('kmlIDs');

        $category_IDs = $this->input->post('category_IDs');
        $category_Kml_IDs = $this->input->post('category_Kml_IDs');

        if (!empty($project_districts_id)) {
            $whereCondi .= " AND (";
            $districtConds = [];
            foreach ($project_districts_id as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", tbl_project.project_districts_id)";
            }
            $whereCondi .= implode(" OR ", $districtConds) . ")";
        }
        if (!empty($category_IDs)) {
            $categories = implode(',', $category_IDs);
            $categories = str_replace("Select,", "", $categories);
            $whereCateCondi = " AND tbl_kml_category.kml_category_id IN($categories)";
        }

        if (!empty($agencyIDs)) {
            $departmentIds = implode(',', $agencyIDs);
            $departmentIds = str_replace("Select,", "", $departmentIds);

            if ($departmentIds != '') {
                $whereCondi .= " AND  tbl_project.executing_agency_id IN($departmentIds)";
            }
        }

        if (!empty($projectIDs)) {
            $project_IDs = implode(',', $projectIDs);
            $project_IDs = str_replace("Select", "", $project_IDs);
            if ($project_IDs != '') {
                $whereCondi .= " AND  tbl_project.project_id IN($project_IDs)";
            }
        }

        $projectsList = "SELECT  tbl_project.* FROM tbl_project	WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted=0 $whereCondi ";
        $result = $this->CommonMdl->rawQueryObj($projectsList);

        $projectIds = [];
        foreach ($result as $row) {
            $projectIds[] = (int)$row->project_id;
        }
        $projectIds = array_values(array_unique(array_filter($projectIds)));

        if (!empty($projectIds)) {
            $this->db->select('tbl_project_photo.*, tbl_project.project_title');
            $this->db->from('tbl_project_photo');
            $this->db->join('tbl_project', 'tbl_project.project_id = tbl_project_photo.project_id', 'left');
            $this->db->where_in('tbl_project_photo.project_id', $projectIds);
            $this->db->where('tbl_project_photo.photo_latitude !=', '');
            $this->db->where('tbl_project_photo.photo_longitude !=', '');
            $this->db->where('tbl_project_photo.is_deleted', 0);
            $this->db->order_by('tbl_project_photo.id', 'desc');
            $getPhotodata = $this->db->get()->result();
            if (!empty($getPhotodata)) {
                foreach ($getPhotodata as $photo) {
                    $photo->createdDate = date('d-m-Y', strtotime($photo->created_on));
                    $photo->createdByName = getUserNameById($photo->created_by);
                    $photoLocationData[] = $photo;
                }
            }
        }

        return $photoLocationData;
        // $data['photoLocationData'] =$photoLocationData;
        // return $data;
    }


    function downloadKmlZip()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        $whereCondi .= ' AND tbl_project.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $user_id . '  AND allowed_status = 1) ';

        $project_districts_id = $this->input->post('districtIDs');
        $agencyIDs = $this->input->post('agencyIDs');

        $projectIDs = $this->input->post('projectIDs');
        $kmlIDs = $this->input->post('kmlIDs');

        $category_IDs = $this->input->post('category_IDs');
        $category_Kml_IDs = $this->input->post('category_Kml_IDs');

        if (!empty($project_districts_id)) {
            $whereCondi .= " AND (";
            $districtConds = [];
            foreach ($project_districts_id as $districtId) {
                $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", tbl_project.project_districts_id)";
            }
            $whereCondi .= implode(" OR ", $districtConds) . ")";
        }
        if (!empty($category_IDs)) {
            $categories = implode(',', $category_IDs);
            $categories = str_replace("Select,", "", $categories);
            $whereCateCondi = " AND tbl_kml_category.kml_category_id IN($categories)";
        }

        if (!empty($agencyIDs)) {
            $departmentIds = implode(',', $agencyIDs);
            $departmentIds = str_replace("Select,", "", $departmentIds);

            if ($departmentIds != '') {
                $whereCondi .= " AND  tbl_project.executing_agency_id IN($departmentIds)";
            }
        }

        if (!empty($projectIDs)) {
            $project_IDs = implode(',', $projectIDs);
            $project_IDs = str_replace("Select", "", $project_IDs);
            if ($project_IDs != '') {
                $whereCondi .= " AND  tbl_project.project_id IN($project_IDs)";
            }
        }

        $sql = "SELECT lm.location_data 
        FROM tbl_project_location_mapping lm
        JOIN tbl_project ON lm.project_id = tbl_project.project_id 
        WHERE lm.location_file_type = 'KML' $whereCondi";
        $result = $this->CommonMdl->rawQueryObj($sql);

        // 2. Setup Paths
        $temp_folder = FCPATH . 'uploads/download_kml/';
        $zipName = "KML_Export_" . time() . ".zip";
        $zipPath = FCPATH . 'uploads/' . $zipName;

        // Create the temporary folder if it doesn't exist
        if (!is_dir($temp_folder)) {
            mkdir($temp_folder, 0777, true);
        }

        $zip = new \ZipArchive();
        $files_to_cleanup = [];

        if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
            foreach ($result as $data) {
                $file = $data->location_data;
                $source_file = FCPATH . 'uploads/location_document/' . $file;
                $copied_file = $temp_folder . $file;

                if (file_exists($source_file)) {
                    if (copy($source_file, $copied_file)) {
                        $zip->addFile($copied_file, $file);
                        $files_to_cleanup[] = $copied_file;
                    }
                }
            }
            $zip->close();

            foreach ($files_to_cleanup as $temp_file) {
                if (file_exists($temp_file)) {
                    unlink($temp_file);
                }
            }

            if (file_exists($zipPath)) {
                header('Content-Type: application/zip');
                header('Content-Disposition: attachment; filename="' . $zipName . '"');
                header('Content-Length: ' . filesize($zipPath));
                header("Pragma: no-cache");
                header("Expires: 0");

                ob_clean();
                flush();
                readfile($zipPath);

                unlink($zipPath);
                exit;
            }
        } else {
            echo "Error: Could not create ZIP archive.";
        }
    }
}
