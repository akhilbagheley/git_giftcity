<?php

use Mpdf\Tag\Em;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

defined('BASEPATH') or exit('Not direct script access allowed');

class  ProjectNocDependency extends MY_Controller
{

	public function __construct()
	{
		parent::__Construct();
		if (!$this->session->userdata('cv_user_id')) {
			redirect('login');
		}
		isUserLoggedIn();
		$this->load->model('CustomMdl');
        $this->load->helper('report_helper'); // Load URL helper, replace with any helper you need
	}

    public function nocdependencylist()
	  {
        $data = array(); 
        $data['department_agencies'] =  $this->CommonMdl->getResult('tbl_agency','*',array(),array('col_name' => 'agency_name', 'order' => 'asc'));
        $data['noc_type'] =  $this->CommonMdl->getResult('tbl_noc_type');
        $data['project_data'] =  $this->CommonMdl->getResult('tbl_project', 'project_id,project_title', array('project_status' =>1,'is_deleted'=>0));  
        $sqlUserProject = "SELECT tbl_project_noc.dependency_department_id
                   FROM tbl_project_noc
                   WHERE 1 AND tbl_project_noc.dependency_department_id != 0
                   GROUP BY tbl_project_noc.dependency_department_id";

       $data['NocDependencyDpartmentList'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
    
		$this->load->view('project-noc-dependency/noc-dependency-list', $data);
    }	

     public function nocdependencylistAjax()
	 {

         $whereCondi = '';
        //==================Apply Search Filter ==========================

        $department_id = $this->input->post('department_id');
        $dependency_department_id = $this->input->post('dependency_department_id');
        $project_id = $this->input->post('project_id');
        $type_id = $this->input->post('type_id');
        $status_id = $this->input->post('status_id');
        
       
        if(!empty($department_id)){
           $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id = $department_id)"; 
        }

         if(!empty($dependency_department_id)){
           $whereCondi .= " AND tbl_project_noc.dependency_department_id = $dependency_department_id"; 
        }

         if(!empty($project_id)){
           $whereCondi .= " AND tbl_project.project_id = $project_id"; 
        }

         if(!empty($type_id)){
           $whereCondi .= " AND tbl_project_noc.noc_type = $type_id"; 
        }

         if(!empty($status_id)){
           $whereCondi .= " AND tbl_project_noc.noc_status = $status_id"; 
        }
       // print_r($this->input->post());
      //  echo  $whereCondi;die;
        //=============================

        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi .= ' AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1)  OR (tbl_project.executing_agency_id='.$user_agency_Id.' OR tbl_project_noc.dependency_department_id = '.$user_agency_Id.'))';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

		$sqlUserProject = "SELECT tbl_project_noc.*,tbl_noc_type.noc_type_name,tbl_project.project_title as project_name ,
                           t_agency_1.agency_name  as department_name, t_agency_2.agency_name  as executing_agency_name ,
                           t_agency_3.agency_name as dependency_department
                          FROM tbl_project_noc 
                          JOIN tbl_project on tbl_project.project_id = tbl_project_noc.project_id
                          INNER JOIN tbl_agency as t_agency_1 ON tbl_project.project_department_id = t_agency_1.agency_id 
                          INNER JOIN tbl_agency as t_agency_2 ON tbl_project.executing_agency_id = t_agency_2.agency_id 
                          LEFT JOIN tbl_agency as t_agency_3 on t_agency_3.agency_id=tbl_project_noc.dependency_department_id 
				          LEFT JOIN tbl_noc_type on tbl_noc_type.id=tbl_project_noc.noc_type 
						  WHERE  1  $whereCondi
						  ORDER BY tbl_project_noc.id DESC";
        
		//echo $sqlUserProject;
		$data['NocDependencylistData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
		//print_data($data);die;
       return  $this->load->view('project-noc-dependency/noc-dependency-list-ajax', $data);

    }



    public function getnocdependencyOnCount(){

       $whereCondi = '';
        //==================Apply Search Filter ==========================

        $department_id = $this->input->post('department_id');
        $dependency_department_id = $this->input->post('dependency_department_id');
        $project_id = $this->input->post('project_id');
        $type_id = $this->input->post('type_id');
        $status_id = $this->input->post('status_id');
        
       
        if(!empty($department_id)){
           $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id = $department_id)"; 
        }

         if(!empty($dependency_department_id)){
           $whereCondi .= " AND tbl_project_noc.dependency_department_id = $dependency_department_id"; 
        }

         if(!empty($project_id)){
           $whereCondi .= " AND tbl_project.project_id = $project_id"; 
        }

         if(!empty($type_id)){
           $whereCondi .= " AND tbl_project_noc.noc_type = $type_id"; 
        }

         if(!empty($status_id)){
           $whereCondi .= " AND tbl_project_noc.noc_status = $status_id"; 
        }
       // print_r($this->input->post());
      //  echo  $whereCondi;die;
        //=============================

        $userId = $this->session->userdata('cv_user_id');
         $user_agency_Id = $this->session->userdata('cv_agency_id');
        $whereCondi .= ' AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1)  OR (tbl_project.executing_agency_id='.$user_agency_Id.' OR tbl_project_noc.dependency_department_id = '.$user_agency_Id.'))';
        $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";

      $sqlQuery = "SELECT 
                    COUNT(*) AS total_noc,
                    COUNT(CASE WHEN noc_status = 1 THEN 1 END) AS completed_count,
                    COUNT(CASE WHEN noc_status = 0 THEN 1 END) AS pending_count,
                    COUNT(CASE 
                        WHEN noc_status = 0  AND noc_target_date IS NOT NULL   AND noc_target_date != '0000-00-00' 
                            AND DATEDIFF(CURDATE(), noc_target_date) BETWEEN 1 AND 15 
                        THEN 1 
                    END) AS pending_1_15_days,

                    COUNT(CASE 
                        WHEN noc_status = 0  AND noc_target_date IS NOT NULL   AND noc_target_date != '0000-00-00'
                            AND DATEDIFF(CURDATE(), noc_target_date) BETWEEN 16 AND 30 
                        THEN 1 
                    END) AS pending_16_30_days,

                    COUNT(CASE 
                        WHEN noc_status = 0 
                            AND noc_target_date IS NOT NULL   AND noc_target_date != '0000-00-00'
                            AND DATEDIFF(CURDATE(), noc_target_date) BETWEEN 31 AND 60 
                        THEN 1 
                    END) AS pending_31_60_days,

                    COUNT(CASE 
                        WHEN noc_status = 0 
                            AND noc_target_date IS NOT NULL   AND noc_target_date != '0000-00-00'
                            AND DATEDIFF(CURDATE(), noc_target_date) > 60 
                        THEN 1 
                    END) AS pending_above_60_days,

                    COUNT(CASE 
                        WHEN noc_status = 0 
                            AND (
                                    noc_target_date IS NULL 
                                    OR noc_target_date = '0000-00-00'  OR noc_target_date > CURDATE()
                                    OR DATEDIFF(CURDATE(), noc_target_date) < 1
                                )
                        THEN 1 
                    END) AS pending_without_due_date

                FROM tbl_project_noc
                JOIN tbl_project on tbl_project.project_id = tbl_project_noc.project_id
                  WHERE  1  $whereCondi
                " ;

            $data['nocDependencyCount'] = $this->CommonMdl->SinglerawQueryObj($sqlQuery);
            return  $this->load->view('project-noc-dependency/noc-dependency-count-status', $data);

    }


