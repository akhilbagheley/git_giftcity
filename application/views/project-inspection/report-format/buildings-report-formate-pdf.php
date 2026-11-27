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
  <title>Inspection Report (Building)</title>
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
  
    <h3>Format-2</h3>
  <h1>Simhasth 2028 - Random Inspections</h1>
  <h2>Category: Buildings</h2>
  
<div class="Part">Part-I</div>
  <!-- Part I -->
  <div class="section-title">(A) General Information of work</div>
<table>
  <tr><td>1.</td><td> Date of Inspection</td><td></td></tr>
  <tr><td>2.</td><td>Name and Post of Inspecting Officer</td><br><br><br><br></td></tr>
  <tr><td>3.</td><td>Name of Officers (from Site/Zone Office) present during the inspection</td><td><br><br><br><br></td></tr>
  <tr><td>4.</td><td> Name of Project</td><td><?= $projectName;?></td></tr>
  <tr><td>5.</td><td> Location (Tehsil/District)</td><td><?= $projectDistrictName;?></td></tr>
  <tr><td>6.</td><td> Name of Client Department</td><td></td></tr>
  <tr><td>7.</td><td>Administrative Approval Amount and date.</td><?= 'Date : '.$administrative_sanction_date .' <br>Amount : '.$administrative_sanction_amount;  ?><td></td></tr>
  <tr><td>8.</td><td>Technical Sanction Amount and date </td><td><?= 'Date : '.$technical_sanction_date .' <br>Amount : '.$technical_sanction_amount;  ?></td></tr>
  <tr><td>9.</td><td>Contract Amount and date of work order.</td><td></td></tr>
  <tr><td>10.</td><td>Stipulated date of completion ( as per Agreement)  </td><?= $projectexpected_completion_date;?><td></td></tr>
  <tr><td>11.</td><td>Expected date of completion</td><td><?= $projectCompletionDate;?></td></tr>
  <tr><td>12.</td><td>Expenditure till date</td><td><?= $FinancilaProgressDate;?></td></tr>
  <tr><td>13.</td><td>Current stage of work (Ongoing/Completed)</td><td>On-going</td></tr>
  <tr><td>14.</td><td>If Completed, Handing over Process initiated or Not</td><td></td></tr>
  <tr><td>15.</td><td>Name and Address of Contractor with contact Nos.</td><td></td></tr>
  <tr><td>16.</td><td> Name of Contractors representative with designation present during the inspection</td><td></td></tr>
  <tr><td>17.</td><td>Whether field lab established (Yes/No)</td><td></td></tr>
  <tr><td>18.</td><td>Whether Batching Plant installed at site. (Yes/No)</td><td></td></tr>
  <tr><td>19.</td><td>Capacity of Batching Plant installed as per agreement conditions. (Yes/No)</td><td></td></tr>
  <tr><td>20. </td><td>Site order book maintained at site. (Yes/No)</td><td></td></tr>
  <tr><td>21.</td><td> Daily work Register maintained at site. (Yes/No) </td><td></td></tr>
  <tr><td>22.</td><td> Name of SQC agency deployed </td><td></td></tr>
  <tr><td>23.</td><td> Whether staff deployed by SQC is as per agreement conditions. (Yes/No) </td><td></td></tr>
  <tr><td>24.</td><td> Whether CVs of SQC Engineers approved by CE/EE. (Yes/No)</td><td></td></tr>
  <tr><td>25.</td><td> Building plans and specifications approved by competent authorities. (Yes/No) </td><td></td></tr>
  <tr><td>26.</td><td> Structural drawings approved by competent authorities. (Yes/No) </td><td></td></tr>
  <tr><td>27.</td><td> STP/ETP installed as per approved specifications & drawings. (Yes/No) </td><td></td></tr>
  <tr><td>28.</td><td> Outer development as per approved drawings. (Yes/No) </td><td></td></tr>
  <tr><td>29.</td><td> Whether Approved Design Mix being used at sites for Construction. (Yes/No) </td><td></td></tr>
  
  <!-- New 4-column table -->
  
   
</table>

<h2 style="text-align: start; font-size: 20px;">Details of Key Personnel deployed at site by the contractor -</h2>


<table>
    <tr><th>Name of Post</th><th colspan="2">Minimum to be deployed As per Agreement</th><th colspan="2">Actual Deployment at Site</th><th>CVs Approved by CE/EE</th></tr>
    <tr><th></th><th>Nos.</th><th>Exp./ Qualifications</th><th>Nos.</th><th>Exp./ Qualifications</th><th></th></tr>
    <tr><td>Project Manager</td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Project Manager</td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Project Manager</td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Project Manager</td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Project Manager</td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Project Manager</td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Project Manager</td><td></td><td></td><td></td><td></td><td></td></tr>
  </table>

