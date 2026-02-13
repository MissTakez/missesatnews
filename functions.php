<?php
// 1. Configuração Inicial do Tema
function misses_news_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    
    register_nav_menus(array(
        'primary' => 'Menu Principal (Header)',
        'footer'  => 'Menu Rodapé'
    ));
    
    // Fix: Add Custom Editor Styles
    add_editor_style('editor-style.css');
}
add_action('after_setup_theme', 'misses_news_setup');

// 2. Carregar Estilos e Fontes
// 2. Carregar Estilos e Fontes
function misses_news_styles() {
    // 1. Preconnect APENAS para recursos críticos (Reduz DNS lookups)
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    
    // Note: FontAwesome e HubSpot carregam sem preconnect para reduzir DNS lookups iniciais
    
    // 2. Enfileirar estilos (Enqueue)
    wp_enqueue_style('main-style', get_stylesheet_uri(), array(), '2.50'); // Versão atualizada para forçar cache
    
    // Font Awesome (CDN)
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');
    
    // Tribe Events Custom Fixes & Styles (Carrega DEPOIS de tudo)
    wp_enqueue_style('tribe-custom', get_template_directory_uri() . '/tribe-custom.css', array('main-style'), '108.0');
    
    // Scripts JS
    wp_enqueue_script('mobile-menu', get_template_directory_uri() . '/js/mobile-menu.js', array(), '1.0.0', true);
    wp_enqueue_script('newsletter', get_template_directory_uri() . '/js/newsletter.js', array(), '1.0.0', true);
    wp_localize_script('newsletter', 'missesNewsletterData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('newsletter_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'misses_news_styles');

// 2.1 PRELOAD LCP IMAGE (Simplified - Direct URL only)
function misses_preload_hero_image() {
    $image_url = '';

    if ( is_front_page() ) {
        // Otimização: Tenta usar a query global se disponível
        global $wp_query;
        if ( isset($wp_query->posts[0]) && has_post_thumbnail($wp_query->posts[0]->ID) ) {
            $image_url = get_the_post_thumbnail_url($wp_query->posts[0]->ID, 'large');
        } else {
            // Fallback: Query rápida
            $hero_query = new WP_Query(array(
                'post_type' => 'artigo',
                'posts_per_page' => 1,
                'fields' => 'ids',
                'meta_query' => array(
                    array('key' => 'mostrar_nos_destaques', 'value' => '1', 'compare' => '=')
                )
            ));
            
            if ($hero_query->have_posts()) {
                $post_id = $hero_query->posts[0];
                if (has_post_thumbnail($post_id)) {
                    $image_url = get_the_post_thumbnail_url($post_id, 'large');
                }
            }
            wp_reset_postdata();
        }
    } elseif ( is_single() && has_post_thumbnail() ) {
        $image_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
    }

    if ($image_url) {
        // Preload simples e direto (sem srcset para evitar confusão)
        echo '<link rel="preload" as="image" href="' . esc_url($image_url) . '" fetchpriority="high">' . "\n";
    }
}
add_action('wp_head', 'misses_preload_hero_image', 1);

// FUNÇÃO PARA DEFERIR CSS (ASYNC LOAD) - Conservadora (Evita quebras)
function misses_defer_styles( $tag, $handle, $src ) {
    // Lista APENAS de estilos que NÃO quebram funcionalidade
    $defer_handles = array(
        'wp-block-library',       // Gutenberg blocks (se não usar)
        'global-styles'           // WordPress global styles
    );
    
    // Padrões de URL - APENAS Instagram Feed (abaixo da dobra)
    $defer_url_patterns = array(
        'sbi-styles'              // Instagram Feed (seguro para deferir)
    );
    
    // Verifica handle
    $should_defer = in_array($handle, $defer_handles);
    
    // Verifica padrões de URL
    if (!$should_defer) {
        foreach ($defer_url_patterns as $pattern) {
            if (strpos($src, $pattern) !== false) {
                $should_defer = true;
                break;
            }
        }
    }
    
    if ($should_defer) {
        return '<link rel="preload" href="' . esc_url($src) . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n" . '<noscript>' . $tag . '</noscript>';
    }

    return $tag;
}
add_filter('style_loader_tag', 'misses_defer_styles', 10, 3);

// 3. Registrar CPTs (Artigo e Opinião)
// MODIFIED: Removed 'taxonomies' arg to prevent auto-menu duplication
function misses_register_cpts() {
    register_post_type('artigo', array(
        'labels' => array('name' => 'Artigos', 'singular_name' => 'Artigo'),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'artigo'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions'), 
        'show_in_rest' => true, 
        // Taxonomies registered below
    ));
    
    register_post_type('opiniao', array(
        'labels' => array('name' => 'Opiniões', 'singular_name' => 'Opinião'),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'opiniao'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'author'),
        'show_in_rest' => true,
        // Taxonomies registered below
    ));
    
    // Explicitly associate taxonomies (Better control)
    register_taxonomy_for_object_type('category', 'artigo');
    register_taxonomy_for_object_type('post_tag', 'artigo');
    register_taxonomy_for_object_type('category', 'opiniao');
}
add_action('init', 'misses_register_cpts');

