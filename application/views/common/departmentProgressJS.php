<script>
$(document).ready(function(){
	
	$(".department_slider").click(function(){
		var dpt_slider_id = $(this).attr("data-dpt_slider_id");
		$("#dpt_slider_div"+dpt_slider_id).toggle(400);
		//alert(dpt_slider_id);
	});
	$("#dpt_slider_div1").toggle(400);
	
	// $("#toggle-3000").click(function(){
		// $("#box-new").toggle(400);
	// });
	// Show the first tab and hide the rest

	$('.tab-content-new').hide();

	// Show the first tab and hide the rest
	$('#tabs-nav-new li:first-child').addClass('active');
	$('.tab-content-new').hide();
	$('.tab-content-new:first').show();

	// Click function
	$('#tabs-nav-new li').click(function(){
		$('#tabs-nav-new li').removeClass('active');
		$(this).addClass('active');
		$('.tab-content-new').hide();

		var activeTab = $(this).find('a').attr('href');
		$(activeTab).fadeIn();
		return false;
	});
});


// Create the chart

	function budget_graph(graph_id, total_allocated, total_expenditure_incurred, total_release_amount){	
		total_allocated = parseFloat(total_allocated); 
		total_expenditure_incurred = parseFloat(total_expenditure_incurred); 
		total_release_amount = parseFloat(total_release_amount); 
		Highcharts.chart('budget_graph_'+graph_id, {
			chart: {
				type: 'bar',
				height: 200
			},
			title: {
				align: 'left',
				text: ''
			},
			subtitle: {
				align: 'left',
				text: ''
			},
			accessibility: {
				announceNewData: {
					enabled: true
				}
			},
			xAxis: {
				type: 'category'
			},
			yAxis: {
				title: {
					text: ''
				}

			},
			legend: {
				enabled: false
			},
			plotOptions: {
				series: {
					borderWidth: 0,
					dataLabels: {
						enabled: true,
						format: '{point.y:.0f}'
					}
				}
			},

			tooltip: {
				headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
				pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.0f}</b><br/>'
			},

			series: [
				{
					name: '',
					colorByPoint: true,
					data: [
						{
							name: 'Budget Allocated(in lakhs)',
							y: total_allocated,
							color: '#0f9a00'
						  
						},
						{
							name: 'Expenditure Incurred(in lakhs)',
							y: total_expenditure_incurred,
						   color: '#0272d7'
						   
						},
						{
							name: 'Payment Released(in lakhs)',
							y: total_release_amount,
							 color: '#efbc0c'
						   
						   
						},
					   
					   
					]
				}
			],
			
		});
	}


  function isElementInViewport (el) {
    //special bonus for those using jQuery
    if (typeof jQuery === "function" && el instanceof jQuery) {
        el = el[0];
    }
    var rect = el.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) && /*or $(window).height() */
        rect.right <= (window.innerWidth || document.documentElement.clientWidth) /*or $(window).width() */
    );
}

function onVisibilityChange(el, callback) {
    var old_visible;
    return function () {
        var visible = isElementInViewport(el);
        if (visible != old_visible) {
            old_visible = visible;
            if (typeof callback == 'function') {
                callback();
            }
        }
    }
}




(function($) {  
  $(document).ready(function(){

    function progressbar_animate() {
      
      var progressbar_containers = document.querySelectorAll('.progressbar__container');
      
      for(var p_i = 0; p_i < progressbar_containers.length; p_i++) {                     
        var p = progressbar_containers[p_i];        
        var tl = new TimelineLite();
            tl.pause();

        els = p.querySelectorAll('.progressbar__bar .progressbar__bar-item, .progressbar__bar .progressbar__bar-inner');
        for(var i = 0; i < els.length; i++) {  // for-loop to get each data-width attrib
          var el = els[i];
          tl.to(el, 2, { width: el.dataset.width }, 0);
        };

        tl.to(p.querySelectorAll('.progressbar__bar-item'), 1, {opacity: 1}, 0.5) 
          .to(p.querySelectorAll('.progressbar__bar-item .progressbar__bar-max-label'), 2, { opacity: 1}, 2)
          .to(p.querySelectorAll('.progressbar__label-bottom'), 2, { opacity: 1}, 2);
        
        
        
        // if in viewport:
        /*
        var handlers = onVisibilityChange(p, function() {
          console.log('visibility changed');
          tl.play();
        });
        $(window).on('DOMContentLoaded load resize scroll', handler); 
        */
        
        tl.play();        

      }      
    };
      
    progressbar_animate();
    
  })

})(jQuery);

</script>
