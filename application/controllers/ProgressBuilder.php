<?php

defined('BASEPATH') or exit('Not direct script access allowed');

class ProgressBuilder extends CI_Controller {

    public function __construct() {
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
        isUserLoggedIn();
    }

   public function index(){
		$data=array();
		$data['fundSourceList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>5),array('col_name'=>'agency_name','order'=>'asc'));
		$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		$data['categoryList'] = $this->CommonMdl->getResult('tbl_category',$clms='*',array('cat_status'=>1),array('col_name'=>'cat_name','order'=>'asc'));
		$data['usersProjectList'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		$this->load->view('ProgressBuilderView', $data);
   }	   
//    public function dashboardIndex(){
// 	$data=array();
// 	$data['fundSourceList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>5),array('col_name'=>'agency_name','order'=>'asc'));
// 	$data['departmentList'] = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
// 	$data['categoryList'] = $this->CommonMdl->getResult('tbl_category',$clms='*',array('cat_status'=>1),array('col_name'=>'cat_name','order'=>'asc'));
// 	$data['usersProjectList'] = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
// 	$this->load->view('ProgressBuilderNewView', $data);
// }	

	public function filter_prolist()
	{
		$projectArr=array();
		$html = '';
		$agency_id = trim($_POST['fund_source_id']);
		$dpt_id = trim($_POST['dpt_id']);
		if($dpt_id !=0){
			$projectArr = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
		}elseif($agency_id !=0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$agency_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
			
			if(!empty($departmentList)){ $i=0;
				foreach($departmentList as $dataVal){ 
					$dpt_id = $dataVal->agency_id;
					$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
					if (!empty($usersProjectList)){ 
						foreach ($usersProjectList as $proVal) {
							$projectArr[$i]['project_id'] = $proVal->project_id;
							$projectArr[$i]['project_title'] = $proVal->project_title;
							$i++;
						}
					}
				}
			}
		}else{
			$projectArr = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
		}
			

		if(!empty($projectArr)){
			$html = '<li class="procls active_orange" data-pro_id="0"><a href="javascript:void(0)">All Projects </a></li>';
			foreach($projectArr as $dataVal){
				$dataVal = (object)$dataVal;
				$html .= '<li class="procls" data-pro_id="'. $dataVal->project_id .'"><a href="javascript:void(0)">'. $dataVal->project_title .'</a></li>';
			}
		}else{
			$html = '<li>Project Not Found</li>';
		}
		
		/* if(!empty($usersProjectList)){
			$html = '<li class="procls active_orange" data-pro_id="0"><a href="javascript:void(0)">All Projects </a></li>';
			foreach($usersProjectList as $dataVal){
				$html .= '<li class="procls" data-pro_id="'. $dataVal->project_id .'"><a href="javascript:void(0)">'. $dataVal->project_title .'</a></li>';
			}
		}else{
			$html = '<li>Project Not Found</li>';
		} */
		$html .= '';
		echo $html;
	}
	
	public function filter_dpt_list()
	{
		$data = array();
		$html = '';
		$user_id = $this->session->userdata('cv_user_id');
		$agency_id = trim($_POST['fund_source_id']);
		if($agency_id !=0){
			/* $govAgencyUsersql = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id =tbl_project_donar_agency_mapping.project_id
				JOIN tbl_user_project on tbl_user_project.user_id =tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project_donar_agency_mapping.agency_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$agency_id AND tbl_user_project.user_id=$user_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$dptResList = $this->CustomMdl->rawQueryObject($dptQr); 
			*/
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$agency_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
			//echo $this->db->last_query(); die;
			
		}else{
			$departmentList = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		}
		
		if(!empty($departmentList)){
			$html = '<li class="dptcls active_orange" data-dpt_id="0"><a href="javascript:void(0)">All Departments </a></li>';
			foreach($departmentList as $dataVal){
				$html .= '<li class="dptcls" data-dpt_id="'. $dataVal->agency_id .'"><a href="javascript:void(0)">'. $dataVal->agency_name .'</a></li>';
			}
		}else{
			$html = '<li>Department Not Found</li>';
		}
		$html .= '';
		//echo $html;
		
		// for project option here--------
		$projectArr=array();
		if(!empty($departmentList)){ $i=0;
			foreach($departmentList as $dataVal){ 
				$dpt_id = $dataVal->agency_id;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
				if (!empty($usersProjectList)){ 
					foreach ($usersProjectList as $proVal) {
						$projectArr[$i]['project_id'] = $proVal->project_id;
						$projectArr[$i]['project_title'] = $proVal->project_title;
						$i++;
					}
				}
			}
		}
		$project_html = '';
		if(!empty($projectArr)){
			$project_html = '<li class="procls active_orange" data-pro_id="0"><a href="javascript:void(0)">All Projects </a></li>';
			foreach($projectArr as $dataVal){
				$dataVal = (object)$dataVal;
				$project_html .= '<li class="procls" data-pro_id="'. $dataVal->project_id .'"><a href="javascript:void(0)">'. $dataVal->project_title .'</a></li>';
			}
		}else{
			$project_html = '<li>Project Not Found</li>';
		}
		$project_html .= '';
		//echo $project_html;
		
		$data['html'] = $html;
		$data['project_html'] = $project_html;
		//print_data($data);
		echo json_encode($data);
	}
	
	public function work_div_graph(){
		$user_id = $this->session->userdata('cv_user_id');
		$fund_source_id = trim($_POST['fund_source_id']);
		$cat_id = trim($_POST['cat_id']);
		$dpt_id = trim($_POST['dpt_id']);
		//$pro_id = trim($_POST['pro_id']);
		$projectArr=array();
		//$fund_source_id = 0;  $dpt_id = 0;
		if($fund_source_id == 0 && $dpt_id == 0){
			$departmentList = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		}elseif($fund_source_id != 0 && $dpt_id != 0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
		}elseif($fund_source_id != 0 && $dpt_id == 0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
		}elseif($dpt_id != 0){
			$dptDetail = $this->CommonMdl->getRow('tbl_agency', '*', array('agency_id' => $dpt_id));
			if(!empty($dptDetail)){
				$departmentList = array();
				$departmentList[0]['agency_id'] = $dpt_id;
				$departmentList[0]['agency_name'] = $dptDetail->agency_name;
				$departmentList[0]['agency_role_id'] = $dptDetail->agency_role_id;
				$departmentList[0]['agency_status'] = $dptDetail->agency_status;
				$departmentList = (object)$departmentList;
			}
		}
		// for mutiple department case here--------
		$gragh_categories=[];
		$gragh_notstarted_pro=[];
		$gragh_inprogress_pro=[];
		$gragh_completed_pro=[];
		if(!empty($departmentList)){ $i=0;
			foreach($departmentList as $dataVal){ 
			$dataVal = (object)$dataVal;
				$dpt_id = $dataVal->agency_id;
				$dpt_name = $dataVal->agency_name;
				$total_notstarted_pro = 0;
				$total_inprogress_pro = 0;
				$total_completed_pro = 0;
				$pro_id = 0;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
				if (!empty($usersProjectList)){ 
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$projectRes = $this->projectPhysicalProgress($project_id);
						if(!empty($projectRes)){
							$actualProgress = $projectRes[0]['actualProgress'];
							if($actualProgress == 0){
								$total_notstarted_pro = $total_notstarted_pro+1;
							}
							if($actualProgress > 0 && $actualProgress < 100){
								$total_inprogress_pro = $total_inprogress_pro+1;
							}
							if($actualProgress >=100){
								$total_completed_pro = $total_completed_pro+1;
							}
						}
					}
				}
				$link_url = base_url('dashboard/dashboardreporting?dpt_id='.$dpt_id.'&pro_id='.$pro_id);
				array_push($gragh_categories, $dpt_name);
				array_push($gragh_notstarted_pro, array("y"=>$total_notstarted_pro,"url"=>$link_url));
				array_push($gragh_inprogress_pro, array("y"=>$total_inprogress_pro,"url"=>$link_url));
				array_push($gragh_completed_pro, array("y"=>$total_completed_pro,"url"=>$link_url));
			}
		}
		$data['dpt_progress_graph']['gragh_categories'] = $gragh_categories;
		$data['dpt_progress_graph']['gragh_notstarted_pro'] = $gragh_notstarted_pro;
		$data['dpt_progress_graph']['gragh_inprogress_pro'] = $gragh_inprogress_pro;
		$data['dpt_progress_graph']['gragh_completed_pro'] = $gragh_completed_pro;
		//print_data($data['dpt_progress_graph']);
		echo json_encode($data);
	}
	
	
	public function funds_div_graph(){
		$user_id = $this->session->userdata('cv_user_id');
		$fund_source_id = trim($_POST['fund_source_id']);
		$cat_id = trim($_POST['cat_id']);
		$dpt_id = trim($_POST['dpt_id']);
		$pro_id = trim($_POST['pro_id']);
		$projectArr=array();
		//$fund_source_id = 0;  $dpt_id = 0;
		if($fund_source_id == 0 && $dpt_id == 0 && $pro_id == 0){
			$departmentList = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		}elseif($fund_source_id != 0 && $dpt_id != 0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
		}elseif($fund_source_id != 0 && $dpt_id == 0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
		}elseif($dpt_id != 0 && $pro_id ==0){
			$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
			if (!empty($usersProjectList)){ $i=0;
                foreach ($usersProjectList as $proVal) {
					$projectArr[$i]['project_id'] = $proVal->project_id;
					$projectArr[$i]['project_title'] = $proVal->project_title;
					$i++;
                }
            }
		}elseif($pro_id != 0){
			$projectArr[0]['project_id'] = $pro_id;
			$projectArr[0]['project_title'] = '';
			$proDetail = $this->CommonMdl->getRow('tbl_project', 'project_id, project_title', array('project_id' => $pro_id));
			if(!empty($proDetail)){
				$projectArr[0]['project_title'] = $proDetail->project_title;
			}
		}
		// for mutiple department case here--------
		if(!empty($departmentList)){ $i=0;
			foreach($departmentList as $dataVal){ 
				$temp_dpt_id = $dataVal->agency_id;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $temp_dpt_id);
				if (!empty($usersProjectList)){ 
					foreach ($usersProjectList as $proVal) {
						$projectArr[$i]['project_id'] = $proVal->project_id;
						$projectArr[$i]['project_title'] = $proVal->project_title;
						$i++;
					}
				}
			}
		}
		
		if($dpt_id == 0 && $pro_id == 0){
			// echo 'nat';
			// print_data($departmentList);
			$gragh_categories=[];
			$gragh_fund_sanctioned=[];
			$gragh_fund_released=[];
			$gragh_fund_spent=[];
			if(!empty($departmentList)){ $i=0;
				foreach($departmentList as $dataVal){ 
					$dataVal = (object)$dataVal;
					$dpt_id = $dataVal->agency_id;
					$dpt_name = $dataVal->agency_name;
					$total_spent=0;
					$total_sanctionde=0;
					$total_released=0;
					$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
					if (!empty($usersProjectList)){ 
						foreach ($usersProjectList as $proVal) {
							$project_id = $proVal->project_id;
							 
							$project_title = $proVal->project_title;
							$activityQr = "SELECT  project_budget_cost FROM tbl_project WHERE project_id = $project_id";
							//echo $activityQr."<br>";
							$activityRes = $this->CustomMdl->rawQueryObject($activityQr);
							if(!empty($activityRes) && (@$activityRes[0]->project_budget_cost)){
								$total_sanctionde = $total_sanctionde+$activityRes[0]->project_budget_cost;
								//if($total_sanctionde>0){ $total_sanctionde = round(($total_sanctionde/100000), 2); } // fund Sanctioned
							}
					
							$sanctionQr = "SELECT SUM(donar_amount_donated) as donar_amount_donated FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
							$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
							if(!empty($sanctionRes) && (@$sanctionRes[0]->donar_amount_donated)){
								$total_released = $total_released + $sanctionRes[0]->donar_amount_donated;
								//if($total_released>0){ $total_released = ($total_released+round(($total_released/100000), 2)); }//fund released
							}
					
							$releasedQr = "SELECT SUM(release_amount) as total_release_amount, SUM(release_tds_amount) as total_release_tds_amount FROM tbl_project_invoice_donar_agency_payment_release where is_delete=0 AND project_id = $project_id";
							$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
							if(!empty($releasedRes)){
								$total_release_amount = $releasedRes[0]->total_release_amount;
								$total_release_tds_amount = $releasedRes[0]->total_release_tds_amount;
								//$total_spent = $total_release_amount+$total_release_tds_amount;
								$total_spent=$total_spent+$total_release_amount+$total_release_tds_amount;
								//if($total_spent>0){ $total_spent = ($total_spent+round(($total_spent/100000), 2)); } //fund spent
							}
						}//foreach
					}
					$link_url = base_url('dashboard/dashboardreporting?dpt_id='.$dpt_id.'&pro_id='.$pro_id);
					if($total_spent>0){ $total_spent = round(($total_spent/100000), 2); }
					if($total_sanctionde>0){ $total_sanctionde = round(($total_sanctionde/100000), 2); }
					if($total_released>0){ $total_released = round(($total_released/100000), 2); }
					array_push($gragh_categories, $dpt_name);
					array_push($gragh_fund_sanctioned, array("y"=>$total_sanctionde,"url"=>$link_url));
					array_push($gragh_fund_spent, array("y"=>$total_spent,"url"=>$link_url));
					array_push($gragh_fund_released, array("y"=>$total_released,"url"=>$link_url));
				}
			}
			$data['pro_fund_graph']['gragh_categories'] = $gragh_categories;
			$data['pro_fund_graph']['gragh_fund_sanctioned'] = $gragh_fund_sanctioned;
			$data['pro_fund_graph']['gragh_fund_spent'] = $gragh_fund_spent;
			$data['pro_fund_graph']['gragh_fund_released'] = $gragh_fund_released;
			//print_data($data['dpt_progress_graph']);
			echo json_encode($data); exit;
			
		}else{
			// echo 'anu';
			// print_data($departmentList);
			$gragh_categories=[];
			$gragh_fund_sanctioned=[];
			$gragh_fund_released=[];
			$gragh_fund_spent=[];
			if(!empty($projectArr)){
				for($i=0; count($projectArr)>$i; $i++){
					$total_spent=0;
					$total_sanctionde=0;
					$total_released=0;
					$project_id = $projectArr[$i]['project_id'];
					$project_title = $projectArr[$i]['project_title'];
					
					$activityQr = "SELECT  project_budget_cost FROM tbl_project WHERE project_id = $project_id";
					$activityRes = $this->CustomMdl->rawQueryObject($activityQr);
					if(!empty($activityRes) && (@$activityRes[0]->project_budget_cost)){
						$total_sanctionde = $activityRes[0]->project_budget_cost;
						if($total_sanctionde>0){ $total_sanctionde = round(($total_sanctionde/100000), 2); } // fund Sanctioned
					}
					
					$sanctionQr = "SELECT SUM(donar_amount_donated) as donar_amount_donated FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
					$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
					if(!empty($sanctionRes) && (@$sanctionRes[0]->donar_amount_donated)){
						$total_released = $sanctionRes[0]->donar_amount_donated;
						if($total_released>0){ $total_released = round(($total_released/100000), 2); }//fund released
					}
					
					$releasedQr = "SELECT SUM(release_amount) as total_release_amount, SUM(release_tds_amount) as total_release_tds_amount FROM tbl_project_invoice_donar_agency_payment_release where is_delete=0 AND project_id = $project_id";
					$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
					if(!empty($releasedRes)){
						$total_release_amount = $releasedRes[0]->total_release_amount;
						$total_release_tds_amount = $releasedRes[0]->total_release_tds_amount;
						$total_spent = $total_release_amount+$total_release_tds_amount;
						if($total_spent>0){ $total_spent = round(($total_spent/100000), 2); } //fund spent
					}
					$link_url = base_url('dashboard/dashboardreporting?dpt_id='.$dpt_id.'&pro_id='.$pro_id);
					array_push($gragh_categories, $project_title);
					array_push($gragh_fund_sanctioned, array("y"=>$total_sanctionde,"url"=>$link_url));
					array_push($gragh_fund_spent, array("y"=>$total_spent,"url"=>$link_url));
					array_push($gragh_fund_released, array("y"=>$total_released,"url"=>$link_url));
					
				}
			}
				
			$data['pro_fund_graph']['gragh_categories'] = $gragh_categories;
			$data['pro_fund_graph']['gragh_fund_sanctioned'] = $gragh_fund_sanctioned;
			$data['pro_fund_graph']['gragh_fund_spent'] = $gragh_fund_spent;
			$data['pro_fund_graph']['gragh_fund_released'] = $gragh_fund_released;
		}
		//print_data($data);
		echo json_encode($data);
	}
	// public function funds_div_graph(){
	// 	$user_id = $this->session->userdata('cv_user_id');
	// 	$fund_source_id = trim($_POST['fund_source_id']);
	// 	$cat_id = trim($_POST['cat_id']);
	// 	$dpt_id = trim($_POST['dpt_id']);
	// 	$pro_id = trim($_POST['pro_id']);
	// 	$projectArr=array();
	// 	//$fund_source_id = 0;  $dpt_id = 0;
	// 	if($fund_source_id == 0 && $dpt_id == 0 && $pro_id == 0){
	// 		$departmentList = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
	// 	}elseif($fund_source_id != 0 && $dpt_id != 0){
	// 		$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
	// 			FROM `tbl_project_donar_agency_mapping`
	// 			JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
	// 			JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
	// 			WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
	// 		$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
	// 	}elseif($fund_source_id != 0 && $dpt_id == 0){
	// 		$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
	// 			FROM `tbl_project_donar_agency_mapping`
	// 			JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
	// 			JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
	// 			WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
	// 		$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
	// 	}elseif($dpt_id != 0 && $pro_id ==0){
	// 		$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
	// 		if (!empty($usersProjectList)){ $i=0;
    //             foreach ($usersProjectList as $proVal) {
	// 				$projectArr[$i]['project_id'] = $proVal->project_id;
	// 				$projectArr[$i]['project_title'] = $proVal->project_title;
	// 				$i++;
    //             }
    //         }
	// 	}elseif($pro_id != 0){
	// 		$projectArr[0]['project_id'] = $pro_id;
	// 		$projectArr[0]['project_title'] = '';
	// 		$proDetail = $this->CommonMdl->getRow('tbl_project', 'project_id, project_title', array('project_id' => $pro_id));
	// 		if(!empty($proDetail)){
	// 			$projectArr[0]['project_title'] = $proDetail->project_title;
	// 		}
	// 	}
	// 	// for mutiple department case here--------
	// 	if(!empty($departmentList)){ $i=0;
	// 		foreach($departmentList as $dataVal){ 
	// 			$temp_dpt_id = $dataVal->agency_id;
	// 			$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $temp_dpt_id);
	// 			if (!empty($usersProjectList)){ 
	// 				foreach ($usersProjectList as $proVal) {
	// 					$projectArr[$i]['project_id'] = $proVal->project_id;
	// 					$projectArr[$i]['project_title'] = $proVal->project_title;
	// 					$i++;
	// 				}
	// 			}
	// 		}
	// 	}
		
