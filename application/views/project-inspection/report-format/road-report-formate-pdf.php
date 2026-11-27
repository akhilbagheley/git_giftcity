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
  <title>Inspection Report (Roads)</title>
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
  
    <h3>Format-1</h3>
   <h1>Simhasth 2028 - Random Inspections</h1>
  <h2>Category: Road</h2>
  
<div class="Part">Part-I</div>
  <!-- Part I -->
  <div class="section-title">(A) General Information of work</div>
<table>
  <tr><td>1. Date of Inspection</td><td></td></tr>
  <tr><td>2. Name of Project</td><td><?= $projectName;?></td></tr>
  <tr><td>3. Name and Post of Inspecting Officer</td><td><br><br><br><br></td></tr>
  <tr><td>4. Name of Officers present during the inspection</td><td><br><br><br><br></td></tr>
  <tr><td>5. Name and Address of Contractor</td><td></td></tr>
  <tr><td>6. Name and Post of Contractor’s persons present</td><td>1.<br>2.<br>3.<br>4.</td></tr>
  <tr><td>7. Location of Road (Tehsil/District)</td><td><?= $projectDistrictName;?></td></tr>
  <tr><td>8. Sanctioned Length</td><td></td></tr>
  <tr><td>9. Executed Length</td><td></td></tr>
  <tr><td>10. Work Order cost & Date </td><td></td></tr>
  <tr><td>11. Administrative Approval Amount and date</td><td><?= 'Date : '.$administrative_sanction_date .' <br>Amount : '.$administrative_sanction_amount;  ?></td></tr>
  <tr><td>12. Technical Sanction Amount and date</td><td><?= 'Date : '.$technical_sanction_date .' <br>Amount : '.$technical_sanction_amount;  ?></td></tr>


  <tr><td>13. Stipulated date of completion</td><td><?= $projectexpected_completion_date;?></td></tr>
  <tr><td>14. Expected date of completion</td><td><?= $projectCompletionDate;?></td></tr>
  <tr><td>15. Expenditure done till date</td><td><?= $FinancilaProgressDate;?></td></tr>
  <tr><td>16. Inspection Between Chainage</td><td><?= $FinancilaProgressDate;?></td></tr>

  <tr><td>17. Carriageway width</td><td></td></tr>
  <tr><td>18. Whether field lab established (Yes/No). Location:</td><td></td></tr>
</table>

<!-- New 4-column table -->
<table>
  <tr>
    <th>Name</th>
    <th>Post</th>
    <th>Mobile Number</th>
    <th>Aadhar Number</th>
  </tr>
 <tr><td>1. </td><td> </td><td></td><td></td><td></td></tr>
  <tr><td>2. </td><td> </td><td></td><td></td><td></td></tr>
  <tr><td>3. </td><td> </td><td></td><td></td><td></td></tr>
  <tr><td>4. </td><td> </td><td></td><td></td><td></td></tr>
  <tr><td>5. </td><td> </td><td></td><td></td><td></td></tr>
  <tr><td>6. </td><td> </td><td></td><td></td><td></td></tr>
  <tr><td>7. </td><td> </td><td></td><td></td><td></td></tr>
  <tr><td>8. </td><td> </td><td></td><td></td><td></td></tr>
  <tr><td>9. </td><td> </td><td></td><td></td><td></td></tr>
  <tr><td>10. </td><td> </td><td></td><td></td><td></td></tr>
  
</table>

