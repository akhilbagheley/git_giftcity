<?php
defined('BASEPATH') or exit('Not direct script access allowed');

class Local_file extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('CommonMdl');
        $this->load->model('CustomMdl');
        @ini_set('memory_limit', '512M');
        @ini_set('max_execution_time', '600');
    }

    public function index()
    {
        // Clear any stale flash messages so they never survive a manual refresh
        $this->session->unset_userdata(['success', 'error']);

        $data['list'] = $this->viewData();
        $this->load->view('Local_file', $data);
    }

    // ─── Chunked Upload ────────────────────────────────────────────────────────

    public function upload_chunk()
    {
        header('Content-Type: application/json');

        $chunk_index  = (int) $this->input->post('chunk_index');
        $total_chunks = (int) $this->input->post('total_chunks');
        $file_name    = $this->input->post('file_name');
        $upload_id    = preg_replace('/[^a-zA-Z0-9_]/', '', $this->input->post('upload_id'));
        $uploader     = $this->input->post('name');

        if (empty($upload_id) || !isset($_FILES['chunk'])) {
            echo json_encode($this->jsonResponse(false, 'Invalid request.'));
            return;
        }

        $temp_dir = FCPATH . 'uploads/localfile/temp/' . $upload_id . '/';
        if (!is_dir($temp_dir)) {
            mkdir($temp_dir, 0755, true);
        }

        $chunk_path = $temp_dir . 'chunk_' . sprintf('%05d', $chunk_index);
        if (!move_uploaded_file($_FILES['chunk']['tmp_name'], $chunk_path)) {
            echo json_encode($this->jsonResponse(false, 'Failed to save chunk.'));
            return;
        }

        $saved_chunks = glob($temp_dir . 'chunk_*');
        if (count($saved_chunks) < $total_chunks) {
            echo json_encode($this->jsonResponse(true, '', ['complete' => false]));
            return;
        }

        $ext            = pathinfo($file_name, PATHINFO_EXTENSION);
        $safe_ext       = preg_replace('/[^a-zA-Z0-9]/', '', $ext);
        $final_filename = uniqid('lf_', true) . '.' . $safe_ext;
        $final_path     = FCPATH . 'uploads/localfile/' . $final_filename;

        $out = fopen($final_path, 'wb');
        if (!$out) {
            echo json_encode($this->jsonResponse(false, 'Cannot write final file.'));
            return;
        }

        sort($saved_chunks);
        foreach ($saved_chunks as $chunk_file) {
            fwrite($out, file_get_contents($chunk_file));
            unlink($chunk_file);
        }
        fclose($out);
        rmdir($temp_dir);

        $this->CommonMdl->insertRow([
            'name'          => $uploader,
            'file_name'     => $file_name,
            'attached_file' => $final_filename,
            'created_on'    => date('Y-m-d H:i:s'),
        ], 'local_communication_file');

        echo json_encode($this->jsonResponse(true, 'File uploaded successfully!', ['complete' => true]));
    }

    public function delete_file_ajax()
    {
        header('Content-Type: application/json');

        $id = (int) $this->input->post('id');

        if ($id <= 0) {
            echo json_encode($this->jsonResponse(false, 'Invalid ID.'));
            return;
        }

        $record = $this->db
            ->where('ID', $id)
            ->get('local_communication_file')
            ->row();

        if ($record) {
            $file_path = FCPATH . 'uploads/localfile/' . $record->attached_file;
            if (!empty($record->attached_file) && file_exists($file_path)) {
                @unlink($file_path);
            }
            $this->db->delete('local_communication_file', ['ID' => $id]);
            echo json_encode($this->jsonResponse(true, 'File deleted successfully.'));
        } else {
            echo json_encode($this->jsonResponse(false, 'Record not found.'));
        }
    }

    // ✅ Always returns fresh CSRF token so JS can rotate it
    private function jsonResponse($success, $message = '', $extra = [])
    {
        return array_merge([
            'success'    => $success,
            'message'    => $message,
            'csrf_token' => $this->security->get_csrf_hash(), // ✅ fresh token for next request
        ], $extra);
    }

    // ─── Delete ────────────────────────────────────────────────────────────────

    public function delete_file($id = NULL)
    {
        // Hard-cast: prevents empty-string / NULL wiping entire table
        $id = (int) $id;

        if ($id <= 0) {
            $this->session->set_flashdata('error', 'Invalid file ID.');
            redirect('Local_file');
        }

        $record = $this->db
            ->where('ID', $id)
            ->get('local_communication_file')
            ->row();

        if ($record) {
            $file_path = FCPATH . 'uploads/localfile/' . $record->attached_file;
            if (!empty($record->attached_file) && file_exists($file_path)) {
                @unlink($file_path);
            }
            // Pass condition directly into delete() — never runs as bare DELETE
            $this->db->delete('local_communication_file', ['ID' => $id]);
            $this->session->set_flashdata('success', 'File deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Record not found.');
        }

        redirect('Local_file');
    }
   

    // ─── Helpers ───────────────────────────────────────────────────────────────

    public function viewData()
    {
        return $this->CustomMdl->rawQueryObject(
            "SELECT * FROM local_communication_file ORDER BY created_on DESC"
        );
    }
}