	// 	if($dpt_id == 0 && $pro_id == 0){
	// 		// echo 'nat';
	// 		// print_data($departmentList);
	// 		$gragh_categories=[];
	// 		$gragh_fund_sanctioned=[];
	// 		$gragh_fund_released=[];
	// 		$gragh_fund_spent=[];
	// 		if(!empty($departmentList)){ $i=0;
	// 			foreach($departmentList as $dataVal){ 
	// 				$dataVal = (object)$dataVal;
	// 				$dpt_id = $dataVal->agency_id;
	// 				$dpt_name = $dataVal->agency_name;
	// 				$total_spent=0;
	// 				$total_sanctionde=0;
	// 				$total_released=0;
	// 				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
	// 				if (!empty($usersProjectList)){ 
	// 					foreach ($usersProjectList as $proVal) {
	// 						$project_id = $proVal->project_id;
	// 						$project_title = $proVal->project_title;
	// 						$activityQr = "SELECT SUM(expenditure_incurred) as total_spent FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
	// 						$activityRes = $this->CustomMdl->rawQueryObject($activityQr);
	// 						if(!empty($activityRes) && (@$activityRes[0]->total_spent)){
	// 							$total_spent = $total_spent+$activityRes[0]->total_spent;
								
	// 						}
							
	// 						$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
	// 						$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
	// 						if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
	// 							$total_sanctionde = $total_sanctionde+$sanctionRes[0]->total_sanctionde;
								
