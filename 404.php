<?php get_header(); ?>

<main class="container py-5 text-center">
    <h1 class="display-1">404</h1>
    <h2>Page Not Found</h2>
    <p>The page you are looking for could not be found.</p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">Return Home</a>
</main>

<?php get_footer(); ?>
