<?php get_header(); ?>

<main class="container py-5">
    <h1 class="page-title">Welcome to ADEMMA Builder Pro</h1>
    <p>This premium WordPress theme is designed for construction, real estate, and development companies seeking a modern and professional online presence.</p>

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="content-card mb-3">
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p><?php the_excerpt(); ?></p>
        </article>
    <?php endwhile; else : ?>
        <p>No content yet. Create posts or pages to populate your website.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>