<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class FundDemand extends MY_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('cv_user_id')) {
          redirect('login');
        }
        isUserLoggedIn();
        $this->load->model('CustomMdl');
    }

    // Add Allotment Form
    public function FundDemandList() {
       $whereCondi = '';
       $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');

		 $accessMenu = userPermissionAllMenue();

		if ($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1 ||  $accessMenu->demand_view_demand_summary == 1 || $accessMenu->edit_process_demand == 1 ||  $accessMenu->delete_raised_demand == 1 ||  $accessMenu->view_demand == 1) {

		}else{
			redirect($_SERVER['HTTP_REFERER']);
		}



		if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207'){
        	//$whereCondi .= " AND agency_id = $user_agency_Id AND agency_status = 1";
		}
		$sqlUserProject = "SELECT * FROM tbl_agency  WHERE  1  $whereCondi ORDER BY agency_name ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

		$this->db->select("p.project_title, p.project_id");
		$this->db->from("tbl_user_project up");
		$this->db->join("tbl_project p", "p.project_id = up.project_id");
		$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
		$this->db->where("up.user_id", $userId);
		$this->db->where("FIND_IN_SET(223, p.budget_type) !=", 0, false);

		$this->db->where("up.allowed_status", 1);
		if ($userId != 1) $this->db->where("p.project_status", 1);

	//	if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') $this->db->where("p.project_department_id", $user_agency_Id);
		$this->db->group_by("p.project_id");
		$data['projects'] = $this->db->get()->result();


		$this->db->select("a.agency_name, a.agency_id");
		$this->db->from("tbl_user_project up");
		$this->db->join("tbl_project p", "p.project_id = up.project_id");
		$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
		$this->db->where("up.user_id", $userId);
		$this->db->where("up.allowed_status", 1);
		if ($userId != 1) $this->db->where("p.project_status", 1);
		if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') $this->db->where("p.executing_agency_id", $user_agency_Id);
		$this->db->group_by("p.executing_agency_id");
		$data['agency'] = $this->db->get()->result();

		$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND  agency_id = 207 order by agency_name asc");

		$this->db->select("
			tbl_fund_demand.*,
			ag.agency_name as department_name,
			a.agency_name,
			tbl_user.user_full_name,
			tbl_user.user_name,
			tbl_user.user_designation,
			processBy.user_full_name as process_by_name,
			processBy.user_name as process_by_last_name,
			processBy.user_designation as process_by_designation,
			fromDep.agency_name as requestFrom
		");
		$this->db->from("tbl_fund_demand");
		$this->db->join("tbl_agency ag", "ag.agency_id = tbl_fund_demand.department_id");
		$this->db->join("tbl_agency a", "a.agency_id = tbl_fund_demand.executive_agency_id", "left");
		$this->db->join("tbl_agency fromDep", "fromDep.agency_id = tbl_fund_demand.requesting_from_department", "left");
		$this->db->join("tbl_user", "tbl_user.user_id = tbl_fund_demand.demand_raised_by", "left");
		$this->db->join("tbl_user processBy", "processBy.user_id = tbl_fund_demand.processing_by", "left");

		if ($accessMenu->raised_demand == 1 && $accessMenu->process_demand != 1 && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->where("tbl_fund_demand.demand_raised_by", $userId);

		} else if ($accessMenu->raised_demand != 1 && $accessMenu->process_demand == 1 && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->where("tbl_fund_demand.requesting_from_department", $user_agency_Id);

		} else if (($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1) && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->group_start();
			$this->db->where("tbl_fund_demand.demand_raised_by", $userId);
			$this->db->or_where("tbl_fund_demand.requesting_from_department", $user_agency_Id);
			$this->db->group_end();

		} else if (($accessMenu->delete_raised_demand == 1 || $accessMenu->demand_view_demand_summary == 1) && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->group_start();
			$this->db->where("tbl_fund_demand.demand_raised_by", $userId);
			$this->db->or_where("tbl_fund_demand.requesting_from_department", $user_agency_Id);
			$this->db->group_end();
		}

		$this->db->where('tbl_fund_demand.is_deleted', 0);
		$this->db->order_by("tbl_fund_demand.id", 'DESC');
		$data['DemandList'] = $this->db->get()->result();

		// Variables for Project Amount (Type = 1)
			$projectCount = 0;
			$projectTotalDemand = 0;
			$projectTotalProcess = 0;
			$projectTotalSurrender = 0;

			// Variables for LA Amount (Type = 2)
			$laCount = 0;
			$laTotalDemand = 0;
			$laTotalProcess = 0;
			$laTotalSurrender = 0;

			foreach ($data['DemandList'] as $DPAmountData) {
				if ($DPAmountData->project_amount_type == 1) {
					// Project Amount calculations
					$projectCount++;
					$projectTotalDemand    += $DPAmountData->demand_amount;
					$projectTotalProcess   += $DPAmountData->processed_amt;
					$projectTotalSurrender += $DPAmountData->surrender_amt;
				} else if ($DPAmountData->project_amount_type == 2) {
					// LA Amount calculations
					$laCount++;
					$laTotalDemand    += $DPAmountData->demand_amount;
					$laTotalProcess   += $DPAmountData->processed_amt;
					$laTotalSurrender += $DPAmountData->surrender_amt;
				}
			}

			// Data Array me assign karein taaki View me access ho sake
			$data['projectCount']          = $projectCount;
			$data['projectTotalDemand']    = $projectTotalDemand;
			$data['projectTotalProcess']   = $projectTotalProcess;
			$data['projectTotalSurrender'] = $projectTotalSurrender;
			$data['projectPendingProcess'] = $projectTotalDemand - $projectTotalProcess;

			$data['laCount']          = $laCount;
			$data['laTotalDemand']    = $laTotalDemand;
			$data['laTotalProcess']   = $laTotalProcess;
			$data['laTotalSurrender'] = $laTotalSurrender;
			$data['laPendingProcess'] = $laTotalDemand - $laTotalProcess;





		$data['admin_userId'] = $userId;
		if($accessMenu->process_demand == 1 || $userId == 1 || $user_agency_Id=='222' || $user_agency_Id=='207'){
			$this->db->select("tbl_fund_demand.*");
			$this->db->from("tbl_fund_demand");
			//if($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') $this->db->where("tbl_fund_demand.requesting_from_department", $user_agency_Id);
			$this->db->where('tbl_fund_demand.is_deleted', 0);
			$this->db->where('tbl_fund_demand.status', 1);
			$this->db->order_by("tbl_fund_demand.id", 'DESC');
			$data['DemandListId'] = $this->db->get()->result();
		}

		    $totalDemand = 0;
			$totalProcess = 0;
			$totalSurrender = 0;
			$totalPendingProcess = 0;

			 foreach($data['DemandList'] as $DPAmountData){
				$totalDemand  += $DPAmountData->demand_amount;
				$totalProcess += $DPAmountData->processed_amt;
				$totalSurrender += $DPAmountData->surrender_amt;
			}

			$data['totalDemand'] = $totalDemand;
            $data['totalProcess'] = $totalProcess;
            $data['totalSurrender'] = $totalSurrender;
            $data['totalPendingProcess'] = $totalDemand-$totalProcess;




			$groupedData = [];

			foreach ($data['DemandList'] as $row) {
				$fy = $row->financial_year ?: 'NA';
				if (!isset($groupedData[$fy])) {
					$groupedData[$fy] = [
						'total_demand_amount'  => 0,
						'total_process_amount' => 0,
						'total_pending_amount' => 0,
						'total_surrender_amount' => 0,
					];
				}


				$demand  = (float) $row->demand_amount;
				$process = (float) ($row->processed_amt ?? 0);
				$pending = $demand - $process;
				$surrender =(float) $row->surrender_amt;

				$groupedData[$fy]['total_demand_amount']  += $demand;
				$groupedData[$fy]['total_process_amount'] += $process;
				$groupedData[$fy]['total_pending_amount'] += $pending;
				$groupedData[$fy]['total_surrender_amount'] += $surrender;
			}

			uksort($groupedData, function ($a, $b) {
				if ($a === 'NA') return 1;
				if ($b === 'NA') return -1;
				return (int)substr($a, 0, 4) <=> (int)substr($b, 0, 4);
			});

			// Final arrays for chart
			$categories = [];
			$demandArr  = [];
			$processArr = [];
			$pendingArr = [];

			foreach ($groupedData as $fy => $row) {
				  if (!empty($fy) && strtoupper($fy) !== 'NA') {
					$categories[] = 'FY ' . $fy;
					$demandArr[]  = round($row['total_demand_amount'], 2);
					$processArr[] = round($row['total_process_amount'], 2);
					$pendingArr[] = round($row['total_pending_amount'], 2);
				 }
			}


		

                    // --- Send to View ---
                $data['categories'] = $categories;
                $data['demandArr'] = $demandArr;
                $data['processArr'] = $processArr;
                $data['pendingArr'] = $pendingArr;






        $this->load->view('fund-demand/fund-demand-list',$data);
    }


	public function get_project_list() {
       $whereCondi = '';
       $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');

		$dpt_id = $this->input->post('dpt_id');

		$this->db->select("p.project_title, p.project_id");
		$this->db->from("tbl_user_project up");
		$this->db->join("tbl_project p", "p.project_id = up.project_id");
		// $this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
		$this->db->where("up.user_id", $userId);
		$this->db->where("up.allowed_status", 1);
		$this->db->where("p.project_status", 1);
		$this->db->group_start()
         ->where('p.project_department_id', $dpt_id)
         ->or_where('p.executing_agency_id', $dpt_id)
         ->group_end();
		$this->db->group_by("p.project_id");
		$projectArr = $this->db->get()->result();
		// echo $this->db->last_query();
		// die;

		if(!empty($projectArr)){
			$html = '<option value="">Select Project</option>';
			foreach($projectArr as $dataVal){
				$dataVal = (object)$dataVal;
				$html .= '<li class="procls" data-pro_id="'. $dataVal->project_id .'"><a href="javascript:void(0)">'. $dataVal->project_title .'</a></li>';
				$html .= '<option value="'. $dataVal->project_id .'">'. $dataVal->project_title .'</option>';

			}
		}else{
			$html = '<option value="">Project not found </option>';
		}

		$html .= '';
		echo $html;


    }

	public function ProcessFundDemandList() {
       $whereCondi = '';
       $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');


        $whereCondi .= " AND agency_id = $user_agency_Id AND agency_status = 1";
		$sqlUserProject = "SELECT * FROM tbl_agency  WHERE  1  $whereCondi ORDER BY agency_name ASC";
        $data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

		$this->db->select("p.project_title, p.project_id");
		$this->db->from("tbl_user_project up");
		$this->db->join("tbl_project p", "p.project_id = up.project_id");
		$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
		$this->db->where("up.user_id", $userId);
		$this->db->where("up.allowed_status", 1);
		if ($userId != 1) $this->db->where("p.project_status", 1);
		$this->db->where("p.project_department_id", $user_agency_Id);
		$this->db->group_by("p.project_id");
		$data['projects'] = $this->db->get()->result();


		$this->db->select("a.agency_name, a.agency_id");
		$this->db->from("tbl_user_project up");
		$this->db->join("tbl_project p", "p.project_id = up.project_id");
		$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
		$this->db->where("up.user_id", $userId);
		$this->db->where("up.allowed_status", 1);
		if ($userId != 1) $this->db->where("p.project_status", 1);
		$this->db->where("p.project_department_id", $user_agency_Id);
		$this->db->group_by("p.executing_agency_id");
		$data['agency'] = $this->db->get()->result();

		$data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 order by agency_name asc");


		$this->db->select("tbl_fund_demand.*, ag.agency_name as department_name, a.agency_name, tbl_user.user_full_name, tbl_user.user_name, tbl_user.user_designation, processBy.user_full_name as process_by_name, processBy.user_name as process_by_last_name, processBy.user_designation as process_by_designation ,fromDep.agency_name as requestFrom");
		$this->db->from("tbl_fund_demand");
		$this->db->join("tbl_agency ag", "ag.agency_id = tbl_fund_demand.department_id");
		$this->db->join("tbl_agency a", "a.agency_id = tbl_fund_demand.executive_agency_id", "left");
		$this->db->join("tbl_agency fromDep", "fromDep.agency_id = tbl_fund_demand.requesting_from_department", "left");
		$this->db->join("tbl_user", "tbl_user.user_id = tbl_fund_demand.demand_raised_by", "left");
		$this->db->join("tbl_user processBy", "processBy.user_id = tbl_fund_demand.processing_by", "left");
		if($userId!=1){
		$this->db->where("tbl_fund_demand.requesting_from_department", $user_agency_Id);
		}
		$this->db->where('tbl_fund_demand.is_deleted', 0);
		$this->db->order_by("tbl_fund_demand.id", 'DESC');
		$data['DemandList'] = $this->db->get()->result();
		$data['admin_userId'] = $userId;

		$this->db->select("tbl_fund_demand.*");
		$this->db->from("tbl_fund_demand");
		$this->db->where("tbl_fund_demand.requesting_from_department", $user_agency_Id);
		$this->db->where('tbl_fund_demand.is_deleted', 0);
		$this->db->where('tbl_fund_demand.status', 1);
		$this->db->order_by("tbl_fund_demand.id", 'DESC');
		$data['DemandListId'] = $this->db->get()->result();



        $this->load->view('fund-demand/fund-demand-list',$data);
    }



	public function fundExportExcel($return_type = 'json_html')
	{
		$userId         = $this->session->userdata('cv_user_id');
		$user_agency_Id = $this->session->userdata('cv_agency_id');
		$accessMenu = userPermissionAllMenue();

		$this->db->select("
			tbl_fund_demand.*,
			ag.agency_name as department_name,
			a.agency_name,
			tbl_user.user_full_name,
			tbl_user.user_name,
			tbl_user.user_designation,
			processBy.user_full_name as process_by_name,
			processBy.user_name as process_by_last_name,
			processBy.user_designation as process_by_designation,
			fromDep.agency_name as requestFrom
		");
		$this->db->from("tbl_fund_demand");
		$this->db->join("tbl_agency ag", "ag.agency_id = tbl_fund_demand.department_id");
		$this->db->join("tbl_agency a", "a.agency_id = tbl_fund_demand.executive_agency_id", "left");
		$this->db->join("tbl_agency fromDep", "fromDep.agency_id = tbl_fund_demand.requesting_from_department", "left");
		$this->db->join("tbl_user", "tbl_user.user_id = tbl_fund_demand.demand_raised_by", "left");
		$this->db->join("tbl_user processBy", "processBy.user_id = tbl_fund_demand.processing_by", "left");

		if ($accessMenu->raised_demand == 1 && $accessMenu->process_demand != 1 && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->where("tbl_fund_demand.demand_raised_by", $userId);

		} else if ($accessMenu->raised_demand != 1 && $accessMenu->process_demand == 1 && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->where("tbl_fund_demand.requesting_from_department", $user_agency_Id);

		} else if (($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1) && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->group_start();
			$this->db->where("tbl_fund_demand.demand_raised_by", $userId);
			$this->db->or_where("tbl_fund_demand.requesting_from_department", $user_agency_Id);
			$this->db->group_end();

		} else if (($accessMenu->delete_raised_demand == 1 || $accessMenu->demand_view_demand_summary == 1) && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->group_start();
			$this->db->where("tbl_fund_demand.demand_raised_by", $userId);
			$this->db->or_where("tbl_fund_demand.requesting_from_department", $user_agency_Id);
			$this->db->group_end();
		}

		$this->db->where('tbl_fund_demand.is_deleted', 0);
		$this->db->order_by("tbl_fund_demand.id", 'DESC');
		$DemandList = $this->db->get()->result();




		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');

		$columArr = range('A', 'AA');
		$columArr = array_merge($columArr, ['AA','AB','AC','AD']); // extend for safety

		// $sheet->setCellValue('A1', 'S No.');
		// $sheet->setCellValue('A1', 'Amount Type');
		// $sheet->setCellValue('B1', 'Demand ID'); // fixed syntax
		// $sheet->setCellValue('C1', 'Department');
		// $sheet->setCellValue('D1', 'Agency');
		// $sheet->setCellValue('E1', 'No. of Projects');
		// $sheet->setCellValue('F1', 'Demand Amt (INR)');
		// $sheet->setCellValue('G1', 'Financial Year');
		// $sheet->setCellValue('H1', 'Demand Date');
		// $sheet->setCellValue('I1', 'Demand Letter Ref No.');
		// $sheet->setCellValue('J1', 'Remarks');
		// $sheet->setCellValue('K1', 'Creation Date');
		// $sheet->setCellValue('L1', 'Raised By');
		// $sheet->setCellValue('M1', 'Addressed To');
		// $sheet->setCellValue('N1', 'Requesting From');
		// $sheet->setCellValue('O1', 'Letter Ref No');
		// $sheet->setCellValue('P1', 'Processed Amt (INR)');
		// $sheet->setCellValue('Q1', 'Processed Remarks');
		// $sheet->setCellValue('R1', 'Processed By');
		// $sheet->setCellValue('S1', 'Processing Date');
		// $sheet->setCellValue('T1', 'Status');

		$sheet->setCellValue('A1', 'S No.');
		$sheet->setCellValue('B1', 'Amount Type');
		$sheet->setCellValue('C1', 'Demand ID');
		$sheet->setCellValue('D1', 'Department');
		$sheet->setCellValue('E1', 'Agency');
		$sheet->setCellValue('F1', 'No. of Projects');
		$sheet->setCellValue('G1', 'Demand Amt (INR)');
		$sheet->setCellValue('H1', 'Financial Year');
		$sheet->setCellValue('I1', 'Demand Date');
		$sheet->setCellValue('J1', 'Demand Letter Ref No.');
		$sheet->setCellValue('K1', 'Remarks');
		$sheet->setCellValue('L1', 'Creation Date');
		$sheet->setCellValue('M1', 'Raised By');
		$sheet->setCellValue('N1', 'Addressed To');
		$sheet->setCellValue('O1', 'Requesting From');
		$sheet->setCellValue('P1', 'Letter Ref No');
		$sheet->setCellValue('Q1', 'Processed Amt (INR)');
		$sheet->setCellValue('R1', 'Processed Remarks');
		$sheet->setCellValue('S1', 'Processed By');
		$sheet->setCellValue('T1', 'Processing Date');
		// --- NAYE COLUMNS PROCESSING DATE KE BAAD ADD KIYE HAIN ---
		$sheet->setCellValue('U1', 'Surrender Amt (INR)'); // U1 par Surrender Amount
		$sheet->setCellValue('V1', 'Surrender Date');       // V1 par Surrender Date
		$sheet->setCellValue('W1', 'Status');               // Status ab W1 par shift ho gaya hai

		$sheet->getStyle("A1:T1")->getFont()->setBold(true);
		$sheet->getStyle('A1:T1')->getFill()
			->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
			->getStartColor()->setARGB('80F5CAAC');
		$sheet->getStyle('A1:T1')->getAlignment()
			->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		$rowNo = 1;





		if (!empty($DemandList)) {
			$i = 0;
			foreach ($DemandList as $demandRow) {
					$rowNo++;
					$i++;

					$count = !empty($demandRow->project_id)?count(explode(",",$demandRow->project_id)):'Not Selected';

					// $sheet->setCellValue("A$rowNo", $i);
					// $sheet->setCellValue("B$rowNo", $demandRow->demand_id);
					// $sheet->setCellValue("C$rowNo", $demandRow->department_name);
					// $sheet->setCellValue("D$rowNo", $demandRow->agency_name);
					// $sheet->setCellValue("E$rowNo", $count);
					// $sheet->setCellValue("F$rowNo", $demandRow->demand_amount);
					// $sheet->setCellValue("G$rowNo", $demandRow->financial_year);
					// $sheet->setCellValue("H$rowNo", date("d M Y H:i:s", strtotime($demandRow->letter_date)));
					// $sheet->setCellValue("I$rowNo", $demandRow->demand_letter_no);
					// $sheet->setCellValue("J$rowNo", $demandRow->demand_remarks);

					// $sheet->setCellValue("K$rowNo", date("d M Y H:i:s", strtotime($demandRow->created_at)));
					// $sheet->setCellValue("L$rowNo", $demandRow->user_full_name." ".$demandRow->user_name);
					// $sheet->setCellValue("M$rowNo", $demandRow->letter_addressed_to);
					// $sheet->setCellValue("N$rowNo", $demandRow->requestFrom);
					// $sheet->setCellValue("O$rowNo", $demandRow->processing_letter_ref_no);
					// $sheet->setCellValue("P$rowNo", $demandRow->processed_amt);
					// $sheet->setCellValue("Q$rowNo", $demandRow->processed_remarks);
					// $sheet->setCellValue("R$rowNo", $demandRow->process_by_name." ".$demandRow->process_by_last_name);
					// $sheet->setCellValue("S$rowNo", !empty($demandRow->processed_at)?date("d M Y", strtotime($demandRow->processed_at)):'');
					// $sheet->setCellValue("T$rowNo", ($demandRow->status==2)?'Processed':'Demand Raised');

					$sheet->setCellValue("A$rowNo", $i);
					$amountTypeText = ($demandRow->project_amount_type == 1) ? 'Project Amount' : (($demandRow->project_amount_type == 2) ? 'LA Amount' : '-');
					$sheet->setCellValue("B$rowNo", $amountTypeText);
					$sheet->setCellValue("C$rowNo", $demandRow->demand_id);
					$sheet->setCellValue("D$rowNo", $demandRow->department_name);
					$sheet->setCellValue("E$rowNo", $demandRow->agency_name);
					$sheet->setCellValue("F$rowNo", $count);
					$sheet->setCellValue("G$rowNo", $demandRow->demand_amount);
					$sheet->setCellValue("H$rowNo", $demandRow->financial_year);
					$sheet->setCellValue("I$rowNo", !empty($demandRow->letter_date) ? date("d M Y H:i:s", strtotime($demandRow->letter_date)) : '');
					$sheet->setCellValue("J$rowNo", $demandRow->demand_letter_no);
					$sheet->setCellValue("K$rowNo", $demandRow->demand_remarks);

					$sheet->setCellValue("L$rowNo", !empty($demandRow->created_at) ? date("d M Y H:i:s", strtotime($demandRow->created_at)) : '');
					$sheet->setCellValue("M$rowNo", $demandRow->user_full_name." ".$demandRow->user_name);
					$sheet->setCellValue("N$rowNo", $demandRow->letter_addressed_to);
					$sheet->setCellValue("O$rowNo", $demandRow->requestFrom);
					$sheet->setCellValue("P$rowNo", $demandRow->processing_letter_ref_no);
					$sheet->setCellValue("Q$rowNo", $demandRow->processed_amt);
					$sheet->setCellValue("R$rowNo", $demandRow->processed_remarks);
					$sheet->setCellValue("S$rowNo", $demandRow->process_by_name." ".$demandRow->process_by_last_name);
					$sheet->setCellValue("T$rowNo", !empty($demandRow->processed_at) ? date("d M Y", strtotime($demandRow->processed_at)) : '');

					$sheet->setCellValue("U$rowNo", !empty($demandRow->surrender_amt) ? $demandRow->surrender_amt : 0);
					$sheet->setCellValue("V$rowNo", !empty($demandRow->surrender_date) ? date("d M Y", strtotime($demandRow->surrender_date)) : '-');

					$sheet->setCellValue("W$rowNo", ($demandRow->status == 2) ? 'Processed' : 'Demand Raised');

			}
		} else {

			$sheet->mergeCells('A2:T2');
			$sheet->setCellValue("A2", 'Data not found');
		}


		$styleArray = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					'color' => ['argb' => '000000'],
				],
			],
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:T$rowNo")->applyFromArray($styleArray);
		$spreadsheet->getActiveSheet()->getStyle("A1:T$rowNo")->getAlignment()
			->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$style_cell = [
		   'alignment' => [
			   'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
			   'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
		   ]
		];
		$spreadsheet->getActiveSheet()->getStyle("A1:T$rowNo")->applyFromArray($style_cell);

		foreach ($columArr as $col) {
			$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		}

		$fileName = "raised_fund_demand_list" . date('d_M_Y') . ".xlsx";
		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		$writer->save('php://output');

	}


	public function getFundDemandSummaryExcel()
	{

			$accessMenu = userPermissionAllMenue();
			$userId = $this->session->userdata('cv_user_id');
			$user_agency_Id = $this->session->userdata('cv_agency_id');
			$this->db->select("
				d.agency_name AS department_name,
				a.agency_name AS fund_rase_department,
				COUNT(fd.id) AS total_demands,
				SUM(fd.demand_amount) AS total_demand_amount,
				SUM(IFNULL(fd.processed_amt,0)) AS total_processed_amount,
				(SUM(fd.demand_amount) - SUM(IFNULL(fd.processed_amt,0))) AS pending_amount,
				COUNT(DISTINCT fd.executive_agency_id) AS total_agencies



			");
			$this->db->from("tbl_fund_demand fd");
			$this->db->join("tbl_agency d", "fd.requesting_from_department = d.agency_id", "left");
			$this->db->join("tbl_agency a", "fd.department_id = a.agency_id", "left");
			$this->db->where("fd.is_deleted", 0);



		if ($accessMenu->raised_demand == 1 && $accessMenu->process_demand != 1 && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->where("fd.demand_raised_by", $userId);

		} else if ($accessMenu->raised_demand != 1 && $accessMenu->process_demand == 1 && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->where("fd.requesting_from_department", $user_agency_Id);

		} else if (($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1) && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->group_start();
			$this->db->where("fd.demand_raised_by", $userId);
			$this->db->or_where("fd.requesting_from_department", $user_agency_Id);
			$this->db->group_end();

		} else if (($accessMenu->delete_raised_demand == 1 || $accessMenu->demand_view_demand_summary == 1) && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
			$this->db->group_start();
			$this->db->where("fd.demand_raised_by", $userId);
			$this->db->or_where("fd.requesting_from_department", $user_agency_Id);
			$this->db->group_end();
		}
			$this->db->group_by("fd.department_id");

		$DemandList = $this->db->get()->result();






		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('report');

		$columArr = range('A', 'AA');
		$columArr = array_merge($columArr, ['AA','AB','AC','AD']); // extend for safety

		// $sheet->setCellValue('A1', 'S No.');
		// //$sheet->setCellValue('B1', 'Department'); // fixed syntax
		// $sheet->setCellValue('C1', 'Department (Raised By)');
		// $sheet->setCellValue('C1', 'Total Agency');
		// $sheet->setCellValue('D1', 'Total Demands Raised');
		// $sheet->setCellValue('E1', 'Demand Amount (INR)');
		// $sheet->setCellValue('F1', 'Amount Processed (INR)');
		// $sheet->setCellValue('G1', 'Pending Amount (INR)');

		// $sheet->getStyle("A1:G1")->getFont()->setBold(true);
		// $sheet->getStyle('A1:G1')->getFill()
		// 	->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
		// 	->getStartColor()->setARGB('80F5CAAC');
		// $sheet->getStyle('A1:G1')->getAlignment()
		// 	->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
		// 	->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

		// $rowNo = 1;


		// if (!empty($DemandList)) {
		// 	$i = 0;
		// 	foreach ($DemandList as $demandRow) {
		// 		$rowNo++;
		// 		$i++;

		// 		$sheet->setCellValue("A$rowNo", $i);
		// 		//$sheet->setCellValue("B$rowNo", $demandRow->department_name);
		// 		$sheet->setCellValue("C$rowNo", $demandRow->fund_rase_department);
		// 		$sheet->setCellValue("C$rowNo", $demandRow->total_agencies);
		// 		$sheet->setCellValue("D$rowNo", $demandRow->total_demands);
		// 		$sheet->setCellValue("E$rowNo", $demandRow->total_demand_amount);
		// 		$sheet->setCellValue("F$rowNo", $demandRow->total_processed_amount);
		// 		$sheet->setCellValue("G$rowNo", $demandRow->pending_amount);
		// 	}
		// } else {

		// 	$sheet->mergeCells('A2:G2');
		// 	$sheet->setCellValue("A2", 'Data not found');
		// }


		// $styleArray = [
		// 	'borders' => [
		// 		'allBorders' => [
		// 			'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
		// 			'color' => ['argb' => '000000'],
		// 		],
		// 	],
		// ];
		// $spreadsheet->getActiveSheet()->getStyle("A1:G$rowNo")->applyFromArray($styleArray);
		// $spreadsheet->getActiveSheet()->getStyle("A1:G$rowNo")->getAlignment()
		// 	->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// $style_cell = [
		//    'alignment' => [
		// 	   'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
		// 	   'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
		//    ]
		// ];
		// $spreadsheet->getActiveSheet()->getStyle("A1:G$rowNo")->applyFromArray($style_cell);

		// foreach ($columArr as $col) {
		// 	$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
		// }

		// $fileName = "raised_fund_demand_list" . date('d_M_Y') . ".xlsx";
		// $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		// ob_end_clean();
		// header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		// header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
		// $writer->save('php://output');

				$sheet->setCellValue('A1', 'S No.');
				$sheet->setCellValue('B1', 'Department (Raised By)');
				$sheet->setCellValue('C1', 'Total Agency');
				$sheet->setCellValue('D1', 'Total Demands Raised');
				$sheet->setCellValue('E1', 'Demand Amount (INR)');
				$sheet->setCellValue('F1', 'Amount Processed (INR)');
				$sheet->setCellValue('G1', 'Pending Amount (INR)');

				$sheet->getStyle("A1:G1")->getFont()->setBold(true);
				$sheet->getStyle('A1:G1')->getFill()
					->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
					->getStartColor()->setARGB('80F5CAAC');
				$sheet->getStyle('A1:G1')->getAlignment()
					->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
					->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

				$rowNo = 1;

				if (!empty($DemandList)) {
					$i = 0;
					foreach ($DemandList as $demandRow) {
						$rowNo++;
						$i++;

						$sheet->setCellValue("A$rowNo", $i);
						$sheet->setCellValue("B$rowNo", $demandRow->fund_rase_department);
						$sheet->setCellValue("C$rowNo", $demandRow->total_agencies);
						$sheet->setCellValue("D$rowNo", $demandRow->total_demands);
						$sheet->setCellValue("E$rowNo", $demandRow->total_demand_amount);
						$sheet->setCellValue("F$rowNo", $demandRow->total_processed_amount);
						$sheet->setCellValue("G$rowNo", $demandRow->pending_amount);
					}
				} else {
					$sheet->mergeCells('A2:G2');
					$sheet->setCellValue("A2", 'Data not found');
				}

				// Borders & Alignment
				$styleArray = [
					'borders' => [
						'allBorders' => [
							'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
							'color' => ['argb' => '000000'],
						],
					],
				];
				$spreadsheet->getActiveSheet()->getStyle("A1:G$rowNo")->applyFromArray($styleArray);
				$spreadsheet->getActiveSheet()->getStyle("A1:G$rowNo")->getAlignment()
					->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

				$style_cell = [
				'alignment' => [
					'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
					'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
				]
				];
				$spreadsheet->getActiveSheet()->getStyle("A1:G$rowNo")->applyFromArray($style_cell);

				// Auto-size columns
				foreach (range('A','G') as $col) {
					$spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
				}

				$fileName = "raised_fund_demand_list_" . date('d_M_Y') . ".xlsx";
				$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
				ob_end_clean();
				header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
				header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
				$writer->save('php://output');
	}







	public function GetFundDemandDetail()
	{
		$fundid = $this->input->post('fundid');
		$this->db->from('tbl_fund_demand fd');
		$this->db->select('fd.*, d.agency_name as department_name, a.agency_name as agency_name,
						   GROUP_CONCAT(p.project_title SEPARATOR ", ") as project_titles, tbl_user.user_full_name, tbl_user.user_name, tbl_user.user_designation,fromDep.agency_name as requestFrom');
		$this->db->join('tbl_agency d', 'fd.department_id = d.agency_id', 'left');
		$this->db->join('tbl_agency a', 'fd.executive_agency_id = a.agency_id', 'left');
		$this->db->join('tbl_project p', 'FIND_IN_SET(p.project_id, fd.project_id)', 'left');
		$this->db->join("tbl_agency fromDep", "fromDep.agency_id = fd.requesting_from_department", "left");
		$this->db->join("tbl_user", "tbl_user.user_id = fd.demand_raised_by", "left");
		$this->db->where('fd.id', $fundid);
		$this->db->where('fd.is_deleted', 0);
		$query = $this->db->get()->row_array();
		if (!empty($query['letter_date'])) {
			$query['letter_date'] = date('Y-m-d', strtotime($query['letter_date']));
		}
		if (!empty($query['processed_at'])) {
			$query['processed_at'] = date('Y-m-d', strtotime($query['processed_at']));
		}
		echo json_encode($query);
	}




	public function FundDemandPDf()
	{
		$demandid = $this->input->get('demandid');
		$this->db->from('tbl_fund_demand fd');
		$this->db->select('fd.*, d.agency_name as department_name, a.agency_name as agency_name,
						   GROUP_CONCAT(p.project_title SEPARATOR ", ") as project_titles, tbl_user.user_full_name, tbl_user.user_name, tbl_user.user_designation, processBy.user_full_name as process_by_name, processBy.user_name as process_by_last_name, processBy.user_designation as process_by_designation ,fromDep.agency_name as requestFrom');
		$this->db->join('tbl_agency d', 'fd.department_id = d.agency_id', 'left');
		$this->db->join('tbl_agency a', 'fd.executive_agency_id = a.agency_id', 'left');
		$this->db->join('tbl_project p', 'FIND_IN_SET(p.project_id, fd.project_id)', 'left');
		$this->db->join("tbl_user processBy", "processBy.user_id = fd.processing_by", "left");
		$this->db->join("tbl_agency fromDep", "fromDep.agency_id = fd.requesting_from_department", "left");
		$this->db->join("tbl_user", "tbl_user.user_id = fd.demand_raised_by", "left");
		$this->db->where('fd.demand_id', $demandid);
		$this->db->where('fd.is_deleted', 0);
		$query = $this->db->get()->row();
		if (!empty($query->letter_date)) {
			 $query->letter_date = date('Y-m-d', strtotime($query->letter_date));
		}
		//echo json_encode($query);
		$data['projectData'] = $query;


		//$data=array();
        include_once(FCPATH . 'vendor/mpdfv2/lib/autoload.php');


            $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
            $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
            $fontDirs = $defaultConfig['fontDir'];
            $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
            $fontData = $defaultFontConfig['fontdata'];
            $mpdf = new \Mpdf\Mpdf([
                        'mode' => 'utf-8',
                        'format' => 'A4',
                        'fontDir' => array_merge($fontDirs, [
                            '/var/www/simhasth/public/vendor/mpdfv2/lib/mpdf/mpdf/ttfonts',
                        ]),
                        'fontdata' => $fontData + [
                            'noto' => [
                                'R' => 'NotoSans-Regular.ttf',
                                'B' => 'NotoSans-Regular.ttf',
                                'useOTL' => 0xFF,
                                'useKashida' => 75,
                            ],
                            'notodev' => [
                                'R' => 'NotoSansDevanagari-Regular.ttf',
                                'useOTL' => 0xFF,
                                'useKashida' => 75,
                            ]
                        ],
                        'default_font' => 'noto', // fallback font
                        'autoScriptToLang' => true,
                        'autoLangToFont' => true
                    ]);








           // Set footer (date & time on left, page number on right)
          $date = date('d-m-Y h:i A'); // e.g., 16-07-2025 03:45 PM
            $mpdf->SetHTMLFooter('  <table width="100%" style="font-size: 10px; border: none; border-collapse: collapse;">
        <tr>
            <td align="left" style="border: none; padding: 0;">System Generated Report ' . $date . '</td>
            <td align="right" style="border: none; padding: 0;">Page {PAGENO} of {nbpg}</td>
        </tr>
    </table>');

           $html = $this->load->view('fund-demand/FundDemandPDf', $data, true);
           $mpdf->WriteHTML($html);
           $filename = 'fund-demand-pdf-'.date('Ymd-His');
           ob_end_clean();
           $mpdf->Output($filename . '.pdf', 'D');










	}


    public function addFundDeamand() {
        $userId = $this->session->userdata('cv_user_id');
        $this->load->library('form_validation');

		$this->form_validation->set_rules('department_id', 'Department', 'required|integer');
        $this->form_validation->set_rules('executive_agency_id', 'Executive Agency', 'trim');
        $this->form_validation->set_rules('project_id[]', 'Project', 'trim');
        $this->form_validation->set_rules('demand_amount', 'Demand Amount', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('financial_year', 'Financial Year', 'required|trim');
		$this->form_validation->set_rules('demand_letter_no', 'Demand Letter No.', 'required|trim');
        $this->form_validation->set_rules('letter_date', 'Letter Date', 'required');
        $this->form_validation->set_rules('letter_addressed_to', 'Letter Addressed To', 'required|trim');
        $this->form_validation->set_rules('requesting_from_department', 'Requesting From Department', 'trim');
        $this->form_validation->set_rules('demand_remarks', 'Demand Remarks', 'trim');

		$this->form_validation->set_message('greater_than', 'Demand amount must be greater than 0.');



        // Add more validation if needed

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => validation_errors()
            ]);
            return;
        }

		$fundid = $this->input->post('fundid');

		  if (empty($_FILES['letter_upload']['name'])&& empty($fundid)) {
				echo json_encode([
					'status' => 0,
					'message' => 'The Letter Upload field is required.'
				]);
				return;
			}


		$config['upload_path']   = FCPATH . 'uploads/fund_demand/';
        $config['allowed_types'] = 'pdf';
        $config['max_size']      = 2048; // 2 MB
        $config['encrypt_name']  = TRUE; // random filename

        $this->upload->initialize($config);

		if (!is_dir($config['upload_path'])) {
			mkdir($config['upload_path'], 0777, true);
		}

        $file_name = null;
        if (!empty($_FILES['letter_upload']['name'])) {
            if (!$this->upload->do_upload('letter_upload')) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]));
                return;
            } else {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
				$file_path = 'uploads/fund_demand/' . $uploadData['file_name'];
            }
        } else if(empty($fundid)){
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Please upload a PDF file.']));
            return;
        }

          $data = [
                'project_amount_type' => $this->input->post('project_amount_type'),
                'department_id' => $this->input->post('department_id'),
                'executive_agency_id' => $this->input->post('executive_agency_id'),
                'project_id' => implode(',', (array) $this->input->post('project_id')),
                'demand_amount' => $this->input->post('demand_amount'),
                'financial_year' => $this->input->post('financial_year'),
                'demand_letter_no' => $this->input->post('demand_letter_no'),
                'letter_date' => $this->input->post('letter_date'),
                'letter_addressed_to' => $this->input->post('letter_addressed_to'),
                'requesting_from_department' => $this->input->post('requesting_from_department'),
                'demand_remarks' => $this->input->post('demand_remarks'),
                'status' => 1,
                'demand_raised_by' => $userId,
                'created_by' => $userId
            ];
			if(empty($fundid)){
                $demand_id = date('Ymd') . random_int(1000, 9999);
				$data['demand_id'] = $demand_id;
				$data['created_at'] = date('Y-m-d H:i:s');
			}
			if(!empty($file_path)){
				$data['letter_upload'] = $file_path;
			}

			if(!empty($fundid)){
				$this->db->where('id', $fundid);
				$this->db->update('tbl_fund_demand', $data);
				$inserted = $fundid;
			}else{
				$inserted = 	$this->CommonMdl->insertRow($data, 'tbl_fund_demand');
			}

            $selectedProjects = $this->input->post('project_ids_selected');
			$projectAmounts   = $this->input->post('project_demand_amount');

			foreach ($selectedProjects as $pid) {
				$amount = isset($projectAmounts[$pid]) ? $projectAmounts[$pid] : 0;

				// पहले check करें कि यह fund_demand_id + project_id exist करता है या नहीं
				$this->db->where('fund_demand_id', $inserted);
				$this->db->where('project_id', $pid);
				$exists = $this->db->get('tbl_project_wise_fund_demand_process')->row();

				$rowData = [
					'fund_demand_id'        => $inserted,
					'project_id'            => $pid,
					'project_demand_amount' => $amount,
					'project_process_amount'=> 0,   // या $amount यदि आप initial same चाहते हैं
				];

				if ($exists) {
					// UPDATE
					$this->db->where('id', $exists->id);
					$this->db->update('tbl_project_wise_fund_demand_process', $rowData);
				} else {
					// INSERT
					$this->db->insert('tbl_project_wise_fund_demand_process', $rowData);
				}
			}


        if ($inserted) {
            echo json_encode(['status' => '1']);
        } else {
            echo json_encode(['status' => '0', 'message' => 'Database insert failed.']);
        }

    }


	public function ProcessedFundDeamandAmount() {
        $userId = $this->session->userdata('cv_user_id');
        $this->load->library('form_validation');
		$this->form_validation->set_rules('process_letter_date', 'Processing letter Date', 'required');
		$this->form_validation->set_rules('processing_letter_ref_no', 'Processing letter ref no', 'required');
        $this->form_validation->set_rules('processed_amt', 'Processed Amount', 'required|numeric|greater_than[0]');

		$this->form_validation->set_message('greater_than', 'Processed Amount  must be greater than 0.');

		$fundid = $this->input->post('fund_id');
		$project_wise_fund_demand_process_id = $this->input->post('project_wise_fund_demand_process_id');
		$selectedProjectsWiseAmountId = $this->input->post('project_ids_selected');
		$projectDemandAmounts   = $this->input->post('project_demand_amount');
		$projectProcessAmounts   = $this->input->post('project_process_amount');


        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => validation_errors()
            ]);
            return;
        }


		$config['upload_path']   = FCPATH . 'uploads/processing_letter/';
        $config['allowed_types'] = 'pdf';
        $config['max_size']      = 2048; // 2 MB
        $config['encrypt_name']  = TRUE; // random filename

        $this->upload->initialize($config);


		if (!is_dir($config['upload_path'])) {
			mkdir($config['upload_path'], 0777, true);
		}

		$letter_upload = null;

		 if (!empty($_FILES['letter_upload']['name'])) {
            if (!$this->upload->do_upload('letter_upload')) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]));
                return;
            } else {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
				$letter_upload = 'uploads/fund_demand/' . $uploadData['file_name'];
            }
        }

        $file_name = null;
        if (!empty($_FILES['procesing_letter_upload']['name'])) {
            if (!$this->upload->do_upload('procesing_letter_upload')) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]));
                return;
            } else {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
				$file_path = 'uploads/processing_letter/' . $uploadData['file_name'];
            }
        }

		/* else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Please upload a PDF file.']));
            return;
        } */

          $data = [
                'demand_amount' => $this->input->post('demand_amount'),
                'processing_letter_ref_no' => $this->input->post('processing_letter_ref_no'),
                'processed_amt' => $this->input->post('processed_amt'),
                'processed_remarks' => $this->input->post('processed_remarks'),
                'status' => 2,
                'processed_at' =>  $this->input->post('process_letter_date'),
                'processing_by' => $userId,
                'updated_by' => $userId
            ];

		if(!empty($letter_upload)){
				$data['letter_upload'] = $letter_upload;
			}
		if(!empty($file_path)){
				$data['processing_letter_upload'] = $file_path;
			}



		$this->db->where('id', $fundid);
		$updated = $this->db->update('tbl_fund_demand', $data);


			foreach ($project_wise_fund_demand_process_id as $key => $RowId) {

				$DemandAmout = isset($projectDemandAmounts[$RowId]) ? $projectDemandAmounts[$RowId] : 0;
				$ProcessAmount = isset($projectProcessAmounts[$RowId]) ? $projectProcessAmounts[$RowId] : 0;

				// पहले check करें कि यह fund_demand_id + project_id exist करता है या नहीं
				$this->db->where('id',$RowId);
				$exists = $this->db->get('tbl_project_wise_fund_demand_process')->row();

				$rowData = [
					'project_demand_amount'=> $DemandAmout,   // या $amount यदि आप initial same चाहते हैं
					'project_process_amount'=> $ProcessAmount,   // या $amount यदि आप initial same चाहते हैं
				];

				if ($exists) {
					// UPDATE
					$this->db->where('id', $exists->id);
					$this->db->update('tbl_project_wise_fund_demand_process', $rowData);
				}

			}


        if ($updated) {
            echo json_encode(['status' => '1']);
        } else {
            echo json_encode(['status' => '0', 'message' => 'Database insert failed.']);
        }

    }



	public function EditRaiseAndProcessDemand() {
        $userId = $this->session->userdata('cv_user_id');
        $this->load->library('form_validation');
		$this->form_validation->set_rules('processing_letter_ref_no', 'Processing letter ref no', 'required');
		$this->form_validation->set_rules('process_letter_date', 'Processing letter date', 'required');
        $this->form_validation->set_rules('processed_amt', 'Processed Amount', 'required|numeric|greater_than[0]');
		$this->form_validation->set_message('greater_than', 'Processed Amount  must be greater than 0.');


		 $SelectBoxProjectId = $this->input->post('project_id');
		 $projectDemandAmounts   = $this->input->post('project_demand_amount');
		 $projectProcessAmounts   = $this->input->post('project_process_amount');
		 $fundid = $this->input->post('fund_demand_id');



        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => validation_errors()
            ]);
            return;
        }

						$config['upload_path']   = FCPATH . 'uploads/fund_demand/';
						$config['allowed_types'] = 'pdf';
						$config['max_size']      = 2048; // 2 MB
						$config['encrypt_name']  = TRUE; // random filename

						$this->upload->initialize($config);

						if (!is_dir($config['upload_path'])) {
						mkdir($config['upload_path'], 0777, true);
						}

					$letter_upload=null;
					if (!empty($_FILES['letter_upload']['name'])) {
						if (!$this->upload->do_upload('letter_upload')) {
							$this->output
								->set_content_type('application/json')
								->set_output(json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]));
							return;
						} else {
							$uploadData = $this->upload->data();
							$file_name = $uploadData['file_name'];
							$letter_upload = 'uploads/fund_demand/' . $uploadData['file_name'];
						}
					}


					$config['upload_path']   = FCPATH . 'uploads/processing_letter/';
					$config['allowed_types'] = 'pdf';
					$config['max_size']      = 2048; // 2 MB
					$config['encrypt_name']  = TRUE; // random filename

					$this->upload->initialize($config);

						if (!is_dir($config['upload_path'])) {
						mkdir($config['upload_path'], 0777, true);
						}
						$file_name = null;
						if (!empty($_FILES['procesing_letter_upload']['name'])) {
							if (!$this->upload->do_upload('procesing_letter_upload')) {
								$this->output
									->set_content_type('application/json')
									->set_output(json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]));
								return;
							} else {
								$uploadData = $this->upload->data();
								$file_name = $uploadData['file_name'];
								$file_path = 'uploads/processing_letter/' . $uploadData['file_name'];
							}
						}




            $processIds = $this->input->post('project_wise_fund_demand_process_id'); // tbl ids
			$projectIds = $this->input->post('project_ids_selected'); // project_ids

			$projectDemandAmounts  = $this->input->post('project_demand_amount');
			$projectProcessAmounts = $this->input->post('project_process_amount');




			// INSERT / UPDATE
			// INSERT / UPDATE
					$TotaldemandAmount  = 0.0;
					$TotalProcessAmount = 0.0;

					foreach ($projectIds as $index => $project_id) {

						if (in_array($project_id, $SelectBoxProjectId)) {

							$tblId = isset($processIds[$index]) ? $processIds[$index] : null;

							// 🔥 ALWAYS CAST TO FLOAT
							$Demandamount = isset($projectDemandAmounts[$project_id])
								? (float) str_replace(',', '', $projectDemandAmounts[$project_id])
								: 0.0;

							$Processamount = isset($projectProcessAmounts[$project_id])
								? (float) str_replace(',', '', $projectProcessAmounts[$project_id])
								: 0.0;

							if (!empty($tblId)) {

								$this->db->where('id', $tblId);
								$this->db->where('project_id', $project_id);
								$this->db->where('fund_demand_id', $fundid);
								$this->db->update('tbl_project_wise_fund_demand_process', [
									'project_demand_amount'  => $Demandamount,
									'project_process_amount' => $Processamount
								]);

							} else {

								$this->db->insert('tbl_project_wise_fund_demand_process', [
									'fund_demand_id'         => $fundid,
									'project_id'             => $project_id,
									'project_demand_amount'  => $Demandamount,
									'project_process_amount' => $Processamount
								]);
							}

							// ✅ SAFE ADDITION
							$TotaldemandAmount  += $Demandamount;
							$TotalProcessAmount += $Processamount;
						}
					}



			 $data = [
				'department_id' => $this->input->post('department_id'),
                'executive_agency_id' => $this->input->post('executive_agency_id'),
                'project_id' => implode(',', (array) $this->input->post('project_id')),
                'demand_amount' => $TotaldemandAmount,
                'financial_year' => $this->input->post('financial_year'),
                'demand_letter_no' => $this->input->post('demand_letter_no'),
                'letter_date' => $this->input->post('letter_date'),
                'letter_addressed_to' => $this->input->post('letter_addressed_to'),
                'requesting_from_department' => $this->input->post('requesting_from_department'),
                'demand_remarks' => $this->input->post('demand_remarks'),
                'processing_letter_ref_no' => $this->input->post('processing_letter_ref_no'),
                'processed_amt' => $TotalProcessAmount,
                'processed_remarks' => $this->input->post('processed_remarks'),
                'status' => 2,
                'processed_at' => $this->input->post('process_letter_date'),
                'processing_by' => $userId,
                'updated_by' => $userId
            ];

		if(!empty($letter_upload)){
				$data['letter_upload'] = $letter_upload;
			}

		if(!empty($file_path)){
				$data['processing_letter_upload'] = $file_path;
			}

		$this->db->where('id', $fundid);
		$updated = $this->db->update('tbl_fund_demand', $data);


        if ($updated) {
            echo json_encode(['status' => '1']);
        } else {
            echo json_encode(['status' => '0', 'message' => 'Database insert failed.']);
        }

    }


	public function deleteFundDemand()
	{
		$fundid = $this->input->post('fundid');

		if (empty($fundid)) {
			echo json_encode(['status' => 0, 'message' => 'Invalid request.']);
			return;
		}

		$deleted = $this->db->where('fund_demand_id', $fundid)->update('tbl_project_wise_fund_demand_process', [
			'is_deleted' => 1
		]);


		$deleted = $this->db->where('id', $fundid)->update('tbl_fund_demand', [
			'is_deleted' => 1,]);


		if ($deleted) {
			echo json_encode(['status' => 1]);
		} else {
			echo json_encode(['status' => 0, 'message' => 'Unable to delete record.']);
		}
	}




		public function getFundDemandSummary()
		{

			$accessMenu = userPermissionAllMenue();
			$userId = $this->session->userdata('cv_user_id');
			$user_agency_Id = $this->session->userdata('cv_agency_id');
			$this->db->select("
			    fd.department_id,
				d.agency_name AS department_name,
				fd.executive_agency_id,
				a.agency_name AS fund_rase_department,
				COUNT(fd.id) AS total_demands,
				SUM(fd.demand_amount) AS total_demand_amount,
				SUM(IFNULL(fd.processed_amt,0)) AS total_processed_amount,
				SUM(IFNULL(fd.surrender_amt,0)) AS total_surrender_amount,
				(SUM(fd.demand_amount) - SUM(IFNULL(fd.processed_amt,0))) AS pending_amount,
				COUNT(DISTINCT fd.executive_agency_id) AS total_agencies,

				 (SELECT SUM(mapping.fund_sanctioned_amount)
				FROM tbl_project_donar_agency_mapping mapping
				JOIN tbl_project pro ON mapping.project_id = pro.project_id
				WHERE pro.project_department_id = fd.department_id
				AND mapping.agency_id = 223) AS total_sanctioned_amount
			");
			$this->db->from("tbl_fund_demand fd");
			$this->db->join("tbl_agency d", "fd.requesting_from_department = d.agency_id", "left");
			$this->db->join("tbl_agency a", "fd.department_id = a.agency_id", "left");
			$this->db->where("fd.is_deleted", 0);



			if ($accessMenu->raised_demand == 1 && $accessMenu->process_demand != 1 && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
				$this->db->where("fd.demand_raised_by", $userId);

			} else if ($accessMenu->raised_demand != 1 && $accessMenu->process_demand == 1 && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
				$this->db->where("fd.requesting_from_department", $user_agency_Id);

			} else if (($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1) && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
				$this->db->group_start();
				$this->db->where("fd.demand_raised_by", $userId);
				$this->db->or_where("fd.requesting_from_department", $user_agency_Id);
				$this->db->group_end();

			} else if (($accessMenu->delete_raised_demand == 1 || $accessMenu->demand_view_demand_summary == 1) && $userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
				$this->db->group_start();
				$this->db->where("fd.demand_raised_by", $userId);
				$this->db->or_where("fd.requesting_from_department", $user_agency_Id);
				$this->db->group_end();
			}

			$this->db->group_by("fd.department_id");
			$query = $this->db->get();

			$result = $query->result_array();

			echo json_encode(['status' => 1, 'data' => $result]);
		}

	public function getAgencyWiseFundDemandSummary()
		{
			$department_id = $this->input->post('department_id');

			$accessMenu = userPermissionAllMenue();
			$userId = $this->session->userdata('cv_user_id');
			$user_agency_Id = $this->session->userdata('cv_agency_id');

			$this->db->select("
				fd.executive_agency_id,
				a.agency_name AS executive_agency_name,
				d.agency_name AS fund_raised_department,
				COUNT(fd.id) AS total_demands,
				SUM(fd.demand_amount) AS total_demand_amount,
				SUM(IFNULL(fd.processed_amt, 0)) AS total_processed_amount,
				(SUM(fd.demand_amount) - SUM(IFNULL(fd.processed_amt, 0))) AS pending_amount
			");
			$this->db->from("tbl_fund_demand fd");
			$this->db->join("tbl_agency a", "fd.executive_agency_id = a.agency_id", "left");
			$this->db->join("tbl_agency d", "fd.department_id = d.agency_id", "left");
			$this->db->where("fd.is_deleted", 0);
			$this->db->where("fd.department_id", $department_id);

			// apply permission rules if needed (same as before)

			$this->db->group_by("fd.executive_agency_id");
			$query = $this->db->get();
			$result = $query->result_array();

			echo json_encode(['status' => 1, 'data' => $result]);
		}


		public function getDepartmentDemandDetails() {
				$department_id = $this->input->post('department_id');
				$this->db->select("tbl_fund_demand.*,a.agency_name AS executive_agency_name,");
				$this->db->from("tbl_fund_demand");
				$this->db->join("tbl_agency a", "tbl_fund_demand.executive_agency_id = a.agency_id", "left");

				$this->db->where("department_id", $department_id);
				$this->db->where("is_deleted", 0);
				$query = $this->db->get();
				$result = $query->result_array();

				if(!empty($result)){
					echo json_encode(['status'=>1, 'data'=>$result]);
				} else {
					echo json_encode(['status'=>0, 'data'=>[]]);
				}
			}




		public function getProjectDetail()
		{
			$allids = $this->input->get('allids'); // comma separated project_ids

			if (empty($allids)) {
				echo json_encode([
					'status' => 0,
					'message' => 'No Project IDs found'
				]);
				return;
			}


			$projectIds = explode( ",", $allids);

			$this->db->select("p.project_id, p.project_title,
							   d.agency_name as department_name,
							   a.agency_name as agency_name");
			$this->db->from("tbl_project p");
			$this->db->join("tbl_agency d", "p.project_department_id= d.agency_id", "left");
			$this->db->join("tbl_agency a", "p.executing_agency_id = a.agency_id", "left");
			$this->db->where_in("p.project_id", $projectIds);

			$query = $this->db->get();

			if ($query->num_rows() > 0) {
				echo json_encode([
					'status' => 1,
					'data' => $query->result_array()
				]);
			} else {
				echo json_encode([
					'status' => 0,
					'message' => 'No project found'
				]);
			}
		}


		public function getProjectDetails(){
				$project_ids = $this->input->post('project_ids');
				$type = $this->input->post('type');
				if (!empty($project_ids)) {

					$this->db->where_in('project_id', $project_ids);
					$query = $this->db->get('tbl_project');

					$data['projects'] = $query->result();
					$data['type'] = $type;
					$html = $this->load->view('fund-demand/project_demand_amount_view', $data, TRUE);
					echo $html;
				}

		}


		public function GetProjectFundDemandDetail()
		{
				$fundid = $this->input->post('fundid');
				$type = $this->input->post('type');
				$project_ids = $this->input->post('project_ids');

				if (!$fundid) {
					echo "No Fund ID provided";
					return;
				}

				$projectIsdInFundTable = [];

				// Fetch project-wise fund demand process
				$this->db->from('tbl_project_wise_fund_demand_process fp');
				$this->db->select('fp.*, p.project_title');
				$this->db->join('tbl_project p', 'p.project_id = fp.project_id', 'left');
				$this->db->where('fp.fund_demand_id', $fundid);
				$projects = $this->db->get()->result();


				$processed_projects = $this->db->select('project_id')->from('tbl_project_wise_fund_demand_process')->where('fund_demand_id', $fundid)->get()->result_array();
				// extract IDs as simple array
				$processed_ids = array_column($processed_projects, 'project_id');

				if(isset($project_ids) && !empty($project_ids)){
                     $this->db->from('tbl_project');
						$this->db->where_in('project_id', $project_ids); // selected projects

						if (!empty($processed_ids)) {
							$this->db->where_not_in('project_id', $processed_ids); // exclude already processed
						}

						$query = $this->db->get();
						$data['NewprojectsAdded'] = $query->result();

				}


				// Load view into variable
				$data['type'] = $type;
				$data['projects'] = $projects;
				$html = $this->load->view('fund-demand/project_demand_process_amount_view', $data, TRUE);

				echo $html;
		}



			public function EditDemandDetail($demandId)
			{

                $whereCondi = '';
			    $userId = $this->session->userdata('cv_user_id');
				$fundid = decrypt($demandId);
				$type = $this->input->post('type');
				$project_ids = $this->input->post('project_ids');
				$user_agency_Id = $this->session->userdata('cv_agency_id');

				$accessMenu = userPermissionAllMenue();

				if ($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1 ||  $accessMenu->demand_view_demand_summary == 1 || $accessMenu->edit_process_demand == 1 ||  $accessMenu->delete_raised_demand == 1 ||  $accessMenu->view_demand == 1) {

				}else{
					redirect($_SERVER['HTTP_REFERER']);
				}

				if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207'){
					$whereCondi .= " AND agency_id = $user_agency_Id AND agency_status = 1";
				}
				$sqlUserProject = "SELECT * FROM tbl_agency  WHERE  1  $whereCondi ORDER BY agency_name ASC";

				$data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);



				$this->db->select("p.project_title, p.project_id");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				$this->db->where("up.user_id", $userId);
				$this->db->where("up.allowed_status", 1);
				//if ($userId != 1) $this->db->where("p.project_status", 1);

				// if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') {
                //   	$this->db->where("p.project_department_id", $user_agency_Id);

				// }


				$this->db->group_by("p.project_id");
				$data['projectsList'] = $this->db->get()->result();

				//print_r($data['projectsList']);



				$this->db->select("a.agency_name, a.agency_id");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				$this->db->where("up.user_id", $userId);
				$this->db->where("up.allowed_status", 1);
				if ($userId != 1) $this->db->where("p.project_status", 1);
				if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') $this->db->where("p.executing_agency_id", $user_agency_Id);
				$this->db->group_by("p.executing_agency_id");
				$data['agency'] = $this->db->get()->result();

		       $data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND  agency_id = 207 order by agency_name asc");



					$this->db->from('tbl_fund_demand fd');
					$this->db->select('fd.*, d.agency_name as department_name, a.agency_name as agency_name,
									GROUP_CONCAT(p.project_title SEPARATOR ", ") as project_titles, tbl_user.user_full_name, tbl_user.user_name, tbl_user.user_designation,fromDep.agency_name as requestFrom');
					$this->db->join('tbl_agency d', 'fd.department_id = d.agency_id', 'left');
					$this->db->join('tbl_agency a', 'fd.executive_agency_id = a.agency_id', 'left');
					$this->db->join('tbl_project p', 'FIND_IN_SET(p.project_id, fd.project_id)', 'left');
					$this->db->join("tbl_agency fromDep", "fromDep.agency_id = fd.requesting_from_department", "left");
					$this->db->join("tbl_user", "tbl_user.user_id = fd.demand_raised_by", "left");
					$this->db->where('fd.id', $fundid);
					$this->db->where('fd.is_deleted', 0);
					$data['DemandData'] = $this->db->get()->row();


					$this->db->select('fd.id AS fund_demand_id,fd.demand_id,fd.department_id,fd.executive_agency_id,fd.project_id AS demand_project_ids,
								p.project_id,p.project_title,fp.project_demand_amount AS project_demand_amount
							');
							$this->db->from('tbl_fund_demand fd');
							$this->db->join('tbl_project p', 'FIND_IN_SET(p.project_id, fd.project_id)', 'inner');
							$this->db->join('tbl_project_wise_fund_demand_process fp','fp.project_id = p.project_id AND fp.fund_demand_id = fd.id','left');

							$this->db->where('fd.id', $fundid);


				    $data['ProjectFundDemandData'] = $this->db->get()->result();


					$this->load->view('fund-demand/edit_demand_view', $data);

			}


			public function ViewDemandProcessDetails(){

				$whereCondi = '';
			    $userId = $this->session->userdata('cv_user_id');
				$fundid = $this->input->post('fundId');
				$user_agency_Id = $this->session->userdata('cv_agency_id');

				$accessMenu = userPermissionAllMenue();

				if ($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1 ||  $accessMenu->demand_view_demand_summary == 1 || $accessMenu->edit_process_demand == 1 ||  $accessMenu->delete_raised_demand == 1 ||  $accessMenu->view_demand == 1) {

				}else{
					redirect($_SERVER['HTTP_REFERER']);
				}

				if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207'){
					//$whereCondi .= " AND agency_id = $user_agency_Id AND agency_status = 1";
				}
				$sqlUserProject = "SELECT * FROM tbl_agency  WHERE  1  $whereCondi ORDER BY agency_name ASC";

				$data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

				$this->db->select("p.project_title, p.project_id");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				$this->db->where("up.user_id", $userId);
				$this->db->where("FIND_IN_SET(223, p.budget_type) !=", 0, false);
				$this->db->where("up.allowed_status", 1);

				$this->db->group_by("p.project_id");
				$data['projectsList'] = $this->db->get()->result();

				$this->db->select("a.agency_name, a.agency_id");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				$this->db->where("up.user_id", $userId);
				$this->db->where("up.allowed_status", 1);
				if ($userId != 1) $this->db->where("p.project_status", 1);
				if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') $this->db->where("p.executing_agency_id", $user_agency_Id);
				$this->db->group_by("p.executing_agency_id");
				$data['agency'] = $this->db->get()->result();

		       $data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND  agency_id = 207 order by agency_name asc");



					$this->db->from('tbl_fund_demand fd');
					$this->db->select('fd.*, d.agency_name as department_name, a.agency_name as agency_name,
									GROUP_CONCAT(p.project_title SEPARATOR ", ") as project_titles, tbl_user.user_full_name, tbl_user.user_name, tbl_user.user_designation,fromDep.agency_name as requestFrom');
					$this->db->join('tbl_agency d', 'fd.department_id = d.agency_id', 'left');
					$this->db->join('tbl_agency a', 'fd.executive_agency_id = a.agency_id', 'left');
					$this->db->join('tbl_project p', 'FIND_IN_SET(p.project_id, fd.project_id)', 'left');
					$this->db->join("tbl_agency fromDep", "fromDep.agency_id = fd.requesting_from_department", "left");
					$this->db->join("tbl_user", "tbl_user.user_id = fd.demand_raised_by", "left");
					$this->db->where('fd.id', $fundid);
					$this->db->where('fd.is_deleted', 0);
					$data['DemandData'] = $this->db->get()->row();


					$this->db->select('fd.id AS fund_demand_id,fd.demand_id,fd.department_id,fd.executive_agency_id,fd.project_id AS demand_project_ids,
								p.project_id,p.project_title,fp.project_demand_amount AS project_demand_amount ,fp.project_process_amount as project_process_amount
							');
							$this->db->from('tbl_fund_demand fd');
							$this->db->join('tbl_project p', 'FIND_IN_SET(p.project_id, fd.project_id)', 'inner');
							$this->db->join('tbl_project_wise_fund_demand_process fp','fp.project_id = p.project_id AND fp.fund_demand_id = fd.id','left');

							$this->db->where('fd.id', $fundid);


				    $data['ProjectFundDemandData'] = $this->db->get()->result();

             return	$this->load->view('fund-demand/view_demand_process_details', $data);

			}

			public function SurrenderDemandProcessDetails(){

				$whereCondi = '';
			    $userId = $this->session->userdata('cv_user_id');
				$fundid = $this->input->post('fundId');
				$user_agency_Id = $this->session->userdata('cv_agency_id');
				
				$accessMenu = userPermissionAllMenue(); 
				
				if ($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1 ||  $accessMenu->demand_view_demand_summary == 1 || $accessMenu->edit_process_demand == 1 ||  $accessMenu->delete_raised_demand == 1 ||  $accessMenu->view_demand == 1) { 
				
				}else{
					redirect($_SERVER['HTTP_REFERER']);
				}
				
				if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207'){
					//$whereCondi .= " AND agency_id = $user_agency_Id AND agency_status = 1";
				}
				$sqlUserProject = "SELECT * FROM tbl_agency  WHERE  1  $whereCondi ORDER BY agency_name ASC"; 
			
				$data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

				$this->db->select("p.project_title, p.project_id");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				$this->db->where("up.user_id", $userId);
				$this->db->where("FIND_IN_SET(223, p.budget_type) !=", 0, false);
				$this->db->where("up.allowed_status", 1);
				
				$this->db->group_by("p.project_id");
				$data['projectsList'] = $this->db->get()->result();
				
				$this->db->select("a.agency_name, a.agency_id");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				$this->db->where("up.user_id", $userId);
				$this->db->where("up.allowed_status", 1);
				if ($userId != 1) $this->db->where("p.project_status", 1);
				if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') $this->db->where("p.executing_agency_id", $user_agency_Id);
				$this->db->group_by("p.executing_agency_id");
				$data['agency'] = $this->db->get()->result();

		       $data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND  agency_id = 207 order by agency_name asc");

					

					$this->db->from('tbl_fund_demand fd');
					$this->db->select('fd.*, d.agency_name as department_name, a.agency_name as agency_name,
									GROUP_CONCAT(p.project_title SEPARATOR ", ") as project_titles, tbl_user.user_full_name, tbl_user.user_name, tbl_user.user_designation,fromDep.agency_name as requestFrom');
					$this->db->join('tbl_agency d', 'fd.department_id = d.agency_id', 'left');
					$this->db->join('tbl_agency a', 'fd.executive_agency_id = a.agency_id', 'left');
					$this->db->join('tbl_project p', 'FIND_IN_SET(p.project_id, fd.project_id)', 'left');
					$this->db->join("tbl_agency fromDep", "fromDep.agency_id = fd.requesting_from_department", "left");
					$this->db->join("tbl_user", "tbl_user.user_id = fd.demand_raised_by", "left");
					$this->db->where('fd.id', $fundid);
					$this->db->where('fd.is_deleted', 0);
					$data['DemandData'] = $this->db->get()->row(); 


					$this->db->select('fd.id AS fund_demand_id,fd.demand_id,fd.department_id,fd.executive_agency_id,fd.project_id AS demand_project_ids,
								p.project_id,p.project_title,fp.id,fp.project_demand_amount AS project_demand_amount ,fp.project_process_amount as project_process_amount,fp.project_surrender_amount as project_surrender_amount
							');
							$this->db->from('tbl_fund_demand fd');
							$this->db->join('tbl_project p', 'FIND_IN_SET(p.project_id, fd.project_id)', 'inner');
							$this->db->join('tbl_project_wise_fund_demand_process fp','fp.project_id = p.project_id AND fp.fund_demand_id = fd.id','left');

							$this->db->where('fd.id', $fundid);

			
				    $data['ProjectFundDemandData'] = $this->db->get()->result();		

             return	$this->load->view('fund-demand/surrender_demand_process_details', $data);

			}


				public function EditDemandAndProcessDetails(){

				$whereCondi = '';
			    $userId = $this->session->userdata('cv_user_id');
				$fundid = $this->input->post('fundId');
				$user_agency_Id = $this->session->userdata('cv_agency_id');

				$accessMenu = userPermissionAllMenue();

				if ($accessMenu->raised_demand == 1 || $accessMenu->process_demand == 1 ||  $accessMenu->demand_view_demand_summary == 1 || $accessMenu->edit_process_demand == 1 ||  $accessMenu->delete_raised_demand == 1 ||  $accessMenu->view_demand == 1) {

				}else{
					redirect($_SERVER['HTTP_REFERER']);
				}

				if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207'){
					//$whereCondi .= " AND agency_id = $user_agency_Id AND agency_status = 1";
				}
				$sqlUserProject = "SELECT * FROM tbl_agency  WHERE  1  $whereCondi ORDER BY agency_name ASC";

				$data['project_data'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

				$this->db->select("p.project_title, p.project_id");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				$this->db->where("up.user_id", $userId);
				$this->db->where("up.allowed_status", 1);
				$this->db->where("FIND_IN_SET(223, p.budget_type) !=", 0, false);
				$this->db->group_by("p.project_id");
				$data['projectsList'] = $this->db->get()->result();

				$this->db->select("a.agency_name, a.agency_id");
				$this->db->from("tbl_user_project up");
				$this->db->join("tbl_project p", "p.project_id = up.project_id");
				$this->db->join("tbl_agency a", "a.agency_id = p.executing_agency_id", "left");
				$this->db->where("up.user_id", $userId);
				$this->db->where("up.allowed_status", 1);
				if ($userId != 1) $this->db->where("p.project_status", 1);
				if ($userId != 1 && $user_agency_Id!='222' && $user_agency_Id!='207') $this->db->where("p.executing_agency_id", $user_agency_Id);
				$this->db->group_by("p.executing_agency_id");
				$data['agency'] = $this->db->get()->result();

		       $data['departmentList'] = $this->CommonMdl->rawQueryObj("Select * From tbl_agency WHERE agency_role_id = 4 AND agency_status = 1 AND  agency_id = 207 order by agency_name asc");



					$this->db->from('tbl_fund_demand fd');
					$this->db->select('fd.*, d.agency_name as department_name, a.agency_name as agency_name,
									GROUP_CONCAT(p.project_title SEPARATOR ", ") as project_titles, tbl_user.user_full_name, tbl_user.user_name, tbl_user.user_designation,fromDep.agency_name as requestFrom');
					$this->db->join('tbl_agency d', 'fd.department_id = d.agency_id', 'left');
					$this->db->join('tbl_agency a', 'fd.executive_agency_id = a.agency_id', 'left');
					$this->db->join('tbl_project p', 'FIND_IN_SET(p.project_id, fd.project_id)', 'left');
					$this->db->join("tbl_agency fromDep", "fromDep.agency_id = fd.requesting_from_department", "left");
					$this->db->join("tbl_user", "tbl_user.user_id = fd.demand_raised_by", "left");
					$this->db->where('fd.id', $fundid);
					$this->db->where('fd.is_deleted', 0);
					$data['DemandData'] = $this->db->get()->row();


					$this->db->select('fd.id AS fund_demand_id,fd.demand_id,fd.department_id,fd.executive_agency_id,fd.project_id AS demand_project_ids,
								p.project_id,p.project_title,fp.id ,fp.project_demand_amount AS project_demand_amount ,fp.project_process_amount as project_process_amount
							');
							$this->db->from('tbl_fund_demand fd');
							$this->db->join('tbl_project p', 'FIND_IN_SET(p.project_id, fd.project_id)', 'inner');
							$this->db->join('tbl_project_wise_fund_demand_process fp','fp.project_id = p.project_id AND fp.fund_demand_id = fd.id','left');

							$this->db->where('fd.id', $fundid);


				    $data['ProjectFundDemandData'] = $this->db->get()->result();

             return	$this->load->view('fund-demand/edit_demand_process', $data);

			}


	public function surrenderAmountSubmit() {
        $userId = $this->session->userdata('cv_user_id');
        $this->load->library('form_validation');
		$this->form_validation->set_rules('surrender_letter_ref_no', 'Surrender letter ref no', 'required');
		$this->form_validation->set_rules('surrender_letter_date', 'Surrender letter date', 'required');
        $this->form_validation->set_rules('surrender_amt', 'Surrender Amount', 'required|numeric|greater_than[0]');
		$this->form_validation->set_message('greater_than', 'Surrender Amount  must be greater than 0.');

		$fundid = $this->input->post('fund_demand_id');



        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => validation_errors()
            ]);
            return;
        }

						$config['upload_path']   = FCPATH . 'uploads/surrender_letter/';
						$config['allowed_types'] = 'pdf';
						$config['max_size']      = 2048; // 2 MB
						$config['encrypt_name']  = TRUE; // random filename

						$this->upload->initialize($config);

						if (!is_dir($config['upload_path'])) {
						mkdir($config['upload_path'], 0777, true);
						}

					$surrender_letter_upload=null;
					if (!empty($_FILES['surrender_letter_upload']['name'])) {
						if (!$this->upload->do_upload('surrender_letter_upload')) {
							$this->output
								->set_content_type('application/json')
								->set_output(json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]));
							return;
						} else {
							$uploadData = $this->upload->data();
							$file_name = $uploadData['file_name'];
							$surrender_letter_upload = 'uploads/surrender_letter/' . $uploadData['file_name'];
						}
					}

            $processIds = $this->input->post('project_wise_fund_demand_process_id'); // tbl ids
			$projectIds = $this->input->post('project_ids_selected'); // project_ids
			$project_surrender_amount = $this->input->post('project_surrender_amount');


					$TotalSurrenderAmount = 0.0;
					foreach ($projectIds as $index => $project_id) {
						
							$tblId = isset($processIds[$index]) ? $processIds[$index] : null;
							$Surrenderamount = isset($project_surrender_amount[$project_id])? (float) str_replace(',', '', $project_surrender_amount[$project_id]): 0.0;
							if (!empty($tblId)) {
								$this->db->where('id', $tblId);
								$this->db->where('project_id', $project_id);
								$this->db->where('fund_demand_id', $fundid);
								$this->db->update('tbl_project_wise_fund_demand_process', [
									'project_surrender_amount' => $Surrenderamount
								]);
							} 
							$TotalSurrenderAmount += $Surrenderamount;
					}



			 $data = [
				
                'surrender_letter_ref_no' => $this->input->post('surrender_letter_ref_no'),
                'surrender_amt' => $TotalSurrenderAmount,
                'surrender_remarks' => $this->input->post('surrender_remarks'),
                'surrender_date' => $this->input->post('surrender_letter_date'),
                'surrender_by' => $userId,
            ];

		if(!empty($surrender_letter_upload)){
				$data['surrender_letter_upload'] = $surrender_letter_upload;
			}

		

		$this->db->where('id', $fundid);
		$updated = $this->db->update('tbl_fund_demand', $data);


        if ($updated) {
            echo json_encode(['status' => '1']);
        } else {
            echo json_encode(['status' => '0', 'message' => 'Database insert failed.']);
        }

    }



}