    // =================Agency Wise Noc Dependency Report
     public function agencywisenocdependency()
	  {
        $data = array(); 
        $data['department_agencies'] =  $this->CommonMdl->getResult('tbl_agency','*',array(),array('col_name' => 'agency_name', 'order' => 'asc'));
        $data['noc_type'] =  $this->CommonMdl->getResult('tbl_noc_type');
        $data['project_data'] =  $this->CommonMdl->getResult('tbl_project', 'project_id,project_title', array('project_status' =>1,'is_deleted'=>0));

        
       $sqlUserProject = "SELECT tbl_project_noc.dependency_department_id
                   FROM tbl_project_noc
                   WHERE 1 AND tbl_project_noc.dependency_department_id != 0
                   GROUP BY tbl_project_noc.dependency_department_id";

       $data['NocDependencyDpartmentList'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
    
		$this->load->view('project-noc-dependency/agency-wise-noc-dependency', $data);
    }	

      public function agencywisenocdependencylistAjax()
	   {
         $whereCondi = '';
        //==================Apply Search Filter ==========================
        $department_id = $this->input->post('department_id');
        $dependency_department_id = $this->input->post('dependency_department_id');
        $project_id = $this->input->post('project_id');
        $type_id = $this->input->post('type_id');
        $status_id = $this->input->post('status_id');
        $data['noc_type'] =  $this->CommonMdl->getResult('tbl_noc_type');
        
       
        if(!empty($department_id)){
           $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id = $department_id)"; 
        }

         if(!empty($dependency_department_id)){
           $whereCondi .= " AND tbl_project_noc.dependency_department_id = $dependency_department_id"; 
        }
      
        //=============================

        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
      //  $whereCondi .= ' AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1)  OR (tbl_project.executing_agency_id='.$user_agency_Id.' OR tbl_project_noc.dependency_department_id = '.$user_agency_Id.'))';
      $whereCondi .= ' AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1) OR (tbl_project.executing_agency_id = ' . $user_agency_Id . ' OR pn.dependency_department_id = ' . $user_agency_Id . '))';  
      $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";
     // $whereCondi .= " AND pn.noc_type != 0 AND pn.dependency_department_id != 0";

		    $sqlUserProject = "SELECT 
                       tbl_project.project_id,
                        tbl_project.project_title AS project_name,
                        t_agency_2.agency_id AS executing_agency_id,
                         t_agency_2.agency_name AS executing_agency_name,
                        t_agency_3.agency_name AS dependency_agency_name,
                        t_agency_3.agency_id AS dependency_agency_id,
                            SUM(CASE WHEN pn.noc_status = 0 THEN 1 ELSE 0 END) AS pending_dependency_count,

                        COUNT(*) AS dependency_count
                    FROM tbl_project_noc pn
                    JOIN tbl_project  ON tbl_project.project_id = pn.project_id
                    INNER JOIN tbl_agency AS t_agency_2 ON tbl_project.executing_agency_id = t_agency_2.agency_id
                    LEFT JOIN tbl_agency AS t_agency_3 ON t_agency_3.agency_id = pn.dependency_department_id
                    WHERE 1 $whereCondi
                    GROUP BY t_agency_2.agency_name,t_agency_3.agency_name
                    ORDER BY t_agency_2.agency_name,t_agency_3.agency_name DESC";    
		$data['AgenceyWiseDependencyData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
		//print_data($data);die;
       return  $this->load->view('project-noc-dependency/agency-wise-noc-dependency-list', $data);

    }


	
    public function agencywisenocdependecyonclickAjax(){    
          $whereCondi = '';
          $noc_type = $this->input->post('noc_type');
          $dependency = $this->input->post('dependency');
          $executing = $this->input->post('executing');
          $projectid = $this->input->post('projectid');
          
          if(!empty($noc_type) && $noc_type == 'pending'){
              $whereCondi .= " AND tbl_project_noc.noc_status = 0";
          }else if(!empty($noc_type)  && $noc_type != 'all'){
              $whereCondi .= " AND tbl_project_noc.noc_type = ".$noc_type;
          }

          if(!empty($projectid)){
            $whereCondi .= " AND tbl_project_noc.project_id = ".$projectid;
          }
          if(!empty($dependency)){
            $whereCondi .= " AND tbl_project_noc.dependency_department_id = ".$dependency;
          }
           if(!empty($executing)){
             $whereCondi .= " AND tbl_project.executing_agency_id = ".$executing;
          }
    

		    $sqlUserProject = "SELECT tbl_project_noc.*,tbl_noc_type.noc_type_name,tbl_project.project_title as project_name ,
                           t_agency_1.agency_name  as department_name, t_agency_2.agency_name  as executing_agency_name ,
                           t_agency_3.agency_name as dependency_department
                          FROM tbl_project_noc 
                          JOIN tbl_project on tbl_project.project_id = tbl_project_noc.project_id
                          INNER JOIN tbl_agency as t_agency_1 ON tbl_project.project_department_id = t_agency_1.agency_id 
                          INNER JOIN tbl_agency as t_agency_2 ON tbl_project.executing_agency_id = t_agency_2.agency_id 
                          LEFT JOIN tbl_agency as t_agency_3 on t_agency_3.agency_id=tbl_project_noc.dependency_department_id 
				                  LEFT JOIN tbl_noc_type on tbl_noc_type.id=tbl_project_noc.noc_type 
                          WHERE 1 $whereCondi
                          ORDER BY tbl_project_noc.id DESC";   
                          
         // echo  $sqlUserProject;
		      $data['AgenceyWiseDependencyModalData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
    
        return  $this->load->view('project-noc-dependency/dependency_detail_modal_view', $data);

    }


	  public function projectwisenocdependency()
	  {
        $data = array(); 
        $data['department_agencies'] =  $this->CommonMdl->getResult('tbl_agency','*',array(),array('col_name' => 'agency_name', 'order' => 'asc'));
        $data['noc_type'] =  $this->CommonMdl->getResult('tbl_noc_type');
        $data['project_data'] =  $this->CommonMdl->getResult('tbl_project', 'project_id,project_title', array('project_status' =>1,'is_deleted'=>0));

        
       $sqlUserProject = "SELECT tbl_project_noc.dependency_department_id
                   FROM tbl_project_noc
                   WHERE 1 AND tbl_project_noc.dependency_department_id != 0
                   GROUP BY tbl_project_noc.dependency_department_id";

       $data['NocDependencyDpartmentList'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
    
		  $this->load->view('project-noc-dependency/project-wise-noc-dependency', $data);
    }	 
    
    //projectwisenocdependencylistAjax

      public function projectwisenocdependencylistAjax()
	   {
         $whereCondi = '';
        //==================Apply Search Filter ==========================
        $department_id = $this->input->post('department_id');
        $project_id = $this->input->post('project_id');
        $type_id = $this->input->post('type_id');
        $status_id = $this->input->post('status_id');
        $data['noc_type'] =  $this->CommonMdl->getResult('tbl_noc_type');
        
       
        if(!empty($department_id)){
           $whereCondi .= " AND (tbl_project.project_department_id = $department_id OR tbl_project.executing_agency_id = $department_id)"; 
        }

      
        //=============================

        $userId = $this->session->userdata('cv_user_id');
        $user_agency_Id = $this->session->userdata('cv_agency_id');
      //  $whereCondi .= ' AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND  allowed_status = 1)  OR (tbl_project.executing_agency_id='.$user_agency_Id.' OR tbl_project_noc.dependency_department_id = '.$user_agency_Id.'))';
      $whereCondi .= ' AND (tbl_project.project_id IN (SELECT project_id FROM tbl_user_project WHERE user_id = ' . $userId . ' AND allowed_status = 1) OR (tbl_project.executing_agency_id = ' . $user_agency_Id . ' OR pn.dependency_department_id = ' . $user_agency_Id . '))';  
      $whereCondi .= " AND tbl_project.project_status = 1 AND tbl_project.is_deleted = 0";
     // $whereCondi .= " AND pn.noc_type != 0 AND pn.dependency_department_id != 0";

		    $sqlUserProject = "SELECT 
                      pn.project_id,
                      tbl_project.project_title AS project_name,
                      t_agency_2.agency_id AS executing_agency_id,
                      t_agency_2.agency_name AS executing_agency_name,
                        SUM(CASE WHEN pn.noc_status = 0 THEN 1 ELSE 0 END) AS pending_dependency_count,
                      COUNT(*) AS dependency_count
                      FROM tbl_project_noc pn
                      JOIN tbl_project  ON tbl_project.project_id = pn.project_id
                      INNER JOIN tbl_agency AS t_agency_2 ON tbl_project.executing_agency_id = t_agency_2.agency_id
                      WHERE 1 $whereCondi
                      GROUP BY pn.project_id";    
		   $data['projectWiseDependencyData'] = $this->CommonMdl->rawQueryObj($sqlUserProject);
		   //print_data($data);die;
       return  $this->load->view('project-noc-dependency/project-wise-noc-dependency-list', $data);

    }
    //getProjectDependencyCount

	
}
