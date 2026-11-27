<?php
defined('BASEPATH') or exit('No direct script access allowed');

// ═════════════════════════════════════════════════════════════════════════════
//  DYNAMIC PPTX EXPORT HELPER
//  Works for ANY table/report — auto-paginates rows when height overflows
//
//  USAGE EXAMPLES:
//
//  1) Simple table (array of objects/arrays):
//     pptx_export_table($rows, [
//         'title'    => 'My Report',
//         'filename' => 'my_report',
//         'columns'  => [
//             'project_name'  => 'Project Name',
//             'district_name' => 'District',
//             'amount'        => 'Amount (Cr)',
//         ],
//     ]);
//
//  2) With colored rows:
//     pptx_export_table($rows, [
//         'title'      => 'Progress Report',
//         'color_key'  => 'row_color',   // field in row that holds 'red'|'yellow'|'green'
//         'color_map'  => [
//             'green'  => 'D4EDDA',
//             'yellow' => 'FFF3CD',
//             'red'    => 'F8D7DA',
//         ],
//     ]);
//
//  3) With title slide:
//     pptx_export_table($rows, [
//         'title_slide' => [
//             'main_title'  => 'सिंहस्थ 2028',
//             'subtitle'    => 'समीक्षा बैठक',
//             'date'        => '11.06.2026',
//             'footer_text' => 'मध्य प्रदेश शासन',
//             'bg_color'    => 'FCD667',
//         ],
//     ]);
//
//  4) Multiple sections (e.g. district summary + department summary + data):
//     pptx_export_sections([
//         [
//             'section_title' => 'District Summary',
//             'rows'          => $districtRows,
//             'columns'       => ['district' => 'District', 'count' => 'Count', 'cost' => 'Cost'],
//             'header_color'  => 'FFC000',
//             'header_bg'     => '1e2130',
//         ],
//         [
//             'section_title' => 'Project Details',
//             'rows'          => $projectRows,
//             'columns'       => ['name' => 'Name', 'status' => 'Status'],
//             'color_key'     => 'row_color',
//         ],
//     ], [
//         'title'    => 'Full Report',
//         'filename' => 'full_report',
//         'title_slide' => [...],
//     ]);
// ═════════════════════════════════════════════════════════════════════════════


// ─────────────────────────────────────────────────────────────────────────────
//  pptx_export_table
//  Single-table export with auto row overflow pagination
//
//  $rows    — array of objects or associative arrays
//  $options — associative array of options (see below)
//
//  Options:
//    title         string   Slide title bar text          default: 'Report'
//    filename      string   Download filename (no ext)    default: 'export'
//    columns       array    ['db_key' => 'Label', ...]    default: auto from first row
//    col_widths    array    [percentage, ...]             default: equal widths
//    rows_per_slide int     Override auto-calculation     default: auto
//    header_color  string   Header text color hex         default: '1A1A1A'
//    header_bg     string   Header bg color hex           default: 'FFC000'
//    footer_text   string   Footer left text              default: title
//    title_bg      string   Title bar bg color            default: '1e2130'
//    title_color   string   Title bar text color          default: 'FFFFFF'
//    row_bg        string   Default row bg color          default: 'FFFFFF'
//    alt_row_bg    string   Alternate row bg color        default: 'F9FAFB'
//    border_color  string   Cell border color             default: 'DDDDDD'
//    color_key     string   Row field name for row color  default: null
//    color_map     array    ['red'=>'hex', ...]           default: built-in
//    totals        array    ['col_key' => value, ...]     default: null
//    totals_label  string   Label for totals row          default: 'Total'
//    font_size_hd  int      Header font size (hundredths) default: 900
//    font_size_td  int      Data font size (hundredths)   default: 800
//    title_slide   array    Title slide config (optional) default: null
//    slide_width   int      Slide width EMU               default: 9144000
//    slide_height  int      Slide height EMU              default: 6858000
// ─────────────────────────────────────────────────────────────────────────────
function pptx_export_table($rows = [], $options = [])
{
  if (!ob_get_level()) ob_start();
  $rows = array_values(array_map(fn($r) => (array)$r, $rows));

  // ── Defaults ──────────────────────────────────────────────────────────
  $opt = array_merge([
    'title'          => 'Report',
    'filename'       => 'export',
    'columns'        => [],       // auto-detect if empty
    'col_widths'     => [],       // auto if empty
    'rows_per_slide' => 0,        // 0 = auto
    'header_color'   => '1A1A1A',
    'header_bg'      => 'FFC000',
    'footer_text'    => '',
    'title_bg'       => '1e2130',
    'title_color'    => 'FFFFFF',
    'row_bg'         => 'FFFFFF',
    'alt_row_bg'     => 'F5F5F5',
    'border_color'   => 'DDDDDD',
    'color_key'      => null,
    'color_map'      => [
      'green'  => 'D4EDDA',
      'yellow' => 'FFF3CD',
      'red'    => 'F8D7DA',
      'white'  => 'FFFFFF',
    ],
    'totals'         => null,
    'totals_label'   => 'Total',
    'font_size_hd'   => 900,
    'font_size_td'   => 800,
    'title_slide'    => null,
    'slide_width'    => 9144000,
    'slide_height'   => 6858000,
  ], $options);

  if (empty($opt['footer_text'])) {
    $opt['footer_text'] = $opt['title'];
  }

  // ── Auto-detect columns from first row ────────────────────────────────
  if (empty($opt['columns']) && !empty($rows)) {
    $keys = array_keys($rows[0]);
    foreach ($keys as $k) {
      $opt['columns'][$k] = ucwords(str_replace(['_', '-'], ' ', $k));
    }
  }

  $headers   = array_values($opt['columns']);
  $keys      = array_keys($opt['columns']);
  $colCount  = count($headers);

  // ── Auto col widths ───────────────────────────────────────────────────
  $colWidths = $opt['col_widths'];
  if (empty($colWidths) || count($colWidths) !== $colCount) {
    $colWidths = array_fill(0, $colCount, intval(100 / $colCount));
  }
  // Normalize to sum=100
  $wSum = array_sum($colWidths);
  if ($wSum != 100) {
    $colWidths = array_map(fn($w) => round($w * 100 / $wSum), $colWidths);
  }

  // ── Dimensions ────────────────────────────────────────────────────────
  $W = (int)$opt['slide_width'];
  $H = (int)$opt['slide_height'];

  // Fixed layout heights (EMU)
  $titleBarH  = 550000;
  $footerH    = 260000;
  $headRowH   = 600000;
  $dataRowH   = 450000;
  $totalsRowH = 500000;
  $tableMarT  = 80000;   // gap between title bar and table
  $tableMarB  = 80000;   // gap between table and footer
  $tableX     = 150000;
  $tableW     = $W - 300000;

  $hasTotals = !empty($opt['totals']);

  // ── Available height for data rows ───────────────────────────────────
  $availableH = $H - $titleBarH - $tableMarT - $headRowH
    - ($hasTotals ? $totalsRowH : 0)
    - $tableMarB - $footerH;

  // Auto rows per slide
  $rps = (int)$opt['rows_per_slide'];
  if ($rps <= 0) {
    $rps = max(1, (int)floor($availableH / $dataRowH));
  }

  // ── Split rows into slides ────────────────────────────────────────────
  $chunks     = !empty($rows) ? array_chunk($rows, $rps) : [[]];
  $totalSlides = count($chunks);
  $titleSlideOffset = !empty($opt['title_slide']) ? 1 : 0;

  // ── Build ZIP ─────────────────────────────────────────────────────────
  $ds      = DIRECTORY_SEPARATOR;
  $tmpDir  = sys_get_temp_dir() . $ds . 'pptx_dyn_' . uniqid();
  $outFile = sys_get_temp_dir() . $ds . $opt['filename'] . '_' . uniqid() . '.pptx';

  $totalPptSlides = $totalSlides + $titleSlideOffset;
  _pptx_create_dirs($tmpDir);
  _pptx_write_static_files($tmpDir, $totalPptSlides, $opt['title']);

  $slideNum = 1;

  // ── Optional title slide ──────────────────────────────────────────────
  if (!empty($opt['title_slide'])) {
    $ts = array_merge([
      'main_title'  => $opt['title'],
      'subtitle'    => '',
      'date'        => date('d.m.Y'),
      'footer_text' => '',
      'bg_color'    => 'FCD667',
      'text_color'  => '000000',
    ], $opt['title_slide']);

    file_put_contents(
      $tmpDir . $ds . 'ppt' . $ds . 'slides' . $ds . 'slide' . $slideNum . '.xml',
      _pptx_title_slide_xml($ts, $W, $H, $slideNum, $totalPptSlides)
    );
    file_put_contents(
      $tmpDir . $ds . 'ppt' . $ds . 'slides' . $ds . '_rels' . $ds . 'slide' . $slideNum . '.xml.rels',
      _pptx_slide_rels()
    );
    $slideNum++;
  }

  // ── Data slides ───────────────────────────────────────────────────────
  foreach ($chunks as $ci => $chunk) {
    $pageNum  = $ci + 1;
    $startIdx = $ci * $rps; // for serial numbers

    file_put_contents(
      $tmpDir . $ds . 'ppt' . $ds . 'slides' . $ds . 'slide' . $slideNum . '.xml',
      _pptx_dynamic_slide_xml(
        $chunk,
        $keys,
        $headers,
        $colWidths,
        $opt,
        $pageNum,
        $totalSlides,
        $slideNum,
        $totalPptSlides,
        $startIdx,
        $W,
        $H,
        $titleBarH,
        $footerH,
        $headRowH,
        $dataRowH,
        $totalsRowH,
        $tableMarT,
        $tableMarB,
        $tableX,
        $tableW
      )
    );
    file_put_contents(
      $tmpDir . $ds . 'ppt' . $ds . 'slides' . $ds . '_rels' . $ds . 'slide' . $slideNum . '.xml.rels',
      _pptx_slide_rels()
    );
    $slideNum++;
  }

  _pptx_zip_and_download($tmpDir, $outFile, $opt['filename']);
}





