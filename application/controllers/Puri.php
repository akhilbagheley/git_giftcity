<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Puri extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('CustomMdl');
    }


    public function index(){
        $data['allLocations'] = json_encode($this->CommonMdl->getResult('tbl_puri_udisa','*',array('image_name !='=>'','site_status'=>0)));
        $this->load->view('PuriMap', $data);
    }

    public function completedSite(){
        $data['allLocations'] = json_encode($this->CommonMdl->getResult('tbl_puri_udisa','*',array('image_name !='=>'','site_status'=>1)));
        $this->load->view('PuriMap', $data);
    }

   
    public function fixImageNames(){
        $this->load->database();

        // Get only records where image_name has at least one space
        $sql    = "SELECT id, image_name FROM tbl_puri_udisa WHERE image_name LIKE '% %'";
        $images = $this->CustomMdl->rawQuery($sql);

        foreach ($images as $row1) {
            $row = (object) $row1;

            $oldNameRaw = $row->image_name;
            if (empty($oldNameRaw)) {
                continue;
            }

            $oldName = trim($oldNameRaw);
            if ($oldName === '') {
                continue;
            }

            $relativeOldPath = 'uploads/puri/Images/' . $oldName;

            $pathInfo = pathinfo($relativeOldPath);
            
            $dirname  = isset($pathInfo['dirname']) ? $pathInfo['dirname'] : '';
            $basename = isset($pathInfo['basename']) ? $pathInfo['basename'] : '';

            $newBaseName = preg_replace('/\s+/', '_', $basename);
           

            if ($basename === $newBaseName) {
                continue;
            }

            if ($dirname && $dirname !== '.') {
                $relativeNewPath = $dirname . '/' . $newBaseName;
            } else {
                $relativeNewPath = $newBaseName;
            }
            
            echo base_url($relativeOldPath);
            die;
            $oldPath = FCPATH . $relativeOldPath;
            $newPath = FCPATH . $relativeNewPath;
            if (file_exists($oldPath)) {
                if (@rename($oldPath, $newPath)) {
                    if (strpos($oldName, '/') !== false || strpos($oldName, '\\') !== false) {
                        $newDbValue = $relativeNewPath;       
                    } else {
                        $newDbValue = $newBaseName;           
                    }
                    $this->db->where('id', $row->id)
                            ->update('tbl_puri_udisa', ['image_name' => $newDbValue]);
                } else {
                    log_message('error', 'FIX_IMG RENAME FAILED from ' . $oldPath . ' to ' . $newPath);
                }
            } else {
                log_message(
                    'error',
                    'FIX_IMG FILE NOT FOUND: ' . $oldPath . ' (DB id: ' . $row->id . ', image_name: ' . $row->image_name . ')'
                );
            }
        }

        echo "Image name fix complete.";
    }







		
		
		



    
   

    


}
