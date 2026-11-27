<div class="details-card-view">
    <div class="row">
        <div class="col-lg-4 col-sm-6">
            <div class="card simastha-card-light doc-card-h">
                <div class="card-header">
                    <h2 class="card-title"><?= $this->lang->line('project_documents') ?></h2>
                </div>
                <div class="card-body">
                    <div class="card-body grid-view-li">
                        <div class="table-responsive scroll-bar-table mobile-table-view">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th><?= $this->lang->line('s_no') ?></th>
                                        <th><?= $this->lang->line('title') ?></th>
                                        <th><?= $this->lang->line('file') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (isset($projectDocList) && !empty($projectDocList)) {
                                        foreach ($projectDocList as $key => $docData) { ?>
                                            <tr>
                                                <td data-title="<?= $this->lang->line('s_no') ?>"><?= $key + 1 ?></td>
                                                <td data-title="<?= $this->lang->line('title') ?>"><?php
                                                    $docFieldName = $docData->doc_field_name ?? '';
                                                    $label = str_replace('_', ' ', preg_replace('/_arr$/', '', $docFieldName));
                                                    echo ucwords($label); // optional: capitalizes each word
                                                    ?>
                                                    <!-- <//?=$docData->doc_field_name?> -->
                                                </td>
                                                <td data-title="<?= $this->lang->line('file') ?>">
                                                    <?php if (!empty($docData->doc_field_value)) { ?>
                                                        <a href="<?php echo base_url($docData->doc_field_value); ?>" target="_blank">
                                                            <i class="bi bi-file-earmark-fill"></i>
                                                        </a>
                                                    <?php } ?>
                                                </td>

                                            </tr>
                                        <?php   }
                                    }

                                    if (isset($projectDocumentList) && !empty($projectDocumentList)) {
                                        foreach ($projectDocumentList as $key => $documentData) { ?>
                                            <tr>
                                                <td data-title="<?= $this->lang->line('s_no') ?>"><?= $key + 1 ?></td>
                                                <td data-title="<?= $this->lang->line('title') ?>"><?= $documentData->documents_title ?></td>
                                                <td data-title="<?= $this->lang->line('file') ?>">
                                                    <?php if (!empty($documentData->document_name)) { ?>
                                                        <a href="<?php echo base_url('uploads/location_document/' . $documentData->document_name); ?>" target="_blank">
                                                            <i class="bi bi-file-earmark-fill"></i>
                                                        </a>
                                                    <?php } ?>
                                                </td>

                                            </tr>
                                    <?php   }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ./card -->
        </div>


        <div class="col-lg-4 col-sm-6">
            <div class="card simastha-card-light doc-card-h">
                <div class="card-header">
                    <h2 class="card-title"><?= $this->lang->line('project_related_photo') ?></h2>
                </div>
                <div class="card-body">
                    <div class="lightbox-gallery">

                        <?php if (!empty($combined_media)): ?>
                            <?php foreach ($combined_media as $media): ?>

                                <?php
                                    $fileUrl  = $media->file_url;
                                    $title    = htmlspecialchars($media->file_title ?? '');
                                    $created  = !empty($media->created_on) ? date('d M Y', strtotime($media->created_on)) : '';
                                    $caption  = "<strong>{$title}</strong><br><small>Created on: {$created}</small>";

                                    $isImage = ($media->media_type === 'image');
                                    $isVideo = ($media->media_type === 'video');
                                ?>
                                    <?php if ($isImage): ?>
                                        <!-- IMAGE LIGHTBOX -->
                                        <a href="<?= $fileUrl; ?>"
                                        class="glightbox"
                                        data-gallery="project-gallery"
                                        data-title="<?= $caption; ?>">
                                            <img src="<?= $fileUrl; ?>" alt="<?= $title; ?>" class="img-thumbnail"/>
                                        </a>

                                    <?php elseif ($isVideo): ?>
                                        <!-- VIDEO LIGHTBOX -->
                                        <a href="<?= $fileUrl; ?>"
                                        class="glightbox video__preview"
                                        data-gallery="project-gallery"
                                        data-type="video"
                                        data-title="<?= $caption; ?>">
                                            <div class="video-view">
                                                <video width="100%" height="200" muted preload="metadata">
                                                    <source src="<?= $fileUrl; ?>" type="video/mp4">
                                                </video>
                                                <i class="fas fa-play-circle"></i>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                    

                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><p class="text-danger text-center m-0">No media found.</p></li>
                        <?php endif; ?>


                    </div>

                </div>
            </div>
            <!-- ./card -->
        </div>

        <div class="col-lg-4 col-sm-6">
            <div class="card simastha-card-light doc-card-h">
                <div class="card-header">
                    <h2 class="card-title"><?= $this->lang->line('project_related_videos') ?></h2>
                </div>
                <div class="card-body">
                    <div class="project-doc-file noavailableImg">
                        <?php if ($activity_video_slider != '') {
                            echo $activity_video_slider;
                        } else { ?>
                            <img src="<?= base_url('assets/images/not_foud_incon.png'); ?>" width="130px">
                            <div>No Videos Available</div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <!-- ./card -->
        </div>

    </div>
</div>