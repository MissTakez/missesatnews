<?php
/*
Template Name: Página de Opiniões
*/
get_header(); ?>

<div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    
    <div class="opinioes-page-header">
        <h1 class="page-title-large"><?php the_title(); ?></h1>
        <p class="page-subtitle">
            Análises aprofundadas e pontos de vista exclusivos dos nossos colunistas e especialistas.
        </p>
    </div>

    <div class="opiniao-list-wrapper">
        <?php 
        $args = array(
            'post_type' => 'opiniao',
            'posts_per_page' => 12, 
            'paged' => get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1
        );
        $opiniao_query = new WP_Query($args);

        if ( $opiniao_query->have_posts() ) : while ( $opiniao_query->have_posts() ) : $opiniao_query->the_post(); 
        ?>
            
            <article class="opiniao-row-item">
                <div class="opiniao-author-col">
                    <a href="<?php the_permalink(); ?>">
                        <?php echo get_avatar( get_the_author_meta( 'ID' ), 90, '', '', ['class'=>'author-circle-img'] ); ?>
                    </a>
                    <div class="author-name-row">
                        <?php the_author(); ?>
                    </div>
                </div>
                <div class="opiniao-content-col">
                    <h2 class="opiniao-row-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="opiniao-row-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 25); ?></p>
                    <a href="<?php the_permalink(); ?>" class="link-arrow">Ler análise <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

        <?php endwhile; endif; wp_reset_postdata(); ?>
    </div>

    <!-- Pagination -->
    <div class="pagination" style="margin-top: 50px; text-align: center;">
        <?php
        echo paginate_links( array(
            'total' => $opiniao_query->max_num_pages,
            'prev_text' => 'Anterior',
            'next_text' => 'Próxima',
        ) );
        ?>
    </div>

</div>

<?php get_footer(); ?>