<table>
    <tr><th colspan="2">Physical Progress</th><th>In Progress</th><th>Completed</th><th>To be started</th></tr>
    <tr><td>1.</td><td>Total No. of Blocks with No. of Floors (as per scope of work) <br>1. <br>2. <br>3. <br>4. <br></td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Progress of Block - 1</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Progress of Block - 2</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Progress of Block - 3</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Progress of Block - 4</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Internal Roads</td><td></td><td></td><td></td></tr>
    <tr><td>2.</td><td>Boundary Wall</td><td></td><td></td><td></td></tr>
    <tr><td>3.</td><td>Landscaping Work</td><td></td><td></td><td></td></tr>
    <tr><td>4.</td><td>Ground Level Storage Reservoirs</td><td></td><td></td><td></td></tr>
    <tr><td>5.</td><td>Overhead Storage Reservoir</td><td></td><td></td><td></td></tr>
    <tr><td>6.</td><td>Sub-Station</td><td></td><td></td><td></td></tr>
    <tr><td>7.</td><td>Common Washrooms</td><td></td><td></td><td></td></tr>
    <tr><td>8.</td><td>Fire fighting arrangements</td><td></td><td></td><td></td></tr>
    <tr><td>9.</td><td>Water Proofing at Roof level</td><td></td><td></td><td></td></tr>
    <tr><td>10.</td><td>Solar system Arrangements</td><td></td><td></td><td></td></tr>
    <tr><td>11.</td><td>Any other information</td><td></td><td></td><td></td></tr>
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
    <tr><td>7</td><td>Whether the contractor has deployed necessary staff for supervision of work</td><td></td><td></td></tr>
    <tr><td>8</td><td>Whether the required plant and machinery available at site (Provide the list of plant and machinery available at site in section-G)
</td><td></td><td></td></tr>
    <tr><td>9</td><td>Any other observation</td><td></td><td></td></tr>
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
    <tr><td>2</td><td style="font-weight: bold;">RCC Frame:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Whether Alignment and plumbness of columns and beams is maintained</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Reinforcement details (size, spacing, cover) verified.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Concrete quality and curing checked</td><td></td><td></td><td></td></tr>
    <tr><td>3</td><td style="font-weight: bold;">Walls:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Material of walls (brick, block, etc.) as per specifications.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Wall thickness and alignment checked.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Mortar quality and jointing verified.</td><td></td><td></td><td></td></tr>
    <tr><td>4</td><td style="font-weight: bold;">Floors:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Floor level and finish checked.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Reinforcement details (for RCC slabs) verified </td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Screed and flooring material inspected.</td><td></td><td></td><td></td></tr>
    <tr><td>5</td><td style="font-weight: bold;">Roof:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Type of roof (e.g., flat, sloped) as per drawings.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Waterproofing and insulation checked.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Drainage system verified.</td><td></td><td></td><td></td></tr>
    <tr><td>6</td><td style="font-weight: bold;">Plastering:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Plaster thickness and finish checked.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Cracks and unevenness inspected</td><td></td><td></td><td></td></tr>
    <tr><td>7</td><td style="font-weight: bold;">Painting:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Type of Paint verified as per approved </td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Finish and colour checked</td><td></td><td></td><td></td></tr>
    <tr><td>8</td><td style="font-weight: bold;">Tiles/Flooring:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Alignment and level of tiles/flooring checked</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Grounting and joints checked</td><td></td><td></td><td></td></tr>
    <tr><td>9</td><td style="font-weight: bold;">Joinery:</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Doors, Windows and Fittings verified</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Quality of materials and workmanship checked</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>Whether the general quality of side drains, their slope as per drawings.</td><td></td><td></td><td></td></tr>
    <tr><td></td><td>All Electrical, Plumbing, HVAC and Fire safety provisions are as per approved drawings</td><td></td><td></td><td></td></tr>
    <tr><td>10</td><td colspan="4" style="height: 400px; text-decoration: underline; font-weight: bold;">
    Other observations:
  </td></tr>

  </table>

    <div class="sign"><p>Name & Designation of Inspecting Officer<br> Signature: <br> Date: .................</p></div>
  

  <!-- Part III -->
   <div class="Part">Part-III</div>
  <div class="section-title" style="margin: 0;">Recommendations on the basis of sample testing results in central laboratory/other laboratory
</div>
<h5 >(Test Reports are to be enclosed) </h5>

  <table>
    <tr><th>S.No.</th><th>Description of Test</th><th>Name of Laboratory & Location</th><th>Whether Pass or Fail</th></tr>
    <tr><td>1</td><td></td><td></td><td></td></tr>
    <tr><td>2</td><td></td><td></td><td></td></tr>
    <tr><td>3</td><td></td><td></td><td></td></tr>
  </table>

  <p><span style="font-weight: bold; font-size: 15px;"> Comments on Test Results (Hindi/English):</span><br><br>
  ..........................................................................................................................<br>
  ..........................................................................................................................<br>
  .........................................................................................................................</p>

<div class="section-title">Action, if any, to be taken on the basis of Test Report (In case of unsatisfactory test results,
please tick the appropriate action (In Hindi or English) reconstruction/rectification in the
following table)</div>
  <table>
    <tr><th>S.No.</th><th>Description of Work</th><th>Reconstruction</th><th>Rectification</th><th>Any other action, please specify</th></tr>
    <tr><td>1</td><td></td><td></td><td></td><td></td></tr>
    <tr><td>2</td><td></td><td></td><td></td><td></td></tr>
  </table>

  <p><span style="font-weight: bold; font-size: 15px;">Overall Remarks (Hindi/English): </span>....................................................................................<br><br>
  1. Recommendation for Action/Reward towards contractor - ........................................<br><br>
  2. Recommendation for Action/Reward towards officer in charge - ...............................</p>

  <div class="sign"><p>Name & Designation of Inspecting Officer<br> Signature: <br> Date: .................</p></div>

</body>
</html>
