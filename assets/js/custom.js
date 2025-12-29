
$('.album__track__play').on('click', function(event) {
	var target = event.currentTarget;
	console.log(target.dataset.link);
});

$('.album__track__lyrics__button').on('click', function(event) {

	var closed = $($(event.currentTarget).parent().next('.album__track__lyrics')).css('height') === '0px';
	var target = $($(event.currentTarget).parent().next('.album__track__lyrics')[0]);
	var height = target.find('pre').outerHeight();

	$('.album__track__lyrics').css('height', 0);

	if(closed) {
		target.css('height', height);
	}
});



function closeLightbox() {
	$('.lightbox__wrapper').html('');
	$('.lightbox').addClass('lightbox--hide');

	$('.lightbox__video__play').removeClass('lightbox__video__play--hide');
	$('.lightbox__video__iframe').addClass('lightbox__video__iframe--hide');
	$('.lightbox__signup').css({'display': 'none'});

	$('body').removeClass('noscroll');
}

function buildVideoLightbox(id, thumb, title, albumTitle, albumYear, albumCover) {
	var html = '';

	html += '<div class="lightbox__video" style="background-image: url(' + thumb + ')">';

		html += '<iframe class="lightbox__video__iframe lightbox__video__iframe--hide" width="560" height="315" src="https://www.youtube.com/embed/';
		html += id;
		html += '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" autoplay=1 allowfullscreen></iframe>';

		html += '<img class="lightbox__video__play" src="' + themepath + '/assets/img/play.svg">';

	html += '</div>';

	html += '<div class="lightbox__video__info">';

		html += '<div class="lightbox__video__info__left">';

			html += '<div class="lightbox__video__title">';
			html += title;
			html += '</div>';

			html += '<div class="lightbox__video__album">';
			html += albumTitle + ' (' + albumYear + ')';
			html += '</div>';

		html += '</div>';

		html += '<div class="lightbox__video__info__right">';

			html += '<img src="' + albumCover + '">';

		html += '</div>';

	html += '</div>';

	html += '</div>';

	return html;
};

function buildArtLightbox(id, thumb, title, year, previous, next) {

	var html = '';

	html += '<div class="lightbox__art">';

		if(next !== null) {
			html += '<a class="arrow lightbox__art__previous" href="#"><img data-previous="' + next + '" src="' + themepath + '/assets/img/arrow-previous-orange.svg"></a>';
		}

		html += '<div class="lightbox__art__wrapper">';

			html += '<img class="lightbox__art__main" src="' + thumb + '">';
			html += '<div class="">' + title;
			if(year!=='1970') {
				html += '(' + year + ')';
			}
			html += '</div>';

		html += '</div>';

		if(previous !== null) {
			html += '<a class="arrow lightbox__art__next" href="#"><img data-next="' + previous + '" src="' + themepath + '/assets/img/arrow-next-orange.svg"></a>';
		}

	html += '</div>';

	return html;
}

$(window).on('load', function(event) {
	$('.video-js').on('click', function(event) {
		var target = event.currentTarget;
		var id = target.dataset.id;
		var thumb = target.dataset.thumb;
		var title = target.dataset.title;
		var albumTitle = target.dataset.albumtitle;
		var albumYear = target.dataset.albumyear;
		var albumCover = target.dataset.albumcover;

		var html = buildVideoLightbox(id, thumb, title, albumTitle, albumYear, albumCover);

		$('.lightbox__wrapper').html(html);
		$('.lightbox').removeClass('lightbox--hide');

		$('body').addClass('noscroll');
		$('header .header__nav__hamburger').removeClass('header__nav__hamburger--hide');
	});

	$('.art-js').on('click', function(event) {
		var target = event.currentTarget;
		var id = target.dataset.id;
		var thumb = target.dataset.thumb;
		var title = target.dataset.title;
		var year = target.dataset.year;
		var previousPost = target.dataset.previous;
		var nextPost = target.dataset.next;

		if(previousPost=='') { previousPost = null; }
		if(nextPost=='') { nextPost = null; }

		var html = buildArtLightbox(id, thumb, title, year, previousPost, nextPost);

		$('.lightbox__wrapper').html(html);
		$('.lightbox').removeClass('lightbox--hide');

		$('body').addClass('noscroll');
		$('header .header__nav__hamburger').removeClass('header__nav__hamburger--hide');
	});

	$('.signup-js').on('click', function(event) {
		event.preventDefault();
		event.stopPropagation();

		$('header .header__nav__hamburger').animate({"right":"-100%"}, 200);
		$('body').removeClass('active-nav');

		// $('.lightbox__signup').css({'display': 'block'});
		$('.lightbox__wrapper').html($('.lightbox__signup').html());
		$('.lightbox').removeClass('lightbox--hide');
		$('body').addClass('noscroll');

		$('header .header__nav__hamburger').removeClass('header__nav__hamburger--hide');
	});

	$('.lightbox__close').on('click', function(event) {
		closeLightbox();
	});

	$('.lightbox').on('click', function(event) {

		if($(event.target).is('.lightbox__video__play, .lightbox__video__iframe')) {
			$('.lightbox__video__play').addClass('lightbox__video__play--hide');
			$('.lightbox__video__iframe').removeClass('lightbox__video__iframe--hide');
			$('.lightbox__video__iframe')[0].src += "?autoplay=1";
			$('.lightbox__video').css('background-image', 'none');
			event.preventDefault();
		} else if($(event.target).is('.lightbox__video__info, .lightbox__video__title, .lightbox__video__album, .lightbox__video__info__right, .lightbox__video__info__right img, .lightbox__art__wrapper img')) {
			// console.log(event.target);

		} else if($(event.target).is('.lightbox__art__previous img')) {

			var prev = event.target.dataset.previous;
			event.preventDefault();
			getAjaxPost(prev);

		} else if($(event.target).is('.lightbox__art__next img')) {

			var next = event.target.dataset.next;
			event.preventDefault();
			getAjaxPost(next);

		} else if($(event.target).is('form, input, #mc_embed_signup, h1, p, img, #mc_embed_signup_scroll')) {
			;
		} else {
			closeLightbox();
		}
		
	});
});

function getAjaxPost(id) {
	$.ajax({
		type: 'POST',
		url: ajaxURL,
		dataType: "json",
		data: { action : 'get_ajax_posts', post: id },
		success: function( response ) {
			// console.log('done');
			// console.log(response);

			var html = buildArtLightbox(response['ID'], response['thumb'], response['post_title'], response['year'], response['previous_post'], response['next_post']);
			$('.lightbox__wrapper').html(html);
		},
		error: function (jqXHR, exception) {
			// console.log('fail');
			// console.log(jqXHR);
			// console.log(exception);
		},
		complete: function(data) {
			
		}
	});
}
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

if(homepage==="splash" && window.location.path==="/") {

	var animation = bodymovin.loadAnimation({
	  container: document.getElementById('splash__animation'), // Required
	  path: themepath + '/assets/js/simple_logo_data.json', // Required
	  renderer: 'svg/canvas/html', // Required
	  loop: true, // Optional
	  autoplay: true, // Optional
	  name: "Hello World", // Name for future reference. Optional.
	});

	window.onresize = function() {
		lottie.resize();
	}
};