<table>
    <tr><th colspan="2">Physical Progress</th><th>Total</th><th>Completed</th><th>Balance</th></tr>
    <tr><td>1.</td><td>Flexible Pavements </td><td></td><td></td><td></td></tr>
    <tr><td>A.</td><td>Bituminous surface course (BC) </td><td></td><td></td><td></td></tr>
    <tr><td>B.</td><td>Bituminous base (DBM) </td><td></td><td></td><td></td></tr>
    <tr><td>C.</td><td>WBM/WMM base course </td><td></td><td></td><td></td></tr>
    <tr><td>D.</td><td>Sub- base (CRM / GSB) </td><td></td><td></td><td></td></tr>
    <tr><td>E.</td><td>Earth work /sub grade </td><td></td><td></td><td></td></tr>

    <tr><td>2.</td><td>Rigid Pavements</td><td></td><td></td><td></td></tr>
    <tr><td>A.</td><td>PQC</td><td></td><td></td><td></td></tr>
    <tr><td>B.</td><td>Dry Lean concrete (DLC)</td><td></td><td></td><td></td></tr>
    <tr><td>C.</td><td>Sub- base (CRM / GSB)</td><td></td><td></td><td></td></tr>
    <tr><td>D.</td><td>Earth work /sub grade</td><td></td><td></td><td></td></tr>

    <tr><td>3.</td><td>Structure works</td><td></td><td></td><td></td></tr>
    <tr><td>A.</td><td>Minor Structures</td><td></td><td></td><td></td></tr>
    <tr><td>B.</td><td>Major Structure</td><td></td><td></td><td></td></tr>
    <tr><td>D.</td><td>CD Works</td><td></td><td></td><td></td></tr>

    <tr><td>4.</td><td>Protection Works</td><td></td><td></td><td></td></tr>
    <tr><td>5.</td><td>Signages, Road Marking etc.</td><td></td><td></td><td></td></tr>
    <tr><td>6.</td><td>Road side drain (if any)</td><td></td><td></td><td></td></tr>
   <tr><td>7.</td><td>Any other information</td><td></td><td></td><td></td></tr>

  </table>


  <!-- Part I (B) -->
  <div class="section-title">(B) Quality Arrangement</div>
  <table>
    <tr><th>S.No.</th><th>Description</th><th>Yes</th><th>No</th></tr>
    <tr><td>1</td><td>Whether field laboratory established</td><td></td><td></td></tr>
    <tr><td>2</td><td>Record of test report & lab register maintained</td><td></td><td></td></tr>
    <tr><td>3</td><td>Whether the test are being performed at specified interval and maintained records. </td><td></td><td></td></tr>
    <tr><td>4</td><td>Whether necessary equipments are available in the laboratory. </td><td></td><td></td></tr>
    <tr><td>5</td><td>Whether the equipments are calibrated </td><td></td><td></td></tr>
    <tr><td>6</td><td>Whether trained material engineer and supporting staff available in the laboratory.</td><td></td><td></td></tr>
    <tr><td>7</td><td>Whether the contractor has deployed necessary staff for supervision of work</td><td></td><td></td></tr>
    <tr><td>8</td><td>Whether the required Manpower and machinery available at siteat site </td><td></td><td></td></tr>
    <tr><td>9</td><td>Any other Suggestion / observation.</td><td></td><td></td></tr>
  </table>

  <!-- Part I (C) -->
  <div class="section-title">(C) Tests Performed at Site <br> (Please Provide Geotagged Photograph) </div>
  <table>
    <tr><th>No.</th><th>Name of Test</th><th>Chainage</th><th>Result</th><th>Pass/Fail</th></tr>
    <tr><td>1</td><td>Thickness of sub grade</td><td></td><td></td><td></td></tr>
    <tr><td>2</td><td>Thickness of sub base</td><td></td><td></td><td></td></tr>
    <tr><td>3</td><td>Thickness of WMM/WBM/base course</td><td></td><td></td><td></td></tr>
    <tr><td>4</td><td>Thickness of bituminous base</td><td></td><td></td><td></td></tr>
    <tr><td>5</td><td>Thickness of bituminous surface course</td><td></td><td></td><td></td></tr>
    <tr><td>6</td><td>Thickness of PQC</td><td></td><td></td><td></td></tr>
    <tr><td>7</td><td>Compaction of .... layer</td><td></td><td></td><td></td></tr>
    <tr><td>8</td><td>Gradation of .... (CRM/WMM/DBM/BC etc.)</td><td></td><td></td><td></td></tr>
    <tr><td>9</td><td>Bitumen content of .... (DBM/BC etc.)</td><td></td><td></td><td></td></tr>
    <tr><td>10</td><td>Aggregate test (name test)</td><td></td><td></td><td></td></tr>
    <tr><td>11</td><td>Other test performed</td><td></td><td></td><td></td></tr>
  </table>

  <div class="suggestions" >
    <h1 class="overall">Overall Observations and Suggestions: </h1>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    
    
    <div  class="sign"><p>Name & Designation of Inspecting Officer <br> Signature: <br> Date: .................</p></div>
  </div>
  
  

  <!-- Part II -->
   <div class="Part">Part-II</div>
  <div class="section-title">Checklist For Quality Assessment (General Observations) </div>
