<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class ProjectInstruction extends MY_Controller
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


    public function index()
    {
        $data['list'] = [];

        $logged_user = (int) $this->session->userdata('cv_user_id');
        $data['logged_user_id'] = $logged_user;
         $user_privilege = $this->db
            ->where('user_id', $this->session->userdata('cv_user_id'))
            ->get('tbl_user_privilege')
            ->row();

        $add_instruction_for_projectList = !empty($user_privilege) ? (int)$user_privilege->add_instruction : 0; 
        $instruction_menu = ($logged_user == 1 || ($user_privilege && $user_privilege->instruction_menu == 1)) ? 1 : 0;
         $data['can_complete_instruction'] = ($logged_user == 1 || ($user_privilege && $user_privilege->instruction_complete == 1)) ? 1 : 0;
         $data['add_instruction'] = ($logged_user == 1 || ($user_privilege && $user_privilege->add_instruction == 1)) ? 1 : 0;
         $data['edit_instruction'] = ($logged_user == 1 || ($user_privilege && $user_privilege->edit_instruction == 1)) ? 1 : 0;
         $data['delete_instruction'] = ($logged_user == 1 || ($user_privilege && $user_privilege->delete_instruction == 1)) ? 1 : 0; 
         $view_instruction = ($user_privilege && $user_privilege->view_instruction == 1 && $user_privilege->add_instruction != 1 && $this->session->userdata('cv_user_id') != 1) ? 1 : 0 ;    

        /*$data['projectList'] = $this->db
            ->select('p.project_id, p.project_title,p.project_code')
            ->from('tbl_project p')
            ->join('tbl_user_project up', 'up.project_id = p.project_id')
            ->join('tbl_user u', 'u.user_id = up.user_id')
            ->where('p.is_deleted', 0)
            ->where('p.project_status', 1)
            ->where('u.user_id', $logged_user)
            ->group_by('p.project_id')
            ->get()
            ->result();*/


        if ($logged_user === 1) {
            $data['projectList'] = $this->db
                ->select('p.project_id, p.project_title, p.project_code')
                ->from('tbl_project p')
                ->where('p.is_deleted', 0)
                ->where('p.project_status', 1)
                ->get()
                ->result();
        } else {
                $this->db
                ->distinct()
                ->select('p.project_id, p.project_title, p.project_code')
                ->from('tbl_project p')
                ->join('tbl_user_project up','up.project_id = p.project_id AND up.user_id = '.$logged_user,'left')
                ->join('tbl_instruction_add ia','ia.project_id = p.project_id AND ia.is_deleted = 0','left')
                ->where('p.is_deleted', 0)
                ->where('p.project_status', 1);

            if ($add_instruction_for_projectList == 1) {

                $this->db->group_start()
                    ->where('up.user_id', $logged_user) ///// project alloted to user
                    ->or_where("FIND_IN_SET($logged_user, ia.user_id) >", 0)  ///// or instruction assigned to user
                    ->group_end();

            } else {

                $this->db->group_start()
                    ->where("FIND_IN_SET($logged_user, ia.user_id) >", 0)
                    ->or_where('ia.created_by', $logged_user)
                   ->group_end();
            }

            $data['projectList'] = $this->db
                ->group_by('p.project_id')
                ->get()
                ->result();
        }

       
       if($view_instruction == 1 && $logged_user!=1  && $instruction_menu == 1)
        {
              $this->load->view('project-instruction/ProjectInstructionOnlyView', $data);
        }
        
        else{
             $this->load->view('project-instruction/ProjectInstruction', $data);
        }
    }
    public function saveInstruction()
    {
        $project_id  = $this->input->post('project_id');
        $instruction = $this->input->post('instruction');
        $target_date = $this->input->post('target_date');
        $meeting_date      = $this->input->post('meetingDate');
        $remarks     = $this->input->post('remarks');
        $mark_completed = $this->input->post('mark_completed');
        //$created_by_input     = $this->input->post('created_by_input');
        $created_by = $this->session->userdata('cv_user_id');
        $current_date = strtotime(date('Y-m-d'));
        $target_date_time = strtotime($target_date);
        

        if ($mark_completed == 1) {
            $calculate_status = 2; // Completed

        }
         elseif ( empty($target_date) || $target_date == '0000-00-00' || $target_date == '0000-00-00 00:00:00') {

            $calculate_status = 0; // Pending

        } 
        else {

            $target_date_time = strtotime($target_date);

            if ($current_date > $target_date_time) {
                $calculate_status = 1; // Delayed
            } else {
                $calculate_status = 0; // Pending
            }
        }


         

        $assignedUsers = $this->input->post('assignedUsers');

        $user_ids = '';
        if (!empty($assignedUsers)) {
            $user_ids = implode(',', $assignedUsers);
        }

        $instructionData = [
            'project_id'         => $project_id,
            'instruction'        => $instruction,
            'instruction_date'   => $target_date,
            //'created_by_input'   => $created_by_input,
            'meeting_date'      => $meeting_date,
            'created_by'         => $created_by,
            'user_id'            => $user_ids,
            'instruction_status' => $calculate_status,
            'is_deleted'         => 0,
            'created_on'         => date('Y-m-d H:i:s'),
            'updated_on'         => date('Y-m-d H:i:s')
        ];

        $this->db->insert('tbl_instruction_add', $instructionData);

        $instruction_id = $this->db->insert_id();

        if (!empty($remarks)) {

            foreach ($remarks as $remark) {

                if (trim($remark) == '') {
                    continue;
                }

                $this->db->insert('tbl_instruction_add_remark', [

                    'project_id'        => $project_id,
                    'instruction_id_fk' => $instruction_id,
                    'remark'            => $remark,
                    'is_deleted'        => 0,
                    'created_on'        => date('Y-m-d H:i:s'),
                    'update_on'         => date('Y-m-d H:i:s')

                ]);
            }
        }

        //////// edit mark as completed
        if ($mark_completed == 1) {
            $completed_remark = $this->input->post('completed_remark');
            $this->db->insert('tbl_instruction_discussion', [
                'project_id'              => $project_id,
                'fk_instruction_add_id'   => $instruction_id,
                'discussion_text'         => 'Instruction marked as Completed.',
                'discussion_status'       => 1,
                'status_completed_remark' => $completed_remark ? $completed_remark : 'Instruction marked as completed.',
                'created_by'              => $this->session->userdata('cv_user_id'),
                'created_on'              => date('Y-m-d H:i:s'),
                'updated_on'              => date('Y-m-d H:i:s'),
                'is_deleted'              => 0,
                'status'                  => 0
            ]);
        }

        if (!empty($_FILES['instruction_files']['name'][0])) {

            $upload_path = './uploads/instructions/';

            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            $filesCount = count($_FILES['instruction_files']['name']);

            for ($i = 0; $i < $filesCount; $i++) {

                $_FILES['file']['name']     = $_FILES['instruction_files']['name'][$i];
                $_FILES['file']['type']     = $_FILES['instruction_files']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['instruction_files']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['instruction_files']['error'][$i];
                $_FILES['file']['size']     = $_FILES['instruction_files']['size'][$i];

                $config['upload_path']   = $upload_path;
                $config['allowed_types'] = '*';
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload');

                $this->upload->initialize($config);

                if ($this->upload->do_upload('file')) {

                    $uploadData = $this->upload->data();

                    $this->db->insert('tbl_instruction_add_files', [

                        'project_id'        => $project_id,
                        'instruction_id_fk' => $instruction_id,
                        'file_name'         => $uploadData['file_name'],
                        'is_deleted'        => 0,
                        'created_on'        => date('Y-m-d H:i:s'),
                        'updated_on'        => date('Y-m-d H:i:s')

                    ]);
                }
            }
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Instruction saved successfully'
        ]);
    }

    public function getProjectInstructions()
    {
        $project_id = $this->input->post('project_id');
        $logged_user = (int) $this->session->userdata('cv_user_id');

        $this->db
            ->select("
                    ia.id,
                    ia.project_id,
                    ia.instruction,
                    ia.instruction_date,
                    ia.created_by_input,
                    ia.instruction_status,
                    ia.created_on,
                    ia.user_id,
                    u.user_full_name,
                    u.user_designation,
                    u.user_email,
                    u.user_mobile,

                    GROUP_CONCAT(
                        DISTINCT r.remark
                        ORDER BY r.id
                        SEPARATOR '<br>'
                    ) as all_remarks
                ")
            ->from('tbl_instruction_add ia')
            ->join('tbl_instruction_add_remark r','r.instruction_id_fk = ia.id AND r.is_deleted = 0','left')
            ->join('tbl_user u','u.user_id = ia.created_by','left')
            ->where('ia.project_id', $project_id)
            ->where('ia.is_deleted', 0);

        if ($logged_user !== 1) {
            $this->db->group_start()
                ->where("FIND_IN_SET($logged_user, ia.user_id) > 0")
                ->or_where('ia.created_by', $logged_user)
            ->group_end();
        }

        $instructions = $this->db
            ->group_by('ia.id')
            ->order_by('ia.id', 'DESC')
            ->get()
            ->result();

        echo json_encode([
            'status' => true,
            'data'   => $instructions,
        ]);
    }

    public function getInstructionFiles()
    {
        $instruction_id = $this->input->post('instruction_id');

        $files = $this->db
            ->where('instruction_id_fk', $instruction_id)
            ->where('is_deleted', 0)
            ->get('tbl_instruction_add_files')
            ->result();

        echo json_encode($files);
    }

    public function getInstructionDetails()
    {
        $instruction_id = $this->input->post('instruction_id');

        $instruction = $this->db
            ->where('id', $instruction_id)
            ->get('tbl_instruction_add')
            ->row();

        $remarks = $this->db
            ->where('instruction_id_fk', $instruction_id)
            ->where('is_deleted', 0)
            ->get('tbl_instruction_add_remark')
            ->result();

        $files = $this->db
            ->where('instruction_id_fk', $instruction_id)
            ->where('is_deleted', 0)
            ->get('tbl_instruction_add_files')
            ->result();
        $assignedUsers = [];

        if (!empty($instruction->user_id)) {
            $assignedUsers = explode(',', $instruction->user_id);
        }

        $completed_remark = '';
        if ($instruction && $instruction->instruction_status == 2) {
            $comp_disc = $this->db
                ->where('fk_instruction_add_id', $instruction_id)
                ->where('discussion_status', 1)
                ->where('is_deleted', 0)
                ->order_by('id', 'DESC')
                ->get('tbl_instruction_discussion')
                ->row();
            if ($comp_disc) {
                $completed_remark = $comp_disc->status_completed_remark;
            }
        }

        echo json_encode([
            'instruction' => $instruction,
            'remarks' => $remarks,
            'files' => $files,
            'assignedUsers'  => $assignedUsers,
            'completed_remark' => $completed_remark
        ]);
    }

    // public function deleteInstruction()
    // {
    //     $instruction_id = $this->input->post('instruction_id');

    //     $this->db->where('id', $instruction_id);

    //     $this->db->update(
    //         'tbl_instruction_add',
    //         [
    //             'is_deleted' => 1,
    //             'updated_on' => date('Y-m-d H:i:s')
    //         ]
    //     );

    //     echo json_encode([
    //         'status' => true
    //     ]);
    // }

    public function deleteInstruction()
    {
        $instruction_id = $this->input->post('instruction_id');
        $created_by = $this->session->userdata('cv_user_id');


        $this->db->where('id', $instruction_id);
        $result = $this->db->update('tbl_instruction_add', [
            'is_deleted' => 1,
            'updated_on' => date('Y-m-d H:i:s'),
            'created_by' => $created_by
        ]);

        echo json_encode([
            'status' => $result,
            'id' => $instruction_id
        ]);
    }

    public function updateInstruction()
    {
        $instruction_id   = $this->input->post('instruction_id');
        $instruction      = $this->input->post('instruction');
        $target_date      = $this->input->post('target_date');
        //$created_by_input = $this->input->post('created_by_input');
        $meeting_date      = $this->input->post('meetingDate');
        $remarks          = $this->input->post('remarks');
        $mark_completed   = $this->input->post('mark_completed');
        $deleted_file_ids = $this->input->post('deleted_file_ids');

        $instructionRow = $this->db->where('id', $instruction_id)->get('tbl_instruction_add')->row();
        if (!$instructionRow) {
            echo json_encode(['status' => 'error', 'message' => 'Instruction not found']);
            return;
        }
        $project_id = $instructionRow->project_id;

        $current_date = strtotime(date('Y-m-d'));
        $target_date_time = strtotime($target_date);
        
        // if ($mark_completed == 1) {
        //     $calculate_status = 2; // Completed
        // } else {
        //     if ($current_date > $target_date_time) {
        //         $calculate_status = 1; // Delayed
        //     } else {
        //         $calculate_status = 0; // Pending
        //     }
        // }

        if ($mark_completed == 1) {
            $calculate_status = 2; // Completed

        }
         elseif ( empty($target_date) || $target_date == '0000-00-00' || $target_date == '0000-00-00 00:00:00') {

            $calculate_status = 0; // Pending

        } 
        else {

            $target_date_time = strtotime($target_date);

            if ($current_date > $target_date_time) {
                $calculate_status = 1; // Delayed
            } else {
                $calculate_status = 0; // Pending
            }
        }


        $assignedUsers = $this->input->post('assignedUsers');

        $user_ids = '';

        if (!empty($assignedUsers)) {
            $user_ids = implode(',', $assignedUsers);
        }


        $updateData = [
            'instruction'        => $instruction,
            'instruction_date'   => $target_date,
            //'created_by_input'   => $created_by_input,
            'user_id'            => $user_ids,
            'meeting_date'      => $meeting_date,
            'instruction_status' => $calculate_status,
            'updated_on'         => date('Y-m-d H:i:s')
        ];
        $this->db->where('id', $instruction_id)->update('tbl_instruction_add', $updateData);

        if ($mark_completed == 1) {
            $completed_remark = $this->input->post('completed_remark');
            if ($instructionRow->instruction_status == 2) {
                // Update the existing completed discussion remark
                $latest_comp = $this->db
                    ->where('fk_instruction_add_id', $instruction_id)
                    ->where('discussion_status', 1)
                    ->where('is_deleted', 0)
                    ->order_by('id', 'DESC')
                    ->limit(1)
                    ->get('tbl_instruction_discussion')
                    ->row();
                if ($latest_comp) {
                    $this->db->where('id', $latest_comp->id)->update('tbl_instruction_discussion', [
                        'status_completed_remark' => $completed_remark ? $completed_remark : 'Instruction marked as completed.',
                        'updated_on' => date('Y-m-d H:i:s')
                    ]);
                }
            } else {
                // Insert a new completed discussion row
                $this->db->insert('tbl_instruction_discussion', [
                    'project_id'              => $project_id,
                    'fk_instruction_add_id'   => $instruction_id,
                    'discussion_text'         => 'Instruction marked as Completed.',
                    'discussion_status'       => 1,
                    'status_completed_remark' => $completed_remark ? $completed_remark : 'Instruction marked as completed.',
                    'created_by'              => $this->session->userdata('cv_user_id'),
                    'created_on'              => date('Y-m-d H:i:s'),
                    'updated_on'              => date('Y-m-d H:i:s'),
                    'is_deleted'              => 0,
                    'status'                  => 0
                ]);
            }
        }

       
        $this->db->where('instruction_id_fk', $instruction_id)->update('tbl_instruction_add_remark', [
            'is_deleted' => 1,
            'update_on'  => date('Y-m-d H:i:s')
        ]);

        if (!empty($remarks)) {
            foreach ($remarks as $remark) {
                if (trim($remark) == '') {
                    continue;
                }
                $this->db->insert('tbl_instruction_add_remark', [
                    'project_id'        => $project_id,
                    'instruction_id_fk' => $instruction_id,
                    'remark'            => $remark,
                    'is_deleted'        => 0,
                    'created_on'        => date('Y-m-d H:i:s'),
                    'update_on'         => date('Y-m-d H:i:s')
                ]);
            }
        }


        if (!empty($deleted_file_ids)) {
            $this->db->where_in('id', $deleted_file_ids)
                ->where('instruction_id_fk', $instruction_id)
                ->update('tbl_instruction_add_files', [
                    'is_deleted' => 1,
                    'updated_on' => date('Y-m-d H:i:s')
                ]);
        }


        if (!empty($_FILES['instruction_files']['name'][0])) {
            $upload_path = './uploads/instructions/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            $filesCount = count($_FILES['instruction_files']['name']);
            for ($i = 0; $i < $filesCount; $i++) {
                $_FILES['file']['name']     = $_FILES['instruction_files']['name'][$i];
                $_FILES['file']['type']     = $_FILES['instruction_files']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['instruction_files']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['instruction_files']['error'][$i];
                $_FILES['file']['size']     = $_FILES['instruction_files']['size'][$i];

                $config['upload_path']   = $upload_path;
                $config['allowed_types'] = '*';
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload('file')) {
                    $uploadData = $this->upload->data();
                    $this->db->insert('tbl_instruction_add_files', [
                        'project_id'        => $project_id,
                        'instruction_id_fk' => $instruction_id,
                        'file_name'         => $uploadData['file_name'],
                        'is_deleted'        => 0,
                        'created_on'        => date('Y-m-d H:i:s'),
                        'updated_on'        => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Instruction updated successfully'
        ]);
    }

    ///////chat
    public function getInstructionDiscussion()
    {
        $instruction_id = $this->input->post('instruction_id');

        

        $instruction = $this->db
            ->select('
            ia.*,
            p.project_title,
            u.user_full_name,
            u.user_designation
        ')
            ->from('tbl_instruction_add ia')
            ->join('tbl_project p', 'p.project_id=ia.project_id', 'left')
            ->join('tbl_user u', 'u.user_id=ia.created_by', 'left')
            ->where('ia.id', $instruction_id)
            ->get()
            ->row();

        $assignedUsers = [];

        if (!empty($instruction->user_id)) {

            $userIds = explode(',', $instruction->user_id);

            $assignedUsers = $this->db
                ->select('user_full_name, user_designation')
                ->where_in('user_id', $userIds)
                ->get('tbl_user')
                ->result();
        }    

        $remarks = $this->db
            ->where('instruction_id_fk', $instruction_id)
            ->where('is_deleted', 0)
            ->get('tbl_instruction_add_remark')
            ->result();

        $files = $this->db
            ->where('instruction_id_fk', $instruction_id)
            ->where('is_deleted', 0)
            ->get('tbl_instruction_add_files')
            ->result();

        $discussion = $this->db
            ->select('
            d.*,
            u.user_full_name,
            u.user_designation
        ')
            ->from('tbl_instruction_discussion d')
            ->join('tbl_user u', 'u.user_id=d.created_by', 'left')
            ->where('d.fk_instruction_add_id', $instruction_id)
            ->where('d.is_deleted', 0)
            ->order_by('d.id', 'ASC')
            ->get()
            ->result();

        foreach ($discussion as $row) {

            $row->files = $this->db
                ->where('discussion_id_fk', $row->id)
                ->get('tbl_instruction_discussion_files')
                ->result();
        }

        echo json_encode([
            'instruction' => $instruction,
            'remarks' => $remarks,
            'files' => $files,
            'discussion' => $discussion,
             'assignedUsers' => $assignedUsers
        ]);
    }

    public function saveDiscussion()
    {
        $instruction_id  = $this->input->post('instruction_id');
        $discussion_text = $this->input->post('discussion_text');
        $created_by      = $this->session->userdata('cv_user_id');

        $user_privilege = $this->db
            ->where('user_id', $created_by)
            ->get('tbl_user_privilege')
            ->row();
        if ($user_privilege && $user_privilege->view_instruction == 1 && $user_privilege->add_instruction != 1 && $created_by != 1) {
            echo json_encode(['status' => 'error', 'message' => 'You have view-only access. Chat is disabled.']);
            return;
        }

        $instruction = $this->db
            ->where('id', $instruction_id)
            ->get('tbl_instruction_add')
            ->row();

        if (!$instruction) {
            echo json_encode(['status' => 'error', 'message' => 'Instruction not found']);
            return;
        }

        if ($instruction->instruction_status == 2) {
            echo json_encode(['status' => 'error', 'message' => 'This instruction is completed. Chat is closed.']);
            return;
        }

        $discussionData = [
            'project_id'            => $instruction->project_id,
            'fk_instruction_add_id' => $instruction_id,
            'discussion_text'       => $discussion_text,
            'discussion_status'     => 0,
            'is_deleted'            => 0,
            'status'                => 0,
            'created_by'            => $created_by,
            'created_on'            => date('Y-m-d H:i:s'),
            'updated_on'            => date('Y-m-d H:i:s')
        ];

        $this->db->insert(
            'tbl_instruction_discussion',$discussionData
        );

        $discussion_id = $this->db->insert_id();

        if (isset($_FILES['discussion_files']) && !empty($_FILES['discussion_files']['name'][0])) {
            $upload_path = './uploads/discussion/';

            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            

            $count = count($_FILES['discussion_files']['name']);

            for ($i = 0; $i < $count; $i++) {
                $_FILES['file']['name']     = $_FILES['discussion_files']['name'][$i];
                $_FILES['file']['type']     = $_FILES['discussion_files']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['discussion_files']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['discussion_files']['error'][$i];
                $_FILES['file']['size']     = $_FILES['discussion_files']['size'][$i];

                $config['upload_path']   = $upload_path;
                $config['allowed_types'] = '*';
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload('file')) {
                    $uploadData = $this->upload->data();

                    $this->db->insert(
                        'tbl_instruction_discussion_files',
                        [
                            'project_id' => $instruction->project_id,
                            'instruction_id_fk' => $instruction_id,
                            'discussion_id_fk' => $discussion_id,
                            'file_name' => $uploadData['file_name'],
                            'created_on' => date('Y-m-d H:i:s'),
                            'created_by' => $created_by
                        ]
                    );
                }
            }
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Comment sent successfully'
        ]);
    }

    public function getInstructionDiscussions()
    {
        $instruction_id = $this->input->post('instruction_id');

        $discussions = $this->db
            ->select('d.*, u.user_full_name, u.user_designation')
            ->from('tbl_instruction_discussion d')
            ->join('tbl_user u', 'u.user_id = d.created_by', 'left')
            ->where('d.fk_instruction_add_id', $instruction_id)
            ->where('d.is_deleted', 0)
            ->order_by('d.id', 'ASC')
            ->get()
            ->result();

        echo json_encode([
            'status' => true,
            'data'   => $discussions
        ]);
    }

    public function updateInstructionStatus()
    {
        $instruction_id = $this->input->post('instruction_id');
        $discussion_status = $this->input->post('discussion_status');
        $status_completed_remark = $this->input->post('status_completed_remark');
        $created_by = $this->session->userdata('cv_user_id');

        $instruction = $this->db->where('id', $instruction_id)->get('tbl_instruction_add')->row();
        if (!$instruction) {
            echo json_encode(['status' => 'error', 'message' => 'Instruction not found']);
            return;
        }

        // instruction_status == 2 (completed) in tbl_instruction_add
        $this->db->where('id', $instruction_id)->update('tbl_instruction_add', [
            'instruction_status' => 2,
            'updated_on' => date('Y-m-d H:i:s')
        ]);

        // Insert completed comment in tbl_instruction_discussion
        $discussionData = [
            'project_id'              => $instruction->project_id,
            'fk_instruction_add_id'   => $instruction_id,
            'discussion_text'         => 'Instruction marked as Completed.',
            'discussion_status'       => $discussion_status,
            'is_deleted'              => 0,
            'status'                  => 0,
            'created_on'              => date('Y-m-d H:i:s'),
            'updated_on'              => date('Y-m-d H:i:s'),
            'created_by'              => $created_by,
            'status_completed_remark' => $status_completed_remark
        ];

        $this->db->insert('tbl_instruction_discussion', $discussionData);

        echo json_encode([
            'status' => 'success',
            'message' => 'Instruction marked as Completed successfully'
        ]);
    }

  public function getFilteredOptions()
    {
        $logged_user = (int) $this->session->userdata('cv_user_id');

        $selected_districts = $this->input->post('districts');
        $selected_departments = $this->input->post('departments');
        $selected_agencies = $this->input->post('agencies');
        $selected_projects = $this->input->post('projects');

        $selected_districts = !empty($selected_districts) ? array_map('intval', $selected_districts) : [];
        $selected_departments = !empty($selected_departments) ? array_map('intval', $selected_departments) : [];
        $selected_agencies = !empty($selected_agencies) ? array_map('intval', $selected_agencies) : [];
        $selected_projects = !empty($selected_projects) ? array_map('intval', $selected_projects) : [];

        
        $apply_filters = function ($db, $exclude_category) use ($selected_districts, $selected_departments, $selected_agencies, $selected_projects) {
            if ($exclude_category !== 'district' && !empty($selected_districts)) {
                $db->where_in('p.project_districts_id', $selected_districts);
            }
            if ($exclude_category !== 'department' && !empty($selected_departments)) {
                $db->where_in('p.project_department_id', $selected_departments);
            }
            if ($exclude_category !== 'agency' && !empty($selected_agencies)) {
                $db->group_start();
                $db->where_in('p.executing_agency_id', $selected_agencies);
                $db->or_where("p.project_id IN (SELECT DISTINCT project_id FROM tbl_project_agency WHERE agency_id IN (" . implode(',', $selected_agencies) . "))", NULL, FALSE);
                $db->group_end();
            }
            if ($exclude_category !== 'project' && !empty($selected_projects)) {
                $db->where_in('p.project_id', $selected_projects);
            }
        };

        $this->db->select('DISTINCT(d.id) as id, d.district_name')
            ->from('tbl_districts d')
            ->join('tbl_project p', 'p.project_districts_id = d.id');
        if ($logged_user !== 1) {
            $this->db->group_start()
                ->where("p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = $logged_user)")
                ->or_where("p.project_id IN (SELECT project_id FROM tbl_instruction_add WHERE is_deleted = 0 AND (FIND_IN_SET($logged_user, user_id) > 0 OR created_by = $logged_user))")
            ->group_end();
        }
        $this->db->where('p.is_deleted', 0)
            ->where('p.project_status', 1);
        $apply_filters($this->db, 'district');
        $districts = $this->db->order_by('d.district_name', 'ASC')->get()->result();

    
        $this->db->select('DISTINCT(a.agency_id) as id, a.agency_name')
            ->from('tbl_agency a')
            ->join('tbl_project p', 'p.project_department_id = a.agency_id');
        if ($logged_user !== 1) {
            $this->db->group_start()
                ->where("p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = $logged_user)")
                ->or_where("p.project_id IN (SELECT project_id FROM tbl_instruction_add WHERE is_deleted = 0 AND (FIND_IN_SET($logged_user, user_id) > 0 OR created_by = $logged_user))")
            ->group_end();
        }
        $this->db->where('a.agency_role_id', 4)
            ->where('a.agency_status', 1)
            ->where('p.is_deleted', 0)
            ->where('p.project_status', 1);
        $apply_filters($this->db, 'department');
        $departments = $this->db->order_by('a.agency_name', 'ASC')->get()->result();

        $this->db->select('DISTINCT(a.agency_id) as id, a.agency_name')
            ->from('tbl_agency a')
            ->join('tbl_project p', 'p.executing_agency_id = a.agency_id OR p.project_id IN (SELECT DISTINCT project_id FROM tbl_project_agency WHERE agency_id = a.agency_id)', 'inner');
        if ($logged_user !== 1) {
            $this->db->group_start()
                ->where("p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = $logged_user)")
                ->or_where("p.project_id IN (SELECT project_id FROM tbl_instruction_add WHERE is_deleted = 0 AND (FIND_IN_SET($logged_user, user_id) > 0 OR created_by = $logged_user))")
            ->group_end();
        }
        $this->db->where('p.is_deleted', 0)
            ->where('p.project_status', 1);
        $apply_filters($this->db, 'agency');
        $agencies = $this->db->order_by('a.agency_name', 'ASC')->get()->result();

       
        $this->db->select('DISTINCT(p.project_id) as id, p.project_title')
            ->from('tbl_project p');
        if ($logged_user !== 1) {
            $this->db->group_start()
                ->where("p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = $logged_user)")
                ->or_where("p.project_id IN (SELECT project_id FROM tbl_instruction_add WHERE is_deleted = 0 AND (FIND_IN_SET($logged_user, user_id) > 0 OR created_by = $logged_user))")
            ->group_end();
        }
        $this->db->where('p.is_deleted', 0)
            ->where('p.project_status', 1);
        $apply_filters($this->db, 'project');
        $projects = $this->db->order_by('p.project_title', 'ASC')->get()->result();

        $this->db->select('DISTINCT(p.project_id) as id, p.project_title')
            ->from('tbl_project p');
        if ($logged_user !== 1) {
            $this->db->group_start()
                ->where("p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = $logged_user)")
                ->or_where("p.project_id IN (SELECT project_id FROM tbl_instruction_add WHERE is_deleted = 0 AND (FIND_IN_SET($logged_user, user_id) > 0 OR created_by = $logged_user))")
            ->group_end();
        }
        $this->db->where('p.is_deleted', 0)
            ->where('p.project_status', 1);
        $apply_filters($this->db, 'none');
        $sidebarProjects = $this->db->order_by('p.project_title', 'ASC')->get()->result();

        echo json_encode([
            'districts' => $districts,
            'departments' => $departments,
            'agencies' => $agencies,
            'projects' => $projects,
            'sidebarProjects' => $sidebarProjects
        ]);
    }

    public function editDiscussionComment()
    {
        $comment_id = $this->input->post('comment_id');
        $discussion_text = $this->input->post('discussion_text');
        $logged_user = $this->session->userdata('cv_user_id');

        $user_privilege = $this->db
            ->where('user_id', $logged_user)
            ->get('tbl_user_privilege')
            ->row();
        if ($user_privilege && $user_privilege->view_instruction == 1 && $user_privilege->add_instruction != 1 && $logged_user != 1) {
            echo json_encode(['status' => 'error', 'message' => 'You have view-only access. Chat is disabled.']);
            return;
        }

        if (!$comment_id || !$discussion_text) {
            echo json_encode(['status' => 'error', 'message' => 'Missing parameter']);
            return;
        }

        $comment = $this->db->where('id', $comment_id)->get('tbl_instruction_discussion')->row();
        if (!$comment) {
            echo json_encode(['status' => 'error', 'message' => 'Comment not found']);
            return;
        }

        if ($comment->created_by != $logged_user) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $this->db->where('id', $comment_id)->update('tbl_instruction_discussion', [
            'discussion_text' => $discussion_text,
            'updated_on' => date('Y-m-d H:i:s')
        ]);

        echo json_encode(['status' => 'success', 'message' => 'Comment updated successfully']);
    }

    public function deleteDiscussionComment()
    {
        $comment_id = $this->input->post('comment_id');
        $logged_user = $this->session->userdata('cv_user_id');

        $user_privilege = $this->db
            ->where('user_id', $logged_user)
            ->get('tbl_user_privilege')
            ->row();
        if ($user_privilege && $user_privilege->view_instruction == 1 && $user_privilege->add_instruction != 1 && $logged_user != 1) {
            echo json_encode(['status' => 'error', 'message' => 'You have view-only access. Chat is disabled.']);
            return;
        }

        if (!$comment_id) {
            echo json_encode(['status' => 'error', 'message' => 'Missing comment ID']);
            return;
        }

        $comment = $this->db->where('id', $comment_id)->get('tbl_instruction_discussion')->row();
        if (!$comment) {
            echo json_encode(['status' => 'error', 'message' => 'Comment not found']);
            return;
        }

        if ($comment->created_by != $logged_user) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $this->db->where('id', $comment_id)->update('tbl_instruction_discussion', [
            'is_deleted' => 1,
            'updated_on' => date('Y-m-d H:i:s')
        ]);

        echo json_encode(['status' => 'success', 'message' => 'Comment deleted successfully']);
    }
     
   public function report()
    {
        $instructionID =  $this->input->post('instructionId');
        
         $logged_user = (int) $this->session->userdata('cv_user_id');
        $this->db->select("
                    ia.id,
                    ia.project_id,
                    ia.instruction,
                    ia.instruction_date,
                    ia.created_by_input,
                    ia.instruction_status,
                    ia.created_on,
                    ia.user_id,
                    u.user_full_name,
                    u.user_designation,
                    u.user_email,
                    u.user_mobile,

                    GROUP_CONCAT(
                        DISTINCT r.remark
                        ORDER BY r.id
                        SEPARATOR '<br>'
                    ) as all_remarks
                ")
            ->from('tbl_instruction_add ia')
            ->join('tbl_instruction_add_remark r','r.instruction_id_fk = ia.id AND r.is_deleted = 0','left')
            ->join('tbl_user u', 'u.user_id = ia.created_by', 'left')
            ->where('ia.id', $instructionID)
            ->where('ia.is_deleted', 0);

        if ($logged_user !== 1) {
            $this->db->group_start()
                ->where("FIND_IN_SET($logged_user, ia.user_id) > 0")
                ->or_where('ia.created_by', $logged_user)
            ->group_end();
        }

        $instructions = $this->db
            ->group_by('ia.id')
            ->order_by('ia.id', 'DESC')
            ->get()
            ->result();

        echo json_encode([
            'status' => true,
            'data'   => $instructions,
        ]);
        
    }

        public function reportAll()
    {
        $projectID = $this->input->post('projectId');
        $logged_user = (int)$this->session->userdata('cv_user_id');

        $this->db
            ->select('ia.*, u.user_full_name as creator_name, u.user_designation as creator_designation, p.project_title')
            ->from('tbl_instruction_add ia')
            ->join('tbl_user u', 'u.user_id = ia.created_by', 'left')
            ->join('tbl_project p', 'p.project_id = ia.project_id', 'left')
            ->where('ia.project_id', $projectID)
            ->where('ia.is_deleted', 0);

        if ($logged_user !== 1) {
            $this->db->group_start()
                ->where("FIND_IN_SET($logged_user, ia.user_id) > 0")
                ->or_where('ia.created_by', $logged_user)
            ->group_end();
        }

        $instructions = $this->db->order_by('ia.id', 'DESC')->get()->result();

        $reportData = [];
        foreach ($instructions as $inst) {
            // $assignedUsers = $this->db
            //     ->select('u.user_full_name, u.user_designation')
            //     ->from('tbl_instruction_add au')
            //     ->join('tbl_user u', 'u.user_id = au.user_id')
            //     ->where('au.instruction_id_fk', $inst->id)
            //     ->get()
            //     ->result();

            $assignedUsers = [];
            if (!empty($inst->user_id)) {
                $userIds = explode(',', $inst->user_id);
                $assignedUsers = $this->db
                    ->select('user_full_name, user_designation')
                    ->where_in('user_id', $userIds)
                    ->get('tbl_user')
                    ->result();
            } 

            $remarks = $this->db
                ->select('remark')
                ->from('tbl_instruction_add_remark')
                ->where('instruction_id_fk', $inst->id)
                ->where('is_deleted', 0)
                ->get()
                ->result();
            $created_by = $this->db->select('user_full_name,user_mobile,user_designation')
                              ->from('tbl_user')
                              ->where('user_id', $inst->created_by)
                              ->get()
                              ->result();


            $files = $this->db
                ->select('file_name')
                ->from('tbl_instruction_add_files')
                ->where('instruction_id_fk', $inst->id)
                ->where('is_deleted', 0)
                ->get()
                ->result();

            $lastComment = $this->db
                ->select('d.*, u.user_full_name, u.user_designation')
                ->from('tbl_instruction_discussion d')
                ->join('tbl_user u', 'u.user_id = d.created_by', 'left')
                ->where('d.fk_instruction_add_id', $inst->id)
                ->where('d.is_deleted', 0)
                ->order_by('d.id', 'DESC')
                ->limit(1)
                ->get()
                ->row();

            $reportData[] = [
                
                'instruction' => $inst,
                'assignedUsers' => $assignedUsers,
                'remarks' => $remarks,
                'files' => $files,
                'created_by' => $created_by,
                'lastComment' => $lastComment
            ];
        }

        echo json_encode([
            'status' => true,
            'project_title' => count($instructions) > 0 ? $instructions[0]->project_title : '',
            'data' => $reportData
        ]);
        exit;
    }
}
