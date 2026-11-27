<?php

ini_set('max_execution_time', 600);
	ini_set('display_errors',1);
	error_reporting(E_ALL);
	
if(isset($project_list)){	
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $i=1;
        $objPHPExcel->getActiveSheet()->SetCellValue('A'.$i, 'S.N.O');
        $objPHPExcel->getActiveSheet()->SetCellValue('B'.$i, 'Zone & SAAP');
        $objPHPExcel->getActiveSheet()->SetCellValue('C'.$i, 'Town');
        $objPHPExcel->getActiveSheet()->SetCellValue('D'.$i, 'Name of Scheme');
        $objPHPExcel->getActiveSheet()->SetCellValue('E'.$i, 'CODE');

        $objPHPExcel->getActiveSheet()->SetCellValue('F'.$i, 'Total Cost incl. Centage(Total sactioned cost)');
        $objPHPExcel->getActiveSheet()->SetCellValue('G'.$i, 'Work Cost(work sanstioned amount)');
        $objPHPExcel->getActiveSheet()->SetCellValue('H'.$i, 'Tender Cost');
        $objPHPExcel->getActiveSheet()->SetCellValue('I'.$i, 'Overhead Expenses');
        $objPHPExcel->getActiveSheet()->SetCellValue('J'.$i, 'Total Cost (Tender Cost + Overhead Expenses)');
        $objPHPExcel->getActiveSheet()->SetCellValue('K'.$i, 'GST (8% & 12%)');
        $objPHPExcel->getActiveSheet()->SetCellValue('L'.$i, 'Tax Value');
        $objPHPExcel->getActiveSheet()->SetCellValue('M'.$i, ' Total Cost + GST');
        $objPHPExcel->getActiveSheet()->SetCellValue('N'.$i, 'Centage 12.5%');
        $objPHPExcel->getActiveSheet()->SetCellValue('O'.$i, 'Grand Total');
        $objPHPExcel->getActiveSheet()->SetCellValue('P'.$i, 'Date of Start');
        $objPHPExcel->getActiveSheet()->SetCellValue('Q'.$i, 'Date of Completion');
        $objPHPExcel->getActiveSheet()->SetCellValue('R'.$i, 'Fund released as per GO- Work 1ST Instalment');
        $objPHPExcel->getActiveSheet()->SetCellValue('S'.$i, 'Fund released as per GO- Centage-1ST Instalment');
        $objPHPExcel->getActiveSheet()->SetCellValue('T'.$i, 'Fund released as per GO-Work 2nd Installment');
        $objPHPExcel->getActiveSheet()->SetCellValue('U'.$i, 'Fund released as per GO- Centage-2nd Instalment');
        $objPHPExcel->getActiveSheet()->SetCellValue('V'.$i, 'Fund released as per GO-Work 3rd Installment');
        $objPHPExcel->getActiveSheet()->SetCellValue('W'.$i, 'Fund released as per GO- Centage-3rd Instalment');
        $objPHPExcel->getActiveSheet()->SetCellValue('X'.$i, 'Work');
        $objPHPExcel->getActiveSheet()->SetCellValue('Y'.$i, 'ULB');
        $objPHPExcel->getActiveSheet()->SetCellValue('Z'.$i, 'Total (Work)');
        $objPHPExcel->getActiveSheet()->SetCellValue('AA'.$i, 'Total(With Centage)');
        $objPHPExcel->getActiveSheet()->SetCellValue('AB'.$i, 'Expenditure (Actual) Work');
        $objPHPExcel->getActiveSheet()->SetCellValue('AC'.$i, 'Expenditure (Actual) Centage');
        $objPHPExcel->getActiveSheet()->SetCellValue('AD'.$i, 'Expenditure (Actual) Total');
        $objPHPExcel->getActiveSheet()->SetCellValue('AE'.$i, 'Financial Progress % (Expenditure Actual Work/ Tender Cost)');
        $objPHPExcel->getActiveSheet()->SetCellValue('AF'.$i, 'Item- Physical Proposed Work');
        $objPHPExcel->getActiveSheet()->SetCellValue('AG'.$i, "Prop'd- Physical Proposed Work");
        $objPHPExcel->getActiveSheet()->SetCellValue('AH'.$i, "Cmpt'd- Physical Proposed Work");
        $objPHPExcel->getActiveSheet()->SetCellValue('AI'.$i, "HCC Status");
        $objPHPExcel->getActiveSheet()->SetCellValue('AJ'.$i, "HCC Physical Progress %age");
        $objPHPExcel->getActiveSheet()->SetCellValue('AK'.$i, "work wise (In %)");
        $objPHPExcel->getActiveSheet()->SetCellValue('AL'.$i, "Overall Progress (In %)");
        $objPHPExcel->getActiveSheet()->SetCellValue('AM'.$i, "Remark ");
        $objPHPExcel->getActiveSheet()->SetCellValue('AN'.$i, "Project In - Charge");
        $objPHPExcel->getActiveSheet()->SetCellValue('AO'.$i, "Contractor Name  & Mobile No.");

        


        
		$count=1;
        $rowCount = 2;
		if(count($project_list)>0){
         foreach($project_list as $result) {	
         	    $project_start_date = date('d-m-Y',strtotime($result->project_start_date));
         	    $project_completion_date = date('d-m-Y',strtotime($result->project_completion_date));
                

                $component_title= '';
                if(!empty($result->physical_progress)){
				foreach($result->physical_progress as  $physicalProgressVal){
					 $component_title.=$physicalProgressVal->component_title.', ';
				}

				$component_title = rtrim($component_title,', ');
				}

				$proposed= '';
				foreach($result->physical_progress as  $physicalProgressVal){
					 $proposed.=$physicalProgressVal->proposed.', ';
				}
				$proposed = rtrim($proposed,', ');
				$completed= '';
				foreach($result->physical_progress as  $physicalProgressVal){
					 $completed.=$physicalProgressVal->completed.', ';
				}
				$completed = rtrim($completed,', ');

				 
	$project_in_charges1 = '';
   if(isset($result->project_contact_details->project_in_charge_name) && $result->project_contact_details->project_in_charge_name!='') $project_in_charges1.=$result->project_contact_details->project_in_charge_name.',';
   if(isset($result->project_contact_details->project_in_charge_email) && $result->project_contact_details->project_in_charge_email!='') $project_in_charges1.=$result->project_contact_details->project_in_charge_email.',';
   if(isset($result->project_contact_details->project_in_charge_mobile) && $result->project_contact_details->project_in_charge_mobile!='') $project_in_charges1.=$result->project_contact_details->project_in_charge_mobile.',';
   if(isset($result->project_contact_details->project_in_charge_designation) && $result->project_contact_details->project_in_charge_designation!='') $project_in_charges1.=$result->project_contact_details->project_in_charge_designation.',';
    $project_in_charges = rtrim($project_in_charges1,',');
       

				 $project_contractor1 = '';
   if(isset($result->project_contact_details->project_contractor_name) && $result->project_contact_details->project_contractor_name!='') $project_contractor1.=$result->project_contact_details->project_contractor_name.',';
   if(isset($result->project_contact_details->project_contractor_email) && $result->project_contact_details->project_contractor_email!='') $project_contractor1.=$result->project_contact_details->project_contractor_email.',';
    if(isset($result->project_contact_details->project_contractor_mobile) && $result->project_contact_details->project_contractor_mobile!='') $project_contractor1.=$result->project_contact_details->project_contractor_mobile.',';
    if(isset($result->project_contact_details->project_contractor_firm_agency) && $result->project_contact_details->project_contractor_firm_agency!='') $project_contractor1.=$result->project_contact_details->project_contractor_firm_agency.',';
      $project_contractor = rtrim($project_contractor1,',');

				

				
				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $count);
				$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $result->zone_title.' '.$result->saap_year);
				$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $result->city_name);
				$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $result->project_title);
				$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $result->project_code);
				$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $result->released_funds_detail->sanctioned_amount);
				$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $result->released_funds_detail->work_sanctioned_cost);
				$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $result->released_funds_detail->tender_cost);
				$objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $result->released_funds_detail->overhead_cost);
				$objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $result->released_funds_detail->sum_of_tendor_overhead_cost);
				$objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $result->released_funds_detail->taxes_in_percent);
				$objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $result->released_funds_detail->taxes_percent);
				$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, '');
				$objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $result->released_funds_detail->centage_percent);
				$objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, '');
				$objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $project_start_date);

				$objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $project_completion_date);

				$objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $result->released_funds_detail->first_installment_works);
				$objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $result->released_funds_detail->first_installment_centage);
				$objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $result->released_funds_detail->second_installment_works);
				$objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $result->released_funds_detail->second_installment_centage);
				$objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $result->released_funds_detail->third_installment_works);
				$objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $result->released_funds_detail->third_installment_centage);
				$objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, '');
				$objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $result->released_funds_detail->ulb);
				$objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $result->released_funds_detail->work_total);
				$objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, '');
				$objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $result->expenditure_detail->actual_work);
				$objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $result->expenditure_detail->centage);
				$objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $result->expenditure_detail->sum_of_work_centage);

				$objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, $result->expenditure_detail->financial_progress);
				$objPHPExcel->getActiveSheet()->SetCellValue('AF' . $rowCount, $component_title);
				$objPHPExcel->getActiveSheet()->SetCellValue('AG' . $rowCount, $proposed);
				$objPHPExcel->getActiveSheet()->SetCellValue('AH' . $rowCount, $completed);
				$objPHPExcel->getActiveSheet()->SetCellValue('AI' . $rowCount, ucfirst(@$result->holdconnections_detail->connection_type));
                        
				$objPHPExcel->getActiveSheet()->SetCellValue('AJ' . $rowCount, $result->overall_physical_progress);
				$objPHPExcel->getActiveSheet()->SetCellValue('AK' . $rowCount, '');
				$objPHPExcel->getActiveSheet()->SetCellValue('AL' . $rowCount, $result->overall_physical_progress);
				$objPHPExcel->getActiveSheet()->SetCellValue('AM' . $rowCount, $result->remark);
				$objPHPExcel->getActiveSheet()->SetCellValue('AN' . $rowCount, $project_in_charges);
				$objPHPExcel->getActiveSheet()->SetCellValue('AO' . $rowCount, $project_contractor);

				
			    $rowCount++;
				$count++;	
			}
		}else{
			$objPHPExcel->getActiveSheet(0)->mergeCells("A1:AR");
			$objPHPExcel->setActiveSheetIndex(0)->setCellValue('A2', "No Record found.");	
		}	
        $objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->getActiveSheet()->getStyle('A1:AR'.$rowCount)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
         //FOR BOLD TEXT HEADING
		 
		$styleArray = array(
				'font'  => array(
				'bold'  => true,
				'color' => array('rgb' => 'FFFFFF'),	
				'size'  => 14
			));
		$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->applyFromArray($styleArray); 
		//$objPHPExcel->getActiveSheet()->getStyle('1')->setRowHeight(40);
		// set background color only heading
		$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->getFill()->applyFromArray(array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'startcolor' => array('rgb' => 'FFCC00')
			));	
			
			
			$styleArray = array(
				'font'  => array(
				'bold'  => true,
				'color' => array('rgb' => 'FFFFFF'),	
				'size'  => 14
			));
		$objPHPExcel->getActiveSheet()->getStyle('I1:O1')->applyFromArray($styleArray); 
		
		/*$styleArray = array(
				'font'  => array(
				'bold'  => true,
				'color' => array('rgb' => '#fcfdfd'),	
				'size'  => 14
			));
		$objPHPExcel->getActiveSheet()->getStyle('AE1:AE1')->applyFromArray($styleArray);*/
		
		// set background color only heading
		$objPHPExcel->getActiveSheet()->getStyle('I1:O1')->getFill()->applyFromArray(array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'startcolor' => array('rgb' => '333333')
			));
        $objPHPExcel->getActiveSheet()->getStyle('P1:P1')->applyFromArray($styleArray); 
		// set background color only heading
		$objPHPExcel->getActiveSheet()->getStyle('P1:P1')->getFill()->applyFromArray(array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'startcolor' => array('rgb' => '963634')
			));	
        $objPHPExcel->getActiveSheet()->getStyle('Q1:Q1')->applyFromArray($styleArray); 
		// set background color only heading
		$objPHPExcel->getActiveSheet()->getStyle('Q1:Q1')->getFill()->applyFromArray(array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'startcolor' => array('rgb' => '99FF33')
			));	
        $objPHPExcel->getActiveSheet()->getStyle('R1:AD1')->applyFromArray($styleArray); 
		// set background color only heading
		$objPHPExcel->getActiveSheet()->getStyle('R1:AD1')->getFill()->applyFromArray(array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'startcolor' => array('rgb' => 'FFD13F')
			));
        $objPHPExcel->getActiveSheet()->getStyle('AE1:AE1')->applyFromArray($styleArray); 
		// set background color only heading
		$objPHPExcel->getActiveSheet()->getStyle('AE1:AE1')->getFill()->applyFromArray(array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'startcolor' => array('rgb' => '0D0D0D')
			));
		$objPHPExcel->getActiveSheet()->getStyle('AE1:AH1')->applyFromArray($styleArray); 
		// set background color only heading
		$objPHPExcel->getActiveSheet()->getStyle('AF1:AH1')->getFill()->applyFromArray(array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'startcolor' => array('rgb' => 'FFD13F')
			));
		$objPHPExcel->getActiveSheet()->getStyle('AI1:AJ1')->applyFromArray($styleArray); 
		// set background color only heading
		$objPHPExcel->getActiveSheet()->getStyle('AI1:AJ1')->getFill()->applyFromArray(array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'startcolor' => array('rgb' => '0D0D0D')
			));
		$objPHPExcel->getActiveSheet()->getStyle('AI1:AP1')->applyFromArray($styleArray); 
		// set background color only heading
		$objPHPExcel->getActiveSheet()->getStyle('AK1:AP1')->getFill()->applyFromArray(array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'startcolor' => array('rgb' => 'FFD13F')
			));
			
		/* $objPHPExcel->getActiveSheet()->getStyle('A1:AP1'.$objPHPExcel->getActiveSheet()->getHighestRow())
         ->getAlignment()->setWrapText(true);  */
		 
		 
		 
		$objPHPExcel->getActiveSheet()->getStyle('A1:AR1')->getAlignment()->setWrapText(true);
		
		
		
        $style = array(
			'alignment' => array(
			'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			'vertical' => PHPExcel_Style_Alignment::VERTICAL_TOP,
			)
		);	
		$objPHPExcel->getActiveSheet()->getStyle('A1:AR1'.$rowCount)->applyFromArray($style);	
		//FOR AUTO FORMAT
		for ($i = 'A'; $i !=  $objPHPExcel->getActiveSheet(0)->getHighestColumn(); $i++) {
			$objPHPExcel->getActiveSheet(0)->getColumnDimension($i)->setAutoSize(TRUE);
		}		
		// for save .xlsx workbook formate-----------------------
		$objPHPExcel->getActiveSheet(0)->setTitle('MPR');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
       // print_data($objWriter);

		header('Content-Type: application/vnd.ms-excel');
  		header('Content-Disposition: attachment;filename="MPR_'.date('dMy').'.xls"');
  		$objWriter->save('php://output');
 }
 

?>