// 11. DEDUPLICATE ADMIN MENUS - AGGRESSIVE FIX
function misses_remove_duplicate_submenus() {
    global $submenu;
    
    // Target CPTs
    $screens = array('edit.php?post_type=artigo', 'edit.php?post_type=opiniao');
    
    foreach ($screens as $screen) {
        if (isset($submenu[$screen]) && is_array($submenu[$screen])) {
            $seen_labels = array();
            
            // Loop through checks - we must iterate over a copy or use keys carefully because we are unsetting
            foreach ($submenu[$screen] as $key => $item) {
                $title = $item[0];
                
                // Specifically target the problem links
                if (in_array($title, array('Categorias', 'Tags', 'Artigos', 'Opiniões'))) {
                    // If we have seen this label already for this screen, kill it
                    if (in_array($title, $seen_labels)) {
                        unset($submenu[$screen][$key]);
                    } else {
                        // Mark as seen, so we keep the FIRST one only
                        $seen_labels[] = $title;
                    }
                }
            }
        }
    }
}
// Run very late to catch everything
add_action('admin_menu', 'misses_remove_duplicate_submenus', 9999);


// 9. MOVE Categories and Tags to Bottom & Force Hide from Sidebar
function misses_relocate_and_hide_sidebar_taxonomies() {
    $screens = array('artigo', 'opiniao');
    
    foreach ($screens as $screen) {
        // 1. Remove from Sidebar ('side')
        remove_meta_box('categorydiv', $screen, 'side');
        remove_meta_box('tagsdiv-post_tag', $screen, 'side');
        
        // 2. Add to Normal (Main Column, Bottom) - Satisfaction of "return categories"
        //    Using 'normal' context with 'high' priority to ensure visibility below editor
        add_meta_box(
            'categorydiv',
            'Categorias',
            'post_categories_meta_box',
            $screen,
            'normal', // Moves to bottom
            'high',
            array('taxonomy' => 'category')
        );

        if ($screen === 'artigo') {
            add_meta_box(
                'tagsdiv-post_tag',
                'Tags',
                'post_tags_meta_box',
                $screen,
                'normal', // Moves to bottom
                'high',
                array('taxonomy' => 'post_tag')
            );
        }
    }
}
// Using 'do_meta_boxes' is often more reliable for moving existing boxes
add_action('do_meta_boxes', 'misses_relocate_and_hide_sidebar_taxonomies');

