<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Critical CSS Inline (Mobile-First Speed Optimizer) -->
    <style>
        /* CRITICAL: Sistema fonts only - Google Fonts load async */
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Oxygen,Ubuntu,Cantarell,sans-serif;background:#fff;color:#1a1a1a;line-height:1.6;overflow-x:hidden}
        img{max-width:100%;height:auto;display:block}
        .container{max-width:1140px;width:100%;margin:0 auto;padding:0 20px}
        .site-header{background:#fff;text-align:center;padding:15px 0;border-bottom:1px solid #eee;margin-bottom:20px;position:relative}
        .logo h1{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;font-size:2.2rem;text-transform:uppercase;color:#000;margin:0;line-height:1;font-weight:700;letter-spacing:-0.5px}
        .logo span{color:#7b1fa2 !important}
        .main-nav{margin-top:15px;border-top:1px solid #f0f0f0;padding-top:10px}
        .main-nav ul{list-style:none;display:flex;justify-content:center;gap:20px;flex-wrap:wrap}
        .main-nav a{font-weight:700;text-transform:uppercase;font-size:.85rem;color:#333;text-decoration:none;padding:5px 10px;display:block}
        .mobile-menu-toggle{display:none;position:absolute;right:15px;top:20px;background:0 0;border:none;padding:10px;cursor:pointer;z-index:100}
        .hamburger-line{display:block;width:25px;height:3px;background:#333;margin:5px 0;transition:all .3s}
        .home-hero-grid{display:grid;gap:20px;margin-bottom:30px}
        .hero-card-large{position:relative}
        .hero-card-large .thumb-large{width:100%;height:auto;aspect-ratio:16/9;object-fit:cover;border-radius:4px;background:#f5f5f5}
        .hero-card-large h2{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;font-size:1.35rem;font-weight:900;line-height:1.2;margin:10px 0;color:#000}
        .tag-cat{background:#7b1fa2;color:#fff !important;font-size:.65rem;padding:3px 8px;text-transform:uppercase;font-weight:700;display:inline-block;margin-bottom:5px;border-radius:2px}
        @media(max-width:768px){
            .mobile-menu-toggle{display:block}
            .main-nav{display:none;position:absolute;top:100%;left:0;right:0;background:#fff;border-top:1px solid #eee;padding:10px 0;z-index:99;box-shadow:0 4px 6px rgba(0,0,0,.1)}
            .main-nav.active{display:block}
            .main-nav ul{flex-direction:column;gap:0}
            .main-nav a{padding:12px 20px;border-bottom:1px solid #f5f5f5}
        }
        @media(min-width:769px){
            .logo h1{font-size:3rem}
            .hero-card-large h2{font-size:1.5rem}
        }
    </style>
    
    <?php if( function_exists('the_field') ) { the_field('script_head', 'option'); } ?>
    
    <?php 
    // OLD FIX REMOVED (Conflicted with new robust fix)
    ?>
    
    <!-- Schema.org Implementation (Static Global) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "WebSite",
      "name": "Misses At News",
      "alternateName": "Misses at Work News",
      "url": "https://news.misses-at.work/",
      "description": "Portal de notícias que empodera vozes femininas através da tecnologia e inovação",
      "publisher": {
        "@type": "Organization",
        "name": "Misses at Work",
        "url": "https://news.misses-at.work/",
        "logo": {
          "@type": "ImageObject",
          "url": "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRn2s5ScPv_MpbAD6d1k0G66PwAIzRMa_-WIA&s"
        },
        "sameAs": [
          "https://www.instagram.com/missesatwork",
          "https://www.linkedin.com/company/missesatwork",
          "https://youtube.com/@missesatwork"
        ]
      },
      "inLanguage": "pt-BR",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://news.misses-at.work/?s={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>
    
    <!-- CRITICAL FIXES - PURE CSS STABILITY -->
    <style>
    /* 1. FORCE COLORS (GLOBAL FIXES) */
    .logo span { color: #7b1fa2 !important; } /* HEADER: AT Purple */
    
    .tag-cat, 
    .footer-logo, 
    .footer-logo span,
    .footer-brand p, 
    .footer-list a, 
    .footer-bottom,
    .newsletter-signup h3,
    .widget_newsletterwidget h2,
    a[href*="instagram"], 
    .instagram-button {
        color: #fff !important; /* Forces White Text */
    }

    /* 2. TRIBE EVENTS - REMOVE BLACK BLOCK (BACKGROUNDS) */
    .tribe-events-view, 
    #tribe-events-content, 
    .tribe-common-l-container,
    .tribe-events-content-wrapper {
        background: transparent !important;
        background-color: transparent !important;
        border: none !important;
    }

    /* 3. TRIBE EVENTS - CARD STYLING (WHITE BG, BLACK TEXT) */
    .tribe-events-view .tribe-events-calendar-list__event-row,
    .tribe-events-view .tribe-events-calendar-list__event-row--featured,
    .tribe-events-view article.tribe-events-calendar-list__event {
        background-color: #ffffff !important;
        background: #ffffff !important;
        color: #000000 !important;
        border: none !important;
    }

    /* FIX: Force inner elements to have TRANSPARENT background to remove 'Black Blocks' */
    .tribe-events-view .tribe-events-calendar-list__event-row div,
    .tribe-events-view .tribe-events-calendar-list__event-row header,
    .tribe-events-view .tribe-events-calendar-list__event-row a,
    .tribe-events-view .tribe-events-calendar-list__event-row article,
    .tribe-events-view .tribe-events-calendar-list__event-row .tribe-events-calendar-list__event-description,
    .tribe-events-view .tribe-events-calendar-list__event-row .tribe-events-calendar-list__event-title {
        background-color: transparent !important;
        background: transparent !important;
    }

    /* 4. TRIBE EVENTS - CONTENT TEXT COLOR */
    /* Target specific text elements to avoid breaking icons/buttons */
    .tribe-events-view .tribe-events-calendar-list__event-row h3,
    .tribe-events-view .tribe-events-calendar-list__event-row a,
    .tribe-events-view .tribe-events-calendar-list__event-row p,
    .tribe-events-view .tribe-events-calendar-list__event-row time,
    .tribe-events-view .tribe-events-calendar-list__event-row .tribe-events-calendar-list__event-date-tag-daynum {
        color: #000000 !important;
    }

    /* 5. PROTECT PURPLE TAGS INSIDE EVENTS */
    .tribe-events-view .tribe-events-calendar-list__event-row .tag-cat {
        color: #fff !important;
    }
    </style>
    
    <?php wp_head(); ?>
    
    <!-- No JS Fixes needed - CSS covers it -->
</head>
<body <?php body_class(); ?>>

<div class="container">
    <div class="ad-container-topo" style="margin-bottom: 0;">
        <?php if( function_exists('the_field') ) { the_field('ad_topo', 'option'); } ?>
    </div>
</div>

<header class="site-header">
    <div class="container">
        <div class="logo">
            <a href="<?php echo home_url(); ?>">
                <h1>MISSES <span>AT</span> NEWS</h1>
            </a>
        </div>
        
        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" aria-label="Toggle menu">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>
        
        <nav class="main-nav">
            <?php 
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container' => false,
                'fallback_cb' => false
            )); 
            ?>
        </nav>
    </div>
</header>