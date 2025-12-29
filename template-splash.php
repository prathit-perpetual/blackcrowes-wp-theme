<?php 
/*
Template Name: Splash 2023
*/
get_header(); ?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/splash.css?v=31">
<div class="header-splash">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/TBC-Web-Logo.png" alt="Splash"/>
</div>
<div class="splash-content">
    <div class="wrap-content">
        <div class="wrap-image">
        <?php 
        $image = get_field('the_fourthen_image');
        $size = 'full';
        if( $image ) {
            echo wp_get_attachment_image( $image, $size );
        }
        ?>
        </div>
        <h1 class="top-btb"><?php the_field('top_text');?>
        </h1>
        <p class="description"><?php the_field('description');?></p>
        <?php 
        $albums = get_field('album_list');
        if( $albums ) {
            echo '<div class="wrap-grid">';
            foreach( $albums as $row ) {
                $image = $row['image_album'];
                ?>
                <div class="col">
                    <a href="<?php echo $row['url_album'];?>">
                    <?php echo wp_get_attachment_image( $image, 'full' ); ?>
                    <h2>
                        <?php echo $row['title_album'];?>
                    </h2>
                    </a>
                </div>                
                <?php
            }
            echo '</div>';
        }        
        $preorder = get_field('pre_order_url');
        $website = get_field('website_url');
        ?>

        <div class="wrap-btb">
            <?php if( $preorder ){?>
            <a href="<?php echo $preorder;?>">PRE-ORDER NOW</a>
            <?php }?>
            <?php if( $website ){?>
            <a href="<?php echo $website;?>">CONTINUE TO WEBSITE</a>
            <?php }?>
        </div>
    </div>
</div>
<?php get_footer(); ?>