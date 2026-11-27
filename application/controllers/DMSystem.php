<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class  DMSystem extends MY_Controller
{
	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			redirect('login');
		}
		$this->load->model('CustomMdl');
		$this->load->model('CommonMdl');
		isUserLoggedIn();
		$this->load->library('form_validation');
		$this->load->library('upload');
	}

    public function indexold()	{
        $data=array();

        $data =  $this->loadDocumentData('',6);
        $data['department_list'] = $this->CommonMdl->getUsersDepartment();
        $data['project_list'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		$this->load->view('dmsystem/indexold', $data);
	}


     public function index()	{
        $data=array();
      //  $data =  $this->loadDocumentData('',6);
        $data['department_list'] = $this->CommonMdl->getUsersDepartment();
        $data['project_list'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		$this->load->view('dmsystem/index', $data);
	}

      public function indexList()	{
        $data=array();
        $Filter = [];
        $Filter['project_id'] = $this->input->post('project_id');
        $Filter['department_id'] = $this->input->post('department_id');
        
        $data =  $this->loadDocumentData('',6,$Filter);
        $data['countData'] = $this->loadDocumentDataCount('','',$Filter);

       
        $data['department_list'] = $this->CommonMdl->getUsersDepartment();
        $data['project_list'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));

		$this->load->view('dmsystem/indexList', $data);
	}

        public function getAllSummaryData() {
            $Filter = [];
            $Filter['project_id'] = $this->input->post('project_id');
            $Filter['department_id'] = $this->input->post('department_id');
            $data = $this->loadDocumentDataCount('','',$Filter);
            echo json_encode($data);
        }


      public function viewAll($documentType)	{
        $data=array();

		$tagArr = $this->CommonMdl->getAlltags(array());
        $data['tagArr']=  $tagArr ;

        $imgArr = $this->CommonMdl->getAlltypeImages(array());
        $data['imgArr']=  $imgArr;   
		$data =  $this->loadDocumentData($documentType,0);
		$this->load->view('dmsystem/viewAll', $data);
	}


      public function viewAllAjax()	{
        $data=array();

		$tagArr = $this->CommonMdl->getAlltags(array());
        $data['tagArr']=  $tagArr ;

        $imgArr = $this->CommonMdl->getAlltypeImages(array());
        $data['imgArr']=  $imgArr ;  
        
        
        $data =  $this->loadDocumentData();
		$this->load->view('dmsystem/viewAllajax', $data);
	}


    public function ajaxLoadDocumentviewall(){
         $documentType = $this->input->post('document_type');

         $filter = array(
            'department_id'          => $this->input->post('department_id'),
            'project_category_id'    => $this->input->post('project_category_id'),
            'is_critical'            => $this->input->post('is_critical'),
            'start_date'             => $this->input->post('start_date'),
            'end_date'               => $this->input->post('end_date'),
            'national_priority'      => $this->input->post('national_priority'),
            'infrastructure_type'    => $this->input->post('infrastructure_type'),
            'monitoring_time'        => $this->input->post('monitoring_time'),
            'project_priority'       => $this->input->post('project_priority'),
            'project_districts_id'   => $this->input->post('project_districts_id'),
            'committee_approval'     => $this->input->post('committee_approval'),
            'mantri_approval'        => $this->input->post('mantri_approval'),
            'switchValue'            => $this->input->post('switchValue'),
            'budget_type'            => $this->input->post('budget_type'),
            'sfc_efc_psc_type'       => $this->input->post('sfc_efc_psc_type'),
            'sfc_efc_psc_approvals'  => $this->input->post('sfc_efc_psc_approvals'),
            'dpr_status'             => $this->input->post('dpr_status'),
            'technical_sanction'     => $this->input->post('technical_sanction'),
            'administrative_sanction'=> $this->input->post('administrative_sanction'),
            'tender_published'       => $this->input->post('tender_published'),
            'technical_evaluation'   => $this->input->post('technical_evaluation'),
            'financial_evaluation'   => $this->input->post('financial_evaluation'),
            'financial_sanction'     => $this->input->post('financial_sanction'),
            'loi_issued'             => $this->input->post('loi_issued'),
            'agreement_signed'       => $this->input->post('agreement_signed'),
            'work_order_issued'      => $this->input->post('work_order_issued'),
            'project_plan'           => $this->input->post('project_plan'),
            'cost_range'             => $this->input->post('cost_range')
        );

         $data =  $this->loadDocumentData($documentType,0,$filter);

         $data['documentType'] = $documentType;
         $this->load->view('dmsystem/ajaxLoadDocumentviewall', $data);
    }



        public function loadDocumentData($documentType = '',$limit = 6,$Filter=array())
            {
                $userId = $this->session->userdata('cv_user_id');
                $divisionCommitteeLabel = $this->db->escape($this->lang->line('simhasth_committee_approval'));
                $csCommitteeLabel = $this->db->escape($this->lang->line('cs_committee_approval'));
                $mantriParishadLabel = $this->db->escape($this->lang->line('mantri_parishad_approval'));
                $sfcEfcPscLabel = $this->db->escape($this->lang->line('sfc_efc_psc_approvals'));

                // Build WHERE condition safely
                $whereCondi = " AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";

                   if (isset($Filter['department_id']) && is_array($Filter['department_id']) && !empty($Filter['department_id'])) {
                    // Only proceed if something remains after cleaning
                    $department_id = $Filter['department_id'];
                    $departmentIds ='('. implode(",",$department_id).')';
                    if (!empty($department_id)) {
                        $departmentIds = '(' . implode(",", $department_id) . ')';
                        $whereCondi .= " AND (p.project_department_id IN $departmentIds OR p.executing_agency_id IN $departmentIds)";
                    }
                }else if (isset($Filter['department_id']) && !empty($Filter['department_id'])) {
                            $deptId = (int)$Filter['department_id']; // cast to int for safety
                            $whereCondi .= " AND (p.project_department_id = {$deptId} OR p.executing_agency_id = {$deptId})";
                }

               

                   // ✅ is_critical
                    if (!empty($Filter['is_critical'])) {
                        $whereCondi .= " AND p.is_critical_project = {$Filter['is_critical']}";
                    }

                    // ✅ committee_approval
                    if (!empty($Filter['committee_approval'])) {
                        $whereCondi .= " AND p.committee_approval = {$Filter['committee_approval']}";
                    }

                    // ✅ mantri_approval
                    if (!empty($Filter['mantri_approval'])) {
                        $whereCondi .= " AND p.mantri_approval = {$Filter['mantri_approval']}";
                    }

                    // ✅ start_date
                    if (!empty($Filter['start_date'])) {
                        $whereCondi .= " AND p.project_start_date >= '{$Filter['start_date']}'";
                    }

                    // ✅ end_date
                    if (!empty($Filter['end_date'])) {
                        $whereCondi .= " AND p.project_completion_date <= '{$Filter['end_date']}'";
                    }

                    // ✅ project_category
                    if (!empty($Filter['project_category_id']) && $Filter['project_category_id'] != '--Select--') {
                        $whereCondi .= " AND p.project_category_id = {$Filter['project_category_id']}";
                    }

                    // ✅ project_districts_id (array handling)
                    if (!empty($Filter['project_districts_id']) && is_array($Filter['project_districts_id'])) {
                        $districtConds = [];
                        foreach ($Filter['project_districts_id'] as $districtId) {
                            $districtConds[] = "FIND_IN_SET(" . (int)$districtId . ", p.project_districts_id)";
                        }
                        if (!empty($districtConds)) {
                            $whereCondi .= " AND (" . implode(" OR ", $districtConds) . ")";
                        }
                    }

                    // ✅ national_priority
                    if (!empty($Filter['national_priority']) && $Filter['national_priority'] != '--Select--') {
                        $whereCondi .= " AND p.national_priority = {$Filter['national_priority']}";
                    }

                    // ✅ infrastructure_type
                    if (!empty($Filter['infrastructure_type']) && $Filter['infrastructure_type'] != '--Select--') {
                        $whereCondi .= " AND p.infrastructure_type = {$Filter['infrastructure_type']}";
                    }

                    // ✅ monitoring_time
                    if (!empty($Filter['monitoring_time']) && $Filter['monitoring_time'] != '--Select--') {
                        $whereCondi .= " AND p.monitoring_time = {$Filter['monitoring_time']}";
                    }

                    // ✅ project_priority
                    if (!empty($Filter['project_priority']) && $Filter['project_priority'] != '--Select--') {
                        $whereCondi .= " AND p.project_priority = {$Filter['project_priority']}";
                    }

                    // ✅ budget_type
                    if (!empty($Filter['budget_type'])) {
                        $whereCondi .= " AND FIND_IN_SET({$Filter['budget_type']}, p.budget_type)";
                    }

                    // ✅ sfc_efc_psc_type
                    if (!empty($Filter['sfc_efc_psc_type'])) {
                        $val = $this->db->escape($Filter['sfc_efc_psc_type']);
                        $whereCondi .= " AND p.sfc_efc_psc_type = $val";
                    }

                  if (isset($Filter['project_id']) && !empty($Filter['project_id'])) {
                            $projectId = (int)$Filter['project_id']; // cast to int for safety
                            $whereCondi .= " AND p.project_id = {$projectId}";
                        }
                      
                // Now we’ll dynamically add LIMIT only if needed
                $limitClause = $limit ? " LIMIT $limit" : "";

                 // ======================== Division Committee committee_approval ===================================

                   $sqlDivisionCommittee = "SELECT  p.project_id,p.project_title,a.agency_name,$divisionCommitteeLabel AS category,'Uploaded' AS status,
                        d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                    FROM tbl_project p
                    JOIN tbl_project_docs d ON p.project_id = d.project_id
                    JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                    LEFT JOIN tbl_user u ON d.created_by = u.user_id
                    WHERE d.doc_field_name = 'divisonal_committee_doc_arr' AND d.is_delete = 0 AND p.division_committee_approval = 1 AND p.is_deleted = 0 $whereCondi
                    UNION ALL
                    -- Division Committee Pending
                    SELECT p.project_id,p.project_title,a.agency_name,$divisionCommitteeLabel AS category,'Pending' AS status,
                        NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                    FROM tbl_project p
                    JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                    LEFT JOIN tbl_project_docs d ON p.project_id = d.project_id AND d.is_delete = 0 AND d.doc_field_name = 'divisonal_committee_doc_arr'
                    LEFT JOIN tbl_user u ON d.created_by = u.user_id
                    WHERE p.division_committee_approval = 1 AND p.is_deleted = 0  AND (d.project_id IS NULL OR d.doc_field_value = '')
                        $whereCondi $limitClause

                ";

        $data['divisnalData'] = $this->CommonMdl->rawQueryObj($sqlDivisionCommittee);

                // ======================== committee_approval ===================================
                    $sqlCsCommittee = "
                        -- CS Committee Uploaded
                        SELECT p.project_id, p.project_title,a.agency_name, $csCommitteeLabel AS category, 'Uploaded' AS status,
                            d.doc_field_value AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p
                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                        LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE 
                            d.doc_field_name = 'cs_committee_doc_arr'
                            AND d.is_delete = 0
                            AND p.committee_approval = 1
                            AND p.is_deleted = 0
                            $whereCondi

                        UNION ALL
                        -- CS Committee Pending
                        SELECT  p.project_id,
                            p.project_title,a.agency_name,
                            $csCommitteeLabel AS category,
                            'Pending' AS status,
                            NULL AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p
                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d ON p.project_id = d.project_id AND d.is_delete = 0 AND d.doc_field_name = 'cs_committee_doc_arr'
                        LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE 
                            p.committee_approval = 1
                            AND p.is_deleted = 0
                            AND (d.project_id IS NULL OR d.doc_field_value = '')
                            $whereCondi  
                            $limitClause
                    ";

                    $data['csCommitteeData'] = $this->CommonMdl->rawQueryObj($sqlCsCommittee);


                 // ======================== Mantri Parishad Approval  ===================================

                  $sqlMantri = "
                        -- Uploaded Mantri Parishad Approval
                        SELECT 
                            p.project_id,
                            p.project_title,a.agency_name,
                            $mantriParishadLabel AS category,
                            'Uploaded' AS status,
                            d.doc_field_value AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p                     
                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d  ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE 
                            d.doc_field_name = 'mantri_parishad_doc_arr'
                            AND d.is_delete = 0
                            AND p.mantri_approval = 1
                            AND p.is_deleted = 0
                            $whereCondi

                        UNION ALL

                        -- Pending Mantri Parishad Approval
                        SELECT 
                            p.project_id,
                            p.project_title,a.agency_name,
                            $mantriParishadLabel AS category,
                            'Pending' AS status,
                            NULL AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p   
                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.is_delete = 0
                            AND d.doc_field_name = 'mantri_parishad_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE 
                            p.mantri_approval = 1
                            AND p.is_deleted = 0
                            AND (d.project_id IS NULL OR d.doc_field_value = '')
                            $whereCondi  $limitClause
                    ";

                    $data['mantriData'] = $this->CommonMdl->rawQueryObj($sqlMantri);


                // ======================== SFC/EFC/PSC Approvals  ===================================

                 $sqlSfc = "
                    -- Uploaded SFC/EFC/PSC Approvals
                    SELECT 
                        p.project_id,
                        p.project_title,a.agency_name,
                        $sfcEfcPscLabel AS category,
                        'Uploaded' AS status,
                        d.doc_field_value AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                    FROM tbl_project p
                    JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                    JOIN tbl_project_docs d  ON p.project_id = d.project_id
                     LEFT JOIN tbl_user u ON d.created_by = u.user_id
                    WHERE 
                        d.doc_field_name = 'sfc_efc_psc_doc_arr'
                        AND d.is_delete = 0
                        AND p.sfc_efc_psc_approvals = 1
                        AND p.is_deleted = 0
                        $whereCondi

                    UNION ALL

                    -- Pending SFC/EFC/PSC Approvals
                    SELECT 
                        p.project_id,
                        p.project_title,a.agency_name,
                        $sfcEfcPscLabel AS category,
                        'Pending' AS status,
                        NULL AS document_link , d.created_on AS created_on,u.user_full_name AS created_by
                    FROM tbl_project p                    
                     JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                    LEFT JOIN tbl_project_docs d ON p.project_id = d.project_id AND d.is_delete = 0 AND d.doc_field_name = 'sfc_efc_psc_doc_arr'
                     LEFT JOIN tbl_user u ON d.created_by = u.user_id
                    WHERE 
                        p.sfc_efc_psc_approvals = 1
                        AND p.is_deleted = 0
                        AND (d.project_id IS NULL OR d.doc_field_value = '')
                        $whereCondi  $limitClause
                ";

                $data['sfcData'] = $this->CommonMdl->rawQueryObj($sqlSfc);


                // ======================== DPR STATUS  ===================================

               $sqlDpr = "
                        -- DPR Uploaded
                        SELECT p.project_id, p.project_title,a.agency_name,'DPR Status' AS category,'Uploaded' AS status,d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  
                        JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'pro_detail_doc_arr' AND d.is_delete = 0 AND p.dpr_status = 2 AND p.is_deleted = 0
                            $whereCondi

                        UNION ALL

                        -- DPR Pending
                        SELECT  p.project_id,p.project_title,a.agency_name,'DPR Status' AS category,'Pending' AS status, NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p 
                         JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d ON p.project_id = d.project_id AND d.is_delete = 0 AND d.doc_field_name = 'pro_detail_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.dpr_status = 2 AND p.is_deleted = 0  AND (d.project_id IS NULL OR d.doc_field_value = '')
                        $whereCondi  $limitClause
                    ";

                    $data['dprData'] = $this->CommonMdl->rawQueryObj($sqlDpr);


                // ========================  Technical Sanction STATUS  ===================================
                
                $sqlTechnicalSanction = "
                        -- Uploaded Technical Sanction
                        SELECT  p.project_id, p.project_title,a.agency_name, 'Technical Sanction' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'technical_doc_arr' AND d.is_delete = 0 AND p.technical_sanction = 1 AND p.is_deleted = 0
                        $whereCondi

                        UNION ALL

                        -- Pending Technical Sanction
                        SELECT p.project_id, p.project_title,a.agency_name, 'Technical Sanction' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'technical_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.technical_sanction = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";


                $data['TechnicalSanctionData'] = $this->CommonMdl->rawQueryObj($sqlTechnicalSanction);

                // ========================  Administrative Sanction STATUS  ===================================

                $sqlAdministrativeSanction = "
                        -- Uploaded Administrative Sanction
                        SELECT  p.project_id, p.project_title,a.agency_name, 'Administrative Sanction' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'administrative_doc_arr' AND d.is_delete = 0 AND p.administrative_sanction = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending Administrative Sanction
                        SELECT p.project_id, p.project_title,a.agency_name, 'Administrative Sanction' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'administrative_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.administrative_sanction = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";
                $data['AdministrativeSanctionData'] = $this->CommonMdl->rawQueryObj($sqlAdministrativeSanction);

                // ======================== Tender Published STATUS  ===================================

                $sqlTenderPublished = "
                        -- Uploaded Tender Published
                        SELECT  p.project_id, p.project_title,a.agency_name, 'Tender Published' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'tender_published_doc_arr' AND d.is_delete = 0 AND p.tender_published = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending Tender Published
                        SELECT p.project_id, p.project_title ,a.agency_name, 'Tender Published' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'tender_published_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.tender_published = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";
                $data['TenderPublishedData'] = $this->CommonMdl->rawQueryObj($sqlTenderPublished);


                // ======================== Financial Sanction STATUS  ===================================

                $sqlFinancialSanction = "
                        -- Uploaded Financial Sanction
                        SELECT  p.project_id, p.project_title ,a.agency_name, 'Financial Sanction' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'financial_doc_arr' AND d.is_delete = 0 AND p.financial_evaluation = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending Financial Sanction
                        SELECT p.project_id, p.project_title ,a.agency_name, 'Financial Sanction' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'financial_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.financial_evaluation = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";
                $data['FinancialSanctionData'] = $this->CommonMdl->rawQueryObj($sqlFinancialSanction);

                // ========================  LOI Issued STATUS  ===================================
                $sqlLOIIssued = "
                        -- Uploaded  LOI Issued
                        SELECT  p.project_id, p.project_title ,a.agency_name, ' LOI Issued' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'vendor_doc_arr' AND d.is_delete = 0 AND p.loi_issued = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending  LOI Issued
                        SELECT p.project_id, p.project_title ,a.agency_name, ' LOI Issued' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'vendor_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.loi_issued = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";
                $data['LOIIssuedData'] = $this->CommonMdl->rawQueryObj($sqlLOIIssued);

                 // ========================  AgreementSigned STATUS  ===================================
                $sqlAgreementSigned = "
                        -- Uploaded  Agreement Signed
                        SELECT  p.project_id, p.project_title ,a.agency_name, ' Agreement Signed' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'agreement_doc_arr' AND d.is_delete = 0 AND p.agreement_signed = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending  Agreement Signed
                        SELECT p.project_id, p.project_title ,a.agency_name, ' Agreement Signed' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'agreement_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.agreement_signed = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";
                $data['AgreementSignedData'] = $this->CommonMdl->rawQueryObj($sqlAgreementSigned);

                // ========================  WorkOrderIssued STATUS  ===================================
                $sqlWorkOrderIssued = "
                        -- Uploaded  Work Order Issued
                        SELECT  p.project_id, p.project_title ,a.agency_name, ' Work Order Issued' AS category, 'Uploaded' AS status, d.doc_field_value AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        JOIN tbl_project_docs d ON p.project_id = d.project_id
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE d.doc_field_name = 'work_order_doc_arr' AND d.is_delete = 0 AND p.work_order_issued = 1 AND p.is_deleted = 0
                        $whereCondi
                        UNION ALL
                        -- Pending  Work Order Issued
                        SELECT p.project_id, p.project_title ,a.agency_name, ' Work Order Issued' AS category, 'Pending' AS status,  NULL AS document_link, d.created_on AS created_on,u.user_full_name AS created_by
                        FROM tbl_project p  JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                        LEFT JOIN tbl_project_docs d  ON p.project_id = d.project_id  AND d.is_delete = 0 AND d.doc_field_name = 'work_order_doc_arr'
                         LEFT JOIN tbl_user u ON d.created_by = u.user_id
                        WHERE  p.work_order_issued = 1 AND p.is_deleted = 0 AND (d.project_id IS NULL OR d.doc_field_value = '') 
                        $whereCondi  $limitClause
                    ";
                $data['WorkOrderIssuedData'] = $this->CommonMdl->rawQueryObj($sqlWorkOrderIssued);


                // ========================  Project Design & Drawing  STATUS  ===================================

                $sqlProjectDesign = "SELECT p.project_id,p.project_title,a.agency_name,
                                    CASE WHEN dd.project_id IS NOT NULL THEN 'Uploaded' ELSE 'Pending'
                                    END AS status, dd.design_drawing_title,dd.design_drawing_remark,
                                    dd.design_drawing_document,dd.design_drawing_status, dd.created_on AS created_on,
                                    u.user_full_name AS created_by

                                FROM  tbl_project p
                                 JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                LEFT JOIN    tbl_project_design_drawing dd    ON p.project_id = dd.project_id    AND dd.is_deleted = 1 
                                 LEFT JOIN tbl_user u ON dd.created_by = u.user_id
                                WHERE    p.is_deleted = 0  $whereCondi  $limitClause";
                $data['ProjectDesignDrawingData'] = $this->CommonMdl->rawQueryObj($sqlProjectDesign);



                 // ========================  Project OtherDocuments   STATUS  ===================================

                $sqlProjectOtherDocuments = "SELECT p.project_id,p.project_title,a.agency_name,
                                    CASE WHEN dd.project_id IS NOT NULL THEN 'Uploaded' ELSE 'Pending'
                                    END AS status , dd.documents_title,dd.document_name, dd.created_on AS created_on,
                                    u.user_full_name AS created_by

                                FROM  tbl_project p
                                 JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                LEFT JOIN    tbl_project_documents dd    ON p.project_id = dd.project_id   
                                  LEFT JOIN tbl_user u ON dd.created_by = u.user_id
                                WHERE    p.is_deleted = 0  $whereCondi  $limitClause";
                $data['ProjectOtherDocumentsData'] = $this->CommonMdl->rawQueryObj($sqlProjectOtherDocuments);



                 // ========================  Project photo & video   STATUS  ===================================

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
                                            LEFT JOIN tbl_user u 
                                                ON dd.created_by = u.user_id
                                WHERE    p.is_deleted = 0  $whereCondi  GROUP BY p.project_id $limitClause";
                $data['ProjectPhotoAndVideoData'] = $this->CommonMdl->rawQueryObj($sqlProjectPhotoAndVideo);


                 // ========================  Project Location KML    STATUS  ===================================

                $sqlProjectKML = "SELECT p.project_id,p.project_title ,a.agency_name,
                                    CASE WHEN dd.project_id IS NOT NULL THEN 'Uploaded' ELSE 'Pending'
                                    END AS status, dd.location_file_type ,dd.location_data , dd.created_on AS created_on,u.user_full_name AS created_by

                                FROM  tbl_project p
                                 JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                LEFT JOIN    tbl_project_location_mapping dd    ON p.project_id = dd.project_id
                                 LEFT JOIN tbl_user u ON dd.created_by = u.user_id
                                WHERE    p.is_deleted = 0  $whereCondi  $limitClause";
                $data['ProjectKMLData'] = $this->CommonMdl->rawQueryObj($sqlProjectKML);

               return $data;
               
            }

             public function loadDocumentDataCount($documentType = '',$limit = 6,$Filter=array())
            {
                $userId = $this->session->userdata('cv_user_id');
                     $divisionCommitteeLabel = $this->db->escape($this->lang->line('simhasth_committee_approval'));
                     $csCommitteeLabel = $this->db->escape($this->lang->line('cs_committee_approval'));
                     $mantriParishadLabel = $this->db->escape($this->lang->line('mantri_parishad_approval'));
                     $sfcEfcPscLabel = $this->db->escape($this->lang->line('sfc_efc_psc_approvals'));
                // Build WHERE condition safely
                $whereCondi = " AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = '$userId' AND allowed_status = 1)";

                     if (isset($Filter['department_id']) && !empty($Filter['department_id'])) {
                            $deptId = (int)$Filter['department_id']; // cast to int for safety
                            $whereCondi .= " AND (p.project_department_id = {$deptId} OR p.executing_agency_id = {$deptId})";
                        }

                        if (isset($Filter['project_id']) && !empty($Filter['project_id'])) {
                            $projectId = (int)$Filter['project_id']; // cast to int for safety
                            $whereCondi .= " AND p.project_id = {$projectId}";
                        }
                    $sqlAllSummary = " 
                        -- ================= Division Committee =================
                        SELECT $divisionCommitteeLabel AS category,
                            COUNT(DISTINCT p.project_id) AS total_projects,
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' THEN p.project_id END) AS uploaded,
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NULL OR d.doc_field_value = '' THEN p.project_id END) AS pending
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'divisonal_committee_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.division_committee_approval = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= CS Committee =================
                        SELECT $csCommitteeLabel AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NULL OR d.doc_field_value = '' THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'cs_committee_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.committee_approval = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Mantri Parishad Approval =================
                        SELECT $mantriParishadLabel AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NULL OR d.doc_field_value = '' THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'mantri_parishad_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.mantri_approval = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= SFC/EFC/PSC Approvals =================
                        SELECT $sfcEfcPscLabel AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id  
                            AND d.doc_field_name = 'sfc_efc_psc_doc_arr'
                            AND d.is_delete = 0
                        WHERE p.sfc_efc_psc_approvals = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= DPR Status =================
                        SELECT 'DPR Status' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id  
                            AND d.doc_field_name = 'pro_detail_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.dpr_status = 2 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Technical Sanction =================
                        SELECT 'Technical Sanction' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'technical_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.technical_sanction = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Administrative Sanction =================
                        SELECT 'Administrative Sanction' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'administrative_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.administrative_sanction = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Tender Published =================
                        SELECT 'Tender Published' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'tender_published_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.tender_published = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Financial Sanction =================
                        SELECT 'Financial Sanction' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d 
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'financial_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.financial_evaluation = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= LOI Issued =================
                        SELECT 'LOI Issued' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'vendor_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.loi_issued = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Agreement Signed =================
                        SELECT 'Agreement Signed' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'agreement_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.agreement_signed = 1 AND p.is_deleted = 0 $whereCondi

                        UNION ALL

                        -- ================= Work Order Issued =================
                        SELECT 'Work Order Issued' AS category,
                            COUNT(DISTINCT p.project_id),
                            COUNT(DISTINCT CASE WHEN d.doc_field_value IS NOT NULL AND d.doc_field_value != '' AND d.is_delete = 0 THEN p.project_id END),
                            COUNT(DISTINCT CASE WHEN (d.doc_field_value IS NULL OR d.doc_field_value = '' OR d.is_delete = 1) THEN p.project_id END)
                        FROM tbl_project p
                        LEFT JOIN tbl_project_docs d  
                            ON p.project_id = d.project_id 
                            AND d.doc_field_name = 'work_order_doc_arr' 
                            AND d.is_delete = 0
                        WHERE p.work_order_issued = 1 AND p.is_deleted = 0 $whereCondi
                    ";

                    $data['AllSummary'] = $this->CommonMdl->rawQueryObj($sqlAllSummary);


                     $sqlProjectPhotoAndVideo = "SELECT p.project_id,p.project_title ,a.agency_name,
                                    CASE WHEN dd.project_id IS NOT NULL THEN 'Uploaded' ELSE 'Pending'
                                    END AS status, dd.photo_title,dd.photo_name,
                                      dd.created_on AS photo_created_on,
                                      u.user_full_name AS created_by
                                FROM  tbl_project p
                                JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                LEFT JOIN    tbl_project_photo dd    ON p.project_id = dd.project_id   
                                LEFT JOIN tbl_user u ON dd.created_by = u.user_id

                                WHERE    p.is_deleted = 0  $whereCondi ";
                $data['ProjectPhotoAndVideoData'] = $this->CommonMdl->rawQueryObj($sqlProjectPhotoAndVideo);


                 // ========================  Project Location KML    STATUS  ===================================

                $sqlProjectKML = "SELECT p.project_id,p.project_title ,a.agency_name,
                                    CASE WHEN dd.project_id IS NOT NULL THEN 'Uploaded' ELSE 'Pending'
                                    END AS status, dd.location_file_type ,dd.location_data , dd.created_on AS created_on,u.user_full_name AS created_by

                                FROM  tbl_project p
                                 JOIN tbl_agency a ON p.executing_agency_id = a.agency_id
                                LEFT JOIN    tbl_project_location_mapping dd    ON p.project_id = dd.project_id
                                 LEFT JOIN tbl_user u ON dd.created_by = u.user_id
                                WHERE    p.is_deleted = 0  $whereCondi";
                $data['ProjectKMLData'] = $this->CommonMdl->rawQueryObj($sqlProjectKML);






                 return $data;


             }
	
public function getProjectMedia() {
    $projectId = $this->input->post('project_id');

    // Fetch project media with user name
    $mediaData = $this->db
        ->select('p.photo_name, p.photo_title, p.created_on, p.created_by, u.user_full_name')
        ->from('tbl_project_photo p')
        ->join('tbl_user u', 'p.created_by = u.user_id', 'left')
        ->where('p.project_id', $projectId)
        ->order_by('p.created_on', 'DESC')
        ->get()
        ->result();

    // Filter only valid files
    $validFiles = [];
    foreach ($mediaData as $item) {
        $filePath = FCPATH . 'uploads/location_document/' . $item->photo_name;
        if (!empty($item->photo_name) && file_exists($filePath)) {
            $validFiles[] = $item;
        }
    }

    // JSON response
    if (!empty($validFiles)) {
        echo json_encode([
            'status' => true,
            'media' => $validFiles
        ]);
    } else {
        echo json_encode([
            'status' => false,
            'media' => []
        ]);
    }
}



		





}
 //Meeting function end here