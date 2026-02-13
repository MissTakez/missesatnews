<?php get_header(); ?>

<div class="container" style="margin-top: 40px; margin-bottom: 60px;">

    <header class="archive-header">
        <h1 class="archive-title">
            <?php the_archive_title(); ?>
        </h1>
        <?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
    </header>

    <div class="archive-list-layout">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            
            <article class="archive-row-item">
                <a href="<?php the_permalink(); ?>" class="archive-thumb-link">
                    <?php if(has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('medium_large', ['class' => 'archive-thumb']); ?>
                    <?php else: ?>
                        <div class="archive-thumb-placeholder"></div>
                    <?php endif; ?>
                </a>

                <div class="archive-content-col">
                    <div class="archive-meta-top">
                        <?php 
                        $cats = get_the_category(); 
                        if($cats) echo '<span class="archive-cat">'.$cats[0]->name.'</span>'; 
                        ?>
                    </div>

                    <h2 class="archive-title-item">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>


                </div>
            </article>

        <?php endwhile; else : ?>
            <p>Nenhum artigo encontrado.</p>
        <?php endif; ?>
    </div>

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
