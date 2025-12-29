<?php
get_header();
?>

<div id="primary" class="content-area">
	<main id="main" class="single-news" role="main">
		<section class="news__post">

			<a href="/news/"><h4>News</h4></a>

			<div class="news__post__header">

				<?php

					$prev_post = get_adjacent_post(false,'',false);
					if($prev_post) {
						$prev = get_permalink($prev_post);
						?>
						<a href="<?php echo $prev; ?>"><img src="<?php echo get_template_directory_uri();?>/assets/img/arrow-previous.svg"></a>
						<?php
					} else {
						$prev = '';
						?>
						<a href=""><img src=""></a>
						<?php
					}

				?>

				<h1><?php the_title(); ?></h1>

				<?php

					$next_post = get_adjacent_post(false,'',true);
					if($next_post) {
						$next = get_permalink($next_post);
						?>
						<a href="<?php echo $next; ?>"><img src="<?php echo get_template_directory_uri();?>/assets/img/arrow-next.svg"></a>
						<?php
					} else {
						$next = '';
						?>
						<a href=""><img src=""></a>
						<?php
					}

				?>

				

			</div>

			<div class="news__post__body">

				<?php
					if(have_posts()) : while(have_posts()) : the_post();
				?>
				    
					<p class="news__post__body__date"><?php the_date(); ?></p>
					<div class="news__post__body__thumbnail"><?php the_post_thumbnail(); ?></div>
				    <div class="news__post__body__content content"><?php the_content(); ?></div>

				<?php
					endwhile; endif;
				?>
			</div>

		</section>
	</main>
</div>

<?php
get_footer();
?>