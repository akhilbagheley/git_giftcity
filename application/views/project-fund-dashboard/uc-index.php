<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Utilization Certificate</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- DataTables CSS -->
  <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/buttons.dataTables.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/glightbox.min.css'); ?>" rel="stylesheet" />
  <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>

  <style>
    .budget-chart-scroll {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
}

    #BudgetTypeChart {
        min-width: 1400px;
    }
  </style>

</head>

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header flex-direction-sm-column m-0">
          <h2>Utilization Certificate</h2>
          <div class="btn-toolbar">
            <div class="cm-dashboard-layout ">
              <div class="cm_data_filter uc_dashboard_switch_btn">
                <div class="switches-container switcher_btn_filter">
                  <input type="radio" id="switch1" value="223" name="switchGroup1" />
                  <input type="radio" id="switch2" value="" name="switchGroup1" checked />
                  <input type="radio" id="switch3" value="0" name="switchGroup1" />
                  <label for="switch1">Simhasth Fund</label>
                  <label for="switch2">All</label>
                  <label for="switch3">Other Fund</label>
                  <div class="switch-wrapper">
                    <div class="switch">
                      <div>Simhasth Fund</div>
                      <div>All</div>
                      <div>Other Fund</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>


    <div class="container-fluid">

      <!-- <div class="card shadow-none rounded-4 simastha-card mb-3"></div> -->
      <div class="main-body-content">

        <div class="card shadow-none rounded-4 simastha-card mb-3">
          <div class="card-body p-2">
            <div class="accordion filter-accordian dark-accordian-title" id="accordionSidebarCount">
              <a class="accordian-btn collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseFilterCount" aria-expanded="false" aria-controls="collapseFilterCount">
                <i class="fas fa-search"></i>
                <span>Search</span>
              </a>
              <div id="collapseFilterCount" class="collapse" aria-labelledby="headingFilterCount" data-parent="#accordionSidebarCount">
                <div class="filter-accordian-content">
                  <div class="counter-dashboard-card form-layout form-group-label">
                    <div class="row">
                      <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group">
                          <label for="department_id"><?= $this->lang->line('department') ?>/<?= $this->lang->line('agency') ?></label>
                          <div class="multiple-selection-dropdown">
                            <select class="form-control filter-field" id="department_id" name="department_id">
                              <?php if (!empty($department_agencies)) { ?>
                                <option value=""><?= $this->lang->line('department') ?></option>
                                <?php foreach ($department_agencies as $dptVal) { ?>
                                  <option value="<?php echo $dptVal->agency_id; ?>">
                                    <?php echo $dptVal->agency_name; ?></option>
                              <?php }
                              } ?>
                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-3 col-sm-4 col-12">
                        <div class="form-group">
                          <label for="project_id"><?= $this->lang->line('project') ?></label>
                          <div class="multiple-selection-dropdown">
                            <select class="form-control filter-field" id="project_id" name="project_id">
                              <?php if (!empty($project_data)) { ?>
                                <option value=""><?= $this->lang->line('project') ?></option>
                                <?php foreach ($project_data as $projectData) { ?>
                                  <option value="<?php echo $projectData->project_id; ?>">
                                    <?php echo $projectData->project_title; ?></option>
                              <?php }
                              } ?>
                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="divisional_committee_approval">Divisional Committee Approval</label>
                          <select name="divisional_committee_approval" id="divisional_committee_approval" class="form-control lastUpdatedFilters">
                            <option value="">--Select--</option>
                            <option value="SFC">SFC</option>
                            <option value="PSC">PSC</option>
                            <option value="EFC">EFC</option>&gt;
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="committee_approval">CS Committee Approved</label>
                          <select name="committee_approval" id="committee_approval" class="form-control">
                            <option value="">--Select--</option>
                            <option value="1">Yes</option>
                            <option value="2">Pending</option>
                            <option value="3">Not Required</option>

                          </select>
                        </div>
                      </div>

                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="mantri_approval">Mantri Parishad Approved</label>
                          <select name="mantri_approval" id="mantri_approval" class="form-control">
                            <option value="">--Select--</option>
                            <option value="1">Yes</option>
                            <option value="2">Pending</option>
                            <option value="3">Not Required</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-3 col-sm-4 col-12 ">
                        <div class="form-group">
                          <label for="sfc_efc_psc_approvals">SFC/EFC/PSC Status</label>
                          <select name="sfc_efc_psc_approvals" id="sfc_efc_psc_approvals" class="form-control lastUpdatedFilters">
                            <option value="">--Select--</option>
                            <option value="1">Completed</option>
                            <option value="2">Pending</option>
                            <option value="3">Not Required</option>
                          </select>
                        </div>
                      </div>


                      <div class="col-lg-12 col-12">
                        <div class="form-group btn-toolbar filter-form-btn mt-0 justify-content-end">
                          <button type="button" class="btn btn-primary" id="seachFilter">Search</button>
                          <button type="button" class="btn btn-secondary" onclick="location.reload();"><?= $this->lang->line('clear') ?></button>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card shadow rounded-4 border-none">
          <div class="card-body zoom-content p-1 monitoring-list-view">
            <?php if (!empty($this->session->flashdata('message'))) { ?>
              <div class="alert alert-primary alert-dismissable" role="alert">
                <?php echo $this->session->flashdata('message');
                unset($_SESSION['message']); ?>
              </div>
            <?php  } ?>
            <!-- #region -->

            <div class="table-responsive table-grid-view mobile-table-view" id="ajaxDataTableRecord">

            </div>

          </div>

        </div>
      </div>
    </div>
  </main>


  <!-- MODAL: Add Ispection Report -->
  <div class="modal simastha-modal fade" id="ucDetailsModal" tabindex="-1" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="FuncUCModalLabel">UC Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>

        <div class="modal-body" id="uc_details_body">

        </div>
      </div>
    </div>
  </div>




  <?php $this->load->view('common/dashfooter'); ?>
  <!-- JAVASCRIPT -->
  <?php $this->load->view('common/dashfoot'); ?>
  <!-- DataTables JS -->
  <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
  <!-- DataTables Buttons extension -->
  <script src="<?= base_url('new_assets/js/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/jszip.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/pdfmake.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/vfs_fonts.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/buttons.html5.min.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/tasklist.init.js'); ?>"></script>
  <script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/glightbox.min.js'); ?>"></script>

  <!-- Smooth Count Animation -->
  <script>
    function ucUploadList(statusFilter = '') {
      $('#page-loader').fadeIn();
      var department_id = $('#department_id').val();
      var project_id = $('#project_id').val();
      var divisional_committee_approval = $('#divisional_committee_approval').val();
      var committee_approval = $('#committee_approval').val();
      var mantri_approval = $('#mantri_approval').val();
      var sfc_efc_psc_approvals = $('#sfc_efc_psc_approvals').val();
      var searchType = $('input[name="switchGroup1"]:checked').val();

      $.ajax({
        url: "<?= base_url('ProjectFundDashboard/Utilizationcertificatelist') ?>",
        type: "POST",
        data: {
          department_id: department_id,
          project_id: project_id,
          searchType: searchType,
          divisional_committee_approval: divisional_committee_approval,
          committee_approval: committee_approval,
          mantri_approval: mantri_approval,
          sfc_efc_psc_approvals: sfc_efc_psc_approvals,

        },
        success: function(response) {
          // Destroy old DataTable if exists
          if ($.fn.DataTable.isDataTable('#demandProcessUCTable')) {
            $('#demandProcessUCTable').DataTable().destroy();
          }
          // Inject response HTML into container
          $('#ajaxDataTableRecord').html(response);

          $('#demandProcessUCTable').DataTable({
            // Optional: You can add your DataTable options here, for example:
            "paging": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "lengthChange": true,
            // Add more options as needed
            dom: 'Bfrtip', // Buttons position
            buttons: [{
              extend: 'excelHtml5',
              text: 'Export to Excel',
              title: 'Demand_Process_UC'
            }]
          });
          // Hide loader after data load
          $('#page-loader').fadeOut('slow');

          // Initialize DataTable
        },
        error: function(xhr, status, error) {
          console.log("Error: ", error);
          $('#ajaxDataTableRecord').html("<div class='alert alert-danger'>Unable to load data.</div>");
          $('#page-loader').fadeOut('slow');
        }
      });
    }

    $(document).ready(function() {


      var dropdownConfigs = {
        '#department_id': 'Select',
        '#project_id': 'Select',
      };
      $.each(dropdownConfigs, function(id, placeholder) {
        $(id).multiselect({
          includeSelectAllOption: true,
          enableFiltering: true,
          buttonWidth: "100%",
          nonSelectedText: placeholder,
        });
      });
      $('input[name="switchGroup1"]').on('change', function() {
        ucUploadList(); // call your function with that value
      });

      ucUploadList();
    });


    $(document).on('click', '#seachFilter', function() {
      // Function call
      ucUploadList();
    });

    $(document).on('click', '.uc-count', function() {
      var projectId = $(this).data('projectid');
      $('#ucDetailsModal').modal('show');
      $('#uc_details_body').html('<p class="text-center">Loading...</p>');

      $.ajax({
        url: '<?= base_url("ProjectFundDashboard/getProjectWiseUCDetails") ?>', // Controller URL
        type: 'POST',
        data: {
          projectId: projectId
        },
        success: function(response) {
          $('#uc_details_body').html(response);
        },
        error: function() {
          $('#uc_details_body').html('<p class="text-danger text-center">Error loading data</p>');
        }
      });
    });
  </script>


  <script>
    // function renderDemandChart(totalDemand, totalProcess, totalPending) {

    //   var demandOptions = {
    //     chart: {
    //       type: 'pie',
    //       height: 300, // Aap yahan apni pasand ke hisab se value (e.g., 300, 400) de sakte hain
    //       toolbar: {
    //         show: true
    //       }
    //     },
    //     series: [totalDemand, totalProcess, totalPending],
    //     labels: ['Demand', 'Processed', 'Pending'],
    //     colors: ['#1e88e5', '#2e7d32', '#d32f2f'],

    //     dataLabels: {
    //       formatter: function(val, opts) {
    //         let amount = opts.w.config.series[opts.seriesIndex];
    //         return '₹ ' + amount.toLocaleString('en-IN');
    //       }
    //     },

    //     tooltip: {
    //       y: {
    //         formatter: function(value) {
    //           return '₹ ' + value.toLocaleString('en-IN');
    //         }
    //       }
    //     },

    //     legend: {
    //       position: 'bottom',
    //       formatter: function(seriesName, opts) {
    //         let amount = opts.w.globals.series[opts.seriesIndex];
    //         return seriesName + ' - ₹ ' + amount.toLocaleString('en-IN');
    //       }
    //     }
    //   };

    //   // Purana chart destroy kare (AJAX reload ke liye important)
    //   if (window.demandChartObj) {
    //     window.demandChartObj.destroy();
    //   }

    //   window.demandChartObj = new ApexCharts(
    //     document.querySelector("#demandChart"),
    //     demandOptions
    //   );

    //   window.demandChartObj.render();
    // }

    function renderDemandChart(totalDemand, totalProcess, totalPending) {
    var demandOptions = {
      chart: {
        type: 'pie',
        height: 300,
        toolbar: {
          show: true
        }
      },

      series: [totalDemand, totalProcess, totalPending],
      labels: ['Demand', 'Processed', 'Pending'],
      colors: ['#1e88e5', '#2e7d32', '#d32f2f'],

      dataLabels: {
        enabled: true,
        style: {
          colors: ['#000'] // label/value color black
        },
        formatter: function (val, opts) {
          let amount = opts.w.config.series[opts.seriesIndex];
          return '₹ ' + amount.toLocaleString('en-IN');
        },
        dropShadow: {
          enabled: true
        }
      },

      tooltip: {
        y: {
          formatter: function (value) {
            return '₹ ' + value.toLocaleString('en-IN');
          }
        }
      },

    legend: {
      position: 'bottom',
      fontSize: window.innerWidth <= 768 ? '12px' : '14px',
      labels: {
        colors: '#000'
      },
      formatter: function (seriesName, opts) {
        if (window.innerWidth <= 768) {
          return seriesName;
        }

        let amount = opts.w.globals.series[opts.seriesIndex];
        return seriesName + ' - ₹ ' + amount.toLocaleString('en-IN');
      }
    },

    plotOptions: {
      pie: {
        dataLabels: {
          offset: -10
        }
      }
    },

    responsive: [
      {
        breakpoint: 768,
        options: {
          chart: {
            height: 380
          },
          legend: {
            position: 'bottom',
            fontSize: '12px'
          }
        }
      }
    ]
  };

  if (window.demandChartObj) {
    window.demandChartObj.destroy();
  }

  window.demandChartObj = new ApexCharts(
    document.querySelector("#demandChart"),
    demandOptions
  );

  window.demandChartObj.render();
}


    // function renderUtilisationChart(totalUCReceived, totalUCPending) {

    //   if (window.utilisationChartObj) {
    //     window.utilisationChartObj.destroy();
    //   }

    //   var utilisationOptions = {
    //     chart: {
    //       type: 'pie',
    //       height: 300, // Aap yahan apni pasand ke hisab se value (e.g., 300, 400) de sakte hain
    //       toolbar: {
    //         show: true
    //       }
    //     },

    //     series: [totalUCReceived, totalUCPending],
    //     labels: ['Received', 'Pending'],
    //     colors: ['#aecc34', '#d32f2f'],

    //     dataLabels: {
    //       formatter: function(val, opts) {
    //         let amount = opts.w.config.series[opts.seriesIndex];
    //         return '₹ ' + amount.toLocaleString('en-IN');
    //       }
    //     },

    //     tooltip: {
    //       y: {
    //         formatter: function(value) {
    //           return '₹ ' + value.toLocaleString('en-IN');
    //         }
    //       }
    //     },

    //     legend: {
    //       position: 'bottom',
    //       formatter: function(seriesName, opts) {
    //         let amount = opts.w.globals.series[opts.seriesIndex];
    //         return seriesName + ' - ₹ ' + amount.toLocaleString('en-IN');
    //       }
    //     }
    //   };

    //   window.utilisationChartObj = new ApexCharts(document.querySelector("#utilisationChart"), utilisationOptions);
    //   window.utilisationChartObj.render();
    // }


    function renderUtilisationChart(totalUCReceived, totalUCPending) {
    const isMobile = window.innerWidth <= 768;

    if (window.utilisationChartObj) {
        window.utilisationChartObj.destroy();
    }

    var utilisationOptions = {
        chart: {
            type: 'pie',
            height: 300,
            toolbar: {
                show: true
            }
        },

        series: [totalUCReceived, totalUCPending],
        labels: ['Received', 'Pending'],
        colors: ['#aecc34', '#d32f2f'],

        dataLabels: {
            enabled: true,
            style: {
                colors: ['#000']
            },
            formatter: function(val, opts) {
                let amount = opts.w.config.series[opts.seriesIndex];
                return '₹ ' + amount.toLocaleString('en-IN');
            }
        },

        tooltip: {
            y: {
                formatter: function(value) {
                    return '₹ ' + value.toLocaleString('en-IN');
                }
            }
        },

        legend: {
            position: 'bottom',
            fontSize: isMobile ? '12px' : '14px',
            labels: {
                colors: '#000'
            },
            formatter: function(seriesName, opts) {
                if (isMobile) {
                    return seriesName; // mobile: only label
                }

                let amount = opts.w.globals.series[opts.seriesIndex];
                return seriesName + ' - ₹ ' + amount.toLocaleString('en-IN'); // desktop
            }
        }
    };

    window.utilisationChartObj = new ApexCharts(
        document.querySelector("#utilisationChart"),
        utilisationOptions
    );

    window.utilisationChartObj.render();
}