// ─────────────────────────────────────────────────────────────────────────────
// _pptx_dynamic_slide_xml — add dept_bar (3-column yellow bar per group)
// ─────────────────────────────────────────────────────────────────────────────
function _pptx_dynamic_slide_xml(
  $rows,
  $keys,
  $headers,
  $colWidths,
  $opt,
  $pageNum,
  $totalSectionPages,
  $slideNum,
  $totalPptSlides,
  $startIdx,
  $W,
  $H,
  $titleBarH,
  $footerH,
  $headRowH,
  $dataRowH,
  $totalsRowH,
  $tableMarT,
  $tableMarB,
  $tableX,
  $tableW
) {
  $colCount = count($headers);
  $bgColor  = _pptx_hex($opt['slide_bg'] ?? 'FFFFFF');

  // ── hide_title_bar collapses title bar height to 0 ────────────────────────
  $hideTitleBar = !empty($opt['hide_title_bar']);
  $effectiveTitleBarH = $hideTitleBar ? 0 : $titleBarH;

  // ── Dept bar ──────────────────────────────────────────────────────────────
  $deptBar  = $opt['dept_bar'] ?? null; // array of 3 strings or null
  $deptBarH = !empty($deptBar) ? 380000 : 0;
  $deptBarY = $effectiveTitleBarH;
  $barCellW = intval($W / 3);

  // ── Table starts BELOW title bar + dept bar ───────────────────────────────
  $tableY = $effectiveTitleBarH + $deptBarH + $tableMarT;

  // ── Column grid (EMU widths) ──────────────────────────────────────────────
  $gridCols = '';
  foreach ($colWidths as $pct) {
    $gridCols .= '<a:gridCol w="' . intval($tableW * $pct / 100) . '"/>';
  }

  // ── Header row ────────────────────────────────────────────────────────────
  $hCells = '';
  foreach ($headers as $h) {
    $hCells .= _pptx_dyn_cell(
      (string)$h,
      _pptx_hex($opt['header_bg']),
      _pptx_hex($opt['header_color']),
      (int)$opt['font_size_hd'],
      true
    );
  }
  // ✅ FIXED: h="" not r:h=""
  $headerRow = '<a:tr h="' . $headRowH . '">' . $hCells . '</a:tr>';

  // ── Data rows ─────────────────────────────────────────────────────────────
  $dataRows = '';

  if (empty($rows)) {
    $emptyCells = '';
    for ($i = 0; $i < $colCount; $i++) {
      $emptyCells .= _pptx_dyn_cell('', 'FFFFFF', '999999', 700, false);
    }
    // ✅ FIXED: h="" not r:h=""
    $dataRows = '<a:tr h="' . $dataRowH . '">' . $emptyCells . '</a:tr>';
  } else {
    $colorMap = array_merge(
      ['green' => 'D4EDDA', 'yellow' => 'FFF3CD', 'red' => 'F8D7DA', 'white' => 'FFFFFF'],
      (array)($opt['color_map'] ?? [])
    );

    foreach ($rows as $ri => $row) {
      $row = (array)$row;

      // Row background — alternate striping, override with color_key if set
      $rowBg = (($ri % 2 === 0)
        ? _pptx_hex($opt['row_bg'])
        : _pptx_hex($opt['alt_row_bg']));

      // ✅ Filler row — empty cells, same height/bg, no text, no _sno
      if (!empty($row['_filler'])) {
        $cells = '';
        for ($ci = 0; $ci < $colCount; $ci++) {
          $cells .= _pptx_dyn_cell(
            '',
            $rowBg,
            _pptx_hex($opt['td_color'] ?? '1A1A1A'),
            (int)$opt['font_size_td'],
            false
          );
        }
        // ✅ FIXED: h="" not r:h=""
        $dataRows .= '<a:tr h="' . $dataRowH . '">' . $cells . '</a:tr>';
        continue;
      }

      if (!empty($opt['color_key']) && isset($row[$opt['color_key']])) {
        $colorVal = $row[$opt['color_key']];
        if (isset($colorMap[$colorVal])) {
          $rowBg = _pptx_hex($colorMap[$colorVal]);
        }
      }

      $cells = '';
      foreach ($keys as $ci => $key) {

        if ($key === '_sno') {
          // Continuous serial number across paginated slides
          $val = (string)($startIdx + $ri + 1);
        } else {
          $val = strip_tags(str_replace(
            ['<br>', '<br/>', '<br />', '<BR>'],
            ' | ',
            (string)($row[$key] ?? '')
          ));
          $val = html_entity_decode($val, ENT_QUOTES | ENT_HTML5, 'UTF-8');
          $val = trim($val);
        }

        $cells .= _pptx_dyn_cell(
          $val,
          $rowBg,
          _pptx_hex($opt['td_color'] ?? '1A1A1A'),
          (int)$opt['font_size_td'],
          false
        );
      }

      // ✅ FIXED: h="" not r:h=""
      $dataRows .= '<a:tr h="' . $dataRowH . '">' . $cells . '</a:tr>';
    }
  }

  // ── Totals row ────────────────────────────────────────────────────────────
  $totalsRow = '';
  if (!empty($opt['totals'])) {
    $tCells    = '';
    $firstCell = true;

    foreach ($keys as $ci => $key) {
      if ($firstCell) {
        $tCells .= _pptx_dyn_cell(
          (string)($opt['totals_label'] ?? 'Total'),
          'F1F5F9',
          '1E2130',
          (int)$opt['font_size_td'],
          true
        );
        $firstCell = false;
      } else {
        $v = isset($opt['totals'][$key]) ? (string)$opt['totals'][$key] : '';
        $tCells .= _pptx_dyn_cell($v, 'F1F5F9', '1E2130', (int)$opt['font_size_td'], true);
      }
    }

    // ✅ FIXED: h="" not r:h=""
    $totalsRow = '<a:tr h="' . $totalsRowH . '">' . $tCells . '</a:tr>';
  }

  // ── Table height ──────────────────────────────────────────────────────────
  $rowCount = max(1, count($rows));
  $tableH   = $headRowH
    + ($rowCount * $dataRowH)
    + (!empty($opt['totals']) ? $totalsRowH : 0);

  // ── Split title into Hindi run + English run ──────────────────────────────
  $hidePageInTitle = !empty($opt['hide_page_in_title']);
  $titlePageLabel  = (!$hidePageInTitle && $totalSectionPages > 1)
    ? ' | Page ' . $pageNum . ' of ' . $totalSectionPages
    : '';

  $titleFull  = $opt['title'] . $titlePageLabel;
  $titleParts = explode(' | ', $titleFull, 2);
  $titleHi    = trim($titleParts[0]);
  $titleEn    = isset($titleParts[1]) ? trim($titleParts[1]) : '';

  $titleRunHi = !empty($titleHi)
    ? '<a:r>
             <a:rPr lang="hi-IN" b="1" sz="1400" dirty="0">
               <a:solidFill><a:srgbClr val="' . _pptx_hex($opt['title_color']) . '"/></a:solidFill>
             </a:rPr>
             <a:t>' . _x($titleHi) . '</a:t>
           </a:r>'
    : '';

  $titleRunEn = !empty($titleEn)
    ? '<a:r>
             <a:rPr lang="en-US" b="1" sz="1400" dirty="0">
               <a:solidFill><a:srgbClr val="' . _pptx_hex($opt['title_color']) . '"/></a:solidFill>
             </a:rPr>
             <a:t>  |  ' . _x($titleEn) . '</a:t>
           </a:r>'
    : '';

  // ── Title bar XML — empty string when hide_title_bar = true ───────────────
  $titleBarXml = '';
  if (!$hideTitleBar) {
    $titleBarXml = '
      <!-- ══ Title bar ══════════════════════════════════════════════════════ -->
      <p:sp>
        <p:nvSpPr>
          <p:cNvPr id="2" name="TitleBar"/>
          <p:cNvSpPr/><p:nvPr/>
        </p:nvSpPr>
        <p:spPr>
          <a:xfrm>
            <a:off x="0" y="0"/>
            <a:ext cx="' . $W . '" cy="' . $titleBarH . '"/>
          </a:xfrm>
          <a:prstGeom prst="rect"><a:avLst/></a:prstGeom>
          <a:solidFill><a:srgbClr val="' . _pptx_hex($opt['title_bg']) . '"/></a:solidFill>
          <a:ln><a:noFill/></a:ln>
        </p:spPr>
        <p:txBody>
          <a:bodyPr anchor="ctr" marL="80000" marR="80000">
            <a:normAutofit/>
          </a:bodyPr>
          <a:lstStyle/>
          <a:p>
            ' . $titleRunHi . '
            ' . $titleRunEn . '
          </a:p>
        </p:txBody>
      </p:sp>';
  }

  // ── Dept bar XML — 3 yellow cells side by side ─────────────────────────────
  $deptBarXml = '';
  if (!empty($deptBar)) {
    foreach ([0, 1, 2] as $di) {
      $cellX = $di * $barCellW;
      $label = isset($deptBar[$di]) ? (string)$deptBar[$di] : '';

      $borderXml = ($di < 2)
        ? '<a:ln w="12700" cmpd="sng">
                     <a:solidFill><a:srgbClr val="C9A400"/></a:solidFill>
                   </a:ln>'
        : '<a:ln><a:noFill/></a:ln>';

      $deptParts  = explode(' : ', $label, 2);
      $deptLabel  = trim($deptParts[0]);
      $deptValue  = isset($deptParts[1]) ? trim($deptParts[1]) : '';

      $deptLabelLang = _pptx_detect_lang($deptLabel);
      $deptValueLang = _pptx_detect_lang($deptValue);

      $deptRunLabel = !empty($deptLabel)
        ? '<a:r>
                     <a:rPr lang="' . $deptLabelLang . '" sz="1000" b="0" dirty="0">
                       <a:solidFill><a:srgbClr val="444444"/></a:solidFill>
                     </a:rPr>
                     <a:t>' . _x($deptLabel) . ' : </a:t>
                   </a:r>'
        : '';

      $deptRunValue = !empty($deptValue)
        ? '<a:r>
                     <a:rPr lang="' . $deptValueLang . '" sz="1000" b="1" dirty="0">
                       <a:solidFill><a:srgbClr val="1A1A1A"/></a:solidFill>
                     </a:rPr>
                     <a:t>' . _x($deptValue) . '</a:t>
                   </a:r>'
        : '';

      $deptBarXml .= '
      <p:sp>
        <p:nvSpPr>
          <p:cNvPr id="' . (20 + $di) . '" name="DBar' . $di . '"/>
          <p:cNvSpPr/><p:nvPr/>
        </p:nvSpPr>
        <p:spPr>
          <a:xfrm>
            <a:off x="' . $cellX . '" y="' . $deptBarY . '"/>
            <a:ext cx="' . $barCellW . '" cy="' . $deptBarH . '"/>
          </a:xfrm>
          <a:prstGeom prst="rect"><a:avLst/></a:prstGeom>
          <a:solidFill><a:srgbClr val="F7C600"/></a:solidFill>
          ' . $borderXml . '
        </p:spPr>
        <p:txBody>
          <a:bodyPr anchor="ctr" marL="80000" marR="80000">
            <a:normAutofit/>
          </a:bodyPr>
          <a:lstStyle/>
          <a:p>
            <a:pPr algn="ctr"/>
            ' . $deptRunLabel . '
            ' . $deptRunValue . '
          </a:p>
        </p:txBody>
      </p:sp>';
    }
  }

  // ── Footer — Hindi left + English right ────────────────────────────────────
  $footerParts  = explode(' | ', $opt['footer_text'], 2);
  $footerHi     = trim($footerParts[0]);
  $footerEn     = isset($footerParts[1]) ? '  |  ' . trim($footerParts[1]) : '';

  $footerPageLabel = ($totalSectionPages > 1)
    ? 'Page ' . $pageNum . ' / ' . $totalSectionPages . '    '
    : '';
  $footerRight = $footerPageLabel . 'Slide ' . $slideNum . ' / ' . $totalPptSlides;
  $footerY     = $H - $footerH;

  $footerRunHi = !empty($footerHi)
    ? '<a:r>
             <a:rPr lang="hi-IN" sz="700" dirty="0">
               <a:solidFill><a:srgbClr val="8B92A8"/></a:solidFill>
             </a:rPr>
             <a:t>' . _x($footerHi) . '</a:t>
           </a:r>'
    : '';

  $footerRunEn = '<a:r>
         <a:rPr lang="en-US" sz="700" dirty="0">
           <a:solidFill><a:srgbClr val="8B92A8"/></a:solidFill>
         </a:rPr>
         <a:t>' . _x($footerEn . '    ' . $footerRight) . '</a:t>
       </a:r>';

  // ── Full slide XML ────────────────────────────────────────────────────────
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:sld xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"
       xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"
       xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
  <p:cSld>
    <p:bg>
      <p:bgPr>
        <a:solidFill><a:srgbClr val="' . $bgColor . '"/></a:solidFill>
        <a:effectLst/>
      </p:bgPr>
    </p:bg>
    <p:spTree>
      <p:nvGrpSpPr>
        <p:cNvPr id="1" name=""/>
        <p:cNvGrpSpPr/><p:nvPr/>
      </p:nvGrpSpPr>
      <p:grpSpPr>
        <a:xfrm>
          <a:off x="0" y="0"/><a:ext cx="0" cy="0"/>
          <a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/>
        </a:xfrm>
      </p:grpSpPr>

      ' . $titleBarXml . '

      ' . $deptBarXml . '

      <!-- ══ Data table ══════════════════════════════════════════════════════ -->
      <p:graphicFrame>
        <p:nvGraphicFramePr>
          <p:cNvPr id="3" name="DataTable"/>
          <p:cNvGraphicFramePr>
            <a:graphicFrameLocks noGrp="1"/>
          </p:cNvGraphicFramePr>
          <p:nvPr/>
        </p:nvGraphicFramePr>
        <p:xfrm>
          <a:off x="' . $tableX . '" y="' . $tableY . '"/>
          <a:ext cx="' . $tableW . '" cy="' . $tableH . '"/>
        </p:xfrm>
        <a:graphic>
          <a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/table">
            <a:tbl>
              <a:tblPr firstRow="1" bandRow="1">
                <a:tableStyleId>{5C22544A-7EE6-4342-B048-85BDC9FD1C3A}</a:tableStyleId>
              </a:tblPr>
              <a:tblGrid>
                ' . $gridCols . '
              </a:tblGrid>
              ' . $headerRow . '
              ' . $dataRows . '
              ' . $totalsRow . '
            </a:tbl>
          </a:graphicData>
        </a:graphic>
      </p:graphicFrame>

      <!-- ══ Footer bar ══════════════════════════════════════════════════════ -->
      <p:sp>
        <p:nvSpPr>
          <p:cNvPr id="4" name="Footer"/>
          <p:cNvSpPr/><p:nvPr/>
        </p:nvSpPr>
        <p:spPr>
          <a:xfrm>
            <a:off x="0" y="' . $footerY . '"/>
            <a:ext cx="' . $W . '" cy="' . $footerH . '"/>
          </a:xfrm>
          <a:prstGeom prst="rect"><a:avLst/></a:prstGeom>
          <a:solidFill><a:srgbClr val="' . _pptx_hex($opt['title_bg']) . '"/></a:solidFill>
          <a:ln><a:noFill/></a:ln>
        </p:spPr>
        <p:txBody>
          <a:bodyPr anchor="ctr" marL="80000" marR="80000"/>
          <a:lstStyle/>
          <a:p>
            ' . $footerRunHi . '
            ' . $footerRunEn . '
          </a:p>
        </p:txBody>
      </p:sp>

    </p:spTree>
  </p:cSld>
  <p:clrMapOvr><a:masterClr/></p:clrMapOvr>
</p:sld>';
}


