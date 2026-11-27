<?php
defined('BASEPATH') or exit('No direct script access allowed');

class RedirectByApp extends MY_Controller
{
    public function __construct()
    {
        parent::__construct(); // Corrected method case
        $this->load->model('CustomMdl');
        $this->load->model('CommonMdl');
    }

    public function SessionSetByAPP($username)
    {
        if (!empty($username)) {
            $userName = decrypt($username); // Make sure 'decrypt' is defined elsewhere

            if (!empty($userName)) {
                $userdata = $this->CommonMdl->getRow('tbl_user', '*', [
                    'user_name' => $userName,
                    'user_type' => 'cv',
                    'user_delete_status' => 'no'
                ]);

                if (!empty($userdata) && $userdata->user_status == 1) {
                    $userdataAgency = $this->CommonMdl->getRow('tbl_agency', '*', [
                        'agency_id' => $userdata->agency_id
                    ]);

                    $sessionData = [
                        'newcv_user_id'     => $userdata->user_id,
                        'cv_user_id'        => $userdata->user_id,
                        'cv_user_type'      => $userdata->user_type,
                        'cv_user_full_name' => $userdata->user_full_name,
                        'cv_user_name'      => $userdata->user_name,
                        'cv_user_mobile'    => $userdata->user_mobile,
                        'cv_user_email'     => $userdata->user_email,
                        'cv_user_designation' => $userdata->user_designation,
                        'cv_agency_id'      => $userdata->agency_id,
                        'cv_agency_role_id' => $userdataAgency->agency_role_id ?? null,
                        'cv_tts_role_id'    => $userdata->tts_role_id,
                        'LoginBy'           => 'MobileApp'
                    ];

                    $this->session->set_userdata($sessionData);

                    // Optionally log login time
                    $this->CommonMdl->updateData(
                        ['login_time' => date('Y-m-d H:i:s'), 'is_login' => 'yes'],
                        ['user_id' => $userdata->user_id],
                        'tbl_user'
                    );

                    echo json_encode(['status' => 1, 'message' => 'Redirect to Landing Page']);
                    return;
                }
            }
        }

        // If any condition fails, redirect to login page
        echo json_encode(['status' => 0, 'message' => 'Redirect to Login Page']);
    }


    public function CommomSessionSetByAPP($usernameAndUrl)
    {

      
        if (!empty($usernameAndUrl)) {
            $usernameAndUrl = decrypt($usernameAndUrl); // Make sure 'decrypt' is defined elsewhere
            $parts = explode('|', $usernameAndUrl);
         //   echo count($parts);die;
             if (count($parts) == 2) {
                $LoginuserId = $parts[0];
                $redirectUrl = $parts[1];
                   if (!empty($LoginuserId)) {
                            $userdata = $this->CommonMdl->getRow('tbl_user', '*', [
                                'user_id' => $LoginuserId,
                                'user_type' => 'cv',
                                'user_delete_status' => 'no'
                            ]);

                            if (!empty($userdata) && $userdata->user_status == 1) {
                                $userdataAgency = $this->CommonMdl->getRow('tbl_agency', '*', [
                                    'agency_id' => $userdata->agency_id
                                ]);

                                $sessionData = [
                                    'newcv_user_id'     => $userdata->user_id,
                                    'cv_user_id'        => $userdata->user_id,
                                    'cv_user_type'      => $userdata->user_type,
                                    'cv_user_full_name' => $userdata->user_full_name,
                                    'cv_user_name'      => $userdata->user_name,
                                    'cv_user_mobile'    => $userdata->user_mobile,
                                    'cv_user_email'     => $userdata->user_email,
                                    'cv_user_designation' => $userdata->user_designation,
                                    'cv_agency_id'      => $userdata->agency_id,
                                    'cv_agency_role_id' => $userdataAgency->agency_role_id ?? null,
                                    'cv_tts_role_id'    => $userdata->tts_role_id,
                                    'LoginBy'           => 'MobileApp'
                                ];

                                $this->session->set_userdata($sessionData);

                                // Optionally log login time
                                $this->CommonMdl->updateData(
                                    ['login_time' => date('Y-m-d H:i:s'), 'is_login' => 'yes'],
                                    ['user_id' => $userdata->user_id],
                                    'tbl_user'
                                );
                              
                            }
                        }

                // Redirect to the URL
                redirect($redirectUrl);
            } else {

               echo json_encode(['status' => 0, 'message' => 'Redirect to Login Page']);
                                return;

            }

           
           
        }

        // If any condition fails, redirect to login page
        echo json_encode(['status' => 0, 'message' => 'Redirect to Login Page']);
    }
}
