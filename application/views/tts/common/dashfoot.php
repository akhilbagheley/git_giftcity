<script src="<?=base_url('assets/tts/js/jquery.min.js')?>"></script>
<script src="<?=base_url('assets/tts/js/bootstrap.bundle.min.js')?>"></script>
<script src="<?=base_url('assets/tts/js/metisMenu.min.js')?>"></script>
<script src="<?=base_url('assets/tts/js/simplebar.min.js')?>"></script>
<script src="<?=base_url('assets/tts/js/waves.min.js')?>"></script>

<!-- apexcharts -->
<script src="<?=base_url('assets/tts/js/apexcharts.min.js')?>"></script>

<script src="<?=base_url('assets/tts/js/dashboard.init.js')?>"></script>

<!-- sweet alert -->
<script src="<?=base_url('assets/tts/js/sweetalert2.min.js')?>"></script>

<!-- dropify -->
<script src="<?=base_url('assets/tts/js/dropify.min.js')?>"></script>

<!-- timedropper -->
<script src="<?=base_url('assets/tts/js/timedropper.js')?>"></script>

<script src="<?=base_url('assets/tts/js/bootstrap-datepicker.min.js')?>"></script>

<script src="<?=base_url('assets/tts/js/app.js')?>"></script>
<script>

  function isUrl(url) {
    var regexp = /(ftp|http|https):\/\/(\w+:{0,1}\w*@)?(\S+)(:[0-9]+)?(\/|\/([\w#!:.?+=&%@!\-\/]))?/
    return regexp.test(url);
  }

  function isEmailValid(email){

    return /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(email);
  }

  function leftTrim(element)

  {
    if(element)
      element.value=element.value.replace(/^\s+/,"");
  }

  function withoutspecialnumeric(e) {

    var t = e.which ? e.which : event.keyCode;
    return 64 < t && t < 91 || 96 < t && t < 123 || 32 == t || 8 == t || 46 == t

  }

  function onlynumeric(evt) {

    var theEvent = evt || window.event;
      // Handle paste
      if (theEvent.type === 'paste') {
        key = event.clipboardData.getData('text/plain');

      } else {

      // Handle key press
      var key = theEvent.keyCode || theEvent.which;
      key = String.fromCharCode(key);

    }

    var regex = /[0-9]|\./;
    if( !regex.test(key) ) {

      theEvent.returnValue = false;

      if(theEvent.preventDefault) theEvent.preventDefault();

    }

  }

  // Validation after 2 point from decimal

 // $('.numberdec').keypress(function(event) {
  $(document).on("keypress", ".numberdec", function(){
    //alert('test');
    var $this = $(this);
    if ((event.which != 46 || $this.val().indexOf('.') != -1) &&
     ((event.which < 48 || event.which > 57) &&
       (event.which != 0 && event.which != 8))) {
     event.preventDefault();
 }

 var text = $(this).val();
 if ((event.which == 46) && (text.indexOf('.') == -1)) {
  setTimeout(function() {
    if ($this.val().substring($this.val().indexOf('.')).length > 3) {
      $this.val($this.val().substring(0, $this.val().indexOf('.') + 3));
    }
  }, 1);
}

if ((text.indexOf('.') != -1) &&
  (text.substring(text.indexOf('.')).length > 2) &&
  (event.which != 0 && event.which != 8) &&
  ($(this)[0].selectionStart >= text.length - 2)) {
  event.preventDefault();
}      
});

  

  $('body').on('focus',".input-daterange", function(){
        $(this).datepicker({
    format: 'dd-mm-yyyy',
     autoclose: true
  });
    });


  // $('.input-daterange').datepicker({
  //   format: 'dd-mm-yyyy',
  //    autoclose: true
  // });
  

	 $(".clear_btn").click(function(){
    location.reload(true);
});
</script>