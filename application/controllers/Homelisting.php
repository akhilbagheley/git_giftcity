<?php


defined('BASEPATH') oR exit('Not direct script access allowed');
class Homelisting extends CI_Controller{

	public function __construct(){
		parent:: __Construct();
		if(!$this->session->userdata('cv_user_id')){
			redirect('login');
		}
		$this->load->model('CustomMdl');
		isUserLoggedIn();
	}

	public function project(){
		$data = array();
		$cv_user_id = $this->session->userdata('cv_user_id');
		$pro_type = $this->input->get('pro_type');
		$department_id = $this->input->get('dpt_id');
		$project_id = $this->input->get('pro_id');
		$more_cond="";
		if($department_id){
			$more_cond .= " AND tbl_project.project_department_id=$department_id";
		}
		if($project_id){
			$more_cond .= " AND tbl_project.project_id=$project_id";
		}
		
		$projects_list = [];
		$label_msg = "";
		$qur = "Select tbl_user_project.*,tbl_project.project_id,tbl_project.project_title,tbl_project.project_budget_cost, tbl_project.project_department_id, tbl_agency.agency_name FROM tbl_user_project
			LEFT JOIN tbl_project ON tbl_project.project_id = tbl_user_project.project_id
			LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id
			WHERE tbl_user_project.user_id=$cv_user_id AND tbl_project.project_status = 1 $more_cond GROUP BY tbl_user_project.project_id";
		$project = $this->CommonMdl->rawQueryObj($qur);
		if(!empty($project)){$i=0;
			foreach($project as $key => $project) {
				$snapshot = $this->projectPhysicalProgress($project->project_id);
				
				if($pro_type == 'completed'){
					if(!empty($snapshot) && $snapshot[0]['status'] == 'completed'){
						$label_msg = "Total completed projects listing";
				
					}else{
						continue;
					}
					
				}else if($pro_type == 'not_start'){
					if(!empty($snapshot) && $snapshot[0]['status'] == 'notstart'){
						$label_msg = "Total notstarted projects listing";
					}else{
						continue;
					}
				}else if($pro_type == 'started'){
					if(!empty($snapshot) && ($snapshot[0]['status'] == 'completed' || $snapshot[0]['status'] == 'ontime' || $snapshot[0]['status'] == 'delayed')){
						$label_msg = "Total started projects listing";
					}else{
						continue;
					}
				}else if($pro_type == 'sanctioned'){
					$label_msg = "Total sanctioned projects listing";
				}
				$projects_list[$i]['dpt_id'] = $project->project_department_id;
				$projects_list[$i]['dpt_name'] = $project->agency_name;
				$projects_list[$i]['project_budget_cost'] = $project->project_budget_cost;
				$projects_list[$i]['project_title'] = $project->project_title;
				$projects_list[$i]['project_id'] = $project->project_id;
				$projects_list[$i]['start_date'] = '';
				$projects_list[$i]['end_date'] = '';
				$projects_list[$i]['pro_status'] = '';
				$projects_list[$i]['actualProgress'] = '';
				$projects_list[$i]['requiredPercentage'] = '';
				if(!empty($snapshot)){
					$projects_list[$i]['start_date'] = date('d-m-Y', $snapshot[0]['start']);
					$projects_list[$i]['end_date'] = date('d-m-Y', $snapshot[0]['end']);
					$projects_list[$i]['pro_status'] = $snapshot[0]['status'];
					$projects_list[$i]['actualProgress'] = $snapshot[0]['actualProgress'];
					$projects_list[$i]['requiredPercentage'] = $snapshot[0]['requiredPercentage'];
				}
		
				$i++;
			}
		}
		
		//print_data($projects_list);
		$data['label_msg'] = $label_msg;
		$data['projects_list'] = $projects_list;
		$this->load->view('listing/HomeProListView',$data);
	}

