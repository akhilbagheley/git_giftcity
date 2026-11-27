<?php

defined('BASEPATH') or exit('No direct script access allowed');

class UserDesignation extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }

        isUserLoggedIn();

        $this->load->model('CustomMdl');
    }

    /**
     * User Designation Listing + Add/Edit Form
     */
    public function index($editId = 0)
    {
        // Fetch designation list
        $data['designations'] = $this->CommonMdl->getResult(
            'tbl_user_designation',
            '*',
            array(
                'is_deleted' => 0
            ),
            array(
                'col_name' => 'gift_level',
                'order' => 'desc'
            )
        );

        // Edit Mode
        if ($editId != 0) {

            $data['edit'] = $this->CommonMdl->getRow(
                'tbl_user_designation',
                '*',
                array(
                    'id' => $editId,
                    'is_deleted' => 0
                )
            );

            if (empty($data['edit'])) {
                redirect('PortalMaster/UserDesignation');
            }
        }

        $this->load->view(
            'portal-master/user-designation/index',
            $data
        );
    }


    /**
     * Insert / Update User Designation
     */
    public function insertAndUpdate()
    {
        $message = '';

        $designation_name = trim($this->input->post('designation_name'));
        $gift_level       = trim($this->input->post('gift_level'));
        $status            = $this->input->post('status');

        /*
        |--------------------------------------------------------------------------
        | Basic Validation
        |--------------------------------------------------------------------------
        */

        if ($designation_name == '' || $gift_level == '') {

            $this->session->set_flashdata(
                'message',
                'Please enter designation name and GIFT level.'
            );

            $this->session->set_flashdata('is_error', 1);

            redirect('PortalMaster/UserDesignation');
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        if (
            isset($_POST['edit_id']) &&
            !empty($_POST['edit_id'])
        ) {

            $edit_id = $this->input->post('edit_id');


            /*
            |--------------------------------------------------------------------------
            | Duplicate Designation Name Check
            |--------------------------------------------------------------------------
            */

            $existingDesignation = $this->CommonMdl->getRow(
                'tbl_user_designation',
                '*',
                array(
                    'designation_name' => $designation_name,
                    'is_deleted' => 0,
                    'id !=' => $edit_id
                )
            );


            /*
            |--------------------------------------------------------------------------
            | Duplicate GIFT Level Check
            |--------------------------------------------------------------------------
            */

            $existingGiftLevel = $this->CommonMdl->getRow(
                'tbl_user_designation',
                '*',
                array(
                    'gift_level' => $gift_level,
                    'is_deleted' => 0,
                    'id !=' => $edit_id
                )
            );


            if (!empty($existingDesignation)) {

                $message = 'Designation name already exists.';

                $this->session->set_flashdata(
                    'designation_name',
                    $designation_name
                );

                $this->session->set_flashdata(
                    'gift_level',
                    $gift_level
                );

                $this->session->set_flashdata('is_error', 1);

            } elseif (!empty($existingGiftLevel)) {

                $message = 'GIFT Level already exists.';

                $this->session->set_flashdata(
                    'designation_name',
                    $designation_name
                );

                $this->session->set_flashdata(
                    'gift_level',
                    $gift_level
                );

                $this->session->set_flashdata('is_error', 1);

            } else {

                /*
                |--------------------------------------------------------------------------
                | Update Data
                |--------------------------------------------------------------------------
                */

                $data = array(
                    'designation_name' => $designation_name,
                    'gift_level'       => $gift_level,
                    'status'           => $status,
                    'updated_date'     => date('Y-m-d H:i:s'),
                    'updated_by'       => $this->session->userdata('cv_user_id')
                );

                $this->CommonMdl->updateData(
                    $data,
                    array(
                        'id' => $edit_id
                    ),
                    'tbl_user_designation'
                );

                $message = 'User Designation updated successfully.';

                $this->session->set_flashdata(
                    'is_error',
                    0
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | INSERT
        |--------------------------------------------------------------------------
        */

        else {

            /*
            |--------------------------------------------------------------------------
            | Duplicate Designation Check
            |--------------------------------------------------------------------------
            */

            $existingDesignation = $this->CommonMdl->getRow(
                'tbl_user_designation',
                '*',
                array(
                    'designation_name' => $designation_name,
                    'is_deleted' => 0
                )
            );


            /*
            |--------------------------------------------------------------------------
            | Duplicate GIFT Level Check
            |--------------------------------------------------------------------------
            */

            $existingGiftLevel = $this->CommonMdl->getRow(
                'tbl_user_designation',
                '*',
                array(
                    'gift_level' => $gift_level,
                    'is_deleted' => 0
                )
            );


            if (!empty($existingDesignation)) {

                $message = 'Designation name already exists.';

                $this->session->set_flashdata(
                    'designation_name',
                    $designation_name
                );

                $this->session->set_flashdata(
                    'gift_level',
                    $gift_level
                );

                $this->session->set_flashdata(
                    'is_error',
                    1
                );

            } elseif (!empty($existingGiftLevel)) {

                $message = 'GIFT Level already exists.';

                $this->session->set_flashdata(
                    'designation_name',
                    $designation_name
                );

                $this->session->set_flashdata(
                    'gift_level',
                    $gift_level
                );

                $this->session->set_flashdata(
                    'is_error',
                    1
                );

            } else {

                /*
                |--------------------------------------------------------------------------
                | Insert Data
                |--------------------------------------------------------------------------
                */

                $data = array(
                    'designation_name' => $designation_name,
                    'gift_level'       => $gift_level,
                    'status'           => $status,
                    'is_deleted'       => 0,
                    'created_by'       => $this->session->userdata('cv_user_id'),
                    'created_date'     => date('Y-m-d H:i:s')
                );

                $this->CommonMdl->insertRow(
                    $data,
                    'tbl_user_designation'
                );

                $message = 'User Designation added successfully.';

                $this->session->set_flashdata(
                    'is_error',
                    0
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Message + Redirect
        |--------------------------------------------------------------------------
        */

        $this->session->set_flashdata(
            'message',
            $message
        );

        redirect('PortalMaster/UserDesignation');
    }
}