	// 						}
							
	// 						$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
	// 						$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
	// 						if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
	// 							$total_released = $total_released+$releasedRes[0]->total_released;
								
	// 						}
	// 					}
	// 				}
	// 				$link_url = base_url('dashboard/dashboardreporting?dpt_id='.$dpt_id.'&pro_id='.$pro_id);
	// 				if($total_spent>0){ $total_spent = round(($total_spent/100000), 2); }
	// 				if($total_sanctionde>0){ $total_sanctionde = round(($total_sanctionde/100000), 2); }
	// 				if($total_released>0){ $total_released = round(($total_released/100000), 2); }
	// 				array_push($gragh_categories, $dpt_name);
	// 				array_push($gragh_fund_sanctioned, array("y"=>$total_sanctionde,"url"=>$link_url));
	// 				array_push($gragh_fund_spent, array("y"=>$total_spent,"url"=>$link_url));
	// 				array_push($gragh_fund_released, array("y"=>$total_released,"url"=>$link_url));
	// 			}
	// 		}
	// 		$data['pro_fund_graph']['gragh_categories'] = $gragh_categories;
	// 		$data['pro_fund_graph']['gragh_fund_sanctioned'] = $gragh_fund_sanctioned;
	// 		$data['pro_fund_graph']['gragh_fund_spent'] = $gragh_fund_spent;
	// 		$data['pro_fund_graph']['gragh_fund_released'] = $gragh_fund_released;
	// 		//print_data($data['dpt_progress_graph']);
	// 		echo json_encode($data); exit;
			
	// 	}else{
	// 		// echo 'anu';
	// 		// print_data($departmentList);
	// 		$gragh_categories=[];
	// 		$gragh_fund_sanctioned=[];
	// 		$gragh_fund_released=[];
	// 		$gragh_fund_spent=[];
	// 		if(!empty($projectArr)){
	// 			for($i=0; count($projectArr)>$i; $i++){
	// 				$total_spent=0;
	// 				$total_sanctionde=0;
	// 				$total_released=0;
	// 				$project_id = $projectArr[$i]['project_id'];
	// 				$project_title = $projectArr[$i]['project_title'];
					
	// 				$activityQr = "SELECT SUM(expenditure_incurred) as total_spent FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id";
	// 				$activityRes = $this->CustomMdl->rawQueryObject($activityQr);
	// 				if(!empty($activityRes) && (@$activityRes[0]->total_spent)){
	// 					$total_spent = $activityRes[0]->total_spent;
	// 					if($total_spent>0){ $total_spent = round(($total_spent/100000), 2); }
	// 				}
					
	// 				$sanctionQr = "SELECT SUM(donar_amount_donated) as total_sanctionde FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id";
	// 				$sanctionRes = $this->CustomMdl->rawQueryObject($sanctionQr);
	// 				if(!empty($sanctionRes) && (@$sanctionRes[0]->total_sanctionde)){
	// 					$total_sanctionde = $sanctionRes[0]->total_sanctionde;
	// 					if($total_sanctionde>0){ $total_sanctionde = round(($total_sanctionde/100000), 2); }
	// 				}
					
	// 				$releasedQr = "SELECT SUM(release_amount) as total_released FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id";
	// 				$releasedRes = $this->CustomMdl->rawQueryObject($releasedQr);
	// 				if(!empty($releasedRes) && (@$releasedRes[0]->total_released)){
	// 					$total_released = $releasedRes[0]->total_released;
	// 					if($total_released>0){ $total_released = round(($total_released/100000), 2); }
	// 				}
	// 				$link_url = base_url('dashboard/dashboardreporting?dpt_id='.$dpt_id.'&pro_id='.$pro_id);
	// 				array_push($gragh_categories, $project_title);
	// 				array_push($gragh_fund_sanctioned, array("y"=>$total_sanctionde,"url"=>$link_url));
	// 				array_push($gragh_fund_spent, array("y"=>$total_spent,"url"=>$link_url));
	// 				array_push($gragh_fund_released, array("y"=>$total_released,"url"=>$link_url));
					
	// 			}
	// 		}
				
	// 		$data['pro_fund_graph']['gragh_categories'] = $gragh_categories;
	// 		$data['pro_fund_graph']['gragh_fund_sanctioned'] = $gragh_fund_sanctioned;
	// 		$data['pro_fund_graph']['gragh_fund_spent'] = $gragh_fund_spent;
	// 		$data['pro_fund_graph']['gragh_fund_released'] = $gragh_fund_released;
	// 	}
	// 	//print_data($data);
	// 	echo json_encode($data);
	// }
			