	public function pro_status_list(){
		$data = array();
		$cv_user_id = $this->session->userdata('cv_user_id');
		//$pro_type = $this->input->get('pro_type');
		//$department_id = $this->input->get('dpt_id');
		//$project_id = $this->input->get('pro_id');
		
		$segment3 = $this->uri->segment(3);
		$segment_colum = $this->uri->segment(4);
		$segment_row = $this->uri->segment(5);
		$department_id = $segment_dpt = $this->uri->segment(6);
		$project_id = $segment_pro = $this->uri->segment(7);

		$more_cond="";
		
		if($segment_colum == 1){
			$pro_type = 'delayed';
		}else{
			$pro_type = 'ontime';
		}
		if($department_id){
			$more_cond .= " AND tbl_project.project_department_id=$department_id";
		}
		if($project_id){
			$more_cond .= " AND tbl_project.project_id=$project_id";
		}
		
		//echo $pro_type; die;
		$projects_list = [];
		$label_msg = "";
		$qur = "Select tbl_user_project.*,tbl_project.project_id,tbl_project.project_title,tbl_project.project_budget_cost, tbl_project.project_department_id, tbl_agency.agency_name FROM tbl_user_project
			LEFT JOIN tbl_project ON tbl_project.project_id = tbl_user_project.project_id
			LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id
			WHERE tbl_user_project.user_id=$cv_user_id AND tbl_project.project_status = 1 $more_cond GROUP BY tbl_user_project.project_id";
		$project = $this->CommonMdl->rawQueryObj($qur);
		if(!empty($project)){$i=0;
			foreach($project as $key => $project) {
				$snapshot = $this->projectPhysicalProgress($project->project_id);
				if(!empty($snapshot)){
					
					if($pro_type == 'delayed' && $snapshot[0]['status'] === 'delayed'){
						if(($segment_row == 0) && ($snapshot[0]['actualProgress'] >= 0 && $snapshot[0]['actualProgress'] <= 25)){
							$label_msg = "0-25% Delayed project list";
							$projects_list[$i]['dpt_id'] = $project->project_department_id;
							$projects_list[$i]['dpt_name'] = $project->agency_name;
							$projects_list[$i]['project_budget_cost'] = $project->project_budget_cost;
							$projects_list[$i]['project_title'] = $project->project_title;
							$projects_list[$i]['project_id'] = $project->project_id;
							$projects_list[$i]['start_date'] = date('d-m-Y', $snapshot[0]['start']);
							$projects_list[$i]['end_date'] = date('d-m-Y', $snapshot[0]['end']);
							$projects_list[$i]['pro_status'] = $snapshot[0]['status'];
							$projects_list[$i]['actualProgress'] = $snapshot[0]['actualProgress'];
							$projects_list[$i]['requiredPercentage'] = $snapshot[0]['requiredPercentage'];
							
							$i++;
						}else if(($segment_row == 1) && ($snapshot[0]['actualProgress'] >= 26 && $snapshot[0]['actualProgress'] <= 50)){
							$label_msg = "26-50% Delayed project list";
							$projects_list[$i]['dpt_id'] = $project->project_department_id;
							$projects_list[$i]['dpt_name'] = $project->agency_name;
							$projects_list[$i]['project_budget_cost'] = $project->project_budget_cost;
							$projects_list[$i]['project_title'] = $project->project_title;
							$projects_list[$i]['project_id'] = $project->project_id;
							$projects_list[$i]['start_date'] = date('d-m-Y', $snapshot[0]['start']);
							$projects_list[$i]['end_date'] = date('d-m-Y', $snapshot[0]['end']);
							$projects_list[$i]['pro_status'] = $snapshot[0]['status'];
							$projects_list[$i]['actualProgress'] = $snapshot[0]['actualProgress'];
							$projects_list[$i]['requiredPercentage'] = $snapshot[0]['requiredPercentage'];
							
							$i++;
						}else if(($segment_row == 2) && ($snapshot[0]['actualProgress'] >= 51 && $snapshot[0]['actualProgress'] <= 75)){
							$label_msg = "51-75% Delayed project list";
							$projects_list[$i]['dpt_id'] = $project->project_department_id;
							$projects_list[$i]['dpt_name'] = $project->agency_name;
							$projects_list[$i]['project_budget_cost'] = $project->project_budget_cost;
							$projects_list[$i]['project_title'] = $project->project_title;
							$projects_list[$i]['project_id'] = $project->project_id;
							$projects_list[$i]['start_date'] = date('d-m-Y', $snapshot[0]['start']);
							$projects_list[$i]['end_date'] = date('d-m-Y', $snapshot[0]['end']);
							$projects_list[$i]['pro_status'] = $snapshot[0]['status'];
							$projects_list[$i]['actualProgress'] = $snapshot[0]['actualProgress'];
							$projects_list[$i]['requiredPercentage'] = $snapshot[0]['requiredPercentage'];
							
							$i++;
						}else if(($segment_row == 3) && ($snapshot[0]['actualProgress'] >= 76 && $snapshot[0]['actualProgress'] <= 100)){
							$label_msg = "76-100% Delayed project list";
							$projects_list[$i]['dpt_id'] = $project->project_department_id;
							$projects_list[$i]['dpt_name'] = $project->agency_name;
							$projects_list[$i]['project_budget_cost'] = $project->project_budget_cost;
							$projects_list[$i]['project_title'] = $project->project_title;
							$projects_list[$i]['project_id'] = $project->project_id;
							$projects_list[$i]['start_date'] = date('d-m-Y', $snapshot[0]['start']);
							$projects_list[$i]['end_date'] = date('d-m-Y', $snapshot[0]['end']);
							$projects_list[$i]['pro_status'] = $snapshot[0]['status'];
							$projects_list[$i]['actualProgress'] = $snapshot[0]['actualProgress'];
							$projects_list[$i]['requiredPercentage'] = $snapshot[0]['requiredPercentage'];
							
							$i++;
						}else{
							continue;
						}
						
					}if($pro_type == 'ontime' && $snapshot[0]['status'] === 'ontime'){
						if(($segment_row == 0) && ($snapshot[0]['actualProgress'] >= 0 && $snapshot[0]['actualProgress'] <= 25)){
							$label_msg = "0-25% Ontime project list";
							$projects_list[$i]['dpt_id'] = $project->project_department_id;
							$projects_list[$i]['dpt_name'] = $project->agency_name;
							$projects_list[$i]['project_budget_cost'] = $project->project_budget_cost;
							$projects_list[$i]['project_title'] = $project->project_title;
							$projects_list[$i]['project_id'] = $project->project_id;
							$projects_list[$i]['start_date'] = date('d-m-Y', $snapshot[0]['start']);
							$projects_list[$i]['end_date'] = date('d-m-Y', $snapshot[0]['end']);
							$projects_list[$i]['pro_status'] = $snapshot[0]['status'];
							$projects_list[$i]['actualProgress'] = $snapshot[0]['actualProgress'];
							$projects_list[$i]['requiredPercentage'] = $snapshot[0]['requiredPercentage'];
							
							$i++;
						}else if(($segment_row == 1) && ($snapshot[0]['actualProgress'] >= 26 && $snapshot[0]['actualProgress'] <= 50)){
							$label_msg = "26-50% Ontime project list";
							$projects_list[$i]['dpt_id'] = $project->project_department_id;
							$projects_list[$i]['dpt_name'] = $project->agency_name;
							$projects_list[$i]['project_budget_cost'] = $project->project_budget_cost;
							$projects_list[$i]['project_title'] = $project->project_title;
							$projects_list[$i]['project_id'] = $project->project_id;
							$projects_list[$i]['start_date'] = date('d-m-Y', $snapshot[0]['start']);
							$projects_list[$i]['end_date'] = date('d-m-Y', $snapshot[0]['end']);
							$projects_list[$i]['pro_status'] = $snapshot[0]['status'];
							$projects_list[$i]['actualProgress'] = $snapshot[0]['actualProgress'];
							$projects_list[$i]['requiredPercentage'] = $snapshot[0]['requiredPercentage'];
							
							$i++;
						}else if(($segment_row == 2) && ($snapshot[0]['actualProgress'] >= 51 && $snapshot[0]['actualProgress'] <= 75)){
							$label_msg = "51-75% Ontime project list";
							$projects_list[$i]['dpt_id'] = $project->project_department_id;
							$projects_list[$i]['dpt_name'] = $project->agency_name;
							$projects_list[$i]['project_budget_cost'] = $project->project_budget_cost;
							$projects_list[$i]['project_title'] = $project->project_title;
							$projects_list[$i]['project_id'] = $project->project_id;
							$projects_list[$i]['start_date'] = date('d-m-Y', $snapshot[0]['start']);
							$projects_list[$i]['end_date'] = date('d-m-Y', $snapshot[0]['end']);
							$projects_list[$i]['pro_status'] = $snapshot[0]['status'];
							$projects_list[$i]['actualProgress'] = $snapshot[0]['actualProgress'];
							$projects_list[$i]['requiredPercentage'] = $snapshot[0]['requiredPercentage'];
							
							$i++;
						}else if(($segment_row == 3) && ($snapshot[0]['actualProgress'] >= 76 && $snapshot[0]['actualProgress'] <= 100)){
							$label_msg = "76-100% Ontime project list";
							$projects_list[$i]['dpt_id'] = $project->project_department_id;
							$projects_list[$i]['dpt_name'] = $project->agency_name;
							$projects_list[$i]['project_budget_cost'] = $project->project_budget_cost;
							$projects_list[$i]['project_title'] = $project->project_title;
							$projects_list[$i]['project_id'] = $project->project_id;
							$projects_list[$i]['start_date'] = date('d-m-Y', $snapshot[0]['start']);
							$projects_list[$i]['end_date'] = date('d-m-Y', $snapshot[0]['end']);
							$projects_list[$i]['pro_status'] = $snapshot[0]['status'];
							$projects_list[$i]['actualProgress'] = $snapshot[0]['actualProgress'];
							$projects_list[$i]['requiredPercentage'] = $snapshot[0]['requiredPercentage'];
							
							$i++;
						}else{
							continue;
						}
					}
					
				}
		
				
			}
		}
		
		//print_data($projects_list);
		$data['label_msg'] = $label_msg;
		$data['projects_list'] = $projects_list;
		$this->load->view('listing/HomeProListView',$data);
	}

