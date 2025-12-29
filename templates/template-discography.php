<section class="album__tiles">

	<?php

		if(have_posts()) : while(have_posts()) : the_post();
	?>
		<div class="album__tile">
		    <a class="album__tile__title" href="<?php the_permalink(); ?>">
		    	<img class="album__tile__image" src="<?php echo get_the_post_thumbnail_url(); ?>">
		    	<h4><?php the_title(); ?></h4>
		    </a>
		</div>

	<?php
		endwhile; endif;
	?>

</section>