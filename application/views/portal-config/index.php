<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Admin Theme Config - Simhasth Ujjain PMIS Admin</title>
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
                <h1 class="page-title">Portal Config</h1>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="" class="form-layout">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Department Title</label>
                                    <input type="text" class="form-control" name="" id="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Department Sub Title</label>
                                    <input type="text" class="form-control" name="" id="">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Department Logo</label>
                                    <div class="input-icon-wrapper-field">
                                        <input type="file" class="form-control" id="fileInput" accept="image/*,application/pdf">
                                        <a href="javascript:void(0);" id="previewLink" title="Click here to view file" class="preview-file-link" style="display:none;">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class="btn-toolbar justify-content-end">
                            <button type="button" class="btn btn-primary">Submit</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                        </div>
                    </form>

                </div>
            </div>


            <div class="list-master-view">
                <div class="card custom-card">
                    <div class="card-header">
                        <h2 class="card-title">Protal Config List</h2>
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
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Inspection</td>
                                        <td>5</td>
                                        <td>Inspection for Projects / क्षेत्र परीक्षण</td>
                                        <td>2026-04-24 15:02:47</td>
                                        <td>
                                            <div class="status status-wrapper">
                                                <span class="text-success">Active</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="tbl-btn-toolbar tooltip-toolbar">
                                                <a href="javascript:void(0);" class="btn-icon text-primary">
                                                    <i class="fa fa-eye"></i>
                                                </a>

                                                <button class="btn-icon text-success">
                                                    <i class="fa fa-edit"></i>
                                                </button>

                                                <button class="btn-icon text-danger">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer -->

        <!-- Modal -->
        <div class="modal fade" id="fileModal" tabindex="-1"  data-bs-backdrop="static" >
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">Preview Image</h2>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="preview-image" id="modalContent"></div>
                    </div>
                </div>
            </div>
        </div>

        <?php $this->load->view('common/admin-component/adminFooter'); ?>
    </main>
    <?php $this->load->view('common/admin-component/adminJsLinks'); ?>
    <!-- DataTables Buttons extension -->
    <script src="<?= base_url('assets/public/js/sweetalert2.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>

    <script>
        let fileURL = "";

        document.getElementById("fileInput").addEventListener("change", function(e) {
            const file = e.target.files[0];
            const previewLink = document.getElementById("previewLink");

            if (!file) return;

            fileURL = URL.createObjectURL(file);

            // Show preview link
            previewLink.style.display = "flex";

            previewLink.onclick = function() {
                const modalContent = document.getElementById("modalContent");
                modalContent.innerHTML = "";

                // Image Preview
                if (file.type.startsWith("image/")) {
                    modalContent.innerHTML = `<img src="${fileURL}" class="img-fluid">`;
                }
                // PDF Preview
                else {
                    modalContent.innerHTML = `<iframe src="${fileURL}" width="100%" height="500px"></iframe>`;
                }

                let modal = new bootstrap.Modal(document.getElementById('fileModal'));
                modal.show();
            };
        });
    </script>

    <script>
        $(document).ready(function() {
            // 🔥 Destroy old table safely
            if ($.fn.DataTable.isDataTable('#agency')) {
                $('#agency').DataTable().destroy();
            }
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

        });
    </script>






</body>

</html>