	public function activity_status_list() {
        $data = array();
		$cv_user_id = $this->session->userdata('cv_user_id');
		$activity_status = $this->uri->segment(3);
		$department_id = $segment_dpt = $this->uri->segment(4);
		$project_id = $segment_pro = $this->uri->segment(5);

		$more_cond="";
		if($department_id){
			$more_cond .= " AND tbl_project.project_department_id=$department_id";
		}
		if($project_id){
			$more_cond .= " AND tbl_project.project_id=$project_id";
		}
		
		//echo $pro_type; die;
		$activity_list = [];
		$label_msg = "";
		$qur = "Select tbl_user_project.*,tbl_project.project_id,tbl_project.project_title,tbl_project.project_budget_cost, tbl_project.project_department_id, tbl_agency.agency_name FROM tbl_user_project
			LEFT JOIN tbl_project ON tbl_project.project_id = tbl_user_project.project_id
			LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id
			WHERE tbl_user_project.user_id=$cv_user_id AND tbl_project.project_status = 1 $more_cond GROUP BY tbl_user_project.project_id";
		$project = $this->CommonMdl->rawQueryObj($qur);
		if(!empty($project)){$i=0;
			foreach($project as $key => $project) {
				$project_id = $project->project_id;
				$activityDetail = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_project_task_activity WHERE activity_delete_status='no' AND project_id = $project_id");
				if(!empty($activityDetail)){
					foreach($activityDetail as $activity){
						$snapshot = json_decode(activitySnapshot($activity));
						if(!empty($snapshot)){
							if($activity_status == 'ahead' && $snapshot->activity_progress > $snapshot->requiredPercentage && $snapshot->status != 'completed') {
								$dataArr['project_id'] = $project->project_id;
								$dataArr['project_title'] = $project->project_title;
								$dataArr['dpt_id'] = $project->project_department_id;
								$dataArr['dpt_name'] = $project->agency_name;
								$dataArr['activity_title'] = $activity->activity_title;
								$dataArr['activity_progress'] = $activity->activity_progress;
								$dataArr['activity_start_date'] = $activity->activity_start_date;
								$dataArr['activity_end_date'] = $activity->activity_end_date;
								$dataArr['status'] = $snapshot->status;
								$dataArr['requiredPercentage'] = $snapshot->requiredPercentage;
								array_push($activity_list, $dataArr);
							}
							if($activity_status == 'completed' && $snapshot->status == 'completed') {
								$dataArr['project_id'] = $project->project_id;
								$dataArr['project_title'] = $project->project_title;
								$dataArr['dpt_id'] = $project->project_department_id;
								$dataArr['dpt_name'] = $project->agency_name;
								$dataArr['activity_title'] = $activity->activity_title;
								$dataArr['activity_progress'] = $activity->activity_progress;
								$dataArr['activity_start_date'] = $activity->activity_start_date;
								$dataArr['activity_end_date'] = $activity->activity_end_date;
								$dataArr['status'] = $snapshot->status;
								$dataArr['requiredPercentage'] = $snapshot->requiredPercentage;
								array_push($activity_list, $dataArr);
							}
							if(($activity_status == 'ontime') && ($snapshot->status == 'ontime') && ($snapshot->activity_progress <= $snapshot->requiredPercentage)) {
								$dataArr['project_id'] = $project->project_id;
								$dataArr['project_title'] = $project->project_title;
								$dataArr['dpt_id'] = $project->project_department_id;
								$dataArr['dpt_name'] = $project->agency_name;
								$dataArr['activity_title'] = $activity->activity_title;
								$dataArr['activity_progress'] = $activity->activity_progress;
								$dataArr['activity_start_date'] = $activity->activity_start_date;
								$dataArr['activity_end_date'] = $activity->activity_end_date;
								$dataArr['status'] = $snapshot->status;
								$dataArr['requiredPercentage'] = $snapshot->requiredPercentage;
								array_push($activity_list, $dataArr);
							}
							if($activity_status == 'notstart' && $snapshot->status == 'notstart') {
								$dataArr['project_id'] = $project->project_id;
								$dataArr['project_title'] = $project->project_title;
								$dataArr['dpt_id'] = $project->project_department_id;
								$dataArr['dpt_name'] = $project->agency_name;
								$dataArr['activity_title'] = $activity->activity_title;
								$dataArr['activity_progress'] = $activity->activity_progress;
								$dataArr['activity_start_date'] = $activity->activity_start_date;
								$dataArr['activity_end_date'] = $activity->activity_end_date;
								$dataArr['status'] = $snapshot->status;
								$dataArr['requiredPercentage'] = $snapshot->requiredPercentage;
								array_push($activity_list, $dataArr);
							}
							if($activity_status == 'delayed' && $snapshot->status == 'delayed') {
								$dataArr['project_id'] = $project->project_id;
								$dataArr['project_title'] = $project->project_title;
								$dataArr['dpt_id'] = $project->project_department_id;
								$dataArr['dpt_name'] = $project->agency_name;
								$dataArr['activity_title'] = $activity->activity_title;
								$dataArr['activity_progress'] = $activity->activity_progress;
								$dataArr['activity_start_date'] = $activity->activity_start_date;
								$dataArr['activity_end_date'] = $activity->activity_end_date;
								$dataArr['status'] = $snapshot->status;
								$dataArr['requiredPercentage'] = $snapshot->requiredPercentage;
								array_push($activity_list, $dataArr);
							}
						}	
					}
				}
			}
		}
		//print_data($activity_list);
		
		$data['label_msg'] = $label_msg;
		$data['activity_list'] = $activity_list;
		$this->load->view('listing/HomeActivityListView',$data);
    }

