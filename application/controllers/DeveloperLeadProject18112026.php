<?php

defined('BASEPATH') or exit('No direct script access allowed');

class DeveloperLeadProject extends MY_Controller
{
    private $documentFields = [
        'approval' => ['tac_documents', 'md_documents', 'pc_documents', 'board_documents'],
        'dpr' => ['dpr_documents'],
        'tender' => ['tender_published_documents', 'financial_sanction_documents'],
        'contractor' => ['loi_documents', 'agreement_documents', 'work_order_documents', 'implementation_documents'],
    ];

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();

        $this->load->database();
        $this->load->library(['form_validation', 'upload']);
        $this->load->helper(['url', 'file', 'developer_lead_project']);
        $this->load->model('DeveloperLeadProject_model', 'developerLeadProject');
    }

    public function index($projectToken = null)
    {
        $projectId = null;
        if ($projectToken !== null) {
            $projectId = decrypt($projectToken);
            if (!$projectId || !$this->developerLeadProject->projectExists($projectId)) {
                show_404();
            }
        }

        $data = [
            'projectToken' => $projectToken,
            'project' => $projectId ? $this->developerLeadProject->getProject($projectId) : null,
            'approval' => $projectId ? $this->developerLeadProject->getOne('dlp_project_approvals', $projectId) : null,
            'dpr' => $projectId ? $this->developerLeadProject->getOne('dlp_project_dpr', $projectId) : null,
            'tenders' => $projectId ? $this->developerLeadProject->getTenders($projectId) : [],
            'contractor' => $projectId ? $this->developerLeadProject->getOne('dlp_contractor_onboarding', $projectId) : null,
        ];

        $this->load->view('developer_lead_project/index', $data);
    }

    public function projects()
    {
        $search = trim((string) $this->input->get('q', true));
        $search = substr($search, 0, 100);
        $projects = $this->developerLeadProject->getProjects($search);

        foreach ($projects as &$project) {
            $project['edit_url'] = site_url(
                'DeveloperLeadProject/index/' . rawurlencode(encrypt($project['id']))
            );
        }
        unset($project);

        $this->load->view('developer_lead_project/project_list', [
            'projects' => $projects,
            'search' => $search,
        ]);
    }

    public function saveBasic()
    {
        $this->requireAjaxPost();
        $projectId = $this->projectIdFromPost(false);

        $this->form_validation->set_rules('project_name', 'Project Name', 'trim|required|max_length[200]');
        $this->form_validation->set_rules('project_code', 'Project Code', 'trim|required|max_length[50]|callback_unique_project_code');
        $this->form_validation->set_rules('project_category', 'Project Category', 'required|in_list[developer_led]');
        $this->form_validation->set_rules('area_type', 'Area Type', 'required|in_list[sez,non_sez]');
        $this->form_validation->set_rules('building_use', 'Building Use', 'required|in_list[commercial,institutional,residential]');
        $this->form_validation->set_rules('developer', 'Developer', 'required|in_list[developer,co_developer]');
        $this->form_validation->set_rules('approved_bua', 'Approved BUA', 'trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('building_height', 'Building Height', 'trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('construction_cost', 'Construction Cost', 'trim|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('building_id', 'Building ID', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('building_name', 'Building Name', 'trim|required|max_length[200]');
        $this->form_validation->set_rules('building_block_no', 'Building Block No.', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('building_zone', 'Building Zone', 'trim|required|max_length[100]');

        if (!$this->form_validation->run()) {
            $this->validationError();
        }

        $data = $this->only([
            'project_name', 'project_details', 'project_code', 'project_category', 'project_type',
            'area_type', 'building_use', 'developer', 'project_district', 'critical_project',
            'approval_status', 'approved_bua', 'building_height', 'basements_floors',
            'construction_cost', 'building_id', 'building_name', 'building_block_no', 'building_zone',
        ]);
        $data['updated_by'] = $this->session->userdata('cv_user_id');

        $uploadedPaths = [];
        $this->db->trans_begin();
        try {
            if ($projectId) {
                $this->developerLeadProject->updateProject($projectId, $data);
            } else {
                $data['created_by'] = $this->session->userdata('cv_user_id');
                $projectId = $this->developerLeadProject->createProject($data);
            }
            $uploadedPaths = $this->saveDocuments($projectId, 'basic', $projectId, ['project_profile_photo']);
            $this->finishTransaction();
        } catch (Exception $exception) {
            $this->db->trans_rollback();
            $this->removeUploadedFiles($uploadedPaths);
            $this->json(['success' => false, 'message' => $exception->getMessage()], 422);
        }

        $token = encrypt($projectId);
        $this->json([
            'success' => true,
            'message' => 'Basic information saved successfully.',
            'project_token' => $token,
            'project_url' => site_url('DeveloperLeadProject/index/' . rawurlencode($token)),
        ]);
    }

    public function saveApproval()
    {
        $this->requireAjaxPost();
        $projectId = $this->projectIdFromPost();
        foreach (['tac', 'md', 'pc', 'board'] as $prefix) {
            $this->form_validation->set_rules($prefix . '_status', strtoupper($prefix) . ' Status', 'required|in_list[1,2,3]');
        }
        $this->rulesWhen('tac_status', '1', [
            ['tac_approval_date', 'TAC Approval Date', 'required|callback_valid_date'],
            ['tac_sanctioned_amount', 'TAC Sanctioned Amount', 'required|numeric|greater_than_equal_to[0]'],
        ]);
        $this->rulesWhen('md_status', '1', [
            ['md_approval_date', 'MD Approval Date', 'required|callback_valid_date'],
            ['md_sanctioned_amount', 'MD Sanctioned Amount', 'required|numeric|greater_than_equal_to[0]'],
        ]);
        $this->rulesWhen('pc_status', '1', [
            ['pc_approval_date', 'Project Committee Approval Date', 'required|callback_valid_date'],
            ['pc_sanctioned_amount', 'Project Committee Sanctioned Amount', 'required|numeric|greater_than_equal_to[0]'],
        ]);
        $this->rulesWhen('board_status', ['1', '2'], [
            ['board_approval_type', 'Board Approval Type', 'required|in_list[SFC,EFC,PSC]'],
        ]);
        $this->rulesWhen('board_status', '1', [
            ['board_approval_date', 'Board Approval Date', 'required|callback_valid_date'],
            ['board_sanctioned_amount', 'Board Sanctioned Amount', 'required|numeric|greater_than_equal_to[0]'],
        ]);
        $this->rulesWhen('board_status', '2', [
            ['board_application_date', 'Board Application Date', 'required|callback_valid_date'],
        ]);
        $this->saveSingleSection(
            $projectId,
            'dlp_project_approvals',
            'approval',
            [
                'tac_status', 'tac_approval_date', 'tac_sanctioned_amount', 'tac_remark',
                'md_status', 'md_approval_date', 'md_sanctioned_amount', 'md_remark',
                'pc_status', 'pc_approval_date', 'pc_sanctioned_amount', 'pc_remark',
                'board_status', 'board_approval_type', 'board_application_date',
                'board_approval_date', 'board_sanctioned_amount', 'board_remark',
            ],
            'Project approval saved successfully.'
        );
    }

    public function saveDpr()
    {
        $this->requireAjaxPost();
        $projectId = $this->projectIdFromPost();
        $this->form_validation->set_rules('dpr_status', 'DPR Status', 'required|in_list[1,2,3,4]');
        $this->rulesWhen('dpr_status', ['1', '2'], [
            ['dpr_start_date', 'DPR Start Date', 'required|callback_valid_date'],
        ]);
        $this->rulesWhen('dpr_status', '2', [
            ['dpr_completion_date', 'DPR Completion Date', 'required|callback_valid_date|callback_date_not_before[dpr_start_date]'],
            ['dpr_amount', 'DPR Amount', 'required|numeric|greater_than_equal_to[0]'],
        ]);
        $this->saveSingleSection(
            $projectId,
            'dlp_project_dpr',
            'dpr',
            ['dpr_status', 'dpr_start_date', 'dpr_completion_date', 'dpr_amount', 'dpr_remark'],
            'DPR details saved successfully.'
        );
    }

    public function saveTender()
    {
        $this->requireAjaxPost();
        $projectId = $this->projectIdFromPost();
        $this->form_validation->set_rules('tender_published', 'Tender Published', 'required|in_list[0,1]');
        $this->rulesWhen('tender_published', '1', [
            ['tender_code', 'Tender Code', 'required|max_length[100]'],
            ['tender_published_date', 'Tender Published Date', 'required|callback_valid_date'],
            ['tender_closing_date', 'Tender Closing Date', 'required|callback_valid_date|callback_date_not_before[tender_published_date]'],
            ['tender_successful', 'Tender Successful', 'required|in_list[0,1,2]'],
        ]);
        $this->form_validation->set_rules('technical_evaluation', 'Technical Evaluation', 'in_list[0,1]');
        $this->form_validation->set_rules('financial_evaluation', 'Financial Evaluation', 'in_list[0,1]');
        $this->form_validation->set_rules('financial_sanction', 'Financial Sanction', 'in_list[0,1]');
        $this->rulesWhen('technical_evaluation', '1', [
            ['technical_evaluation_date', 'Technical Evaluation Date', 'required|callback_valid_date'],
        ]);
        $this->rulesWhen('financial_evaluation', '1', [
            ['financial_evaluation_date', 'Financial Evaluation Date', 'required|callback_valid_date'],
        ]);
        $this->rulesWhen('financial_sanction', '1', [
            ['financial_sanction_date', 'Financial Sanction Date', 'required|callback_valid_date'],
            ['financial_sanction_amount', 'Financial Sanction Amount', 'required|numeric|greater_than_equal_to[0]'],
        ]);
        $this->rulesWhen('tender_successful', '0', [
            ['tender_failed_reason', 'Tender Failure Reason', 'required|max_length[1000]'],
        ]);
        if (!$this->form_validation->run()) {
            $this->validationError();
        }

        $data = $this->only([
            'tender_published', 'tender_code', 'tender_published_date', 'tender_closing_date',
            'technical_evaluation', 'technical_evaluation_date', 'financial_evaluation',
            'financial_evaluation_date', 'financial_sanction', 'financial_sanction_date',
            'financial_sanction_amount', 'tender_successful', 'tender_failed_reason',
        ]);
        $data['project_id'] = $projectId;
        $data['call_number'] = $this->developerLeadProject->nextTenderCallNumber($projectId);
        $data['created_by'] = $this->session->userdata('cv_user_id');
        $data['updated_by'] = $data['created_by'];

        $uploadedPaths = [];
        $this->db->trans_begin();
        try {
            $recordId = $this->developerLeadProject->createTender($data);
            $uploadedPaths = $this->saveDocuments($projectId, 'tender', $recordId, $this->documentFields['tender']);
            $this->finishTransaction();
        } catch (Exception $exception) {
            $this->db->trans_rollback();
            $this->removeUploadedFiles($uploadedPaths);
            $this->json(['success' => false, 'message' => $exception->getMessage()], 422);
        }

        $this->json([
            'success' => true,
            'message' => 'Tender call saved successfully.',
            'call_number' => $data['call_number'],
            'tenders' => $this->developerLeadProject->getTenders($projectId),
        ]);
    }

    public function saveContractor()
    {
        $this->requireAjaxPost();
        $projectId = $this->projectIdFromPost();
        $this->form_validation->set_rules('vendor_onboard', 'Vendor Onboard', 'required|in_list[0,1]');
        $this->form_validation->set_rules('loi_issued', 'LOI / LOA Issued', 'required|in_list[1,2,3]');
        $this->form_validation->set_rules('agreement_signed', 'Agreement Signed', 'required|in_list[1,2,3]');
        $this->form_validation->set_rules('work_order_issued', 'Work Order Issued', 'required|in_list[1,2,3]');
        $this->form_validation->set_rules('implementation_started', 'Notice Issued', 'required|in_list[1,2,3]');
        $this->rulesWhen('vendor_onboard', '1', [
            ['vendor_name', 'Vendor Name', 'required|max_length[200]'],
            ['fund_disbursed', 'Fund Disbursed', 'numeric|greater_than_equal_to[0]'],
            ['physical_progress', 'Physical Progress', 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]'],
            ['financial_progress', 'Financial Progress', 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]'],
        ]);
        $this->rulesWhen('loi_issued', '1', [['loi_date', 'LOI / LOA Date', 'required|callback_valid_date']]);
        $this->rulesWhen('agreement_signed', '1', [
            ['agreement_date', 'Agreement Date', 'required|callback_valid_date'],
            ['agreement_amount', 'Agreement Amount', 'required|numeric|greater_than_equal_to[0]'],
            ['agreement_gst_percent', 'GST Percentage', 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]'],
        ]);
        $this->rulesWhen('work_order_issued', '1', [['work_order_issue_date', 'Work Order Issue Date', 'required|callback_valid_date']]);
        $this->rulesWhen('implementation_started', '1', [
            ['implementation_start_date', 'Implementation Start Date', 'required|callback_valid_date'],
            ['implementation_completion_date', 'Implementation Completion Date', 'required|callback_valid_date|callback_date_not_before[implementation_start_date]'],
        ]);
        $this->saveSingleSection(
            $projectId,
            'dlp_contractor_onboarding',
            'contractor',
            [
                'vendor_onboard', 'vendor_name', 'fund_disbursed', 'physical_progress',
                'financial_progress', 'vendor_remark', 'loi_issued', 'loi_date', 'loi_remark',
                'agreement_signed', 'agreement_date', 'agreement_amount', 'agreement_gst_percent',
                'agreement_gst_amount', 'agreement_total_amount', 'agreement_remark',
                'work_order_issued', 'work_order_issue_date', 'work_order_remark',
                'implementation_started', 'implementation_start_date',
                'implementation_completion_date', 'implementation_remark',
            ],
            'Contractor onboarding saved successfully.'
        );
    }

    public function valid_date($value)
    {
        if ($value === '' || $value === null) {
            return true;
        }
        $date = DateTime::createFromFormat('Y-m-d', $value);
        $valid = $date && $date->format('Y-m-d') === $value;
        if (!$valid) {
            $this->form_validation->set_message('valid_date', 'The {field} must be a valid date.');
        }
        return $valid;
    }

    public function unique_project_code($value)
    {
        $projectToken = $this->input->post('project_token', true);
        $projectId = $projectToken ? decrypt($projectToken) : null;
        if ($this->developerLeadProject->projectCodeExists($value, $projectId)) {
            $this->form_validation->set_message('unique_project_code', 'The {field} is already in use.');
            return false;
        }
        return true;
    }

    public function date_not_before($value, $startField)
    {
        $start = $this->input->post($startField, true);
        $valid = !$start || !$value || $value >= $start;
        if (!$valid) {
            $this->form_validation->set_message('date_not_before', 'The {field} cannot be before its start date.');
        }
        return $valid;
    }

    private function saveSingleSection($projectId, $table, $section, array $fields, $message)
    {
        if (!$this->form_validation->run()) {
            $this->validationError();
        }
        if ($section === 'approval') {
            $documentErrors = [];
            foreach (['tac', 'md', 'pc'] as $prefix) {
                $field = $prefix . '_documents';
                if ($this->input->post($prefix . '_status', true) === '1'
                    && !$this->hasUploadedFile($field)
                    && !$this->developerLeadProject->documentExists($projectId, $field)
                ) {
                    $documentErrors[$field] = 'Upload at least one document for a completed approval.';
                }
            }
            $boardStatus = $this->input->post('board_status', true);
            if ($boardStatus === '1'
                && !$this->hasUploadedFile('board_documents')
                && !$this->developerLeadProject->documentExists($projectId, 'board_documents')
            ) {
                $documentErrors['board_documents'] = 'Upload at least one board approval document.';
            }
            if ($documentErrors) {
                $this->json([
                    'success' => false,
                    'message' => 'Please upload the required approval documents.',
                    'errors' => $documentErrors,
                ], 422);
            }
        }
        $data = $this->only($fields);
        if ($section === 'contractor' && $data['agreement_signed'] === '1') {
            $amount = (float) $data['agreement_amount'];
            $gstPercent = (float) $data['agreement_gst_percent'];
            $data['agreement_gst_amount'] = round($amount * $gstPercent / 100, 2);
            $data['agreement_total_amount'] = round($amount + $data['agreement_gst_amount'], 2);
        }
        $data['updated_by'] = $this->session->userdata('cv_user_id');

        $uploadedPaths = [];
        $this->db->trans_begin();
        try {
            $recordId = $this->developerLeadProject->upsertOne($table, $projectId, $data);
            $uploadedPaths = $this->saveDocuments($projectId, $section, $recordId, $this->documentFields[$section]);
            $this->finishTransaction();
        } catch (Exception $exception) {
            $this->db->trans_rollback();
            $this->removeUploadedFiles($uploadedPaths);
            $this->json(['success' => false, 'message' => $exception->getMessage()], 422);
        }
        $this->json(['success' => true, 'message' => $message]);
    }

    private function rulesWhen($field, $expected, array $rules)
    {
        $expected = (array) $expected;
        if (!in_array((string) $this->input->post($field, true), $expected, true)) {
            return;
        }
        foreach ($rules as $rule) {
            $this->form_validation->set_rules($rule[0], $rule[1], $rule[2]);
        }
    }

    private function only(array $fields)
    {
        $data = [];
        foreach ($fields as $field) {
            $value = $this->input->post($field, true);
            $data[$field] = $value === '' ? null : $value;
        }
        return $data;
    }

    private function projectIdFromPost($required = true)
    {
        $token = $this->input->post('project_token', true);
        if (!$token && !$required) {
            return null;
        }
        $projectId = decrypt($token);
        if (!$projectId || !$this->developerLeadProject->projectExists($projectId)) {
            $this->json(['success' => false, 'message' => 'Save Basic Information before saving this section.'], 422);
        }
        return $projectId;
    }

    private function hasUploadedFile($field)
    {
        if (empty($_FILES[$field]['name'])) {
            return false;
        }
        $names = is_array($_FILES[$field]['name']) ? $_FILES[$field]['name'] : [$_FILES[$field]['name']];
        foreach ($names as $name) {
            if ($name !== '') {
                return true;
            }
        }
        return false;
    }

    private function saveDocuments($projectId, $section, $recordId, array $fields)
    {
        $savedPaths = [];
        $uploadPath = FCPATH . 'uploads/developer_lead_projects/' . $projectId . '/';
        if (!is_dir($uploadPath) && !mkdir($uploadPath, 0750, true)) {
            throw new RuntimeException('Unable to create the project upload directory.');
        }

        $config = [
            'upload_path' => $uploadPath,
            'allowed_types' => 'pdf|docx|xlsx|jpg|jpeg|png',
            'max_size' => 10240,
            'encrypt_name' => true,
            'remove_spaces' => true,
        ];

        try {
            foreach ($fields as $field) {
                if (empty($_FILES[$field]['name'])) {
                    continue;
                }
                $names = is_array($_FILES[$field]['name']) ? $_FILES[$field]['name'] : [$_FILES[$field]['name']];
                foreach ($names as $index => $name) {
                    if ($name === '') {
                        continue;
                    }
                    $_FILES['dlp_upload'] = [
                        'name' => $name,
                        'type' => is_array($_FILES[$field]['type']) ? $_FILES[$field]['type'][$index] : $_FILES[$field]['type'],
                        'tmp_name' => is_array($_FILES[$field]['tmp_name']) ? $_FILES[$field]['tmp_name'][$index] : $_FILES[$field]['tmp_name'],
                        'error' => is_array($_FILES[$field]['error']) ? $_FILES[$field]['error'][$index] : $_FILES[$field]['error'],
                        'size' => is_array($_FILES[$field]['size']) ? $_FILES[$field]['size'][$index] : $_FILES[$field]['size'],
                    ];
                    $this->upload->initialize($config);
                    if (!$this->upload->do_upload('dlp_upload')) {
                        throw new RuntimeException($this->upload->display_errors('', ''));
                    }
                    $file = $this->upload->data();
                    $savedPaths[] = $file['full_path'];
                    $this->developerLeadProject->addDocument([
                        'project_id' => $projectId,
                        'section_name' => $section,
                        'record_id' => $recordId,
                        'field_name' => $field,
                        'original_name' => $file['client_name'],
                        'stored_name' => $file['file_name'],
                        'file_path' => 'uploads/developer_lead_projects/' . $projectId . '/' . $file['file_name'],
                        'mime_type' => $file['file_type'],
                        'file_size_kb' => $file['file_size'],
                        'uploaded_by' => $this->session->userdata('cv_user_id'),
                    ]);
                }
            }
        } catch (Exception $exception) {
            $this->removeUploadedFiles($savedPaths);
            throw $exception;
        }
        unset($_FILES['dlp_upload']);
        return $savedPaths;
    }

    private function finishTransaction()
    {
        if ($this->db->trans_status() === false) {
            throw new RuntimeException('The database could not save the form.');
        }
        $this->db->trans_commit();
    }

    private function removeUploadedFiles(array $paths)
    {
        foreach ($paths as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    private function validationError()
    {
        $this->json([
            'success' => false,
            'message' => 'Please correct the highlighted fields.',
            'errors' => $this->form_validation->error_array(),
        ], 422);
    }

    private function requireAjaxPost()
    {
        if ($this->input->method(true) !== 'POST' || !$this->input->is_ajax_request()) {
            $this->json(['success' => false, 'message' => 'Invalid request.'], 405);
        }
    }

    private function json(array $data, $status = 200)
    {
        if ($this->config->item('csrf_protection')) {
            $data['csrf'] = [
                'name' => $this->security->get_csrf_token_name(),
                'hash' => $this->security->get_csrf_hash(),
            ];
        }
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
        $this->output->_display();
        exit;
    }
}
