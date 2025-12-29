<?php
get_header();

?>

<div id="primary" class="content-area">
	<main id="main" class="archive-videos" role="main">

		<div class="video__header">

			<h1>Videos</h1>

		</div>

		<div class="video__tiles">

			<?php
				if(have_posts()) : while(have_posts()) : the_post();

					$url = get_field('video_url');;
					$id = getVideoID($url);
					$album = get_field('video_album');

					$album_id = $album->ID;
					$album_title = $album->post_title;
					$album_year_string = get_field('album_date_released', $album_id);
					$album_year = date('Y', strtotime($album_year_string));
					$album_cover = get_the_post_thumbnail_url($album_id);
			?>

				<div class="video__tile video-js" data-id="<?php echo $id; ?>" data-thumb="<?php echo get_the_post_thumbnail_url(); ?>" data-title="<?php the_title(); ?>" data-albumtitle="<?php echo $album_title; ?>" data-albumyear="<?php echo $album_year; ?>" data-albumcover="<?php echo $album_cover; ?>">
					<img class="video__image" src="<?php echo get_the_post_thumbnail_url(); ?>">
					<div class="video__title"><?php the_title(); ?></div>
				</div>

			<?php
				endwhile; endif;
			?>

		</div>
		
	</main>
</div>
<?php
get_footer();
?>