	public function pro_fund_list() {
        $data = array();
		$cv_user_id = $this->session->userdata('cv_user_id');
		$activity_status = $this->uri->segment(3);
		$department_id = $segment_dpt = $this->uri->segment(4);
		$project_id = $segment_pro = $this->uri->segment(5);

		$more_cond="";
		if($department_id){
			$more_cond .= " AND tbl_project.project_department_id=$department_id";
		}
		if($project_id){
			$more_cond .= " AND tbl_project.project_id=$project_id";
		}
		
		//echo $pro_type; die;
		$pro_fund_list = [];
		$label_msg = "";
		$qur = "Select tbl_user_project.*,tbl_project.project_id,tbl_project.project_title,tbl_project.project_budget_cost, tbl_project.project_department_id, tbl_agency.agency_name FROM tbl_user_project
			LEFT JOIN tbl_project ON tbl_project.project_id = tbl_user_project.project_id
			LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id
			WHERE tbl_user_project.user_id=$cv_user_id AND tbl_project.project_status = 1 $more_cond GROUP BY tbl_user_project.project_id";
		$project = $this->CommonMdl->rawQueryObj($qur);
		if(!empty($project)){$i=0;
			foreach($project as $key => $project) {
				$project_id = $project->project_id;
				$dataArr['project_id'] = $project->project_id;
				$dataArr['project_title'] = $project->project_title;
				$dataArr['dpt_id'] = $project->project_department_id;
				$dataArr['dpt_name'] = $project->agency_name;
				$dataArr['fund_sanctioned'] = $project->project_budget_cost;
				$total_fund_released = 0;
				$total_fund_spent = 0;
				$fundRelease = $this->CommonMdl->rawQueryObj("SELECT SUM(donar_amount_donated) as total_fund_released FROM tbl_project_donar_agency_mapping WHERE project_id = $project_id");
				if(!empty($fundRelease) && (@$fundRelease[0]->total_fund_released)){
					$total_fund_released = ($total_fund_released+($fundRelease[0]->total_fund_released));
				}
				$fundSpent = $this->CommonMdl->rawQueryObj("SELECT SUM(release_amount) as total_fund_spent FROM tbl_project_invoice_donar_agency_payment_release WHERE project_id = $project_id");
				if(!empty($fundSpent) && (@$fundSpent[0]->total_fund_spent)){
					$total_fund_spent = ($total_fund_spent+($fundSpent[0]->total_fund_spent));
				}
				$dataArr['total_fund_released'] = $total_fund_released;
				$dataArr['total_fund_spent'] = $total_fund_spent;
				array_push($pro_fund_list, $dataArr);
			}
		}
		//print_data($pro_fund_list);
		
		$data['label_msg'] = $label_msg;
		$data['list_type'] = $activity_status;
		$data['pro_fund_list'] = $pro_fund_list;
		$this->load->view('listing/HomeProFundListView',$data);
    }

