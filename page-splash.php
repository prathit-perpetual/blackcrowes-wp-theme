<?php get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-splash" role="main">
		<section class="splash">

			<div id='splash__animation' style="height: 100vh;"></div>
		</section>
	</main>

	<script>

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


	</script>

</div>

<?php
get_footer();
?>

