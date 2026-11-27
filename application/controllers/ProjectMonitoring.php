<?php

use Mpdf\Tag\Em;

defined('BASEPATH') or exit('Not direct script access allowed');

class ProjectMonitoring extends MY_Controller
{

    public function __construct()
    {
        parent::__Construct();
        if (!$this->session->userdata('cv_user_id')) {
            redirect('login');
        }
        $this->load->model('CustomMdl');
    
    }
   

    public function downloadPIPpdf($projectId){
      //  echo "aaa";die;
        $data=array();
            include_once(FCPATH . 'vendor/mpdfv2/lib/autoload.php');
            // $mpdf = new \Mpdf\Mpdf();
           // $data['title'] = 'ROD';
           // $mpdf = new \Mpdf\Mpdf(['default_font' => 'noto']);
           // $mpdf->SetFont('noto');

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


            
            $projectId = decrypt($projectId);
            $sqlProjectAll = "SELECT `tbl_project`.* FROM `tbl_project`  WHERE project_id=$projectId";
		    $data['projectData'] = $this->CommonMdl->SinglerawQueryObj($sqlProjectAll);

            	$whereCondiTender = '';
                $whereCondisubtenderTender = '';
                if ($projectId > 0) {
                    $whereCondiTender = " AND p.project_id = '$projectId'";
                    $whereCondisubtenderTender = " AND project_id = '$projectId'";
                }
               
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
				$tenderCallArr[$tenpubDAta->project_id] = ['cntcall'=>$ordinals[(int)$tenpubDAta->cntCall],'callStatus'=>$tenpubDAta->tender_successful];
			}
		}
		// print_data($tenderCallArr);
		$data['tenderCallArr'] = $tenderCallArr;

        $sqlNoc = "SELECT tbl_project_noc.* FROM tbl_project_noc 
						WHERE  tbl_project_noc.project_id=$projectId 
						ORDER BY tbl_project_noc.id DESC";
		$data['projectNoc_data'] = $this->CommonMdl->rawQuery($sqlNoc);


         $sql = "SELECT tbl_project_kpis.*,tbl_user.user_full_name FROM tbl_project_kpis 
						JOIN tbl_user on tbl_user.user_id=tbl_project_kpis.created_by
						WHERE  tbl_project_kpis.project_id=$projectId ORDER BY tbl_project_kpis.id ASC";
				
		$data['projectKpi'] = $this->CommonMdl->rawQuery($sql);

        $data['remarksList'] = $this->CommonMdl->getResult('tbl_project_remark', '*', array('fk_project_id' => $projectId),array('col_name' => 'id', 'order' => 'desc'));

        $data['project_feature'] = $this->CommonMdl->getResult('tbl_project_features', '*', array('project_id' => $projectId,'is_deleted'=>1));





           // $this->load->view('downloadPIPpdf', $data);

           // Set footer (date & time on left, page number on right)
          $date = date('d-m-Y h:i A'); // e.g., 16-07-2025 03:45 PM
            $mpdf->SetHTMLFooter('  <table width="100%" style="font-size: 10px; border: none; border-collapse: collapse;">
        <tr>
            <td align="left" style="border: none; padding: 0;">System Generated Report ' . $date . '</td>
            <td align="right" style="border: none; padding: 0;">Page {PAGENO} of {nbpg}</td>
        </tr>
    </table>');

           $html = $this->load->view('downloadPIPpdf', $data, true);
           $mpdf->WriteHTML($html);
           $filename = 'PIP_of_Project';
           ob_end_clean();
           $mpdf->Output($filename . '.pdf', 'D');
    }



}

//Meeting function end here