// ─────────────────────────────────────────────────────────────────────────────
// _pptx_dyn_cell — single table cell
// <a:normAutofit/> prevents cell content from overflowing fixed row height
// ─────────────────────────────────────────────────────────────────────────────
function _pptx_dyn_cell($text, $bgHex, $fgHex, $sz, $bold)
{
  $bg   = _pptx_hex($bgHex);
  $fg   = _pptx_hex($fgHex);
  $b    = $bold ? '1' : '0';
  $lang = _pptx_detect_lang($text);

  $lines = preg_split('/\n|(?<!\|)\|(?!\|)/', (string)$text);
  $paras = '';

  foreach ($lines as $line) {
    $line = trim($line);
    $paras .= '
        <a:p>
          <a:r>
            <a:rPr lang="' . $lang . '" b="' . $b . '" sz="' . $sz . '" dirty="0">
              <a:solidFill><a:srgbClr val="' . $fg . '"/></a:solidFill>
            </a:rPr>
            <a:t>' . _x($line) . '</a:t>
          </a:r>
        </a:p>';
  }

  if (empty(trim($paras))) {
    $paras = '<a:p><a:r><a:rPr lang="en-US" sz="' . $sz . '"/><a:t></a:t></a:r></a:p>';
  }

  return '
    <a:tc>
      <a:txBody>
        <a:bodyPr wrap="square" lIns="45720" rIns="45720" tIns="40000" bIns="40000">
          <a:normAutofit/>
        </a:bodyPr>
        <a:lstStyle/>
        ' . $paras . '
      </a:txBody>
      <a:tcPr marL="50000" marR="50000" marT="40000" marB="40000">
        <a:lnL w="9525"><a:solidFill><a:srgbClr val="DDDDDD"/></a:solidFill></a:lnL>
        <a:lnR w="9525"><a:solidFill><a:srgbClr val="DDDDDD"/></a:solidFill></a:lnR>
        <a:lnT w="9525"><a:solidFill><a:srgbClr val="DDDDDD"/></a:solidFill></a:lnT>
        <a:lnB w="9525"><a:solidFill><a:srgbClr val="DDDDDD"/></a:solidFill></a:lnB>
        <a:solidFill><a:srgbClr val="' . $bg . '"/></a:solidFill>
      </a:tcPr>
    </a:tc>';
}

