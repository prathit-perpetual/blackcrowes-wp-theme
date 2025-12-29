<?php get_header(); ?>

<div id="primary" class="content-area home-template">
	<main id="main" class="site-home" role="main">
		<section class="hero">
			<img class="hero__logo" src="<?php echo get_template_directory_uri();?>/assets/img/tbc-blackcrows-big-logo.png">
			<!-- <img class="hero__illustration mobile" src="<?php echo get_template_directory_uri();?>/assets/img/illustration.svg"> -->
			<video class="hero__illustration mobile" autoplay="" playsinline="" loop="" muted="" poster="<?php echo get_template_directory_uri();?>/assets/img/illustration.svg">
				<source src="<?php echo get_template_directory_uri();?>/assets/vid/video.mp4">
			</video>
			<div class="hero__animation__wrapper desktop">
				<div id='hero__animation'></div>
			</div>
			 

			<div class="hero__tickets tour-js">
				<a href="#list-tour" class="scroll">GET TICKETS NOW</a>
			</div>
		</section>
		<div id="list-tour"></div>
		
		<?php get_template_part('templates/template', 'tour'); ?>
	</main>

	<script>

		var animation = bodymovin.loadAnimation({
		  container: document.getElementById('hero__animation'), // Required
		  path: themepath + '/assets/js/data2.json', // Required
		  renderer: 'canvas', // Required
		  loop: true, // Optional
		  autoplay: true, // Optional
		  name: "Hello World", // Name for future reference. Optional.
		  scaleType: "centerInside"
		});

		window.onresize = function() {
			animation.resize();
		}

	</script>
</div>

<?php get_footer(); ?>