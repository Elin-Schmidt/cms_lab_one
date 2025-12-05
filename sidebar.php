<aside class="sidebar">
    <?php if (!is_admin()): ?>
        <?php if (is_active_sidebar('sidebar-1')): ?>
            <?php dynamic_sidebar('sidebar-1'); ?>
        <?php else: ?>
            <p>Lägg till widgets i sidopanelen via Utseende → Widgets.</p>
        <?php endif; ?>
    <?php endif; ?>
</aside>
