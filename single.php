<?php get_header(); ?>

<main class="single-post-container">
    
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

    <!-- MAIN CONTENT GRID -->
    <div class="container main-wrapper">
        
        <article <?php post_class('single-article-content'); ?>>

            <!-- ARTICLE HEADER (Moved Inside) -->
            <header class="article-header">
                <div class="header-meta">
                    <?php 
                    $categories = get_the_category();
                    if ( ! empty( $categories ) ) {
                        echo '<span class="category-badge">' . esc_html( $categories[0]->name ) . '</span>';   
                    }
                    ?>
                </div>
                <h1 class="entry-title"><?php the_title(); ?></h1>
                
                <?php if( function_exists('get_field') && get_field('linha_fina') ): ?>
                    <p class="subtitle"><?php the_field('linha_fina'); ?></p>
                <?php endif; ?>

                <div class="article-meta-line">
                    Por <span class="author-name"><?php the_author(); ?></span>
                </div>
            </header>
            
            <?php if ( has_post_thumbnail() ) : ?>
                <figure class="featured-image-container" style="max-width: 100%; overflow: hidden; width: 100%;">
                    <?php the_post_thumbnail('large', ['class' => 'featured-img', 'style' => 'max-width: 100%; width: 100%; height: auto;']); ?>
                    <?php if( function_exists('get_field') && get_field('legenda_da_foto') ): ?>
                        <figcaption><?php the_field('legenda_da_foto'); ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>

            <!-- H2 Section Placeholder from Design -->
            <!-- Ideally this comes from the content, but we structure it here for the user to see -->
            
            <div class="entry-content">
                <?php the_content(); ?>
            </div>

            <!-- PHOTO GALLERY SECTION -->
            <?php 
            if( function_exists('get_field') ) {
                $images = get_field('galeria_de_fotos'); 
                if( $images ): ?>
                    <section class="photo-gallery-section">
                        <h3 class="section-heading">Photo Gallery Section</h3>
                        <div class="gallery-grid-single">
                            <?php foreach( $images as $image ): ?>
                                <div class="gallery-item">
                                    <a href="<?php echo esc_url($image['url']); ?>" target="_blank">
                                        <img src="<?php echo esc_url($image['sizes']['medium']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; 
            } ?>

            <hr class="separator">

            <!-- AUTHOR BIO -->
            <div class="author-bio-box">
                <div class="bio-avatar">
                    <?php echo get_avatar( get_the_author_meta( 'ID' ), 100 ); ?>
                </div>
                <div class="bio-text">
                    <h4 class="author-title"><?php the_author(); ?></h4>
                    <p><?php echo get_the_author_meta('description'); ?></p>
                    <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>" class="btn-read-more">Ler Mais</a>
                </div>
            </div>

            <!-- RELATED ARTICLES -->
            <div class="related-articles-section">
                <h3 class="section-title-small">Related Articles</h3>
                <div class="related-grid">
                    <?php
                    $related = new WP_Query( array(
                        'category__in'   => wp_get_post_categories( $post->ID ),
                        'posts_per_page' => 3,
                        'post__not_in'   => array( $post->ID ),
                        'orderby'        => 'rand'
                    ) );

                    if( $related->have_posts() ) : 
                        while( $related->have_posts() ) : $related->the_post(); ?>
                        <div class="related-card">
                            <a href="<?php the_permalink(); ?>">
                                <?php if(has_post_thumbnail()) the_post_thumbnail('medium'); ?>
                                <div class="related-info">
                                    <?php 
                                    $rel_cats = get_the_category();
                                    if($rel_cats) echo '<span class="category-badge">' . esc_html($rel_cats[0]->name) . '</span>'; 
                                    ?>
                                    <h4><?php the_title(); ?></h4>
                                </div>
                            </a>
                        </div>
                    <?php endwhile; endif; wp_reset_postdata(); ?>
                </div>
            </div>

        </article>

        <!-- SIDEBAR -->
        <aside class="sidebar-area">
            <?php get_sidebar(); ?>
        </aside>

    </div>

    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>