// 10. CSS Fail-safe: Hide Sidebar Instances ONLY
// This ensures that IF the remove_meta_box fails to clear the sidebar version, CSS hides it.
function misses_admin_sidebar_css_fix() {
    global $post_type;
    if (in_array($post_type, array('artigo', 'opiniao'))) {
        echo '<style>
            /* Specially target the boxes if they appear in the side-sortables (Right Sidebar) */
            #side-sortables #categorydiv,
            #side-sortables #tagsdiv-post_tag,
            .block-editor-editor-skeleton__sidebar .components-panel__body.taxonomy-panel-category,
            .block-editor-editor-skeleton__sidebar .components-panel__body.taxonomy-panel-post_tag {
                display: none !important;
            }
            
            /* Ensure the ones in "Normal" (Advanced) column are VISIBLE */
            #normal-sortables #categorydiv,
            #normal-sortables #tagsdiv-post_tag,
            #advanced-sortables #categorydiv,
            #advanced-sortables #tagsdiv-post_tag {
                display: block !important;
            }
        </style>';
    }
}
add_action('admin_head', 'misses_admin_sidebar_css_fix');

// 4. Registrar Sidebar (Widgets)
function misses_widgets_init() {
    register_sidebar( array(
        'name'          => 'Sidebar Principal',
        'id'            => 'main-sidebar',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar( array(
        'name'          => 'Widget Eventos',
        'id'            => 'events-sidebar',
        'description'   => 'Arraste o widget do The Events Calendar aqui.',
        'before_widget' => '<div class="events-widget-container">',
        'after_widget'  => '</div>',
    ));
}
// FUNÇÃO PARA DEFERIR SCRIPT (ASYNC JS) - Unused JS Optimization
// Função Otimizada: Deferir Tudo (Inclusive jQuery para Mobile Speed)
function misses_defer_scripts( $tag, $handle, $src ) {
    // CRITICAL FIX: Nunca deferir scripts no painel administrativo (Quebra Editor)
    if ( is_admin() ) {
        return $tag;
    }

    // Lista de exceções (scripts que NÃO devem ser deferred - Apenas essenciais para o FCP)
    $exclude_handles = array( 
        // 'jquery', // Removed for speed
        // 'jquery-core', // Removed for speed
        // 'jquery-migrate' // Removed for speed
        'mobile-menu' // Manter menu interativo rapidamente se necessário, ou deferir também
    );
    
    if ( in_array( $handle, $exclude_handles ) ) {
        return $tag;
    }
    
    // Adiciona defer="defer" para todos os outros scripts
    if ( strpos( $tag, 'defer' ) === false ) {
         return str_replace( ' src', ' defer="defer" src', $tag );
    }
    
    return $tag;
}
add_filter( 'script_loader_tag', 'misses_defer_scripts', 10, 3 );

// Move jQuery to Footer (Aggressive Optimization)
function misses_move_jquery_to_footer() {
    if ( ! is_admin() ) {
        wp_deregister_script( 'jquery' );
        wp_register_script( 'jquery', includes_url( '/js/jquery/jquery.min.js' ), false, NULL, true );
        wp_enqueue_script( 'jquery' );
    }
}
add_action( 'init', 'misses_move_jquery_to_footer' );

// 5. Página de Opções ACF (Ads)
if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title'    => 'Gerenciar Anúncios',
        'menu_title'    => 'Anúncios (Ads)',
        'menu_slug'     => 'theme-ads-settings',
        'redirect'      => false
    ));
}
// 6. HOTFIX: Forçar cores claras nos Eventos (Critical CSS)
// 6. HOTFIX: Forçar cores claras nos Eventos e Página Interna (Critical CSS)
// 6. HOTFIX: Forçar cores claras nos Eventos e Página Interna (Critical CSS)
// 6. Fix CSS removido e transferido para style.css para evitar JS Reflows.

