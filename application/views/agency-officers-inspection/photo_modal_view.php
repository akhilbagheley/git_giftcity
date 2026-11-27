<?php if (!empty($photos)): ?>
    <ul class="image-gallery-list agency-officer-photos" >
    <?php foreach ($photos as $p): ?>
        <?php
            $url = base_url('uploads/inspection_document/' . $p->photo_path);
        ?>
        <li>
            <a href="<?= $url ?>" class="glightbox" data-gallery="gallery1">
                <img src="<?= $url ?>" class="img-fluid" alt="photo">
            </a>
        </li>
    <?php endforeach; ?>
    </ul>
<?php else: ?>
    <li><p>No photos available.</p></li>
<?php endif; ?>