	public function work_status_div_graph(){
		$user_id = $this->session->userdata('cv_user_id');
		$fund_source_id = trim($_POST['fund_source_id']);
		$cat_id = trim($_POST['cat_id']);
		$dpt_id = trim($_POST['dpt_id']);
		//$pro_id = trim($_POST['pro_id']);
		$projectArr=array();
		//$fund_source_id = 0;  $dpt_id = 0;
		if($fund_source_id == 0 && $dpt_id == 0){
			$departmentList = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		}elseif($fund_source_id != 0 && $dpt_id != 0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
		}elseif($fund_source_id != 0 && $dpt_id == 0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
		}elseif($dpt_id != 0){
			$dptDetail = $this->CommonMdl->getRow('tbl_agency', '*', array('agency_id' => $dpt_id));
			if(!empty($dptDetail)){
				$departmentList = array();
				$departmentList[0]['agency_id'] = $dpt_id;
				$departmentList[0]['agency_name'] = $dptDetail->agency_name;
				$departmentList[0]['agency_role_id'] = $dptDetail->agency_role_id;
				$departmentList[0]['agency_status'] = $dptDetail->agency_status;
				$departmentList = (object)$departmentList;
			}
		}
		// for mutiple department case here--------
		$gragh_categories=[];
		$gragh_per0=[];
		$gragh_per1_25=[];
		$gragh_per26_50=[];
		$gragh_per51_75=[];
		$gragh_per76_99=[];
		$gragh_per100=[];
		if(!empty($departmentList)){ $i=0;
			foreach($departmentList as $dataVal){ 
			$dataVal = (object)$dataVal;
				$dpt_id = $dataVal->agency_id;
				$dpt_name = $dataVal->agency_name;
				$per0 = 0;
				$per1_25 = 0;
				$per26_50 = 0;
				$per51_75 = 0;
				$per76_99 = 0;
				$per100 = 0;
				$pro_id = 0;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
				if (!empty($usersProjectList)){ 
					foreach ($usersProjectList as $proVal) {
						$project_id = $proVal->project_id;
						$project_title = $proVal->project_title;
						$projectRes = $this->projectPhysicalProgress($project_id);
						if(!empty($projectRes)){
							$actualProgress = $projectRes[0]['actualProgress'];
							if($actualProgress == 0){
								$per0 = $per0+1;
							}
							if($actualProgress > 0 && $actualProgress < 26){
								$per1_25 = $per1_25+1;
							}
							if($actualProgress > 25 && $actualProgress < 51){
								$per26_50 = $per26_50+1;
							}
							if($actualProgress > 50 && $actualProgress < 76){
								$per51_75 = $per51_75+1;
							}
							if($actualProgress > 75 && $actualProgress < 100){
								$per76_99 = $per76_99+1;
							}
							if($actualProgress >= 100){
								$per100 = $per100+1;
							}
						}
					}
				}
				$link_url = base_url('dashboard/dashboardreporting?dpt_id='.$dpt_id.'&pro_id='.$pro_id);
				array_push($gragh_categories, $dpt_name);
				array_push($gragh_per0, array("y"=>$per0,"url"=>$link_url));
				array_push($gragh_per1_25, array("y"=>$per1_25,"url"=>$link_url));
				array_push($gragh_per26_50, array("y"=>$per26_50,"url"=>$link_url));
				array_push($gragh_per51_75, array("y"=>$per51_75,"url"=>$link_url));
				array_push($gragh_per76_99, array("y"=>$per76_99,"url"=>$link_url));
				array_push($gragh_per100, array("y"=>$per100,"url"=>$link_url));
				
			}
		}
		$data['dpt_progress_graph']['gragh_categories'] = $gragh_categories;
		$data['dpt_progress_graph']['gragh_per0'] = $gragh_per0;
		$data['dpt_progress_graph']['gragh_per1_25'] = $gragh_per1_25;
		$data['dpt_progress_graph']['gragh_per26_50'] = $gragh_per26_50;
		$data['dpt_progress_graph']['gragh_per51_75'] = $gragh_per51_75;
		$data['dpt_progress_graph']['gragh_per76_99'] = $gragh_per76_99;
		$data['dpt_progress_graph']['gragh_per100'] = $gragh_per100;
		//print_data($data['dpt_progress_graph']);
		echo json_encode($data);
	}
		
	
	public function activity_div_graph(){
		$user_id = $this->session->userdata('cv_user_id');
		$fund_source_id = trim($_POST['fund_source_id']);
		$cat_id = trim($_POST['cat_id']);
		$dpt_id = trim($_POST['dpt_id']);
		$pro_id = trim($_POST['pro_id']);
		$projectArr=array();
		//$fund_source_id = 0;  $dpt_id = 0;
		if($fund_source_id == 0 && $dpt_id == 0 && $pro_id == 0){
			$departmentList = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		}elseif($fund_source_id != 0 && $dpt_id == 0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
		}elseif($dpt_id != 0 && $pro_id==0){
			$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
			if (!empty($usersProjectList)){ $i=0;
                foreach ($usersProjectList as $proVal) {
					$projectArr[$i]['project_id'] = $proVal->project_id;
					$projectArr[$i]['project_title'] = $proVal->project_title;
					$i++;
                }
            }
		}elseif($pro_id != 0){
			$projectArr[0]['project_id'] = $pro_id;
			$projectArr[0]['project_title'] = '';
			$proDetail = $this->CommonMdl->getRow('tbl_project', 'project_id, project_title', array('project_id' => $pro_id));
			if(!empty($proDetail)){
				$projectArr[0]['project_title'] = $proDetail->project_title;
			}
		}
		//print_data($projectArr);
		// for mutiple department case here--------
		if(!empty($departmentList)){ $i=0;
			foreach($departmentList as $dataVal){ 
				$temp_dpt_id = $dataVal->agency_id;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $temp_dpt_id);
				if (!empty($usersProjectList)){ 
					foreach ($usersProjectList as $proVal) {
						$projectArr[$i]['project_id'] = $proVal->project_id;
						$projectArr[$i]['project_title'] = $proVal->project_title;
						$i++;
					}
				}
			}
		}
		