// ─────────────────────────────────────────────────────────────────────────────
// pptx_export_sections — updated to handle dept_bar height in rps calc
// ─────────────────────────────────────────────────────────────────────────────
// ─────────────────────────────────────────────────────────────────────────────
//  pptx_export_sections
//  Multi-section export — each section becomes its own set of slides.
//  ✅ Row height is calculated PER SLIDE so the table always fills the
//     full available height — no leftover white space on the last page
//     of a group, and every row on that slide has the SAME height.
// ─────────────────────────────────────────────────────────────────────────────
//

// ─────────────────────────────────────────────────────────────────────────────
//  pptx_export_sections
//  Multi-section export — each section becomes its own set of slides.
//  ✅ rows_per_slide = MAX rows per slide (controls pagination only).
//  ✅ Row height for each slide = availableHeight / actualRowsOnThatSlide
//     → a slide with fewer rows gets TALLER rows and the table always
//     fills the full available height down to the footer. No white space.
// ─────────────────────────────────────────────────────────────────────────────
function pptx_export_sections($sections = [], $options = [])
{
  if (!ob_get_level()) ob_start();
  $opt = array_merge([
    'title'        => 'Report',
    'filename'     => 'export',
    'title_slide'  => null,
    'slide_width'  => 9144000,
    'slide_height' => 5143500, // 16:9
  ], $options);

  $W = (int)$opt['slide_width'];
  $H = (int)$opt['slide_height'];

  // ── Fixed layout heights ────────────────────────────────────────────────
  $titleBarH  = 550000;
  $footerH    = 260000;
  $headRowH   = 600000;
  $totalsRowH = 500000;
  $tableMarT  = 80000;
  $tableMarB  = 80000;
  $tableX     = 150000;
  $tableW     = $W - 300000;
  $deptBarH   = 380000; // height of 3-column yellow dept bar

  // ✅ Default MAX rows per slide (controls pagination, NOT final row height)
  $DEFAULT_RPS = 5;

  // ✅ Used only for the DYNAMIC (non-fixed) row height path —
  //    caps how tall rows can stretch on a sparse slide.
  $MAX_ROW_H_MULTIPLIER = 2.5;

  $titleSlideCount = !empty($opt['title_slide']) ? 1 : 0;
  $totalPptSlides  = $titleSlideCount;

  $sectionMeta = [];
  foreach ($sections as $sec) {
    $rows = array_values(array_map(fn($r) => (array)$r, $sec['rows'] ?? []));

    $hasDeptBar  = !empty($sec['dept_bar']);
    $hasTitleBar = empty($sec['hide_title_bar']);
    $effectiveTitleBarH = $hasTitleBar ? $titleBarH : 0;
    $hasTotals   = !empty($sec['totals']);

    // Available height for the table's data rows
    $availableH = $H - $effectiveTitleBarH
      - ($hasDeptBar ? $deptBarH : 0)
      - $tableMarT - $headRowH
      - ($hasTotals ? $totalsRowH : 0)
      - $tableMarB - $footerH;

    $rps = (int)($sec['rows_per_slide'] ?? $DEFAULT_RPS);
    if ($rps <= 0) $rps = $DEFAULT_RPS;

    $slideCount = !empty($rows) ? count(array_chunk($rows, $rps)) : 1;

    $sectionMeta[] = [
      'rps'        => $rps,
      'availableH' => $availableH,
      'slideCount' => $slideCount,
    ];
    $totalPptSlides += $slideCount;
  }

  // ── Build ZIP ───────────────────────────────────────────────────────────
  $ds      = DIRECTORY_SEPARATOR;
  $tmpDir  = sys_get_temp_dir() . $ds . 'pptx_sec_' . uniqid();
  $outFile = sys_get_temp_dir() . $ds . $opt['filename'] . '_' . uniqid() . '.pptx';

  _pptx_create_dirs($tmpDir);
  _pptx_write_static_files($tmpDir, $totalPptSlides, $opt['title']);

  $slideNum = 1;

  // ── Title slide ─────────────────────────────────────────────────────────
  if (!empty($opt['title_slide'])) {
    $ts = array_merge([
      'main_title'  => $opt['title'],
      'subtitle'    => '',
      'date'        => date('d.m.Y'),
      'footer_text' => '',
      'bg_color'    => 'FCD667',
      'text_color'  => '000000',
    ], $opt['title_slide']);

    file_put_contents(
      $tmpDir . $ds . 'ppt' . $ds . 'slides' . $ds . 'slide' . $slideNum . '.xml',
      _pptx_title_slide_xml($ts, $W, $H, $slideNum, $totalPptSlides)
    );
    file_put_contents(
      $tmpDir . $ds . 'ppt' . $ds . 'slides' . $ds . '_rels' . $ds . 'slide' . $slideNum . '.xml.rels',
      _pptx_slide_rels()
    );
    $slideNum++;
  }

  // ── Section slides ─────────────────────────────────────────────────────
  foreach ($sections as $si => $sec) {
    $rows = array_values(array_map(fn($r) => (array)$r, $sec['rows'] ?? []));

    $secOpt = array_merge([
      'title'          => $sec['section_title'] ?? ('Section ' . ($si + 1)),
      'columns'        => [],
      'col_widths'     => [],
      'header_color'   => '1A1A1A',
      'header_bg'      => 'FFC000',
      'footer_text'    => '',
      'title_bg'       => '1e2130',
      'title_color'    => 'FFFFFF',
      'row_bg'         => 'FFFFFF',
      'alt_row_bg'     => 'F5F5F5',
      'border_color'   => 'DDDDDD',
      'color_key'      => null,
      'color_map'      => ['green' => 'D4EDDA', 'yellow' => 'FFF3CD', 'red' => 'F8D7DA', 'white' => 'FFFFFF'],
      'totals'         => null,
      'totals_label'   => 'Total',
      'font_size_hd'   => 900,
      'font_size_td'   => 800,
      'dept_bar'       => null,
      'hide_title_bar' => false,
      'row_height'     => null, // ✅ if set (EMU), used EXACTLY for every row
    ], $sec);

    if (empty($secOpt['footer_text'])) $secOpt['footer_text'] = $secOpt['title'];

    if (empty($secOpt['columns']) && !empty($rows)) {
      foreach (array_keys($rows[0]) as $k) {
        if ($k === 'row_color') continue;
        $secOpt['columns'][$k] = ucwords(str_replace(['_', '-'], ' ', $k));
      }
    }

    $headers  = array_values($secOpt['columns']);
    $keys     = array_keys($secOpt['columns']);
    $colCount = count($headers);

    $colWidths = $secOpt['col_widths'];
    if (empty($colWidths) || count($colWidths) !== $colCount) {
      $colWidths = array_fill(0, $colCount, intval(100 / max(1, $colCount)));
    }
    $wSum = array_sum($colWidths);
    if ($wSum != 100) {
      $colWidths = array_map(fn($w) => round($w * 100 / $wSum), $colWidths);
    }

    $rps        = $sectionMeta[$si]['rps'];
    $availableH = $sectionMeta[$si]['availableH'];

    // "Fair share" height if a slide had the max number of rows (rps)
    $baseRowH = (int)floor($availableH / $rps);
    $maxRowH  = (int)floor($baseRowH * $MAX_ROW_H_MULTIPLIER);

    // ✅ Pre-compute the fixed row height once per section (if set)
    $fixedRowH = !empty($secOpt['row_height']) ? (int)$secOpt['row_height'] : null;

    $chunks = !empty($rows) ? array_chunk($rows, $rps) : [[]];
    $totalSectionSlides = count($chunks);

    foreach ($chunks as $ci => $chunk) {
      $pageNum  = $ci + 1;
      $startIdx = $ci * $rps;

      if ($fixedRowH !== null) {
        // ✅ TRUE FIXED — same value on every slide of this section,
        //    regardless of row count. Table may overflow past the
        //    footer on the last page if rows × height > availableH —
        //    this is intentional to keep row size 100% consistent.
        $dataRowH = $fixedRowH;
      } else {
        // ✅ Dynamic stretch-to-fill (default when row_height not set)
        $rowCountThisSlide = max(1, count($chunk));
        $dataRowH = (int)floor($availableH / $rowCountThisSlide);
        if ($dataRowH > $maxRowH) {
          $dataRowH = $maxRowH;
        }
      }

      file_put_contents(
        $tmpDir . $ds . 'ppt' . $ds . 'slides' . $ds . 'slide' . $slideNum . '.xml',
        _pptx_dynamic_slide_xml(
          $chunk,
          $keys,
          $headers,
          $colWidths,
          $secOpt,
          $pageNum,
          $totalSectionSlides,
          $slideNum,
          $totalPptSlides,
          $startIdx,
          $W,
          $H,
          $titleBarH,
          $footerH,
          $headRowH,
          $dataRowH,
          $totalsRowH,
          $tableMarT,
          $tableMarB,
          $tableX,
          $tableW
        )
      );
      file_put_contents(
        $tmpDir . $ds . 'ppt' . $ds . 'slides' . $ds . '_rels' . $ds . 'slide' . $slideNum . '.xml.rels',
        _pptx_slide_rels()
      );
      $slideNum++;
    }
  }

  _pptx_zip_and_download($tmpDir, $outFile, $opt['filename']);
}



