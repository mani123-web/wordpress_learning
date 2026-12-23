<?php get_header(); ?>

<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- Main content -->
        <div class="lg:col-span-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                    <article class="bg-white rounded-lg shadow overflow-hidden">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'small' ); ?>
                            </a>
                        <?php endif; ?>
                        <div class="p-4">
                            <h2 class="text-xl font-bold mb-2">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <p class="text-gray-500 text-sm mb-3"><?php echo get_the_date(); ?></p>
                            <p class="text-gray-700"><?php the_excerpt(); ?></p>
                            <a href="<?php the_permalink(); ?>" class="inline-block mt-4 text-blue-600 hover:underline">Read more</a>
                        </div>
                    </article>
                <?php endwhile; endif; ?>
            </div>

            <div class="mt-8">
                <?php the_posts_pagination(); ?>
            </div>
        </div><!-- /.lg:col-span-3 -->

        <!-- Sidebar -->
        <?php get_sidebar(); ?>

    </div><!-- /.grid lg:grid-cols-4 -->
</div>

<?php get_footer(); ?>