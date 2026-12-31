<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly


/**
 * @param $query WP_Query
 */

?>
<?php if ($query->have_posts()) { ?>
    <?php while ($query->have_posts()) { ?>
        <?php $query->the_post(); ?>
        <div class="nav-post">
            <?php if (has_post_thumbnail()) { ?>
                <div class="easymega-post-thumbnail">
                    <?php
                    $easymega_thumb_url = get_the_post_thumbnail_url(null, 'medium');
                    ?>
                    <a title="<?php the_title_attribute(); ?>" href="<?php the_permalink(); ?>" style="<?php echo esc_attr('background-image:url("' . esc_url($easymega_thumb_url) . '")'); ?>"></a>
                </div>
            <?php } ?>
            <h2 class="post-title"><a title="<?php the_title_attribute(); ?>" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        </div>
    <?php } ?>
<?php }