// ═════════════════════════════════════════════════════════════════════════════
//  INTERNAL XML BUILDERS
// ═════════════════════════════════════════════════════════════════════════════

// ─────────────────────────────────────────────────────────────────────────────
//  _pptx_title_slide_xml — yellow/custom title slide
// ─────────────────────────────────────────────────────────────────────────────
function _pptx_title_slide_xml($ts, $W, $H, $slideNum, $totalSlides)
{
  $bgColor   = _pptx_hex($ts['bg_color']   ?? 'FCD667');
  $textColor = _pptx_hex($ts['text_color'] ?? '000000');
  $boxY      = intval($H * 0.62);
  $boxW      = intval($W * 0.5);
  $boxX      = intval(($W - $boxW) / 2);

  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
  <p:sld xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"
       xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"
       xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
  <p:cSld>
    <p:bg><p:bgPr>
      <a:solidFill><a:srgbClr val="' . $bgColor . '"/></a:solidFill>
      <a:effectLst/>
    </p:bgPr></p:bg>
    <p:spTree>
      <p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr>
      <p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/>
        <a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr>

      <!-- Main Title -->
      ' . _pptx_text_shape(
    2,
    $ts['main_title'] ?? '',
    400000,
    intval($H * 0.18),
    $W - 800000,
    900000,
    2800,
    true,
    $textColor,
    'ctr'
  ) . '

      <!-- Subtitle -->
      ' . _pptx_text_shape(
    3,
    $ts['subtitle'] ?? '',
    400000,
    intval($H * 0.36),
    $W - 800000,
    700000,
    2200,
    false,
    $textColor,
    'ctr'
  ) . '

      <!-- Date -->
      ' . _pptx_text_shape(
    4,
    $ts['date'] ?? '',
    400000,
    intval($H * 0.50),
    $W - 800000,
    500000,
    1800,
    false,
    $textColor,
    'ctr'
  ) . '

      <!-- Footer box -->
      <p:sp>
        <p:nvSpPr><p:cNvPr id="5" name="Box"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>
        <p:spPr>
          <a:xfrm><a:off x="' . $boxX . '" y="' . $boxY . '"/>
            <a:ext cx="' . $boxW . '" cy="500000"/></a:xfrm>
          <a:prstGeom prst="rect"><a:avLst/></a:prstGeom>
          <a:solidFill><a:srgbClr val="FFFFFF"/></a:solidFill>
          <a:ln w="25400"><a:solidFill><a:srgbClr val="000000"/></a:solidFill></a:ln>
        </p:spPr>
        <p:txBody><a:bodyPr anchor="ctr"/><a:lstStyle/>
          <a:p><a:pPr algn="ctr"/><a:r>
            <a:rPr lang="hi-IN" b="1" sz="2000" dirty="0">
              <a:solidFill><a:srgbClr val="000000"/></a:solidFill>
            </a:rPr>
            <a:t>' . _x($ts['footer_text'] ?? 'मध्य प्रदेश शासन') . '</a:t>
          </a:r></a:p>
        </p:txBody>
      </p:sp>

      <!-- Slide counter -->
      ' . _pptx_text_shape(
    6,
    'Slide ' . $slideNum . ' / ' . $totalSlides,
    $W - 1200000,
    $H - 300000,
    1100000,
    250000,
    700,
    false,
    '555555',
    'r'
  ) . '

    </p:spTree>
  </p:cSld>
  <p:clrMapOvr><a:masterClr/></p:clrMapOvr>
  </p:sld>';
}





