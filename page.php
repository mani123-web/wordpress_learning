<?php get_header(); ?>

<div class="max-w-7xl mx-auto px-6 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- Main Content -->
        <main class="lg:col-span-3">
            <article class="bg-white rounded-lg shadow p-8">

                <h1 class="text-4xl font-bold mb-6">
                    <?php the_title(); ?>
                </h1>

                <style>
                    .post-content img{
                        max-width: 300px;
                        width: 75%;
                        height: auto;
                        display: block;
                        margin: 20px auto;
                        border-radius: 10px;
                    }
                </style>

                <div class="post-content prose max-w-none">
                    <?php the_content(); ?>
                </div>
<?php the_excerpt(); ?>
            </article>
        </main>

        <!-- Sidebar -->
        <aside class="lg:col-span-1">
            <?php get_sidebar(); ?>
        </aside>

    </div>
</div>

<?php get_footer(); ?>