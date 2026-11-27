<!DOCTYPE html>
<html lang="utf-8">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujjain Simhastha 2028 - Project Monitoring Information System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-title {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .report-info {
            font-style: italic;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            /* background-color: #f2f2f2; */
            /* background-color: ##d9d9d9; */
            background-color: yellow;
        }
        .section-header {
            font-weight: bold;
            /* background-color: #e6e6e6; */
            background-color: yellow;
        }
        .sub-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        .sub-table th, .sub-table td {
            border: 1px solid #ccc;
            padding: 5px;
        }
        .divider {
            border-top: 1px solid #000;
            margin: 10px 0;
        }
    </style>
</head>
<style>
    body {
        font-family: 'noto';
    }
</style>
<body>
    <div class="header">
		<table width="100%" style="border: none;">
			<tr>
				<!-- Left Logo -->
				<td style="width: 15%; text-align: left; vertical-align: middle; border: none;">
					<img src="<?= FCPATH . 'new_assets/images/mp-logo.png'; ?>"  alt="Logo" style="height: 80px;">
				</td>

				<!-- Center Text -->
				<td style="text-align: center; vertical-align: middle; border: none;">
					<h2>Government of Madhya Pradesh</h2>
					<h3>Ujjain Simhastha 2028</h3>
					<h4>Project Monitoring Information System</h4>
				</td>

				<!-- Right Empty Space (optional, for balance) -->
				<td style="width: 15%; border: none;"></td>
			</tr>
		</table>
	</div>

    <table width="100%" style="font-size:13px; border: none; text-align: center; vertical-align: middle;">
        <tr>
            <th style="border: none; text-align: center; vertical-align: middle;">Demand Generation Report</th>
        </tr>
	</table>
	
	<?php if(!empty($projectData->project_titles)){ ?>
	<table width="100%" style="font-size:12px; border: none; text-align: center; vertical-align: middle;">
        <tr>
            <td style="width: 30%; text-align: left; vertical-align: middle; border: none;">
					Project Name : 
			</td>
			<td style="text-align: left; vertical-align: middle; border: none;">
				<?= $projectData->project_titles;?>
			</td>
        </tr>
	</table>
	<?php } ?>
	<table style="font-size:12px;">
		<tr>
            <th colspan="3" style="text-align: center; vertical-align: middle; background-color: ##d9d9d9;">Raised Demand</th>
        </tr>
        <tr>
            <th width="8%">No.</th>
            <th width="25%">Field</th>
            <th width="67%">Details</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Demand Id</td>
            <td><?= $projectData->demand_id;?></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Department</td>
            <td><?= $projectData->department_name;?></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Agency</td>
            <td><?= $projectData->agency_name;?></td>
        </tr>
        <tr>
            <td>4</td>
            <td>No. of Projects</td>
            <td><?= count(explode(",",$projectData->project_id));?></td>
        </tr>
        <tr>
            <td>5</td>
            <td>Financial Year </td>
            <td><?= $projectData->financial_year;?></td>
        </tr>
        
        <tr>
            <td>6</td>
            <td>Demand Amount (INR)</td>
            <td><?= $projectData->demand_amount;?></td>
        </tr>
        
      
        <tr>
            <td>7</td>
            <td>Demand Date</td>
            <td><?= $projectData->letter_date;?></td>
        </tr>
        <tr>
            <td>8</td>
            <td>Demand Letter Ref. No.</td>
            <td><?= $projectData->demand_letter_no;?></td>
        </tr>
        <tr>
            <td>9</td>
            <td>Remarks</td>
            <td><?= $projectData->demand_remarks ?? '-';?></td>
        </tr>
        <tr>
            <td>10</td>
            <td>Creation Date</td>
            <td><?= $projectData->created_at ?? 'NA' ;?> </td>
        </tr>
		 <tr>
            <td>11</td>
            <td>Raised By</td>
            <td><?= $projectData->user_full_name;?> <?= $projectData->user_name;?></td>
        </tr>
       
		
		<tr>
            <th colspan="3" style="text-align: center; vertical-align: middle; background-color: ##d9d9d9;">Processed Demand</th>
        </tr>
        <tr>
            <th width="8%">No.</th>
            <th width="25%">Field</th>
            <th width="67%">Details</th>
        </tr>
        
		<tr>
            <td>12</td>
            <td>Addressed To</td>
            <td><?=$projectData->letter_addressed_to;?></td>
        </tr>
        
        <tr>
            <td>13</td>
            <td>Requesting From</td>
            <td><?= $projectData->requestFrom;?></td>
        </tr>
        <tr>
            <td>14</td>
            <td>Letter Ref No.</td>
            <td><?= $projectData->processing_letter_ref_no;?></td>
        </tr>
        
        <tr>
            <td>15</td>
            <td>Financial Year</td>
            <td><?= $projectData->financial_year;?></td>
        </tr>
        
        <tr>
            <td>16</td>
            <td>Processed Amount (INR)</td>
            <td><?= $projectData->processed_amt;?></td>
        </tr>
       
         <tr>
            <td>17</td>
            <td>Processed Remarks</td>
            <td><?= $projectData->processed_remarks;?></td>
        </tr>
        
        <tr>
            <td>18</td>
            <td>Processed By</td>
            <td><?=!empty($projectData->process_by_name)?$projectData->process_by_name:''?> <?=!empty($projectData->process_by_last_name)?$projectData->process_by_last_name:''?></td>
        </tr>

        
        <tr>
            <td>19</td>
            <td>Processing Date</td>
            <td>
			<?=!empty($projectData->processed_at)?date("d M Y H:i:s", strtotime($projectData->processed_at)):''?>
            </td>
        </tr>
       
        <tr>
            <td>20</td>
            <td>Status</td>
            <td>
			<?php if($projectData->status==1){ ?>	
			Demand Raised
			<?php }else if($projectData->status==2){ ?>
			Processed
			<?php } ?>
            </td>
        </tr>
        
        
    </table>
</body>
</html>