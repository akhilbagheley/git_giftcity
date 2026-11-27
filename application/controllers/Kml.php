<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class Kml extends MY_Controller
{

    public function __construct()
    {
       
        parent::__Construct(); 
        $this->load->model('CustomMdl');
      
    }
    
 

    public function index(){
       $url = 'https://simhasthpmis.in/Kml/getKMLfilesData'; 
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            $content = curl_exec($ch);
            
            if (curl_errno($ch)) {
                echo 'cURL error: ' . curl_error($ch);
                exit;
            }
            curl_close($ch);
            $lines = explode("\n", $content);
            foreach ($lines as $line) {
                $saveTo = 'https://simhasthpmis.in//uploads/avlokDocuments/'.$line;
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
 
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                $contextOptions = [
                    "ssl" => [
                        "verify_peer"      => false,
                        "verify_peer_name" => false,
                    ]
                ];
                
                $context = stream_context_create($contextOptions);
                $content = file_get_contents($url, false, $context);
                file_put_contents($saveTo, file_get_contents($url));
            }
    }

    public function getKMLfilesData(){
       
        $dirPath = FCPATH.'/uploads/location_document';
        $files = glob($dirPath . "/*.kml");
        foreach ($files as $file) {
            if (is_file($file)) {
                echo basename($file) . "\n";
            }
        }
    }





       

   
   
    

}

//Meeting function end here