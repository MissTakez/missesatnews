<?php get_header(); ?>

<main class="container">

    <!-- TOP AD -->
    <div class="ad-slot ad-728">
        <span class="ad-label">PLACEHOLDER<br>728x90 AD BANNER</span>
    </div>

    <!-- HERO SECTION -->
    <section class="home-hero-grid">
        
        <!-- Main Featured (Left) -->
        <div class="hero-featured">
            <?php 
            $hero_args = array(
                'post_type' => 'artigo',
                'posts_per_page' => 1,
                'meta_query' => array(
                    array('key' => 'mostrar_nos_destaques', 'value' => '1', 'compare' => '=')
                )
            );
            $hero_query = new WP_Query($hero_args);
            if ($hero_query->have_posts()) : while ($hero_query->have_posts()) : $hero_query->the_post(); 
            ?>
            <article class="hero-card-large">
                <a href="<?php the_permalink(); ?>">
                    <?php if(has_post_thumbnail()): ?>
                        <?php 
                        // Otimização LCP: width/height explícitos + sizes correto
                        the_post_thumbnail('large', [
                            'class' => 'thumb-large', 
                            'loading' => 'eager', 
                            'fetchpriority' => 'high',
                            'width' => 1024,
                            'height' => 576,
                            'sizes' => '(max-width: 768px) 100vw, 750px'
                        ]); 
                        ?>
                    <?php endif; ?>
                    <div class="hero-content">
                        <?php $cats = get_the_category(); if($cats) echo '<span class="tag-cat">'.$cats[0]->name.'</span>'; ?>
                        <h2><?php the_title(); ?></h2>
                        <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                    </div>
                </a>
            </article>
            <?php endwhile; endif; wp_reset_postdata(); ?>
        </div>

        <!-- Secondary Column (Right) - 3 Items List -->
        <div class="hero-secondary-col">
            
            <?php 
            // Query for secondary items (offset 1)
            $sub_query = new WP_Query(array(
                'post_type' => 'artigo',
                'posts_per_page' => 4, // 4 posts na lista lateral
                'offset' => 1,
                'meta_query' => array(
                    array('key' => 'mostrar_nos_destaques', 'value' => '1', 'compare' => '=')
                )
            ));
            
            if ($sub_query->have_posts()) : while ($sub_query->have_posts()) : $sub_query->the_post(); 
            ?>
                <article class="hero-card-list-item">
                    <a href="<?php the_permalink(); ?>">
                        <div class="media-row-list">
                            <?php the_post_thumbnail('medium', ['class' => 'thumb-list', 'loading' => 'lazy', 'decoding' => 'async']); ?>
                            <div class="content-col-list">
                                <?php $cats = get_the_category(); if($cats) echo '<span class="tag-cat">'.$cats[0]->name.'</span>'; ?>
                                <h3><?php the_title(); ?></h3>
                                <p class="excerpt-small"><?php echo wp_trim_words(get_the_excerpt(), 12); ?></p>
                            </div>
                        </div>
                    </a>
                </article>
            <?php endwhile; endif; wp_reset_postdata(); ?>

        </div>
    </section>

    <!-- MIDDLE AD -->
    <div class="ad-slot ad-728">
        <span class="ad-label">PLACEHOLDER<br>728x90 AD BANNER</span>
    </div>

    <!-- MAIN CONTENT SPLIT -->
    <div class="home-main-wrapper">
        
        <!-- LEFT: LATEST NEWS GRID -->
        <div class="latest-news-area">
            <?php 
            $list_args = array(
                'post_type' => 'artigo',
                'posts_per_page' => 6,
                'meta_query' => array(
                    'relation' => 'OR',
                    array('key' => 'mostrar_nos_destaques', 'value' => '1', 'compare' => '!='),
                    array('key' => 'mostrar_nos_destaques', 'compare' => 'NOT EXISTS')
                )
            );
            $list_query = new WP_Query($list_args);
            
            if ($list_query->have_posts()) : while ($list_query->have_posts()) : $list_query->the_post();
            ?>
            <div class="news-card-vertical">
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('medium_large', [
                        'class' => 'news-thumb', 
                        'loading' => 'lazy', 
                        'decoding' => 'async',
                        'sizes' => '(max-width: 768px) 100vw, (max-width: 1024px) 50vw, 360px' // Responsivo inteligente
                    ]); ?>
                    <?php $cats = get_the_category(); if($cats) echo '<span class="tag-cat">'.$cats[0]->name.'</span>'; ?>
                    <h3><?php the_title(); ?></h3>
                    <p class="excerpt"><?php echo wp_trim_words(get_the_excerpt(), 18); ?></p>

                </a>
            </div>
            <?php endwhile; endif; wp_reset_postdata(); ?>
        </div>

        <!-- RIGHT: SIDEBAR HOME -->
        <aside class="home-sidebar">
            
            <!-- AD 1 -->
            <div class="ad-slot ad-300">
                <span class="ad-label">PLACEHOLDER<br>300x250</span>
            </div>

            <!-- AD 2 -->
            <div class="ad-slot ad-300">
                <span class="ad-label">PLACEHOLDER<br>300x250</span>
            </div>

            <!-- NEWSLETTER WIDGET (Reused from Sidebar) -->
            <div class="widget newsletter-widget-light">
                <h3 class="newsletter-title">Assine Nossa Newsletter</h3>
                <p>Assine Nossa Newsletter para se manter conectado.</p>
                <form class="newsletter-form-light">
                    <input type="email" name="email" placeholder="Seu email" required>
                    <button type="submit">INSCREVER</button>
                </form>
            </div>

            <!-- INSTAGRAM WIDGET -->
            <div class="widget instagram-widget" style="margin-top: 30px;">
                <h3 class="section-title" style="font-size: 1.2rem; margin-bottom: 15px;">Instagram</h3>
                <div class="insta-container">
                    <?php echo do_shortcode('[instagram-feed]'); ?>
                </div>
            </div>

        </aside>

    </div>

    <!-- OPINIÕES SECTION -->
    <h3 class="section-title">Opiniões</h3>
    <div class="opinioes-grid">
        <?php 
        $op_query = new WP_Query(array('post_type' => 'opiniao', 'posts_per_page' => 3));
        if ($op_query->have_posts()) : while ($op_query->have_posts()) : $op_query->the_post();
        ?>
        <div class="opinion-card">
            <div class="author-row">
                <!-- Clickable Avatar -->
                <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>" title="Ver perfil de <?php the_author(); ?>">
                    <?php echo get_avatar( get_the_author_meta( 'ID' ), 50, '', '', ['class'=>'author-img'] ); ?>
                </a>
                
                <div>
                     <!-- Clickable Name -->
                    <strong><a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>" style="color:inherit; text-decoration:none;"><?php the_author(); ?></a></strong>
                </div>
            </div>
            <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
            <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
            <a href="<?php the_permalink(); ?>" class="btn-read-small">Ler Artigo</a>
        </div>
        <?php endwhile; endif; wp_reset_postdata(); ?>
    </div>


    <!-- EVENTOS SECTION (CAROUSEL) -->
    <div class="events-section-wrapper" style="margin-bottom: 60px; position: relative;">
        <div class="section-header-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 class="section-title" style="margin-bottom: 0;">Eventos & Shows</h3>
            <div class="carousel-nav-buttons">
                <button class="nav-btn-circle prev-btn" onclick="document.getElementById('eventsScroll').scrollBy({left: -300, behavior: 'smooth'})">&#10094;</button>
                <button class="nav-btn-circle next-btn" onclick="document.getElementById('eventsScroll').scrollBy({left: 300, behavior: 'smooth'})">&#10095;</button>
            </div>
        </div>

        <div class="events-scroll-container" id="eventsScroll">
            <?php 
            if ( function_exists('tribe_get_events') ) : 
                $events = tribe_get_events(array('posts_per_page' => 10, 'start_date' => date('Y-m-d H:i:s')));
                
                if ( !empty($events) ) :
                    foreach ( $events as $event ) : ?>
                        <div class="event-card-square">
                            <a href="<?php echo get_permalink($event->ID); ?>" class="event-square-link">
                                <div class="event-square-thumb">
                                    <?php 
                                    if ( has_post_thumbnail($event->ID) ) {
                                        echo get_the_post_thumbnail($event->ID, 'medium', ['class' => 'event-real-img', 'loading' => 'lazy', 'decoding' => 'async']); 
                                    } else {
                                        echo '<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRn2s5ScPv_MpbAD6d1k0G66PwAIzRMa_-WIA&s" alt="Misses at Work" class="event-placeholder-img" loading="lazy" decoding="async">';
                                    }
                                    ?>
                                </div>
                                <div class="event-square-details">
                                    <h4 class="event-square-title"><?php echo $event->post_title; ?></h4>
                                    <span class="event-square-meta">
                                        <i class="far fa-calendar-alt"></i> <?php echo tribe_get_start_date($event, false, 'd M'); ?> • <?php echo tribe_get_start_date($event, false, 'H:i'); ?>
                                    </span>
                                    <?php 
                                    $venue = tribe_get_venue($event->ID);
                                    $city = tribe_get_city($event->ID);
                                    $location_text = '';
                                    
                                    if ($venue && $city) {
                                        $location_text = $venue . ' - ' . $city;
                                    } elseif ($venue) {
                                        $location_text = $venue;
                                    } elseif ($city) {
                                        $location_text = $city;
                                    }
                                    
                                    if ( !empty($location_text) ) : ?>
                                        <span class="event-square-location" style="display:block; font-size:0.8rem; color:#666; margin-top:4px;">
                                            <i class="fas fa-map-marker-alt"></i> <?php echo $location_text; ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; 
                else: ?>
                    <p>Nenhum evento encontrado.</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

</main>

<?php get_footer(); ?>