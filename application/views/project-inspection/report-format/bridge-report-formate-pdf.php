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
  <title>Inspection Report (Bridge)</title>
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
  
    <h3>Format-3</h3>
  <h1>Simhasth 2028 - Random Inspections</h1>
  <h2>Category: Bridge</h2>
  
<div class="Part">Part-I</div>
  <!-- Part I -->
  <div class="section-title">(A) General Information of work</div>
<table>
  <tr><td>1. Date of Inspection</td><td></td></tr>
  <tr><td>2. Name and Post of Inspecting Officer</td><td><br><br><br><br></td></tr>
  <tr><td>3. Name of Officers present during the inspection</td><br><br><br><br></td></tr>
  <tr><td>4. Name and Address of Contractor</td><td></td></tr>
  <tr><td>5. Name and Post of Contractor’s persons present</td><td>1. <br>2.<br>3.<br>4.</td></tr>
  <tr><td>6. Name of Bridge</td><td><?= $projectName;?></td></tr>
  <tr><td>7. Type of Bridge (High Level, High Level submersible & submersible)</td><td></td></tr>
  <tr><td>8. Location of Bridge (Tehsil/District) </td><td><?= $projectDistrictName;?></td></tr>
  <tr><td>9. Sanctioned Length & Span Arrangement</td><td></td></tr>
  <tr><td>10. Administrative Approval Amount and date. </td><td><?= 'Date : '.$administrative_sanction_date .' <br>Amount : '.$administrative_sanction_amount;  ?></td></tr>
  <tr><td>11. Technical Sanction Amount and date</td><td><?= 'Date : '.$technical_sanction_date .' <br>Amount : '.$technical_sanction_amount;  ?></td></tr>
  <tr><td>12. Contract Amount and date of work order</td><td></td></tr>

 <tr><td>13. Stipulated date of completion</td><td><?= $projectexpected_completion_date;?></td></tr>
  <tr><td>14. Expected date of completion</td><td><?= $projectCompletionDate;?></td></tr>
  <tr><td>15. Expenditure done till date</td><td><?= $FinancilaProgressDate;?></td></tr>

  <tr><td>16. Current stage of work (Ongoing/Completed)</td><td></td></tr>
  <tr><td>17. Type of work (New connectivity/Upgradation)</td><td></td></tr>
  <tr><td>18. HFL, Formation Level & Bed Level </td><td></td></tr>
  <tr><td>19. Type of Foundation</td><td></td></tr>
  <tr><td>20. Type of Bearing Type of expansion joint</td><td></td></tr>
  <tr><td>21. Whether field lab established (Yes/No) </td><td></td></tr>

  </table>
  <!-- New 4-column table -->
   <p style="font-weight: bold;"  class="section-title">22.  Details of Key Personnel deployed at site by the contractor -</p>
  <table style="margin-top: -20px;">
  <tr>
    <th>Name</th>
    <th>Post</th>
    <th>Qualification</th>
    <th>Mobile Number</th>
    <th>Aadhar Number</th>
    
  </tr>
  <tr><td></td><td></td><td></td><td></td><td></td></tr>
  <tr><td></td><td></td><td></td><td></td><td></td></tr>
  <tr><td></td><td></td><td></td><td></td><td></td></tr>
  <tr><td></td><td></td><td></td><td></td><td></td></tr>
  <tr><td></td><td></td><td></td><td></td><td></td></tr>
 
  
</table>




<table>
    <tr><th colspan="2">Physical Progress</th><th>Total</th><th>Completed</th><th>Balance</th></tr>
    <tr><td>1.</td><td>Preparatory Works</td><td></td><td></td><td></td></tr>
    <tr><td>2.</td><td>Foundation Work</td><td></td><td></td><td></td></tr>
    <tr><td>3.</td><td>Substructure Work</td><td></td><td></td><td></td></tr>
    <tr><td>4.</td><td>Superstructure Work</td><td></td><td></td><td></td></tr>
    <tr><td>5.</td><td>Protection work</td><td></td><td></td><td></td></tr>
    <tr><td>6.</td><td>Approaches
    <br>(1) A-1 side length
    <br>(2) A-2 side length
    </td><td></td><td></td><td></td></tr>
    <tr><td>7.</td><td>Mandatory boards/ Signage etc.</td><td></td><td></td><td></td></tr>
    <tr><td>8.</td><td>Road side drain (if any)</td><td></td><td></td><td></td></tr>
    <tr><td>9.</td><td>Any other information</td><td></td><td></td><td></td></tr>
    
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
    <tr><th>No.</th><th>Name of Test</th><th>Result</th><th>Pass/Fail</th></tr>
    <tr><td>1</td><td></td><td></td><td></td></tr>
    <tr><td>2</td><td></td><td></td><td></td></tr>
    <tr><td>3</td><td></td><td></td><td></td></tr>
    <tr><td>4</td><td></td><td></td><td></td></tr>
    <tr><td>5</td><td></td><td></td><td></td></tr>
    <tr><td>6</td><td></td><td></td><td></td></tr>
    <tr><td>7</td><td>Specify below other test performed at site:</td><td></td><td></td></tr>
    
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
    <tr><td>2</td><td>Whether the finishing / compaction of concrete as adequate</td><td></td><td></td><td></td></tr>
    <tr><td>3</td><td>Whether expansion joints are adequate</td><td></td><td></td><td></td></tr>
    <tr><td>4</td><td>Whether the condition of bearings as satisfactory (bearing should not be bulging/ tilted or damaged, bearing should be clean)</td><td></td><td></td><td></td></tr>
    <tr><td>5</td><td>Whether condition of railing as satisfactory</td><td></td><td></td><td></td></tr>
    <tr><td>6</td><td>Whether condition of approaches is satisfactory</td><td></td><td></td><td></td></tr>
    <tr><td>7</td><td>Whether the bridge furniture and marking are in good condition</td><td></td><td></td><td></td></tr>
    <tr><td>8</td><td>Whether adequate warning signs specially hazard boards have been provided at the face of parapet walls</td><td></td><td></td><td></td></tr>
    <tr><td>9</td><td>Cross slope of road & shoulder as per norms</td><td></td><td></td><td></td></tr>
    <tr><td>10</td><td>Is the condition of sub-structure/ superstructure is satisfactory (Mention if any repair work is required)</td><td></td><td></td><td></td></tr>
    <tr><td>11</td><td>Whether the protection works require any repair</td><td></td><td></td><td></td></tr>
    <tr><td>12</td><td>Whether the condition of Wearing coat is satisfactory</td><td></td><td></td><td></td></tr>
    <tr><td>13</td><td>Whether the condition of drainage spouts is good/ are they cleaned</td><td></td><td></td><td></td></tr>
    <tr><td>14</td><td>Whether the water way is clear</td><td></td><td></td><td></td></tr>
    <tr><td>15</td><td>In the case of submersible bridge whether the warning signs for prohibition of crossing during floods (lko/kku] ¼yky ls½] iqy ij ikuh gksus dh n'kk esa iqy ikj u djsa), are provided</td><td></td><td></td><td></td></tr>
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