// Newsletter Subscription Handler
function misses_subscribe_newsletter() {
    // Verify nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'newsletter_nonce')) {
        wp_send_json_error(array('message' => 'Erro de segurança.'));
        return;
    }
    
    // Validate email
    $email = sanitize_email($_POST['email']);
    if (!is_email($email)) {
        wp_send_json_error(array('message' => 'Email inválido.'));
        return;
    }
    
    // Check if HubSpot plugin is active and has the function
    if (function_exists('hbspt_forms_submit')) {
        // Use HubSpot's native function if available
        $result = hbspt_forms_submit(array(
            'email' => $email
        ));
        
        if ($result) {
            wp_send_json_success(array('message' => 'Inscrição realizada com sucesso!'));
        } else {
            wp_send_json_error(array('message' => 'Erro ao processar inscrição.'));
        }
    } else {
        // Use HubSpot Forms API directly
        $portal_id = '39966365';
        $form_guid = '4d3e06a9-58cb-499f-9599-f9bf125753f4';
        
        if (empty($portal_id) || empty($form_guid)) {
            // Fallback: Just save to WordPress database
            global $wpdb;
            $table_name = $wpdb->prefix . 'newsletter_subscribers';
            
            $wpdb->insert(
                $table_name,
                array(
                    'email' => $email,
                    'subscribed_at' => current_time('mysql')
                )
            );
            
            wp_send_json_success(array('message' => 'Inscrição realizada! (Configurar HubSpot para integração completa)'));
        } else {
            // Send to HubSpot API
            $endpoint = "https://api.hsforms.com/submissions/v3/integration/submit/{$portal_id}/{$form_guid}";
            
            $data = array(
                'fields' => array(
                    array(
                        'objectTypeId' => '0-1',
                        'name' => 'email',
                        'value' => $email
                    ),
                    array(
                        'objectTypeId' => '0-1',
                        'name' => 'hs_marketable_status',
                        'value' => 'true'
                    ),
                    array(
                        'objectTypeId' => '0-1',
                        'name' => 'hs_email_optout',
                        'value' => 'false'
                    )
                ),
                'context' => array(
                    'pageUri' => home_url($_SERVER['REQUEST_URI']),
                    'pageName' => get_bloginfo('name')
                ),
                'legalConsentOptions' => array(
                    'consent' => array(
                        'consentToProcess' => true,
                        'text' => 'Eu concordo em receber comunicações do Misses At News.',
                        'communications' => array(
                            array(
                                'value' => true,
                                'subscriptionTypeId' => 'MARKETING_INFORMATION',
                                'text' => 'Eu concordo em receber emails de marketing do Misses At News.'
                            )
                        )
                    )
                )
            );
            
            $response = wp_remote_post($endpoint, array(
                'headers' => array('Content-Type' => 'application/json'),
                'body' => json_encode($data),
                'timeout' => 15
            ));
            
            if (is_wp_error($response)) {
                // Save to database as fallback
                global $wpdb;
                $table_name = $wpdb->prefix . 'newsletter_subscribers';
                $wpdb->insert(
                    $table_name,
                    array(
                        'email' => $email,
                        'subscribed_at' => current_time('mysql')
                    )
                );
                wp_send_json_success(array('message' => 'Inscrição realizada com sucesso!'));
            } else {
                $response_code = wp_remote_retrieve_response_code($response);
                $response_body = wp_remote_retrieve_body($response);
                
                // HubSpot returns 200, 201, or 204 for success
                if (in_array($response_code, array(200, 201, 204))) {
                    wp_send_json_success(array('message' => 'Inscrição realizada com sucesso!'));
                } else {
                    // Save to database as fallback even if HubSpot fails
                    global $wpdb;
                    $table_name = $wpdb->prefix . 'newsletter_subscribers';
                    $wpdb->insert(
                        $table_name,
                        array(
                            'email' => $email,
                            'subscribed_at' => current_time('mysql')
                        )
                    );
                    // Still return success to user
                    wp_send_json_success(array('message' => 'Inscrição realizada com sucesso!'));
                }
            }
        }
    }
}
add_action('wp_ajax_subscribe_newsletter', 'misses_subscribe_newsletter');
add_action('wp_ajax_nopriv_subscribe_newsletter', 'misses_subscribe_newsletter');

// Create newsletter subscribers table on theme activation
function misses_create_newsletter_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'newsletter_subscribers';
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        email varchar(100) NOT NULL,
        subscribed_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY email (email)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
