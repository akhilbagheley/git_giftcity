<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Training Manual/Category - Simhasth Ujjain PMIS Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/admin-component/adminCssLinks'); ?>
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />


<body>
    <!-- Top Headerbar -->
    <?php $this->load->view('common/admin-component/top-bar'); ?>
    <!-- Sidebar -->
    <?php $this->load->view('common/admin-component/sidebar'); ?>
    <!-- Main Content -->
    <main class="main">
        <div class="main-content">
             <!-- Page Header -->
            <div class="page-header page-top-header"> 
                    <h1 class="page-title">Training Manual</h1> 
            </div>
              
            <div class="card">
                <div class="card-body">
                    <form id="agency_form" class="outer-repeater form-layout" method="POST">
                        <input type="hidden" class="txt_csrfname" name="ci_csrf_token" value="<?= $this->security->get_csrf_hash(); ?>">
                        <input type="hidden" name="id" id="category_id">
                        <div class="row">
                            <div class="col-lg-6 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Category Name</label>
                                    <input class="form-control" type="text" name="category_name" id="category_name" placeholder="Enter Category Name">
                                    <span id="error_category_name" class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Sequence</label>
                                    <input class="form-control" type="number" name="sequence" id="sequence_name" placeholder="Enter Sequence">
                                    <span id="error_sequence" class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Status</label> 
                                        <div class="switch-field switch-btn">
                                            <input type="radio" id="active" name="category_status" value="1" checked>
                                            <label for="active">Active</label>
                                            <input type="radio" id="inactive" name="category_status" value="0">
                                            <label for="inactive">Inactive</label>
                                        </div>
                                        <span id="error_category_status" class="text-danger"></span> 
                                </div>
                            </div>

                        </div>
                        <div class="btn-toolbar justify-content-end">
                            <img id="load_icon" src="<?= base_url('assets/public/loading_icon.gif'); ?>" style="display:none;">
                            <input id="insert_category" class="btn btn-primary" type="submit" value="Save Category">
                        </div>
                    </form>
                </div>
            </div>

            <div class="list-master-view">
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">Training Manual/Category List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">
                            <table id="agency" class="table table-striped table-bordered">
                                <thead class="header-light">
                                    <tr>
                                        <th>S.N.</th>
                                        <th>Name of Category</th>
                                        <th>Order By</th>
                                        <th>Creation date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer -->
        <?php $this->load->view('common/admin-component/adminFooter'); ?>
    </main>

    <?php $this->load->view('common/admin-component/adminJsLinks'); ?>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>

    <?php if (empty($this->session->flashdata('pro_list'))) {  ?>
        <script>
            setTimeout(function() {
                $(".alert-dismissable").hide();
            }, 5000);
        </script>
    <?php } ?>

    <script type="text/javascript">
        var tblAgency = $('#agency').DataTable({
            autoWidth: false,
            scrollX: true,
            fixedColumns: {
                leftColumns: 2
            },
            language: {
                searchPlaceholder: "Type Keywords"
            },
            columnDefs: [{
                    width: "30px",
                    targets: 0
                },
                {
                    width: "250px",
                    targets: 1
                },

                {
                    width: "70px",
                    targets: "_all"
                }
            ],

            initComplete: function() {
                $('#agency').css({
                    'table-layout': 'fixed',
                    'width': '100%'
                });
            }
        });
    </script>

    <script>
        function renderTable(data) {
            let table = $('#agency').DataTable();

            table.clear(); // remove old data

            $.each(data, function(index, row) {
                let statusText = row.category_status == 1 ? "Active" : "Inactive";
                let statusClass = row.category_status == 1 ? "text-success" : "text-danger";

                table.row.add([
                    index + 1,
                    row.category_name,
                    row.sequence,
                    row.created_at,
                    `<div class="status status-wrapper">
                <span class="${statusClass}">
                    ${statusText}
                </span>
            </div>`,
                    `<div class="tbl-btn-toolbar">
                <a href="javascript:void(0);" class="btn-icon text-success editBtn" data-id="${row.id}">
                    <i class="fa fa-edit"></i>
                </a>
                <a href="javascript:void(0);" class="btn-icon text-danger deleteBtn" data-id="${row.id}">
                    <i class="fa fa-trash"></i>
                </a>
            </div>`
                ]);
            });

            table.draw(); // re-render table
        }

        $(document).ready(function() {
            // ✅ Fetch all on load
            $.ajax({
                url: "<?= base_url('Training/get_all'); ?>",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    if (response.status === true) {
                        renderTable(response.data);
                    }
                }
            });

            // Save / Update form
            $("#agency_form").on("submit", function(e) {
                e.preventDefault();
                $("#load_icon").show();

                let formAction = $("#insert_category").val() === "Save Category" ?
                    "<?= base_url('Training/save'); ?>" :
                    "<?= base_url('Training/update'); ?>";

                $.ajax({
                    url: formAction,
                    type: "POST",
                    data: $(this).serialize(),
                    dataType: "json",
                    success: function(response) {
                        $("#load_icon").hide();

                        if (response.status === true) {
                            $("#agency_form")[0].reset();
                            $("#insert_category").val("Save Category");
                            $("#category_id").val("");

                            renderTable(response.data);

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonColor: '#3085d6'
                            });

                        } else {
                            $("#error_category_name").text(response.errors.category_name || "");
                            $("#error_sequence").text(response.errors.sequence || "");

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: 'Please fix the highlighted fields.',
                                confirmButtonColor: '#d33'
                            });
                        }

                        $(".txt_csrfname").val(response.token);
                    },

                    error: function() {
                        $("#load_icon").hide();

                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: '❌ Something went wrong!',
                            confirmButtonColor: '#d33'
                        });
                    }
                });
            });

            //Edit button click
            $(document).on("click", ".editBtn", function() {
                let id = $(this).data("id");

                $.ajax({
                    url: "<?= base_url('Training/edit/'); ?>" + id,
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        if (response.status === true) {
                            let data = response.data;
                            $("#category_id").val(data.id);
                            $("#category_name").val(data.category_name);
                            $("#sequence_name").val(data.sequence);
                            if (data.category_status == 1) {
                                $("#active").prop("checked", true);
                            } else {
                                $("#inactive").prop("checked", true);
                            }

                            $("#insert_category").val("Update Category");

                        }
                        $(".txt_csrfname").val(response.token);
                    }
                });
            });

            // Delete Button
            $(document).on("click", ".deleteBtn", function() {
                let id = $(this).data("id");

                if (!confirm("Are you sure you want to delete this category?")) {
                    return; // stop if cancelled
                }

                $.ajax({
                    url: "<?= base_url('Training/categorydelete/'); ?>" + id,
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        if (response.status === true) {
                            renderTable(response.data);
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonColor: '#3085d6'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message,
                                confirmButtonColor: '#d33'
                            });
                        }
                        $(".txt_csrfname").val(response.token);
                    }
                });
            });

        });
    </script>

</body>

</html> 