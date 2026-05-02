<?php
/**
 * Free Divi Child Theme by DiviNationKit
 * Functions.php
 *
 * New to Divi?
 * Want to learn cool tricks and features with our Divi tutorials: https://www.divinationkit.com/blog/
 *
 * Discover our premium Divi products: https://www.divinationkit.com/shop/
 *
 */
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) {
    exit;
}

function divi_child_enqueue_scripts() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_script( 'dina-custom-js', get_stylesheet_directory_uri() . '/js/scripts.js', array( 'jquery' ) );
}

add_action( 'wp_enqueue_scripts', 'divi_child_enqueue_scripts' );

//you can add custom functions below this line:

// Allow admin to upload JSON and SVG files
function cc_mime_types( $mimes ) {
    // Ensure $mimes is always an array
    if ( !is_array( $mimes ) ) {
        $mimes = array();
    }

    if ( is_admin() ) {
        $mimes['json'] = 'application/json';
        $mimes['svg']  = 'image/svg+xml';
    }

    return $mimes;
}

add_filter( 'upload_mimes', 'cc_mime_types' );
/**
 * [expandable] shortcode
 *
 * Usage:
 *   [expandable words="50"]Your long text here...[/expandable]
 *
 * Attributes:
 *   words – word limit before truncating (default: 50)
 *   more  – expand link label           (default: "Read More")
 *   less  – collapse link label         (default: "Read Less")
 */
add_shortcode( 'expandable', function ( $atts, $content = '' ) {

    $atts = shortcode_atts(
        array(
            'words' => 30,
            'more'  => 'Read More',
            'less'  => 'Read Less',
        ),
        $atts,
        'expandable'
    );

    $limit   = max( 1, (int) $atts['words'] );
    $content = do_shortcode( wp_kses_post( $content ) );

    // Get plain text word count (for limit check only)
    $plain_text = trim( wp_strip_all_tags( $content ) );
    $words      = preg_split( '/\s+/u', $plain_text, -1, PREG_SPLIT_NO_EMPTY );

    if ( count( $words ) <= $limit ) {
        return $content;
    }

    // Create excerpt safely
    $excerpt_words = array_slice( $words, 0, $limit );
    $excerpt       = implode( ' ', $excerpt_words );

    static $i = 0;
    $id       = 'expandable-' . ++$i;

    return sprintf(
        '<div id="%1$s" class="expandable-wrapper">
            <div class="exp-content">
                %4$s
            </div>
            <a href="#" class="exp-toggle">%2$s</a>
        </div>

        <script>
        (function(){
            var container = document.getElementById("%1$s");
            if (!container) return;

            var content = container.querySelector(".exp-content");
            var button  = container.querySelector(".exp-toggle");

            var collapsedHeight = 80; // adjust this height

            // set initial state
            content.style.maxHeight = collapsedHeight + "px";
            content.style.overflow = "hidden";
            content.style.transition = "max-height 0.4s ease";

            var expanded = false;

            button.onclick = function(e){
                e.preventDefault();

                if (!expanded) {
                    content.style.maxHeight = content.scrollHeight + "px";
                    button.textContent = "%3$s";
                } else {
                    content.style.maxHeight = collapsedHeight + "px";
                    button.textContent = "%2$s";
                }

                expanded = !expanded;
            };
        })();
        </script>',
        esc_attr( $id ),
        esc_html( $atts['more'] ),
        esc_html( $atts['less'] ),
        $content
    );
} );