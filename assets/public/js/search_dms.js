

$("#slide").hide();
// ----------DFMS IMAGES ----------------
$('.slider-section').slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: false,
  centerMode: false,
  autoplaySpeed: 2000,

});

// ----------DFMS IMAGES ----------------
  $('.sliderDocumentType').slick({
  slidesToShow: 3,
  slidesToScroll: 1,
  arrows: true,
  dots: false,
  centerMode: true,
  variableWidth: true,
  infinite: true,
  focusOnSelect: true,
  cssEase: 'ease-in',
  draggable: false,
  prevArrow:'<button class="slick-prev"> <i class="fa fa-caret-left" aria-hidden="true"></i> </button>',
  nextArrow:'<button class="slick-next"> <i class="fa fa-caret-right" aria-hidden="true"></i> </button>',
  
  //         responsive: [                        
  //             {
  //               breakpoint: 576,
  //               settings: {
  //                 centerMode: false,
  //                 variableWidth: false,
  //               }
  //             },
  //         ]
});


var imgs = $('.sliderDocumentType img');
imgs.each(function(){
  var item = $(this).closest('.InnerslideDocType');
  item.css({
    'background-image': 'url(' + $(this).attr('src') + ')', 
    'background-position': 'center',            
    '-webkit-background-size': 'cover',
    'background-size': 'cover', 
  });
  $(this).hide();
});






        




        
        
        
        

