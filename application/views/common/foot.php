<script src="<?= base_url('assets/public/js/jquery.min.js'); ?>"></script>
<script src="<?=base_url('assets/public/js/bootstrap.min.js');?>"></script> 
<script src="<?= base_url('new_assets/js/vegas.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/crypto-js.min.js'); ?>"></script>
<script type="text/javascript">
	$(window).on('load', function () {
        // Animate loader off screen
        $(".se-pre-con").fadeOut("slow");
    });
    function loader(input=1){
    	if(!input){
    		$(".se-pre-con").fadeOut("slow");
    	}else{
    		$(".se-pre-con").show();
    	}
    }
</script>

        <script >            
             $(function() {
                     $("select.custom-select-sm").removeClass('custom-select'); 
                  });
             
        </script>

