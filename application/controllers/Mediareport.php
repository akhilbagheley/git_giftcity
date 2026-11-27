<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

defined('BASEPATH') or exit('Not direct script access allowed');
class  Mediareport extends MY_Controller
{
    public function __construct()
    {
        ini_set('memory_limit', -1);
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        isUserLoggedIn();
    }



    public function index()
    {

        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';

        $data['department_agencies'] =  $this->CommonMdl->getResult('tbl_agency', '*', array(), array('col_name' => 'agency_name', 'order' => 'asc'));

        $whereCondi .= ' AND (tp.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1) 
        OR tpa.created_by = ' . $userId . ' 
        OR tpa.officer_id = ' . $userId . ')';
        $whereCondi .= " AND tp.project_status = 1 AND tp.is_deleted = 0";


        $sqlUserProject = "SELECT tpa.project_id, tp.project_title,  tp.project_department_id AS department_id, tp.executing_agency_id AS agency_id,
            COUNT(CASE WHEN tir.inspection_status = 1 THEN 1 END) AS completed_count,
            MAX(CASE WHEN tir.inspection_status = 1 THEN tir.inspection_date END) AS last_completed_date
        FROM tbl_project_inspection_allotments tpa
        JOIN tbl_project tp ON tp.project_id = tpa.project_id
        LEFT JOIN tbl_project_inspection_reports tir ON tir.inspection_allotments_id = tpa.id
        WHERE tpa.is_deleted = 0  AND tpa.allotment_status = 1  $whereCondi
        GROUP BY tpa.project_id
        ORDER BY tpa.id DESC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

        $data['district_list'] = $this->CommonMdl->getProjectDistrictList();

