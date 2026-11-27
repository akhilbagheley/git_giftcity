<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

defined('BASEPATH') or exit('Not direct script access allowed');

class  ProjectAddAjax extends MY_Controller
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


    public function AddProjectKpi($project_id = NULL)
    {
        // print_data($_POST); die;
        //$result = '';
        $res = json_encode(['status' => 2, 'message' => 'Some Thing Went weong']);
        if (isset($_POST['action_kpi']) && $_POST['action_kpi'] == 'Add Kpi' && !empty($this->input->post('project_id')) && !empty($this->input->post('kpi_name'))) {

            $project_id = decrypt($this->input->post('project_id'));
            $dataKpi = array(
                'project_id'    => $project_id,
                'kpi_name'      => $this->input->post('kpi_name'),
                'kpi_target'   => $this->input->post('kpi_target'),
                'created_on'   => date("Y-m-d H:i:s"),
                'created_by'   => $this->session->userdata('cv_user_id'),
                'updated_on'   => date("Y-m-d H:i:s"),
                'updated_by'   => $this->session->userdata('cv_user_id')
            );
            $result =  $this->CommonMdl->insertRow($dataKpi, 'tbl_project_kpis');
        } else if (isset($_POST['action_kpi']) && $_POST['action_kpi'] == 'Edit Kpi' && !empty($this->input->post('kpi_id'))) {
            //  echo "<pre>";
            // print_data($_POST); die;
            $project_id = decrypt($this->input->post('project_id'));
            $kpi_id = $this->input->post('kpi_id');
            //
            $dataKpiUpdate = array(
                'project_id'    => $project_id,
                'kpi_name'      => $this->input->post('kpi_name'),
                'kpi_target'   => $this->input->post('kpi_target'),
                'updated_on'   => date("Y-m-d H:i:s"),
                'updated_by'   => $this->session->userdata('cv_user_id')
            );

            if (!empty($this->input->post('kpi_achieved'))) {
                $dataKpiUpdate['kpi_achieved'] = $this->input->post('kpi_achieved');
            }
            if (!empty($this->input->post('last_7_days_achieved_kpi'))) {
                $dataKpiUpdate['last_7_days_achieved_kpi'] = $this->input->post('last_7_days_achieved_kpi');
            }
            if (!empty($this->input->post('kpi_achieved_percent'))) {
                $dataKpiUpdate['kpi_achieved_percent'] = $this->input->post('kpi_achieved_percent');
            }
            $result = $this->CommonMdl->updateData($dataKpiUpdate, array('id' => $kpi_id), 'tbl_project_kpis');
        }

        $this->db->where('project_id', $project_id);
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get('tbl_project_kpis');
        $kpis = $query->result_array();
        $rows = '';
        foreach ($kpis as $index => $kpi) {
            if (!empty($kpi['kpi_name'])) {
                $rows .= '<tr class="tr_rowKpi" data-rowid="' . $kpi['id'] . '">
								<td>' . ($index + 1) . '</td>
								<td>' . $kpi['kpi_name'] . '</td>
								<td>' . $kpi['kpi_target'] . '</td>
								
								<td>' . $kpi['kpi_achieved'] . '</td>
								<td>' . $kpi['last_7_days_achieved_kpi'] . '</td>
								<td>' . $kpi['kpi_achieved_percent'] . '</td>
								<td>' . date('d-m-Y H:i', strtotime($kpi['updated_on'])) . '</td>
								<td> <div class="action-btn-ic">
								<a class="text-primary updatekpiBtn d-none" href="javascript:void(0)"  data-kpi_id="' . $kpi['id'] . '" data-kpi_name="' . $kpi['kpi_name'] . '" data-kpi_target="' . $kpi['kpi_target'] . '" data-kpi_achieved="' . $kpi['kpi_achieved'] . '" data-kpi_achieved_percent="' . $kpi['kpi_achieved_percent'] . '">  <i class="fas fa-pencil-alt"></i> Edit</a>
								<a class="text-warning editkpiBtn"  href="javascript:void(0)"  data-kpi_id="' . $kpi['id'] . '" data-kpi_name="' . $kpi['kpi_name'] . '" data-kpi_target="' . $kpi['kpi_target'] . '" data-kpi_achieved="' . $kpi['kpi_achieved'] . '" data-last_7_days_achieved_kpi="' . $kpi['last_7_days_achieved_kpi'] . '" data-kpi_achieved_percent="' . $kpi['kpi_achieved_percent'] . '">   <i class="fas fa-edit"></i> Update</a>
								<a class="text-danger deletekpiRow"  href="javascript:void(0)">
										<i class="fas fa-trash-alt"></i> Remove
									</a>
								</td>
							</tr>';
            }
        }

        if ($result) {
            $res =  json_encode(['status' => 1, 'message' => 'Add Successfully', 'rows' => $rows]);
        } else {
            $res =  json_encode(['status' => 2, 'message' => 'Something went wrong!']);
        }
        echo $res;
        exit;
    }

    public function deleteProjectKpi()
    {

        $id = $this->input->post('id');
        if ($id) {
            // Load your model and delete the record
            $deleted = $this->CommonMdl->deleteRecord('tbl_project_kpis', array('id' => $id));
            // echo $this->db->last_query();die;

            if ($deleted) {
                echo json_encode(['status' => 1, 'message' => 'KPI row deleted successfully.']);
                exit;
            } else {
                echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
                exit;
            }
        } else {
            echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
            exit;
        }
    }


    public function AddProjectManpowerMachinery($project_id = NULL)
    {
        // print_data($_POST); die;
        $result = '';
        $res = json_encode(['status' => 2, 'message' => 'Some Thing Went weong']);
        if (isset($_POST['action']) && $_POST['action'] == 'Add Manpower Machinery' && !empty($this->input->post('project_id'))) {

            $project_id = decrypt($this->input->post('project_id'));
            $data = array(
                'project_id'                          => $project_id,
                'manpower_machinery_date'             => date('Y-m-d', strtotime($this->input->post('manpower_machinery_date'))),
                'no_of_manpower'                      => $this->input->post('no_of_manpower'),
                'no_of_machinery'                     => $this->input->post('no_of_machinery'),
                'manpower_machinery_remark'           => $this->input->post('manpower_machinery_remark'),
                'created_on'                          => date("Y-m-d H:i:s"),
                'created_by'                          => $this->session->userdata('cv_user_id'),
                'updated_on'                          => date("Y-m-d H:i:s"),
                'updated_by'                          => $this->session->userdata('cv_user_id')
            );
            $result =  $this->CommonMdl->insertRow($data, 'tbl_project_manpower_machinery');
        } else if (isset($_POST['action']) && $_POST['action'] == 'Edit Manpower Machinery' && !empty($this->input->post('manpower_machinery_id'))) {
            //  echo "<pre>";
            // print_data($_POST); die;
            $project_id = decrypt($this->input->post('project_id'));
            $manpower_machinery_id = $this->input->post('manpower_machinery_id');
            //
            $dataKpiUpdate = array(
                'project_id'    => $project_id,
                'manpower_machinery_date'              => date('Y-m-d', strtotime($this->input->post('manpower_machinery_date'))),
                'no_of_manpower'                      => $this->input->post('no_of_manpower'),
                'no_of_machinery'                     => $this->input->post('no_of_machinery'),
                'manpower_machinery_remark'           => $this->input->post('manpower_machinery_remark'),
                'updated_on'                          => date("Y-m-d H:i:s"),
                'updated_by'                          => $this->session->userdata('cv_user_id')
            );
            $result = $this->CommonMdl->updateData($dataKpiUpdate, array('id' => $manpower_machinery_id), 'tbl_project_manpower_machinery');
        }

        $this->db->where('project_id', $project_id);
        $this->db->order_by('manpower_machinery_date', 'desc');
        $query = $this->db->get('tbl_project_manpower_machinery');
        $FetchData = $query->result_array();
        $rows = '';
        foreach ($FetchData as $index => $DataVal) {
            $rows .= '<tr data-rowid="' . $DataVal['id'] . '">
                            <td>' . ($index + 1) . '</td>
                            <td>' . $DataVal['manpower_machinery_date'] . '</td>
                            <td>' . $DataVal['no_of_manpower'] . '</td>
                            <td>' . $DataVal['no_of_machinery'] . '</td>
                            <td>' . $DataVal['manpower_machinery_remark'] . '</td>
                            <td>' . date('d-m-Y H:i', strtotime($DataVal['updated_on'])) . '</td>
                            <td> <div class="action-btn-ic">
							 <a class="text-warning editManpowerMachineryBtn"  href="javascript:void(0)"  data-manpower_machinery_id="' . $DataVal['id'] . '" data-manpower_machinery_date="' . date('d-m-Y', strtotime($DataVal['manpower_machinery_date'])) . '" data-no_of_manpower="' . $DataVal['no_of_manpower'] . '" data-no_of_machinery="' . $DataVal['no_of_machinery'] . '" data-manpower_machinery_remark="' . $DataVal['manpower_machinery_remark'] . '">   <i class="fas fa-edit"></i> Update</a>
                            </td>
                          </tr>';
        }

        if ($result) {
            $res =  json_encode(['status' => 1, 'message' => 'Add Successfully', 'rows' => $rows]);
        } else {
            $res =  json_encode(['status' => 2, 'message' => 'Something went wrong!']);
        }
        echo $res;
        exit;
    }


    public function deleteProjectDesignDrawing()
    {

        $id = $this->input->post('id');
        if ($id) {
            // Load your model and delete the record

            $data = [
                'is_deleted' => 2,
                'updated_on'   => date("Y-m-d H:i:s"),
                'updated_by'   => $this->session->userdata('cv_user_id')
            ];
            $where = ['id' => $id];
            $deleted = $this->CommonMdl->updateData($data, $where, 'tbl_project_design_drawing');
            // echo $this->db->last_query();die;

            if ($deleted) {
                echo json_encode(['status' => 1, 'message' => 'Design & Drawing row deleted successfully.']);
                exit;
            } else {
                echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
                exit;
            }
        } else {
            echo json_encode(['status' => 2, 'message' => 'Something went wrong!']);
            exit;
        }
    }


    function updateProjectDesignDrawing()
    {

        $id = $this->input->post('id');
        $title = $this->input->post('title');
        $remark = $this->input->post('remark');
        $status = $this->input->post('status');
        $design_drawing_document = '';

        if (isset($_FILES['document'])) {

            $this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
            if ($this->upload->do_upload('document')) {
                $design_drawing_document = $this->upload->data();
            }
        }
        $updateData = [
            'design_drawing_title' => $title,
            'design_drawing_remark' => $remark,
            'design_drawing_status' => $status,
            'updated_on' => date('Y-m-d H:i:s')
        ];

        if (!empty($design_drawing_document)) {
            $updateData['design_drawing_document'] = isset($design_drawing_document['file_name']) ? $design_drawing_document['file_name'] : '';
        }

        $where = ['id' => $id];
        $updated = $this->CommonMdl->updateData($updateData, $where, 'tbl_project_design_drawing');

        if ($updated) {
            echo json_encode(['status' => 1, 'message' => 'Successfully  updated']);
        } else {
            echo json_encode(['status' => 2, 'message' => 'Failed to update']);
        }
    }

    public function getTenderCallDetailsByTenderId()
    {


        $project_id = decrypt($this->input->post('project_id'));
        $tender_call_id = $this->input->post('tender_call_id');
        $data['tenderData'] = $this->CommonMdl->SinglerawQueryObj("SELECT * FROM tbl_project_add_new_call WHERE project_id = $project_id AND  id = $tender_call_id ORDER BY id DESC limit 1 ");

        $data['pro_doc_list'] = $this->CommonMdl->getResult('tbl_project_docs', '*', array('project_id' => $project_id, 'is_delete' => 0));


        $html = $this->load->view('masters/ajax/tendarCallEdit', $data, TRUE);

        echo  $html;
    }


    public function updateTendarCallData()
    {

        $user_id = $this->session->userdata('cv_user_id');
        $project_id = decrypt($this->input->post('project_id'));
        $tender_id = $this->input->post('tender_call_id');
        $tech_date = $this->input->post('technical_evaluation_date');
        $fin_date = $this->input->post('financial_evaluation_date');
        $sanction_date = $this->input->post('financial_sanction_date');

        $tender_published_date = $this->input->post('tender_published_date');
        $tender_closing_date = $this->input->post('tender_closing_date');

        $tender_published_date = !empty($tender_published_date) ? date('Y-m-d', strtotime(str_replace('/', '-', $tender_published_date))) : "";
        $tender_closing_date = !empty($tender_closing_date) ? date('Y-m-d', strtotime(str_replace('/', '-', $tender_closing_date))) : "";

        $formatted_tech_date = !empty($tech_date) ? date('Y-m-d', strtotime(str_replace('/', '-', $tech_date))) : NULL;
        $formatted_fin_date  = !empty($fin_date) ? date('Y-m-d', strtotime(str_replace('/', '-', $fin_date))) : NULL;
        $formatted_sanction_date = !empty($sanction_date) ? date('Y-m-d', strtotime(str_replace('/', '-', $sanction_date))) : NULL;

        $updateData = [
            'tender_code'                       => $this->input->post('tender_code'),
            'tender_published'                  => $this->input->post('tender_published'),
            'tender_published_date'             => $tender_published_date,
            'tender_closing_date'               => $tender_closing_date,
            'technical_evaluation'              => $this->input->post('technical_evaluation'),
            'technical_evaluation_date'         => $formatted_tech_date,
            'financial_evaluation'              => $this->input->post('financial_evaluation'),
            'financial_evaluation_date'         => $formatted_fin_date,
            'financial_sanction'                => $this->input->post('financial_sanction'),
            'financial_sanction_date'           => $formatted_sanction_date,
            'tender_financial_sanction_amount'  => $this->input->post('tender_financial_sanction_amount'),
            'tender_successful'                 => $this->input->post('tender_successful'),
            'tender_reason'                     => $this->input->post('tender_reason'),
            'updated_on'                        => date('Y-m-d H:i:s'),
            'updated_by'                        => $user_id // Session user ID
        ];

        // 4. File Upload Logic (Optional: Agar new file aayi hai)
        // if (!empty($_FILES['financial_doc']['name'])) { ... upload logic ... }

        if (isset($_FILES['tender_published_doc']) && $_FILES['tender_published_doc']['name'] != "") {
            $this->upload->initialize(set_upload_options('uploads/pro-doc/'));
            if ($this->upload->do_upload('tender_published_doc')) {
                $uploadData = $this->upload->data();
                // File path ke saath file name save karein
                $tender_published_doc_path = 'uploads/pro-doc/' . $uploadData['file_name'];
                $project_doc_data = []; // Array initialize karein
                $project_doc_data[] = [
                    'project_id'      => $project_id,
                    'tender_id'       => $tender_id,
                    'doc_field_name'  => 'tender_published_doc_arr',
                    'doc_field_value' => $tender_published_doc_path,
                    'created_on'      => date("Y-m-d H:i:s"),
                    'created_by'      => $this->session->userdata('user_id') // Ya $user_id
                ];

                // Batch Insert tabhi karein jab data upload ho gaya ho
                if (!empty($project_doc_data)) {
                    $this->db->insert_batch('tbl_project_docs', $project_doc_data);
                }
            }
        }

        if (isset($_FILES['financial_doc']) && $_FILES['financial_doc']['name'] != "") {
            $this->upload->initialize(set_upload_options('uploads/pro-doc/'));
            if ($this->upload->do_upload('financial_doc')) {
                $uploadData = $this->upload->data();
                // File path ke saath file name save karein
                $financial_doc_path = 'uploads/pro-doc/' . $uploadData['file_name'];
                $project_doc_data = []; // Array initialize karein
                $project_doc_data[] = [
                    'project_id'      => $project_id,
                    'tender_id'       => $tender_id,
                    'doc_field_name'  => 'financial_doc_arr',
                    'doc_field_value' => $financial_doc_path,
                    'created_on'      => date("Y-m-d H:i:s"),
                    'created_by'      => $this->session->userdata('user_id') // Ya $user_id
                ];

                // Batch Insert tabhi karein jab data upload ho gaya ho
                if (!empty($project_doc_data)) {
                    $this->db->insert_batch('tbl_project_docs', $project_doc_data);
                }
            }
        }


        $this->db->where('id', $tender_id);
        $query = $this->db->update('tbl_project_add_new_call', $updateData);



        $tenderData = $this->CommonMdl->getResult('tbl_project_add_new_call', '*', array('project_id' => $project_id));
        $this->UpdateTenderColoumInTblProject($project_id);




        if ($query) {
            echo json_encode(['status' => 'success', 'message' => 'Tender data updated successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update data.']);
        }
    }


    public function UpdateTenderColoumInTblProject($projectId)
    {
        if (!empty($projectId)) {
            $tenderPublishedRecord = $this->CommonMdl->SinglerawQueryObj("SELECT tbl_project_add_new_call.* FROM tbl_project_add_new_call WHERE project_id = $projectId ORDER BY id DESC limit 1 ");
            if (!empty($tenderPublishedRecord)) {
                $updateDataArray = array(
                    'tender_code' => $tenderPublishedRecord->tender_code,
                    'tender_published' => $tenderPublishedRecord->tender_published,
                    'tender_published_date' => $tenderPublishedRecord->tender_published_date,
                    'tender_closing_date' => $tenderPublishedRecord->tender_closing_date,
                    'technical_evaluation' => $tenderPublishedRecord->technical_evaluation,
                    'technical_evaluation_date' => $tenderPublishedRecord->technical_evaluation_date,
                    'financial_evaluation' => $tenderPublishedRecord->financial_evaluation,
                    'financial_evaluation_date' => $tenderPublishedRecord->financial_evaluation_date,
                    'financial_sanction' => $tenderPublishedRecord->financial_sanction,
                    'tender_financial_sanction_amount' => $tenderPublishedRecord->tender_financial_sanction_amount,
                    'financial_sanction_date' => $tenderPublishedRecord->financial_sanction_date,
                    'tender_successful' => $tenderPublishedRecord->tender_successful,
                    'tender_reason' => $tenderPublishedRecord->tender_reason
                );
                $this->CommonMdl->updateData($updateDataArray, array('project_id' => $tenderPublishedRecord->project_id), 'tbl_project');
            }
        }
    }



    public function get_finance_history()
    {
        // AJAX se aayi hui post parameter ID fetch karna
        $finance_id = $this->input->post('finance_distribution_id');

        if (empty($finance_id)) {
            echo "<p class='text-danger text-center'>Invalid Request Parameter.</p>";
            return;
        }

        // Database query lagakar logs order wise nikalna (Latest logs upar dikhane ke liye DESC lagaya hai)
        $this->db->select('h.*, u.user_full_name as creator_name'); // User table link kar sakte hain name ke liye
        $this->db->from('tbl_project_finance_history h');
        $this->db->join('tbl_user u', 'u.user_id = h.created_by', 'left'); // Optional username mapping
        $this->db->where('h.finance_distribution_id', $finance_id);
        $this->db->order_by('h.id', 'DESC');
        $query = $this->db->get();
        $history_records = $query->result();

        // Agar logs nahi milte toh clean state message show karna
        if (empty($history_records)) {
            echo "<div class='alert alert-warning text-center'>No history logs recorded yet for this financial type.</div>";
            return;
        }

        // Dynamic HTML Table response generation
        $html = '<div class="table-responsive">
                <table class="table table-striped table-hover table-bordered mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-center">Sr. No.</th>
                            <th>Total Budget Amt</th>
                            <th>Expense Declared</th>
                            <th class="text-center">% Logged</th>
                            <th>Updated By</th>
                            <th>Modification Date</th>
                        </tr>
                    </thead>
                    <tbody>';

        $sr = 1;
        foreach ($history_records as $log) {
            $user_display = !empty($log->creator_name) ? htmlspecialchars($log->creator_name) : "User ID: " . $log->created_by;
            $formatted_date = date('d-M-Y h:i A', strtotime($log->created_date));

            $html .= '<tr>
                    <td class="text-center">' . $sr++ . '</td>
                    <td class="font-weight-bold">₹' . number_format($log->total_amount, 2) . '</td>
                    <td class="text-danger font-weight-bold">₹' . number_format($log->expense_amount, 2) . '</td>
                    <td class="text-center"><span class="badge badge-primary">' . number_format($log->expense_percentage, 2) . '%</span></td>
                    <td><i class="fa fa-user text-muted mr-1"></i> ' . $user_display . '</td>
                    <td><i class="fa fa-calendar-alt text-muted mr-1"></i> ' . $formatted_date . '</td>
                  </tr>';
        }

        $html .= '    </tbody>
                </table>
             </div>';

        // Pure output return karna AJAX success trigger ke liye
        echo $html;
    }



    public function remove_fund_distribution()
    {
        // Allow only AJAX requests
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $id = $this->input->post('id', TRUE);

        if (!empty($id)) {
            // Prepare data to set status to 0 (Inactive)
            $update_data = array(
                'status' => 0,
                'updated_by' => $this->session->userdata('user_id'), // optional, if user session exists
                'updated_date' => date('Y-m-d H:i:s')
            );

            $this->db->where('id', $id);

            // Execute the update query
            if ($this->db->update('tbl_project_finance_distribution', $update_data)) {
                echo json_encode(array(
                    'status' => 'success',
                    'message' => 'Fund distribution has been removed successfully.'
                ));
            } else {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Failed to update database. Please try again.'
                ));
            }
        } else {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Invalid request! No identifier found.'
            ));
        }
        exit;
    }


    public function getProjectAmountLogs()
    {
        $projectId = $this->input->post('project_id');
        $amountType = $this->input->post('amount_type');
        $related_id = $this->input->post('related_id');

        if (empty($projectId) || empty($amountType)) {
            echo json_encode(array('status' => false, 'html' => '<tr><td colspan="5" class="text-center text-danger">Invalid parameters.</td></tr>'));
            exit;
        }

        // Database query with user table join
        $this->db->select('l.*, u.user_full_name as user_name');
        $this->db->from('tbl_project_amount_logs l');
        $this->db->join('tbl_user u', 'u.user_id = l.created_by', 'left');
        $this->db->where('l.project_id', $projectId);
        $this->db->where('l.amount_type', $amountType);
        if ($amountType == 'mile_stone') {
            $this->db->where('l.related_id', $related_id);
        }
        $this->db->order_by('l.id', 'DESC'); // Latest changes top par dikhane ke liye

        $logs = $this->db->get()->result();

        $htmlRows = '';

        if (!empty($logs)) {
            foreach ($logs as $index => $log) {
                // Indian currency format me convert karne ke liye number_format use kiya
                $oldAmountFormatted = '₹ ' . number_format((float)$log->old_amount, 2, '.', ',');
                $newAmountFormatted = '₹ ' . number_format((float)$log->new_amount, 2, '.', ',');
                $userName = !empty($log->user_name) ? $log->user_name : 'System/Admin';

                // Date format ko thoda user-friendly bana dete hain
                $formattedDate = date('d-M-Y h:i A', strtotime($log->created_date));
                $sno = $index + 1;

                // HTML row design append karein
                $htmlRows .= "<tr>
                <td>{$sno}</td>
                <td class='text-right'>{$oldAmountFormatted}</td>
                <td class='text-right'>{$newAmountFormatted}</td>
                <td><i class='fa fa-calendar-alt text-muted mr-1'></i> {$userName}</td>
                <td><i class='fa fa-calendar-alt text-muted mr-1'>{$formattedDate}</td>
            </tr>";
            }

            echo json_encode(array('status' => true, 'html' => $htmlRows));
        } else {
            $htmlRows = '<tr><td colspan="5" class="text-center text-muted">No history logs found for this field.</td></tr>';
            echo json_encode(array('status' => false, 'html' => $htmlRows));
        }
        exit;
    }


    public function deleteMilestone()
    {
        $milestoneId = $this->input->post('milestone_id');

        if (empty($milestoneId)) {
            echo json_encode([
                'status'  => false,
                'message' => 'Invalid milestone ID.'
            ]);
            return;
        }

        $this->db->where('id', $milestoneId);
        $update = $this->db->update('tbl_project_milestone', [
            'is_deleted' => 1
        ]);

        if ($update) {
            echo json_encode([
                'status'  => true,
                'message' => 'Milestone deleted successfully.'
            ]);
        } else {
            echo json_encode([
                'status'  => false,
                'message' => 'Failed to delete milestone.'
            ]);
        }
    }


    public function loadRevisionModal()
    {
        $project_id    = $this->input->post('project_id');
        $revision_type = $this->input->post('revision_type');

        if (empty($project_id) || empty($revision_type)) {
            echo '<div class="alert alert-danger">Invalid request.</div>';
            return;
        }

        // Naye types array me add kiye gaye hain
        $allowedTypes = [
            'agreement',
            'technical',
            'administrative',
            'simhasth_committee_revised',
            'cs_committee_revised',
            'mantri_parishad_revised',
            'sfc_efc_psc_revised'
        ];

        if (!in_array($revision_type, $allowedTypes)) {
            echo '<div class="alert alert-danger">Invalid revision type.</div>';
            return;
        }

        $data = [];
        $data['project_id']    = $project_id;
        $data['revision_type'] = $revision_type;

        /*
     * Revision history
     */
        $this->db->where('project_id', $project_id);
        $this->db->where('revision_type', $revision_type);
        $this->db->order_by('revision_number', 'DESC');
        $data['project_revisions'] = $this->db->get('tbl_project_revision')->result();

        /*
     * Dynamic title / label
     */
        if ($revision_type == 'agreement') {
            $data['modal_title'] = 'Create Agreement Revision';
            $data['amount_label'] = 'Revised Agreement Value (Original + Amendment)';
        } elseif ($revision_type == 'technical') {
            $data['modal_title'] = 'Create Technical Sanction Revision';
            $data['amount_label'] = 'Revised Technical Sanction Amount';
        } elseif ($revision_type == 'administrative') {
            $data['modal_title'] = 'Create Administrative Sanction Revision';
            $data['amount_label'] = 'Revised Administrative Sanction Amount';
        } elseif ($revision_type == 'simhasth_committee_revised') {

            $committeeName = $this->lang->line('simhasth_committee_approval');
            $data['modal_title'] = 'Create ' . $committeeName . ' Revision';
            $data['amount_label'] = 'Revised ' . $committeeName . ' Approval Amount';
        } elseif ($revision_type == 'cs_committee_revised') {

            $committeeName = $this->lang->line('cs_committee_approval');
            $data['modal_title'] = 'Create ' . $committeeName . ' Revision';
            $data['amount_label'] = 'Revised ' . $committeeName . ' Approval Amount';
        } elseif ($revision_type == 'mantri_parishad_revised') {

            $committeeName = $this->lang->line('mantri_parishad_approval');
            $data['modal_title'] = 'Create ' . $committeeName . ' Revision';
            $data['amount_label'] = 'Revised ' . $committeeName . ' Sanctioned Amount';
        } elseif ($revision_type == 'sfc_efc_psc_revised') {

            $committeeName = $this->lang->line('sfc_efc_psc_approvals');
            $data['modal_title'] = 'Create ' . $committeeName . ' Revision';
            $data['amount_label'] = 'Revised ' . $committeeName . ' Sanctioned Amount';
        }

        $this->load->view('masters/add-project/ajax/revision_modal', $data);
    }
}
