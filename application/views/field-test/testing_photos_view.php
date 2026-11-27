<?php if(!empty($photos)){?>
    <div class="row">
        <?php foreach($photos as $photo): ?>
            <div class="col-md-3 mb-3">
                <img src="<?= base_url('uploads/location_document/'.$photo->photo_name) ?>" 
                     class="img-fluid rounded border" 
                     alt="Testing Photo">
            </div>
        <?php endforeach; ?>
    </div>
<?php }else { ?>
    <p>No photos found.</p>
<?php } ?>
