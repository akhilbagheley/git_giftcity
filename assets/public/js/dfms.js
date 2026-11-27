
 $(window).on('load', function () {
      $(".rightDataDms .file-icon ").text("Upload File");
 });
  


 $('.dropify').dropify();

$('#table_for_approved tbody').on( 'click', 'tr', function () {
  $(this).toggleClass('selected');
} );
$('#table_for_approved tbody').on( 'click', 'button', function (e) {
  e.stopPropagation();
});



  // Makes sure the code contained doesn't run until
 //$('#CrTypeselector').change(function(){
     $(document).on("change", "#CrTypeselector", function(){
        $('.lowerBodyForReplaceProject').hide();
        $('#'+$('#CrTypeselector option:selected').val()).show();
       //$('.uploadProjects_Slider').find('.sliderProjects .slick-next').trigger("click");
       //$('.projectmonitoringonclick').find('.sliderProjects .slick-next').trigger("click");
     
        setTimeout(function() { 
            $('.slick-arrow').trigger("click");
        }, 2000);
        $('.slick-arrow').trigger("click");
         
        
    });



// Quick & dirty toggle to demonstrate modal toggle behavior
$('.after_submit_request_toggle').on('click', function(e) {
  e.preventDefault();
  $('.modal_replaceP').toggleClass('is-visible');
});


// Quick & dirty toggle to demonstrate modal toggle behavior
$('.after_submit_request_toggle_update').on('click', function(e) {
  e.preventDefault();
  $('.modal_replaceP_update').toggleClass('is-visible');
});







 $(document).ready(function() {
                $('.selectfordropdown').click(function() {
                    var inputValue = $(this).attr("value");
                    $("." + inputValue).toggle();
                });
                
   
    $('.popup-btn').on('click', function(){
      //alert();
    $('.video-popup').fadeIn('slow');
    var id1 = $(this).attr('id');
    var videoURL = $("#vdisk"+id1).attr("src");
   //alert(videoURL);
   var source = document.getElementById('video_pop');
   source.src = videoURL;
  //  var source = $("<source>");
  //  source.attr("src", videoURL);
  //  source.attr("type", "video/mp4");
  //  source.attr("id", id1);
  //  //video.append(source);
  //  //video.get(0).play()
  //  //$(this).attr("src")
  //  $('.video1').append(source);
   //$("video").append(source);
   //$('.video1').get(0).play()
    return false;
      });
  
  $('.popup-bg').on('click', function(){
    $('.video-popup').slideUp('slow');
    return false;
  });
  
   $('.close-btn').on('click', function(){
     $('.video-popup').fadeOut('slow');
      return false;
   });              
                


    
  // ----------------DFMS vIDEO Type------------  
    
    //  $('.comic-content .col-12:lt(6)').show();
    $('.less').hide();
    var items =  9;
    var shown =  6;
    $('.more').click(function () {
        $('.less').show();
        shown = $('.comic-content .col-12:visible').length+4;
        if(shown< items) {
          $('.comic-content .col-12:lt('+shown+')').show(300);
        } else {
          $('.comic-content .col-12:lt('+items+')').show(300);
          $('.more').hide();
        }
    });
    $('.less').click(function () {
        $('.comic-content .col-12').not(':lt(6)').hide(300);
        $('.more').show();
        $('.less').hide();
    });



// ----------------DFMS Website and Blog------------  
     $('#slickForWebsite').slick({
    rows: 2,
    dots: false,
    arrows: true,
    infinite: true,
    speed: 300,
    slidesToShow: 6,
    slidesToScroll: 6
}); 

$("#slickForWebsite .slick-slide div:nth-child(2)").hide();

  $(".more-website").click(function(){

    $("#slickForWebsite .slick-slide div:nth-child(2)").slideToggle();

  });
               

$('.cwap_modal-toggle').on('click', function(e) {
  e.preventDefault();
  $('.cwap_modal').toggleClass('is-visible');
});
});
            


          



            
            
            
            

