<aside class="lg:col-span-1">
            <?php if ( is_active_sidebar( 'sidebar' ) ) : ?>
                <div class="space-y-4">
                    <?php dynamic_sidebar( 'sidebar' ); ?>
                </div>
            <?php endif; ?>
        </aside>