		if($dpt_id == 0 && $pro_id == 0){
			$gragh_categories=[];
			$gragh_notstartActivity=[];
			$gragh_ontimeActivity=[];
			$gragh_completedActivity=[];
			$gragh_delayedActivity=[];
			$notstartActivityTotal=0;
			$ontimeActivityTotal=0;
			$completedActivityTotal=0;
			$delayedActivityTotal=0;
			if(!empty($departmentList)){ $i=0;
				foreach($departmentList as $dataVal){ 
					$dataVal = (object)$dataVal;
					$dpt_id = $dataVal->agency_id;
					$dpt_name = $dataVal->agency_name;
					$pro_id=0;
					$link_url=0;
					
					$totalActivity=0;
					$notstartActivity=0;
					$ontimeActivity=0;
					$completedActivity=0;
					$delayedActivity=0;
					
					$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
					if (!empty($usersProjectList)){ 
						foreach ($usersProjectList as $proVal) {
							$project_id = $proVal->project_id;
							$project_title = $proVal->project_title;
							$activity_list = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id");
							if(!empty($activity_list)){
								foreach ($activity_list as $actVal) {
									$activityRes = json_decode(activitySnapshot($actVal));
									if(!empty($activityRes)){
										$totalActivity = $totalActivity+1;
										if($activityRes->status == 'notstart'){
											$notstartActivity = $notstartActivity+1;
											$notstartActivityTotal = $notstartActivityTotal+1;
										}
										if($activityRes->status == 'ontime'){
											$ontimeActivity = $ontimeActivity+1;
											$ontimeActivityTotal = $ontimeActivityTotal+1;
										}
										if($activityRes->status == 'completed'){
											$completedActivity = $completedActivity+1;
											$completedActivityTotal = $completedActivityTotal+1;
										}
										if($activityRes->status == 'delayed'){
											$delayedActivity = $delayedActivity+1;
											$delayedActivityTotal = $delayedActivityTotal+1;
										}
									}
								}
							}
							
						}
					}
					
					$link_url = base_url('dashboard/dashboardreporting?dpt_id='.$dpt_id.'&pro_id='.$pro_id);
					array_push($gragh_categories, $dpt_name);
					array_push($gragh_notstartActivity, array("y"=>$notstartActivity,"url"=>$link_url));
					array_push($gragh_ontimeActivity, array("y"=>$ontimeActivity,"url"=>$link_url));
					array_push($gragh_completedActivity, array("y"=>$completedActivity,"url"=>$link_url));
					array_push($gragh_delayedActivity, array("y"=>$delayedActivity,"url"=>$link_url));
				}
			}
			
			$data['pro_activity_graph']['gragh_categories'] = $gragh_categories;
			$data['pro_activity_graph']['gragh_notstartActivity'] = $gragh_notstartActivity;
			$data['pro_activity_graph']['gragh_ontimeActivity'] = $gragh_ontimeActivity;
			$data['pro_activity_graph']['gragh_completedActivity'] = $gragh_completedActivity;
			$data['pro_activity_graph']['gragh_delayedActivity'] = $gragh_delayedActivity;
			$data['pro_activity_graph']['notstartActivityTotal'] = $notstartActivityTotal;
			$data['pro_activity_graph']['ontimeActivityTotal'] = $ontimeActivityTotal;
			$data['pro_activity_graph']['completedActivityTotal'] = $completedActivityTotal;
			$data['pro_activity_graph']['delayedActivityTotal'] = $delayedActivityTotal;
			//print_data($data['dpt_progress_graph']);
			echo json_encode($data); exit;	
			
		}else{
			$gragh_categories=[];
			$gragh_notstartActivity=[];
			$gragh_ontimeActivity=[];
			$gragh_completedActivity=[];
			$gragh_delayedActivity=[];
			$notstartActivityTotal=0;
			$ontimeActivityTotal=0;
			$completedActivityTotal=0;
			$delayedActivityTotal=0;
			if(!empty($projectArr)){
				for($i=0; count($projectArr)>$i; $i++){
					$totalActivity=0;
					$notstartActivity=0;
					$ontimeActivity=0;
					$completedActivity=0;
					$delayedActivity=0;
					
					$project_id = $projectArr[$i]['project_id'];
					$project_title = $projectArr[$i]['project_title'];
					$activity_list = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project_task_activity WHERE activity_delete_status = 'no' AND project_id = $project_id");
					if(!empty($activity_list)){
						foreach ($activity_list as $actVal) {
							$activityRes = json_decode(activitySnapshot($actVal));
							if(!empty($activityRes)){
								$totalActivity = $totalActivity+1;
								if($activityRes->status == 'notstart'){
									$notstartActivity = $notstartActivity+1;
									$notstartActivityTotal = $notstartActivityTotal+1;
								}
								if($activityRes->status == 'ontime'){
									$ontimeActivity = $ontimeActivity+1;
									$ontimeActivityTotal = $ontimeActivityTotal+1;
								}
								if($activityRes->status == 'completed'){
									$completedActivity = $completedActivity+1;
									$completedActivityTotal = $completedActivityTotal+1;
								}
								if($activityRes->status == 'delayed'){
									$delayedActivity = $delayedActivity+1;
									$delayedActivityTotal = $delayedActivityTotal+1;
								}
							}
						}
					}
					$link_url = base_url('dashboard/dashboardreporting?dpt_id='.$dpt_id.'&pro_id='.$project_id);
					array_push($gragh_categories, $project_title);
					// array_push($gragh_notstartActivity, $notstartActivity);
					// array_push($gragh_ontimeActivity, $ontimeActivity);
					// array_push($gragh_completedActivity, $completedActivity);
					// array_push($gragh_delayedActivity, $delayedActivity);
					
					array_push($gragh_notstartActivity, array("y"=>$notstartActivity,"url"=>$link_url));
					array_push($gragh_ontimeActivity, array("y"=>$ontimeActivity,"url"=>$link_url));
					array_push($gragh_completedActivity, array("y"=>$completedActivity,"url"=>$link_url));
					array_push($gragh_delayedActivity, array("y"=>$delayedActivity,"url"=>$link_url));
				}
			}
				
			$data['pro_activity_graph']['gragh_categories'] = $gragh_categories;
			$data['pro_activity_graph']['gragh_notstartActivity'] = $gragh_notstartActivity;
			$data['pro_activity_graph']['gragh_ontimeActivity'] = $gragh_ontimeActivity;
			$data['pro_activity_graph']['gragh_completedActivity'] = $gragh_completedActivity;
			$data['pro_activity_graph']['gragh_delayedActivity'] = $gragh_delayedActivity;
			$data['pro_activity_graph']['notstartActivityTotal'] = $notstartActivityTotal;
			$data['pro_activity_graph']['ontimeActivityTotal'] = $ontimeActivityTotal;
			$data['pro_activity_graph']['completedActivityTotal'] = $completedActivityTotal;
			$data['pro_activity_graph']['delayedActivityTotal'] = $delayedActivityTotal;

			//print_data($data);
			echo json_encode($data);
		}
	}
	
	public function overallWorkGraph(){
		$user_id = $this->session->userdata('cv_user_id');
		$fund_source_id = trim($_POST['fund_source_id']);
		$cat_id = trim($_POST['cat_id']);
		$dpt_id = trim($_POST['dpt_id']);
		$pro_id = trim($_POST['pro_id']);
		
		$data=array();
		$pro_ids = '';
		$actualProgress=0;
		$requiredProgress=0;
		$total_dpt_count=0;
		
		//$fund_source_id =0 ; $dpt_id =0;
		if($fund_source_id == 0 && $dpt_id == 0 && $pro_id == 0){
			$departmentList = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		}elseif($fund_source_id != 0 && $dpt_id != 0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
		}elseif($fund_source_id != 0 && $dpt_id == 0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
		}elseif($dpt_id != 0 && $pro_id == 0){
			$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
			if (!empty($usersProjectList)) {
                foreach ($usersProjectList as $proVal) {
                    $pro_ids = $pro_ids . $proVal->project_id . ',';
                }
            }
			// for single department case here
			$dptRes = $this->dpt_progress($dpt_id);
			$total_dpt_count = $total_dpt_count+1;
			if(!empty($dptRes)){
				$actualProgress = $actualProgress + $dptRes['dept_arr'][0]['actualProgress'];
				$requiredProgress = $requiredProgress + $dptRes['dept_arr'][0]['requiredProgress'];

			}
		}elseif($pro_id != 0){
			$pro_ids = $pro_id;
		}
		// for mutiple department case here--------
		if(!empty($departmentList)){
			foreach($departmentList as $dataVal){
				$dpt_id = $dataVal->agency_id;
				$dptRes = $this->dpt_progress($dataVal->agency_id);
				$total_dpt_count = $total_dpt_count+1;
				if(!empty($dptRes)){
					$actualProgress = $actualProgress + $dptRes['dept_arr'][0]['actualProgress'];
					$requiredProgress = $requiredProgress + $dptRes['dept_arr'][0]['requiredProgress'];
	
				}
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
				if (!empty($usersProjectList)) {
					foreach ($usersProjectList as $proVal) {
						$pro_ids = $pro_ids . $proVal->project_id . ',';
					}
				}
			}
		}
		if($pro_id != 0){
			$projectRes = $this->projectPhysicalProgress($pro_id);
			if(!empty($projectRes)){
				$actualProgress = $projectRes[0]['actualProgress'];
				$requiredProgress = $projectRes[0]['requiredPercentage'];
			}
			$data['overallGraph1']['actualProgress'] = round(@$actualProgress);
			$data['overallGraph1']['requiredProgress'] = round(@$requiredProgress);
		}else{
			$data['overallGraph1']['actualProgress'] = ($actualProgress>0 && $total_dpt_count>0) ? round(($actualProgress/$total_dpt_count), 2) :0;
			$data['overallGraph1']['requiredProgress'] = ($requiredProgress>0 && $total_dpt_count>0) ? round(($requiredProgress/$total_dpt_count),2) :0;
		}
		
		
		// Overall graph-2 data here------------
		$totalActivity=0;
		$notstartActivity=0;
		$ontimeActivity=0;
		$completedActivity=0;
		$delayedActivity=0;
		if($pro_ids!=''){
			$pro_ids = trim($pro_ids, ',');
			$activity_list = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project_task_activity WHERE activity_delete_status ='no' AND project_id IN($pro_ids)");
			if(!empty($activity_list)) {
				foreach ($activity_list as $actVal) {
					$activityRes = json_decode(activitySnapshot($actVal));
					if(!empty($activityRes)){
						$totalActivity = $totalActivity+1;
						if($activityRes->status == 'notstart'){
							$notstartActivity = $notstartActivity+1;
						}
						if($activityRes->status == 'ontime'){
							$ontimeActivity = $ontimeActivity+1;
						}
						if($activityRes->status == 'completed'){
							$completedActivity = $completedActivity+1;
						}
						if($activityRes->status == 'delayed'){
							$delayedActivity = $delayedActivity+1;
						}
					}
				}
			}
		}
		$data['overallGraph2']['totalActivity'] = $totalActivity;
		$data['overallGraph2']['notstartActivity'] = $notstartActivity;
		$data['overallGraph2']['ontimeActivity'] = $ontimeActivity;
		$data['overallGraph2']['completedActivity'] = $completedActivity;
		$data['overallGraph2']['delayedActivity'] = $delayedActivity;
		//print_data($data['overallGraph2']);
		echo json_encode($data);
	}
	
	public function dpt_progress($department_id) {
		// $department_id=0;
		// if(!empty($condArr)){
			// $department_id = $condArr['dpt_id'];
		// }
        $data = array();
        $data['department_list'] = $this->CommonMdl->rawQueryObj("SELECT tbl_agency.agency_id, tbl_agency.agency_name FROM tbl_agency WHERE tbl_agency.agency_id=$department_id");
		$data['dept_arr'] = array();
        if (!empty($data['department_list'])) {
            $i = 0;
            foreach ($data['department_list'] as $dptVal) {
                $project_department_id = $dptVal->agency_id;
                //$project_list = $this->CommonMdl->rawQueryObj("SELECT tbl_project.project_id FROM tbl_project WHERE tbl_project.project_status=1 AND tbl_project.project_department_id=$project_department_id");
                $project_list = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $project_department_id);

                $data['dept_arr'][$i]['dpt_id'] = $dptVal->agency_id;
                $data['dept_arr'][$i]['dpt_name'] = $dptVal->agency_name;
                $data['dept_arr'][$i]['completed'] = [];
                $data['dept_arr'][$i]['delayed'] = [];
                $data['dept_arr'][$i]['notstart'] = [];
                $data['dept_arr'][$i]['ontime'] = [];
                $actualProgress = 0;
                $requiredProgress = 0;
                $total_department_days = 0;
                $maxDelayedBy = 0;
                $maxUpdatedOn = 0;
                $start = 0;
                $end = 0;

                $pro_ids = '';
                if (!empty($project_list)) {
                    foreach ($project_list as $proVal) {
						$projectPhysicalProgress = $this->projectPhysicalProgress($proVal->project_id);
						$start_date=0;
						$end_date=0;
						if(!empty($projectPhysicalProgress)){
							if($projectPhysicalProgress[0]['start']){
								$start_date = ($projectPhysicalProgress[0]['start']/1000);
							}
							if($projectPhysicalProgress[0]['end']){
								$end_date = ($projectPhysicalProgress[0]['end']/1000);
							}
						}
                        $total_department_days = $total_department_days + getDaysBetween2Dates(date('Y-m-d', $start_date), date('Y-m-d', $end_date));
                        $pro_ids = $pro_ids . $proVal->project_id . ',';
                    }
                    foreach ($project_list as $proVal) {
                        $projectPhysicalProgress = $this->projectPhysicalProgress($proVal->project_id);
                        //print_data($projectPhysicalProgress);
                        // set department logic here -----------------------------------
                        if ($start == 0 || $start > @$projectPhysicalProgress[0]['start']) {
                            $start = @$projectPhysicalProgress[0]['start'];
                        }
                        if ($end == 0 || $end < @$projectPhysicalProgress[0]['end']) {
                            $end = @$projectPhysicalProgress[0]['end'];
                        }

                        if (@$projectPhysicalProgress[0]['status'] == 'completed') {
                            $data['dept_arr'][$i]['completed'][] = @$projectPhysicalProgress;
                        }
                        if (@$projectPhysicalProgress[0]['status'] == 'delayed') {
                            $data['dept_arr'][$i]['delayed'][] = @$projectPhysicalProgress;
                        }
                        if (@$projectPhysicalProgress[0]['status'] == 'notstart') {
                            $data['dept_arr'][$i]['notstart'][] = @$projectPhysicalProgress;
                        }
                        if (@$projectPhysicalProgress[0]['status'] == 'ontime') {
                            $data['dept_arr'][$i]['ontime'][] = @$projectPhysicalProgress;
                        }
                        $data['dept_arr'][$i]['projectPhysicalProgress'][] = @$projectPhysicalProgress;
						
						
						$start_date=0;
						$end_date=0;
						$weightageProActualProgress = 0;
                        $weightageProRecquiredProgress = 0;
						if(@$projectPhysicalProgress[0]['start']){
							$start_date = (@$projectPhysicalProgress[0]['start']/1000);
						}
						if(@$projectPhysicalProgress[0]['end']){
							$end_date = (@$projectPhysicalProgress[0]['end']/1000);
						}
                        
						$total_project_days = getDaysBetween2Dates(date('Y-m-d', $start_date), date('Y-m-d', $end_date));
                        if ($total_project_days > 0 && @$projectPhysicalProgress[0]['actualProgress'] > 0) {
                            $weightageProActualProgress = (($total_project_days / $total_department_days) * @$projectPhysicalProgress[0]['actualProgress']);
                            $actualProgress = $actualProgress + $weightageProActualProgress;
                        }
                        if ($total_project_days > 0 && @$projectPhysicalProgress[0]['requiredPercentage'] > 0) {
                            $weightageProRecquiredProgress = (($total_project_days / $total_department_days) * @$projectPhysicalProgress[0]['requiredPercentage']);
                            $requiredProgress = $requiredProgress + $weightageProRecquiredProgress;
                        }
                    }
                }


                $dpt_status = '';
                $primary_color = '';
                $secondry_color = '';
                if ($requiredProgress > $actualProgress) {
                    $dpt_status = 'delayed';
                    $primary_color = '#ae230b';
                    $secondry_color = '#fa6f57';
                }
                if ($requiredProgress < $actualProgress) {
                    $dpt_status = 'ontime';
                    $primary_color = '#082198';
                    $secondry_color = '#546de4';
                }
                if ($actualProgress >= 100) {
                    $dpt_status = 'completed';
                    $primary_color = '#a7a7a7';
                    $secondry_color = '';
                }
                if ($requiredProgress == 0 && $actualProgress == 0) {
                    $dpt_status = 'notstart';
                    $primary_color = '#a7a7a7';
                    $secondry_color = '';
                }

                $data['dept_arr'][$i]['actualProgress'] = round(($actualProgress), 2);
                $data['dept_arr'][$i]['requiredProgress'] = round(($requiredProgress), 2);
                $data['dept_arr'][$i]['start'] = $start;
                $data['dept_arr'][$i]['end'] = $end;
                $data['dept_arr'][$i]['end'] = $dpt_status;
                $data['dept_arr'][$i]['primary_color'] = $primary_color;
                $data['dept_arr'][$i]['secondry_color'] = $secondry_color;

                ##  Finance KPI Data here----------------
                $total_allocated = 0;
                $total_expenditure_incurred = 0;
                $total_release_amount = 0;
                if ($pro_ids) {
                    $pro_ids = trim($pro_ids, ',');
                    $donatedAmount = $this->CommonMdl->rawQueryObj("SELECT SUM(donar_amount_donated) as total_allocated FROM tbl_project_donar_agency_mapping WHERE project_id IN($pro_ids)");
                    if (!empty($donatedAmount)) {
                        $total_allocated = $donatedAmount[0]->total_allocated;
                    }

                    $expenditureIncurredAmount = $this->CommonMdl->rawQueryObj("SELECT SUM(expenditure_incurred) as total_expenditure_incurred FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_id IN($pro_ids)");
                    if (!empty($expenditureIncurredAmount)) {
                        $expenditureIncurredAmount = $expenditureIncurredAmount[0]->total_expenditure_incurred;
                    }

                    $releaseAmount = $this->CommonMdl->rawQueryObj("SELECT SUM(total_release_amount) as total_release_amount FROM tbl_project_invoice WHERE invoice_status=6 AND project_id IN($pro_ids)");
                    if (!empty($releaseAmount)) {
                        $total_release_amount = $releaseAmount[0]->total_release_amount;
                    }
                }
                $data['dept_arr'][$i]['total_allocated'] = ($total_allocated) ? round($total_allocated / 100000, 2) : 0;
                $data['dept_arr'][$i]['total_expenditure_incurred'] = ($total_expenditure_incurred) ? round($total_expenditure_incurred / 100000, 2) : 0;
                $data['dept_arr'][$i]['total_release_amount'] = ($total_release_amount) ? round($total_release_amount / 100000, 2) : 0;
                $i++;
            }
        }
        return $data;
    }

    public function projectPhysicalProgress($project_id = 0, $department_id = 0) {
        if ($project_id) {
            $cond = ['project_type' => 'cv', 'project_status' => 1, 'project_id' => $project_id];
        } else {
            $cond = ['project_type' => 'cv', 'project_status' => 1];
        }
        if ($department_id) {
            $projects = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project WHERE project_status=1 AND project_department_id=$department_id");
        } else {
            $projects = $this->CommonMdl->getResult('tbl_project', '*', $cond);
        }
        if (empty($projects)) {
            $projects = array();
        }

        $data = [];
        foreach ($projects as $key => $project) {
            $sql = "SELECT MIN(task_start_date) as startPD, MAX(task_end_date) as endPD FROM tbl_project_task WHERE project_task_parent_id=0 AND task_delete_status='no' AND project_id=" . $project->project_id;
            $projectDats = $this->CustomMdl->rawQuery($sql);
            if ($projectDats[0]['startPD'] == "" || $projectDats[0]['endPD'] == "") {
                continue;
            }
            $project->project_start_date = $projectDats[0]['startPD'];
            $project->project_completion_date = $projectDats[0]['endPD'];
            $activityData['completed'] = [];
            $activityData['delayed'] = [];
            $activityData['notstart'] = [];
            $activityData['ontime'] = [];
            $childType = "Stage";
            $totalWeightageActivityProgress = 0;
            $totalWeightageActivityProgressRequired = 0;
            $total_activites_days = 0;
            $maxDelayedBy = 0;
            $maxUpdatedOn = 0;
            $isCriticalDelay = 0;
            $start = 0;
            $end = 0;
            $stages = $this->CommonMdl->getMappedStage($project->project_id);
            //print_data($stages);
            foreach ($stages as $key => $stage) {
                $tasks = $this->CommonMdl->getRow('tbl_project_task', '*', ['project_stage_id' => $stage->project_stage_id, 'task_delete_status' => 'no', 'project_task_parent_id' => '0']);
                if (empty($tasks)) {
                    continue;
                }
                $sql = "SELECT MIN(activity_start_date) as startD, MAX(activity_end_date) as endD FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_stage_id =" . $stage->project_stage_id;
                $records = $this->CustomMdl->rawQuery($sql);
                if (!empty($records)) {
                    $startD = $records[0]['startD'];
                    $endD = $records[0]['endD'];
                    $total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', strtotime($startD)), date('Y-m-d', strtotime($endD)));
                } else {
                    $startD = 0;
                    $endD = 0;
                    $total_activites_days = 0;
                }
                $taskData = stageProgress($stage, $project);
                //print_data($taskData);
                $activityData['completed'] = array_merge($activityData['completed'], $taskData['child']['completed']);
                $activityData['delayed'] = array_merge($activityData['delayed'], $taskData['child']['delayed']);
                $activityData['notstart'] = array_merge($activityData['notstart'], $taskData['child']['notstart']);
                $activityData['ontime'] = array_merge($activityData['ontime'], $taskData['child']['ontime']);
                if ($taskData['maxUpdatedOn'] > $maxUpdatedOn) {
                    $maxUpdatedOn = $taskData['maxUpdatedOn'];
                }
                if ($taskData['isCriticalDelay']) {
                    $isCriticalDelay = $isCriticalDelay + $taskData['isCriticalDelay'];
                }
                //print_data($taskData);
                $stage->physicalProgress = $taskData;

                //print_data($taskData);
                $totalWeightageRequired = round(($taskData['totalWeightageActivityProgressRequired']), 2);
                $totalWeightageProgress = round(($taskData['totalWeightageActivityProgress']), 2);
                $stage->totalWeightageProgress = $totalWeightageProgress;
                $daysToCompleteActivity = getDaysBetween2Dates($startD, $endD);
                $weightageActivity = ($stage->project_stage_weighted) ? $stage->project_stage_weighted / 100 : $stage->project_stage_weighted;
                $weightageActivityProgress = $totalWeightageProgress * $weightageActivity;
                $totalWeightageProgress = $totalWeightageProgress + $weightageActivityProgress;
                $totalWeightageActivityProgress = $totalWeightageActivityProgress + $weightageActivityProgress;

                ## CALCULATION OF REQUIRED %
                $avgWeightageProgress = ($stage->totalWeightageProgress) ? $stage->totalWeightageProgress : 0;
                $avgWeightageProgress = ($avgWeightageProgress > 100) ? 100 : $avgWeightageProgress;
                ## CALCULATION OF REQUIRED %
                $daysDiffWithEndDate = getDaysBetween2Dates($startD, $endD);
                $daysDiffWithCurrentDate = getDaysBetween2Dates($startD, date('Y-m-d'));
                $percentageRequiredInOneDay = 0;
                if ($daysDiffWithEndDate) {
                    $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
                }
                $requiredPercentage = $totalWeightageRequired;
                $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
                $diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
                $totalWeightageActivityProgressRequired = $totalWeightageActivityProgressRequired + $requiredPercentage * $weightageActivity;
                ## NEW
                $daysDelayedOrBefore = 0;
                if ($percentageRequiredInOneDay) {
                    $daysDelayedOrBefore = round($diffrenceInProgress / $percentageRequiredInOneDay);
                }
                $taskDelayedBy = 0;
                if ($daysDelayedOrBefore > 0) {
                    $delayedByLabel = "Approx. Delayed by :";
                    $taskDelayedBy = $daysDelayedOrBefore;
                    $unit = " days";
                    // if(strtotime($task->task_end_date)<strtotime(date('Y-m-d'))){
                    if ($maxDelayedBy < $taskData['maxDelayedBy']) {
                        $maxDelayedBy = $taskData['maxDelayedBy'];
                    }
                    // }
                } else {
                    $delayedByLabel = "Ahead by :";
                    $taskDelayedBy = $daysDelayedOrBefore * (-1);
                    $unit = " days";
                }
                if ($avgWeightageProgress == 100) {
                    $delayedByLabel = "";
                    $taskDelayedBy = "";
                    $unit = "";
                }
                $stage->avgWeightageProgress = $avgWeightageProgress;
                $stage->diffrenceInProgress = $diffrenceInProgress;
                $stage->taskDelayedBy = $taskDelayedBy;
                ## CALCULATION OF REQUIRED %
                ## STATUS OF TASK
                $current_date = date('Y-m-d');

                if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
                    $currentTaskStatus = "delayed";
                    $color = getStatusColor("delayed");
                    //array_push($activityData['delayed'], $stage);
                } else if ($avgWeightageProgress == 100) {
                    $currentTaskStatus = "completed";
                    $color = getStatusColor("completed");
                    //array_push($activityData['completed'], $stage);
                } else if ($avgWeightageProgress < 100 && (strtotime($endD) < strtotime($current_date))) {
                    $currentTaskStatus = "delayed";
                    $color = getStatusColor("delayed");
                    //array_push($activityData['delayed'], $stage);
                } else if ($avgWeightageProgress == 0 && (strtotime($startD) > strtotime($current_date))) {
                    $currentTaskStatus = "notstart";
                    $color = getStatusColor("notstart");
                    //array_push($activityData['notstart'], $stage);
                } else if ($avgWeightageProgress < 100 && (strtotime($endD) >= strtotime($current_date))) {
                    $currentTaskStatus = "ontime";
                    $color = getStatusColor("ontime");
                    //array_push($activityData['ontime'], $stage);
                }
            }
            $totalWeightageRequired = round(($totalWeightageActivityProgressRequired), 2);
            $totalWeightageProgress = round(($totalWeightageActivityProgress), 2);
            ## CALCULATION OF REQUIRED %
            $avgWeightageProgress = ($totalWeightageProgress) ? $totalWeightageProgress : 0;
            ## CALCULATION OF REQUIRED %
            $daysDiffWithEndDate = getDaysBetween2Dates($project->project_start_date, $project->project_completion_date);
            $daysDiffWithCurrentDate = getDaysBetween2Dates($project->project_start_date, date('Y-m-d'));
            $percentageRequiredInOneDay = 0;
            if ($daysDiffWithEndDate) {
                $percentageRequiredInOneDay = 100 / $daysDiffWithEndDate;
            }
            $requiredPercentage = $totalWeightageRequired;
            $requiredPercentage = ($requiredPercentage < 0) ? 0 : $requiredPercentage;
            $diffrenceInProgress = round(($requiredPercentage - $avgWeightageProgress), 2);
            ## NEW
            $daysDelayedOrBefore = 0;
            if ($percentageRequiredInOneDay) {
                $daysDelayedOrBefore = ceil($diffrenceInProgress / $percentageRequiredInOneDay);
            }
            $taskDelayedBy = 0;
            if ($daysDelayedOrBefore > 0) {
                $delayedByLabel = "Approx. Delayed by :";
                $taskDelayedBy = $daysDelayedOrBefore;
                $unit = " days<br/>";
                if ($maxDelayedBy == 0) {
                    $expectedEndDateLabel = "Expected End Date :";
                    $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));
                } else {
                    // $expectedEndDateLabel = "Expected End Date :";
                    //$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
                    $expectedEndDateLabel = "Expected End Date :";
                    if (strtotime($project->project_completion_date) < $maxDelayedBy) {
                        $expectedEndDateValue = Date('M j, Y', $maxDelayedBy);
                    } else {
                        $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
                    }
                }
            } else {
                $delayedByLabel = "Ahead by :";
                $taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
                $unit = " days<br/>";
                $expectedEndDateLabel = "Expected End Date :";
                $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date . ' - ' . $taskDelayedBy . ' days'));
            }

            if ($avgWeightageProgress == 100) {
                // $delayedByLabel = "Completed On :";
                // $taskDelayedBy = date('Y-m-d', $task->completed_date);
                $delayedByLabel = "";
                $taskDelayedBy = "";
                $unit = "";
                $expectedEndDateLabel = "";
                $expectedEndDateValue = "";
            }
            ## CALCULATION OF REQUIRED %
            ## STATUS OF TASK
            $current_date = date('Y-m-d');

            if ($taskDelayedBy && $avgWeightageProgress != 100 && $diffrenceInProgress > 0) {
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($avgWeightageProgress == 100) {
                $currentTaskStatus = "completed";
                $color = getStatusColor("completed");
            } else if ($avgWeightageProgress < 100 && (strtotime($project->project_completion_date) < strtotime($current_date))) {
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($avgWeightageProgress == 0 && (strtotime($project->project_start_date) > strtotime($current_date))) {
                $currentTaskStatus = "notstart";
                $color = getStatusColor("notstart");
                // $expectedEndDateLabel = "Expected End Date : ";
                // $expectedEndDateValue = Date('M j, Y', strtotime($project->project_completion_date));
                $expectedEndDateValue = "";
                $expectedEndDateLabel = "";
            } else if ($avgWeightageProgress < 100 && (strtotime($project->project_start_date) >= strtotime($current_date))) {
                $currentTaskStatus = "ontime";
                $color = getStatusColor("ontime");
            }
            $taskData['isCriticalDelay'] = $isCriticalDelay;
            $activityLabel = "Activity";
            if ($taskData['isCriticalDelay'] > 1) {
                $activityLabel = "Activities";
            }
            if (@$currentTaskStatus == 'delayed' && $taskData['isCriticalDelay']) {
                $delayReason = "<br/><b>Reason For Delay : </b> Actual Progress and " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($taskData['isCriticalDelay']) {
                //print_data($taskData);
                $delayReason = "<br/><b>Reason For Delay : </b> " . $taskData['isCriticalDelay'] . " Critical " . $activityLabel . " Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if (@$currentTaskStatus == 'delayed') {
                //print_data($taskData);
                $delayReason = "<br/><b>Reason For Delay : </b> Actual Progress Delayed";
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else {
                $delayReason = "";
            }
            $finalUserProject = [];
            $usersProject = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'));
            foreach ($usersProject as $key => $p) {
                array_push($finalUserProject, $p->project_id);
            }
            //CHILD TASKS OR ACTIVITY
            $per = str_replace('.00', '', number_format($avgWeightageProgress, 2, '.', ''));
            $text = $per . "% (Start: " . date('M j,Y', strtotime($project->project_start_date)) . ",  End Date: " . date('M j,Y', strtotime($project->project_completion_date)) . ')';
            $dataArray = array(
                "p_id" => $project->project_id,
                "hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
                "name" => $project->project_title,
                "start" => strtotime($project->project_start_date) * 1000,
                "end" => strtotime($project->project_completion_date) * 1000,
                "completed" => $avgWeightageProgress / 100,
                "text" => $text,
                "childType" => $childType,
                'lastModified' => ($maxUpdatedOn) ? date('M j,Y', $maxUpdatedOn) : 'NA',
                'weightageProgress' => round($avgWeightageProgress, 2),
                "actualProgress" => $avgWeightageProgress,
                "requiredPercentage" => $requiredPercentage,
                "diffrenceInProgress" => ($expectedEndDateLabel == "") ? number_format($diffrenceInProgress, 2) . "%" : number_format($diffrenceInProgress, 2) . "%<br/>",
                "delayedByLabel" => $delayedByLabel,
                "taskDelayedBy" => $taskDelayedBy . $unit,
                "expectedEndDateLabel" => $expectedEndDateLabel,
                "expectedEndDateValue" => $expectedEndDateValue,
                "status" => @$currentTaskStatus,
                //"color" => @$color,
                "color" => ($avgWeightageProgress > $requiredPercentage) ? getStatusColor("ontime") : @$color,
                "delayReason" => $delayReason,
                "delayedChild" => $activityData['delayed'],
                "completedChild" => $activityData['completed'],
                "ontimeChild" => $activityData['ontime'],
                "notstartedChild" => $activityData['notstart'],
                'child' => $activityData,
                "childStatusLabel" => "Task Status:",
                "childStatus" => "Not Started " . count($activityData['notstart']) . ", On Time " . count($activityData['ontime']) . ", Delayed " . count($activityData['delayed']) . ", Completed " . count($activityData['completed'])
            );
            array_push($data, $dataArray);
        }
        return $data;
		
    }

	//Issue changes
	public function issue_div_graph(){
		$user_id = $this->session->userdata('cv_user_id');
		$fund_source_id = trim($_POST['fund_source_id']);
		$cat_id = trim($_POST['cat_id']);
		$dpt_id = trim($_POST['dpt_id']);
		$pro_id = trim($_POST['pro_id']);
		$projectArr=array();
		$ttsCondArr=array();
		$data=array();
        
		if($fund_source_id == 0 && $dpt_id == 0 && $pro_id == 0){
			$departmentList = $this->CommonMdl->getResult('tbl_agency',$clms='*',array('agency_status'=>1, 'agency_role_id'=>4),array('col_name'=>'agency_name','order'=>'asc'));
		}elseif($fund_source_id != 0 && $dpt_id == 0){
			$dptQr = "SELECT tbl_agency.agency_name, tbl_agency.agency_id
				FROM `tbl_project_donar_agency_mapping`
				JOIN tbl_project on tbl_project.project_id = tbl_project_donar_agency_mapping.project_id
				JOIN tbl_agency on tbl_agency.agency_id = tbl_project.project_department_id
				WHERE tbl_project_donar_agency_mapping.agency_id=$fund_source_id GROUP BY tbl_project_donar_agency_mapping.agency_id";
			$departmentList = $this->CustomMdl->rawQueryObject($dptQr);
		}elseif($dpt_id != 0 && $pro_id==0){
			$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
			if (!empty($usersProjectList)){ $i=0;
                foreach ($usersProjectList as $proVal) {
					$projectArr[$i]['project_id'] = $proVal->project_id;
					$projectArr[$i]['project_title'] = $proVal->project_title;
					$i++;
                }
            }
		}elseif($pro_id != 0){
			$projectArr[0]['project_id'] = $pro_id;
			$projectArr[0]['project_title'] = '';
			$proDetail = $this->CommonMdl->getRow('tbl_project', 'project_id, project_title', array('project_id' => $pro_id));
			if(!empty($proDetail)){
				$projectArr[0]['project_title'] = $proDetail->project_title;
			}
		}
		//print_data($projectArr);
		// for mutiple department case here--------
		if(!empty($departmentList)){ $i=0;
			foreach($departmentList as $dataVal){ 
				$temp_dpt_id = $dataVal->agency_id;
				$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $temp_dpt_id);
				if (!empty($usersProjectList)){ 
					foreach ($usersProjectList as $proVal) {
						$projectArr[$i]['project_id'] = $proVal->project_id;
						$projectArr[$i]['project_title'] = $proVal->project_title;
						$i++;
					}
				}
			}
		}

		
        if($dpt_id=='0'  && $pro_id=='0')
		{
            $gragh_categories=[];
			$gragh_ticket_raised=[];
			$gragh_ongoing=[];
			$gragh_delayed=[];
			$gragh_completed=[];

			if(!empty($departmentList)){ $i=0;
				foreach($departmentList as $dataVal){ 
					$dataVal = (object)$dataVal;
					$dpt_id = $dataVal->agency_id;
					$dpt_name = $dataVal->agency_name;
					$pro_id=0;
					$link_url=0;
					$ongoing=0;
					$delayed =0;
					$completed=0;
					$ticketCount=0;
                     
					$usersProjectList = $this->CommonMdl->getUsersProject($this->session->userdata('cv_user_id'), $dpt_id);
					if (!empty($usersProjectList)){ 
						foreach ($usersProjectList as $proVal) {
							$project_id_fil = $proVal->project_id;
					
							if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
								$created_by = 0;
							} else {
								$created_by = $this->session->userdata('cv_user_id');
							}
								
							$sample = "";

							if ($created_by != '0') {
								$sample .= " AND tbl_tts_task.created_by = $created_by";
							}
							
							if ($project_id_fil != '') {
								$sample .= " AND tbl_tts_task.project_id = $project_id_fil";
							}
					
							$sql ="SELECT tbl_tts_task.*  FROM `tbl_tts_task` LEFT JOIN tbl_project ON tbl_project.project_id = tbl_tts_task.project_id LEFT JOIN tbl_user_project ON tbl_user_project.project_id = tbl_tts_task.project_id  WHERE `tbl_tts_task`.`tts_task_delete_status` = 'no' AND tbl_project.project_status=1  AND  tbl_user_project.user_id=$user_id AND tbl_tts_task.tts_task_status_id IN ('2', '1', '3')  $sample  ";
							$projectRes = $this->CustomMdl->rawQueryObject($sql);
					
							if(!empty($projectRes)){
								foreach($projectRes as $Val){
									$tts_task_status_id = $Val->tts_task_status_id;
									$ticketCount+= 1;
									
									if($tts_task_status_id == 1){
										$ongoing += 1;
									}

								
									if($tts_task_status_id == 2){
										$delayed +=1;
									}
									if($tts_task_status_id == 3){
										$completed +=1;
									}
								}	  
								
								
							}
						}	
					}	


					$link_url = base_url('tts/task/ttstaskslist?q=search&dpt_id='.$dpt_id.'&project_id='.$pro_id);
					array_push($gragh_categories, $dpt_name);
					array_push($gragh_ticket_raised, array("y"=>$ticketCount,"url"=>$link_url));
					array_push($gragh_ongoing, array("y"=>$ongoing,"url"=>$link_url));
					array_push($gragh_delayed, array("y"=>$delayed,"url"=>$link_url));
					array_push($gragh_completed, array("y"=>$completed, "url"=>$link_url));
					
				}
			}	
			
			$data['issue_activity_graph']['gragh_categories'] = $gragh_categories;
			$data['issue_activity_graph']['gragh_ticket_raised'] = $gragh_ticket_raised;
			$data['issue_activity_graph']['gragh_ongoing'] = $gragh_ongoing;
			$data['issue_activity_graph']['gragh_delayed'] = $gragh_delayed;
			$data['issue_activity_graph']['gragh_completed'] = $gragh_completed;
			
			echo json_encode($data);
			
		}
		else
		{   
			$gragh_categories=[];
			$gragh_ticket_raised=[];
			$gragh_ongoing=[];
			$gragh_delayed=[];
			$gragh_completed=[];

			if(!empty($projectArr)){
				for($i=0; count($projectArr)>$i; $i++){
					$ongoing=0;
					$delayed =0;
					$completed=0;
					$ticketCount=0;
					
					$project_id = $projectArr[$i]['project_id'];
					$project_title = $projectArr[$i]['project_title'];
					if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
						$created_by = 0;
					} else {
						$created_by = $this->session->userdata('cv_user_id');
					}
						
					$sample = "";

					if ($created_by != '0') {
						$sample .= " AND tbl_tts_task.created_by = $created_by";
					}

					

					if ($project_id !='') {
						$sample .= " AND tbl_tts_task.project_id = $project_id";
					}

					
					$sql ="SELECT tbl_tts_task.* FROM `tbl_tts_task` LEFT JOIN tbl_project ON tbl_project.project_id = tbl_tts_task.project_id LEFT JOIN tbl_user_project ON tbl_user_project.project_id = tbl_tts_task.project_id WHERE `tbl_tts_task`.`tts_task_delete_status` = 'no' AND tbl_project.project_status=1  AND  tbl_user_project.user_id=$user_id AND tbl_tts_task.tts_task_status_id IN ('2', '1', '3') $sample";
					$projectRes = $this->CustomMdl->rawQueryObject($sql);
					
					if(!empty($projectRes)){
						foreach($projectRes as $Val){
							$tts_task_status_id = $Val->tts_task_status_id;
							$tts_task_id = $Val->tts_task_id;
							$ticketCount+= 1;
							if($tts_task_status_id == 1){
								$ongoing += 1;
							}
							if($tts_task_status_id == 2){
								$delayed +=1;
							}
							if($tts_task_status_id == 3){
								$completed +=1;
							}
						}	  
						
					}
					if($pro_id=='0')
					{
						$link_url = base_url('tts/task/ttstaskslist?q=search&dpt_id='.$dpt_id.'&project_id='.$pro_id);
					}
					else if($pro_id!='0'){
                            
						if ($this->session->userdata('cv_tts_role_id') == 1 || $this->session->userdata('cv_tts_role_id') == 0) {
							$created_by = 0;
						} else {
							$created_by = $this->session->userdata('cv_user_id');
						}
						$data1['created_by'] = $created_by;
						$data1['project_id'] = $pro_id;
						$data1['tasks'] = $this->CustomMdl->filterTtsTask($data1);
						$tts_task_id=$data1['tasks'][0]->tts_task_id;
						
						$link_url = base_url('tts/task/insertandupdatetask/'.encrypt($tts_task_id));
					}

				
					array_push($gragh_categories, $project_title);
					array_push($gragh_ticket_raised, array("y"=>$ticketCount,"url"=>$link_url));
					array_push($gragh_ongoing, array("y"=>$ongoing ,"url"=>$link_url));
					array_push($gragh_delayed, array("y"=>$delayed, "url"=>$link_url));
					array_push($gragh_completed, array("y"=>$completed ,"url"=>$link_url));

				}
			}
			
			$data['issue_activity_graph']['gragh_categories'] = $gragh_categories;
			$data['issue_activity_graph']['gragh_ticket_raised'] = $gragh_ticket_raised;
			$data['issue_activity_graph']['gragh_ongoing'] = $gragh_ongoing;
			$data['issue_activity_graph']['gragh_delayed'] = $gragh_delayed;
			$data['issue_activity_graph']['gragh_completed'] = $gragh_completed;

			echo json_encode($data);

		}	
		
	}

    	
}

//Meeting function end here