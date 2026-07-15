<?php get_header(); ?>

<main class="container py-5">
    <h1 class="page-title">Archive</h1>
    <div class="row g-4">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="col-lg-6">
                <article class="content-card h-100">
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <p><?php the_excerpt(); ?></p>
                </article>
            </div>
        <?php endwhile; else : ?>
            <p>No posts found.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
