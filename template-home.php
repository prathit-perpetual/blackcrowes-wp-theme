<?php 
/*
Template Name: Home
*/
get_header(); ?>

<div id="primary" class="content-area home-template">
	<main id="main" class="site-home" role="main">
        <div class="wrap-hero">
            <section class="hero">
                <img class="hero__logo" src="<?php echo get_template_directory_uri();?>/assets/img/tbc-blackcrows-big-logo.gif?c=8">

                <div class="hero__tickets tour-js">
                    <a href="#list-tour" class="scroll">GET TICKETS NOW</a>
                </div>
            </section>
            <div class="element-float bird"><img src="<?php echo get_template_directory_uri();?>/assets/img/cuervo.png"></div>
            <div class="element-float cal"><img src="<?php echo get_template_directory_uri();?>/assets/img/calavera.png"></div>
        </div>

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