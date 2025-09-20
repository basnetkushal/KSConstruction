<article class="column-item post-style-4">
    <div class="post-inner">

        <div class="post-thumbnail">
            <?php if (has_post_thumbnail() && '' !== get_the_post_thumbnail()) : ?>
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('konstruktic-featured-image-large'); ?>
                </a>
            <?php endif; ?>
        </div><!-- .post-thumbnail -->


        <div class="post-content">
            <div class="entry-header">
                <h4 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                <div class="entry-meta">
                    <?php konstruktic_entry_meta(); ?>
                </div>
            </div>
        </div>
    </div>
</article>