<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simhasth PMIS | Document Cloud</title>
    <link rel="icon" href="<?= base_url('assets/images/favicon.png') ?>" type="image/x-icon" />
    <link rel="stylesheet" href="<?= base_url('assets/public/css/bootstrap.min.css'); ?>">
    <link href="<?= base_url('new_assets/css/font-awesome.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/public/css/icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('new_assets/css/all.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/bootstrap-icons.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('new_assets/css/materialdesignicons.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/public/css/sweetalert2.min.css'); ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('new_assets/css/new_dashboard_style.css'); ?>">
    <meta name="csrf-token-name" content="<?= $this->security->get_csrf_token_name() ?>">
    <meta name="csrf-token-value" content="<?= $this->security->get_csrf_hash() ?>">
    <link rel="stylesheet" href="<?= base_url('new_assets/css/mobileApplication.css'); ?>">

    <style>
        body{
            padding-top:0px;
        }
        /* ── Upload Zone ── */
        .upload-zone {
            border: 2px dashed #4f46e5;
            border-radius: 12px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9fafb;
            position: relative;
        }

        .upload-zone:hover {
            background: #eef2ff;
            border-color: #4338ca;
        }

        .upload-zone i {
            font-size: 48px;
            color: #4f46e5;
            margin-bottom: 10px;
            display: block;
        }

        .upload-zone.dragover {
            background: #e0e7ff;
            border-color: #1d4ed8;
            transform: scale(1.02);
        }

        /* ── Header ── */
        .header {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            padding: 15px 24px;
            border-radius: 0 0 12px 12px;
            margin-bottom: 20px;
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.25);
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            color: #fff;
        }

        /* ── Cards ── */
        .file-upload-wrapper .card {
            overflow: hidden;
        }

        .file-upload-wrapper .card .card-header {
            background-color: #dbd9f8;
        }

        .file-upload-wrapper .card .card-header,
        .file-upload-wrapper .card .card-body {
            padding: 10px !important;
        }

        /* ── Progress ── */
        #uploadProgressWrapper {
            display: none;
            margin-top: 14px;
        }

        #uploadProgressWrapper .progress {
            height: 12px;
            border-radius: 8px;
            background: #e5e7eb;
            overflow: hidden;
        }

        #uploadProgressBar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #4f46e5, #6366f1);
            transition: width 0.3s ease;
            border-radius: 8px;
        }

        #uploadStatusText {
            margin-top: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #4f46e5;
            text-align: center;
        }

        /* ── Alerts ── */
        .alert-inline {
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 12px;
            display: none;
        }

        .alert-inline.success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .alert-inline.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        /* ── User info / table ── */
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #4f46e5;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 16px;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .user-info strong {
            font-size: 14px;
            color: #111827;
            white-space: nowrap;
        }

        .btn-download {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            color: #4f46e5;
            background: rgba(79, 70, 229, 0.08);
            border: 1px solid rgba(79, 70, 229, 0.25);
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-download:hover {
            background: #4f46e5;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 12px rgba(79, 70, 229, 0.25);
        }

        td[data-title="Delete"] .btn-danger {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
            background: rgba(220, 38, 38, 0.1);
            color: #dc2626;
            border: 1px solid rgba(220, 38, 38, 0.35);
            transition: all 0.2s ease;
        }

        td[data-title="Delete"] .btn-danger:hover {
            background: #dc2626;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 12px rgba(220, 38, 38, 0.25);
        }

        @media(max-width:576.98px) {
            .btn-toolbar>.btn {
                width: 100%;
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>File Transfer System</h1>
    </div>

    <div class="file-upload-wrapper">
        <div class="container-fluid">

            <!-- Flash messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-auto-dismiss">
                    <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-auto-dismiss">
                    <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- ── Upload Card ── -->
            <div class="card shadow-none rounded-4">
                <div class="card-header">
                    <h2 class="card-title">Upload New Document</h2>
                </div>
                <div class="card-body form-layout">

                    <!-- Inline alerts (JS-driven) -->
                    <div id="alertSuccess" class="alert-inline success"></div>
                    <div id="alertError" class="alert-inline error"></div>

                    <div class="form-group">
                        <label>Uploader Name</label>
                        <input class="form-control" type="text" id="uploaderName" placeholder="Name" required>
                    </div>

                    <div class="form-group">
                        <label>Attachment</label>
                        <div class="upload-zone" id="uploadZone" onclick="document.getElementById('fileInput').click()">
                            <i class='bx bxs-cloud-upload'></i>
                            <p>Click to browse or drag & drop a file here</p>
                            <p style="font-size:12px;color:#9ca3af;">Any size supported</p>
                            <input type="file" id="fileInput" style="display:none">
                            <div id="fileList" style="margin-top:10px;font-weight:600;color:#4f46e5;"></div>
                        </div>

                        <!-- Progress bar -->
                        <div id="uploadProgressWrapper">
                            <div class="progress">
                                <div id="uploadProgressBar"></div>
                            </div>
                            <div id="uploadStatusText">Preparing…</div>
                        </div>
                    </div>

                    <div class="btn-toolbar justify-content-end">
                        <button type="button" id="uploadBtn" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </div>

            <!-- ── Records Card ── -->
            <div class="card shadow-none rounded-4">
                <div class="card-header">
                    <h2 class="card-title"><i class='bx bx-list-ul'></i> Recent Files</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table dataTable">
                            <thead class="header-dark">
                                <tr>
                                    <th>Uploader</th>
                                    <th>Document Name</th>
                                    <th>Action</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($list)): foreach ($list as $d): ?>
                                        <tr class="data-row">
                                            <td>
                                                <div class="user-info">
                                                    <div class="user-avatar"><?= strtoupper(substr(htmlspecialchars($d->name), 0, 1)) ?></div>
                                                    <strong><?= htmlspecialchars($d->name) ?></strong>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="file-badge">
                                                    <i class='bx bx-file-blank' style="color:#4f46e5"></i>
                                                    <?= htmlspecialchars($d->file_name) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php
                                                $path      = 'uploads/localfile/' . $d->attached_file;
                                                $full_path = FCPATH . $path;
                                                if (!empty($d->attached_file) && file_exists($full_path)):
                                                ?>
                                                    <a href="<?= base_url($path) ?>"
                                                        class="btn btn-sm btn-success"
                                                        download="<?= htmlspecialchars($d->file_name) ?>">
                                                        <i class='bx bx-download'></i> Download
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-danger">
                                                        <i class='bx bx-error-circle'></i> File Missing
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td data-title="Delete">
                                                <button class="btn btn-danger btn-delete" data-id="<?= $d->ID ?>">
                                                    <i class='bx bx-trash'></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach;
                                else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center">No documents found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div><!-- /container-fluid -->
    </div><!-- /file-upload-wrapper -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // ── Config ───────────────────────────────────────────────────────────────
        const BASE_URL = "<?= base_url() ?>";
        const CHUNK_SIZE = 5 * 1024 * 1024;

        // ✅ Read CSRF from meta tags (injected by PHP, always fresh)
        const CSRF_NAME = document.querySelector('meta[name="csrf-token-name"]').content;
        let CSRF_VALUE = document.querySelector('meta[name="csrf-token-value"]').content;

        // ── Helper: always builds a FormData with CSRF already inside ────────────
        function makeForm(fields) {
            const fd = new FormData();
            fd.append(CSRF_NAME, CSRF_VALUE); // ✅ CSRF on every request
            Object.entries(fields).forEach(([k, v]) => fd.append(k, v));
            return fd;
        }

        // ── Helper: after each request CI rotates the token — keep it fresh ──────
        function refreshCsrf(res) {
            if (res && res.csrf_token) {
                CSRF_VALUE = res.csrf_token;
            }
        }

        // ── DOM refs ─────────────────────────────────────────────────────────────
        const fileInput = document.getElementById('fileInput');
        const uploadBtn = document.getElementById('uploadBtn');
        const progressWrap = document.getElementById('uploadProgressWrapper');
        const progressBar = document.getElementById('uploadProgressBar');
        const statusText = document.getElementById('uploadStatusText');
        const fileListEl = document.getElementById('fileList');
        const alertSuccess = document.getElementById('alertSuccess');
        const alertError = document.getElementById('alertError');

        // ── File name display ────────────────────────────────────────────────────
        fileInput.addEventListener('change', function() {
            fileListEl.textContent = this.files.length ? this.files[0].name : '';
            hideAlerts();
        });

        // ── Drag & drop ──────────────────────────────────────────────────────────
        const zone = document.getElementById('uploadZone');
        zone.addEventListener('dragover', e => {
            e.preventDefault();
            zone.classList.add('dragover');
        });
        zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
        zone.addEventListener('drop', e => {
            e.preventDefault();
            zone.classList.remove('dragover');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                fileListEl.textContent = e.dataTransfer.files[0].name;
                hideAlerts();
            }
        });

        // ── Upload button ────────────────────────────────────────────────────────
        uploadBtn.addEventListener('click', async function() {
            const name = document.getElementById('uploaderName').value.trim();
            const file = fileInput.files[0];

            if (!name) {
                showError('Please enter your name.');
                return;
            }
            if (!file) {
                showError('Please select a file.');
                return;
            }

            hideAlerts();
            uploadBtn.disabled = true;
            progressWrap.style.display = 'block';

            try {
                await uploadInChunks(file, name);
                showSuccess('File uploaded successfully!');
                setTimeout(() => location.reload(), 1200);
            } catch (err) {
                showError(err.message || 'Upload failed. Please try again.');
                uploadBtn.disabled = false;
                progressWrap.style.display = 'none';
            }
        });

        // ── Chunked upload ───────────────────────────────────────────────────────
        async function uploadInChunks(file, name) {
            const totalChunks = Math.ceil(file.size / CHUNK_SIZE);
            const uploadId = Date.now() + '_' + Math.random().toString(36).substr(2, 9);

            for (let i = 0; i < totalChunks; i++) {
                const chunk = file.slice(i * CHUNK_SIZE, Math.min((i + 1) * CHUNK_SIZE, file.size));

                // ✅ makeForm() attaches CSRF automatically
                const fd = makeForm({
                    chunk_index: i,
                    total_chunks: totalChunks,
                    file_name: file.name,
                    upload_id: uploadId,
                    name: name,
                });
                fd.append('chunk', chunk); // blob — can't go through makeForm's Object.entries

                const resp = await fetch(BASE_URL + 'Local_file/upload_chunk', {
                    method: 'POST',
                    body: fd,
                });

                if (!resp.ok) throw new Error('Network error on chunk ' + i);

                const text = await resp.text();
                let result;
                try {
                    result = JSON.parse(text);
                } catch {
                    throw new Error('Bad server response: ' + text.substring(0, 200));
                }

                if (!result.success) throw new Error(result.message || 'Chunk upload failed.');

                // ✅ Keep CSRF token fresh for next chunk
                refreshCsrf(result);

                const pct = Math.round(((i + 1) / totalChunks) * 100);
                progressBar.style.width = pct + '%';
                statusText.textContent = result.complete ?
                    'Done!' :
                    `Uploading… ${pct}% (${i + 1} / ${totalChunks} parts)`;
            }
        }

        // ── Delete ───────────────────────────────────────────────────────────────
        document.querySelectorAll('.btn-delete').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const fileId = this.getAttribute('data-id');
                const row = this.closest('tr');

                Swal.fire({
                    title: 'Delete file?',
                    text: 'This cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    confirmButtonColor: '#dc2626',
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    // ✅ CSRF included via makeForm()
                    fetch(BASE_URL + 'Local_file/delete_file_ajax', {
                            method: 'POST',
                            body: makeForm({
                                id: fileId
                            }),
                        })
                        .then(r => r.text())
                        .then(function(text) {
                            let res;
                            try {
                                res = JSON.parse(text);
                            } catch {
                                console.error('Server returned non-JSON:', text.substring(0, 300));
                                showError('Server error — check browser console.');
                                return;
                            }

                            // ✅ Rotate token after successful request
                            refreshCsrf(res);

                            if (res.success) {
                                row.style.transition = 'opacity 0.4s ease';
                                row.style.opacity = '0';
                                setTimeout(function() {
                                    row.remove();
                                }, 400);
                                showSuccess(res.message);
                            } else {
                                showError(res.message);
                            }
                        })
                        .catch(function(err) {
                            console.error('Fetch error:', err);
                            showError('Network error. Please try again.');
                        });
                });
            });
        });

        // ── Alert helpers ─────────────────────────────────────────────────────────
        function showSuccess(msg) {
            alertSuccess.textContent = msg;
            alertSuccess.style.display = 'block';
            alertError.style.display = 'none';
        }

        function showError(msg) {
            alertError.textContent = msg;
            alertError.style.display = 'block';
            alertSuccess.style.display = 'none';
        }

        function hideAlerts() {
            alertSuccess.style.display = 'none';
            alertError.style.display = 'none';
        }

        // ── Auto-dismiss PHP flash messages ───────────────────────────────────────
        document.querySelectorAll('.alert-auto-dismiss').forEach(function(el) {
            setTimeout(function() {
                el.style.transition = 'opacity 0.5s ease';
                el.style.opacity = '0';
                setTimeout(function() {
                    el.remove();
                }, 500);
            }, 3000);
        });
    </script>
</body>

</html>