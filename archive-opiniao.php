<?php get_header(); ?>

<div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    
    <header class="archive-header" style="text-align: center; margin-bottom: 60px; border-bottom: 1px solid #eee; padding-bottom: 30px;">
        <h1 class="archive-title" style="font-family: var(--font-logo); font-size: 3rem; text-transform: uppercase;">Opinião</h1>
        <p style="color: #666; font-size: 1.1rem; max-width: 600px; margin: 10px auto 0;">
            Análises aprofundadas e pontos de vista exclusivos dos nossos colunistas e especialistas.
        </p>
    </header>

    <div class="opiniao-archive-grid">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            
            <article class="opiniao-card-large">
                <a href="<?php the_permalink(); ?>" class="opiniao-link-wrapper">
                    <div class="opiniao-author-visual">
                        <?php echo get_avatar( get_the_author_meta( 'ID' ), 150, '', '', ['class'=>'author-large-img'] ); ?>
                    </div>
                    <div class="opiniao-content-body">
                        <div class="author-name-tag">
                            <?php the_author(); ?>
                        </div>
                        <h2 class="opiniao-title"><?php the_title(); ?></h2>
                        <p class="opiniao-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                        <span class="read-more-link">Ler artigo completo &rarr;</span>
                    </div>
                </a>
            </article>

        <?php endwhile; endif; ?>
    </div>

    <!-- Pagination -->
    <div class="pagination" style="margin-top: 50px; text-align: center;">
        <?php
        the_posts_pagination( array(
            'mid_size'  => 2,
            'prev_text' => 'Anterior',
            'next_text' => 'Próxima',
        ) );
        ?>
    </div>

</div>

<?php get_footer(); ?>
