<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Updatedata extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        isUserLoggedIn();
        $this->load->model('CustomMdl');
        $this->SimhastFundagencyId = 223;
        $this->userId =  $this->session->userdata('cv_user_id');
        $this->user_agency_Id = $this->session->userdata('cv_agency_id');
    }


    public function updatedonarAgencyTableStatus()
    {
        echo "<pre>";
       
         $this->db->where('status',  1);
         $this->db->update('tbl_project_donar_agency_mapping', array('status'=>0));
        $projectDataSql = " SELECT * FROM tbl_project ";
        $projectData = $this->CommonMdl->rawQueryObj($projectDataSql);
        
        foreach($projectData as $projectVal){
           if(!empty($projectVal->budget_type)){
              
                $budgetTypesArray = explode(',', $projectVal->budget_type);
                 foreach($budgetTypesArray as  $budgetTypeData){

                        $this->db->where('project_id',  $projectVal->project_id);
                        $this->db->where('agency_id',  $budgetTypeData);
                        $this->db->update('tbl_project_donar_agency_mapping', array('status'=>1));
                            
                 }

           }
            

        }

       
    }



    public function UpdateAgreementAmountAndFinanceProgress()
{
    $projectDataSql = " SELECT * FROM tbl_project ";
    $projectData = $this->CommonMdl->rawQueryObj($projectDataSql);
    
    foreach($projectData as $projectVal){
        
        // 1. Agreement Amount nikalen aur float me cast karein
        $agreementAmount = isset($projectVal->agreement_amount) ? (float)$projectVal->agreement_amount : 0.0;
        
        // =================================================================
        // CONDITION: Agar agreement amount 0 se bada hai, toh hi aage badhein
        // =================================================================
        if (!empty($projectVal->agreement_amount) && $agreementAmount > 0) {            
            $gstPercent = 18; 
            $gstAmount = ($agreementAmount * $gstPercent) / 100;
            $totalAmount = $gstAmount + $agreementAmount;

            // Dono checking variables nikalen
            $projectId = $projectVal->project_id;
            $distributionTypeId = 2;

            // Database mein pehle se record check karein
            $this->db->where('project_id', $projectId);
            $this->db->where('finance_distribution_type_id', $distributionTypeId);
            $existingRecord = $this->db->get('tbl_project_finance_distribution')->row();

            // Common array variables ko sanitize kar ke ready karein
            $InsertData = array(
                'project_id'                   => $projectId,
                'finance_distribution_type_id' => $distributionTypeId,
                'amount'                       => (float)$agreementAmount,
                'gst_percent'                  => (float)$gstPercent,
                'gst_amount'                   => (float)$gstAmount,
                'total_amount'                 => (float)$totalAmount,
                'expense_total_amount'         => (float)($projectVal->fund_disbursed ?? 0),
                'expense_percentage'           => (float)($projectVal->financial_progress ?? 0),
                'status'                       => 1,
                'updated_by'                   => 1,
                'updated_date'                 => date('Y-m-d H:i:s'),
                'expense_updated_by'           => 1,
                'expense_updated_date'         => date('Y-m-d H:i:s')
            );

            $financeDistributionId = 0;

            if (!empty($existingRecord)) {
                // ---- UPDATE LOGIC ----
                $financeDistributionId = $existingRecord->id;
                $this->db->where('id', $financeDistributionId);
                $this->db->update('tbl_project_finance_distribution', $InsertData);
            } else {
                // ---- INSERT LOGIC ----                    
                $InsertData['created_by']   = 1;
                $InsertData['created_date'] = date('Y-m-d H:i:s');
                
                $this->db->insert('tbl_project_finance_distribution', $InsertData);
                $financeDistributionId = $this->db->insert_id();
            }

            // 3. HISTORY TABLE ENTRY LOGIC (Agar ID mil gayi hai toh)
            if ($financeDistributionId > 0) {
                // Note: Agar aapki table structure me update_by_crone column hai 
                // toh use rakhein, warna ise hata sakte hain error se bachne ke liye.
                $InsertHistory = array(
                    'finance_distribution_id'      => $financeDistributionId,
                    'project_id'                   => $projectId,
                    'finance_distribution_type_id' => $distributionTypeId,
                    'total_amount'                 => (float)$totalAmount,
                    'expense_amount'               => (float)($projectVal->fund_disbursed ?? 0),
                    'expense_percentage'           => (float)($projectVal->financial_progress ?? 0),
                    'created_by'                   => 1,
                    'created_date'                 => date('Y-m-d H:i:s')
                );

                // History table me insert karein
                $this->db->insert('tbl_project_finance_history', $InsertHistory);
            }
            
        } // IF condition yahan khatam hoti hai
        
    } // Foreach loop yahan khatam hota hai
}


   

}
