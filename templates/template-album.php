<section class="album">

			<h4 class="header'">Discography</h4>

			<div class="album__header">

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

			<div class="album__body">

				<?php
					if(have_posts()) : while(have_posts()) : the_post();

				?>

					<div class="album__info">
						<div class="album__thumbnail"><?php the_post_thumbnail(); ?></div>
						<h4 class="album__title__mobile"><?php the_title(); ?></h4>
						<div class="album__details"><?php the_field('album_date_released'); ?> |

							<?php the_field('album_formats'); ?></div>
						<div class="album__link__wrapper">
							<a class="album__link button__big" href="<?php the_field('album_link') ?>" target="_blank">Listen / Buy</a>
						</div>
					</div>


					<div class="album__tracks">

						<?php
							$tracks = get_field('album_tracks');

							foreach($tracks as $track) {
								$has_play = ($track['track_link'] != '');
						?>

						<div class="album__track">

							<div class="album__track__left">
								<div class="album__track__title"><?php echo $track['track_title']; ?></div>
							</div>

							<div class="album__track__lyrics__button button">Lyrics</div>

						</div>
						<div class="album__track__lyrics collapsed"><pre style="width:100%;"><?php echo $track['track_lyrics'][0]->post_content; ?></pre></div>

						<?php
							}
							// echo('<pre>');
							// print_r($tracks==null);
							// echo('</pre>');

							// if($tracks == null) {
							// 	echo '<style> .album__info { max-width: 100%; min-width: 100%; }';
							// }
						?>
					</div>
					
				<?php
					endwhile; endif;
				?>
			</div>

		</section>

		<section class="album__videos">

			<?php

				$videos = get_field('album_videos');

				if($videos) {
			?>

			<h4><?php the_title(); ?> Videos</h4>

			<div class="album__videos__wrapper">

			<?php

				foreach($videos as $video) {
					$post = $video['video_post'];
					$url = get_field('video_url');
					$id = getVideoID($url);

					$album = get_field('video_album');

					$album_id = $album->ID;
					$album_title = $album->post_title;
					$album_year_string = get_field('album_date_released', $album_id);
					$album_year = date('Y', strtotime($album_year_string));
					$album_cover = get_the_post_thumbnail_url($album_id);
			?>

				<div class="album__video video-js" data-id="<?php echo $id; ?>" data-thumb="<?php echo get_the_post_thumbnail_url(); ?>" data-title="<?php the_title(); ?>" data-albumtitle="<?php echo $album_title; ?>" data-albumyear="<?php echo $album_year; ?>" data-albumcover="<?php echo $album_cover; ?>">
					<img class="album__image" src="<?php echo get_the_post_thumbnail_url(); ?>">
					<div class="album__title"><?php the_title(); ?></div>
				</div>


			<?php
				}
				wp_reset_postdata();

			}
			?>

			</div>

		</section>