//   function renderBudgetTypeChart(categories, sanctionData, demandData, processData, ucData) {
//     // Purane chart instance ko destroy karna
//     if (window.fundChartObj) {
//         window.fundChartObj.destroy();
//     }

//     // Console mein check karein ki data sahi format mein hai ya nahi
//     console.log("Categories:", categories);
//     console.log("Sanction:", sanctionData);

//     var options = {
//         chart: {
//             type: 'bar',
            
//             height: 300, // Height thodi badha di hai taaki 4 bars clear dikhein
//             toolbar: { show: true }
//         },
//         plotOptions: {
//             bar: {
//                 horizontal: false,
//                 borderRadius: 4,
//                 barHeight: '80%', // Bars ke beech ka gap manage karne ke liye
//                 dataLabels: {
//                     position: 'top'
//                 }
//             }
//         },
//         series: [
//             { name: 'Sanction', data: sanctionData },
//             { name: 'Demand', data: demandData },
//             { name: 'Processed', data: processData },
//             { name: 'UC Uploaded', data: ucData }
//         ],
//         xaxis: {
//             categories: categories,
//             labels: {
//                 formatter: function(val) {
//                     return typeof formatAmount === 'function' ? formatAmount(val) : val;
//                 }
//             }
//         },
//         dataLabels: {
//             enabled: true,
//             offsetX: 35, // Bar ke aage dikhane ke liye
//             style: {
//                 fontSize: '11px',
//                 colors: ['#304758']
//             },
//             formatter: function(val) {
//                 return (val > 0 && typeof formatAmount === 'function') ? formatAmount(val) : val;
//             }
//         },
//         legend: { position: 'top' },
//         colors: ['#1e88e5', '#04ff00ff', '#0f0be0ff', '#43a047'],
//         tooltip: {
//             y: {
//                 formatter: function(val) {
//                     return '₹ ' + (typeof formatAmount === 'function' ? formatAmount(val) : val);
//                 }
//             }
//         }
//     };

