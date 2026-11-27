<?php
defined('BASEPATH') or exit('Not direct script access allowed');
class  Whatsappapi extends MY_Controller
{
	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			//redirect('login');
		}
		$this->load->model('CustomMdl');
		$this->load->model('CommonMdl');
//		isUserLoggedIn();
		$this->load->library('form_validation');
		$this->load->library('upload');
	}
	

    public function index()	{
        $data=array();

		$tagArr = $this->CommonMdl->getAlltags(array());
        $data['tagArr']=  $tagArr ;

        $imgArr = $this->CommonMdl->getAlltypeImages(array());
        $data['imgArr']=  $imgArr ;   

          // Example data
                $mobile = "9719248644";
                //$mobile = "919015123000";
                $templateId = "test_01";
                $templateArgs = [
                    "https://simhasthpmis.mp.gov.in/uploads/location_document/954eb6483267e7fa4c8ec6929df1e74d.jpg",
                    "Project ABC",
                    "Latitude: 23.4567",
                    "Longitude: 77.1234"
                ];
                // Call helper function
                $response = $this->sendWhatsappTemplate($mobile, $templateId, $templateArgs);
                // Print response
                print_r($response);
            }



    function sendWhatsappTemplate($mobileNumber, $templateId, $templateData = [])
            {
                // Base API URL
                $apiUrl = 'https://api.nextel.io/API_V2/Whatsapp/send_template/ZDMvQ2hvd3k5U0cvV0poMnZ2TkEwQT09';

                // Prepare payload
                $payload = [
                    "type" => "buttonTemplate",
                    "templateId" => $templateId,
                    "templateLanguage" => "en",
                    "sender_phone" => $mobileNumber,
                    "templateArgs" => $templateData
                ];

                // Encode to JSON
                $jsonPayload = json_encode($payload);
                // Initialize cURL
                $proxyHost = '10.115.203.2';
                $proxyPort = 8080;
                $proxyUsername = 'aamir'; // If your proxy requires authentication
                $proxyPassword = '123qwe,.'; // If your proxy requires authentication


                $curl = curl_init();
                curl_setopt_array($curl, [
                    CURLOPT_URL => $apiUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => $jsonPayload,
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/json'
                    ],
                ]);
		curl_setopt($curl, CURLOPT_PROXY, $proxyHost);
		curl_setopt($curl, CURLOPT_PROXYPORT, $proxyPort);
		curl_setopt($curl, CURLOPT_PROXYUSERPWD, "$proxyUsername:$proxyPassword");

                // Execute and get response
                $response = curl_exec($curl);
                // Error handling
                if (curl_errno($curl)) {
                    $error_msg = curl_error($curl);
                    curl_close($curl);
                    return ['status' => false, 'error' => $error_msg];
                }

                curl_close($curl);

                // Return decoded response
                return json_decode($response, true);
            }

     



}
 //Meeting function end here
