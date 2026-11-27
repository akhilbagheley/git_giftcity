<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Training Manual/Add Manual - Simhasth Ujjain PMIS Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->load->view('common/admin-component/adminCssLinks'); ?>
    <!-- DataTables CSS -->
    <link href="<?= base_url('new_assets/css/jquery.dataTables.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
     <!-- sweetalert -->
  <link href="<?= base_url('assets/public/css/sweetalert2.min.css'); ?>" rel="stylesheet" type="text/css" />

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
                <h1 class="page-title">Update Manual</h1>
            </div>

            <div class="card">
                <div class="card-body">
                    <form id="agency_form" class="outer-repeater form-layout" method="POST" enctype="multipart/form-data">
                        <input type="hidden" class="txt_csrfname" name="ci_csrf_token" value="<?= $this->security->get_csrf_hash(); ?>">
                        <input type="hidden" name="id" id="manual_id" value="">

                        <div class="row">
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Category</label>
                                    <select class="form-control" name="category_id" id="category_id_select"></select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Sequence</label>
                                    <input class="form-control" type="number" name="sequence" id="sequence_select" value="">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Hindi Name</label>
                                    <input class="form-control" type="text" name="h_name" id="h_name">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">English Name</label>
                                    <input class="form-control" type="text" name="e_name" id="e_name">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label"> Upload Manual / Video</label>
                                    <input class="form-control" type="file" name="manual_file" id="manual_file" accept="application/pdf">
                                    <span id="error_file" class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Upload Thumbnail</label>
                                    <input class="form-control" type="file" name="thumb_file" id="thumb_file" accept=".jpg, .jpeg, image/jpeg">
                                    <span id="error_file" class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Status</label>
                                    <div class="custom-radio-group">
                                        <label class="custom-radio">
                                            <input type="radio" name="category_status" value="1" checked>
                                            <span class="radio-mark"></span>
                                            Active
                                        </label>

                                        <label class="custom-radio">
                                            <input type="radio" name="category_status" value="0">
                                            <span class="radio-mark"></span>
                                            Inactive
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="btn-toolbar justify-content-end">
                            <input id="insert_category" class="btn btn-primary" type="submit" value="Save Manual" />
                        </div>

                    </form>
                </div>
            </div>


            <div class="list-master-view">
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">Field Testing Category List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-grid-view table-responsive custom_scrollbar mobile-table-view">
                            <table id="agency" class="table table-striped table-bordered">
                                <thead class="header-light">
                                    <tr>
                                        <th>S.N.</th>
                                        <th>Name of Category</th>
                                        <th>Manual Sequence</th>
                                        <th>Manual Name(English/Hindi)</th>
                                        <th>Creation Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody> </tbody>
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
     <script src="<?= base_url('assets/public/js/sweetalert2.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>

    <?php if (empty($this->session->flashdata('pro_list'))) {  ?>
        <script>
            setTimeout(function() {
                $(".alert-dismissable").hide();
            }, 5000);
        </script>
    <?php } ?>




    <script>
        $(document).ready(function() {
            $.ajax({
                url: "<?= base_url('Training/getCategories'); ?>",
                type: "GET",
                dataType: "json",
                success: function(data) {
                    let categorySelect = $("#category_id_select");
                    let sequenceSelect = $("#sequence_select");

                    categorySelect.empty().append('<option value="">Select Category</option>');
                    sequenceSelect.empty().append('<option value="">Select Sequence</option>');

                    $.each(data, function(index, row) {
                        categorySelect.append(`<option value="${row.id}">${row.category_name}</option>`);
                        sequenceSelect.append(`<option value="${row.sequence}">${row.sequence}</option>`);
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching categories:", error);
                }
            });
        });
    </script>
    <!-- Store-->


    <script>
        $(document).ready(function() {
            // Fetch data on page load
            loadManuals();

            // Handle form submit
            $(document).on("submit", "#agency_form", function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                $('#page-loader').fadeIn();
                $.ajax({
                    url: "<?= base_url('Training/insert_manual') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        $('#page-loader').fadeOut('slow');
                        let response = JSON.parse(res);

                        if (response.status) {
                            loadManuals();
                            $("#agency_form")[0].reset();

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'Manual has been saved successfully!',
                                confirmButtonColor: '#28a745'
                            });

                        } else {
                            if (response.errors) {

                                // collect all error messages into one string
                                let msgs = Object.values(response.errors).join("\n");

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    text: msgs,
                                    confirmButtonColor: '#dc3545'
                                });

                            } else {

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong!',
                                    confirmButtonColor: '#dc3545'
                                });

                            }
                        }
                    }
                });
            });



            function loadManuals() {

                // 🔥 Destroy old table safely
                if ($.fn.DataTable.isDataTable('#agency')) {
                    $('#agency').DataTable().destroy();
                }

                let tbody = $("#agency tbody");
                tbody.empty();

                $.ajax({
                    url: "<?= base_url('Training/get_manuals') ?>",
                    type: "GET",
                    success: function(res) {

                        let response = JSON.parse(res);

                        if (response.status) {

                            $.each(response.data, function(i, row) {

                                tbody.append(`
                        <tr>
                            <td>${i + 1}</td>
                            <td>${row.category_name}</td>
                            <td>${row.sequence}</td>
                            <td>${row.manual_name_english} / ${row.manual_name_hindi}</td>
                            <td>${row.created_at}</td>
                            <td>
                                ${row.category_status == 1 
    ? '<div class="status status-wrapper"><span class="text-success">Active</span></div>' 
    : '<div class="status status-wrapper"><span class="text-danger">Inactive</span></div>'}
                            </td>
                            <td>
                                <div class="tbl-btn-toolbar tooltip-toolbar">
                                    <a href="<?= base_url() ?>${row.file_path}" target="_blank" class="btn-icon text-primary">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    <button class="btn-icon text-success edit-btn"
                                        data-id="${row.id}" 
                                        data-category="${row.category_id}" 
                                        data-sequence="${row.sequence}" 
                                        data-e_name="${row.manual_name_english}" 
                                        data-h_name="${row.manual_name_hindi}" 
                                        data-status="${row.category_status}">
                                        <i class="fa fa-edit"></i>
                                    </button>

                                    <button class="btn-icon text-danger deleteBtn" data-id="${row.id}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `);
                            });

                            // ✅ Initialize DataTable
                            var table = $('#agency').DataTable({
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
                                        width: "150px",
                                        targets: 1
                                    },
                                    {
                                        width: "100px",
                                        targets: 2
                                    },
                                    {
                                        width: "180px",
                                        targets: 3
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
                                    var table = this.api();
                                    setTimeout(function() {
                                        table.columns.adjust().draw();
                                        if (table.fixedColumns) {
                                            table.fixedColumns().relayout();
                                        }
                                    }, 200);

                                }
                            });
 
                            $(window).off('resize.agencyFix'); 
                            $(window).on('resize.agencyFix', function() {
                                setTimeout(function() {

                                    if ($.fn.DataTable.isDataTable('#agency')) {
                                        let tbl = $('#agency').DataTable();

                                        tbl.columns.adjust().draw(false);

                                        if (tbl.fixedColumns) {
                                            tbl.fixedColumns().relayout();
                                        }
                                    }

                                }, 150);
                            });
                        }
                    }
                });
            }

        });
    </script>

    <script>
        $(document).on("click", ".edit-btn", function() {
            $("#manual_id").val($(this).data("id"));
            $("#category_id_select").val($(this).data("category")).trigger("change");
            $("#sequence_select").val($(this).data("sequence")).trigger("change");
            $("#h_name").val($(this).data("h_name"));
            $("#e_name").val($(this).data("e_name"));
            $("input[name='category_status'][value='" + $(this).data("status") + "']").prop("checked", true);

            // Scroll to form
            $("html, body").animate({
                scrollTop: $("#agency_form").offset().top
            }, 500);

            // Change button text
            $("#insert_category").val("Update Manual");
        });
    </script>


    <script>
        // Delete Button
        $(document).on("click", ".deleteBtn", function() {
            let id = $(this).data("id");

            if (!confirm("Are you sure you want to delete this manual?")) {
                return; // stop if cancelled
            }

            $.ajax({
                url: "<?= base_url('Training/manualdelete/'); ?>" + id,
                type: "GET",
                dataType: "json",
                success: function(response) {
                    if (response.status === true) {
                        alert(response.message);
                        if (response.status) {
                            let tbody = $("#agency tbody");
                            tbody.empty();
                            $.each(response.data, function(i, row) {
                                tbody.append(`
                                        <tr>
                                            <td>${i+1}</td>
                                            <td>${row.category_name}</td>
                                            <td>${row.sequence}</td>
                                            <td>${row.manual_name_english} / ${row.manual_name_hindi}</td>
                                            <td>${row.created_at}</td>
                                            <td>${`<div class="status status-wrapper">
    <span class="${row.category_status == 1 ? 'text-success' : 'text-danger'}">
        ${row.category_status == 1 ? 'Active' : 'Inactive'}
    </span>
</div>`}</td>
                                            <td>
                                             <div class="tbl-btn-toolbar tooltip-toolbar">
                                                <a href="<?= base_url() ?>${row.file_path}"  data-title="View" target="_blank" class="btn-icon text-primary tooltip-text"><i class="fa fa-eye"></i></a>
                                                <a href="javascript:void(0);" data-title="Edit" class="btn-icon text-success tooltip-text edit-btn" 
                                                    data-id="${row.id}" 
                                                    data-category="${row.category_id}" 
                                                    data-sequence="${row.sequence}" 
                                                    data-e_name="${row.manual_name_english}" 
                                                    data-h_name="${row.manual_name_hindi}" 
                                                    data-status="${row.category_status}">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a href="javascript:void(0);" data-title="Remove" class="btn-icon text-danger tooltip-text deleteBtn" data-id="${row.id}">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                                </div>
                                            </td>
                                        </tr>
                                    `);

                            });
                        }

                    } else {
                        alert(response.message);
                    }

                    $(".txt_csrfname").val(response.token);
                }
            });
        });
    </script>

</body>

</html>