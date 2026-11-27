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
  <title>Inspection Report (Dams)</title>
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
  
    <h2>Format-5</h2>
  <h1>Simhasth 2028 - Random Inspections</h1>
  <h2>Category: Dams/ Barrage/ Canal/ Tunnel/ Closed Duct</h2>
  
<div class="Part">Part-I</div>
  <!-- Part I -->
  <div class="section-title">(A) General Information of work</div>
<table>
  <tr><td>1. Date of Inspection</td><td></td></tr>
 <tr><td>2. Name and Post of Inspecting Officer</td><td><br><br><br><br></td></tr>
  <tr><td>3. Name of Officers present during the inspection</td><td><br><br><br><br></td></tr>
  <tr><td>4. Name and Address of Contractor</td><td></td></tr>
  <tr><td>5. Name and Post of Contractor’s persons present during the inspection</td><td>1 <br>2.<br>3.<br>4.</td></tr>
  <tr><td>6. Name of Structure</td><td><?= $projectName;?></td></tr>
  <tr><td>7.Location of Structure</td><td><?= $projectDistrictName;?></td></tr>
  <tr><td>8.Length of Structure </td><td></td></tr>

  <tr><td>9. Administrative Approval Amount and date</td><td><?= 'Date : '.$administrative_sanction_date .' <br>Amount : '.$administrative_sanction_amount;  ?></td></tr>
  <tr><td>10. Technical Sanction Amount and date</td><td><?= 'Date : '.$technical_sanction_date .' <br>Amount : '.$technical_sanction_amount;  ?></td></tr>
 

  <tr><td>11.Contract Amount and date of work order</td><td></td></tr>

  <tr><td>12. Stipulated date of completion</td><td><?= $projectexpected_completion_date;?></td></tr>
  <tr><td>13. Expected date of completion</td><td><?= $projectCompletionDate;?></td></tr>
  <tr><td>14. Expenditure done till date</td><td><?= $FinancilaProgressDate;?></td></tr>

  <tr><td>15.Current stage of work (Ongoing/Completed)</td><td>Ongoing</td></tr>
  <tr><td>16.Type of work (New /Upgradation) </td><td></td></tr>
  <tr><td>17.Whether field lab established (Yes/No)</td><td></td></tr>
  <tr style="font-weight: bold;"><td colspan="4">18.  Details of Key Personnel deployed at site by the contractor -</td></tr>
  </table>
  <!-- New 4-column table -->
  <table style="margin-top: -20px;">
  <tr>
    <th></th>
    <th>Name</th>
    <th>Post</th>
    <th>Qualification</th>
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
    <tr><td>8</td><td>Whether the required plant and machinery available at site
</td><td></td><td></td></tr>
    <tr><td>9</td><td>Any other observation</td><td></td><td></td></tr>
  </table>

  <!-- Part I (C) -->
  <div class="section-title">(C) Tests Performed at Site <br> (Please Provide Geotagged Photograph) </div>
  <h3 style="text-align: start; font-size: 20px;">1. Quality Test for Cement Concrete </h3>
  <h3 style="text-align: start; font-size: 18px;">(Please Provide Geotagged Photograph)</h3>
  <table>
    <tr><th>Sr.No.</th><th>Name of Test </th><th>Result</th><th>Remark</th></tr>
    <tr><td>1</td><td></td><td></td><td></td></tr>
    <tr><td>2</td><td></td><td></td><td></td></tr>
    <tr><td>3</td><td></td><td></td><td></td></tr>
    <tr><td>4</td><td></td><td></td><td></td></tr>
    <tr><td>5</td><td></td><td></td><td></td></tr>
    <tr><td>6</td><td></td><td></td><td></td></tr>
    <tr><td>7</td><td>Specify below other test performed at site:-</td><td></td><td></td></tr>
  </table>


  <h3 style="text-align: start; font-size: 20px;">2. Field Compaction Test for Earthwork </h3>
  <h3 style="text-align: start; font-size: 18px;">(Please Provide Geotagged Photograph)</h3>

  <table border="1" cellspacing="0" cellpadding="5">
  <tr>
    <th rowspan="2">Date</th>
    <th rowspan="2">Location</th>
    <th rowspan="2">Av.R.L. of Test pit</th>
    <th colspan="2">Lab Test</th>
    <th colspan="2">Field Test</th>
    <th rowspan="2">Comp%</th>
    <th rowspan="2">Remarks</th>
  </tr>
  <tr>
    <th>OMC%</th>
    <th>MDD gm/cc</th>
    <th>m/c %</th>
    <th>D.D. gm/cc</th>
  </tr>

 
  <tr>
    <td style="height: 300px;" rowspan="1"></td>
    <td style="height: 300px;" rowspan="1"></td>
    <td style="height: 300px;" rowspan="1"></td>
    <td style="height: 300px;" ></td>
    <td style="height: 300px;"></td>
    <td style="height: 300px;"></td>
    <td style="height: 300px;"></td>
    <td style="height: 300px;" rowspan="1"></td>
    <td style="height: 300px;" rowspan="1"></td>
  </tr>

</table>



  <div class="suggestions">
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
    <tr><td>1</td><td>Whether the approved materials (Soil, Sand, Metal etc.) are being used at site</td><td></td><td></td><td></td></tr>
    <tr><td>2</td><td>Whether the compaction of Earthwork is adequate</td><td></td><td></td><td></td></tr>
    <tr><td>3</td><td>Whether the finishing / compaction of concrete is adequate</td><td></td><td></td><td></td></tr>
    <tr><td>4</td><td>Whether proper safety measures are taken during work</td><td></td><td></td><td></td></tr>
    <tr><td>5</td><td>Whether persons engaged in construction work are trained/Skilled</td><td></td><td></td><td></td></tr>
    <tr><td>6</td><td>Whether adequate watering arrangement are ensured during construction.</td><td></td><td></td><td></td></tr>
    <tr><td>7</td><td colspan="4" style="height: 300px; text-decoration: underline; font-weight: bold;">
    Other important observations:
  </td></tr>

  </table>

    <div class="sign"><p>Name & Designation of Inspecting Officer<br> Signature: <br> Date: .................</p></div>
  

</body>
</html>
