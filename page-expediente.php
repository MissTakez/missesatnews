<?php
/*
Template Name: Expediente
*/
get_header(); ?>

<main class="single-post-container">
    
    <!-- MAIN CONTENT GRID -->
    <div class="container main-wrapper">
        
        <article class="single-article-content">

            <!-- PAGE HEADER -->
            <header class="article-header">
                <h1 class="entry-title">Expediente</h1>
            </header>
            
            <!-- PAGE CONTENT -->
            <div class="entry-content">
                <p><strong>Diretora de Redação</strong> - Danae Stephan</p>
                <p><strong>Diretora de Operações e Tecnologia</strong> - Kika Pontes</p>
                <p><strong>Diretora Comercial</strong> - Daniela Mozer</p>
                <p><strong>Diretora de Parcerias</strong> - Cathy Birle</p>
                <br><br><br>
                <p><strong>Anuncie:</strong> <a href="mailto:miss@misses-at.work">miss@misses-at.work</a></p>
            </div>

        </article>

        <!-- SIDEBAR -->
        <aside class="sidebar-content">
            <?php get_sidebar(); ?>
        </aside>

    </div>

</main>

<?php get_footer(); ?>
