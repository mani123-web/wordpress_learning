<?php get_header(); ?>

<div class="container mx-auto py-8 px-4">
    <h1 class="text-3xl font-bold mb-6 text-gray-900">Products</h1>

    <?php
    $query = new WP_Query([
        'post_type'      => 'product',
        'posts_per_page' => 10,
        'paged'          => get_query_var('paged', 1),
    ]);

    if ($query->have_posts()) : ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php while ($query->have_posts()) : $query->the_post(); ?>
                <article id="post-<?php the_ID(); ?>" class="bg-white rounded-lg shadow p-4">
                    <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium', ['class' => 'w-full rounded mb-3']); ?>
                        </a>
                    <?php endif; ?>
                    <h2 class="text-xl font-semibold mb-2">
                        <a href="<?php the_permalink(); ?>" class="text-gray-800 hover:text-blue-600">
                            <?php the_title(); ?>
                        </a>
                    </h2>
                    <p class="text-gray-600 text-sm"><?php the_excerpt(); ?></p>
                </article>
            <?php endwhile; ?>
        </div>

        <div class="mt-8">
            <?php echo paginate_links(['total' => $query->max_num_pages]); ?>
        </div>

        <?php wp_reset_postdata(); ?>

    <?php else : ?>
        <p class="text-gray-500">No products found.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