<h4>(Please refer drawings, design mixes, IRC Codes etc. for filling the response and any short comings
should be clearly written in the remark column and Geotagged Photograph must be provided)</h4>
  

  <table>
    <tr><th>No.</th><th>Description</th><th>Yes</th><th>No</th><th>Remark</th></tr>
    <tr><td>1</td><td>Approved materials (Steel, Cement, Bitumen etc.) used at site</td><td></td><td></td><td></td></tr>
    <tr><td>2</td><td>Carriageway width adequate as per approved drawing</td><td></td><td></td><td></td></tr>
    <tr><td>3</td><td>Shoulder width adequate</td><td></td><td></td><td></td></tr>
    <tr><td>4</td><td>Material of subgrade as per norms</td><td></td><td></td><td></td></tr>
    <tr><td>5</td><td>Thickness/material of subbase adequate</td><td></td><td></td><td></td></tr>
    <tr><td>6</td><td>Thickness/material of base course adequate</td><td></td><td></td><td></td></tr>
    <tr><td>7</td><td>Thickness/material of surface course adequate</td><td></td><td></td><td></td></tr>
    <tr><td>8</td><td>Surface evenness satisfactory</td><td></td><td></td><td></td></tr>
    <tr><td>9</td><td>Cross slope of road & shoulder as per norms</td><td></td><td></td><td></td></tr>
    <tr><td>10</td><td>Extra widening/super elevation provided at curves</td><td></td><td></td><td></td></tr>
    <tr><td>11</td><td>Side slopes as per norms</td><td></td><td></td><td></td></tr>
    <tr><td>12</td><td>Service ducts provided</td><td></td><td></td><td></td></tr>
    <tr><td>13</td><td>Thickness of Cement Concrete pavement (PQC) adequate</td><td></td><td></td><td></td></tr>
    <tr><td>14</td><td>Surface texture of PQC adequate</td><td></td><td></td><td></td></tr>
    <tr><td>15</td><td>Joints provided & filled with sealant in PQC</td><td></td><td></td><td></td></tr>
    <tr><td>16</td><td>Surface texture of PQC adequate</td><td></td><td></td><td></td></tr>
    <tr><td>17</td><td>Cushion on HPC adequate</td><td></td><td></td><td></td></tr>
    <tr><td>18</td><td>Quality of workmanship in HPC (pipe, head wall etc.) satisfactory</td><td></td><td></td><td></td></tr>
    <tr><td>19</td><td>Thickness of slab/box culverts adequate</td><td></td><td></td><td></td></tr>
    <tr><td>20</td><td>Material & workmanship in slab/box culvert satisfactory</td><td></td><td></td><td></td></tr>
    <tr><td>21</td><td>Protection works provided adequately</td><td></td><td></td><td></td></tr>
    <tr><td>22</td><td>Workmanship & quality of material in protection work adequate</td><td></td><td></td><td></td></tr>
    <tr><td>23</td><td>General quality of side drains satisfactory</td><td></td><td></td><td></td></tr>
    <tr><td>24</td><td>Quality of road furniture material as per norms</td><td></td><td></td><td></td></tr>
    <tr><td>25</td><td>Sign boards, road markings correctly provided</td><td></td><td></td><td></td></tr>
    <tr><td>26</td><td colspan="4" style="height: 400px; text-decoration: underline; font-weight: bold;">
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
    <tr><th>S.No.</th><th>Description of Test</th><th>Name of Laboratory & Location</th><th>Pass/Fail</th></tr>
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
    <tr><th>S.No.</th><th>Description of Work</th><th>Reconstruction</th><th>Rectification</th><th>Other Action</th></tr>
    <tr><td>1</td><td></td><td></td><td></td><td></td></tr>
    <tr><td>2</td><td></td><td></td><td></td><td></td></tr>
  </table>

  <p><span style="font-weight: bold; font-size: 15px;">Overall Remarks (Hindi/English): </span>....................................................................................<br><br>
  1. Recommendation for Action/Reward towards contractor - ........................................<br>
  2. Recommendation for Action/Reward towards officer in charge - ...............................</p>

  <div class="sign"><p>Name & Designation of Inspecting Officer<br> Signature: <br> Date: .................</p></div>

</body>
</html>
