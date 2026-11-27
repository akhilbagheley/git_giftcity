<?php
defined('BASEPATH') OR exit('No direct script access allowed');

	private $__queryStatus = FALSE;



	public function __construct(){
		parent::__construct();
		 $this->load->library('form_validation');
		//$this->load->model(array('api/LoginModal'));
	}//end constructor

	public function index(){
		show_404();
	}//end index function



	public function user_menu_post(){
        $resp=array('status'=>0,'message'=>'Something went wrong please try again','result'=>(object) array());
		 // echo "user_login reached"; die;
		   //  print_data($_POST);
			$userId = $this->input->post('userId');

			$data = array('success'=> false, 'message' => array());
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
        WHERE tbl_agency.agency_status=1 AND p.project_status=1 AND p.is_deleted=0 $whereCondi";
        // print_data($sql);
         $basicDetailsArr['total_project_cost']=0;
         $basicDetailsArr['total_project']=[];

        $deptProArr = $this->CommonMdl->rawQueryObj($sql);
        if (!empty($deptProArr)) {
            foreach ($deptProArr as $deptProData){
                if (!empty($deptProData)) {

                        $basicDetailsArr['total_project'][$deptProData->project_id] = $deptProData->project_id;

                        $projCostCheck = 0;
                        if(isset($deptProData->administrative_sanction_amount) && $deptProData->administrative_sanction_amount!='' && $deptProData->administrative_sanction_amount > 0){

                            $projCostCheck =$deptProData->administrative_sanction_amount;

                        }else   if(isset($deptProData->mantri_sanctioned_amount) && $deptProData->mantri_sanctioned_amount!='' && $deptProData->mantri_sanctioned_amount > 0){
                            $projCostCheck =$deptProData->mantri_sanctioned_amount;
                        }else if(isset($deptProData->cs_sanctioned_amount) && $deptProData->cs_sanctioned_amount!='' && $deptProData->cs_sanctioned_amount >0){
                            $projCostCheck =$deptProData->cs_sanctioned_amount;
                        }else if(isset($deptProData->proposed_tentative_cost) && $deptProData->proposed_tentative_cost!='' && $deptProData->proposed_tentative_cost >0){
                            $projCostCheck =$deptProData->proposed_tentative_cost;
                        }
                        $basicDetailsArr['total_project_cost'] = $basicDetailsArr['total_project_cost'] +(Int) $projCostCheck;
                }
            }
        }

            $menuData['banner_images'] = [];
            $sqlBanner = "SELECT * FROM tbl_image_banner WHERE status = 1";
            $bannerImages = $this->CommonMdl->rawQueryObj($sqlBanner);

            foreach($bannerImages as $bannerData){
                $menuData['banner_images'][] = [

                    'title'         => isset($bannerData->title) ? (string) $bannerData->title : '',
                    'images'        => base_url('assets/public/images/' . $bannerData->image_name),
                    'mobile_images' => !empty($bannerData->mobile_banner_images)? base_url('assets/public/images/' . $bannerData->mobile_banner_images): '', // set empty string if mobile image not present


            $menuData['total_project'] = isset($basicDetailsArr['total_project']) ? count($basicDetailsArr['total_project']) : 0;;

            $menuData['total_project_amount'] = convertToReadableFormatData($basicDetailsArr['total_project_cost']);


            //===================Dashboard Menu =======================================

             $userLoginId = encrypt($userId); // Make sure 'decrypt' is defined elsewhere

             if (!empty($accessMenu) && ($accessMenu->officer_dashboard == 1)) {
                    $menuData['menu_list'][] = [
                        'module_name' => $this->lang->line('menu_dashboard'),
                        'module_url'  => '#',
                        'module_icon'  => base_url('assets/mobile-icons/Dashboard.png'),
                        'module_bg_color'  => '',
                        'module_sequence' => 1, // parent sequence
                        'sub_menu'    => [
                            [
                                'module_name' => 'CM Dashboard',
                                'module_url_main'  => base_url('CMdashboard/newCMdashboard'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('CMdashboard/newCMdashboard')))
                            ],
                            [
                                'module_name' => 'PS Dashboard',
                                'module_url_main'  => base_url('PSdashboard'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('PSdashboard')))
                            ],
                            [
                                'module_name' => $this->lang->line('menu_dashboard'),
                                'module_url_main'  => base_url('PrimaryDashboard'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('PrimaryDashboard')))
                            ],
                             [
                                'module_name' => $this->lang->line('menu_actionable_dashboard'),
                                'module_url_main'  => base_url('summarydashboard'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('summarydashboard')))
                            ]
                        ]
                    ];
                }

             //========================= Map Menu =====================================


             if (!empty($accessMenu) && ($accessMenu->update_physical_progress == 1)) {
                    $menuData['menu_list'][] = [
                        'module_name' => $this->lang->line('menu_task_activity'),
                        'module_url_main'  => base_url('taskactivity/projectprogress/'),
                        'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('taskactivity/projectprogress/'))),
                       'module_icon'  => base_url('assets/mobile-icons/UpdatePhysicalProject.png'),
                        'module_bg_color'  => '',
                        'module_sequence' => 2, // parent sequence
                    ];
                }

                 // ---------------- Project Photo/Video ----------------
                if (!empty($accessMenu) && (
                        $accessMenu->view_photo_video == 1 ||
                        $accessMenu->upload_photo_video == 1 ||
                        $accessMenu->edit_photo_video == 1 ||
                        $accessMenu->delete_photo_video == 1
                    )) {
                    $menuData['menu_list'][] = [
                        'module_name' => 'Project Photo/Video',
                        'module_url_main'  => base_url('ProjectPhotos/ProjectPhotoVideo'),
                        'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ProjectPhotos/ProjectPhotoVideo'))),
                        'module_icon'  => base_url('assets/mobile-icons/ProjectPhotoVideo.png'),
                        'module_bg_color'  => '',
                        'native'  => 'Photo',
                        'module_sequence' => 3, // You can adjust this sequence number based on your ordering
                    ];
                }


             //========================= Map Menu =====================================

                if (!empty($accessMenu) && ($accessMenu->view_map == 1 || $userId == 1)) {
                    $menuData['menu_list'][] = [
                        'module_name' => 'Map',
                        'module_url_main'  => base_url('Map'),
                        'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('Map'))),
                        'module_sequence' => 4, // parent sequence
                        'module_icon'  => base_url('assets/mobile-icons/Map.png'),
                        'module_bg_color'  => '',
                    ];
                }


             //============================ Monitoring Section Menu =======================
            if (!empty($accessMenu) && (
                    $accessMenu->add_project == 1 ||
                    $accessMenu->update_project == 1 ||
                    $accessMenu->add_project_approval == 1 ||
                    $accessMenu->add_project_detailed_report == 1 ||
                    $accessMenu->add_project_land_acquisition == 1 ||
                    $accessMenu->add_project_tech_adminstrative == 1 ||
                    $accessMenu->add_project_tender == 1 ||
                    $accessMenu->add_project_work_process == 1 ||
                    $accessMenu->add_fund_breakup == 1 ||
                    $accessMenu->add_project_dependencies == 1 ||
                    $accessMenu->add_project_contact_info == 1 ||
                    $accessMenu->add_project_location_coordinate == 1 ||
                    $accessMenu->add_project_oth_dependencies == 1
                )) {

                      $menuData['menu_list'][] = [
                        'module_name' => 'Project List',
                        'module_url_main'  => base_url('master/Project_list'),
                        'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('master/Project_list'))),
                        'module_sequence' => 5, // parent sequence
                        'module_icon'  => base_url('assets/mobile-icons/ProjectList.png'),
                        'module_bg_color'  => '',
                    ];


                }



                // ---------------- ATS (Task Tracking System) ----------------
                    if ( !empty($accessMenu) &&
                        ($accessMenu->create_tts_task == 1 ||
                        $accessMenu->update_tts_task == 1 ||
                        $accessMenu->delete_tts_task == 1)
                    ) {
                        $children = [];

                        if ($accessMenu->create_tts_task == 1) {
                            $children[] = [
                                'module_name' => $this->lang->line('menu_create_assign_ticket'),
                                'module_url_main'  => base_url('taskactivity/projectprogress?page=assigntts'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('taskactivity/projectprogress?page=assigntts'))),

                            ];
                        }

                        if ($accessMenu->update_tts_task == 1 || $accessMenu->delete_tts_task == 1) {
                            $children[] = [
                                'module_name' => $this->lang->line('menu_manage_existing_ticket'),
                                'module_url_main'  => base_url('tts/task/ttstaskslist'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('tts/task/ttstaskslist'))),

                            ];
                        }

                        $menuData['menu_list'][] = [
                            'module_name' => $this->lang->line('menu_ats'),  // Task Tracking System
                             'module_url'  => '#',
                             'module_icon'  => '',
                             'module_bg_color'  => '',
                             'module_sequence' => 6, // parent sequence
                            'sub_menu'    => $children
                        ];
                    }




                    // ---------------- Reports ----------------
                    if (!empty($accessMenu) && ($accessMenu->view_report == 1 || $accessMenu->download_report == 1)) {
                        $children = [
                            [
                                'module_name' =>'AA, Tender & Work Order Status Report',
                                 'module_url_main'  => base_url('ReportsSection/MinisterialCommitteeDevelopmentWorkStatus'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ReportsSection/MinisterialCommitteeDevelopmentWorkStatus'))),
                            ],
                            [
                                'module_name' => 'Project in a Page Summary Report',
                                 'module_url_main'  => base_url('ReportsSection/ProjectSummaryReport'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ReportsSection/ProjectSummaryReport'))),

                            ],
                            [
                                'module_name' => 'Project Added/ Last Updated',
                                 'module_url_main'  => base_url('ReportsSection/ProjectAddedLastUpdated'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ReportsSection/ProjectAddedLastUpdated'))),

                            ],
                            [
                                'module_name' => 'Project Wise Latest Remark Report',
                                 'module_url_main'  => base_url('ReportsSection/ProjectLastRemark'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ReportsSection/ProjectLastRemark'))),

                            ],
                            [
                                'module_name' => 'Last Login Report',
                                'module_url_main'  => base_url('ReportsSection/LastLoginReport'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ReportsSection/LastLoginReport'))),

                            ],
                            [
                                'module_name' => 'Daily Report',
                                'module_url_main'  => base_url('ReportsSection/DailyReport'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ReportsSection/DailyReport'))),

                            ],
                            [
                                'module_name' =>'Photo Count',
                                 'module_url_main'  => base_url('Dashboard/getagencyWiseProjectPhotosData'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('Dashboard/getagencyWiseProjectPhotosData'))),

                            ],
                            [
                                'module_name' => 'Project Plan Status Report',
                                'module_url_main'  => base_url('Dashboard/getAgencyWiseProjectProgressData'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('Dashboard/getAgencyWiseProjectProgressData'))),

                            ],
                            [
                                'module_name' => 'Daily Status Report (Summary)',
                                'module_url_main'  => base_url('Dashboard/dailyStatusReportSummery'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('Dashboard/dailyStatusReportSummery'))),

                            ],
                            [
                                'module_name' => 'Project Document Report Status',
                                'module_url_main'  => base_url('Mediareport/index'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('Mediareport/index'))),

                            ],
                            [
                                'module_name' => 'Project Inspection Summary',
                                'module_url_main'  => base_url('ReportPMIS/projectInspectionSummary'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ReportPMIS/projectInspectionSummary'))),

                            ],
                            [
                                'module_name' => 'Officer Inspection Summary',
                                'module_url_main'  => base_url('ReportPMIS/officerInspectionSummary'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ReportPMIS/officerInspectionSummary'))),

                            ],
                            [
                                'module_name' => 'Project Progress Summary',
                                'module_url_main'  => base_url('ProgressSummary'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ProgressSummary'))),

                            ],
                            [
                                'module_name' => 'Project Progress History',
                                'module_url_main'  => base_url('PMISReport/ProjectProgressHistory'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('PMISReport/ProjectProgressHistory'))),

                            ],
                            [
                                'module_name' => 'Timeline Exceed Project',
                                'module_url_main'  => base_url('PMISReport/TimeLineExceedProject'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('PMISReport/TimeLineExceedProject'))),

                            ],
                            [
                                'module_name' => 'Project Finance Report',
                                'module_url_main'  => base_url('PMISReport/ProjectFinanceReport'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('PMISReport/ProjectFinanceReport'))),

                            ],
                            [
                                'module_name' => 'ACS Review PPT Format',
                                'module_url_main'  => base_url('PMISReport/UrbanSimhasthReview'),
                                'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('PMISReport/UrbanSimhasthReview'))),

                            ]

                        ];

                        $menuData['menu_list'][] = [
                            'module_name' => $this->lang->line('menu_reports'),
                            'module_url'  => '#',
                            'module_icon'  => base_url('assets/mobile-icons/Reports.png'),
                            'module_bg_color'  => '',
                            'module_sequence' => 7, // parent sequence
                            'sub_menu'    => $children
                        ];
                    }

                      // ---------------- Inspection ----------------
                if (!empty($accessMenu) && $accessMenu->inspection == 1) {
                    $inspectionMenu = [
                        'module_name' => 'Inspection',
                        'module_url'  => '', // parent module ka direct link nahi hai (dropdown hai)
                        'module_icon'  => base_url('assets/mobile-icons/Inspection.png'),
                        'module_bg_color'  => '',
                        'module_sequence' => 8, // parent sequence
                        'sub_menu' => []
                    ];

                    if ($accessMenu->add_new_inspection == 1) {
                        $inspectionMenu['sub_menu'][] = [
                            'module_name' => 'Add New Inspection',
                            'module_url_main'  => base_url('ProjectInspection/manageAllotment'),
                            'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ProjectInspection/manageAllotment'))),

                        ];
                    }

                    if ($accessMenu->allotted_inspection == 1) {
                        $inspectionMenu['sub_menu'][] = [
                           'module_name' => 'Allotted Inspection',
                              'module_url_main'  => base_url('ProjectInspection/myInspectionList'),
                            'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ProjectInspection/myInspectionList'))),

                        ];
                    }

                    if ($accessMenu->submit_inspection_report == 1) {
                        $inspectionMenu['sub_menu'][] = [
                           'module_name' => 'Submit Inspection Report',
                            'module_url_main'  => base_url('ProjectInspection/projectAssignedInspection'),
                            'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ProjectInspection/projectAssignedInspection'))),

                        ];
                    }

                    if ($accessMenu->project_wise_inspection_summary == 1) {
                        $inspectionMenu['sub_menu'][] = [
                           'module_name' => 'Project Wise Inspection Summary',
                            'module_url_main'  => base_url('ProjectInspection/projectInspectionReport'),
                            'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ProjectInspection/projectInspectionReport'))),

                        ];
                    }

                    if ($accessMenu->officer_wise_inspection_summary == 1) {
                        $inspectionMenu['sub_menu'][] = [
                           'module_name' => 'Officer Wise Inspection Summary',
                             'module_url_main'  => base_url('ProjectInspection/userwiseispectionreport'),
                            'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ProjectInspection/userwiseispectionreport'))),

                        ];
                    }

                     if ($accessMenu->atr_dashboard == 1) {
                        $inspectionMenu['sub_menu'][] = [
                           'module_name' => $this->lang->line('inspection_dashboard'),
                             'module_url_main'  => base_url('ATRDashboard/index'),
                            'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ATRDashboard/index'))),

                        ];
                    }
                     if ($accessMenu->atr_dashboard == 1) {
                        $inspectionMenu['sub_menu'][] = [
                           'module_name' =>'Action Taken',
                             'module_url_main'  => base_url('ProjectInspection/actionTacking'),
                            'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ProjectInspection/actionTacking'))),

                        ];
                    }

                    $menuData['menu_list'][] = $inspectionMenu;
                }

                   // ---------------- DMS ----------------
                    if (!empty($accessMenu) && ($accessMenu->view_dms == 1 || $accessMenu->add_dms == 1)) {
                        $menuData['menu_list'][] = [
                            'module_name' => $this->lang->line('menu_dms'),
                            'module_icon'  => base_url('assets/mobile-icons/DMS.png'),
                            'module_bg_color'  => '',
                            'module_url_main'  => base_url('DMSystem'),
                            'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('DMSystem'))),

                            'module_sequence' => 9 // parent sequence

                        ];
                    }

                    // ---------------- MOM ----------------
                if (!empty($accessMenu) && $accessMenu->view_mom == 1) {
                    $menuData['menu_list'][] = [
                        'module_name' => $this->lang->line('menu_mom'),
                        'module_url_main'  => base_url('mom'),
                        'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('mom'))),
                        'module_icon'  => base_url('assets/mobile-icons/MOM.png'),
                        'module_bg_color'  => '',
                        'module_sequence' => 10, // parent sequence
                    ];
                }

                // ---------------- NOC Dependency ----------------
                if (!empty($accessMenu) && $accessMenu->view_mom == 1) {
                    $menuData['menu_list'][] = [
                        'module_name' => $this->lang->line('noc_dependency'),
                        'module_url_main'  => base_url('ProjectNocDependency/nocdependencylist'),
                        'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('ProjectNocDependency/nocdependencylist'))),
                        'module_icon'  => base_url('assets/mobile-icons/NOC_Dependency.png'),
                        'module_bg_color'  => '',
                        'module_sequence' => 11, // parent sequence
                    ];
                }

                // ---------------- Demand Generation ----------------
                if (!empty($accessMenu) && (
                        $accessMenu->raised_demand == 1 ||
                        $accessMenu->process_demand == 1 ||
                        $accessMenu->demand_view_demand_summary == 1 ||
                        $accessMenu->edit_process_demand == 1 ||
                        $accessMenu->delete_raised_demand == 1 ||
                        $accessMenu->view_demand == 1
                    )) {
                    $menuData['menu_list'][] = [
                        'module_name' => 'Demand Generation',
                        'module_url_main'  => base_url('FundDemand/FundDemandList'),
                        'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('FundDemand/FundDemandList'))),
                        'module_icon'  => base_url('assets/mobile-icons/DemandGeneration.png'),
                        'module_bg_color'  => '',
                        'module_sequence' => 12, // parent sequence
                    ];
                }




                // ---------------- Field Testing ----------------
                // if (!empty($accessMenu) && $accessMenu->field_testing == 1) {
                //     $fieldTestingMenu = [
                //         'module_name' => 'Field Testing',
                //         'module_url'  => '', // parent ke liye direct url nahi hai
                //         'module_icon'  =>  base_url('assets/mobile-icons/FieldTesting.png'),
                //         'module_bg_color'  => '',
                //         'module_sequence' => 16, // parent sequence

                //     ];

                //     if ($accessMenu->allot_testing_projects == 1) {
                //         $fieldTestingMenu['sub_menu'][] = [
                //            'module_name' => 'Allot Projects for Testing',
                //             'module_url_main'  => base_url('Fieldtest/manageAllotment'),
                //             'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('Fieldtest/manageAllotment'))),

                //         ];
                //     }

                //     if ($accessMenu->view_testing_allotment_report == 1) {
                //         $fieldTestingMenu['sub_menu'][] = [
                //            'module_name' => 'View Allotment & Submit Report',
                //              'module_url_main'  => base_url('Fieldtest/assignedTestingProject'),
                //             'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('Fieldtest/assignedTestingProject'))),

                //         ];
                //     }

                //     if ($accessMenu->testing_summary == 1) {
                //         $fieldTestingMenu['sub_menu'][] = [
                //            'module_name' => 'Testing Summary',
                //             'module_url_main'  => base_url('Fieldtest/testingview'),
                //             'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('Fieldtest/testingview'))),

                //         ];
                //     }

                //     $menuData['menu_list'][] = $fieldTestingMenu;
                // }







                 $menuData['action_requried'] = [
                            'module_name' => 'Action Requried',
                            'module_icon'  => '',
                            'module_bg_color'  => '',
                             'module_url_main'  => base_url('dashboard/usersActionRequiredlist'),
                            'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url('dashboard/usersActionRequiredlist'))),


                        ];

                $userProfileUrl = 'master/insertAndUpdateUserData/'.encrypt($userId);

                 $menuData['user_profile'] = [
                            'module_name' => 'User Profile',
                            'module_icon'  => '',
                            'module_bg_color'  => '',
                             'module_url_main'  => base_url($userProfileUrl),
                            'module_url'  => base_url('RedirectByApp/CommomSessionSetByAPP/'.encrypt($userId.'|'.base_url($userProfileUrl))),


                        ];

           $menuData['app_version'] = $this->CommonMdl->getRow('tbl_app_release_versions','*',array('is_active'=>1));
           $menuData['mobile_app_version'] = $this->CommonMdl->getRow('tbl_mobile_manage',array('id','force_update_latest_version_Android','force_update_latest_version_IOS','force_update','description','android_url_force_update', 'ios_url_force_update'));




             $resp=array('status'=>1,'message'=>'Success','result'=>(object)$menuData);

		 }
		$this->response($resp, 200);
	}





}//end class User