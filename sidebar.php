<aside class="sidebar">
    <?php if (is_active_sidebar('sidebar-1')) : ?>
        <?php dynamic_sidebar('sidebar-1'); ?>
    <?php else : ?>
        <div class="content-card">
            <h5>About ADEMMA</h5>
            <p>Premium construction and real estate development company in Lagos, Nigeria.</p>
        </div>
    <?php endif; ?>
</aside>
