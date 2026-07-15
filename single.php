<?php get_header(); ?>

<main class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article class="content-card">
                    <h1 class="page-title"><?php the_title(); ?></h1>
                    <p class="text-muted"><?php echo esc_html(get_the_date()); ?></p>
                    <?php the_content(); ?>
                </article>
            <?php endwhile; endif; ?>
        </div>
        <div class="col-lg-4">
            <?php get_sidebar(); ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
