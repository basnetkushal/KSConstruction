<article class="column-item post-style-3">
    <div class="post-inner">
        <?php if (has_post_thumbnail() && '' !== get_the_post_thumbnail()) : ?>
            <div class="post-thumbnail">
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('konstruktic-thumbnail'); ?>
                </a>
            </div><!-- .post-thumbnail -->

        <?php endif; ?>
        <div class="post-content">
            <div class="entry-header">
                <h4 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                <div class="entry-meta">
                    <?php echo '<div class="meta-inner">';
                    echo '<span class="posted-on">' . konstruktic_time_link() . '</span>';
                    echo '</div>'; ?>
                </div>
            </div>
        </div>
    </div>
</article>