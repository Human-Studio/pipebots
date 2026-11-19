jQuery(document).ready(function(){
	
	
	// Gallery
	
	jQuery('.slick-slider').slick({
		dots: true,
		infinite: true,
		autoplay: true,
		autoplaySpeed: 5000,
		speed: 500,
		slidesToShow: 1,
		arrows: true, 
		centerMode: false,
		adaptiveHeight: true,
		useTransform: true,
		cssEase: 'ease-out',
  	});
  	
  	jQuery('.slick-dots').prepend(jQuery('.slick-prev'));

  	jQuery('.slick-dots').append(jQuery('.slick-next'));
  	

  	// Responsive nav
	  	
  	var $menu = jQuery('ul.menu'),
		$menulink = jQuery('.menu-link');

	$menulink.click(function(e) {
		e.preventDefault();
		$menulink.toggleClass('active');
		$menu.toggleClass('active');
	}); 
	
});


window.addEventListener('load', function() {
    var firstScriptTag = document.querySelector('script[src="https://cdn-cookieyes.com/client_data/ef2ea43a8f492107ee6d48f1/banner.js"]');
    if (firstScriptTag) {
        firstScriptTag.setAttribute('integrity', 'sha256-XbHbORbohIDXCGbfY2usHtHo4WIddDe93fkf1KgMgt8=');
    }
    var secondScriptTag = document.querySelector('script[src="https://cdn-cookieyes.com/client_data/ef2ea43a8f492107ee6d48f1/script.js"]');
    if (secondScriptTag) {
        secondScriptTag.setAttribute('integrity', 'sha256-YdCIPJCKMTlsvSRd1JcG6nlut+X+gJyBKWnnjJFo/FQ=');
    }
});