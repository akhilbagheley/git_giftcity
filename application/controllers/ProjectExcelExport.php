<?php
defined('BASEPATH') or exit('No direct script access allowed');
use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ProjectExcelExport extends MY_Controller
{
    public function __construct()
    {
        parent::__Construct();

        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }

        isUserLoggedIn();

        $this->load->model('CustomMdl');
    }
    
    public function exportMonitoring()
	{
		include_once(FCPATH . 'vendor/excel/autoload.php');
		$spreadsheet = new Spreadsheet();
		$writer = new Xlsx($spreadsheet);
		$writer->setPreCalculateFormulas(false);
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Project Details');
		$userId = $this->session->userdata('cv_user_id');

		$department_id  = $this->input->post('department_id') ?? [];
		$project_id  = $this->input->post('project_id');
		$is_critical  = $this->input->post('is_critical');
		$project_category_id  = $this->input->post('project_category_id');
		$project_priority  = $this->input->post('project_priority');
		$national_priority  = $this->input->post('national_priority');
		$infrastructure_type  = $this->input->post('infrastructure_type');
		$monitoring_time  = $this->input->post('monitoring_time');
		$committee_approval  = $this->input->post('committee_approval');
		$mantri_approval  = $this->input->post('mantri_approval');
		$sfc_efc_psc_type  = $this->input->post('sfc_efc_psc_type');
		$sfc_efc_psc_approvals  = $this->input->post('sfc_efc_psc_approvals');
		$dpr_status  = $this->input->post('dpr_status');
		$technical_sanction  = $this->input->post('technical_sanction');
		$administrative_sanction  = $this->input->post('administrative_sanction');
		$tender_published  = $this->input->post('tender_published');
		$technical_evaluation  = $this->input->post('technical_evaluation');
		$financial_evaluation  = $this->input->post('financial_evaluation');
		$financial_sanction  = $this->input->post('financial_sanction');
		$loi_issued  = $this->input->post('loi_issued');
		$agreement_signed  = $this->input->post('agreement_signed');
		$work_order_issued  = $this->input->post('work_order_issued');

		$last_updated = $this->input->post('last_updated');
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');

		if ($start_date != '') {
			$start_date = date('Y-m-d', strtotime($start_date));
		}
		if ($end_date != '') {
			$end_date = date('Y-m-d', strtotime($end_date));
		}


		$whereCondi = ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1)  AND tbl_project.is_deleted=0';

		if (!empty($department_id)) {
			$department_id = implode(',', $department_id);
			if ($department_ids != '') {
				$whereCondi .= " AND (tbl_project.project_department_id IN($department_ids) OR tbl_project.executing_agency_id IN($department_ids))";
			}
		}
		$whereCondiTender = '';
		$whereCondisubtenderTender = '';
		if ($project_id > 0) {
			$whereCondi .= " AND tbl_project.project_id='$project_id'";
			$whereCondiTender = " AND p.project_id = '$project_id'";
			$whereCondisubtenderTender = " AND project_id = '$project_id'";

			// if ($project_id > 0) {
			// 	$whereCondi .= " AND tbl_project.project_id='$project_id'";
		}
		// if ($project_id > 0) {
		// 	$whereCondi .= " AND tbl_project.project_id='$project_id'";
		// }
		if (isset($is_critical) && $is_critical != '') {
			$whereCondi .= " AND tbl_project.is_critical_project='$is_critical'";
		}
		if (!empty($project_category) && $project_category > 0) {
			$whereCondi .= " AND tbl_project.project_category_id='$project_category'";
		}

		if ($project_priority != '' && $project_priority != '--Select--') {
			$whereCondi .= " AND tbl_project.project_priority=$project_priority";
		}

		if ($national_priority != '' && $national_priority != '--Select--') {
			$whereCondi .= " AND tbl_project.national_priority=$national_priority";
		}

		if ($infrastructure_type != '' && $infrastructure_type != '--Select--') {
			$whereCondi .= " AND tbl_project.infrastructure_type=$infrastructure_type";
		}

		if ($monitoring_time != '' && $monitoring_time != '--Select--') {
			$whereCondi .= " AND tbl_project.monitoring_time=$monitoring_time";
		}

		if ($committee_approval != '' && $committee_approval != '--Select--') {
			$whereCondi .= " AND tbl_project.committee_approval=$committee_approval";
		}

		if ($mantri_approval != '' && $mantri_approval != '--Select--') {
			$whereCondi .= " AND tbl_project.mantri_approval=$mantri_approval";
		}
		if ($sfc_efc_psc_type != '' && $sfc_efc_psc_type != '--Select--') {
			$whereCondi .= " AND tbl_project.sfc_efc_psc_type=$sfc_efc_psc_type";
		}
		if ($sfc_efc_psc_approvals != '' && $sfc_efc_psc_approvals != '--Select--') {
			$whereCondi .= " AND tbl_project.sfc_efc_psc_approvals=$sfc_efc_psc_approvals";
		}
		if ($dpr_status != '' && $dpr_status != '--Select--') {
			$whereCondi .= " AND tbl_project.dpr_status=$dpr_status";
		}
		if ($technical_sanction != '' && $technical_sanction != '--Select--') {
			$whereCondi .= " AND tbl_project.technical_sanction=$technical_sanction";
		}
		if ($administrative_sanction != '' && $administrative_sanction != '--Select--') {
			$whereCondi .= " AND tbl_project.administrative_sanction=$administrative_sanction";
		}
		if ($tender_published != '' && $tender_published != '--Select--') {
			$whereCondi .= " AND tbl_project.tender_published=$tender_published";
		}
		if ($technical_evaluation != '' && $technical_evaluation != '--Select--') {
			$whereCondi .= " AND tbl_project.technical_evaluation=$technical_evaluation";
		}
		if ($financial_evaluation != '' && $financial_evaluation != '--Select--') {
			$whereCondi .= " AND tbl_project.financial_evaluation=$financial_evaluation";
		}
		if ($financial_sanction != '' && $financial_sanction != '--Select--') {
			$whereCondi .= " AND tbl_project.financial_sanction=$financial_sanction";
		}

		if ($loi_issued != '' && $loi_issued != '--Select--') {
			$whereCondi .= " AND tbl_project.loi_issued=$loi_issued";
		}
		if ($agreement_signed != '' && $agreement_signed != '--Select--') {
			$whereCondi .= " AND tbl_project.agreement_signed=$agreement_signed";
		}
		if ($work_order_issued != '' && $work_order_issued != '--Select--') {
			$whereCondi .= " AND tbl_project.work_order_issued=$work_order_issued";
		}


		if ($start_date != '' && $end_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_completion_date <= '$end_date'";
		} elseif ($start_date != '') {
			$whereCondi .= " AND tbl_project.project_start_date >= '$start_date' AND tbl_project.project_start_date != '0000-00-00'";
		} elseif ($end_date != '') {
			$whereCondi .= " AND tbl_project.project_completion_date <= '$end_date' AND tbl_project.project_completion_date != '0000-00-00'";
		}

		if (!empty($last_updated)) {
			if ($last_updated == '7') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) <= 7 ";
			} elseif ($last_updated == '8-15') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) BETWEEN 8 AND 15 ";
			} elseif ($last_updated == '16-30') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) BETWEEN 16 AND 30 ";
			} elseif ($last_updated == '30+') {
				$whereCondi .= " AND DATEDIFF(NOW(), tbl_project.updated_on) > 30 ";
			}
		}

		// 1st table start
		// $where = array('project_type' => 'cv');
		// if ($this->input->get('status') != '') {
		// 	$where['project_status'] = $this->input->get('status');
		// }
		$sqlUserProject = "SELECT tbl_project.* FROM `tbl_project` WHERE project_status=1 AND is_deleted = 0 $whereCondi ORDER BY `tbl_project`.`project_title` ASC";

		$user_pro_list = $this->CommonMdl->rawQueryObj($sqlUserProject);

		//key value pair
		$proTitleArr = array();
		$dpt_ids = "";
		if (!empty($user_pro_list)) {
			foreach ($user_pro_list as $proVal) {
				if ($proVal->project_department_id != '') {
					$dpt_ids .= $proVal->project_department_id . ',';
				}
				// $proTitleArr[$proVal->project_id] = $proVal->group_name_id;
				$proTitleArr[$proVal->project_id] = $proVal->group_name_id;
			}
		}

		$budgetMapping = [];


		$departentListArr = $this->CommonMdl->getResult('tbl_agency', '*', array('agency_status' => 1));
		if (!empty($departentListArr)) {
			foreach ($departentListArr as $deptData) {
				$budgetMapping[$deptData->agency_id] = $deptData->agency_name;
			}
		}
		$data['budgetMapping'] = $budgetMapping;

		// tender info for excel downlolad
		// $tenderPublishedArr = $this->CommonMdl->rawQueryObj("SELECT tbl_project.project_id, COUNT(tbl_project_add_new_call.id) AS cntCall, tbl_project_add_new_call.status, tbl_project_add_new_call.tender_successful FROM tbl_project LEFT JOIN  tbl_project_add_new_call ON tbl_project.project_id = tbl_project_add_new_call.project_id AND tbl_project_add_new_call.status = 0 LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id GROUP BY tbl_project.project_id ORDER BY tbl_project_add_new_call.id DESC");
		$tenderPublishedArr = $this->CommonMdl->rawQueryObj("
				SELECT c.*,
					p.project_title,
					a.agency_name AS department_name,
					cnt.cntCall
				FROM tbl_project_add_new_call c
				LEFT JOIN tbl_project p ON p.project_id = c.project_id
				LEFT JOIN tbl_agency a ON a.agency_id = p.project_department_id
				-- Subquery for last inserted record per project
				INNER JOIN (
					SELECT project_id, MAX(id) AS max_id
					FROM tbl_project_add_new_call
					WHERE status = 0 $whereCondisubtenderTender
					GROUP BY project_id
				) latest ON latest.project_id = c.project_id AND latest.max_id = c.id
				-- Subquery for count of all calls per project
				LEFT JOIN (
					SELECT project_id, COUNT(*) AS cntCall
					FROM tbl_project_add_new_call
					WHERE status = 0 $whereCondisubtenderTender
					GROUP BY project_id
				) cnt ON cnt.project_id = c.project_id
				WHERE c.status = 0 $whereCondiTender
			");

		$tenderCallArr = [];
		$ordinals = [
			" -",
			"First Call",
			"Second Call",
			"Third Call",
			"Fourth Call",
			"Fifth Call",
			"Sixth Call",
			"Seventh Call",
			"Eighth Call",
			"Ninth Call",
			"Tenth Call",
			"Eleventh Call",
			"Twelfth Call",
			"Thirteenth Call",
			"Fourteenth Call",
			"Fifteenth Call",
			"Sixteenth Call",
			"Seventeenth Call",
			"Eighteenth Call",
			"Nineteenth Call",
			"Twentieth Call",
			"Twenty-First Call",
			"Twenty-Second Call",
			"Twenty-Third Call",
			"Twenty-Fourth Call",
			"Twenty-Fifth Call",
			"Twenty-Sixth Call",
			"Twenty-Seventh Call",
			"Twenty-Eighth Call",
			"Twenty-Ninth Call",
			"Thirtieth Call"
		];


		if (!empty($tenderPublishedArr)) {
			foreach ($tenderPublishedArr as $tenpubDAta) {
				// print_data($tenpubDAta);
				$tenderCallArr[$tenpubDAta->project_id] = ['cntcall' => $ordinals[(int)$tenpubDAta->cntCall], 'callStatus' => $tenpubDAta->tender_successful];
			}
		}
		// print_data($tenderCallArr);
		$data['tenderCallArr'] = $tenderCallArr;

		$sqlProjectAll = "SELECT 
				tbl_project.*,
				department_agency.agency_name AS department_agency_name,
				executing_agency.agency_name AS executing_agency_name,
				project_basic_type.type_name AS project_basic_type_name


			FROM tbl_project
			LEFT JOIN tbl_agency AS department_agency ON department_agency.agency_id = tbl_project.project_department_id
			LEFT JOIN tbl_agency AS executing_agency ON executing_agency.agency_id = tbl_project.executing_agency_id
			LEFT JOIN tbl_project_basic_type AS project_basic_type   ON project_basic_type.id = tbl_project.project_basic_type
			WHERE tbl_project.project_status = 1 AND tbl_project.is_deleted = 0 	$whereCondi

			ORDER BY tbl_project.project_title ASC
		";

		$listData1 = $this->CommonMdl->rawQueryObj($sqlProjectAll);


		$data['projects'] = [];
		foreach ($listData1 as $key => $project) {
			$res = getProjectStatus($project->project_id);
			$project->districtNames = '';
			$getDistrictIDS = (!empty($project->project_districts_id) && $project->project_districts_id != '') ? explode(",", $project->project_districts_id) : [];
			if (!empty($getDistrictIDS) && count($getDistrictIDS) > 0) {
				foreach ($getDistrictIDS as $dkey => $district) {
					if ($dkey == 0) {
						$project->districtNames .= getDistrictName($district);
					} else {
						$project->districtNames .= ", " . getDistrictName($district);
					}
				}
			}
			$getPhotoesOfProject = $this->CommonMdl->getResult('tbl_project_photo', '*', array('project_id' => $project->project_id, 'status' => 0));
			$project->photoesCount =  (!empty($getPhotoesOfProject) && count($getPhotoesOfProject) > 0) ? count($getPhotoesOfProject) : 'No';

			$getKMLOfProject = $this->CommonMdl->getResult('tbl_project_location_mapping', '*', array('project_id' => $project->project_id));

			$project->kmlProjectCount =  (!empty($getKMLOfProject) && count($getKMLOfProject) > 0) ? 'Yes' : 'No';

			if ($res->actualProgress >= 100) {
				$project->project_completed = 1;
			} else {
				$project->project_completed = 0;
			}
			if ($this->input->get('completed') != '' && $this->input->get('completed') == 1) {
				if ($project->project_completed == 1) {
					array_push($data['projects'], $project);
				}
			} else {
				array_push($data['projects'], $project);
			}
		}
		$physicalProgressArr = projectPhysicalProgressNew();



		//	print_data($physicalProgressArr);
		$progressArr = [];
		if (!empty($physicalProgressArr)) {
			foreach ($physicalProgressArr as $physiData) {
				$progressArr[$physiData['p_id']]['physical_progress'] = number_format($physiData['actualProgress'], 2);
				$progressArr[$physiData['p_id']]['expected_physical_progress'] = number_format($physiData['requiredPercentage'], 2);
				$progressArr[$physiData['p_id']]['financial_progress'] = number_format($physiData['requiredPercentage'], 2);
				$progressArr[$physiData['p_id']]['actual_end_date'] = !empty($physiData['end']) ? date('Y-m-d', $physiData['end'] / 1000)  : '';
				$progressArr[$physiData['p_id']]['Planned_end_date'] =  !empty($physiData['expectedEndDateValue'])
					? date('Y-m-d', strtotime($physiData['expectedEndDateValue'])) :  $progressArr[$physiData['p_id']]['actual_end_date'];
				$progressArr[$physiData['p_id']]['taskDelayedBy'] = $physiData['taskDelayedBy'];
			}
		}
		$data['progressArr'] = $progressArr;

		$tenderPublishedArr = $this->CommonMdl->rawQueryObj("SELECT tbl_project.project_id,tbl_project.project_title,tbl_project_add_new_call.* FROM tbl_project_add_new_call LEFT JOIN  tbl_project ON tbl_project.project_id = tbl_project_add_new_call.project_id AND tbl_project_add_new_call.status = 0 LEFT JOIN tbl_agency ON tbl_agency.agency_id = tbl_project.project_department_id WHERE tbl_project.project_status=1 AND tbl_project.is_deleted = 0 $whereCondi ORDER BY tbl_project_add_new_call.project_id ASC");
		// print_data($tenderPublishedArr);

		$projectCategoryArr = [];
		$CategoryListArr = $this->CommonMdl->getResult('tbl_project_category', '*', array('category_status' => 1, 'category_delete_status' => 'no'));
		if (!empty($CategoryListArr)) {
			foreach ($CategoryListArr as $deptData) {
				$projectCategoryArr[$deptData->project_category_id] = $deptData->category_name;
			}
		}
		$data['projectCategoryArr'] = $projectCategoryArr;
		$data['CategoryListArr'] = $CategoryListArr;
		// 1st table
		// print_data($listData1);
		if (!empty($listData1)) {
			$counter1 = 6;
			$cnt = 1;
			foreach ($listData1 as $key => $project) {
				if ($key == 0) {


					$headingElementArr1 = [
						'Sr No',
						'Project ID',
						'Project Code',
						'Project Name',
						'Project Details',
						'Project Type',
						'Lead Department',
						'Executing Department',
						'Project Category',
						'Districts',
						'Proposed Tentative Cost',
						'Status',
						'Critical Project',
						'Project Priority',
						'Infrastructure Type',
						'Monitoring Frequency',
						'Project Features',
						'Project KPI ',

						$this->lang->line('simhasth_committee_approval') .'',
						$this->lang->line('simhasth_committee_approval') .' Date',
						$this->lang->line('simhasth_committee_approval') .' Amount (₹)',
						$this->lang->line('simhasth_committee_approval') .' Document',

						
						$this->lang->line('cs_committee_approval') .'',
						$this->lang->line('cs_committee_approval') .' Date',
						$this->lang->line('cs_committee_approval') .' Sanctioned Amount (₹)',
						$this->lang->line('cs_committee_approval') .' Document',

						$this->lang->line('mantri_parishad_approval') .'',
						$this->lang->line('mantri_parishad_approval') .' Date',
						$this->lang->line('mantri_parishad_approval') .' Sanctioned Amount (₹)',
						$this->lang->line('mantri_parishad_approval') .' Document',

						$this->lang->line('sfc_efc_psc_approvals') .' Required',
						$this->lang->line('sfc_efc_psc_approvals') .' Application Date',
						$this->lang->line('sfc_efc_psc_approvals') .' Date',
						$this->lang->line('sfc_efc_psc_approvals') .' Document',

						'DPR Status',
						'DPR Start Date',
						'DPR Complete Date',
						'Land Acquisition Required?',
						'Land Acquisition Status',
						'Land Type',
						'Land Acquisition Description',
						'Land Acquisition Area (In acres)',
						'Land Acquisition Amount (₹)',
						'Compensation Amount (₹)',
						'Tender Published',
						'Tender Latest Call',
						'Tender Published Date',
						'Tender Closing Date',
						'Technical Evaluation?',
						'Technical Evaluation Date',
						'Financial Evaluation?',
						'Financial Evaluation Date',
						'Financial Sanction?',
						'Financial Sanction Date',
						'Latest Tender Call Status',
						'Remarks (On Failure) ',
						'Vendor (Contractor) Onboard?',
						'Vendor Name',
						'LOI Issued?',
						'LOI Date',
						'Agreement Signed?',
						'Agreement Date',
						'Agreement Amount (₹)',
						'Work Order Issued?',
						'Work Order Issue Date',
						'Project Start Date',
						'Project End Date',
						'Photos Uploaded',
						'KML Uploaded',
						'Project Plan',
						'Financial Progress%',
						'Financial Progress In Amount',
						'NOC Created',
						'NOC',
						'Pending NOC',
						'Project Added On',
						'Latest Remark',
						$this->lang->line('sfc_efc_psc_approvals') .' Amount',
						'DPR Amount',
						'Last Photo Uploded',
						'Manpower Uploded',
						'KPI Uploded',
						'Feature Uploded',
						'Design & Drowing Uploded',
						'Actual Physical Progress (As Per Project Plan)',
						'Expected Physical Progress',

					
						'DPR Uploded',
						
						'Tender Published (Latest Call) Document Uploaded',
						'LOI Document Uploaded',
						'Signed Agreement Uploaded',
						'Work Order Uploaded',

						'Total Task',
						'Total Activities',
						'Is Project Plan Valid',

						

						'Actual End Date',
						'Planned End Date',
						'No Of Delay In days',
						'Project Last Updated',


					];
					$column1 = 'A';
					$sheet->mergeCells('A1:AP1');
					$sheet->mergeCells('A2:AP2');
					$sheet->setCellValue($column1 . '2', $this->lang->line('project_name_tittle') . " Active Projects Data (Project Monitoring Module)");
					$sheet->mergeCells('A3:AP3');
					$sheet->mergeCells('A4:AP4');

					$sheet->setCellValue($column1 . '3', "Date & Time: " . date('d/m/Y H:i'));

					foreach ($headingElementArr1 as $headingEle1) {
						$sheet->setCellValue($column1 . '5', $headingEle1);
						$column1++;
					}
				}


				 $getPhotoesOfProject = $this->CommonMdl->getResult('tbl_project_docs', '*', array('project_id' => $project->project_id, 'is_delete' => 0));
				$hasCSCommitteeDoc = $hasDivisionalCommitteeDoc = $hasMantriParishadDoc = $hasSfcEfcPscDoc = $hasdprUploded = $technical_doc_arr = $administrative_doc_arr = $tender_published_doc_arr = $vendor_doc_arr =  $agreement_doc_arr = $work_order_doc_arr = 'No';
				foreach ($getPhotoesOfProject as $doc) {

					if ($doc->doc_field_name == 'divisonal_committee_doc_arr') {
						$hasDivisionalCommitteeDoc = 'Yes';
						//break; // No need to loop further if found
					}

					if ($doc->doc_field_name == 'cs_committee_doc_arr') {
						$hasCSCommitteeDoc = 'Yes';
						//break;
					}

					if ($doc->doc_field_name == 'mantri_parishad_doc_arr') {
						$hasMantriParishadDoc =  'Yes';
						//	break;
					}

					if ($doc->doc_field_name == 'sfc_efc_psc_doc_arr') {
						$hasSfcEfcPscDoc = 'Yes';
						//	break;
					}

					if ($doc->doc_field_name == 'pro_detail_doc_arr') {
						$hasdprUploded = 'Yes';
						//	break;
					}
					if ($doc->doc_field_name == 'technical_doc_arr') {
						$technical_doc_arr = 'Yes';
						//	break;
					}
					if ($doc->doc_field_name == 'administrative_doc_arr') {
						$administrative_doc_arr = 'Yes';
						//	break;
					}
					if ($doc->doc_field_name == 'tender_published_doc_arr') {
						$tender_published_doc_arr = 'Yes';
						//	break;
					}
					if ($doc->doc_field_name == 'vendor_doc_arr') {
						$vendor_doc_arr = 'Yes';
						//	break;
					}
					if ($doc->doc_field_name == 'agreement_doc_arr') {
						$agreement_doc_arr = 'Yes';
						//	break;
					}
					if ($doc->doc_field_name == 'work_order_doc_arr') {
						$work_order_doc_arr = 'Yes';
						//	break;
					}
				}




				// Now add project row data (you should create logic here based on $project)


              



				$col = 'A';
				$sheet->setCellValue($col++ . $counter1, $cnt); // Sr No
				$sheet->setCellValue($col++ . $counter1, $project->project_id); // Project ID
				$sheet->setCellValue($col++ . $counter1, $project->project_code); // Project Code
				$sheet->setCellValue($col++ . $counter1, $project->project_title); // Project Name
				$sheet->setCellValue($col++ . $counter1, $project->project_details); // Project Details
				$sheet->setCellValue($col++ . $counter1, $project->project_basic_type_name); // Project Details
				$sheet->setCellValue($col++ . $counter1, $project->department_agency_name); // Project Name
				$sheet->setCellValue($col++ . $counter1, $project->executing_agency_name); // Project Name
				$sheet->setCellValue($col++ . $counter1, $projectCategoryArr[$project->project_category_id] ?? '-'); // Project Category
				$sheet->setCellValue($col++ . $counter1, $project->districtNames); // Project district Names
				$sheet->setCellValue($col++ . $counter1, $project->proposed_tentative_cost); // Project proposed_tentative_cost
				$sheet->setCellValue($col++ . $counter1, $project->project_status == 1 ? 'Active' : 'IN-Active'); // Status


				$isCritical = $project->is_critical_project;

				if ($isCritical === null || $isCritical === '') {
					$sheet->setCellValue($col++ . $counter1, '-');
				} elseif ($isCritical == 1) {
					$sheet->setCellValue($col++ . $counter1, 'Yes');
				} elseif ($isCritical == 0) {
					$sheet->setCellValue($col++ . $counter1, 'No');
				} else {
					$sheet->setCellValue($col++ . $counter1, '-');
				} // Critical Project


				// Define a map from priority codes to labels
				$priorityMap = [1 => 'High', 2 => 'Medium', 3 => 'Low',];
				// Lookup the label, defaulting to '-'
				$projectPriority = $priorityMap[$project->project_priority] ?? '-';
				// Write the priority to the sheet
				$sheet->setCellValue($col++ . $counter1, $projectPriority);
				// Priority




				//==============Infrastructure Type ==================
				$typeMap = [1 => 'Temporary',  2 => 'Permanent',];
				$infrastructureLabel = $typeMap[$project->infrastructure_type] ?? '-';
				$sheet->setCellValue($col++ . $counter1, $infrastructureLabel);

				//==============Monitoring Frequency ===================
				$typeMap = [1 => 'Weekly',  2 => 'Half Monthly',  3 => 'Monthly',];
				$monitoringTimeLabel = $typeMap[$project->monitoring_time] ?? '-';
				$sheet->setCellValue($col++ . $counter1, $monitoringTimeLabel);

				//==============Project Features =================
				$sheet->setCellValue($col++ . $counter1, isProjectFeatures($project->project_id)); // Project PLAN

				//================Project KPI =========================
				$sheet->setCellValue($col++ . $counter1, isProjectKPI($project->project_id)); // Project KPI




				$DivisionalCommitteeApproval = '-';
				$DivisionalCommitteeApprovalDate = '-';
				$DivisionalSanctionedAmount = '-';

				if (isset($project->division_committee_approval)) {
					switch ($project->division_committee_approval) {
						case 1:
							$DivisionalCommitteeApproval = 'Completed';
							$DivisionalCommitteeApprovalDate = $project->division_committee_approval_date ? date('d-m-Y', strtotime($project->division_committee_approval_date)) : '-';
							$DivisionalSanctionedAmount = $project->division_committee_sanctioned_amount;
							break;
						case 2:
							$DivisionalCommitteeApproval = 'Pending';
							break;
						case 3:
							$DivisionalCommitteeApproval = 'Not Required';
							break;
					}
				}

				$sheet->setCellValue($col++ . $counter1, $DivisionalCommitteeApproval); // 
				$sheet->setCellValue($col++ . $counter1, $DivisionalCommitteeApprovalDate); // 
				$sheet->setCellValue($col++ . $counter1, (!empty($DivisionalSanctionedAmount) || $DivisionalSanctionedAmount === '0' || $DivisionalSanctionedAmount === 0) ? $DivisionalSanctionedAmount : '-');
				$sheet->setCellValue($col++ . $counter1, $hasDivisionalCommitteeDoc); // Divisional Committee Approved Doc






				$csCommitteeApproval = '-';
				$csCommitteeApprovalDate = '-';
				$csSanctionedAmount = '-';

				if (isset($project->committee_approval)) {
					switch ($project->committee_approval) {
						case 1:
							$csCommitteeApproval = 'Completed';
							$csCommitteeApprovalDate = $project->committee_approval_date ? date('d-m-Y', strtotime($project->committee_approval_date)) : '-';
							$csSanctionedAmount = $project->cs_sanctioned_amount;
							break;
						case 2:
							$csCommitteeApproval = 'Pending';
							break;
						case 3:
							$csCommitteeApproval = 'Not Required';
							break;
					}
				}

				$sheet->setCellValue($col++ . $counter1, $csCommitteeApproval); // 
				$sheet->setCellValue($col++ . $counter1, $csCommitteeApprovalDate); // 
				$sheet->setCellValue($col++ . $counter1, (!empty($csSanctionedAmount) || $csSanctionedAmount === '0' || $csSanctionedAmount === 0) ? $csSanctionedAmount : '-');
				$sheet->setCellValue($col++ . $counter1, $hasCSCommitteeDoc); // CS Committee Approved Doc

				// CS Committee Sanctioned Amount (₹)
				$mantriCommitteeApproval = '-';
				$mantriCommitteeApprovalDate = '-';
				$mantriSanctionedAmount = '-';
				if (isset($project->mantri_approval)) {
					switch ($project->mantri_approval) {
						case 1:
							$mantriCommitteeApproval = 'Completed';
							$mantriCommitteeApprovalDate = $project->mantri_approval_date ? date('d-m-Y', strtotime($project->mantri_approval_date)) : '-';
							$mantriSanctionedAmount = $project->mantri_sanctioned_amount;
							break;
						case 2:
							$mantriCommitteeApproval = 'Pending';
							break;
						case 3:
							$mantriCommitteeApproval = 'Not Required';
							break;
					}
				}

				$sheet->setCellValue($col++ . $counter1, $mantriCommitteeApproval); //Mantri Parishad Approval
				$sheet->setCellValue($col++ . $counter1, $mantriCommitteeApprovalDate); // Mantri Parishad Approval Date
				$sheet->setCellValue($col++ . $counter1, $mantriSanctionedAmount); // Mantri Parishad Sanctioned Amount (₹)
				$sheet->setCellValue($col++ . $counter1, $hasMantriParishadDoc); // Mantri Parishad  Approved Doc



				//==============================
				$approvalMap = [1 => 'Completed', 2 => 'Pending', 3 => 'Not Required',];
				$SFCapprovalLabel = $approvalMap[$project->sfc_efc_psc_approvals] ?? '';

				$sheet->setCellValue($col++ . $counter1, $SFCapprovalLabel); // SFC/EFC/PSC Approval Required

				$SFCEFCPendingDate = $project->efc_psc_pending_date ? date('d-m-Y', strtotime($project->efc_psc_pending_date)) : '-';
				$sheet->setCellValue($col++ . $counter1, $SFCEFCPendingDate); // SFC/EFC/PSC Application Date

				$SFCEFCapprovalDate = $project->efc_psc_approval_date ? date('d-m-Y', strtotime($project->efc_psc_approval_date)) : '-';
				$sheet->setCellValue($col++ . $counter1, $SFCEFCapprovalDate); // SFC/EFC/PSC Approval Date

				$sheet->setCellValue($col++ . $counter1, $hasSfcEfcPscDoc); // Sfc/Efc/Psc  Approved Doc






				$dprStatus = '-';
				$dprStatusStartDate = '-';
				$dprStatusCompletionDate = '-';
				if (isset($project->dpr_status)) {
					switch ($project->dpr_status) {
						case 1:
							$dprStatus = 'Under Preparation';
							$dprStatusStartDate = $project->pro_start_date ? date('d-m-Y', strtotime($project->pro_start_date)) : '-';
							break;
						case 2:
							$dprStatus = 'Prepared';
							$dprStatusStartDate = $project->pro_start_date ? date('d-m-Y', strtotime($project->pro_start_date)) : '-';
							$dprStatusCompletionDate = $project->pro_completion_date ? date('d-m-Y', strtotime($project->pro_completion_date)) : '-';
							break;
						case 3:
							$dprStatus = 'Tender with DPR';
							break;
						case 4:
							$dprStatus = 'DPR Not Required';
							break;
					}
				}
				$sheet->setCellValue($col++ . $counter1, $dprStatus);
				$sheet->setCellValue($col++ . $counter1, $dprStatusStartDate); // DPR Start Date
				$sheet->setCellValue($col++ . $counter1, $dprStatusCompletionDate); // DPR Complete Date

				$landAcquisitionReq = $project->land_acquisition_req;
				$landAcquisitionStatus = '-';
				if ($landAcquisitionReq === null || $landAcquisitionReq === '') {
					$sheet->setCellValue($col++ . $counter1, '-');
				} elseif ($landAcquisitionReq == 1) {
					$sheet->setCellValue($col++ . $counter1, 'Yes');
					if ($project->land_acquisition_status == 1) {
						$landAcquisitionStatus = 'Started';
					} elseif ($project->land_acquisition_status === 2) {
						$landAcquisitionStatus = 'To be Started';
					} elseif ($project->land_acquisition_status === 3) {
						$landAcquisitionStatus = 'Pending for Approval';
					}
				} elseif ($landAcquisitionReq == 0) {
					$sheet->setCellValue($col++ . $counter1, 'No');
				} else {
					$sheet->setCellValue($col++ . $counter1, '-');
				} // Land Acquisition Required?

				$sheet->setCellValue($col++ . $counter1, $landAcquisitionStatus);
				// Land Acquisition Status
				$landDescription = '-';
				$landArea = '-';
				$landAcquisitionAmount = '-';
				$landCompensationAmount = '-';
				$landTypeMap = [1 => 'Public', 2 => 'Private', 3 => 'Both'];
				$landType = '-';

				if ($project->land_acquisition_status == 1) {
					$landType = $landTypeMap[$project->land_type] ?? '-';
					$landDescription = !empty($project->land_description) ? $project->land_description : '-';
					$landArea = !empty($project->land_area) ? $project->land_area : '-';
					$landAcquisitionAmount = $project->land_acquisition_amount;
					$landCompensationAmount = $project->land_compensation_amount;
				}
				$sheet->setCellValue($col++ . $counter1, $landType); // Land Type

				$sheet->setCellValue($col++ . $counter1, $landDescription);
				// Land Acquisition Description
				$sheet->setCellValue($col++ . $counter1, $landArea);
				// Land Acquisition Area (In acres)


				$sheet->setCellValue($col++ . $counter1, $landAcquisitionAmount); // Land Acquisition Amount (₹)
				$sheet->setCellValue($col++ . $counter1, $landCompensationAmount); // Compensation Amount (₹)

				
				//============================14-07-2025 ===========================================

				$tenderLabel = $project->tender_published == 1  ? 'Yes' : ($project->tender_published == 0  ? 'No' : '-');
				$sheet->setCellValue($col++ . $counter1, $tenderLabel); //'Tender Published',
				$statustenderdata = '';
				if (isset($tenderCallArr[$project->project_id]) && $project->tender_published == 1) {
					if ($tenderCallArr[$project->project_id]['cntcall'] == 1) {
						// 1->yes, 0->no, 2->inprocess
						//$statustenderdata = "(Successfull)";
					} elseif ($tenderCallArr[$project->project_id]['cntcall'] == 0) {
						//$statustenderdata =  "(Failed)";
					} else {
						//	$statustenderdata =  "(In-Progress)";
					}
					$sheet->setCellValue($col++ . $counter1, $tenderCallArr[$project->project_id]['cntcall'] . ' ' . $statustenderdata);
				} else {
					$sheet->setCellValue($col++ . $counter1, '-');
				}

				$TenderPublishedDate = $project->tender_published_date ? date('d-m-Y', strtotime($project->tender_published_date)) : '-';
				$sheet->setCellValue($col++ . $counter1, $TenderPublishedDate); //tender_published_date

				$TenderClosingDate = $project->tender_closing_date ? date('d-m-Y', strtotime($project->tender_closing_date)) : '-';
				$sheet->setCellValue($col++ . $counter1, $TenderClosingDate); // tender_closing_date

				$TechnicalEvaluation = $project->technical_evaluation == 1  ? 'Yes' : ($project->technical_evaluation == 0  ? 'No' : '-');
				$sheet->setCellValue($col++ . $counter1, $TechnicalEvaluation); //'technical_evaluation',

				$TechnicalEvaluationDate = $project->technical_evaluation_date ? date('d-m-Y', strtotime($project->technical_evaluation_date)) : '-';
				$sheet->setCellValue($col++ . $counter1, $TechnicalEvaluationDate); // technical_evaluation_date

				$FinancialEvaluation = $project->financial_evaluation == 1  ? 'Yes' : ($project->financial_evaluation == 0  ? 'No' : '-');
				$sheet->setCellValue($col++ . $counter1, $FinancialEvaluation); //'financial_evaluation',

				$FinancialEvaluationDate = $project->financial_evaluation_date ? date('d-m-Y', strtotime($project->financial_evaluation_date)) : '-';
				$sheet->setCellValue($col++ . $counter1, $FinancialEvaluationDate); //'financial_evaluation_date',

				$FinancialSanction = $project->financial_sanction == 1  ? 'Yes' : ($project->financial_sanction == 0  ? 'No' : '-');
				$sheet->setCellValue($col++ . $counter1, $FinancialSanction); //'financial_sanction',

				$FinancialSanctionDate = $project->financial_sanction_date ? date('d-m-Y', strtotime($project->financial_sanction_date)) : '-';
				$sheet->setCellValue($col++ . $counter1, $FinancialSanctionDate);

				if ($project->tender_successful == 1) {
					$LatestTenderCallStatus = 'Yes';
				} elseif ($project->tender_successful == 0) {
					$LatestTenderCallStatus = 'No';
				} elseif ($project->tender_successful == 2) {
					$LatestTenderCallStatus = 'In Progress';
				} else {
					$LatestTenderCallStatus = '-';
				}
				$sheet->setCellValue($col++ . $counter1, $LatestTenderCallStatus); //'tender_successful',

				$sheet->setCellValue($col++ . $counter1, $project->tender_reason); //'tender_reason',





				//======================================================

				$venderOnboard = $project->vender_onboard;

				$vendorName = '-';
				$loiIssued = '-';
				$agreementSigned = '-';
				$workOrderIssued = '-';
				$implementationStarted = '-';

				if ($venderOnboard === null || $venderOnboard === '') {
					$sheet->setCellValue($col++ . $counter1, '-');
				} elseif ($venderOnboard == 1) {
					$sheet->setCellValue($col++ . $counter1, 'Yes');
					$vendorName = $project->vendor_name;
					$loiIssued = $project->loi_issued;
					$agreementSigned = $project->agreement_signed;
					$workOrderIssued = $project->work_order_issued;
					$implementationStarted = $project->implementation_start;
				} elseif ($venderOnboard == 0) {
					$sheet->setCellValue($col++ . $counter1, 'No');
				} else {
					$sheet->setCellValue($col++ . $counter1, '-');
				}
				// Vendor (Contractor) Onboard?
				$sheet->setCellValue($col++ . $counter1, $vendorName); // Vendor Name

				$loiDate = '-';
				if ($loiIssued === null || $loiIssued === '') {
					$sheet->setCellValue($col++ . $counter1, '-');
				} elseif ($loiIssued == 1) {
					$sheet->setCellValue($col++ . $counter1, 'Yes');
					$loiDate = $project->loi_date ? date('d-m-Y', strtotime($project->loi_date)) : '-';
				} elseif ($loiIssued == 0) {
					$sheet->setCellValue($col++ . $counter1, 'No');
				} else {
					$sheet->setCellValue($col++ . $counter1, '-');
				}
				// LOI Issued
				$sheet->setCellValue($col++ . $counter1, $loiDate); //'LOI Date'


				$agreementSignedDate = '-';
				$agreementAmount = '-';
				if ($agreementSigned === null || $agreementSigned === '') {
					$sheet->setCellValue($col++ . $counter1, '-');
				} elseif ($agreementSigned == 1) {
					$sheet->setCellValue($col++ . $counter1, 'Yes');
					$agreementSignedDate = $project->agreement_date ? date('d-m-Y', strtotime($project->agreement_date)) : '-';
					$agreementAmount = $project->agreement_amount;
				} elseif ($agreementSigned == 0) {
					$sheet->setCellValue($col++ . $counter1, 'No');
				} else {
					$sheet->setCellValue($col++ . $counter1, '-');
				}
				//'Agreement Signed?'
				$sheet->setCellValue($col++ . $counter1, $agreementSignedDate); // Agreement Date



				$sheet->setCellValue($col++ . $counter1, $agreementAmount);
				// Agreement Amount (₹)


				$workOrderIssuedDate = '-';
				if ($workOrderIssued === null || $workOrderIssued === '') {
					$sheet->setCellValue($col++ . $counter1, '-');
				} elseif ($workOrderIssued == 1) {
					$sheet->setCellValue($col++ . $counter1, 'Yes');
					$workOrderIssuedDate = $project->work_order_issued_date ? date('d-m-Y', strtotime($project->work_order_issued_date)) : '-';
				} elseif ($workOrderIssued == 0) {
					$sheet->setCellValue($col++ . $counter1, 'No');
				} else {
					$sheet->setCellValue($col++ . $counter1, '-');
				}
				//Work Order Issued?

				$implementionStartDate = '-';
				$implementionCompletionDate = '-';

				if ($workOrderIssued == 1) {
					$implementionStartDate = $project->project_start_date ? date('d-m-Y', strtotime($project->project_start_date)) : '-';
					$implementionCompletionDate	= $project->project_completion_date ? date('d-m-Y', strtotime($project->project_completion_date)) : '-';
				}

				$sheet->setCellValue($col++ . $counter1, $workOrderIssuedDate); // Work Order Issue Date
				$sheet->setCellValue($col++ . $counter1, $implementionStartDate); // Project Start Date
				$sheet->setCellValue($col++ . $counter1, $implementionCompletionDate); // Project End Date



				$sheet->setCellValue($col++ . $counter1, $project->photoesCount); // Project photoes Count
				$sheet->setCellValue($col++ . $counter1, $project->kmlProjectCount); // Project kml Count



				$sheet->setCellValue($col++ . $counter1, isProjectPlanReady($project->project_id)); // Project PLAN


				$sheet->setCellValue($col++ . $counter1, $project->financial_progress ?? '0.00'); // Financial Progress%

				$sheet->setCellValue($col++ . $counter1, $project->fund_disbursed ?? '0.00'); // Financial Progress Amount

				$sheet->setCellValue($col++ . $counter1, isProjectNoc($project->project_id, 'NOC_CREATED')); // NOC Created
				$sheet->setCellValue($col++ . $counter1, isProjectNoc($project->project_id, 'NOC_NUMBER')); // NOC  NOC_NUMBER
				$sheet->setCellValue($col++ . $counter1, isProjectNoc($project->project_id, 'NOC_PENDING')); // Pending NOC   NOC_PENDING

				$sheet->setCellValue($col++ . $counter1, date('d-m-Y', strtotime($project->created_on))); //Project added on date

				$projectRemark = remark_letest($project->project_id);
				$projectRemarkadded = '';

				if (!empty($projectRemark) && !empty($projectRemark->project_remark)) {
					$projectRemarkadded = $projectRemark->project_remark;
				}

				$sheet->setCellValue($col++ . $counter1, $projectRemarkadded); //Project remark as on date

				$sfc_efc_psc_sanctioned_amount = $project->sfc_efc_psc_sanctioned_amount;
				$sheet->setCellValue($col++ . $counter1, $sfc_efc_psc_sanctioned_amount); //Project sfc_efc_psc_sanctioned_amount

				$dpr_amount = $project->dpr_amount;
				$sheet->setCellValue($col++ . $counter1, $dpr_amount); //Project dpr_amount

				$Photo_summary = get_project_photo_summary($project->project_id);
				$lastPhotoDateTime = (!empty($Photo_summary->last_uploaded) ? date('d-m-Y H:i:s', strtotime($Photo_summary->last_uploaded)) : '');
				$sheet->setCellValue($col++ . $counter1, $lastPhotoDateTime); //Project Last Photo Uploded

				$ManPowesummary = get_manpower_machinery_summary($project->project_id);
				$ManPowelastDate =  (!empty($ManPowesummary->last_created) ? date('d-m-Y H:i:s', strtotime($ManPowesummary->last_created)) : '');
				$sheet->setCellValue($col++ . $counter1, $ManPowelastDate); //Project Manpower Uploded

				$kpiData = get_kpi_summary($project->project_id);
				$sheet->setCellValue($col++ . $counter1, $kpiData->total_kpi); //Project KPI Uploded

				$featureData = get_project_feature_summary($project->project_id);
				$sheet->setCellValue($col++ . $counter1, $featureData->total_features); //Project Feature Uploded

				$designDrawingData = get_design_drawing_summary($project->project_id);

				$sheet->setCellValue($col++ . $counter1, (isset($designDrawingData->last_status) && $designDrawingData->last_status != '') ? $designDrawingData->last_status : ''); //Project Design & Drowing Uploded


				


				$actualPhysicalProgress = ($project->physical_progress !== null && $project->physical_progress !== '')
					? number_format((float)$project->physical_progress, 2, '.', '')
					: ($progressArr[$project->project_id]['physical_progress'] ?? '0.00');
				$sheet->setCellValue($col++ . $counter1, $actualPhysicalProgress); // Actual Physical Progress%
				$sheet->setCellValue($col++ . $counter1, $progressArr[$project->project_id]['expected_physical_progress'] ?? '0.00'); // Expected Physical Progress%

				
				$sheet->setCellValue($col++ . $counter1, $hasdprUploded); // DPR  Approved Doc
				
				$sheet->setCellValue($col++ . $counter1, $tender_published_doc_arr);  //Tender Published (Latest Call) Document Uploaded
				$sheet->setCellValue($col++ . $counter1, $vendor_doc_arr);  //LOI Document Uploaded
				$sheet->setCellValue($col++ . $counter1, $agreement_doc_arr);  //Signed Agreement Uploaded
				$sheet->setCellValue($col++ . $counter1, $work_order_doc_arr);  // Work Order Uploaded

				$getPlanData = getProjectPlanDetails($project->project_id);

				$sheet->setCellValue($col++ . $counter1, (!empty($getPlanData) && $getPlanData['total_tasks'] > 0) ? $getPlanData['total_tasks'] : 0); // 	'Total Task',
				$sheet->setCellValue($col++ . $counter1, (!empty($getPlanData) && $getPlanData['total_activities'] > 0) ? $getPlanData['total_activities'] : 0); // 	'Total Activities',
				$sheet->setCellValue($col++ . $counter1, (!empty($getPlanData) && $getPlanData['is_valid'] > 0) ? $getPlanData['is_valid'] : ''); // 	'Is Project Plan Valid'


				
				$plannedEnd = !empty($progressArr[$project->project_id]['Planned_end_date'])
					? date('d-m-Y', strtotime($progressArr[$project->project_id]['Planned_end_date']))
					: '-';

				$actualEnd = !empty($progressArr[$project->project_id]['actual_end_date'])
					? date('d-m-Y', strtotime($progressArr[$project->project_id]['actual_end_date']))
					: '-';

				$sheet->setCellValue($col++ . $counter1, $actualEnd);  // Actual End Date
				$sheet->setCellValue($col++ . $counter1, $plannedEnd); // Planned End Date

				$taskDelayedBy = $progressArr[$project->project_id]['taskDelayedBy'] ?? '';
				$progressArr[$project->project_id]['taskDelayedBy'] = str_replace(['<br>', '<br/>'], '', (string)$taskDelayedBy);

				$sheet->setCellValue($col++ . $counter1, $progressArr[$project->project_id]['taskDelayedBy'] ?? '-'); // taskDelayedBy

				$sheet->setCellValue($col++ . $counter1, $project->updated_on ? date('d-m-Y H:i', strtotime($project->updated_on)) : '-'); // Project Last Updated



				$counter1++;
				$cnt++;
			}
		} else {
			$headingElementArr1 = [
				'Sr No',
				'Project ID',
				'Project Name',
				'Project Details',
				'Lead Department',
				'Executing Department',
				'Project Category',
				'Critical Project',
				'Expected Completion Date',
				'Is Group Project?',
				'Group Name',
				'Financial Progress%',
				'Status',
				$this->lang->line('cs_committee_approval') .'',
				$this->lang->line('cs_committee_approval') .' Date',
				$this->lang->line('cs_committee_approval') .' Sanctioned Amount (₹)',
				$this->lang->line('mantri_parishad_approval') .'',
				$this->lang->line('mantri_parishad_approval') .' Date',
				$this->lang->line('mantri_parishad_approval') .' Sanctioned Amount (₹)',
				
				'DPR Status',
				'DPR Start Date',
				'DPR Complete Date',
				'Land Acquisition Required?',
				'Land Acquisition Status',
				'Land Type',
				'Land Acquisition Description',
				'Land Acquisition Area (In acres)',
				'Land Acquisition Amount (₹)',
				'Compensation Amount (₹)',
				
				'Vendor (Contractor) Onboard?',
				'Vendor Name',
				'LOI Issued?',
				'LOI Date',
				'Agreement Signed?',
				'Agreement Date',
				'Agreement Amount (₹)',
				'Work Order Issued?',
				'Work Order Issue Date',
				'Project Start Date',
				'Project End Date'
			];
			$column1 = 'A';
			$sheet->mergeCells('A1:AP1');
			$sheet->mergeCells('A2:AP2');
			$sheet->setCellValue($column1 . '2', $this->lang->line('project_name_tittle')." (Project Monitoring Module)");
			$sheet->mergeCells('A3:AP3');
			$sheet->mergeCells('A4:AP4');

			$sheet->setCellValue($column1 . '3', "Date & Time: " . date('d/m/Y H:i'));

			foreach ($headingElementArr1 as $headingEle1) {
				$sheet->setCellValue($column1 . '5', $headingEle1);
				$column1++;
			}
			$sheet->setCellValue('A6', "No record found");
		}
		// end 1st table

		


		$fileName = "Monitoring_" . date("Ymd_His") . ".xlsx";

			$uploadDir = FCPATH . 'uploads/project-excel/';

			if (!is_dir($uploadDir)) {mkdir($uploadDir, 0777, true);}

			if (!is_writable($uploadDir)) {
				echo json_encode([
					'status' => 'error',
					'message' => 'Excel upload directory is not writable.',
					'path' => $uploadDir
				]);
				exit;
			}

			$filePath = $uploadDir . $fileName;
			$link = base_url('uploads/project-excel/' . $fileName);

			// Save Excel
			$writer->save($filePath);

			// Check file actually created
			if (!file_exists($filePath)) {
				echo json_encode([
					'status' => 'error',
					'message' => 'Excel file could not be created.'
				]);
				exit;
			}

			// Success response
			echo json_encode([
				'status' => 'success',
				'link'   => $link
			]);

			exit;

		
	}
}