	// public function tpi_list() {
    //     $data = array();
	// 	$cv_user_id = $this->session->userdata('cv_user_id');
	// 	$tpi_status = $this->uri->segment(3);
	// 	$department_id = $segment_dpt = $this->uri->segment(4);
	// 	$project_id = $segment_pro = $this->uri->segment(5);

	// 	$more_cond="";
	// 	if($department_id){
	// 		$more_cond .= " AND tbl_project.project_department_id=$department_id";
	// 	}
	// 	if($project_id){
	// 		$more_cond .= " AND tbl_project.project_id=$project_id";
	// 	}
		
	// 	//echo $pro_type; die;
	// 	//echo $pro_type; die;
	// 	$tpi_list = [];
	// 	$label_msg = "";
	// 	$qur = "Select tbl_user_project.*,tbl_project.project_id,tbl_project.project_title,tbl_project.project_budget_cost, tbl_project.project_department_id, tbl_agency.agency_name FROM tbl_user_project
	// 		LEFT JOIN tbl_project ON tbl_project.project_id = tbl_user_project.project_id
	// 		LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id
	// 		WHERE tbl_user_project.user_id=$cv_user_id AND tbl_project.project_status = 1 $more_cond GROUP BY tbl_user_project.project_id";
	// 	$project = $this->CommonMdl->rawQueryObj($qur);
		
	// 	if(!empty($project)){$i=0;
	// 		foreach($project as $key => $project) {
	// 			$project_id = $project->project_id;
	// 			$tpiDetail = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_tpi WHERE is_delete=0 AND project_id = $project_id");
	// 			if(!empty($tpiDetail)){
	// 				foreach($tpiDetail as $datVal){
						
