<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require(APPPATH.'/libraries/REST_Controller.php');


class UserProfile extends REST_Controller {
	
	private $__queryStatus = FALSE;
	
	
	
	public function __construct(){
		parent::__construct();
		 $this->load->library('form_validation');
		//$this->load->model(array('api/LoginModal'));
	}//end constructor

	public function index(){		
		show_404();
	}//end index function



	public function user_info_post(){
        $resp=array('status'=>0,'message'=>'Something went wrong please try again','result'=>(object) array());
		 // echo "user_login reached"; die;
		   //  print_data($_POST);
			$userId = $this->input->post('userId');
		
			$data = array();
			$this->form_validation->set_rules('userId', 'User ID', 'trim|required');
			$this->form_validation->set_error_delimiters('','');
			if($this->form_validation->run() == FALSE){
			 foreach($_POST as $key => $val){
			  $data['message'][$key] = form_error($key);
			}
			 $resp=array('status'=>0,'message'=>'Invalid Login Details','result'=>(object)$data);

		  } else{

			$accessMenu = $this->CommonMdl->getRow('tbl_user_privilege','*',array('user_id'=>$userId));

            $whereCondi = ' AND p.project_id IN ( SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1) ';

             $sql = "SELECT tbl_agency.agency_id,tbl_agency.agency_name,p.project_id,p.national_priority,p.cm_ghoshna,p.tender_published,p.loi_date,p.is_critical_project,tbl_agency.agency_role_id,p.project_budget_cost,p.budget_type,p.committee_approval,p.mantri_approval,p.dpr_status,p.dpr_amount,p.land_acquisition_req,p.land_acquisition_status,p.land_type,p.land_area,p.land_acquisition_amount,p.land_compensation_amount,p.technical_sanction,p.administrative_sanction,p.vender_onboard,p.loi_issued,p.agreement_signed,p.agreement_amount,p.work_order_issued,p.implementation_start,p.administrative_sanction_amount,p.technical_sanction_amount,p.cs_sanctioned_amount,p.mantri_sanctioned_amount,p.division_committee_approval,p.division_committee_sanctioned_amount,p.division_committee_approval_date,p.project_status,p.pro_group_type,p.project_category_id,p.project_approval_status,p.project_department_id,p.executing_agency_id,p.sfc_efc_psc_approvals,p.proposed_tentative_cost,p.sfc_efc_psc_sanctioned_amount,p.technical_evaluation,p.financial_evaluation,p.financial_sanction FROM `tbl_agency`
        LEFT JOIN tbl_project p ON p.project_department_id = tbl_agency.agency_id
        WHERE tbl_agency.agency_status=1 AND p.project_status=1 $whereCondi";
        // print_data($sql);
       
        $deptProArr = $this->CommonMdl->rawQueryObj($sql);
       




            

            //===================Dashboard Menu =======================================

             $userLoginId = encrypt($userId); // Make sure 'decrypt' is defined elsewhere

          
           $data['user_details'] = $this->CommonMdl->getRow('tbl_user','*',array('user_id'=>$userId));

           	$data['agencies'] =  $this->CommonMdl->getResult('tbl_agency');

            $user_projects=array();
			$user_projectsdata = $this->CommonMdl->getResult('tbl_user_project', '*', array('user_id' => $userId));

            foreach ($user_projectsdata as $key => $value) {
					$user_projects[$key] = $value->project_id;
				}
            $data['user_projects'] = array_unique($user_projects);

            $data['app_version'] = $this->CommonMdl->getRow('tbl_app_release_versions','*',array('is_active'=>1));





             $resp=array('status'=>1,'message'=>'Success','result'=>(object)$data);
			
		 }
		$this->response($resp, 200);	
	}

    

	

}//end class User