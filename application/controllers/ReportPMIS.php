<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class ReportPMIS extends MY_Controller
{


    public function __construct()
    {
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        $this->load->model('PMISModel');
        isUserLoggedIn();
    }
    private function _buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$cost_range='')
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

        // if (!empty($agency_id)) {
        //     $ids = implode(",", array_map('intval', (array)$agency_id));
        //     $filterSql .= " AND p.executing_agency_id IN ($ids)";
        // }
        if (!empty($agency_id)) {
            $ids = array_filter((array)$agency_id);
            if (!empty($ids)) {
                $ids = implode(",", array_map('intval', $ids));
                $filterSql .= " AND p.executing_agency_id IN ($ids)";
            }
        }

        // ✅ SFC / EFC / PSC (STRING)
        if (!empty($sfc_efc_psc_type)) {
            $type = $this->db->escape($sfc_efc_psc_type);
            $filterSql .= " AND p.sfc_efc_psc_type = $type";
        }

        // ✅ Approval (INT)
        if (!empty($sfc_efc_psc_approvals)) {
            $approval = (int)$sfc_efc_psc_approvals;
            $filterSql .= " AND p.sfc_efc_psc_approvals = $approval";
        }
        if ($switchValue == 1) {
            $filterSql .= " AND FIND_IN_SET(1, p.mantri_approval)";
        }

        if ($switchValue == 2) {
            $filterSql .= " AND FIND_IN_SET(2, p.mantri_approval)";
        }
        if ($switchValue == 0) {
            $filterSql .= " AND NOT FIND_IN_SET(3, p.mantri_approval)";
        }

        if (!empty($cost_range) && is_array($cost_range)) {
            $costconditions = [];
            foreach ($cost_range as $range) {
                $range = trim($range);
                if ($range !== '') {
                    $costconditions[] = "p.mantri_sanctioned_amount $range";
                }
            }
            if (!empty($costconditions)) {
                $filterSql .= " AND (" . implode(' OR ', $costconditions) . ")";
            }
        }


        return $filterSql;
    }
    private function _buildPendingSql($type)
    {
        $whereCondi = "";


        if (!empty($type) && $type == 'dpr_pending') {
            $whereCondi .= " AND p.dpr_status = 1";
        }


        if (!empty($type) && $type == 'technical_pending') {
            $whereCondi .= " AND p.dpr_status = 2 AND p.technical_sanction = 2";
        }

        if (!empty($type) && $type == 'administrative_pending') {
            $whereCondi .= " AND ((p.technical_sanction=1 AND p.administrative_sanction = 2) OR (p.dpr_status= 4 AND p.administrative_sanction = 2))";
        }

        if (!empty($type) && $type == 'tender_pending') {
            $whereCondi .= "  AND (p.administrative_sanction=1 and p.tender_published = 0 )";
        }

        if (!empty($type) && $type == 'techncialEvaluation_pending') {
            $whereCondi .= " AND p.tender_published = 1 AND p.technical_evaluation = 0";
        }

        if (!empty($type) && $type == 'financialEvaluation_pending') {
            $whereCondi .= " AND p.tender_published = 1 AND p.financial_evaluation = 0";
        }

        if (!empty($type) && $type == 'financialSanction_pending') {
            $whereCondi .= " AND p.tender_published = 1 AND p.financial_sanction = 0";
        }

        if (!empty($type) && $type == 'loa_pending') {
            $whereCondi .= " AND p.loi_issued = 0";
        }

        if (!empty($type) && $type == 'agreement_pending') {
            $whereCondi .= " AND p.agreement_signed = 0";
        }

        if (!empty($type) && $type == 'workorder_pending') {
            $whereCondi .= " AND p.work_order_issued = 0";
        }

        return $whereCondi;
    }




    public function filterAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id_f');
        $department_id = $this->input->post('department_id_f');
        $agency_id = $this->input->post('agency_id_f');
        $type = $this->input->post('type');
        $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
        $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';
        $cost_range = ($this->input->post('cost_range') != '') ? $this->input->post('cost_range') : '';

        $response = [];

        if ($type == 'reset') {

            header('Content-Type: application/json');

            $districtList   = $this->PMISModel->getDistrict($user_id);
            $departmentList = $this->PMISModel->getDepartment($user_id, null);
            $agencyList     = $this->PMISModel->getAgency($user_id, null, null);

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


            echo json_encode([
                'success'    => true,
                'district'   => $districtHtml,
                'department' => $departmentHtml,
                'agency'     => $agencyHtml,
            ]);
            exit;
        }


        if ($type == 'department') {
            $departmentList = $this->PMISModel->getDepartment($user_id, $district_id);
            $agencyList = $this->PMISModel->getAgency($user_id, $district_id, null);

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


            $response = [
                'department' => $departmentHtml,
                'agency' => $agencyHtml,
            ];

            echo json_encode($response);
        } elseif ($type == 'agency') {
            $agencyList = $this->PMISModel->getAgency($user_id, $district_id, $department_id);

            $agencyHtml = '';
            if (!empty($agencyList)) {
                $agencyHtml = '<option value="">Select Agency</option>';
                foreach ($agencyList as $dataVal) {
                    $agencyHtml .= '<option value="' . htmlspecialchars($dataVal->agency_id) . '">' . htmlspecialchars($dataVal->agency) . '</option>';
                }
            } else {
                $agencyHtml = '<option value="">Agency not found</option>';
            }


            $response = [
                'agency' => $agencyHtml,
            ];

            echo json_encode($response);
        }
    }
    public function getAgencyDepartmentWise($user_id, $district_id = '', $department_id = '', $agency_id = '', $sfc_efc_psc_type = '', $sfc_efc_psc_approvals = '', $departmentId = '',$switchValue='',$cost_range='')
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$cost_range);
        $wherecond = "";
        if (!empty($departmentId)) {
            $wherecond .= " AND p.project_department_id = $departmentId";
        }

        $sql = "
      SELECT DISTINCT p.executing_agency_id as agency_id,a.agency_name as agency
      FROM tbl_project p
      JOIN tbl_agency a ON a.agency_id=p.executing_agency_id
      JOIN tbl_user_project up ON up.project_id = p.project_id
      WHERE  p.is_deleted = 0

      AND p.project_status = 1
      AND up.user_id = {$user_id}
      AND up.allowed_status = 1
      $filterSql $wherecond

      ";
        // echo $sql;
        // die;
        return  $this->CustomMdl->rawQueryObject($sql);
    }

    public function deptProjectAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id_f');
        $department_id = $this->input->post('department_id_f');
        $agency_id = $this->input->post('agency_id_f');
        $type = $this->input->post('type');
        $departmentId = $this->input->post('departmentId');
        $agencyId = $this->input->post('agencyId');
        $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
        $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';
        $cost_range = ($this->input->post('cost_range') != '') ? $this->input->post('cost_range') : '';
         $switchValue = $this->input->post('switchValue');



        // Fetch projects for each department
        $data['departmentName'] = $this->getDepartment($user_id, $district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$cost_range, $departmentId);
        $data['agencyName'] = $this->getAgencyDepartmentWise($user_id, $district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals, $departmentId,$switchValue,$cost_range);

        $data['projectList'] = $this->getProjectByDepartmentId(
            $user_id,
            $departmentId,
            $district_id,
            $department_id,
            $agency_id,
            $sfc_efc_psc_type,
            $sfc_efc_psc_approvals,$switchValue,$cost_range,
            $type,
            $agencyId

        );


        $response = [
            'status' => true,
            '_html' => $this->load->view('ReportPMIS/SimhasthFundSummaryDeptProjectListAjax', $data, true)
        ];

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    public function deptProjectDataAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id_f');
        $department_id = $this->input->post('department_id_f');
        $agency_id = $this->input->post('agency_id_f');
        $type = $this->input->post('type');
        $departmentId = $this->input->post('departmentId');
        $agencyId = $this->input->post('agencyId');
        $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
        $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';
         $switchValue = $this->input->post('switchValue');
         $cost_range = ($this->input->post('cost_range') != '') ? $this->input->post('cost_range') : '';



        // Fetch projects for each department

        $data['projectList'] = $this->getProjectByDepartmentId(
            $user_id,
            $departmentId,
            $district_id,
            $department_id,
            $agency_id,
            $sfc_efc_psc_type,
            $sfc_efc_psc_approvals,$switchValue,$cost_range,
            $type,
            $agencyId

        );


        $response = [
            'status' => true,
            '_html' => $this->load->view('ReportPMIS/SimhasthFundSummaryProjectTableDataAjax', $data, true),
        ];

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function statusKeyAjax(){
         $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id_f');
        $department_id = $this->input->post('department_id_f');
        $agency_id = $this->input->post('agency_id_f');
        $type = $this->input->post('type');
        $departmentId = $this->input->post('departmentId');
        $agencyId = $this->input->post('agencyId');
        $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
        $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';
         $switchValue = $this->input->post('switchValue');
         $cost_range = ($this->input->post('cost_range') != '') ? $this->input->post('cost_range') : '';



        // Fetch projects for each department
        $data['departmentName'] = $this->getDepartment($user_id, $district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$cost_range, $departmentId);
        $data['agencyName'] = $this->getAgencyDepartmentWise($user_id, $district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals, $departmentId,$switchValue,$cost_range);

        $data['projectList'] = $this->getProjectByDepartmentId(
            $user_id,
            $departmentId,
            $district_id,
            $department_id,
            $agency_id,
            $sfc_efc_psc_type,
            $sfc_efc_psc_approvals,$switchValue,$cost_range,
            $type,
            $agencyId

        );


        $response = [
            'status' => true,
            '_html' => $this->load->view('ReportPMIS/SimhasthFundSummaryStatusKeyAjax', $data, true)
        ];

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));

    }

    public function getDepartment($user_id, $district_id = '', $department_id = '', $agency_id = '', $sfc_efc_psc_type = '', $sfc_efc_psc_approvals = '',$switchValue='',$cost_range = '', $departmentId = '' )
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$cost_range);
        $wherecond = "";
        if (!empty($departmentId)) {
            $wherecond .= " AND p.project_department_id = $departmentId";
        }

        $sql = "
      SELECT DISTINCT p.project_department_id as deprt_id,a.agency_name as department
      FROM tbl_project p
      JOIN tbl_agency a ON a.agency_id=p.project_department_id
      JOIN tbl_user_project up ON up.project_id = p.project_id
      AND p.project_status = 1
      AND up.user_id = {$user_id}
      AND up.allowed_status = 1
      $filterSql $wherecond

      ";
        // echo $sql;
        // die;
        return  $this->CustomMdl->rawQueryObject($sql);
    }
    public function getAgency($user_id)
    {

        $sql = "
      SELECT DISTINCT  p.executing_agency_id as agency_id,a.agency_name as agency
      FROM tbl_project p
      JOIN tbl_agency a ON a.agency_id=p.executing_agency_id
      JOIN tbl_user_project up ON up.project_id = p.project_id
      WHERE  p.is_deleted = 0
      AND p.project_status = 1
      AND up.user_id = {$user_id}
      AND up.allowed_status = 1

      ";
        return  $this->CustomMdl->rawQueryObject($sql);
    }
    public function getProjectByDepartmentId($user_id, $department_id1, $district_id = '', $department_id = '', $agency_id = '', $sfc_efc_psc_type = '', $sfc_efc_psc_approvals = '',$switchValue='', $cost_range = '', $type = '',$agencyId='')
    {


        // echo $department_id1; die;
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$cost_range);
        $pedingSection = $this->_buildPendingSql($type);
        $agencyFilter = !empty($agencyId) ? " AND p.executing_agency_id = ".intval($agencyId)." " : "";

        $sql = "
          SELECT p.project_id,
          p.project_department_id,
          b.agency_name as agency_name,
          p.project_title as title,
          p.project_title_hi as title_hi,
          ROUND(p.proposed_tentative_cost / 10000000, 2) AS total_cost,
          p.mantri_approval_date,
          p.technical_sanction_date,
          DATEDIFF(CURDATE(), p.technical_sanction_date) as technical_sanction_day,
          p.technical_sanction_amount,
          ROUND(p.technical_sanction_amount / 10000000, 2) AS technical_sanction_amounts,
          p.administrative_sanction_date,
          DATEDIFF(CURDATE(), p.administrative_sanction_date) as administrative_sanction_day,
          p.administrative_sanction_amount,
          ROUND(p.administrative_sanction_amount / 10000000, 2) AS administrative_sanction_amounts,
          p.work_order_issued_date,
          DATEDIFF(CURDATE(),p.work_order_issued_date) as work_order_issued_day,
          p.project_completion_date,
          DATEDIFF(CURDATE(),p.project_completion_date) as project_completion_day,
          p.expected_completion_date,
          DATEDIFF(CURDATE(),p.expected_completion_date) as expected_completion_day,
          p.physical_progress,
          p.loi_date,
          DATEDIFF(CURDATE(),p.loi_date) as loi_day,
          p.agreement_date,
          DATEDIFF(CURDATE(),p.agreement_date) as agreement_day,
          p.pro_completion_date,
          DATEDIFF(CURDATE(),p.pro_completion_date) as pro_completion_day,
          p.tender_published_date,
          DATEDIFF(CURDATE(),p.tender_published_date) as tender_published_day,
          count(tender_call.project_id) as tender_call,
          p.technical_evaluation,
          p.technical_evaluation_date,
          DATEDIFF(CURDATE(),p.technical_evaluation_date) as technical_evaluation_day,
          p.financial_evaluation,
          p.financial_evaluation_date,
          DATEDIFF(CURDATE(),p.financial_evaluation_date) as financial_evaluation_day,

          p.tender_successful,
          p.requiredPhysicalPercentage,
          p.land_acquisition_req,
          p.land_acquisition_status,
          p.land_type,
          p.land_description,
          p.land_area,
          p.land_acquisition_amount,
          p.land_compensation_amount,
          p.la_progress,
          p.financial_progress,
          remark.project_remark AS latest_remark,
          remark.creator_name AS remark_by,
          remark.created_date AS remark_date,
          ROUND(IFNULL(d_agg.simhasth_sanctioned, 0) / 10000000, 2) AS simhasth_cost,
            ROUND(IFNULL(d_agg.dept_sanctioned, 0) / 10000000, 2) AS department_cost,
            ROUND(IFNULL(d_agg.pp_sanctioned, 0) / 10000000, 2) AS pp_cost,
            ROUND((IFNULL(d_agg.simhasth_sanctioned, 0) +  IFNULL(d_agg.dept_sanctioned, 0) +  IFNULL(d_agg.pp_sanctioned, 0)) / 10000000, 2) AS total_cost,
          Max(CASE
                  WHEN dam.agency_id = 223 THEN 'simhasth'
                  WHEN dam.agency_id = p.project_department_id OR dam.agency_id = 258 THEN 'departmental'
                  ELSE 'ppp'
              END ) AS agency_category,
          p.dpr_status,
          p.financial_sanction,
          p.agreement_amount,
          ROUND(p.agreement_amount / 10000000, 2) AS agreement_amounts,
          p.technical_sanction,
          p.administrative_sanction,
          p.tender_published,
          p.loi_issued,
          p.agreement_signed,
          p.work_order_issued
          FROM tbl_project p
          JOIN tbl_user_project up ON up.project_id= p.project_id
          JOIN  tbl_agency b ON b.agency_id=p.executing_agency_id
          JOIN  tbl_agency a ON a.agency_id=p.project_department_id
          Left JOIN tbl_project_donar_agency_mapping dam ON dam.project_id =p.project_id and dam.status=1
          Left JOIN tbl_project_add_new_call tender_call ON tender_call.project_id =p.project_id
          LEFT JOIN (
              SELECT r1.fk_project_id, r1.project_remark, u.user_full_name AS creator_name,r1.created_date as created_date
              FROM tbl_project_remark r1
              LEFT JOIN tbl_user u ON u.user_id = r1.created_by
              WHERE r1.id = (
                  SELECT MAX(r2.id)
                  FROM tbl_project_remark r2
                  WHERE r2.fk_project_id = r1.fk_project_id
              )
          )remark ON remark.fk_project_id = p.project_id
          LEFT JOIN (
              SELECT
                  dam.project_id,
                  SUM(CASE WHEN dam.agency_id = 223 THEN dam.fund_sanctioned_amount ELSE 0 END) AS simhasth_sanctioned,
                  SUM(CASE WHEN dam.agency_id = p_inner.project_department_id THEN dam.fund_sanctioned_amount ELSE 0 END) AS dept_sanctioned,
                  SUM(CASE WHEN dam.agency_id NOT IN (223, p_inner.project_department_id) THEN dam.fund_sanctioned_amount ELSE 0 END) AS pp_sanctioned
              FROM tbl_project_donar_agency_mapping dam
              JOIN tbl_project p_inner ON p_inner.project_id = dam.project_id
              WHERE dam.status=1
              GROUP BY dam.project_id
          ) d_agg ON d_agg.project_id = p.project_id
          WHERE  p.is_deleted = 0

            AND p.project_status = 1
            AND up.user_id = {$user_id}
            AND up.allowed_status = 1
            AND a.agency_id={$department_id1}
            $agencyFilter
            $filterSql
            $pedingSection
          GROUP BY p.project_id
          ORDER BY
          CASE
              WHEN p.dpr_status = 1 OR p.dpr_status IS NULL THEN 1
              WHEN (p.technical_sanction = 0 OR p.technical_sanction IS NULL) THEN 2
              WHEN (p.administrative_sanction = 0 OR p.administrative_sanction IS NULL) THEN 3
              WHEN (p.tender_published = 0 OR p.tender_published IS NULL) THEN 4
              WHEN (p.loi_issued = 0 OR p.loi_issued IS NULL) THEN 5
              WHEN (p.agreement_signed = 0 OR p.agreement_signed IS NULL) THEN 6
              WHEN (p.work_order_issued = 0 OR p.work_order_issued IS NULL) THEN 7
              WHEN p.work_order_issued = 1 THEN 8
              ELSE 2
          END ASC

          ";
        //    echo $sql;die;

        return  $this->CustomMdl->rawQueryObject($sql);
    }


    public function getDepartemtnWiseProjectList($user_id, $department_id1, $district_id = '', $department_id = '', $agency_id = '', $sfc_efc_psc_type = '', $sfc_efc_psc_approvals = '',$switchValue='',$cost_range='')
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$cost_range);

        $baseQuery = "
      SELECT p.project_id,p.project_title
      FROM tbl_project p
      JOIN tbl_user_project up ON up.project_id=p.project_id
      WHERE p.is_deleted=0

        AND p.project_status = 1
        AND up.user_id = {$user_id}
        AND up.allowed_status = 1
        AND p.project_department_id = {$department_id1}
        ";

        $sqlDpr = $baseQuery . " " . $filterSql . " AND p.dpr_status = 1";
        $sqlTechnicalSanction = $baseQuery . " " . $filterSql . " AND p.dpr_status = 2 AND p.technical_sanction = 2";
        $sqlAdministrative = $baseQuery . " " . $filterSql . " AND ((p.technical_sanction = 1 AND p.administrative_sanction = 2) OR (p.dpr_status = 4 AND p.administrative_sanction = 2))";
        $sqlTender = $baseQuery . " " . $filterSql . " AND ((p.tender_published = 1 AND (p.tender_successful = 0 OR p.tender_successful = 2)) AND (p.tender_published = 1 AND (p.loi_issued = 0 OR p.loi_issued IS NULL)))";
        $sqlLoi = $baseQuery . " " . $filterSql . " AND p.loi_issued = 1";
        $sqlAgreement = $baseQuery . " " . $filterSql . " AND p.agreement_signed = 1";
        $sqlWorkOrder = $baseQuery . " " . $filterSql . " AND p.work_order_issued = 1";



        $data['dprList'] = $this->CustomMdl->rawQueryObject($sqlDpr);
        $data['technicalSanctionList'] = $this->CustomMdl->rawQueryObject($sqlTechnicalSanction);
        $data['administrativeList'] = $this->CustomMdl->rawQueryObject($sqlAdministrative);
        $data['tenderList'] = $this->CustomMdl->rawQueryObject($sqlTender);
        $data['loiList'] = $this->CustomMdl->rawQueryObject($sqlLoi);
        $data['agreementList'] = $this->CustomMdl->rawQueryObject($sqlAgreement);
        $data['workOrderList'] = $this->CustomMdl->rawQueryObject($sqlWorkOrder);
        return $data;
    }

    public function getAgencyWiseProjectList($user_id, $agency_id1, $district_id = '', $department_id = '', $agency_id = '', $sfc_efc_psc_type = '', $sfc_efc_psc_approvals = '',$switchValue='',$cost_range='')
    {
        $filterSql = $this->_buildFilterSql($district_id, $department_id, $agency_id, $sfc_efc_psc_type, $sfc_efc_psc_approvals,$switchValue,$cost_range);

        $baseQuery = "
      SELECT p.project_id,p.project_title
      FROM tbl_project p
      JOIN tbl_user_project up ON up.project_id=p.project_id
      WHERE p.is_deleted=0

        AND p.project_status = 1
        AND up.user_id = {$user_id}
        AND up.allowed_status = 1
        AND p.executing_agency_id = {$agency_id1}
        ";

        $sqlDpr = $baseQuery . " " . $filterSql . "AND p.dpr_status=1";
        $sqlTechnicalSanction = $baseQuery . " " . $filterSql . "AND p.dpr_status=2 AND p.technical_sanction=2";
        $sqlAdministrative = $baseQuery . " " . $filterSql . "AND ((p.technical_sanction=1 AND p.administrative_sanction = 2 ) OR (p.dpr_status=4 AND p.administrative_sanction = 2)) ";
        $sqlTender = $baseQuery . " " . $filterSql . "AND ((p.tender_published = 1 AND (p.tender_successful = 0 OR p.tender_successful = 2)) AND (p.tender_published=1 AND (p.loi_issued=0 OR p.loi_issued IS NULL))) ";
        $sqlLoi = $baseQuery . " " . $filterSql . "AND p.loi_issued=1";
        $sqlAgreement = $baseQuery . " " . $filterSql . "AND p.agreement_signed=1";
        $sqlWorkOrder = $baseQuery . " " . $filterSql . "AND p.work_order_issued = 1";

        $data['dprList'] = $this->CustomMdl->rawQueryObject($sqlDpr);
        $data['technicalSanctionList'] = $this->CustomMdl->rawQueryObject($sqlTechnicalSanction);
        $data['administrativeList'] = $this->CustomMdl->rawQueryObject($sqlAdministrative);
        $data['tenderList'] = $this->CustomMdl->rawQueryObject($sqlTender);
        $data['loiList'] = $this->CustomMdl->rawQueryObject($sqlLoi);
        $data['agreementList'] = $this->CustomMdl->rawQueryObject($sqlAgreement);
        $data['workOrderList'] = $this->CustomMdl->rawQueryObject($sqlWorkOrder);
        return $data;
    }


    // public function getProjectStatsAjax()
    // {
    //   $user_id = (int) $this->session->userdata('cv_user_id');
    //   $department_id = (int) $this->input->post('department_id');
    //   $type = $this->input->post('type'); // New parameter to distinguish requests
    //    $district_id_f = $this->input->post('district_id_f');
    //       $department_id_f = $this->input->post('department_id_f');
    //       $agency_id_f = $this->input->post('agency_id_f');
    //       $sfc_efc_psc_type = ($this->input->post('sfc_efc_psc_type') != '') ? $this->input->post('sfc_efc_psc_type') : '';
    //       $sfc_efc_psc_approvals = ($this->input->post('sfc_efc_psc_approvals') != 0) ? $this->input->post('sfc_efc_psc_approvals') : '';


    //   $res = [
    //     'status' => 0,
    //     'msg' => 'Something went wrong!',
    //     'projects_list_page' => ''
    //   ];

    //   if ($user_id > 0) {
    //     $all_data = $this->getDepartemtnWiseProjectList($user_id, $department_id,$district_id_f,$department_id_f,$agency_id_f, $sfc_efc_psc_type,$sfc_efc_psc_approvals);
    //     // Dynamically choose the data fetching method
    //     $stats = match ($type) {
    //       'dpr_status'                => $all_data['dprList'],
    //       'technical_section_pending' => $all_data['technicalSanctionList'],
    //       'administrative_pending'    => $all_data['administrativeList'],
    //       'tender_pending'            => $all_data['tenderList'],
    //       'loi_issued'                => $all_data['loiList'],
    //       'agreement_signed'          => $all_data['agreementList'],
    //       'work_order_count'          => $all_data['workOrderList'],
    //       default                     => null
    //     };

    //     if (!empty($stats)) {
    //       $view_data['projects_list'] = $stats;
    //       $res['status'] = 1;
    //       $res['msg']    = 'Data found';
    //       // Returns the view as a string
    //       $res['projects_list_page'] = $this->load->view('ReportPMIS/ProjectListAjax', $view_data, TRUE);
    //     } else {
    //       $res['msg'] = 'No projects found for this category';
    //     }
    //   } else {
    //     $res['msg'] = 'Session expired. Please login again.';
    //   }

    //   echo json_encode($res);
    //   exit;
    // }


    public function getProjectStatsAjax()
    {
        $user_id = (int) $this->session->userdata('cv_user_id');

        // Parameters from the clicked row
        $clicked_id   = (int) $this->input->post('clicked_id');
        $source       = $this->input->post('clicked_source');
        $status_type  = $this->input->post('status_type');

        // Filter Parameters from dropdowns
        $dist_f       = $this->input->post('district_id_f');
        $dept_f       = $this->input->post('department_id_f');
        $agency_f     = $this->input->post('agency_id_f');
        $sfc_type     = $this->input->post('sfc_efc_psc_type') ?: '';
        $sfc_appr     = $this->input->post('sfc_efc_psc_approvals') ?: 0;
        $switchValue = $this->input->post('switchValue');
        $cost_range = $this->input->post('cost_range') ?: '';

        $res = ['status' => 0, 'msg' => 'Something went wrong!', 'projects_list_page' => ''];

        if ($user_id > 0) {
            // Switch between Department and Agency logic
            if ($source === 'department') {
                $all_data = $this->getDepartemtnWiseProjectList($user_id, $clicked_id, $dist_f, $dept_f, $agency_f, $sfc_type, $sfc_appr,$switchValue,$cost_range);
            } else if ($source === 'agency') {
                $all_data = $this->getAgencyWiseProjectList($user_id, $clicked_id, $dist_f, $dept_f, $agency_f, $sfc_type, $sfc_appr,$switchValue,$cost_range);
            } else {
                echo json_encode(['status' => 0, 'msg' => 'Invalid data source provided.']);
                exit;
            }

            // Map the clicked column to the correct sub-list
            $stats = match ($status_type) {
                'dpr_status'                => $all_data['dprList'] ?? [],
                'technical_section_pending' => $all_data['technicalSanctionList'] ?? [],
                'administrative_pending'    => $all_data['administrativeList'] ?? [],
                'tender_pending'            => $all_data['tenderList'] ?? [],
                'loi_issued'                => $all_data['loiList'] ?? [],
                'agreement_signed'          => $all_data['agreementList'] ?? [],
                'work_order_count'          => $all_data['workOrderList'] ?? [],
                default                     => null
            };

            if (!empty($stats)) {
                $view_data['projects_list'] = $stats;
                $res['status'] = 1;
                $res['msg']    = 'Data found';
                $res['projects_list_page'] = $this->load->view('ReportPMIS/ProjectListAjax', $view_data, TRUE);
            } else {
                $res['msg'] = 'No projects found for this category';
            }
        } else {
            $res['msg'] = 'Session expired. Please login again.';
        }

        echo json_encode($res);
        exit;
    }













    //Project Inspection Summary
    public function getDate($user_id, $date = '')
    {
        $this->db->distinct();
        $this->db->select('ins.start_date, DAY(ins.start_date) AS day, MONTHNAME(ins.start_date) as month, YEAR(ins.start_date) as year');
        $this->db->from('tbl_inspection_summary ins');
        $this->db->join('tbl_project p', 'p.project_id=ins.project_id');
        $this->db->join('tbl_user_project up', 'up.project_id=ins.project_id');
        $this->db->where('up.user_id=', $user_id);
        $this->db->where('up.allowed_status=', '1');
        $this->db->where('ins.start_date!=', '0000-00-00');
        $this->db->where('ins.start_date <', date('Y-m-d'));

        if (!empty($date)) {
            $date_list = (array)$date;

            if (count($date_list) > 1) {
                $this->db->where_in('ins.start_date', $date_list);
            } else {
                $this->db->where('ins.start_date', reset($date_list));
            }
        }
        $this->db->order_by('ins.start_date', 'DESC');
        $month = $this->db->get();
        return $month->result();
    }
    public function ajaxDistrictDepartment()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $distric_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $type = $this->input->post('type');

        if ($type == 'department') {

            $departmentList = $this->PMISModel->getDepartment($user_id, $distric_id);
            $html = '';
            if (!empty($departmentList)) {
                $html = '<option value="">Select Department</option>';
                foreach ($departmentList as $dataVal) {
                    $html .= '<option value="' . $dataVal->department_id . '">' . $dataVal->department . '</option>';
                }
            } else {
                $html = '<option value="">Department not found </option>';
            }
            $html .= '';
            echo $html;
        } elseif ($type == 'agency') {
            $html = '<option value="">Select Agency</option>';
            if (!empty($department_id)) {
                $agencyList = $this->PMISModel->getAgency($user_id, $distric_id, $department_id);
                if (!empty($agencyList)) {
                    foreach ($agencyList as $dataVal) {
                        $html .= '<option value="' . $dataVal->agency_id . '">' . $dataVal->agency . '</option>';
                    }
                } else {
                    $html = '<option value="">Agency not found for selected criteria</option>';
                }
            }
            echo $html;
        }
    }

    public function projectInspectionList($user_id, $district_id = '', $department_id = '', $agency_id = '', $date = '')
    {

        $wherexyz = "where up.user_id = " . (int)$user_id . " AND up.allowed_status = 1";
        if (!empty($district_id)) {
            $d_ids = (array)$district_id;
            $ids = implode(',', array_map('intval', $d_ids));
            $wherexyz .= " AND d.id IN ($ids)";
        }
        if (!empty($department_id)) {
            $dept_ids = (array)$department_id;
            $ids = implode(',', array_map('intval', $dept_ids));
            $wherexyz .= " AND p.project_department_id IN ($ids)";
        }

        if (!empty($agency_id)) {
            $ag_ids = (array)$agency_id;
            $ids = implode(',', array_map('intval', $ag_ids));
            $wherexyz .= " AND p.executing_agency_id IN ($ids)";
        }
        if (!empty($date)) {
            $dates = (array)$date;
            $formatted = array_map(function ($d) {
                return "'" . $this->db->escape_str($d) . "'";
            }, $dates);

            $wherexyz .= " AND ins.start_date IN (" . implode(',', $formatted) . ")";
        }

        $wherexyz .= " AND ins.start_date < CURDATE()" ;
        $wherexyz .= " AND ins.is_deleted =0" ;

        $sql = "
          Select a.agency_name,p.project_id,p.project_title,p.is_critical_project,count(ins.start_date) as inspectionCount, GROUP_CONCAT(ins.start_date order by ins.start_date desc) as dayslist
          from tbl_inspection_summary ins
          join tbl_project p ON p.project_id=ins.project_id
          join tbl_agency a ON a.agency_id =p.executing_agency_id
          join tbl_user_project up on up.project_id=p.project_id
          join tbl_districts d ON d.id=p.project_districts_id
          $wherexyz
          group by p.project_id
          order by p.project_title
      ";
        return  $this->CustomMdl->rawQueryObject($sql);
    }


    public function projectInspectionSummary()
    {
        $user_id = $this->session->userdata('cv_user_id');

        $data['departmentList'] = $this->PMISModel->getDepartment($user_id);
        $data['agencyList'] = $this->PMISModel->getAgency($user_id);
        $data['districtList'] = $this->PMISModel->getDistrict($user_id);
        $data['dateList'] = $this->getDate($user_id);
        // $data['inpectionList'] = $this->projectInspectionList($user_id);
        // print_data($data['dateList']);

        $this->load->view('ReportPMIS/ProjectInspectionSummary', $data);
    }
    public function inspectionListAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $district_id = $this->input->post('district_id');
        $department_id = $this->input->post('department_id');
        $agency_id = $this->input->post('agency_id');
        $start_date = $this->input->post('date');

        $data['inspectionList'] = $this->projectInspectionList($user_id, $district_id, $department_id, $agency_id, $start_date);
        $data['dateList'] = $this->getDate($user_id, $start_date);

        $html['_html'] = $this->load->view('ReportPMIS/ProjectInspectionTableAjax', $data, true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
    }


    //Officer Inspection Summary

    public function getOfficerAgency($user_id, $district_id = '', $department_id = '')
    {
        $this->db->distinct();
        $this->db->select('a.agency_id, a.agency_name as agency');
        $this->db->from('tbl_agency a');
        $this->db->join('tbl_user u', "u.agency_id=a.agency_id and u.user_delete_status= 'no'");
        $this->db->join('tbl_project_inspection_allotments ia', 'ia.officer_id= u.user_id');
        $this->db->join('tbl_user_project up ', 'up.project_id=ia.project_id');
        if (!empty($district_id)) {
            $this->db->where("FIND_IN_SET('$district_id', p.project_districts_id) !=", 0, FALSE);
        }
        if (!empty($department_id)) {
            $this->db->where('p.project_department_id=', $department_id);
        }
        $this->db->where('up.user_id=', $user_id);
        $this->db->where('up.allowed_status=', '1');
        $this->db->order_by('agency', 'ASC');
        $agency = $this->db->get();
        return $agency->result();
    }

    public function officerInspectionSummary()
    {
        $user_id = $this->session->userData('cv_user_id');
        $data['agencyList'] = $this->getOfficerAgency($user_id);
        $data['userList'] = $this->PMISModel->inspectionOfficer($user_id);
        $this->load->view('ReportPMIS/OfficerInspectionSummary', $data);
    }

    public function officerDateList($user_id, $date = '')
    {
        $this->db->distinct();
        $this->db->select('ins.start_date, DAY(ins.start_date) AS day, MONTHNAME(ins.start_date) as month, YEAR(ins.start_date) as year');
        $this->db->from('tbl_project_inspection_allotments ins');
        $this->db->join('tbl_project p', 'p.project_id=ins.project_id');
        $this->db->join('tbl_user_project up', 'up.project_id=ins.project_id');
        $this->db->where('up.user_id=', $user_id);
        $this->db->where('up.allowed_status=', '1');
        $this->db->where('ins.start_date!=', '0000-00-00');
        if (!empty($date)) {
            $date_list = (array)$date;

            if (count($date_list) > 1) {
                $this->db->where_in('ins.start_date', $date_list);
            } else {
                $this->db->where('ins.start_date', reset($date_list));
            }
        }
        $this->db->order_by('ins.start_date', 'DESC');
        $month = $this->db->get();
        return $month->result();
    }
    public function officerInspectionFilterAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $agency_id = $this->input->post('agency_id');
        $userList = $this->PMISModel->inspectionOfficer($user_id, $agency_id);

        $html = '';
        if (!empty($userList)) {
            $html = '<option value="">Select Department</option>';
            foreach ($userList as $dataVal) {
                $html .= '<option value="' . $dataVal->officer_id . '">' . $dataVal->user_full_name . '</option>';
            }
        } else {
            $html = '<option value="">User not found </option>';
        }

        echo $html;
    }
    public function officersListAjax()
    {
        $user_id = $this->session->userdata('cv_user_id');
        $agency_id = $this->input->post('agency_id');
        $officer_id = $this->input->post('officer_id');


        $data['officerList'] = $this->officerList($user_id, $agency_id, $officer_id);
        $data['dateList'] = $this->officerDateList($user_id);

        $html['_html'] = $this->load->view('ReportPMIS/OfficerListAjax', $data, true);
        return $this->output->set_content_type('application/json')->set_output(json_encode($html));
    }
    public function officerList($user_id, $agency_id = '', $officer_id = '')
    {
        $wherexyz = " where up.user_id = " . (int)$user_id . " AND up.allowed_status = 1" ." AND ia.start_date != 0000-00-00";

        if (!empty($agency_id)) {
            $ag_ids = (array)$agency_id;
            $ids = implode(',', array_map('intval', $ag_ids));
            $wherexyz .= " AND a.agency_id IN ($ids)";
        }
        if (!empty($officer_id)) {
            $off_ids = (array)$officer_id;
            $clean_ids = implode(',', array_map('intval', $off_ids));
            $wherexyz .= " AND ia.officer_id IN ($clean_ids)";
        }
        $sql = "
        select distinct ia.officer_id, u.user_full_name, u.user_designation, u.user_mobile,a.agency_name as agency_name,count( DISTINCT ia.start_date) as inspectionCount,GROUP_CONCAT(ia.start_date order by ia.start_date desc) as dayslist
        from tbl_project_inspection_allotments ia
        join tbl_user u ON u.user_id=ia.officer_id and u.user_delete_status= 'no'
        join tbl_agency a on a.agency_id=u.agency_id
        join tbl_user_project up on up.project_id=ia.project_id
        $wherexyz
        group by ia.officer_id
        order by ia.start_date

        ";

        $res = $this->CustomMdl->rawQueryObject($sql);
        // print_data($res);

        return $res;
    }
}
