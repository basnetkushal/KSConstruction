<article class="column-item post-style-2">
    <div class="post-inner">

        <?php if (has_post_thumbnail() && '' !== get_the_post_thumbnail()) : ?>
            <div class="post-thumbnail">
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('konstruktic-featured-image-large'); ?>
                </a>
            </div><!-- .post-thumbnail -->

        <?php endif; ?>
        <div class="post-content">
            <div class="entry-header">
                <div class="entry-meta">
                    <?php konstruktic_entry_meta(); ?>
                </div>
                <h4 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                <div class="excerpt"><?php echo konstruktic_get_excerpt(35);?></div>
            </div>
        </div>

    </div>
</article>