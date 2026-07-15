<?php get_header(); ?>

<main class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <h1 class="page-title">Latest Insights</h1>
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article class="content-card mb-4">
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <p class="text-muted"><?php echo esc_html(get_the_date()); ?></p>
                    <p><?php the_excerpt(); ?></p>
                </article>
            <?php endwhile; else : ?>
                <p>No posts found.</p>
            <?php endif; ?>
        </div>
        <div class="col-lg-4">
            <?php get_sidebar(); ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
