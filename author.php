<?php get_header(); ?>

<?php
// Get the current author object
$author = get_queried_object();
?>

<div class="container" style="margin-top: 40px; margin-bottom: 60px;">

    <!-- Author Profile Header -->
    <div class="author-archive-header" style="text-align: center; margin-bottom: 60px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
        
        <div class="author-header-flex-wrapper">
             
             <!-- 1. Avatar (Left/Top) -->
             <div class="author-avatar-large">
                <?php echo get_avatar($author->ID, 150, '', '', ['class' => 'author-profile-img']); ?>
            </div>

            <!-- 2. Text Content (Right/Bottom) -->
            <div class="author-info-content">
                <h1 class="archive-title">
                    <?php echo esc_html($author->display_name); ?>
                </h1>
                
                <?php if ($author->description) : ?>
                    <div class="author-bio-description">
                        <?php echo wpautop(esc_html($author->description)); ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>

    <!-- Posts List -->
    <div class="archive-list-layout">
        <?php 
        // 3. Custom Query to Force Include ALL Relevant Post Types
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $author_posts = new WP_Query(array(
            'author' => $author->ID,
            'post_type' => array('post', 'artigo', 'opiniao'), // Include all custom post types
            'posts_per_page' => 10,
            'paged' => $paged
        ));

        if ( $author_posts->have_posts() ) : while ( $author_posts->have_posts() ) : $author_posts->the_post(); 
        ?>
            
            <article class="archive-row-item">
                <a href="<?php the_permalink(); ?>" class="archive-thumb-link">
                    <?php if(has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('medium_large', ['class' => 'archive-thumb']); ?>
                    <?php else: ?>
                        <div class="archive-thumb-placeholder" style="background:#f0f0f0; width:100%; height:180px; border-radius:4px;"></div>
                    <?php endif; ?>
                </a>

                <div class="archive-content-col">
                    <div class="archive-meta-top">
                        <?php 
                        $cats = get_the_category(); 
                        if($cats) echo '<span class="archive-cat">'.$cats[0]->name.'</span>'; 
                        ?>
                        <span class="meta-date" style="font-size: 0.8rem; color: #999; margin-left: 10px;">
                            <?php echo get_the_date(); ?>
                        </span>
                    </div>

                    <h2 class="archive-title-item">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>

                    <div class="archive-excerpt" style="margin-bottom: 15px; color: #555;">
                        <?php echo wp_trim_words(get_the_excerpt(), 25); ?>
                    </div>
                </div>
            </article>

        <?php endwhile; else : ?>
            <p style="text-align: center;">Nenhum artigo encontrado deste autor.</p>
        <?php endif; wp_reset_postdata(); ?>
    </div>

    <div class="pagination" style="margin-top: 50px; text-align: center;">
        <?php
        // Fix Pagination for Custom Query
        echo paginate_links(array(
            'total' => $author_posts->max_num_pages,
            'mid_size'  => 2,
            'prev_text' => 'Anterior',
            'next_text' => 'Próxima',
        ));
        ?>
    </div>

</div>

<!-- Inline CSS to align Photo and Text -->
<style>
.author-header-flex-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 40px;
    max-width: 900px;
    margin: 0 auto;
    text-align: left;
}

.author-profile-img {
    border-radius: 50%;
    object-fit: cover;
    width: 150px;
    height: 150px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.author-info-content {
    flex: 1; /* Takes remaining space */
}

.author-info-content h1 {
    margin-top: 0;
    margin-bottom: 15px;
    line-height: 1.1;
}

.author-bio-description {
    font-size: 1.1rem;
    color: #555;
    line-height: 1.6;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .author-header-flex-wrapper {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
    
    .author-info-content h1 {
        margin-bottom: 10px;
    }
}
</style>

<?php get_footer(); ?>