	// 					$tpi_id = $datVal->tpi_id;
	// 					$tpiObrDetail = $this->CommonMdl->rawQueryObj("SELECT tpi_observation_id FROM tbl_tpi_observation WHERE is_delete=0 AND tpi_id = $tpi_id");
	// 					// if(!empty($tpiObrDetail)){
	// 						$status = '';
	// 						if($datVal->inspection_status ==1){ $status = 'In-progress'; }
	// 						if($datVal->inspection_status ==2){ $status = 'Completed'; }
	// 						if($datVal->inspection_status ==3){ $status = 'Completed'; }
	// 						if($datVal->inspection_status ==4){ $status = 'Delayed'; }
	// 						if($tpi_status == 'delayed' && $datVal->inspection_status ==4 && count($tpiObrDetail)>0) {
	// 							$dataArr['project_id'] = $project->project_id;
	// 							$dataArr['project_title'] = $project->project_title;
	// 							$dataArr['dpt_id'] = $project->project_department_id;
	// 							$dataArr['dpt_name'] = $project->agency_name;
	// 							$dataArr['tpi_id'] = $datVal->tpi_id;
	// 							$dataArr['tpi_premises'] = $datVal->tpi_premises;
	// 							$dataArr['inspection_date'] = $datVal->inspection_date;
	// 							$dataArr['status'] = $status;
	// 							array_push($tpi_list, $dataArr);
	// 						}
	// 						if($tpi_status == 'in_progress' && $datVal->inspection_status == 1 && count($tpiObrDetail)>0) {
	// 							$dataArr['project_id'] = $project->project_id;
	// 							$dataArr['project_title'] = $project->project_title;
	// 							$dataArr['dpt_id'] = $project->project_department_id;
	// 							$dataArr['dpt_name'] = $project->agency_name;
	// 							$dataArr['tpi_id'] = $datVal->tpi_id;
	// 							$dataArr['tpi_premises'] = $datVal->tpi_premises;
	// 							$dataArr['inspection_date'] = $datVal->inspection_date;
	// 							$dataArr['status'] = $status;
	// 							array_push($tpi_list, $dataArr);
	// 						}
	// 						if($tpi_status == 'completed' && ($datVal->inspection_status ==2 || $datVal->inspection_status ==3) && count($tpiObrDetail)>0) {
	// 							$dataArr['project_id'] = $project->project_id;
	// 							$dataArr['project_title'] = $project->project_title;
	// 							$dataArr['dpt_id'] = $project->project_department_id;
	// 							$dataArr['dpt_name'] = $project->agency_name;
	// 							$dataArr['tpi_id'] = $datVal->tpi_id;
	// 							$dataArr['tpi_premises'] = $datVal->tpi_premises;
	// 							$dataArr['inspection_date'] = $datVal->inspection_date;
	// 							$dataArr['status'] = $status;
	// 							array_push($tpi_list, $dataArr);
	// 						}
	// 						if($tpi_status == 'total_observation' && count($tpiObrDetail)>0) {
	// 							$dataArr['project_id'] = $project->project_id;
	// 							$dataArr['project_title'] = $project->project_title;
	// 							$dataArr['dpt_id'] = $project->project_department_id;
	// 							$dataArr['dpt_name'] = $project->agency_name;
	// 							$dataArr['tpi_id'] = $datVal->tpi_id;
	// 							$dataArr['tpi_premises'] = $datVal->tpi_premises;
	// 							$dataArr['inspection_date'] = $datVal->inspection_date;
	// 							$dataArr['status'] = $status;
	// 							array_push($tpi_list, $dataArr);
	// 						}
	// 						if($tpi_status == 'total_tpi') {
	// 							$dataArr['project_id'] = $project->project_id;
	// 							$dataArr['project_title'] = $project->project_title;
	// 							$dataArr['dpt_id'] = $project->project_department_id;
	// 							$dataArr['dpt_name'] = $project->agency_name;
	// 							$dataArr['tpi_id'] = $datVal->tpi_id;
	// 							$dataArr['tpi_premises'] = $datVal->tpi_premises;
	// 							$dataArr['inspection_date'] = $datVal->inspection_date;
	// 							$dataArr['status'] = $status;
	// 							array_push($tpi_list, $dataArr);
	// 						}
	// 					//}
	
	// 				}
	// 			}
	// 		}
	// 	}
	// 	// print_data($tpi_list);
		
