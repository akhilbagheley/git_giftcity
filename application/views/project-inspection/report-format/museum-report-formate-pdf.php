<?php 
// ======================= USER INFO =============================
 $allottedUserName = $inspectionData->officer_name;
 $allottedUserContact =  $inspectionData->officer_contact;
 $allottedUserdesignation =  $inspectionData->officer_designation;

// =======================Project INFO =============================

  $projectName = $inspectionData->project_title;
  $projectDistrictName = $inspectionData->district_names;

  $projectDepartMentName = getAgencyNameById($inspectionData->project_department_id);
  $projectExcutingAgencyName = getAgencyNameById($inspectionData->executing_agency_id);


  
  $administrative_sanction_date = $inspectionData->administrative_sanction_date;
  $administrative_sanction_amount = $inspectionData->administrative_sanction_amount;

  $technical_sanction_date = $inspectionData->technical_sanction_date;
  $technical_sanction_amount = $inspectionData->technical_sanction_amount;

  $projectAgreementDate = $inspectionData->agreement_date;
  $projectAgreementAmount = $inspectionData->agreement_amount;



  $projectStartDate = $minStartDate; // Calculate From Tast 
  $projectCompletionDate = $maxEndDate; // Calculate From Tast 


  $projectexpected_completion_date = $inspectionData->expected_completion_date;

  $FinancilaProgressDate = $getProgressDetails[0]->expectedEndDateValue;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Inspection Report (Museum Renovation)</title>
  <style>
    body {
      font-family: "Times New Roman", serif;
      font-size: 14px;
      line-height: 1.4;
      margin: 40px;
      color: #000;
    }
    h1, h2, h3 {
      text-align: center;
      margin: 5px 0;
    }
    h1, h2 {
      font-size: 25px;
      text-decoration: underline;
    }

    h5{
    text-align: center;
    font-size: 20px;
    margin: 0;
    }

    h3{
        font-size: 25px;
        margin-bottom: 10px;
    }

    h4{
        
        text-align: start;
        font-weight: bold;
        font-size: 15px;
    }

    .Part{
        font-size: 20px;
        font-weight: bold;
        text-align: end;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    table, th, td {
      border: 1px solid #000;
    }
    th, td {
      padding: 5px 8px;
      vertical-align: top;
    }
    .section-title {
    text-align:center;
    font-weight: bold;
    font-size: 20px;
      padding: 6px;
      margin-bottom: 10px;
      /* margin: 15px 0 5px 0; */
    }

    .suggestions{
        border: 1.5px solid black ;
    height: 300px;             
    display: flex;
    flex-direction: column;     
    justify-content: space-between;
    padding: 10px;
    margin-bottom: 10px;
    }
.overall{
    font-size: 20px;
    text-decoration: underline;
    font-weight: bold;
    text-align: start;
}

.suggestions > div{
  
    align-self: flex-end;
    text-align: right;
    height: 100px;
    padding: 10px;
    line-height: 30px;
}

.suggestions > div > p{
    font-weight: bold;
}

.sign{
    display: flex;
    justify-content: end;
    height: 100px;
    padding: 10px;
    line-height: 30px;
    margin-bottom: 20px;
}

.sign > p{
    font-weight: bold;
}
    .signature td {
      border: none !important;
    }
    .confidential {
      text-align: right;
      font-style: italic;
      font-size: 12px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

  <div class="confidential">CONFIDENTIAL</div>
  
    <h3 style="text-decoration:underline ;">Format-6</h3>
  <h1>Simhasth 2028 - Random Inspections</h1>
  <h2>Category: Museum Renovation</h2>
  
<div class="Part">Part-I</div>
  <!-- Part I -->
  <div class="section-title">(A) General Information of work</div>
<table>
  <tr><td>1.</td><td>Date of Inspection</td><td></td></tr>
  <tr><td>2.</td><td>Name and Post of Inspecting Officer</td><td><br><br><br><br></td></tr>
  <tr><td>3.</td><td>Name of Officers (from Site/Zone Office) present during the inspection</td><td><br><br><br><br></td></tr>
  <tr><td>4.</td><td>Name of Project</td><td><?= $projectName;?></td></tr>
  <tr><td>5.</td><td>Location (Tehsil/District)</td><td><?= $projectDistrictName;?></td></tr>
  <tr><td>6.</td><td>Name of Client Department</td><td></td></tr>
  <tr><td>7.</td><td>Administrative Approval Amount and Date</td><td><?= 'Date: '.$administrative_sanction_date.' <br>Amount: '.$administrative_sanction_amount; ?></td></tr>
  <tr><td>8.</td><td>Technical Sanction Amount and Date</td><td><?= 'Date: '.$technical_sanction_date.' <br>Amount: '.$technical_sanction_amount; ?></td></tr>
  <tr><td>9.</td><td>Contract Amount and Date of Work Order</td><td></td></tr>
  <tr><td>10.</td><td>Stipulated Date of Completion</td><td><?= $projectexpected_completion_date;?></td></tr>
  <tr><td>11.</td><td>Expected Date of Completion</td><td><?= $projectCompletionDate;?></td></tr>
  <tr><td>12.</td><td>Expenditure Done Till Date</td><td><?= $FinancilaProgressDate;?></td></tr>
  <tr><td>13.</td><td>Current Stage of Work (Ongoing/Completed)</td><td></td></tr>
  <tr><td>14.</td><td>If Completed, Handing Over Process Initiated or Not</td><td></td></tr>
  <tr><td>15.</td><td>Name and Address of Contractor with Contact Nos.</td><td></td></tr>
  <tr><td>16.</td><td>Name of Contractor’s Representative with Designation Present During Inspection</td><td></td></tr>
  <tr><td>17.</td><td>Whether Field Lab Established (Yes/No)</td><td></td></tr>
  <tr><td>18.</td><td>Site Order Book Maintained at Site (Yes/No)</td><td></td></tr>
  <tr><td>19.</td><td>Daily Work Register Maintained at Site (Yes/No)</td><td></td></tr>
  <tr><td>20.</td><td>Name of SQC Agency Deployed</td><td></td></tr>
  <tr><td>21.</td><td>Whether Staff Deployed by SQC is as per Agreement Conditions (Yes/No)</td><td></td></tr>
  <tr><td>22.</td><td>Whether CVs of SQC Engineers Approved by CE/EE (Yes/No)</td><td></td></tr>
  <tr><td>23.</td><td>Building Plans and Specifications Approved by Competent Authorities (Yes/No)</td><td></td></tr>
  <tr><td>24.</td><td>Structural Drawings Approved by Competent Authorities (Yes/No)</td><td></td></tr>
  <tr><td>25.</td><td>Outer Development as per Approved Drawings (Yes/No)</td><td></td></tr>
  <tr><td>26.</td><td>Whether Approved Design Mix Being Used at Sites for Construction (Yes/No)</td><td></td></tr>
</table>

<h2 style="text-align: start; font-size: 20px;">Details of Key Personnel deployed at site by the contractor -</h2>


<table>
    <tr><th>Name of Post</th><th>Minimum to be deployed As per Agreement</th></tr>
    <tr><th></th><th>Nos.</th></tr>
    <tr><td>Project Manager</td><td></td></tr>
    <tr><td>Project Manager</td><td></td></tr>
    <tr><td>Project Manager</td><td></td></tr>
    <tr><td>Project Manager</td><td></td></tr>
    <tr><td>Project Manager</td><td></td></tr>
    <tr><td>Project Manager</td><td></td></tr>
    
  </table>
<h2 style="text-align: start; font-size: 20px;">Details of Physical Progress - </h2>
<h2 style="text-align: start; font-size: 20px;">1. Scindia Oriental Research Institute</h2>
<table>
    <tr><th colspan="2">Physical Progress</th><th>In Progress</th><th>Completed</th><th>To be started</th></tr>
    <tr><td>1.</td><td>Brick Work</td><td></td><td></td><td></td></tr>
    <tr><td>2.</td><td>Inner Side Plaster</td><td></td><td></td><td></td></tr>
    <tr><td>3.</td><td>Outer Side Dismantle </td><td></td><td></td><td></td></tr>
    <tr><td>4.</td><td>Paraphet Brick Work</td><td></td><td></td><td></td></tr>
    <tr><td>5.</td><td>Outer Side Plaster</td><td></td><td></td><td></td></tr>
    <tr><td>6.</td><td>Fasade Front</td><td></td><td></td><td></td></tr>
    <tr><td>7.</td><td>DOOR Window and Granite</td><td></td><td></td><td></td></tr>
    <tr><td>8.</td><td>Electrical Work </td><td></td><td></td><td></td></tr>
    <tr><td>9.</td><td>Toilet Fixures & Plumbing</td><td></td><td></td><td></td></tr>
    <tr><td>10.</td><td>coba waterproofing</td><td></td><td></td><td></td></tr>
    <tr><td>11.</td><td>MS Stair</td><td></td><td></td><td></td></tr>
    <tr><td>12.</td><td>Stair Mumty</td><td></td><td></td><td></td></tr>
    <tr><td>13.</td><td>Flooring Work</td><td></td><td></td><td></td></tr>
    <tr><td>14.</td><td>Putty/ Paint</td><td></td><td></td><td></td></tr>
    <tr style="height: 100px;"><td>15.</td><td>Remarks</td><td></td><td></td><td></td></tr>
  </table>

  <h2 style="text-align: start; font-size: 20px;">2. Vikaram Kirti Building</h2>
<table>
    <tr><th colspan="2">Physical Progress</th><th>In Progress</th><th>Completed</th><th>To be started</th></tr>
    <tr><td>1.</td><td>Interior Plaster</td><td></td><td></td><td></td></tr>
    <tr><td>2.</td><td>Flooring</td><td></td><td></td><td></td></tr>
    <tr><td>3.</td><td>Exterior Paint</td><td></td><td></td><td></td></tr>
    <tr><td>4.</td><td>Interior Paint/Putty</td><td></td><td></td><td></td></tr>
    <tr><td>5.</td><td>Artifacts</td><td></td><td></td><td></td></tr>
    <tr><td>6.</td><td>Lift</td><td></td><td></td><td></td></tr>
    <tr><td>7.</td><td>HVAC</td><td></td><td></td><td></td></tr>
    <tr><td>8.</td><td>Firefighting </td><td></td><td></td><td></td></tr>
    <tr><td>9.</td><td>Door/Window</td><td></td><td></td><td></td></tr>
    <tr><td>10.</td><td>Plumbing/Toilet Work</td><td></td><td></td><td></td></tr>
    <tr><td>11.</td><td>Stair Fabrication</td><td></td><td></td><td></td></tr>
    <tr><td>12.</td><td>Coba</td><td></td><td></td><td></td></tr>
    <tr><td>13.</td><td>Storm Water Pipe</td><td></td><td></td><td></td></tr>
    <tr><td>14.</td><td>Exterior Work/GFRC</td><td></td><td></td><td></td></tr>
    <tr><td>15.</td><td>Paraphet & its GFRC</td><td></td><td></td><td></td></tr>
    <tr><td>16.</td><td>Padestral & its Lighting</td><td></td><td></td><td></td></tr>
    <tr><td>17.</td><td>Porch and chajja</td><td></td><td></td><td></td></tr>
    <tr><td>18.</td><td>Shifting of Almirah</td><td></td><td></td><td></td></tr>
    <tr><td>19.</td><td>Electrical Work</td><td></td><td></td><td></td></tr>
    <tr style="height: 100px;"><td>20.</td><td>Remarks</td><td></td><td></td><td></td></tr>
  </table>

  <!-- Part I (B) -->
  <div class="section-title">(B) Quality Arrangement</div>
  <table>
    <tr><th>S.No.</th><th>Description</th><th>Yes</th><th>No</th></tr>
    <tr><td>1</td><td>Whether field laboratory established</td><td></td><td></td></tr>
    <tr><td>2</td><td>Whether the record of test report and lab register is being maintained in the laboratory properly</td><td></td><td></td></tr>
    <tr><td>3</td><td>Whether the test are being performed at specified interval</td><td></td><td></td></tr>
    <tr><td>4</td><td>Whether necessary equipments are available in the laboratory (please attached the list of equipment in section-F)</td><td></td><td></td></tr>
    <tr><td>5</td><td>Whether the equipments are calibrated</td><td></td><td></td></tr>
    <tr><td>6</td><td>Whether trained material engineer and supporting staf available in the laboratory.</td><td></td><td></td></tr>
    <tr><td>7</td><td>Whether the required plant and machinery available at site (Provide the list of plant and machinery available at site in section-G)
</td><td></td><td></td></tr>
    <tr style="height: 200px;"><td>8</td><td>Any other observation</td><td></td><td></td></tr>
  </table>

  <!-- Part I (C) -->
  <div class="section-title">(C) Tests Performed at Site <br> (Please Provide Geotagged Photograph) </div>
  <table>
    <tr><th>No.</th><th>Name of Test</th><th>Result</th><th>Whether Pass/Fail</th></tr>
    <tr><td>1</td><td>Slump Test of Concrete</td><td></td><td></td></tr>
    <tr><td>2</td><td>Gradation test of Coarse Aggregates</td><td></td><td></td></tr>
    <tr><td>3</td><td>Moisture content determination of sand</td><td></td><td></td></tr>
    <tr><td>4</td><td>Sieve Analysis (Particle size distribution) of Sand</td><td></td><td></td></tr>
    <tr><td>5</td><td>Compressive Strength test of Concrete cubes (Grade M-.........)</td><td></td><td></td></tr>
    <tr><td>6</td><td>Fineness test on Cement</td><td></td><td></td></tr>
    <tr><td>7</td><td>Initial setting time test of Cement</td><td></td><td></td></tr>
    <tr style="height: 100px;"><td>8</td><td>Any Other Tests.</td><td></td><td></td></tr>

    
  </table>

  <div class="suggestions" >
    <h1 class="overall">Overall Observations and Suggestions: </h1>
    <p></p>
    <div><p>Name & Designation of Inspecting Officer <br> Signature: <br> Date: .................</p></div>
  </div>
  
  

  <!-- Part II -->
   <div class="Part">Part-II</div>
  <div class="section-title">Checklist For Quality Assessment (General Observations) </div>
<h4>(Please refer drawings, design mixes, IRC Codes etc. for filling the response and any short comings
should be clearly written in the remark column and Geotagged Photograph must be provided)</h4>
  

  <table>
    <tr><th>No.</th><th>Description</th><th>Yes</th><th>No</th><th>Remark</th></tr>
    <tr><td>1</td><td>Whether the approved materials (Steel, Cement, Bitumen etc.) are being used at site</td><td></td><td></td><td></td></tr>
    <tr><td>2</td><td style="font-weight: bold;">Walls:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Material of walls (brick, block, etc.) as per specifications.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Wall thickness and alignment checked.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Mortar quality and jointing verified.</td><td></td><td></td><td></td></tr>
    <tr><td>3</td><td style="font-weight: bold;">Floors:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Floor level and finish checked.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Reinforcement details (for RCC slabs) verified </td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Screed and flooring material inspected.</td><td></td><td></td><td></td></tr>
    <tr><td>4</td><td style="font-weight: bold;">Roof:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Type of roof (e.g., flat, sloped) as per drawings.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Waterproofing and insulation checked.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Drainage system verified.</td><td></td><td></td><td></td></tr>
    <tr><td>5</td><td style="font-weight: bold;">Plastering:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Plaster thickness and finish checked.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Cracks and unevenness inspected</td><td></td><td></td><td></td></tr>
    <tr><td>6</td><td style="font-weight: bold;">Painting:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Type of Paint verified as per approved </td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Finish and colour checked</td><td></td><td></td><td></td></tr>
    <tr><td>7</td><td style="font-weight: bold;">Tiles/Flooring:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Alignment and level of tiles/flooring checked</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Grounting and joints checked</td><td></td><td></td><td></td></tr>
    <tr><td>8</td><td style="font-weight: bold;">Joinery:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Doors, Windows and Fittings verified</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Quality of materials and workmanship checked</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Whether the general quality of side drains, their slope as per drawings.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>All Electrical, Plumbing, HVAC and Fire safety provisions are as per approved drawings</td><td></td><td></td><td></td></tr>
    <tr><td>9</td><td colspan="4" style="height: 500px; text-decoration: underline; font-weight: bold;">
    Other observations:
  </td></tr>

  </table>

    <div class="sign"><p>Name & Designation of Inspecting Officer<br> Signature: <br> Date: .................</p></div>
  

</body>
</html>
