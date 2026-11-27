<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KmlController extends CI_Controller {

    public function serve($filename = '')
    {
        $filename = basename($filename);
        $filepath = FCPATH . 'uploads/location_document/' . $filename;

        if (!preg_match('/\.kml$/i', $filename)) {
            show_error('Invalid file type.', 400);
        }

        if (!file_exists($filepath)) {
            show_404();
        }

        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/vnd.google-earth.kml+xml");
        readfile($filepath);
        exit;
    }
}