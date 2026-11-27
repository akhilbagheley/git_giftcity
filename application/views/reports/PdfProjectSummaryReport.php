<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <title><?= $this->lang->line('project_meta_tittle'); ?> Report</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
       <link rel="icon" href="http://4.224.39.171/kumbh/assets/images/favicon.png" type="image/x-icon" />
      <style>
         table{
          border-collapse:collapse;
          padding:0px 0 0 0;
        }
       *,
    ::after,
    ::before {
        box-sizing: border-box;
    }

    a,
    a:hover {
        color: #000;
        text-decoration: none;
        transition: 0.3s all ease-in-out;
    }

    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        font-size: 15px;
        font-weight: 400;
        line-height: 1.5;
        background: #f6f8fc;
        color: #2f3146;
        /*font-family: "Roboto";*/
        font-family: 'Poppins', sans-serif;
        -moz-osx-font-smoothing: antialiased;
        -webkit-font-smoothing: antialiased;
        background: #fff url(<?php echo base_url('assets/images/pattern.png');
        ?>);
        background-size: 50%;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        margin: 0;
        font-family: "Poppins";
    }

    img {
        max-width: 100%;
    }

    /* @page {
        margin: 0px 0px 0px 0px !important;
        padding: 0px 0px 0px 0px !important;
        size: 7.5cm 10cm landscape !important;

    } */

    .table td,
    .table th {
        /*padding: .75rem;*/
        padding: 8px;
        vertical-align: top;
        border: 1px solid #dee2e6;
        /*border-top: 1px solid #dee2e6;*/
    }

    .reportsHeading {
        margin-top: -40px;
        text-align: center;
    }

    .table thead th {
        background: #6a0d0c;
        color: white;
        font-size: 10px;
        text-align: center;
    }
    .table tbody td{
        font-size: 9px;
        text-align: center;
    }

    .table {
        border-collapse: separate;
        white-space: normal;
        line-height: normal;
        font-weight: 200;
        font-style: normal;
        color: -internal-quirk-inherit;
        text-align: start;
        border-spacing: 0px !important;
        font-variant: normal;
    }

    .multitable tr th {
        font-size: 13px;
    }
    .titles{
         border:red solid 1px; 
     }
     .banner{
       border:red solid 1px;
     }
     *, ::after, ::before {
         box-sizing: border-box;
         font-family: 'Poppins', sans-serif!important;
         }
         a, a:hover {
         color: #000;
         text-decoration: none;
         transition: 0.3s all ease-in-out;
         }
         body {
         margin: 0;
         padding: 0;
         overflow-x: hidden;
         font-size: 15px;
         font-weight: 400;
         line-height: 1.5;
         background: #f6f8fc;
         color: #2f3146;
         /*font-family: "Roboto";*/
         font-family: "Poppins";
         -moz-osx-font-smoothing: antialiased;
         -webkit-font-smoothing: antialiased;
         background: #fff url(<?php echo base_url('assets/images/pattern.png');?>);
         background-size: 50%;
         }
         h1, h2, h3, h4, h5, h6 {
         margin: 0;
         font-family: 'Poppins', sans-serif!important;
         }
         img {
         max-width: 100%;
         }
    
        /* @page {
          margin: 0px 0px 0px 0px !important;
          padding: 0px 0px 0px 0px !important;
          size: 7.5cm 10cm landscape !important;
         
          } */
           .table td, .table th {
         /*padding: .75rem;*/
         padding: 8px;
         vertical-align: top;
         border: 1px solid #dee2e6;
         font-family: 'Poppins', sans-serif!important;
         /*border-top: 1px solid #dee2e6;*/
         }
          .reportsHeading{
            margin-top: -40px;text-align: center;
          }
          .table thead th {
            background: #6a0d0c;
            color: white;
            font-size: 11px;
            text-align: center;
          
        }
        .table tbody td{
          font-size: 10px;
         text-align: center;
        }
       
       .table{
            border-collapse: separate;
            white-space: normal;
            line-height: normal;
            font-weight: 200;
            
            font-style: normal;
            color: -internal-quirk-inherit;
            text-align: start;
            border-spacing: 0px!important;
            font-variant: normal;  
       }
       .multitable tr th{
        font-size: 13px;
       }
       .mainTable{
         margin:15px 15px 0px;
       }
      </style>
   <body>
   <div class="clearfix"></div>
      <div class="wrapper" style="padding: 0;object-fit: contain; width: 100%;overflow: hidden;">
         <div class="pageContent" style="margin-top: 0px;padding: 0px 12px;">
          <section class="reportnumber1">
             <table class="table" id="" style="width:100%;">
			<?php
 
					 function getDurationBetweenDates($startDate, $endDate)
					{
						
						if (empty($startDate) || empty($endDate)) {
							return [
								'years' => 0,
								'months' => 0,
								'days' => 0,
								'hours' => 0,
								'minutes' => 0,
								'seconds' => 0,
								'total_days' => 0
							];
						}

						try {
							$start = new DateTime($startDate);
							$end   = new DateTime($endDate);
							$diff = $start->diff($end);
							return [
								'years'   => $diff->y,
								'months'  => $diff->m,
								'days'    => $diff->d,
								'hours'   => $diff->h,
								'minutes' => $diff->i,
								'seconds' => $diff->s,
								'total_days' => $diff->days
							];
						} catch (Exception $e) {
							return [
								'years' => 0,
								'months' => 0,
								'days' => 0,
								'hours' => 0,
								'minutes' => 0,
								'seconds' => 0,
								'total_days' => 0,
								'error' => $e->getMessage()
							];
						}
					}

							function formatINRToShortForm($amount) {
								if (is_numeric($amount) && $amount > 0) {
									$amoutRetu =  round(((float)$amount) / 10000000, 2);
									 return !empty($amoutRetu)?$amoutRetu:'';
									
								}
								return '';
							}

						
						
					 

						$totalCost = !empty($dataVal['totalCost']) ? $dataVal['totalCost'] : 0;
						$totalCostCs = !empty($dataVal['cs_sanctioned_amount']) ? $dataVal['cs_sanctioned_amount'] : 0;
						$totalCostTc = !empty($dataVal['proposed_tentative_cost']) ? $dataVal['proposed_tentative_cost'] : 0;
						$donarAmount = !empty($dataVal['donar_amount_donated']) ? $dataVal['donar_amount_donated'] : 0;
					 
					 $dpr_status = [1=>'Under Preparation',2=>'Prepared
					',3=>'Tender without DPR',4=>'DPR Not Required'];
					$arrStatusTend = [1=>'Yes',0=>'No',2=>'In Process'];
					$arrStatusWorkOrder = [1=>'Yes',0=>'No'];
					 ?>

						<thead>
						<tr>
							<th style="width:5%">S.No.</th>
							<th style="width:5%">Field</th>
							<th style="width:90%">Details</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>1</td>
							<td>Project Name</td>
							<td><?=$dataVal['project_title']?></td>
						</tr>
						<tr>
							<td>2</td>
							<td>Overview of project</td>
							<td><?=$dataVal['project_details']?></td>
						</tr>
						<tr>
							<td>3</td>
							<td>Department</td>
							<td><?php echo $dataVal['department_name']; ?></td>
						</tr>
						<tr>
							<td>4</td>
							<td>Agency Name</td>
							<td><?php echo $dataVal['agency_name']; ?></td>
						</tr>
						<tr>
							<td>5</td>
							<td>Contractor name</td>
							<td><?php echo $dataVal['vendor_name']; ?></td>
						</tr>
						<tr>
							<td>6</td>
							<td>Cost(Cr)</td>
							<td><?=formatINRToShortForm($totalCostTc)?></td>
						</tr>
						<tr>
							<td>7</td>
							<td>CS Committee Approval Status</td>
							<td><?php echo $pendingData['cs_pending']; ?></td>
						</tr>
						<tr>
							<td>8</td>
							<td>CS Committee Approval Date</td>
							<td><?php echo $dataVal['committee_approval_date']; ?></td>
						</tr>
						<tr>
							<td>9</td>
							<td>Mantri Parishad Approval Status</td>
							<td><?php echo $pendingData['mantri_pending']; ?></td>
						</tr>
						<tr>
							<td>10</td>
							<td>Mantri Parishad Approval Date</td>
							<td><?php echo $dataVal['mantri_approval_date']; ?></td>
						</tr>
						<tr>
							<td>11</td>
							<td>SFC/EFC/PSC Approval Status</td>
							<td><?php echo $pendingData['sfc_pending']; ?></td>
						</tr>
						<tr>
							<td>12</td>
							<td>SFC/EFC/PSC Approval Date</td>
							<td><?php echo $dataVal['efc_psc_approval_date']; ?></td>
						</tr>
						<tr>
							<td>13</td>
							<td>DPR Status</td>
							<td><?php echo $pendingData['dpr_pending']; ?></td>
						</tr>
						<tr>
							<td>14</td>
							<td>Technical Sanction Status</td>
							<td><?php echo $pendingData['tech_sanction_pending']; ?></td>
						</tr>
						<tr>
							<td>15</td>
							<td>Technical Sanction Date</td>
							<td><?php echo $dataVal['technical_sanction_date']; ?></td>
						</tr>
						<tr>
							<td>16</td>
							<td>Administrative Sanction Approval Status</td>
							<td><?php echo $pendingData['admin_sanction_pending']; ?></td>
						</tr>
						<tr>
							<td>17</td>
							<td>Administrative Sanction Date</td>
							<td><?php echo $dataVal['administrative_sanction_date']; ?></td>
						</tr>
						<tr>
							<td>18</td>
							<td>Tender Status</td>
							<td><?php echo $pendingData['tender_successful_pending']; ?></td>
						</tr>
						<tr>
							<td>19</td>
							<td>Latest Tender Call</td>
							<td>Latest Call</td>
						</tr>
						<tr>
							<td>20</td>
							<td>Technical Evaluation Status</td>
							<td><?php echo $pendingData['tech_eval_pending']; ?></td>
						</tr>
						<tr>
							<td>21</td>
							<td>Financial Evaluation Status</td>
							<td><?php echo $pendingData['fin_eval_pending']; ?></td>
						</tr>
						<tr>
							<td>22</td>
							<td>Financial Sanction Status</td>
							<td><?php echo $pendingData['fin_sanction_pending']; ?></td>
						</tr>
						<tr>
							<td>23</td>
							<td>Financial Sanction Cost</td>
							<td><?php echo formatINRToShortForm($dataVal['tender_financial_sanction_amount']); ?></td>
						</tr>
						<tr>
							<td>24</td>
							<td>LOI Status</td>
							<td><?php echo $pendingData['loi_pending']; ?></td>
						</tr>
						<tr>
							<td>25</td>
							<td>LOI Date</td>
							<td><?php echo $dataVal['loi_date']; ?></td>
						</tr>
						<tr>
							<td>26</td>
							<td>Days Since LOI</td>
							<td>
								<?php 
									$loiDays = getDurationBetweenDates($dataVal['loi_date'], date('Y-m-d'));
									echo !empty($loiDays['total_days'])?$loiDays['total_days']:'';
								?>
							</td>
						</tr>
						<tr>
							<td>27</td>
							<td>Agreement Status</td>
							<td><?php echo $pendingData['agreement_pending']; ?></td>
						</tr>
						<tr>
							<td>28</td>
							<td>Agreement Date</td>
							<td><?php echo $dataVal['agreement_date']; ?></td>
						</tr>
						<tr>
							<td>29</td>
							<td>Days Since Agreement</td>
							<td>
								<?php 
									$agreeDays = getDurationBetweenDates($dataVal['agreement_date'], date('Y-m-d'));
									echo !empty($agreeDays['total_days'])?$agreeDays['total_days']:'';
								?>
							</td>
						</tr>
						<tr>
							<td>30</td>
							<td>Work Order Status</td>
							<td><?php echo $pendingData['work_order_pending']; ?></td>
						</tr>
						<tr>
							<td>31</td>
							<td>Work Order Date</td>
							<td><?php echo $dataVal['work_order_issued_date']; ?></td>
						</tr>
						<tr>
							<td>32</td>
							<td>Days Since Work Order</td>
							<td>
								<?php 
									$woDays = getDurationBetweenDates($dataVal['work_order_issued_date'], date('Y-m-d'));
									echo !empty($woDays['total_days'])?$woDays['total_days']:'';
								?>
							</td>
						</tr>
						<tr>
							<td>33</td>
							<td>Start Date</td>
							<td><?php  echo $dataVal['project_start_date']; ?></td>
						</tr>
						<tr>
							<td>34</td>
							<td>End Date</td>
							<td><?php  echo $dataVal['project_completion_date'];  ?></td>
						</tr>
						<tr>
							<td>35</td>
							<td>Days</td>
							<td>
								<?php 
									$Days = getDurationBetweenDates($dataVal['project_start_date'], $dataVal['project_completion_date']);
									echo !empty($Days['total_days'])?$Days['total_days']:'';
								?>
							</td>
						</tr>
						<tr>
							<td>36</td>
							<td>Physical progress</td>
							<td><?php  echo $dataVal['physical_progress'];  ?></td>
						</tr>
						<tr>
							<td>37</td>
							<td>Financial progress</td>
							<td><?php echo $dataVal['financial_progress']; ?></td>
						</tr>
						<tr>
							<td>38</td>
							<td>Timeline</td>
							<td>
								Start Date : <?php  echo $dataVal['project_start_date'];  ?><br>
								Completion Date : <?php  echo $dataVal['project_completion_date'];  ?>
							</td>
						</tr>
						<tr>
							<td>39</td>
							<td>Physical Progress Actual</td>
							<td><?php  echo $physical_progress;  ?></td>
						</tr>
						<tr>
							<td>40</td>
							<td>Physical Progress Expected</td>
							<td><?php  echo $physical_progress_expected;  ?></td>
						</tr>
						<tr>
							<td>41</td>
							<td>Remark</td>
							<td>
								<ul>
								<?php foreach($remark as $row){ ?>
									<li>
										<p><?=!empty($row->project_remark)?$row->project_remark:''?></p>
										<p><small><?=!empty($row->project_remark)?$row->created_date:''?></small></p>
									</li>
								<?php } ?>
								</ul>
							</td>
						</tr>
					</tbody>
            </table> 

            <div class="text-center endbox" style="text-align:center; margin-top:20px;display:flex; align-item:center;justify-content:center; vertical-align: middle;">
                <div style="vertical-align:middle;"><i style="margin-top:10px;vertical-align:middle;">* * * *</i></div>
            </div>
          </section>
         
            
          </div>
      </div>
     
   </body>
</html>