add_action('after_switch_theme', 'misses_create_newsletter_table');
// 7. Schema.org JSON-LD (Adicionado via solicitação)
// 7. Schema.org JSON-LD (Adicionado via solicitação)
// 7. Schema.org JSON-LD (FIXED & SAFER)
function misses_add_schema_json_ld() {
    // Helper seguro para limpar texto para JSON
    $clean_schema_text = function($text) {
        if (empty($text)) return '';
        $text = wp_strip_all_tags($text); // Remove HTML
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8'); // Converte entities para caracteres reais
        $text = preg_replace('/[\r\n\t]+/', ' ', $text); // Remove quebras de linha e tabs
        $text = trim($text);
        return $text;
    };

    // 1. Dados Básicos da Organização
    $logo_url = has_custom_logo() ? wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full') : get_template_directory_uri() . '/img/logo.png';
    
    $organization = array(
        '@type'      => 'Organization',
        '@id'        => home_url('/#organization'),
        'name'       => get_bloginfo('name'),
        'url'        => home_url('/'),
        'logo'       => array(
            '@type' => 'ImageObject',
            'url'   => $logo_url
        ),
        'sameAs'     => array(
            'https://www.instagram.com/missesatwork',
            'https://www.linkedin.com/company/missesatwork',
            'https://youtube.com/@missesatwork'
        )
    );

    // 2. Dados do Site (WebSite)
    $website = array(
        '@type'      => 'WebSite',
        '@id'        => home_url('/#website'),
        'url'        => home_url('/'),
        'name'       => get_bloginfo('name'),
        'description' => $clean_schema_text(get_bloginfo('description')),
        'publisher'  => array('@id' => home_url('/#organization')),
        'potentialAction' => array(
            '@type'       => 'SearchAction',
            'target'      => home_url('/?s={search_term_string}'),
            'query-input' => 'required name=search_term_string'
        )
    );

    // 3. Montar o Grafo Principal
    $graph = array(
        $organization,
        $website
    );

    // 4. Schema para Artigos (Single Post)
    if (is_single() && !is_attachment()) {
        global $post;
        $author_id = $post->post_author;
        $image_url = has_post_thumbnail() ? get_the_post_thumbnail_url($post->ID, 'full') : '';
        
        $article = array(
            '@type'            => 'NewsArticle',
            'mainEntityOfPage' => array(
                '@type' => 'WebPage',
                '@id'   => get_permalink()
            ),
            'headline'         => $clean_schema_text(get_the_title()),
            'datePublished'    => get_the_date('c'),
            'dateModified'     => get_the_modified_date('c'),
            'author'           => array(
                '@type' => 'Person',
                'name'  => $clean_schema_text(get_the_author_meta('display_name', $author_id)),
                'url'   => get_author_posts_url($author_id)
            ),
            'publisher'        => array('@id' => home_url('/#organization'))
        );
        
        if ($image_url) {
            $article['image'] = array(
                '@type' => 'ImageObject',
                'url'   => $image_url
            );
        }
        
        $graph[] = $article;
    }

    // 5. Schema para Páginas
    if (is_page()) {
        global $post;
        $image_url = has_post_thumbnail() ? get_the_post_thumbnail_url($post->ID, 'full') : '';
        
        $description = get_the_excerpt();
        if (empty($description)) {
            $description = wp_trim_words($post->post_content, 20);
        }
        
        $page = array(
            '@type'            => 'WebPage',
            'headline'         => $clean_schema_text(get_the_title()),
            'description'      => $clean_schema_text($description),
            'publisher'        => array('@id' => home_url('/#organization'))
        );

        if ($image_url) {
            $page['image'] = array(
                '@type' => 'ImageObject',
                'url'   => $image_url
            );
        }

        $graph[] = $page;
    }
    
    // Output com wp_json_encode (Mais seguro que json_encode nativo)
    $schema = array(
        '@context' => 'https://schema.org',
        '@graph'   => $graph
    );
    
    $json_output = wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    
    if ($json_output) {
        echo '<script type="application/ld+json">' . $json_output . '</script>' . "\n";
    }
}
add_action('wp_head', 'misses_add_schema_json_ld');

