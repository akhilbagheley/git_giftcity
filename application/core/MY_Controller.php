<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    // Declare a public property to hold the language string
    public $site_lang;

    public function __construct() {
        parent::__construct();

        $this->load->library('session');
        $this->load->helper('language');

        // Get language from session, default to English
        $this->site_lang = $this->session->userdata('site_lang') ?: 'english';

        // Load the language file
        $this->lang->load('messages', $this->site_lang);

        // This makes $site_lang available in ALL views automatically
        $this->load->vars(['site_lang' => $this->site_lang]);
    }

    public function switchLang($language = "") {
        $language = ($language != "") ? $language : "english";
        $this->session->set_userdata('site_lang', $language);  
        // Use site_url or referer to redirect
        redirect($_SERVER['HTTP_REFERER']);
    }
}