//     // Chart render karna
//     var chartElement = document.querySelector("#BudgetTypeChart");
//     if (chartElement) {
//         window.fundChartObj = new ApexCharts(chartElement, options);
//         window.fundChartObj.render();
//     } else {
//         console.error("Element #BudgetTypeChart nahi mila!");
//     }
// }

function renderBudgetTypeChart(categories, sanctionData, demandData, processData, ucData) {
    // destroy old chart
    if (window.fundChartObj) {
        window.fundChartObj.destroy();
        window.fundChartObj = null;
    }

    const chartElement = document.querySelector("#BudgetTypeChart");
    if (!chartElement) {
        console.error("Element #BudgetTypeChart nahi mila!");
        return;
    }

    // clear old html
    chartElement.innerHTML = "";

    // combine + sort by sanction
    let list = [];
    for (let i = 0; i < categories.length; i++) {
        list.push({
            category: categories[i],
            sanction: Number(sanctionData[i]) || 0,
            demand: Number(demandData[i]) || 0,
            process: Number(processData[i]) || 0,
            uc: Number(ucData[i]) || 0
        });
    }

    list.sort((a, b) => b.sanction - a.sanction);

    const sortedCategories = list.map(item => item.category);
    const sortedSanction = list.map(item => item.sanction);
    const sortedDemand = list.map(item => item.demand);
    const sortedProcess = list.map(item => item.process);
    const sortedUc = list.map(item => item.uc);

    // fixed large width so categories don't squeeze
    const dynamicWidth = Math.max(sortedCategories.length * 220, 1600);

    const options = {
        series: [
            { name: 'Sanction', data: sortedSanction },
            { name: 'Demand', data: sortedDemand },
            { name: 'Processed', data: sortedProcess },
            { name: 'UC Uploaded', data: sortedUc }
        ],
        chart: {
            type: 'bar',
            height: 430,
            width: dynamicWidth,
            toolbar: { show: true }
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '50%',
                borderRadius: 4,
                dataLabels: {
                    position: 'top'
                }
            }
        },
        dataLabels: {
            enabled: true,
            enabledOnSeries: [0], // only sanction
            offsetY: -20,
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                colors: ['#304758']
            },
            formatter: function(val) {
                if (!val || val === 0) return '';
                return typeof formatAmount === 'function'
                    ? formatAmount(val) + ' Cr'
                    : val + ' Cr';
            }
        },
        xaxis: {
            categories: sortedCategories,
            labels: {
                rotate: -35,
                hideOverlappingLabels: false,
                trim: false,
                style: {
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            title: {
                text: 'Amount (in Crores)'
            }
        },
        legend: {
            position: 'top',
            horizontalAlign: 'center'
        },
        colors: ['#1e88e5', '#04ff00', '#0f0be0', '#43a047'],
        tooltip: {
            shared: true,
            intersect: false,
            y: {
                formatter: function(val) {
                    return '₹ ' + (typeof formatAmount === 'function' ? formatAmount(val) : val) + ' Cr';
                }
            }
        },
        grid: {
            padding: {
                top: 40,
                right: 20,
                left: 20,
                bottom: 20
            }
        }
    };

    window.fundChartObj = new ApexCharts(chartElement, options);
    window.fundChartObj.render();
}


 function formatAmount(value) {
      if (value >= 10000000) {
        return (value / 10000000).toFixed(2) + ' Cr';
      } else if (value >= 100000) {
        return (value / 100000).toFixed(2) + ' L';
      } else if (value >= 1000) {
        return (value / 1000).toFixed(2) + ' K';
      } else {
        return value;
      }
    }
  </script>


</body>

</html>