// ─────────────────────────────────────────────────────────────────────────────
//  _pptx_text_shape — standalone text box shape
// ─────────────────────────────────────────────────────────────────────────────
function _pptx_text_shape($id, $text, $x, $y, $w, $h, $sz, $bold, $colorHex, $align = 'l')
{
  $b    = $bold ? '1' : '0';
  $lang = _pptx_detect_lang($text);
  return '<p:sp>
      <p:nvSpPr><p:cNvPr id="' . $id . '" name="Txt' . $id . '"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>
      <p:spPr>
        <a:xfrm><a:off x="' . $x . '" y="' . $y . '"/>
          <a:ext cx="' . $w . '" cy="' . $h . '"/></a:xfrm>
        <a:prstGeom prst="rect"><a:avLst/></a:prstGeom>
        <a:noFill/>
        <a:ln><a:noFill/></a:ln>
      </p:spPr>
      <p:txBody>
        <a:bodyPr anchor="ctr" marL="40000" marR="40000"/>
        <a:lstStyle/>
        <a:p><a:pPr algn="' . $align . '"/><a:r>
          <a:rPr lang="' . $lang . '" b="' . $b . '" sz="' . $sz . '" dirty="0">
            <a:solidFill><a:srgbClr val="' . _pptx_hex($colorHex) . '"/></a:solidFill>
          </a:rPr>
          <a:t>' . _x($text) . '</a:t>
        </a:r></a:p>
      </p:txBody>
    </p:sp>';
}


// ─────────────────────────────────────────────────────────────────────────────
//  Micro helpers
// ─────────────────────────────────────────────────────────────────────────────

/** Sanitize hex — strip # and ensure 6 chars */
function _pptx_hex($hex)
{
  $hex = ltrim((string)$hex, '#');
  if (strlen($hex) === 3) {
    $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
  }
  return strtoupper(strlen($hex) === 6 ? $hex : 'FFFFFF');
}

/** XML-escape a string */