// 8. Correção erro JS TinyMCE (pt.js 404)
function misses_fix_tinymce_lang( $settings ) {
    // Fix: Forçar inglês para evitar erro 404 do arquivo de tradução ausente
    $settings['language'] = 'en'; 
    
    // Fix: Garantir que o texto seja preto e fundo branco (Safety Default)
    // Removemos estilos agressivos para deixar o WordPress gerenciar o resto
    if ( !isset( $settings['content_style'] ) ) {
        $settings['content_style'] = "";
    }
    
    $settings['content_style'] .= " body { background-color: #fff; color: #000; }";
    
    return $settings;
}
add_filter( 'tiny_mce_before_init', 'misses_fix_tinymce_lang', 20 );

// 12. custom user profile picture (instead of gravatar) 

// 12.1. enqueue media scripts in admin user profile
function misses_enqueue_media_uploader( $hook ) {
    if ( 'profile.php' != $hook && 'user-edit.php' != $hook ) {
        return;
    }
    wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'misses_enqueue_media_uploader' );

// 12.2. add custom profile layout
function misses_user_profile_photo_field( $user ) {
    ?>
    <h3>Foto de Perfil Personalizada</h3>
    
    <table class="form-table">
        <tr>
            <th><label for="misses_custom_avatar">Foto de Perfil</label></th>
            <td>
                <?php
                // get saved media id
                $custom_avatar_id = get_the_author_meta( 'misses_custom_avatar', $user->ID );
                $image_url = '';
                
                if ( $custom_avatar_id ) {
                    $image_url = wp_get_attachment_url( $custom_avatar_id );
                }
                ?>
                
                <!-- image preview -->
                <div id="misses-avatar-preview" style="margin-bottom: 10px;">
                    <?php if ( $image_url ) : ?>
                        <img src="<?php echo esc_url( $image_url ); ?>" style="max-width: 150px; height: auto; border-radius: 50%; border: 2px solid #ddd;" />
                    <?php endif; ?>
                </div>

                <!-- hidden field store id -->
                <input type="hidden" name="misses_custom_avatar" id="misses_custom_avatar" value="<?php echo esc_attr( $custom_avatar_id ); ?>" />
                
                <!-- buttons -->
                <input type="button" class="button button-secondary" id="misses-upload-avatar-btn" value="Selecionar Foto" />
                <input type="button" class="button button-secondary" id="misses-remove-avatar-btn" value="Remover Foto" style="<?php echo $image_url ? 'display:inline-block;' : 'display:none;'; ?>" />

                <p class="description">Carregue uma imagem para substituir o Gravatar padrão.</p>

                <!-- inline js for media uploader -->
                <script type="text/javascript">
                jQuery(document).ready(function($){
                    var mediaUploader;
                    
                    $('#misses-upload-avatar-btn').click(function(e) {
                        e.preventDefault();
                        
                        if (mediaUploader) {
                            mediaUploader.open();
                            return;
                        }
                        
                        mediaUploader = wp.media.frames.file_frame = wp.media({
                            title: 'Selecionar Foto de Perfil',
                            button: {
                                text: 'Usar esta foto'
                            },
                            multiple: false
                        });
                        
                        mediaUploader.on('select', function() {
                            var attachment = mediaUploader.state().get('selection').first().toJSON();
                            
                            // update hidden input
                            $('#misses_custom_avatar').val(attachment.id);
                            
                            // update preview
                            var previewUrl = attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                            $('#misses-avatar-preview').html('<img src="' + previewUrl + '" style="max-width: 150px; height: auto; border-radius: 50%; border: 2px solid #ddd;" />');
                            
                            // show remove button
                            $('#misses-remove-avatar-btn').show();
                        });
                        
                        mediaUploader.open();
                    });
                    
                    $('#misses-remove-avatar-btn').click(function(e){
                         e.preventDefault();
                         $('#misses_custom_avatar').val('');
                         $('#misses-avatar-preview').html('');
                         $(this).hide();
                    });
                });
                </script>
            </td>
        </tr>
    </table>
    <?php
}
add_action( 'show_user_profile', 'misses_user_profile_photo_field' );
add_action( 'edit_user_profile', 'misses_user_profile_photo_field' );

