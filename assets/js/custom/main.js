var homepage = "home";

$('.menu-item-has-children').on('click', function(event) {
	event.preventDefault();

	var target = event.currentTarget;
	var sub = $(target).find('.sub-menu');

	if(sub.hasClass('show')) {
		sub.removeClass('show');
	} else {
		sub.addClass('show');
	}
	
});

$('.sub-menu li a').on('click', function(event) {
	event.stopPropagation();
});

$('.menu-item').on('click', function(event) {
	
	var target = $(event.currentTarget);

	if(target.find('a').html().toLowerCase()==="tour") {
		console.log('tour');
		event.preventDefault();

		if(window.location.pathname==="/") {
			$('html, body').animate({
				scrollTop: $('#tour').offset().top,
			}, 500, 'linear');
		} else {
			window.location.assign('/#tour');
		}
		
		// if(window.location.hash) {
		// $('html, body').animate({
		// 		scrollTop: $('#tour').offset().top,
		// 	}, 500, 'linear');
		// }
		$('header .header__nav__hamburger').animate({"right":"-100%"}, 200);
		$('body').removeClass('active-nav');
	}

});

$('.hero__tickets').on('click', function(event) {
	event.preventDefault();
	$('html, body').animate({
		scrollTop: $('#tour').offset().top,
	}, 500, 'linear');
});


$('.header__nav__hamburger__button').on('click', function(event) {
	// console.log('click');
	if($('body').hasClass('active-nav')){
		$('body').removeClass('active-nav');
		$('header .header__nav__hamburger').animate({"right":"-100%"}, 200);
	}else{
		$('body').addClass('active-nav');
		$('header .header__nav__hamburger').animate({"right":"0"}, 200);
	}	
	//$('header .header__nav__hamburger').toggleClass('header__nav__hamburger--hide');
});
/*$('.mobile-nav').bind('click', function(){
	var elm = $(this).parent();
	if(elm.hasClass('active-nav')){
		$('body').removeClass('active-nav');
		elm.removeClass('active-nav');
		//elm.find('ul').slideUp();
		elm.find('ul').animate({"left":"-100%"}, 200);
	}else{
		elm.addClass('active-nav');
		//elm.find('ul').slideDown();
		$('body').addClass('active-nav');
		elm.find('ul').animate({"left":"0"}, 200);
	}
});	*/

window.onload = function() {
	if(window.location.hash) {
		$('html, body').animate({
			scrollTop: $(window.location.hash).offset().top,
		}, 500, 'linear');
	}

	$('.tour-js').on('click', function(event) {
		_gaq.push(['_trackPageview','tour']);
	});
};
$(document).on('click', 'a.scroll[href^="#"]', function (event) {
    event.preventDefault();

    $('html, body').animate({
        scrollTop: $($.attr(this, 'href')).offset().top
    }, 500);
});