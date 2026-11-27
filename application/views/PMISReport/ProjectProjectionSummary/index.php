<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Project Projection Summary</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
    <?php $this->load->view('common/dashhead'); ?>


</head>

<body>
    <?php $this->load->view('common/dashheader'); ?>
    <main class="simhasht-fund-summary-page">
        <div class="page-header-view py-2 mb-3">
            <div class="container-fluid">
                <div class="page-top-title page-header m-0">
                    <h2>Project Projection Summary</h2>
                </div>

            </div>

        </div>


        <div class="container-fluid">

            <div class="card shadow-none rounded-4 simastha-card">
                <div class="card-body p-2 ">
                    <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
                        <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount"
                            aria-expanded="false" aria-controls="collapseFilterCount">
                            <i class="fas fa-search"></i>
                            <span>Filter</span>
                        </a>
                        <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount"
                            data-parent="#accordionSidebarCount">
                            <div class="filter-accordian-content">
                                <div class="counter-dashboard-card form-layout form-group-label">
                                    <div class="review-filter-container">

                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">District</label>
                                                <select name="filter_district_id[]" class="form-control district_select" id="filter_district_id" multiple>
                                                    <?php if (!empty($districtList)): ?>
                                                        <?php foreach ($districtList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->district_id; ?>">
                                                                <?php echo $dataVal->district_name; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Department</label>
                                                <select class="form-control department_select" id="filter_department_id" name="filter_department_id[]" multiple>
                                                    <?php if (!empty($departmentList)): ?>
                                                        <?php foreach ($departmentList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->department_id; ?>">
                                                                <?php echo $dataVal->department; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="review-field mb-3">
                                            <div class="multiple-selection-dropdown">
                                                <label class="font-weight-bold">Agency</label>
                                                <select class="form-control agency_select" id="filter_agency_id" name="filter_agency_id[]" multiple>
                                                    <?php if (!empty($agencyList)): ?>
                                                        <?php foreach ($agencyList as $dataVal): ?>
                                                            <option value="<?php echo $dataVal->agency_id; ?>">
                                                                <?php echo $dataVal->agency; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>

                                                </select>
                                            </div>
                                        </div>


                                        <div class="review-field btn-toolbar mt-4">
                                            <button type="button" id="btnSearch" class="btn btn-primary mr-2" onclick="ProjectProjectionSummaryAjax()">Search</button>
                                            <button type="button" id="btnReset" class="btn btn-secondary" onclick="resetFilters()">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="ProjectProjectionSummaryAjax"></div>
        </div>


        </div>


    </main>

    <?php $this->load->view('common/dashfooter'); ?>
    <?php $this->load->view('common/dashfoot'); ?>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
    <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script> <!-- Init js -->
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/buttons.print.min.js'); ?>"></script>


    <script>
        $(document).ready(function() {

            ProjectProjectionSummaryAjax();
            var dropdownConfigs = {
                '#filter_district_id': 'Select District',
                '#filter_department_id': 'Select Department',
                '#filter_agency_id': 'Select Agency',
                '#agency_id_dept': 'Select Agency',
                '#cost_range': '--Select--',

            };

            $.each(dropdownConfigs, function(selector, placeholder) {
                $(selector).multiselect({
                    includeSelectAllOption: true,
                    enableFiltering: true,
                    enableCaseInsensitiveFiltering: true,
                    buttonWidth: '100%',
                    maxHeight: 250,
                    nonSelectedText: placeholder,
                    buttonText: function(options, select) {
                        if (options.length === 0) {
                            return placeholder;
                        }
                        // Always show count for compact display
                        return options.length + ' selected';
                    }
                });

            });

        });

        function resetFilters() {
            // ── 1. Reset all multiselect dropdowns ────────────────────────
            $('#filter_district_id').multiselect('deselectAll', false);
            $('#filter_district_id').multiselect('updateButtonText');

            $('#filter_department_id').multiselect('deselectAll', false);
            $('#filter_department_id').multiselect('updateButtonText');

            $('#filter_agency_id').multiselect('deselectAll', false);
            $('#filter_agency_id').multiselect('updateButtonText');

            // ── 2. Destroy existing DataTable ─────────────────────────────
            if ($.fn.DataTable.isDataTable('.departmentSectionTable')) {
                $('.departmentSectionTable').DataTable().destroy();
            }

            // ── 3. Reload data with empty filters ─────────────────────────
            ProjectProjectionSummaryAjax();
        }

        function filterData() {
            return {
                filter_district_id: $('#filter_district_id').val(),
                filter_department_id: $('#filter_department_id').val(),
                filter_agency_id: $('#filter_agency_id').val()
            };
        }

        function ProjectProjectionSummaryAjax() {
            loader(1);
            const filters = filterData();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('PMISReport/ProjectProjectionSummary/ProjectProjectionSummaryAjax'); ?>",
                data: filters,
                success: function(response) {
                    $('#ProjectProjectionSummaryAjax').html(response);
                    initDepartmentSectionTable()
                    loader(0);
                }
            })

        }

        // function initDepartmentSectionTable() {
        //     var $table = $('.departmentSectionTable');

        //     if (!$.fn.DataTable.isDataTable($table)) {
        //         $table.DataTable({
        //             pageLength: 25,
        //             scrollX: true,
        //             scrollY: 'calc(100vh - 240px)',
        //             fixedColumns: {
        //                 leftColumns: 5
        //             },
        //             dom: 'Blfrtip',
        //             buttons: [{
        //                 extend: 'excelHtml5',
        //                 text: '<i class="fa fa-file-excel"></i> Export to Excel',
        //                 title: 'Project Progress History Report',

        //                 // ── STEP 1: Read body from DOM, set dummy single header ────
        //                 customizeData: function(data) {
        //                     // Read body directly from DOM (bypasses fixedColumns clone bug)
        //                     var bodyRows = [];
        //                     $table.find('tbody tr').each(function() {
        //                         var rowData = [];
        //                         $(this).find('td').each(function() {
        //                             rowData.push($(this).text().trim());
        //                         });
        //                         if (rowData.length > 0) bodyRows.push(rowData);
        //                     });
        //                     data.body = bodyRows;

        //                     // Dummy single header — we replace this in customize()
        //                     data.header = ['S.No', 'Department', 'Agency', 'Project Name'];
        //                 },

        //                 // ── STEP 2: Replace header rows using real DOM manipulation ──
        //                 customize: function(xlsx) {
        //                     var monthsJson = $('#dynamicMonthData').html();
        //                     var dynamicMonths = monthsJson ? JSON.parse(monthsJson) : [];

        //                     // Spreadsheet XML namespace
        //                     var ns = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        //                     var ws = xlsx.xl.worksheets['sheet1.xml'];

        //                     // ── Helper: 0-based index → Excel column letter ───────────
        //                     function toColLetter(n) {
        //                         var s = '';
        //                         n = n + 1;
        //                         while (n > 0) {
        //                             n--;
        //                             s = String.fromCharCode(65 + (n % 26)) + s;
        //                             n = Math.floor(n / 26);
        //                         }
        //                         return s;
        //                     }

        //                     // ── Helper: create <c r="A2" t="inlineStr"><is><t>val</t></is></c>
        //                     function makeCell(colLetter, rowNum, value) {
        //                         var c = ws.createElementNS(ns, 'c');
        //                         c.setAttribute('r', colLetter + rowNum);
        //                         c.setAttribute('t', 'inlineStr');
        //                         var is = ws.createElementNS(ns, 'is');
        //                         var t = ws.createElementNS(ns, 't');
        //                         t.textContent = String(value);
        //                         is.appendChild(t);
        //                         c.appendChild(is);
        //                         return c;
        //                     }

        //                     // ── Helper: find a node by localName recursively ──────────
        //                     function findNode(parent, localName) {
        //                         for (var i = 0; i < parent.childNodes.length; i++) {
        //                             var n = parent.childNodes[i];
        //                             if (n.localName === localName) return n;
        //                             var f = findNode(n, localName);
        //                             if (f) return f;
        //                         }
        //                         return null;
        //                     }

        //                     var sheetData = findNode(ws, 'sheetData');
        //                     if (!sheetData) return;

        //                     // ── 1. Remove dummy header row (r="2") ────────────────────
        //                     var toRemove = [];
        //                     for (var i = 0; i < sheetData.childNodes.length; i++) {
        //                         var node = sheetData.childNodes[i];
        //                         if (node.localName === 'row' && node.getAttribute('r') === '2') {
        //                             toRemove.push(node);
        //                         }
        //                     }
        //                     toRemove.forEach(function(n) {
        //                         sheetData.removeChild(n);
        //                     });

        //                     // ── 2. Shift all data rows down by 2 (3→5, 4→6 ... wait)
        //                     //    Currently: row1=title, row3=data1, row4=data2...
        //                     //    We need:   row1=title, row2=months, row3=actual/exp, row4=data1...
        //                     //    So shift:  row3→row4, row4→row5 ... (shift by +1)
        //                     var dataRows = [];
        //                     for (var i = 0; i < sheetData.childNodes.length; i++) {
        //                         var node = sheetData.childNodes[i];
        //                         if (node.localName === 'row') {
        //                             var r = parseInt(node.getAttribute('r'));
        //                             if (r >= 3) dataRows.push({
        //                                 node: node,
        //                                 r: r
        //                             });
        //                         }
        //                     }
        //                     // Reverse order to avoid row number collision during shift
        //                     dataRows.reverse().forEach(function(item) {
        //                         var newR = item.r + 1;
        //                         item.node.setAttribute('r', newR);
        //                         // Update each cell reference inside the row
        //                         for (var j = 0; j < item.node.childNodes.length; j++) {
        //                             var cell = item.node.childNodes[j];
        //                             if (cell.localName === 'c') {
        //                                 var ref = cell.getAttribute('r');
        //                                 cell.setAttribute('r', ref.replace(/\d+$/, newR));
        //                             }
        //                         }
        //                     });

        //                     // ── 3. Build Row 2 — Month names ─────────────────────────
        //                     var fixedLabels = ['S.No', 'Department', 'Agency', 'Project Name'];
        //                     var row2 = ws.createElementNS(ns, 'row');
        //                     row2.setAttribute('r', '2');

        //                     fixedLabels.forEach(function(label, i) {
        //                         row2.appendChild(makeCell(toColLetter(i), 2, label));
        //                     });
        //                     dynamicMonths.forEach(function(mName, mi) {
        //                         // Month name appears in BOTH actual & expected columns
        //                         row2.appendChild(makeCell(toColLetter(4 + mi * 2), 2, mName));
        //                         row2.appendChild(makeCell(toColLetter(4 + mi * 2 + 1), 2, mName));
        //                     });

        //                     // ── 4. Build Row 3 — Actual / Expected labels ─────────────
        //                     var row3 = ws.createElementNS(ns, 'row');
        //                     row3.setAttribute('r', '3');

        //                     fixedLabels.forEach(function(label, i) {
        //                         row3.appendChild(makeCell(toColLetter(i), 3, ''));
        //                     });
        //                     dynamicMonths.forEach(function(mName, mi) {
        //                         row3.appendChild(makeCell(toColLetter(4 + mi * 2), 3, 'Actual (%)'));
        //                         row3.appendChild(makeCell(toColLetter(4 + mi * 2 + 1), 3, 'Expected (%)'));
        //                     });

        //                     // ── 5. Insert rows 2 & 3 before the first data row (row 4) ─
        //                     var insertBefore = null;
        //                     for (var i = 0; i < sheetData.childNodes.length; i++) {
        //                         var node = sheetData.childNodes[i];
        //                         if (node.localName === 'row' && node.getAttribute('r') === '4') {
        //                             insertBefore = node;
        //                             break;
        //                         }
        //                     }

        //                     if (insertBefore) {
        //                         sheetData.insertBefore(row3, insertBefore);
        //                         sheetData.insertBefore(row2, row3);
        //                     } else {
        //                         sheetData.appendChild(row2);
        //                         sheetData.appendChild(row3);
        //                     }
        //                 }
        //             }]
        //         });
        //     } else {
        //         $table.DataTable().columns.adjust().draw(false);
        //     }
        // }

        function initDepartmentSectionTable() {
            var $table = $('.departmentSectionTable');

            // ── Guard: table must exist in DOM ────────────────────────────
            if ($table.length === 0) {
                // console.warn('departmentSectionTable: table not found in DOM');
                return;
            }

            // ── Guard: table must have at least one column ────────────────
            var actualColCount = $table.find('thead tr:first th').length;
            if (actualColCount === 0) {
                // console.warn('departmentSectionTable: no columns found, skipping init');
                return;
            }

            // console.log('departmentSectionTable: actual column count =', actualColCount);

            // ── Safe leftColumns: never exceed actual column count ────────
            var fixedLeft = Math.min(5, actualColCount - 1); // max 4 fixed left cols

            // ── Destroy if already initialized ───────────────────────────
            if ($.fn.DataTable.isDataTable($table)) {
                $table.DataTable().destroy();
                $table.find('thead, tbody').css('transform', ''); // clear fixedColumns artifacts
            }

            // ── Init DataTable ────────────────────────────────────────────
            $table.DataTable({
                pageLength: 25,
                scrollX: true,
                scrollY: 'calc(100vh - 240px)',
                scrollCollapse: true, // ✅ prevents blank space when few rows
                autoWidth: false, // ✅ prevents column width calculation bugs

                // ✅ Only apply fixedColumns if we have enough columns
                fixedColumns: actualColCount > fixedLeft ? {
                    leftColumns: fixedLeft
                } : false,

                dom: 'Blfrtip',
                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> Export to Excel',
                    title: 'Project Progress History Report',

                    // ── STEP 1: Read body from DOM ────────────────────────
                    customizeData: function(data) {
                        var bodyRows = [];

                        $table.find('tbody tr').each(function() {
                            var rowData = [];
                            $(this).find('td').each(function() {
                                rowData.push($(this).text().trim());
                            });
                            if (rowData.length > 0) bodyRows.push(rowData);
                        });

                        data.body = bodyRows;
                        data.header = ['S.No', 'Department', 'Agency', 'Project Name'];
                    },

                    // ── STEP 2: Build multi-row header in Excel ───────────
                    customize: function(xlsx) {
                        var monthsJson = $('#dynamicMonthData').html();
                        var dynamicMonths = [];

                        // ✅ Safe JSON parse
                        try {
                            dynamicMonths = monthsJson ? JSON.parse(monthsJson) : [];
                        } catch (e) {
                            console.error('dynamicMonthData JSON parse error:', e);
                        }

                        var ns = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
                        var ws = xlsx.xl.worksheets['sheet1.xml'];

                        // ── Helper: index → Excel column letter ───────────
                        function toColLetter(n) {
                            var s = '';
                            n = n + 1;
                            while (n > 0) {
                                n--;
                                s = String.fromCharCode(65 + (n % 26)) + s;
                                n = Math.floor(n / 26);
                            }
                            return s;
                        }

                        // ── Helper: create cell element ───────────────────
                        function makeCell(colLetter, rowNum, value) {
                            var c = ws.createElementNS(ns, 'c');
                            c.setAttribute('r', colLetter + rowNum);
                            c.setAttribute('t', 'inlineStr');
                            var is = ws.createElementNS(ns, 'is');
                            var t = ws.createElementNS(ns, 't');
                            t.textContent = String(value == null ? '' : value);
                            is.appendChild(t);
                            c.appendChild(is);
                            return c;
                        }

                        // ── Helper: find node by localName ────────────────
                        function findNode(parent, localName) {
                            for (var i = 0; i < parent.childNodes.length; i++) {
                                var n = parent.childNodes[i];
                                if (n.localName === localName) return n;
                                var f = findNode(n, localName);
                                if (f) return f;
                            }
                            return null;
                        }

                        var sheetData = findNode(ws, 'sheetData');
                        if (!sheetData) {
                            console.error('sheetData not found in xlsx');
                            return;
                        }

                        // ── 1. Remove dummy header row (r="2") ───────────
                        var toRemove = [];
                        for (var i = 0; i < sheetData.childNodes.length; i++) {
                            var node = sheetData.childNodes[i];
                            if (node.localName === 'row' && node.getAttribute('r') === '2') {
                                toRemove.push(node);
                            }
                        }
                        toRemove.forEach(function(n) {
                            sheetData.removeChild(n);
                        });

                        // ── 2. Shift data rows down by +1 (row3→4, row4→5)
                        var dataRows = [];
                        for (var i = 0; i < sheetData.childNodes.length; i++) {
                            var node = sheetData.childNodes[i];
                            if (node.localName === 'row') {
                                var r = parseInt(node.getAttribute('r'));
                                if (r >= 3) dataRows.push({
                                    node: node,
                                    r: r
                                });
                            }
                        }
                        dataRows.reverse().forEach(function(item) {
                            var newR = item.r + 1;
                            item.node.setAttribute('r', String(newR));
                            for (var j = 0; j < item.node.childNodes.length; j++) {
                                var cell = item.node.childNodes[j];
                                if (cell.localName === 'c') {
                                    var ref = cell.getAttribute('r');
                                    if (ref) cell.setAttribute('r', ref.replace(/\d+$/, String(newR)));
                                }
                            }
                        });

                        // ── 3. Build Row 2 — Month names ──────────────────
                        var fixedLabels = ['S.No', 'Department', 'Agency', 'Project Name'];
                        var row2 = ws.createElementNS(ns, 'row');
                        row2.setAttribute('r', '2');

                        fixedLabels.forEach(function(label, i) {
                            row2.appendChild(makeCell(toColLetter(i), 2, label));
                        });
                        dynamicMonths.forEach(function(mName, mi) {
                            row2.appendChild(makeCell(toColLetter(4 + mi * 2), 2, mName));
                            row2.appendChild(makeCell(toColLetter(4 + mi * 2 + 1), 2, mName));
                        });

                        // ── 4. Build Row 3 — Actual/Expected labels ───────
                        var row3 = ws.createElementNS(ns, 'row');
                        row3.setAttribute('r', '3');

                        fixedLabels.forEach(function(label, i) {
                            row3.appendChild(makeCell(toColLetter(i), 3, ''));
                        });
                        dynamicMonths.forEach(function(mName, mi) {
                            row3.appendChild(makeCell(toColLetter(4 + mi * 2), 3, 'Actual (%)'));
                            row3.appendChild(makeCell(toColLetter(4 + mi * 2 + 1), 3, 'Expected (%)'));
                        });

                        // ── 5. Insert rows 2 & 3 before row 4 ────────────
                        var insertBefore = null;
                        for (var i = 0; i < sheetData.childNodes.length; i++) {
                            var node = sheetData.childNodes[i];
                            if (node.localName === 'row' && node.getAttribute('r') === '4') {
                                insertBefore = node;
                                break;
                            }
                        }

                        if (insertBefore) {
                            sheetData.insertBefore(row3, insertBefore);
                            sheetData.insertBefore(row2, row3);
                        } else {
                            sheetData.appendChild(row2);
                            sheetData.appendChild(row3);
                        }
                    }
                }]
            });
        }
    </script>


</body>

</html>