function _x($str)
{
  $str = (string)$str;
  if (!mb_check_encoding($str, 'UTF-8')) {
    $str = mb_convert_encoding($str, 'UTF-8', 'UTF-8');
  }
  // Keep ONLY XML 1.0-legal chars; drop everything else.
  $str = preg_replace('/[^\x{09}\x{0A}\x{0D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $str);
  if ($str === null) $str = '';
  return htmlspecialchars($str, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
/** Detect if text contains Devanagari — use hi-IN lang tag */
function _pptx_detect_lang($text)
{
  return preg_match('/[\x{0900}-\x{097F}]/u', (string)$text) ? 'hi-IN' : 'en-US';
}


// ═════════════════════════════════════════════════════════════════════════════
//  LEGACY FUNCTIONS (kept for backward compatibility)
// ═════════════════════════════════════════════════════════════════════════════

function export_to_pptx($rows = [], $columns = [], $title = 'Export', $filename = 'export')
{
  pptx_export_table($rows, [
    'title'    => $title,
    'filename' => $filename,
    'columns'  => $columns,
  ]);
}

function export_table_as_is_pptx($rawRows = [], $headers = [], $title = 'Export', $filename = 'export')
{
  // Convert indexed headers to keyed columns
  $columns = [];
  foreach ($headers as $h) {
    $columns[$h] = $h;
  }
  pptx_export_table($rawRows, [
    'title'    => $title,
    'filename' => $filename,
    'columns'  => $columns,
  ]);
}


// ─────────────────────────────────────────────────────────────────────────────
//  STATIC FILE HELPERS (unchanged from original)
// ─────────────────────────────────────────────────────────────────────────────

function _pptx_mkdir($path)
{
  if (!is_dir($path)) mkdir($path, 0777, true);
}

function _pptx_create_dirs($tmpDir)
{
  $ds = DIRECTORY_SEPARATOR;
  $dirs = [
    $tmpDir,
    $tmpDir . $ds . '_rels',
    $tmpDir . $ds . 'ppt',
    $tmpDir . $ds . 'ppt' . $ds . '_rels',
    $tmpDir . $ds . 'ppt' . $ds . 'slides',
    $tmpDir . $ds . 'ppt' . $ds . 'slides' . $ds . '_rels',
    $tmpDir . $ds . 'ppt' . $ds . 'slideLayouts',
    $tmpDir . $ds . 'ppt' . $ds . 'slideLayouts' . $ds . '_rels',
    $tmpDir . $ds . 'ppt' . $ds . 'slideMasters',
    $tmpDir . $ds . 'ppt' . $ds . 'slideMasters' . $ds . '_rels',
    $tmpDir . $ds . 'ppt' . $ds . 'theme',
    $tmpDir . $ds . 'docProps',
  ];
  foreach ($dirs as $dir) _pptx_mkdir($dir);
}

function _pptx_write_static_files($tmpDir, $slideCount, $title)
{
  $ds = DIRECTORY_SEPARATOR;

  $slideOverrides = '';
  for ($i = 1; $i <= $slideCount; $i++) {
    $slideOverrides .= '<Override PartName="/ppt/slides/slide' . $i . '.xml"
            ContentType="application/vnd.openxmlformats-officedocument.presentationml.slide+xml"/>' . "\n";
  }
  file_put_contents($tmpDir . $ds . '[Content_Types].xml', _pptx_content_types($slideOverrides));
  file_put_contents($tmpDir . $ds . '_rels' . $ds . '.rels', _pptx_rels());

  $sldIdLst = '';
  for ($i = 1; $i <= $slideCount; $i++) {
    $sldIdLst .= '<p:sldId id="' . (255 + $i) . '" r:id="rId' . ($i + 1) . '"/>';
  }
  file_put_contents($tmpDir . $ds . 'ppt' . $ds . 'presentation.xml', _pptx_presentation($sldIdLst));

  $themeRid      = $slideCount + 2;   // ✅ exceeds the highest slide rId (slideCount+1)
  $tblStylesRid  = $slideCount + 3;   // ✅ tableStyles relationship

  $presRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
      <Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1"
      Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideMaster"
      Target="slideMasters/slideMaster1.xml"/>';
  for ($i = 1; $i <= $slideCount; $i++) {
    $presRels .= '<Relationship Id="rId' . ($i + 1) . '"
              Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slide"
              Target="slides/slide' . $i . '.xml"/>';
  }
  $presRels .= '<Relationship Id="rId' . $themeRid . '"
      Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme"
      Target="theme/theme1.xml"/>';
  $presRels .= '<Relationship Id="rId' . $tblStylesRid . '"
      Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/tableStyles"
      Target="tableStyles.xml"/>';
  $presRels .= '</Relationships>';
  file_put_contents($tmpDir . $ds . 'ppt' . $ds . '_rels' . $ds . 'presentation.xml.rels', $presRels);

  file_put_contents($tmpDir . $ds . 'ppt' . $ds . 'tableStyles.xml', _pptx_table_styles());
  file_put_contents($tmpDir . $ds . 'ppt' . $ds . 'theme' . $ds . 'theme1.xml', _pptx_theme());
  file_put_contents($tmpDir . $ds . 'ppt' . $ds . 'slideMasters' . $ds . 'slideMaster1.xml', _pptx_slide_master());
  file_put_contents($tmpDir . $ds . 'ppt' . $ds . 'slideMasters' . $ds . '_rels' . $ds . 'slideMaster1.xml.rels', _pptx_slide_master_rels());
  file_put_contents($tmpDir . $ds . 'ppt' . $ds . 'slideLayouts' . $ds . 'slideLayout1.xml', _pptx_slide_layout());
  file_put_contents($tmpDir . $ds . 'ppt' . $ds . 'slideLayouts' . $ds . '_rels' . $ds . 'slideLayout1.xml.rels', _pptx_slide_layout_rels());
  file_put_contents($tmpDir . $ds . 'docProps' . $ds . 'app.xml',  _pptx_app_xml($slideCount));
  file_put_contents($tmpDir . $ds . 'docProps' . $ds . 'core.xml', _pptx_core_xml($title));
}
function _pptx_table_styles()
{
  // Default "No Style" table-style list. The def GUID matches the
  // <a:tableStyleId> referenced by every table, so PowerPoint can resolve it.
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<a:tblStyleLst xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"
  def="{5C22544A-7EE6-4342-B048-85BDC9FD1C3A}"/>';
}

// function _pptx_zip_and_download($tmpDir, $outFile, $filename)
// {
//   $zip = new ZipArchive();
//   if ($zip->open($outFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
//     die('ERROR: Cannot create ZIP: ' . $outFile);
//   }
//   $files = new RecursiveIteratorIterator(
//     new RecursiveDirectoryIterator($tmpDir, RecursiveDirectoryIterator::SKIP_DOTS),
//     RecursiveIteratorIterator::LEAVES_ONLY
//   );
//   foreach ($files as $file) {
//     if (!$file->isDir()) {
//       $filePath     = $file->getRealPath();
//       $relativePath = str_replace('\\', '/', ltrim(str_replace($tmpDir, '', $filePath), '/\\'));
//       $zip->addFile($filePath, $relativePath);
//     }
//   }
//   $zip->close();

//   while (ob_get_level()) ob_end_clean();
//   header('Content-Type: application/vnd.openxmlformats-officedocument.presentationml.presentation');
//   header('Content-Disposition: attachment; filename="' . $filename . '.pptx"');
//   header('Content-Length: ' . filesize($outFile));
//   header('Cache-Control: max-age=0');
//   readfile($outFile);

//   $files = new RecursiveIteratorIterator(
//     new RecursiveDirectoryIterator($tmpDir, RecursiveDirectoryIterator::SKIP_DOTS),
//     RecursiveIteratorIterator::CHILD_FIRST
//   );
//   foreach ($files as $f) {
//     $f->isDir() ? rmdir($f->getRealPath()) : unlink($f->getRealPath());
//   }
//   rmdir($tmpDir);
//   unlink($outFile);
//   exit;
// }
function _pptx_zip_and_download($tmpDir, $outFile, $filename)
{
  $zip = new ZipArchive();
  if ($zip->open($outFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die('ERROR: Cannot create ZIP: ' . $outFile);
  }
  $it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($tmpDir, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::LEAVES_ONLY
  );
  foreach ($it as $f) {
    if (!$f->isDir()) {
      $fp = $f->getRealPath();
      $rp = str_replace('\\', '/', ltrim(str_replace($tmpDir, '', $fp), '/\\'));
      $zip->addFile($fp, $rp);
    }
  }
  $zip->close();

  // ── Suppress any output + stop the server re-compressing the binary ──────
  @ini_set('zlib.output_compression', '0');
  @ini_set('display_errors', '0');
  error_reporting(0);
  if (function_exists('apache_setenv')) {
    @apache_setenv('no-gzip', '1');
  }

  // Discard everything echoed so far (warnings/notices captured by ob_start)
  while (ob_get_level() > 0) {
    @ob_end_clean();
  }

  // If output already reached the client, refuse to send a corrupt file and name the source.
  $lf = '';
  $ll = 0;
  if (headers_sent($lf, $ll)) {
    header('Content-Type: text/plain; charset=utf-8');
    echo "PPTX aborted: output already sent at FILE=$lf LINE=$ll. ";
    echo "Remove BOM/whitespace before <?php (or a trailing ?>) in that file.";
    @unlink($outFile);
    exit;
  }

  // ── Send the headers, then the bytes ─────────────────────────────────────
  header('Content-Encoding: identity');
  header('Content-Type: application/vnd.openxmlformats-officedocument.presentationml.presentation');
  header('Content-Disposition: attachment; filename="' . $filename . '.pptx"');
  header('Content-Transfer-Encoding: binary');
  header('Content-Length: ' . filesize($outFile));
  header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
  header('Pragma: public');

  readfile($outFile);
  flush();

  // ── Cleanup ──────────────────────────────────────────────────────────────
  $cl = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($tmpDir, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::CHILD_FIRST
  );
  foreach ($cl as $f) {
    $f->isDir() ? rmdir($f->getRealPath()) : unlink($f->getRealPath());
  }
  rmdir($tmpDir);
  @unlink($outFile);
  exit;
}
function _pptx_slide_rels()
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
  <Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1"
      Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideLayout"
      Target="../slideLayouts/slideLayout1.xml"/>
  </Relationships>';
}

function _pptx_content_types($slideOverrides)
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
      <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
      <Default Extension="xml"  ContentType="application/xml"/>
      <Override PartName="/ppt/presentation.xml"
        ContentType="application/vnd.openxmlformats-officedocument.presentationml.presentation.main+xml"/>
      <Override PartName="/ppt/slideMasters/slideMaster1.xml"
        ContentType="application/vnd.openxmlformats-officedocument.presentationml.slideMaster+xml"/>
      <Override PartName="/ppt/slideLayouts/slideLayout1.xml"
        ContentType="application/vnd.openxmlformats-officedocument.presentationml.slideLayout+xml"/>
      <Override PartName="/ppt/theme/theme1.xml"
        ContentType="application/vnd.openxmlformats-officedocument.theme+xml"/>
      <Override PartName="/ppt/tableStyles.xml"
        ContentType="application/vnd.openxmlformats-officedocument.presentationml.tableStyles+xml"/>
      <Override PartName="/docProps/app.xml"
        ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>
      <Override PartName="/docProps/core.xml"
        ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>
      ' . $slideOverrides . '
    </Types>';
}

function _pptx_rels()
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
      <Relationship Id="rId1"
        Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument"
        Target="ppt/presentation.xml"/>
      <Relationship Id="rId2"
        Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties"
        Target="docProps/core.xml"/>
      <Relationship Id="rId3"
        Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties"
        Target="docProps/app.xml"/>
    </Relationships>';
}


function _pptx_presentation($sldIdLst)
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:presentation xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"
                xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"
                xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main"
                saveSubsetFonts="1">
  <p:sldMasterIdLst><p:sldMasterId id="2147483648" r:id="rId1"/></p:sldMasterIdLst>
  <p:sldIdLst>' . $sldIdLst . '</p:sldIdLst>
  <!-- ✅ 16:9 widescreen -->
  <p:sldSz cx="9144000" cy="5143500" type="screen16x9"/>
  <p:notesSz cx="6858000" cy="9144000"/>
</p:presentation>';
}

