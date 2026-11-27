<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Add/Update Group</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/dashhead'); ?>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">

    <style>
        strong {
            font-weight: 500 !important;
        }
        #GroupTable tr td{
            vertical-align: middle;
            text-align: center;
        }
        .bgOrange{
          background: #ff9f00!important;
          border-radius: 5px;
        }
    </style>
</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php $this->load->view('common/dashheader'); ?>
       
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid p-0">
                    <div class="row">
                        <div class="col-12">
                            <div class="topspace-20 ">
                                <div class="projectline" style="position: relative;">
                                    <div class="page-title-box d-flex align-items-center justify-content-between">
                                        <h4 class="mb-0 font-size-18">
                                            Group List
                                        </h4>
                                        <div class="page-title-right">
                                            <ol class="breadcrumb m-0">
                                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url('master/projects') ?>">Group List</a></li>
                                            </ol>
                                        </div>
                                    </div>
                                    <hr class="Projecthr">
                                </div>
                            </div>
                        </div>
                    </div>
                   <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <?php if(!empty($this->session->flashdata('message'))){ ?>
                                    <div class="alert alert-primary alert-dismissable" role="alert">
                                        <?php echo $this->session->flashdata('message'); unset($_SESSION['message']); ?> 
                                    </div> 
                                    <?php  } ?>
                                    <table id="GroupTable" class="datatable table table-striped table-bordered task_table_list">
                                        <thead>
                                            <tr>
                                                <th style="width: 2%">S.No.</th>
                                                <th style="width: 10%">Group Project</th>
                                                <th style="width: 15%">Project Name</th>
                                                <th style="width: 10%">Primary Project</th>
                                                <th style="width: 5%" class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>Group 1</td>
                                                <td>Project 1</td>
                                                <td>Yes</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="color_green mr-2" title="Edit"><i class="fas fa-edit"></i></a>
                                                    <a href="javascript:void(0);" class="color_red" title="Delete"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>Group 1</td>
                                                <td>Project 2</td>
                                                <td>No</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="color_green mr-2" title="Edit"><i class="fas fa-edit"></i></a>
                                                    <a href="javascript:void(0);" class="color_red" title="Delete"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>Group 2</td>
                                                <td>Project 3</td>
                                                <td>Yes</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="color_green mr-2" title="Edit"><i class="fas fa-edit"></i></a>
                                                    <a href="javascript:void(0);" class="color_red" title="Delete"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td>Group 2</td>
                                                <td>Project 3</td>
                                                <td>Yes</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="color_green mr-2" title="Edit"><i class="fas fa-edit"></i></a>
                                                    <a href="javascript:void(0);" class="color_red" title="Delete"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>5</td>
                                                <td>Group 2</td>
                                                <td>Project 3</td>
                                                <td>Yes</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="color_green mr-2" title="Edit"><i class="fas fa-edit"></i></a>
                                                    <a href="javascript:void(0);" class="color_red" title="Delete"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>6</td>
                                                <td>Group 2</td>
                                                <td>Project 3</td>
                                                <td>Yes</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="color_green mr-2" title="Edit"><i class="fas fa-edit"></i></a>
                                                    <a href="javascript:void(0);" class="color_red" title="Delete"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                   </div>
                </div>
            </div>
            <?php $this->load->view('common/dashfooter'); ?>
        </div>
    </div>

    <?php $this->load->view('common/dashfoot'); ?>   
    <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src=" https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
        
    <script type="text/javascript">
        function getDataTableConfig() {
            return {
                paging: true,
                    pagingType: "simple_numbers",
                    searching: true,
                    ordering: true,
                    pageLength: 10,

                    lengthMenu: [5, 10, 25, 50],
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search..",
                        lengthMenu: "Show _MENU_ ",
                    },
                    columnDefs: [{ orderable: false, targets: 0 }],
                    order: [[0, 'asc']],
                    rowGroup: {
                        dataSrc: 1 // Index of the "Group Project" column
                    }
            };
        }

        $(document).ready(function() {
            $('#GroupTable').DataTable($.extend(true, {}, getDataTableConfig(), {
                dom: '<"datatableHeader mb-2 d-flex justify-content-between"f<"headerRight d-flex gap-3"l<"Add-Group-Project">>>rt<"datatableFooter d-flex gap-3 justify-content-between"ip>',
                initComplete: function() {
                   
                    $("div.Add-Group-Project").html('<a href="<?= base_url('master/addGroupProject'); ?>" class="btn btn-raised btn-sm btn-success ml-2" data-placement="bottom" title="Click to add Project"><i class="fas fa-plus"></i> <strong>Add New Group Project </strong></a>'); 
                }
            }));
            function mergeCells(columnIndex) {
                var previous = null;
                var rowspan = 1;

                $('#GroupTable tbody tr').each(function() {
                    var cell = $(this).find("td").eq(columnIndex);

                    if (previous && cell.text() === previous.text()) {
                        rowspan++;
                        previous.attr("rowspan", rowspan);
                        cell.remove();
                    } else {
                        previous = cell;
                        rowspan = 1;
                    }
                });
            }

            mergeCells(1); // Merging "Group Project" column
        });
    </script>
</body>

</html>