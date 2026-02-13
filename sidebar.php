<div class="sidebar-content">
    
    <!-- ADVERTISEMENT -->
    <div class="widget ad-widget">
        <div class="ad-placeholder">
            <i class="fa fa-image"></i>
            <span>ADVERTISEMENT</span>
        </div>
    </div>

    <!-- NEWSLETTER -->
    <div class="widget newsletter-widget">
        <h4 class="widget-title-white">Newsletter Signup</h4>
        <h3 class="stay-connected">Fique conecatada</h3>
        <form class="newsletter-form">
            <input type="email" name="email" placeholder="Seu email" required>
            <button type="submit">SE INSCREVA AGORA</button>
        </form>
    </div>

    <!-- INSTAGRAM -->
    <div class="widget instagram-widget">
        <h4 class="widget-title">Instagram</h4>
        <p class="follow-text">Siga-nos @missesatwork</p>
        <div class="insta-container">
            <?php echo do_shortcode('[instagram-feed]'); ?>
        </div>
    </div>

    <!-- EVENTS -->
    <div class="widget events-widget">
        <h4 class="widget-title">Agenda de eventos</h4>
        <ul class="events-list">
            <?php 
            if ( function_exists('tribe_get_events') ) :
                $sidebar_events = tribe_get_events(array(
                    'posts_per_page' => 4,
                    'start_date' => date('Y-m-d H:i:s')
                ));
                
                if ( !empty($sidebar_events) ) :
                    foreach ( $sidebar_events as $event ) : 
                        $day = tribe_get_start_date($event, false, 'd');
                        $month = tribe_get_start_date($event, false, 'M');
            ?>
                <li>
                    <a href="<?php echo get_permalink($event->ID); ?>" style="display: flex; align-items: center; text-decoration: none; color: inherit; width: 100%;">
                        <div class="event-date">
                            <span class="month" style="text-transform: uppercase;"><?php echo $month; ?></span>
                            <span class="day"><?php echo $day; ?></span>
                        </div>
                        <div class="event-name"><?php echo $event->post_title; ?></div>
                    </a>
                </li>
            <?php 
                    endforeach;
                else: 
            ?>
                <li><div class="event-name">Nenhum evento próximo.</div></li>
            <?php 
                endif; 
            endif;
            ?>
        </ul>
    </div>

    <!-- TAGS & CATS -->
    <div class="widget tags-widget">
        <h4 class="widget-title">Categorias e Tags</h4>
        <div class="tags-cloud">
            <?php 
            // Gets popular categories
            $categories = get_categories(array(
                'orderby' => 'count',
                'order'   => 'DESC',
                'number'  => 5
            ));
            foreach( $categories as $category ) {
                echo '<a href="' . get_category_link( $category->term_id ) . '" class="category-badge">' . $category->name . '</a>';
            }
            
            // Gets popular tags
            $tags = get_tags(array(
                'orderby' => 'count',
                'order'   => 'DESC',
                'number'  => 8
            ));
            foreach ( $tags as $tag ) {
                echo '<a href="' . get_tag_link( $tag->term_id ) . '" class="tag-pill">' . $tag->name . '</a>';
            }
            ?>
        </div>
    </div>



</div>