// 12.3. save the field
function misses_save_user_profile_photo( $user_id ) {
    if ( !current_user_can( 'edit_user', $user_id ) ) {
        return false;
    }
    
    // update or delete
    if ( isset( $_POST['misses_custom_avatar'] ) && !empty( $_POST['misses_custom_avatar'] ) ) {
        update_user_meta( $user_id, 'misses_custom_avatar', sanitize_text_field( $_POST['misses_custom_avatar'] ) );
    } else {
        delete_user_meta( $user_id, 'misses_custom_avatar' );
    }
}
add_action( 'personal_options_update', 'misses_save_user_profile_photo' );
add_action( 'edit_user_profile_update', 'misses_save_user_profile_photo' );

// 12.4. filter get_avatar to show our image
function misses_custom_avatar_filter( $avatar, $id_or_email, $size, $default, $alt ) {
    $user_id = false;

    if ( is_numeric( $id_or_email ) ) {
        $user_id = $id_or_email;
    } elseif ( is_object( $id_or_email ) ) {
        if ( ! empty( $id_or_email->user_id ) ) {
            $user_id = $id_or_email->user_id;
        }
    } else {
        $user = get_user_by( 'email', $id_or_email );
        if ( $user ) {
            $user_id = $user->ID;
        }
    }

    if ( $user_id ) {
        $custom_avatar_id = get_user_meta( $user_id, 'misses_custom_avatar', true );
        
        if ( $custom_avatar_id ) {
            $image_url = wp_get_attachment_image_src( $custom_avatar_id, 'thumbnail' ); // use thumbnail size for perf
            
            // if image exists
            if ( $image_url ) {
                $avatar = '<img alt="' . esc_attr( $alt ) . '" src="' . esc_url( $image_url[0] ) . '" class="avatar avatar-' . esc_attr( $size ) . ' photo" height="' . esc_attr( $size ) . '" width="' . esc_attr( $size ) . '" loading="lazy" decoding="async" />';
            }
        }
    }

    return $avatar;
}
add_filter( 'get_avatar', 'misses_custom_avatar_filter', 10, 5 );

// 12.5. CSS Fix for Admin Bar Avatar Size (Prevents Oversized Custom Images)
function misses_admin_bar_avatar_css_fix() {
    if ( is_admin_bar_showing() ) {
        echo '<style>
            /* Force admin bar avatar size to 26px (Default WP size) */
            #wpadminbar .quicklinks li a.ab-item .avatar,
            #wpadminbar .quicklinks li.with-avatar > a img.avatar {
                width: 26px !important;
                height: 26px !important;
                max-width: 26px !important;
                border-radius: 50% !important;
                padding: 0 !important;
                border: none !important;
                vertical-align: middle !important;
            }
            
            /* Profile dropdown avatar size (64px) */
            #wpadminbar .quicklinks .menupop.with-avatar .ab-sub-wrapper .avatar {
                 width: 64px !important;
                 height: 64px !important;
                 max-width: 64px !important;
            }
        </style>';
    }
}
add_action('wp_head', 'misses_admin_bar_avatar_css_fix');
add_action('admin_head', 'misses_admin_bar_avatar_css_fix');

// 13. Remove "Archive:", "Category:", "Tag:" prefixes from titles
add_filter( 'get_the_archive_title', function( $title ) {
    if ( is_category() ) {
        $title = single_cat_title( '', false );
    } elseif ( is_tag() ) {
        $title = single_tag_title( '', false );
    } elseif ( is_author() ) {
        $title = '<span class="vcard">' . get_the_author() . '</span>';
    } elseif ( is_post_type_archive() ) {
        $title = post_type_archive_title( '', false );
    } elseif ( is_tax() ) {
        $title = single_term_title( '', false );
    }
  
    return $title;
});
?>