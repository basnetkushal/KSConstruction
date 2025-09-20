<?php
get_header(); ?>
    <div class="wrap">
        <div id="primary" class="content-area">
            <main id="main" class="site-main">
                <section class="error-404 not-found">
                    <div class="page-content">
                        <div class="row">
                            <div class="col-12 error-404-content text-center">
                                <h1 class="error-404-bkg"><?php esc_html_e( '404', 'konstruktic' ); ?></h1>
                                <h2 class="error-title p-0 m-0"><?php esc_html_e( 'Page not found', 'konstruktic' ); ?></h2>
                                <div class="error-content">
                                    <div class="error-text">
                                        <span><?php esc_html_e( "Oops! The page you are looking for does not exist. It might have been moved or deleted.", 'konstruktic' ) ?></span>
                                    </div>
                                    <div class="error-btn-bh">
                                        <a href="<?php echo esc_url(home_url('/')); ?>" class="return-home"><?php esc_html_e('Back To Home', 'konstruktic'); ?></a>
                                    </div>
                            </div>
                        </div>
                    </div><!-- .page-content -->
                </section><!-- .error-404 -->
            </main><!-- #main -->
        </div><!-- #primary -->
    </div><!-- .wrap -->
    <div class="vertical-lines"><div class="container-wrap"><div class="line-wrap"><div class="line-item line-1"></div><div class="line-item line-2"></div></div></div></div>
<?php get_footer();
