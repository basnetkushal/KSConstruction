<article class="column-item post-style-5">
    <div class="post-inner">

        <div class="post-content">
            <div class="entry-header">
                <h4 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                <div class="entry-meta">
                    <?php konstruktic_entry_meta(); ?>
                </div>
            </div>
            <div class="entry-content">
                <?php echo konstruktic_get_excerpt(25);?>
            </div>
        </div>
    </div>
</article>