<?php get_header(); ?>
<div class='p-20 w-full flex justify-center items-center flex-col mb-2'>
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class='flex'>
                <div class='w-full mb-4'><?php the_post_thumbnail('medium'); ?></div>
            </div>
        <?php endif; ?>

        <h1 class='text-2xl font-bold'><?php the_title(); ?></h1>
        <?php the_content(); ?>

        <?php
        
        if ( comments_open() || get_comments_number() ) :
            comments_template();
        endif;
        ?>

    <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>