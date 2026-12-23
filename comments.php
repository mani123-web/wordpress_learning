<?php
if ( post_password_required() ) {
    return;
}
?>

<div class="w-full max-w-2xl mx-auto mt-10 px-4">

    <?php if ( have_comments() ) : ?>
        <h2 class="text-xl font-bold mb-6">
            <?php
            $comment_count = get_comments_number();
            echo $comment_count . ' ' . ( $comment_count == 1 ? 'Comment' : 'Comments' );
            ?>
        </h2>

        <ul class="space-y-4 mb-8 list-none pl-0">
            <?php
            wp_list_comments( array(
                'style'      => 'ul',
                'short_ping' => true,
                'callback'   => 'custom_comment_template',
            ) );
            ?>
        </ul>

        <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
            <div class="flex justify-center gap-4 mb-8 text-sm text-blue-600">
                <?php previous_comments_link( '&larr; Older Comments' ); ?>
                <?php next_comments_link( 'Newer Comments &rarr;' ); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() ) : ?>
        <p class="text-gray-500 italic">Comments are closed.</p>
    <?php endif; ?>

    <?php
    $comment_form_args = array(
        'class_form'    => 'space-y-4',
        'title_reply'   => 'Leave a Comment',
        'title_reply_before' => '<h3 class="text-lg font-bold mb-4">',
        'title_reply_after'  => '</h3>',
        'comment_field' => '<textarea id="comment" name="comment" rows="4" required
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Write your comment..."></textarea>',
        'fields' => array(
            'author' => '<input type="text" id="author" name="author" placeholder="Name" required
                            class="w-full border border-gray-300 rounded-lg p-3 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500">',
            'email'  => '<input type="email" id="email" name="email" placeholder="Email" required
                            class="w-full border border-gray-300 rounded-lg p-3 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500">',
        ),
        'submit_button' => '<button type="submit" class="bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-blue-700 transition">Post Comment</button>',
    );
    comment_form( $comment_form_args );
    ?>

</div>

<?php
// Custom callback for each individual comment
function custom_comment_template( $comment, $args, $depth ) {
    ?>
    <li <?php comment_class( 'border border-gray-200 rounded-lg p-4' ); ?> id="comment-<?php comment_ID(); ?>">
        <div class="flex items-start gap-3">
            <div class="shrink-0">
                <?php echo get_avatar( $comment, 40, '', '', array( 'class' => 'rounded-full' ) ); ?>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <span class="font-semibold"><?php comment_author(); ?></span>
                    <span class="text-xs text-gray-400"><?php echo get_comment_date(); ?></span>
                </div>
                <div class="text-gray-700">
                    <?php comment_text(); ?>
                </div>
                <?php
                comment_reply_link( array_merge( $args, array(
                    'reply_text' => 'Reply',
                    'depth'      => $depth,
                    'max_depth'  => $args['max_depth'],
                    'before'     => '<div class="mt-2 text-sm text-blue-600">',
                    'after'      => '</div>',
                ) ) );
                ?>
            </div>
        </div>
    <?php
}