function _pptx_slide_master()
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <p:sldMaster xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"
                xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"
                xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
      <p:cSld><p:spTree>
        <p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr>
        <p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/>
          <a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr>
      </p:spTree></p:cSld>
      <p:clrMap bg1="lt1" tx1="dk1" bg2="lt2" tx2="dk2"
        accent1="accent1" accent2="accent2" accent3="accent3"
        accent4="accent4" accent5="accent5" accent6="accent6"
        hlink="hlink" folHlink="folHlink"/>
      <p:sldLayoutIdLst><p:sldLayoutId id="2147483649" r:id="rId1"/></p:sldLayoutIdLst>
      <p:txStyles>
        <p:titleStyle><a:lstStyle/></p:titleStyle>
        <p:bodyStyle><a:lstStyle/></p:bodyStyle>
        <p:otherStyle><a:lstStyle/></p:otherStyle>
      </p:txStyles>
    </p:sldMaster>';
}

function _pptx_slide_master_rels()
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
      <Relationship Id="rId1"
        Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideLayout"
        Target="../slideLayouts/slideLayout1.xml"/>
      <Relationship Id="rId2"
        Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme"
        Target="../theme/theme1.xml"/>
    </Relationships>';
}

function _pptx_slide_layout()
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <p:sldLayout xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"
                xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"
                xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main" type="blank">
      <p:cSld name="Blank"><p:spTree>
        <p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr>
        <p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/>
          <a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr>
      </p:spTree></p:cSld>
      <p:clrMapOvr><a:masterClr/></p:clrMapOvr>
    </p:sldLayout>';
}

function _pptx_slide_layout_rels()
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
  <Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1"
      Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideMaster"
      Target="../slideMasters/slideMaster1.xml"/>
  </Relationships>';
}

function _pptx_theme()
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <a:theme xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" name="Office Theme">
      <a:themeElements>
        <a:clrScheme name="Office">
          <a:dk1><a:sysClr lastClr="000000" val="windowText"/></a:dk1>
          <a:lt1><a:sysClr lastClr="FFFFFF" val="window"/></a:lt1>
          <a:dk2><a:srgbClr val="1F3864"/></a:dk2>
          <a:lt2><a:srgbClr val="E7E6E6"/></a:lt2>
          <a:accent1><a:srgbClr val="4472C4"/></a:accent1>
          <a:accent2><a:srgbClr val="ED7D31"/></a:accent2>
          <a:accent3><a:srgbClr val="A9D18E"/></a:accent3>
          <a:accent4><a:srgbClr val="FFC000"/></a:accent4>
          <a:accent5><a:srgbClr val="5B9BD5"/></a:accent5>
          <a:accent6><a:srgbClr val="70AD47"/></a:accent6>
          <a:hlink><a:srgbClr val="0563C1"/></a:hlink>
          <a:folHlink><a:srgbClr val="954F72"/></a:folHlink>
        </a:clrScheme>
        <a:fontScheme name="Office">
          <a:majorFont><a:latin typeface="Calibri Light"/><a:ea typeface=""/><a:cs typeface=""/></a:majorFont>
          <a:minorFont><a:latin typeface="Calibri"/><a:ea typeface=""/><a:cs typeface=""/></a:minorFont>
        </a:fontScheme>
        <a:fmtScheme name="Office">
          <a:fillStyleLst>
            <a:solidFill><a:schemeClr val="phClr"/></a:solidFill>
            <a:solidFill><a:schemeClr val="phClr"/></a:solidFill>
            <a:solidFill><a:schemeClr val="phClr"/></a:solidFill>
          </a:fillStyleLst>
          <a:lnStyleLst>
            <a:ln w="6350"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln>
            <a:ln w="12700"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln>
            <a:ln w="19050"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln>
          </a:lnStyleLst>
          <a:effectStyleLst>
            <a:effectStyle><a:effectLst/></a:effectStyle>
            <a:effectStyle><a:effectLst/></a:effectStyle>
            <a:effectStyle><a:effectLst/></a:effectStyle>
          </a:effectStyleLst>
          <a:bgFillStyleLst>
            <a:solidFill><a:schemeClr val="phClr"/></a:solidFill>
            <a:solidFill><a:schemeClr val="phClr"/></a:solidFill>
            <a:solidFill><a:schemeClr val="phClr"/></a:solidFill>
          </a:bgFillStyleLst>
        </a:fmtScheme>
      </a:themeElements>
    </a:theme>';
}

function _pptx_app_xml($slideCount)
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
  <Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties">
    <Application>Microsoft Office PowerPoint</Application>
    <Slides>' . $slideCount . '</Slides>
  </Properties>';
}

function _pptx_core_xml($title)
{
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <cp:coreProperties
      xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties"
      xmlns:dc="http://purl.org/dc/elements/1.1/"
      xmlns:dcterms="http://purl.org/dc/terms/"
      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
      <dc:title>' . _x($title) . '</dc:title>
      <dc:creator>Dashboard System</dc:creator>
      <dcterms:created xsi:type="dcterms:W3CDTF">' . date('Y-m-d\TH:i:s\Z') . '</dcterms:created>
    </cp:coreProperties>';
}
