<!DOCTYPE html>
<html lang="utf-8">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>निर्देश / आदेश - सिंहस्थ मेला निरीक्षण प्रारूप</title>
</head>
<body>
    <style>

  body {
    font-family: "Mangal", "Noto Sans Devanagari", Arial, sans-serif;
    color: #111;
    margin: 0;
    padding: 0;
    font-size: 14px;
    line-height: 1.4;
  }
  .page { padding: 10mm 12mm; box-sizing: border-box; width: auto; }
  header { text-align: center; margin-bottom: 8px; }
  .gov-title { font-weight:700; font-size:18px; }
  .office { font-weight:600; margin-top:6px; }
  .meta { margin-top: 12px; display:flex; justify-content:space-between; align-items:flex-start; }
  .meta .left, .meta .right { width:48%; }
  .meta .left pre, .meta .right pre {
    margin:0; font-family:inherit; font-size:14px; white-space: pre-wrap;
  }

  h3.subject { font-size:16px; margin:18px 0 8px; }
  p.lead { margin:6px 0 12px; text-align:justify; }

  table.grid { width:100%; border-collapse: collapse; margin-bottom:12px; }
  table.grid th, table.grid td {
    border: 1px solid #444;
    padding:6px 8px;
    vertical-align:top;
    font-size:13px;
  }
  table.grid th { background:#f2f2f2; text-align:left; }

  .big-rows td { height: 36px; padding:8px; }

   .signature {
      margin-top: 36px;
      display: flex;
      justify-content: flex-end; /* ✅ bilkul right end */
      text-align: right;
    }
    .signature-inner {
      text-align: right;
    }
    .signature .sigline {
      display: block;
      margin-top: 40px;
      border-top: 1px solid #000;
      padding-top: 4px;
      width: 300px;
    }
  .attachments { margin-top:18px; }

  footer { margin-top:30px; font-size:13px; }

  .no-print { display:none; }

  </style> 
  <div class="page">
  <header>
      <div class="gov-title">कार्यालय मेला अधिकारी, जिला उज्जैन (म.प्र.)</div>
      <div class="office">सिंहस्थ मेला कार्यालय, कोठी पैलेस, उज्जैन</div>
    </header>

    <div class="meta">
      <div>क्रमांक : _______</div>
      <div>दिनांक : _______</div>
    </div>

    <p><strong>प्रति,</strong></p>
    <p><strong>समस्त जिला अधिकारी</strong></p>
    <p><strong>संभाग उज्जैन, उज्जैन</strong></p>

    <p class="subject">विषय: सिंहस्थ मेले के अधीन कार्यों की गुणवत्ता सुनिश्चित करने हेतु निर्माण कार्यों का निरीक्षण करने के सम्बन्ध में।</p>

    <p><strong>सन्दर्भ:</strong> कार्यालय संभाग आयुक्त, संभाग उज्जैन, उज्जैन सह कार्यालय मेला अधिकारी का पत्र क्रमांक ________ दिनांक ________ ।</p>

    <p>
      दिनांक <strong>__________</strong> को रैंडम आधार पर चयनित निर्माण कार्यों का निरीक्षण करने हेतु आपके विभाग के कार्यकारी अभियंताओं 
      एवं सहायक अभियंताओं को निम्नानुसार कार्यों के स्थल पर निरीक्षण करना है।
    </p>

    <!-- Big table for inspection allocation -->
    <table class="grid">
      <thead>
        <tr>
          <th style="width:14%;">विभाग</th>
          <th style="width:18%;">निरीक्षण अधिकारी</th>
          <th style="width:10%;">पद</th>
          <th style="width:18%;">निरीक्षण का कार्य</th>
          <th style="width:8%;">जिला</th>
          <th style="width:12%;">क्रियान्वयन विभाग</th>
          <th style="width:10%;">कार्य का प्रकार</th>
          <th style="width:10%;">निरीक्षण प्रारम्भ दिनांक / अंतिम दिनांक</th>
        </tr>
      </thead>
 <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

      <tbody class="big-rows">
        <!-- Repeat many rows for print form; user will fill manually -->
         <?php
      $s_no = 1;
      if (!empty($listData)) {
        foreach ($listData as $row) {
          // Officer ke agency name nikalna agar chahiye toh
          // Agar getAgencyNameById function available hai
          $agencyName = getAgencyNameById($row->officer_agency);
          $executing_agency_Name = getAgencyNameById($row->executing_agency_id);
          // Assigned By (assuming created_by field hai)
         
           $inspectionType = ($row->inspection_type == 1) ? "Manual" : "Random";
      ?>
        <tr>
            <td><?= $agencyName;?></td>
            <td><?= htmlspecialchars($row->officer_name); ?></td>
            <td><?= htmlspecialchars($row->officer_designation); ?></td>
            <td><?= htmlspecialchars($row->project_title); ?></td>
            <td><?= $row->district_names;?></td>
            <td><?=  $executing_agency_Name;?></td>
            <td><?= $row->project_categoryName;?></td>
            <td> <?php
                      $start = (!empty($row->start_date) && $row->start_date != '0000-00-00') 
                                ? date('d-m-Y', strtotime($row->start_date)) 
                                : '';
                      $end   = (!empty($row->end_date) && $row->end_date != '0000-00-00') 
                                ? date('d-m-Y', strtotime($row->end_date)) 
                                : '';

                      if ($start && $end) {
                          echo $start . ' To ' . $end;
                      }  else {
                          echo '-';
                      }
                    ?></td>
        </tr>
      <?php }} ?>
      </tbody>
    </table>

    <p style="margin-top:6px;">
      <strong>मेला अधिकारी एवं आयुक्त, उज्जैन संभाग,</strong><br/>
     उज्‍जैन
    </p>

    <div class="attachments">
      <p><strong>संलग्न:</strong> विभिन्न प्रकार के कार्यों हेतु विभागों द्वारा प्रदत्त निरीक्षण प्रतिवेदन प्रारूप-</p>
      <ol>
        <li></li>
        <li></li>
        <li></li>
      </ol>
    </div>

     <div class="attachments">
    <p style="margin-top:8px;"><strong>प्रतिलिपि:</strong></p>
     <ol>
        <li></li>
        <li></li>
        <li></li>
      </ol>
      </div>

      <div class="signature">
      <div class="signature-inner">
        <div class="sigline"></div>
        <div style="margin-top:6px;">मेला अधिकारी एवं आयुक्त, उज्जैन संभाग,</div>
      </div>
    </div>
  

    <footer>
      <!-- <small>Generated from draft format. Replace {{PLACEHOLDER}} values with real data before printing.</small> -->
    </footer>
  </div>
</body>
</html>

