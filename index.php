<?php get_header(); ?>
<div class="container main-wrapper">
    <div class="content-area">
        <h1 class="section-title"><?php single_post_title(); ?></h1>
        <div class="home-articles-list">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                <div class="article-card">
                    <a href="<?php the_permalink(); ?>">
                        <?php if(has_post_thumbnail()) the_post_thumbnail('medium'); ?>
                        <h3><?php the_title(); ?></h3>
                    </a>
                </div>
            <?php endwhile; endif; ?>
        </div>
        <div style="margin-top: 40px;"><?php echo paginate_links(); ?></div>
    </div>
    <aside class="sidebar-area"><?php get_sidebar(); ?></aside>
</div>
<?php get_footer(); ?>