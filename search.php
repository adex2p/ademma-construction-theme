<?php get_header(); ?>

<main class="container py-5">
    <h1 class="page-title">Search Results</h1>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="content-card mb-3">
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p><?php the_excerpt(); ?></p>
        </article>
    <?php endwhile; else : ?>
        <p>No results found for your search.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