	// 	$data['label_msg'] = $label_msg;
	// 	$data['tpi_list'] = $tpi_list;
	// 	$this->load->view('listing/HomeTpiListView',$data);
    // }
	public function tpi_list() {
        $data = array();
		$cv_user_id = $this->session->userdata('cv_user_id');
		$tpi_status = $this->uri->segment(3);
		$department_id = $segment_dpt = $this->uri->segment(4);
		$project_id = $segment_pro = $this->uri->segment(5);

		$more_cond="";
		if($department_id){
			$more_cond .= " AND tbl_project.project_department_id=$department_id";
		}
		if($project_id){
			$more_cond .= " AND tbl_project.project_id=$project_id";
		}
		
		$tpi_list = [];
		$label_msg = "";
		$qur = "Select tbl_user_project.*,tbl_project.project_id,tbl_project.project_title,tbl_project.project_budget_cost, tbl_project.project_department_id, tbl_agency.agency_name FROM tbl_user_project
			LEFT JOIN tbl_project ON tbl_project.project_id = tbl_user_project.project_id
			LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id
			WHERE tbl_user_project.user_id=$cv_user_id AND tbl_project.project_status = 1 $more_cond GROUP BY tbl_user_project.project_id";
		$project = $this->CommonMdl->rawQueryObj($qur);
		
		if(!empty($project)){$i=0;
			foreach($project as $key => $project) {
				$project_id = $project->project_id;
			  
				$tpiDetail = $this->CommonMdl->rawQueryObj("SELECT * FROM tbl_tpi WHERE is_delete=0 AND project_id = $project_id");
				if(!empty($tpiDetail)){
					foreach($tpiDetail as $datVal){
						
						$tpi_id = $datVal->tpi_id;
						$status = '';
						if($datVal->inspection_status ==1){ $status = 'In-progress'; }
						if($datVal->inspection_status ==2){ $status = 'Completed By Department'; }
						if($datVal->inspection_status ==5){ $status = 'Complaint'; }

						if($tpi_status == 'total_tpi') {
							$dataArr['project_id'] = $project->project_id;
							$dataArr['project_title'] = $project->project_title;
							$dataArr['dpt_id'] = $project->project_department_id;
							$dataArr['dpt_name'] = $project->agency_name;
							$dataArr['tpi_id'] = $datVal->tpi_id;
							$dataArr['tpi_premises'] = $datVal->tpi_premises;
							$dataArr['inspection_date'] = $datVal->inspection_date;
							$dataArr['status'] = $status;
							array_push($tpi_list, $dataArr);
						}
						if($tpi_status == 'total_dev_ident' && ($datVal->deviation_identified=='1'))  {
							$dataArr['project_id'] = $project->project_id;
							$dataArr['project_title'] = $project->project_title;
							$dataArr['dpt_id'] = $project->project_department_id;
							$dataArr['dpt_name'] = $project->agency_name;
							$dataArr['tpi_id'] = $datVal->tpi_id;
							$dataArr['tpi_premises'] = $datVal->tpi_premises;
							$dataArr['inspection_date'] = $datVal->inspection_date;
							$dataArr['status'] = $status;
							array_push($tpi_list, $dataArr);
						}
						
						$tpiObrDetail = $this->CommonMdl->rawQueryObj("SELECT tpi_observation_id, observation_status,response_time,created_on FROM tbl_tpi_observation WHERE is_delete=0 AND tpi_id = $tpi_id");
						if(!empty($tpiObrDetail)){
								if($tpi_status == 'total_observation' && count($tpiObrDetail)>0) {
									$dataArr['project_id'] = $project->project_id;
									$dataArr['project_title'] = $project->project_title;
									$dataArr['dpt_id'] = $project->project_department_id;
									$dataArr['dpt_name'] = $project->agency_name;
									$dataArr['tpi_id'] = $datVal->tpi_id;
									$dataArr['tpi_premises'] = $datVal->tpi_premises;
									$dataArr['inspection_date'] = $datVal->inspection_date;
									$dataArr['status'] = $status;
									array_push($tpi_list, $dataArr);
								}
								foreach($tpiObrDetail as $obserVal){
									$current_date = strtotime(date('Y-m-d'));	
									$in_days =  $obserVal->response_time;
									$created_on = $obserVal->created_on;
									$calculated_completion_date = strtotime($created_on. ' + '.$in_days.' days');
									if($tpi_status == 'action_taken' && count($tpiObrDetail)>0 && $obserVal->observation_status == 2) {
										$dataArr['project_id'] = $project->project_id;
										$dataArr['project_title'] = $project->project_title;
										$dataArr['dpt_id'] = $project->project_department_id;
										$dataArr['dpt_name'] = $project->agency_name;
										$dataArr['tpi_id'] = $datVal->tpi_id;
										$dataArr['tpi_premises'] = $datVal->tpi_premises;
										$dataArr['inspection_date'] = $datVal->inspection_date;
										$dataArr['status'] = $status;
										array_push($tpi_list, $dataArr);
									}
									if($tpi_status == 'complaint' && count($tpiObrDetail)>0 && $obserVal->observation_status == 3) {
										$dataArr['project_id'] = $project->project_id;
										$dataArr['project_title'] = $project->project_title;
										$dataArr['dpt_id'] = $project->project_department_id;
										$dataArr['dpt_name'] = $project->agency_name;
										$dataArr['tpi_id'] = $datVal->tpi_id;
										$dataArr['tpi_premises'] = $datVal->tpi_premises;
										$dataArr['inspection_date'] = $datVal->inspection_date;
										$dataArr['status'] = $status;
										array_push($tpi_list, $dataArr);
									}
									if($tpi_status == 'delayed' && count($tpiObrDetail)>0 && ($current_date > $calculated_completion_date) && ($obserVal->observation_status == 1)) {
										$dataArr['project_id'] = $project->project_id;
										$dataArr['project_title'] = $project->project_title;
										$dataArr['dpt_id'] = $project->project_department_id;
										$dataArr['dpt_name'] = $project->agency_name;
										$dataArr['tpi_id'] = $datVal->tpi_id;
										$dataArr['tpi_premises'] = $datVal->tpi_premises;
										$dataArr['inspection_date'] = $datVal->inspection_date;
										$dataArr['status'] = $status;
										array_push($tpi_list, $dataArr);
									}	
									
									if($tpi_status == 'on_time' && count($tpiObrDetail)>0 && ($obserVal->observation_status == 1 && ($current_date <= $calculated_completion_date))) {
										$dataArr['project_id'] = $project->project_id;
										$dataArr['project_title'] = $project->project_title;
										$dataArr['dpt_id'] = $project->project_department_id;
										$dataArr['dpt_name'] = $project->agency_name;
										$dataArr['tpi_id'] = $datVal->tpi_id;
										$dataArr['tpi_premises'] = $datVal->tpi_premises;
										$dataArr['inspection_date'] = $datVal->inspection_date;
										$dataArr['status'] = $status;
										array_push($tpi_list, $dataArr);
									}

								}			
						}		
					   
					}
				}
			}
		}
		// print_data($tpi_list);
		// die();
		
		$data['label_msg'] = $label_msg;
		$data['tpi_list'] = $tpi_list;
		$this->load->view('listing/HomeTpiListView',$data);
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
                    $total_activites_days = $total_activites_days + getDaysBetween2Dates(date('Y-m-d', @strtotime($startD)), date('Y-m-d', @strtotime($endD)));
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
                    // if(@strtotime($task->task_end_date)<@strtotime(date('Y-m-d'))){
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
                } else if ($avgWeightageProgress < 100 && (@strtotime($endD) < @strtotime($current_date))) {
                    $currentTaskStatus = "delayed";
                    $color = getStatusColor("delayed");
                    //array_push($activityData['delayed'], $stage);
                } else if ($avgWeightageProgress == 0 && (@strtotime($startD) > @strtotime($current_date))) {
                    $currentTaskStatus = "notstart";
                    $color = getStatusColor("notstart");
                    //array_push($activityData['notstart'], $stage);
                } else if ($avgWeightageProgress < 100 && (@strtotime($endD) >= @strtotime($current_date))) {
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
                    $expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date . ' + ' . $taskDelayedBy . ' days'));
                } else {
                    // $expectedEndDateLabel = "Expected End Date :";
                    //$expectedEndDateValue = Date('M j, Y', $taskData['maxDelayedBy'])."<br/>";
                    $expectedEndDateLabel = "Expected End Date :";
                    if (@strtotime($project->project_completion_date) < $maxDelayedBy) {
                        $expectedEndDateValue = Date('M j, Y', $maxDelayedBy);
                    } else {
                        $expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date));
                    }
                }
            } else {
                $delayedByLabel = "Ahead by :";
                $taskDelayedBy = ($taskDelayedBy != 0) ? $taskDelayedBy * (-1) : $taskDelayedBy;
                $unit = " days<br/>";
                $expectedEndDateLabel = "Expected End Date :";
                $expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date . ' - ' . $taskDelayedBy . ' days'));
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
            } else if ($avgWeightageProgress < 100 && (@strtotime($project->project_completion_date) < @strtotime($current_date))) {
                $currentTaskStatus = "delayed";
                $color = getStatusColor("delayed");
            } else if ($avgWeightageProgress == 0 && (@strtotime($project->project_start_date) > @strtotime($current_date))) {
                $currentTaskStatus = "notstart";
                $color = getStatusColor("notstart");
                // $expectedEndDateLabel = "Expected End Date : ";
                // $expectedEndDateValue = Date('M j, Y', @strtotime($project->project_completion_date));
                $expectedEndDateValue = "";
                $expectedEndDateLabel = "";
            } else if ($avgWeightageProgress < 100 && (@strtotime($project->project_start_date) >= @strtotime($current_date))) {
                $currentTaskStatus = "ontime";
                $color = getStatusColor("ontime");
            } else if($avgWeightageProgress < 100 && $avgWeightageProgress > 0 && $avgWeightageProgress >= $requiredPercentage){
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
            $text = $per . "% (Start: " . date('M j,Y', @strtotime($project->project_start_date)) . ",  End Date: " . date('M j,Y', @strtotime($project->project_completion_date)) . ')';
            $dataArray = array(
                "p_id" => $project->project_id,
                "hasAccess" => (in_array($project->project_id, $finalUserProject)) ? 1 : 0,
                "name" => $project->project_title,
                "start" => @strtotime($project->project_start_date),
                "end" => @strtotime($project->project_completion_date),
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

	public function activityImages(){
		$project_id = $this->uri->segment(3);
		$data['selected'] = $project_id;
		$data['projects'] = $this->CommonMdl->getResult('tbl_project','*', ['project_status' => 1]);
		if($project_id){
			$data['activities'] = [];
			$activities = $this->CommonMdl->getResult('tbl_task_activity_image_log','*', ['project_id' => $project_id]);
			foreach ($activities as $key => $activity) {
				$project = $this->CommonMdl->getRow('tbl_project','*', ['project_id' => $activity->project_id]);
				$task = $this->CommonMdl->getRow('tbl_project_task','*', ['project_task_id' => $activity->project_task_id]);
				//print_data($task);
				$act = $this->CommonMdl->getRow('tbl_project_task_activity','*', ['project_task_activity_id' => $activity->project_task_activity_id]);
				$activity->project_title = $project->project_title;
				$activity->task_title = $task->task_title;
				$activity->activity_title = $act->activity_title;
				array_push($data['activities'], $activity);
			}
			$ids = [];
			$activitiesIds = $this->CommonMdl->getResult('tbl_project_task_activity','*', ['project_id' => $project_id]);
			foreach ($activitiesIds as $key => $activitiesIds) {
				array_push($ids, $activitiesIds->project_task_activity_id);
			}
			$ids = '(' . implode(',', $ids) .')';
			$data['deletedImages'] = [];
			$sql = "SELECT * FROM `tbl_observation_history` WHERE `message` LIKE '%deleted Image%' AND project_task_activity_id IN ".$ids;
			$records = $this->CustomMdl->rawQuery($sql);
			foreach ($records as $key => $record) {
				$activity = $this->CommonMdl->getRow('tbl_project_task_activity','*', ['project_task_activity_id' => $record['project_task_activity_id']]);
				$project = $this->CommonMdl->getRow('tbl_project','*', ['project_id' => $activity->project_id]);
				$task = $this->CommonMdl->getRow('tbl_project_task','*', ['project_task_id' => $activity->project_task_id]);
				$activity->project_title = $project->project_title;
				$activity->task_title = $task->task_title;
				$activity->activity_title = $act->activity_title;
				$activity->message = $record['message'];
				$activity->created_on = $record['created_on'];
				array_push($data['deletedImages'], $activity);
			}
			

		}else{
			$data['activities'] = [];
			$activities = $this->CommonMdl->getResult('tbl_task_activity_image_log');
			foreach ($activities as $key => $activity) {
				$project = $this->CommonMdl->getRow('tbl_project','*', ['project_id' => $activity->project_id]);
				$task = $this->CommonMdl->getRow('tbl_project_task','*', ['project_task_id' => $activity->project_task_id]);
				//print_data($task);
				$act = $this->CommonMdl->getRow('tbl_project_task_activity','*', ['project_task_activity_id' => $activity->project_task_activity_id]);
				$activity->project_title = $project->project_title;
				$activity->task_title = $task->task_title;
				$activity->activity_title = $act->activity_title;
				array_push($data['activities'], $activity);
			}
		}
		$this->load->view('ActivityImageView',$data);
		


	}

}

?>