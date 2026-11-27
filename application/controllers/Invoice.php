<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('No direct script access allowed');

class Invoice extends MY_Controller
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


    public function index(){
        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        $whereCondi .= ' AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND p.project_status = 1 AND p.is_deleted = 0";
        $data['department_list'] = $this->CommonMdl->getUsersDepartment();
        $data['district_list'] = $this->CommonMdl->getProjectDistrictList();
        $sqlProjectraisedInvoice = "SELECT DISTINCT p.*,
            COALESCE(SUM(pir.total_invoice_amount), 0) AS total_invoice_amount,
            COALESCE(SUM(ppr.process_amount), 0) AS total_processed_amount
            FROM tbl_project p
            JOIN tbl_project_invoice_report pir 
                ON pir.project_id = p.project_id 
                AND pir.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ppr 
                    ON ppr.project_id = p.project_id 
                    AND ppr.is_deleted = 0
            WHERE 1=1
            $whereCondi";
        $data['projectraisedInvoice'] = $this->CommonMdl->rawQueryObj($sqlProjectraisedInvoice);
        $sqlProjectNoInvoiceRaised = "SELECT DISTINCT p.*
                FROM tbl_project p
                LEFT JOIN tbl_project_invoice_report pir 
                    ON pir.project_id = p.project_id 
                    AND pir.is_deleted = 0
                WHERE pir.invoice_id IS NULL
                $whereCondi";
        $data['projectNoInvoiceRaised'] = $this->CommonMdl->rawQueryObj($sqlProjectNoInvoiceRaised);
        $sqlkpi = "SELECT 
            COUNT(DISTINCT p.project_id) AS total_projects,
            SUM(CASE WHEN p.vender_onboard = 1 THEN 1 ELSE 0 END) AS contractors_onboarded,
            COALESCE(SUM(p.agreement_amount),0) AS total_sanctioned_amount,
            COUNT(DISTINCT pir.invoice_id) AS total_invoices,
            COALESCE(SUM(pir.total_invoice_amount),0) AS total_invoice_amount,
            COUNT(DISTINCT CASE WHEN ppr.is_deleted =0 THEN pir.invoice_id END) AS invoices_processed,
            COALESCE(SUM(CASE WHEN ppr.is_deleted =0 THEN ppr.process_amount ELSE 0 END),0) AS processing_amount,
            COALESCE(SUM(pir.total_invoice_amount),0) -
            COALESCE(SUM(CASE WHEN ppr.is_deleted =0 THEN ppr.process_amount ELSE 0 END),0) AS pending_invoice_amount
            FROM tbl_project p
            LEFT JOIN tbl_project_invoice_report pir 
                ON pir.project_id = p.project_id AND pir.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ppr 
                ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0
            WHERE 1=1 $whereCondi
            ";
        $data['dashboardKPIdata'] = $this->CommonMdl->rawQueryObj($sqlkpi);
        $sqlPie = " SELECT 'Processed' AS label,
            SUM(CASE WHEN ppr.is_deleted = 0 THEN ppr.process_amount ELSE 0 END) AS value
        FROM tbl_project p JOIN tbl_project_invoice_report pir ON pir.project_id = p.project_id AND pir.is_deleted = 0 LEFT JOIN tbl_project_invoice_process_report ppr ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0 WHERE 1=1 $whereCondi
        UNION ALL
        SELECT 'Pending', SUM(pir.total_invoice_amount) - SUM(CASE WHEN ppr.is_deleted = 0 THEN ppr.process_amount ELSE 0 END) FROM tbl_project p JOIN tbl_project_invoice_report pir ON pir.project_id = p.project_id AND pir.is_deleted = 0 LEFT JOIN tbl_project_invoice_process_report ppr ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0 WHERE 1=1 $whereCondi
        ";
        $chartDatapiejson['labels']=array();
        $chartDatapiejson['series']=array();
        $pieChartdata = $this->CommonMdl->rawQueryObj($sqlPie);
        if(!empty($pieChartdata)){
            foreach($pieChartdata as $key=>$charValue){
                array_push($chartDatapiejson['labels'],$charValue->label);
                array_push($chartDatapiejson['series'],(Int)$charValue->value);
            }
        }
        $data['pieChartdata'] = json_encode($chartDatapiejson);
        $sqlAgency = "SELECT
                a.agency_name,
                COALESCE(SUM(pir.total_invoice_amount),0) AS total_invoice_amount,
                COALESCE(SUM(CASE 
                    WHEN ppr.is_deleted = 0 THEN ppr.process_amount 
                    ELSE 0 
                END),0) AS processed_amount
            FROM tbl_project p
            JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
            LEFT JOIN tbl_project_invoice_report pir 
                ON pir.project_id = p.project_id AND pir.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ppr 
                ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0

            WHERE total_invoice_amount >= 0  $whereCondi
            GROUP BY a.agency_id
            ORDER BY a.agency_name";
        $agencyWiseChartdata = $this->CommonMdl->rawQueryObj($sqlAgency);
        $checkagencyWiseChartdata['agencies']=array();
        $checkagencyWiseChartdata['requestData']=array();
        $checkagencyWiseChartdata['processedData']=array();
        if(!empty($agencyWiseChartdata)){
            foreach($agencyWiseChartdata as $akey=>$agency){
                array_push($checkagencyWiseChartdata['agencies'],$agency->agency_name);
                array_push($checkagencyWiseChartdata['requestData'],(Int)$agency->total_invoice_amount);
                array_push($checkagencyWiseChartdata['processedData'],(Int)$agency->processed_amount);
            }
        }
        $data['agencyWiseChartdata'] = json_encode($checkagencyWiseChartdata);
        $sqlProject = "SELECT
                    p.project_title,
                    COALESCE(SUM(pir.total_invoice_amount),0) AS total_invoice_amount,
                    COALESCE(SUM(CASE 
                        WHEN ppr.is_deleted = 0 THEN ppr.process_amount 
                        ELSE 0 
                    END),0) AS processed_amount
                FROM tbl_project p
                LEFT JOIN tbl_project_invoice_report pir 
                    ON pir.project_id = p.project_id AND pir.is_deleted = 0
                LEFT JOIN tbl_project_invoice_process_report ppr 
                    ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0
                WHERE total_invoice_amount > 0 $whereCondi
                GROUP BY p.project_id
                ORDER BY p.project_title";
        $projectWiseChartdata = $this->CommonMdl->rawQueryObj($sqlProject);
        $checkprojectWiseChartdata['projects']=array();
        $checkprojectWiseChartdata['requestData']=array();
        $checkprojectWiseChartdata['processedData']=array();
        if(!empty($projectWiseChartdata)){
            foreach($projectWiseChartdata as $akey=>$project){
                array_push($checkprojectWiseChartdata['projects'],$project->project_title);
                array_push($checkprojectWiseChartdata['requestData'],(Int)$project->total_invoice_amount);
                array_push($checkprojectWiseChartdata['processedData'],(Int)$project->processed_amount);
            }
        }
        $data['projectWiseChartdata'] =json_encode($checkprojectWiseChartdata);
        $this->load->view('invoice-controller/index', $data);
    }

    public function indexListLoadAjax(){

        $userId = $this->session->userdata('cv_user_id');
        $whereCondi = '';
        $mantri_approval = ($this->input->post('mantri_approval') != '0') ? $this->input->post('mantri_approval') : '';
        $committee_approval = ($this->input->post('committee_approval') != '0') ? $this->input->post('committee_approval') : '';
        $divisional_approval = ($this->input->post('divisional_approval') != '0') ? $this->input->post('divisional_approval') : '';
        $department_id = ($this->input->post('department_id') != '0') ? $this->input->post('department_id') : '';
        $project_districts_id = ($this->input->post('project_districts_id') != '0') ? $this->input->post('project_districts_id') : '';
        $switchValue = $this->input->post('switchValue');

        $whereCondi .= ' AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
		if (!empty($department_id)) {
			$whereCondi .= " AND (p.project_department_id = $department_id OR p.executing_agency_id  = $department_id)";
		}

        if (isset($project_districts_id) && $project_districts_id != '') {
			$whereCondi .= " AND p.project_districts_id = '$project_districts_id'";
		}

        if (isset($mantri_approval) && $mantri_approval != '') {
			$whereCondi .= " AND p.mantri_approval = '$mantri_approval'";
		}

        if (isset($committee_approval) && $committee_approval != '') {
			$whereCondi .= " AND p.committee_approval = '$committee_approval'";
		}

        if (isset($divisional_approval) && $divisional_approval != '') {
			$whereCondi .= " AND p.division_committee_approval = '$divisional_approval'";
		}
        if($switchValue!='' && $switchValue==223){
            $whereCondi .= " AND FIND_IN_SET(223, p.budget_type) ";
        }
        if($switchValue!='' && $switchValue==0){
            $whereCondi .= " AND NOT FIND_IN_SET(223, p.budget_type) ";
        }
        $whereCondi .= " AND p.project_status = 1 AND p.is_deleted = 0";

        $sqlProjectraisedInvoice = "SELECT DISTINCT p.*,
            COALESCE(SUM(pir.total_invoice_amount), 0) AS total_invoice_amount,
            COALESCE(SUM(ppr.process_amount), 0) AS total_processed_amount
            FROM tbl_project p
            JOIN tbl_project_invoice_report pir 
                ON pir.project_id = p.project_id 
                AND pir.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ppr 
                    ON ppr.project_id = p.project_id 
                    AND ppr.is_deleted = 0
            WHERE 1=1
            $whereCondi";
        $data['projectraisedInvoice'] = $this->CommonMdl->rawQueryObj($sqlProjectraisedInvoice);
        $sqlProjectNoInvoiceRaised = "SELECT DISTINCT p.*
                FROM tbl_project p
                LEFT JOIN tbl_project_invoice_report pir 
                    ON pir.project_id = p.project_id 
                    AND pir.is_deleted = 0
                WHERE pir.invoice_id IS NULL
                $whereCondi";
        $data['projectNoInvoiceRaised'] = $this->CommonMdl->rawQueryObj($sqlProjectNoInvoiceRaised);
        $sqlkpi = "SELECT 
            COUNT(DISTINCT p.project_id) AS total_projects,
            SUM(CASE WHEN p.vender_onboard = 1 THEN 1 ELSE 0 END) AS contractors_onboarded,
            COALESCE(SUM(p.agreement_amount),0) AS total_sanctioned_amount,
            COUNT(DISTINCT pir.invoice_id) AS total_invoices,
            COALESCE(SUM(pir.total_invoice_amount),0) AS total_invoice_amount,
            COUNT(DISTINCT CASE WHEN ppr.is_deleted =0 THEN pir.invoice_id END) AS invoices_processed,
            COALESCE(SUM(CASE WHEN ppr.is_deleted =0 THEN ppr.process_amount ELSE 0 END),0) AS processing_amount,
            COALESCE(SUM(pir.total_invoice_amount),0) -
            COALESCE(SUM(CASE WHEN ppr.is_deleted =0 THEN ppr.process_amount ELSE 0 END),0) AS pending_invoice_amount
            FROM tbl_project p
            LEFT JOIN tbl_project_invoice_report pir 
                ON pir.project_id = p.project_id AND pir.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ppr 
                ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0
            WHERE 1=1 $whereCondi
            ";
        $data['dashboardKPIdata'] = $this->CommonMdl->rawQueryObj($sqlkpi);
        $sqlPie = " SELECT 'Processed' AS label,
            SUM(CASE WHEN ppr.is_deleted = 0 THEN ppr.process_amount ELSE 0 END) AS value
        FROM tbl_project p JOIN tbl_project_invoice_report pir ON pir.project_id = p.project_id AND pir.is_deleted = 0 LEFT JOIN tbl_project_invoice_process_report ppr ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0 WHERE 1=1 $whereCondi
        UNION ALL
        SELECT 'Pending', SUM(pir.total_invoice_amount) - SUM(CASE WHEN ppr.is_deleted = 0 THEN ppr.process_amount ELSE 0 END) FROM tbl_project p JOIN tbl_project_invoice_report pir ON pir.project_id = p.project_id AND pir.is_deleted = 0 LEFT JOIN tbl_project_invoice_process_report ppr ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0 WHERE 1=1 $whereCondi
        ";
        $chartDatapiejson['labels']=array();
        $chartDatapiejson['series']=array();
        $pieChartdata = $this->CommonMdl->rawQueryObj($sqlPie);
        if(!empty($pieChartdata)){
            foreach($pieChartdata as $key=>$charValue){
                array_push($chartDatapiejson['labels'],$charValue->label);
                array_push($chartDatapiejson['series'],(Int)$charValue->value);
            }
        }
        $data['pieChartdata'] = json_encode($chartDatapiejson);
        $sqlAgency = "SELECT
                a.agency_name,
                COALESCE(SUM(pir.total_invoice_amount),0) AS total_invoice_amount,
                COALESCE(SUM(CASE 
                    WHEN ppr.is_deleted = 0 THEN ppr.process_amount 
                    ELSE 0 
                END),0) AS processed_amount
            FROM tbl_project p
            JOIN tbl_agency a ON a.agency_id = p.executing_agency_id
            LEFT JOIN tbl_project_invoice_report pir 
                ON pir.project_id = p.project_id AND pir.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ppr 
                ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0

            WHERE total_invoice_amount >= 0  $whereCondi
            GROUP BY a.agency_id
            ORDER BY a.agency_name";
        $agencyWiseChartdata = $this->CommonMdl->rawQueryObj($sqlAgency);
        $checkagencyWiseChartdata['agencies']=array();
        $checkagencyWiseChartdata['requestData']=array();
        $checkagencyWiseChartdata['processedData']=array();
        if(!empty($agencyWiseChartdata)){
            foreach($agencyWiseChartdata as $akey=>$agency){
                array_push($checkagencyWiseChartdata['agencies'],$agency->agency_name);
                array_push($checkagencyWiseChartdata['requestData'],(Int)$agency->total_invoice_amount);
                array_push($checkagencyWiseChartdata['processedData'],(Int)$agency->processed_amount);
            }
        }
        $data['agencyWiseChartdata'] = json_encode($checkagencyWiseChartdata);
        $sqlProject = "SELECT
                    p.project_title,
                    COALESCE(SUM(pir.total_invoice_amount),0) AS total_invoice_amount,
                    COALESCE(SUM(CASE 
                        WHEN ppr.is_deleted = 0 THEN ppr.process_amount 
                        ELSE 0 
                    END),0) AS processed_amount
                FROM tbl_project p
                LEFT JOIN tbl_project_invoice_report pir 
                    ON pir.project_id = p.project_id AND pir.is_deleted = 0
                LEFT JOIN tbl_project_invoice_process_report ppr 
                    ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0
                WHERE total_invoice_amount > 0 $whereCondi
                GROUP BY p.project_id
                ORDER BY p.project_title";
        $projectWiseChartdata = $this->CommonMdl->rawQueryObj($sqlProject);
        $checkprojectWiseChartdata['projects']=array();
        $checkprojectWiseChartdata['requestData']=array();
        $checkprojectWiseChartdata['processedData']=array();
        if(!empty($projectWiseChartdata)){
            foreach($projectWiseChartdata as $akey=>$project){
                array_push($checkprojectWiseChartdata['projects'],$project->project_title);
                array_push($checkprojectWiseChartdata['requestData'],(Int)$project->total_invoice_amount);
                array_push($checkprojectWiseChartdata['processedData'],(Int)$project->processed_amount);
            }
        }
        $data['projectWiseChartdata'] =json_encode($checkprojectWiseChartdata);

        // $res['status']=1;
        // $res['']
        $this->load->view('invoice-controller/indexAjax', $data);










        
       
    }

    public function invoiceList(){
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi = '';

        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

        $sqlkpi = " SELECT 
                COUNT(DISTINCT tbl_project.project_id) AS total_project,
                COALESCE(SUM(pir.total_invoice_amount), 0) AS total_invoice_amount,
                COALESCE(SUM(ppr.process_amount), 0) AS total_processed_amount,
                SUM(CASE WHEN tbl_project.vender_onboard = 1 THEN 1 ELSE 0 END) AS total_vendor_onboarded
            FROM tbl_project
            LEFT JOIN tbl_project_invoice_report pir 
                ON pir.project_id = tbl_project.project_id AND pir.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ppr 
                ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0
            WHERE 1=1
            $whereCondi
            ";
            $data['sqlkpi']= $this->CommonMdl->rawQueryObj($sqlkpi);


            $chartData = " SELECT 
                DISTINCT tbl_project.project_id ,tbl_project.project_title ,
                COALESCE(SUM(pir.total_invoice_amount), 0) AS total_invoice_amount,
                COALESCE(SUM(ppr.process_amount), 0) AS total_processed_amount
            FROM tbl_project
            JOIN tbl_project_invoice_report pir 
                ON pir.project_id = tbl_project.project_id AND pir.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ppr 
                ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0
            WHERE 1=1
            $whereCondi GROUP BY tbl_project.project_id  ";
            $chartData= $this->CommonMdl->rawQueryObj($chartData);
           
            $data['chartData']['projectName'] = array();
            $data['chartData']['requestData'] = array();
            $data['chartData']['processedData'] = array();
            if(!empty($chartData)){
                foreach($chartData as $key=>$project){
                    array_push($data['chartData']['projectName'],$project->project_title);
                    array_push($data['chartData']['requestData'],(Int)$project->total_invoice_amount);
                    array_push($data['chartData']['processedData'],(Int)$project->total_processed_amount);
                }
            }
        
        $sqlUserProject = "SELECT tbl_project.*, COUNT(tbl_project_invoice_report.invoice_id) AS total_invoice,
                COALESCE(SUM(tbl_project_invoice_report.total_invoice_amount), 0) AS total_invoice_amount,
                COALESCE(SUM(tbl_project_invoice_process_report.process_amount), 0) AS total_processed_amount
            FROM tbl_project LEFT JOIN tbl_project_invoice_report 
                ON tbl_project_invoice_report.project_id = tbl_project.project_id AND tbl_project_invoice_report.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ON tbl_project_invoice_process_report.project_id = tbl_project.project_id 
            WHERE 1  $whereCondi
            GROUP BY tbl_project.project_id ORDER BY total_invoice DESC ";

        $data['invoiceList'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        $this->load->view('invoice-controller/invoiceList', $data);
    }


    public function saveInvoice(){
        $postdata = $this->input->post();
        $invoice_id = $this->input->post('invoice_id');
        $project_id = $this->input->post('project_id');
        $invoice_number = $this->input->post('invoice_number');
        $invoice_date = $this->input->post('invoice_date'); 
        $invoice_base_amount = $this->input->post('invoice_base_amount');
        $tax_amount = $this->input->post('tax_amount');
        $total_invoice_amount = $this->input->post('total_invoice_amount'); 
        $actual_physical_progress = $this->input->post('actual_physical_progress');
        $invoice_remark = $this->input->post('invoice_remark');
        $invoice_document = '';
        
        if (!empty($_FILES['invoice_document']['name'])) {
            $_FILES['single']['name']     = $_FILES['invoice_document']['name'];
            $_FILES['single']['type']     = $_FILES['invoice_document']['type'];
            $_FILES['single']['tmp_name'] = $_FILES['invoice_document']['tmp_name'];
            $_FILES['single']['error']    = $_FILES['invoice_document']['error'];
            $_FILES['single']['size']     = $_FILES['invoice_document']['size'];
            $this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
            if ($this->upload->do_upload('single')) {
                $fileName = $this->upload->data();
                $invoice_document =  $fileName['file_name'];
            }
        }
        if($project_id !='' && $project_id > 0){
            $createInvoiceArray =array(
                "project_id" => $project_id,
                "invoice_number" => $invoice_number,
                "invoice_date" =>$invoice_date,
                "invoice_base_amount" => $invoice_base_amount,
                "tax_amount" => $tax_amount,
                "total_invoice_amount" => $total_invoice_amount,
                "actual_physical_progress" =>$actual_physical_progress,
                "invoice_remark" => $invoice_remark,
                "invoice_document" => $invoice_document,
                "created_on" => date('Y-m-d h:i:s'),
                "created_by" => $this->session->userdata('cv_user_id'),
                "updated_on" => date('Y-m-d h:i:s'),
                "updated_by" => $this->session->userdata('cv_user_id'),
                "is_deleted" =>0,
            );
            if($invoice_id!='' && $invoice_id > 0){
                if($invoice_id > 0 && $invoice_id !='' && $invoice_document==''){
                    unset($createInvoiceArray['invoice_document']);
                }
                unset($createInvoiceArray['created_on']);
                unset($createInvoiceArray['created_by']);
                unset($createInvoiceArray['is_deleted']);
                $this->db->where('invoice_id', $invoice_id);
                $invoice_id = $this->db->update('tbl_project_invoice_report', $createInvoiceArray);
            }else{
                $this->db->insert('tbl_project_invoice_report', $createInvoiceArray);
                $invoice_id = $this->db->insert_id();
            }
            if($invoice_id){
                $res = array('status'=>1,'msg'=>'Invoice Created Successfully!','data'=>[]);
                echo json_encode($res);
                exit;
            }else{
                $res = array('status'=>0,'msg'=>'Something went wronge!','data'=>[]);
                echo json_encode($res);
                exit;
            }
        }else{
            $res = array('status'=>0,'msg'=>'Something went wronge!','data'=>[]);
            echo json_encode($res);
            exit;
        }
    }

    public function getInvoideData(){
        $postData = $this->input->post();
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi = '';
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

        $res=array('status'=>0,'msg'=>'something went wrong!!','modelpopupBodyHtml'=>'');
        if($postData['project_id'] > 0){
            $whereCondi .= " AND tbl_project.project_id = ".$postData['project_id']." ";
            if($postData['datatType']=='Edit Invoice'){

                $sqlUserProject = "SELECT tbl_project.*, COUNT(tbl_project_invoice_report.invoice_id) AS total_invoice, COALESCE(SUM(tbl_project_invoice_report.total_invoice_amount), 0) AS total_invoice_amount FROM tbl_project LEFT JOIN tbl_project_invoice_report ON tbl_project_invoice_report.project_id = tbl_project.project_id AND tbl_project_invoice_report.is_deleted = 0 WHERE 1 $whereCondi GROUP BY tbl_project.project_id ORDER BY total_invoice DESC ";
                $data['invoiceList'] = $this->CommonMdl->rawQueryObj($sqlUserProject);

                $data['invoiceData'] = $this->CommonMdl->getRow('tbl_project_invoice_report', '*', array('project_id' => $postData['project_id'],'invoice_id'=>$postData['invoice_id']));

                if(!empty($data['invoiceList'])){
                    $modelpopupBodyHtml = $this->load->view('invoice-controller/ProjectWiseInvoiceFormAjax',$data,true);
                    $res=array('status'=>1,'msg'=>'something went wrong!!','modelpopupBodyHtml'=>$modelpopupBodyHtml);
                    echo json_encode($res);
                    exit;
                }else{
                    echo json_encode($res);
                    exit;
                }

            }else if($postData['datatType']=='Add Invoice'){
                $sqlUserProject = "SELECT tbl_project.*, COUNT(tbl_project_invoice_report.invoice_id) AS total_invoice, COALESCE(SUM(tbl_project_invoice_report.total_invoice_amount), 0) AS total_invoice_amount FROM tbl_project LEFT JOIN tbl_project_invoice_report ON tbl_project_invoice_report.project_id = tbl_project.project_id AND tbl_project_invoice_report.is_deleted = 0 WHERE 1  $whereCondi GROUP BY tbl_project.project_id ORDER BY total_invoice DESC ";
                $data['invoiceList'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
                if(!empty($data['invoiceList'])){
                    $modelpopupBodyHtml = $this->load->view('invoice-controller/ProjectWiseInvoiceFormAjax',$data,true);
                    $res=array('status'=>1,'msg'=>'something went wrong!!','modelpopupBodyHtml'=>$modelpopupBodyHtml);
                    echo json_encode($res);
                    exit;
                }else{
                    echo json_encode($res);
                    exit;
                }
            }else{
                echo json_encode($res);
                exit;
            }
        }else{
            echo json_encode($res);
            exit;
        }
    }

    public function projectWiseInvoiceList(){
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $project_id = decrypt($this->uri->segment(3));
        $whereCondi = '';
        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";
        if($project_id!='' && $project_id > 0){
            $whereCondi .= " AND tbl_project.project_id = ".$project_id." ";

            $sqlUserProject = "SELECT tbl_project.*, COUNT(tbl_project_invoice_report.invoice_id) AS total_invoice, COALESCE(SUM(tbl_project_invoice_report.total_invoice_amount), 0) AS total_invoice_amount,COALESCE(SUM(tbl_project_invoice_process_report.process_amount), 0) AS total_processed_amount  FROM tbl_project LEFT JOIN tbl_project_invoice_report ON tbl_project_invoice_report.project_id = tbl_project.project_id AND tbl_project_invoice_report.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ON tbl_project_invoice_process_report.project_id = tbl_project.project_id WHERE 1  $whereCondi GROUP BY tbl_project.project_id ORDER BY total_invoice DESC ";
            $ProjectData = $this->CommonMdl->rawQueryObj($sqlUserProject);

            if(!empty($ProjectData)){
                $data['projectData']=$ProjectData[0];
            }else{
                $data['projectData']=[];
            }
            $data['projectInvoiceList'] = $this->CommonMdl->getResult('tbl_project_invoice_report','*',array('project_id'=>$project_id,'is_deleted'=>0));

            $this->load->view('invoice-controller/projectWiseInvoiceListAjax', $data);
        }else{
            redirect('Invoice/invoiceList');
        }
    }

    public function deleteInvoideData(){
        $postData = $this->input->post();
        $userId = $this->session->userdata('cv_user_id');
        $res = array('status'=>0,'msg'=>'something went wrong!','data'=>[]);
        if($postData['project_id']!='' && $postData['project_id'] > 0 && $postData['invoice_id']!='' && $postData['invoice_id'] > 0){

            $deleteArray=array(
                'is_deleted'=>1,
                'updated_on'=>date('Y-m-d h:i:s'),
                'updated_by'=>$userId
            );
            $this->db->where('invoice_id', $postData['invoice_id']);
            $this->db->where('project_id', $postData['project_id']);
            $resRetrn = $this->db->update('tbl_project_invoice_report', $deleteArray);
            if($resRetrn){
                $res = array('status'=>1,'msg'=>'Invoice Removed Successfully!','data'=>[]);
                echo json_encode($res);
                exit;
            }else{
                echo json_encode($res);
                exit;
            }
        }else{
            echo json_encode($res);
            exit;
        }

    }


    public function invoiceProcessList(){
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi = '';

        $whereCondi .= ' AND tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";




        $sqlkpi = " SELECT 
                COUNT(DISTINCT tbl_project.project_id) AS total_project,
                COALESCE(SUM(pir.total_invoice_amount), 0) AS total_invoice_amount,
                COALESCE(SUM(ppr.process_amount), 0) AS total_processed_amount
            FROM tbl_project
            JOIN tbl_project_invoice_report pir 
                ON pir.project_id = tbl_project.project_id AND pir.is_deleted = 0
            JOIN tbl_project_invoice_process_report ppr 
                ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0
            WHERE 1=1
            $whereCondi
            ";
            
            $data['sqlkpi']= $this->CommonMdl->rawQueryObj($sqlkpi);


            $chartData = " SELECT 
                DISTINCT tbl_project.project_id ,tbl_project.project_title ,
                COALESCE(SUM(pir.total_invoice_amount), 0) AS total_invoice_amount,
                COALESCE(SUM(ppr.process_amount), 0) AS total_processed_amount
            FROM tbl_project
            JOIN tbl_project_invoice_report pir 
                ON pir.project_id = tbl_project.project_id AND pir.is_deleted = 0
            LEFT JOIN tbl_project_invoice_process_report ppr 
                ON ppr.invoice_id = pir.invoice_id AND ppr.is_deleted = 0
            WHERE 1=1
            $whereCondi GROUP BY tbl_project.project_id  ";
            
            $chartData= $this->CommonMdl->rawQueryObj($chartData);
           
            $data['chartData']['projectName'] = array();
            $data['chartData']['requestData'] = array();
            $data['chartData']['processedData'] = array();
            if(!empty($chartData)){
                foreach($chartData as $key=>$project){
                    array_push($data['chartData']['projectName'],$project->project_title);
                    array_push($data['chartData']['requestData'],(Int)$project->total_invoice_amount);
                    array_push($data['chartData']['processedData'],(Int)$project->total_processed_amount);
                }
            }
        
        $sqlUserProject = "SELECT tbl_project.*, COUNT(tbl_project_invoice_report.invoice_id) AS total_invoice,
                COALESCE(SUM(tbl_project_invoice_report.total_invoice_amount), 0) AS total_invoice_amount,
                COALESCE(SUM(tbl_project_invoice_process_report.process_amount), 0) AS total_processed_amount
            FROM tbl_project 
            LEFT JOIN tbl_project_invoice_report ON tbl_project_invoice_report.project_id = tbl_project.project_id 
            LEFT JOIN tbl_project_invoice_process_report ON tbl_project_invoice_process_report.project_id = tbl_project.project_id 
            WHERE tbl_project_invoice_report.is_deleted = 0 $whereCondi
            GROUP BY tbl_project.project_id ORDER BY total_invoice DESC ";

        $data['invoiceList'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
        $this->load->view('invoice-controller/invoiceProcessList', $data);
    }

    public function projectWiseInvoiceProcessList(){
        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $project_id = decrypt($this->uri->segment(3));
        $whereCondi = '';
        $whereCondi .= ' AND p.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1) ';
        $whereCondi .= " AND p.project_status = 1 AND p.is_deleted = 0";
        if($project_id!='' && $project_id > 0){
            $whereCondi .= " AND p.project_id = ".$project_id." ";
            $sqlUserProject = "
                            SELECT 
                                p.*,
                                COALESCE(ir.total_invoice, 0) AS total_invoice,
                                COALESCE(ir.total_invoice_amount, 0) AS total_invoice_amount,
                                COALESCE(pr.total_processed_amount, 0) AS total_processed_amount
                            FROM tbl_project p
                            LEFT JOIN (
                                SELECT 
                                    project_id,
                                    COUNT(invoice_id) AS total_invoice,
                                    SUM(total_invoice_amount) AS total_invoice_amount
                                FROM tbl_project_invoice_report
                                WHERE is_deleted = 0
                                GROUP BY project_id
                            ) ir ON ir.project_id = p.project_id
                            LEFT JOIN (
                                SELECT 
                                    project_id,
                                    SUM(process_amount) AS total_processed_amount
                                FROM tbl_project_invoice_process_report
                                GROUP BY project_id
                            ) pr ON pr.project_id = p.project_id
                            WHERE 1 $whereCondi
                            ORDER BY total_invoice DESC
                            ";

            $ProjectData = $this->CommonMdl->rawQueryObj($sqlUserProject);
            if(!empty($ProjectData)){
                $data['projectData']=$ProjectData[0];
            }else{
                $data['projectData']=[];
            }
            // print_data($data['projectData']);

            $invoiceList = "SELECT tbl_project_invoice_report.*, COUNT(tbl_project_invoice_process_report.invoice_id) AS total_processed_amount  FROM tbl_project_invoice_report 
            LEFT JOIN tbl_project_invoice_process_report ON tbl_project_invoice_process_report.invoice_id = tbl_project_invoice_report.invoice_id  WHERE tbl_project_invoice_report.is_deleted = 0  AND tbl_project_invoice_report.project_id = ".$project_id." GROUP BY tbl_project_invoice_report.invoice_id ORDER BY invoice_id DESC ";
            $data['projectInvoiceList'] = $this->CommonMdl->rawQueryObj($invoiceList);

            $processList = "SELECT tbl_project_invoice_process_report.*, tbl_project_invoice_report.invoice_number, tbl_project_invoice_report.invoice_date, tbl_project_invoice_report.invoice_base_amount, tbl_project_invoice_report.tax_amount, tbl_project_invoice_report.total_invoice_amount, tbl_project_invoice_report.actual_physical_progress,  tbl_project_invoice_report.invoice_remark, tbl_project_invoice_report.invoice_document , tbl_project_invoice_report.created_by  FROM tbl_project_invoice_process_report 
            LEFT JOIN tbl_project_invoice_report ON tbl_project_invoice_report.invoice_id  = tbl_project_invoice_process_report.invoice_id  WHERE tbl_project_invoice_report.is_deleted = 0  AND tbl_project_invoice_report.project_id = ".$project_id." ";
            $data['processList'] = $this->CommonMdl->rawQueryObj($processList);
            // print_data($data['processList']);


            
            $this->load->view('invoice-controller/ProjectWiseinvoiceProcessList', $data);
        }else{
            redirect('Invoice/invoiceProcessList');
        }

    }

public function saveInvoiceProcess(){
        $postdata = $this->input->post();
        $invoice_id = $this->input->post('invoice_id');
        $project_id = $this->input->post('project_id');
        $process_date = $this->input->post('process_date'); 
        $process_amount = $this->input->post('process_amount');
        $process_remark = $this->input->post('process_remark');
        $process_document = '';
        
        if (!empty($_FILES['process_document']['name'])) {
            $_FILES['single']['name']     = $_FILES['process_document']['name'];
            $_FILES['single']['type']     = $_FILES['process_document']['type'];
            $_FILES['single']['tmp_name'] = $_FILES['process_document']['tmp_name'];
            $_FILES['single']['error']    = $_FILES['process_document']['error'];
            $_FILES['single']['size']     = $_FILES['process_document']['size'];
            $this->upload->initialize(set_upload_options(LOCATION_DOCUMENT));
            if ($this->upload->do_upload('single')) {
                $fileName = $this->upload->data();
                $process_document =  $fileName['file_name'];
            }
        }
        if($project_id !='' && $project_id > 0){
            $createInvoiceArray =array(
                "project_id" => $project_id,
                "invoice_id" => $invoice_id,
                "process_date" =>$process_date,
                "process_amount" => $process_amount,
                "process_remark" => $process_remark,
                "process_document" => $process_document,
                "created_on" => date('Y-m-d h:i:s'),
                "created_by" => $this->session->userdata('cv_user_id'),
                "updated_on" => date('Y-m-d h:i:s'),
                "updated_by" => $this->session->userdata('cv_user_id'),
                "is_deleted" =>0,
                "is_deleted" => 0,
            );
            
            $this->db->insert('tbl_project_invoice_process_report', $createInvoiceArray);
            $invoice_id = $this->db->insert_id();
            if($invoice_id){
                $res = array('status'=>1,'msg'=>'Invoice Created Successfully!','data'=>[]);
                echo json_encode($res);
                exit;
            }else{
                $res = array('status'=>0,'msg'=>'Something went wronge!','data'=>[]);
                echo json_encode($res);
                exit;
            }
        }else{
            $res = array('status'=>0,'msg'=>'Something went wronge!','data'=>[]);
            echo json_encode($res);
            exit;
        }
}

public function getProcessdetails(){
    $process_id = $this->input->post('process_id');
    $data['processDetails']=array();
    $res = array('status'=>0,'msg'=>'something went wrong!!','processDetailHtml'=>'');
    if($process_id !='' && $process_id > 0){
        $processDetails = $this->CommonMdl->getRow('tbl_project_invoice_process_report', '*', ['process_id' => $process_id, 'is_deleted' => 0]);
        if(!empty($processDetails)){
            $getInvoiceDetails = $this->CommonMdl->getRow('tbl_project_invoice_report', '*', ['invoice_id' => $processDetails->invoice_id, 'is_deleted' => 0]);
            if(!empty($getInvoiceDetails)){
                $processDetails->invoice_number	= $getInvoiceDetails->invoice_number; 
                $processDetails->invoice_date = $getInvoiceDetails->invoice_date;
                $processDetails->invoice_base_amount = $getInvoiceDetails->invoice_base_amount;
                $processDetails->tax_amount = $getInvoiceDetails->tax_amount;
                $processDetails->total_invoice_amount = $getInvoiceDetails->total_invoice_amount;
                $processDetails->invoice_document = $getInvoiceDetails->invoice_document;
                $processDetails->actual_physical_progress = $getInvoiceDetails->actual_physical_progress;
                $processDetails->invoice_remark = $getInvoiceDetails->invoice_remark;
            }else{
                $processDetails->invoice_number	='';
                $processDetails->invoice_date ='';
                $processDetails->invoice_base_amount ='';
                $processDetails->tax_amount ='';
                $processDetails->total_invoice_amount ='';
                $processDetails->invoice_document ='';
                $processDetails->actual_physical_progress ='';
                $processDetails->invoice_remark ='';
            }
            $data['processDetails']=$processDetails;
            $processDetailHtml = $this->load->view('invoice-controller/processDetailsHtmlAjax',$data,true);
            $res = array('status'=>1,'msg'=>'data found','processDetailHtml'=>$processDetailHtml);
            echo json_encode($res);
            exit;
        }else{
            echo json_encode($res);
            exit;
        }
    }else{
        echo json_encode($res);
        exit;
    }
}
 


}