        $this->load->view('media-report/index', $data);
    }

    public function indexAjaxList()
    {

        $data = array();
        $Filter = [];
        $Filter['project_id'] = $this->input->post('project_id');
        $Filter['department_id'] = $this->input->post('department_id');
        $Filter['project_districts_id'] = $this->input->post('project_districts_id');

        $data['projectDocumentData'] = $this->loadDocumentDataCount('', '', $Filter);
        $this->load->view('media-report/indexAjaxList', $data);
    }


    public function loadDocumentDataCount($documentType = '', $limit = 6, $Filter = array())
    {
        $userId = $this->session->userdata('cv_user_id');
        // Build WHERE condition safely
        $whereCondi = " AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";

        if (isset($Filter['department_id']) && !empty($Filter['department_id'])) {
            $deptId = (int)$Filter['department_id']; // cast to int for safety
            $whereCondi .= " AND (p.project_department_id = {$deptId} OR p.executing_agency_id = {$deptId})";
        }

        if (isset($Filter['project_districts_id']) && !empty($Filter['project_districts_id'])) {
            $project_districts_id = (int)$Filter['project_districts_id']; // cast to int for safety
            $whereCondi .= " AND (p.project_districts_id = {$project_districts_id} )";
        }

        if (isset($Filter['project_id']) && !empty($Filter['project_id'])) {
            $projectId = (int)$Filter['project_id']; // cast to int for safety
            $whereCondi .= " AND p.project_id = {$projectId}";
        }
        $sqlAllSummary = "SELECT 
                                    p.project_id,
                                    p.project_title,
                                    a.agency_name,
                                    /* ================= Divisional Committee ================= */
                                    CASE p.division_committee_approval
                                        WHEN 1 THEN 'Completed'
                                        WHEN 2 THEN 'Pending'
                                        WHEN 3 THEN 'Not Required'
                                        ELSE 'Not Updated'
                                    END AS divisional_committee_status,

                                    CASE 
                                        WHEN d_div.doc_field_value IS NOT NULL AND d_div.doc_field_value <> '' 
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS divisional_committee_doc_status,

                                    d_div.doc_field_value AS divisional_committee_doc_path,

                                    /* ================= CS Committee ================= */
                                    CASE p.committee_approval
                                        WHEN 1 THEN 'Completed'
                                        WHEN 2 THEN 'Pending'
                                        WHEN 3 THEN 'Not Required'
                                        ELSE 'Not Updated'
                                    END AS cs_committee_status,

                                    CASE 
                                        WHEN d_cs.doc_field_value IS NOT NULL AND d_cs.doc_field_value <> '' 
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS cs_committee_doc_status,
                                     d_cs.doc_field_value AS cs_committee_doc_path,

                                    /* ================= Mantri Parishad ================= */
                                    CASE p.mantri_approval
                                        WHEN 1 THEN 'Completed'
                                        WHEN 2 THEN 'Pending'
                                        WHEN 3 THEN 'Not Required'
                                        ELSE 'Not Updated'
                                    END AS mantri_status,

                                    CASE 
                                        WHEN d_mantri.doc_field_value IS NOT NULL AND d_mantri.doc_field_value <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS mantri_doc_status,
                                      d_mantri.doc_field_value AS mantri_doc_path,


                                    /* ================= SFC / EFC / PSC ================= */
                                    CASE p.sfc_efc_psc_approvals
                                        WHEN 1 THEN 'Completed'
                                        WHEN 2 THEN 'Pending'
                                        WHEN 3 THEN 'Not Required'
                                        ELSE 'Not Updated'
                                    END AS sfc_status,

                                    CASE 
                                        WHEN d_sfc.doc_field_value IS NOT NULL AND d_sfc.doc_field_value <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS sfc_doc_status,
                                     d_sfc.doc_field_value AS sfc_doc_path,

                                    /* ================= DPR ================= */
                                    CASE p.dpr_status
                                        WHEN 1 THEN 'Under  Preparation'
                                        WHEN 2 THEN 'Prepared'
                                        WHEN 3 THEN 'Tender with DPR'
                                        WHEN 4 THEN 'DPR Not Required'
                                        ELSE 'Not Updated'
                                    END AS dpr_status,

                                    CASE 
                                        WHEN d_dpr.doc_field_value IS NOT NULL AND d_dpr.doc_field_value <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS dpr_doc_status,
                                     d_dpr.doc_field_value AS dpr_doc_path,

                                    /* ================= Technical Sanction ================= */
                                    CASE p.technical_sanction
                                         WHEN 1 THEN 'Completed'
                                        WHEN 2 THEN 'Pending'
                                        WHEN 3 THEN 'Not Required'
                                        ELSE 'Not Updated'
                                    END AS technical_status,

                                    CASE 
                                        WHEN d_tech.doc_field_value IS NOT NULL AND d_tech.doc_field_value <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS technical_doc_status,
                                     d_tech.doc_field_value AS d_tech_doc_path,

                                    /* ================= Administrative Sanction ================= */
                                    CASE p.administrative_sanction
                                        WHEN 1 THEN 'Completed'
                                        WHEN 2 THEN 'Pending'
                                        WHEN 3 THEN 'Not Required'
                                        ELSE 'Not Updated'
                                    END AS administrative_sanction_status,

                                    CASE 
                                        WHEN d_admin.doc_field_value IS NOT NULL AND d_admin.doc_field_value <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS administrative_sanction_doc_status,
                                     d_admin.doc_field_value AS administrative_sanction_doc_path,

                                    /* ================= Tender Published ================= */
                                    CASE p.tender_published
                                        WHEN 1 THEN 'Yes'
                                        WHEN 0 THEN 'No'
                                        ELSE 'Not Updated'
                                    END AS tender_status,

                                    CASE 
                                        WHEN d_tender.doc_field_value IS NOT NULL AND d_tender.doc_field_value <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS tender_doc_status,
                                      d_tender.doc_field_value AS tender_doc_path,

                                    /* ================= Financial Sanction ================= */
                                    CASE p.financial_evaluation
                                        WHEN 1 THEN 'Completed'
                                        WHEN 0 THEN 'Pending'
                                        ELSE 'Not Updated'
                                    END AS financial_status,

                                    CASE 
                                        WHEN d_fin.doc_field_value IS NOT NULL AND d_fin.doc_field_value <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS financial_doc_status,
                                     d_fin.doc_field_value AS financial_doc_path,

                                    /* ================= LOI Issued ================= */
                                    CASE p.loi_issued
                                        WHEN 1 THEN 'Yes'
                                         WHEN 0 THEN 'No'
                                         ELSE 'Not Updated'
                                    END AS loi_status,

                                    CASE 
                                        WHEN d_loi.doc_field_value IS NOT NULL AND d_loi.doc_field_value <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS loi_doc_status,
                                     d_loi.doc_field_value AS loi_doc_path,

                                    /* ================= Agreement Signed ================= */
                                    CASE p.agreement_signed
                                         WHEN 1 THEN 'Yes'
                                         WHEN 0 THEN 'No'
                                         ELSE 'Not Updated'
                                    END AS agreement_status,

                                    CASE 
                                        WHEN d_agree.doc_field_value IS NOT NULL AND d_agree.doc_field_value <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS agreement_doc_status,
                                     d_agree.doc_field_value AS agreement_doc_path,

                                    /* ================= Work Order Issued ================= */
                                    CASE p.work_order_issued
                                         WHEN 1 THEN 'Yes'
                                         WHEN 0 THEN 'No'
                                         ELSE 'Not Updated'
                                    END AS work_order_status,

                                    CASE 
                                        WHEN d_wo.doc_field_value IS NOT NULL AND d_wo.doc_field_value <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS work_order_doc_status,
                                     d_wo.doc_field_value AS work_order_doc_path,

                                     /* ================= Design & Drawing ================= */
                                     CASE p.tender_published 
                                        WHEN 1 THEN 'Yes' 
                                        WHEN 0 THEN 'No' 
                                        ELSE 'Not Updated'
                                     END AS design_drawing_status,
                                     CASE 
                                        WHEN d_design.design_drawing_document IS NOT NULL AND d_design.design_drawing_document <> ''
                                        THEN 'Uploaded' ELSE 'Not Uploaded'
                                    END AS design_drawing_doc_status,
                                    CONCAT('uploads/location_document/', d_design.design_drawing_document) AS design_drawing_doc_path




                                FROM tbl_project p
                                JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                LEFT JOIN tbl_project_docs d_div   ON p.project_id = d_div.project_id   AND d_div.doc_field_name = 'divisonal_committee_doc_arr' AND d_div.is_delete = 0
                                LEFT JOIN tbl_project_docs d_cs    ON p.project_id = d_cs.project_id    AND d_cs.doc_field_name = 'cs_committee_doc_arr' AND d_cs.is_delete = 0
                                LEFT JOIN tbl_project_docs d_mantri ON p.project_id = d_mantri.project_id AND d_mantri.doc_field_name = 'mantri_parishad_doc_arr' AND d_mantri.is_delete = 0
                                LEFT JOIN tbl_project_docs d_sfc   ON p.project_id = d_sfc.project_id   AND d_sfc.doc_field_name = 'sfc_efc_psc_doc_arr' AND d_sfc.is_delete = 0
                                LEFT JOIN tbl_project_docs d_dpr   ON p.project_id = d_dpr.project_id   AND d_dpr.doc_field_name = 'pro_detail_doc_arr' AND d_dpr.is_delete = 0
                                LEFT JOIN tbl_project_docs d_tech  ON p.project_id = d_tech.project_id  AND d_tech.doc_field_name = 'technical_doc_arr' AND d_tech.is_delete = 0
                                LEFT JOIN tbl_project_docs d_admin ON p.project_id = d_admin.project_id AND d_admin.doc_field_name = 'administrative_doc_arr' AND d_admin.is_delete = 0
                                LEFT JOIN tbl_project_docs d_tender ON p.project_id = d_tender.project_id AND d_tender.doc_field_name = 'tender_published_doc_arr' AND d_tender.is_delete = 0
                                LEFT JOIN tbl_project_docs d_fin   ON p.project_id = d_fin.project_id   AND d_fin.doc_field_name = 'financial_doc_arr' AND d_fin.is_delete = 0
                                LEFT JOIN tbl_project_docs d_loi   ON p.project_id = d_loi.project_id   AND d_loi.doc_field_name = 'vendor_doc_arr' AND d_loi.is_delete = 0
                                LEFT JOIN tbl_project_docs d_agree ON p.project_id = d_agree.project_id AND d_agree.doc_field_name = 'agreement_doc_arr' AND d_agree.is_delete = 0
                                LEFT JOIN tbl_project_docs d_wo    ON p.project_id = d_wo.project_id    AND d_wo.doc_field_name = 'work_order_doc_arr' AND d_wo.is_delete = 0
                                LEFT JOIN tbl_project_design_drawing d_design ON p.project_id = d_design.project_id  AND d_design.is_deleted = 1

                                WHERE 
                                    p.is_deleted = 0
                                    $whereCondi

                                GROUP BY 
                                    p.project_id,
                                    p.project_title";

        $data = $this->CommonMdl->rawQueryObj($sqlAllSummary);
        return $data;
    }
}
