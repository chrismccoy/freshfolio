<?php
/**
 * Optional HTML minifier.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Open a minifying output buffer on `template_redirect`.
 */
function freshfolio_minify_start_buffer(): void {
    if (
        ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) &&
        ! ( defined( 'DOING_AJAX' ) && DOING_AJAX )
    ) {
        ob_start( 'freshfolio_minify_process_buffer' );
    }
}
add_action( 'template_redirect', 'freshfolio_minify_start_buffer' );

/**
 * Output-buffer callback that runs the full minification
 */
function freshfolio_minify_process_buffer( string $buffer ): string {
    if ( str_starts_with( ltrim( $buffer ), '<?xml' ) ) {
        return $buffer;
    }

    $buffer = freshfolio_minify_normalize_whitespace( $buffer );
    $buffer = freshfolio_minify_process_segments( $buffer );

    return $buffer;
}

/**
 * Normalize line endings to `\n` and drop tab characters.
 */
function freshfolio_minify_normalize_whitespace( string $buffer ): string {
    return str_replace(
        [ "\r\n", "\t" ],
        [ "\n",   ''   ],
        $buffer
    );
}

/**
 * Split the buffer into HTML and protected segments and minify each.
 */
function freshfolio_minify_process_segments( string $buffer ): string {
    $protected_tags = [ 'script', 'pre', 'textarea', 'style' ];
    $search         = [];
    $replace        = [];

    foreach ( $protected_tags as $tag ) {
        $search[]  = '<' . $tag;
        $replace[] = 'M1N1FY-ST4RT<' . $tag;
        $search[]  = '/' . $tag . '>';
        $replace[] = '/' . $tag . '>M1N1FY-3ND';
    }

    $buffer = str_ireplace( $search, $replace, $buffer );
    $parts  = explode( 'M1N1FY-3ND', $buffer );
    $output = '';

    foreach ( $parts as $part ) {
        $marker = strpos( $part, 'M1N1FY-ST4RT' );

        if ( $marker !== false ) {
            $html_chunk      = substr( $part, 0, $marker );
            $protected_chunk = substr( $part, $marker + 12 );
            $protected_chunk = freshfolio_minify_protected_chunk( $protected_chunk );
        } else {
            $html_chunk      = $part;
            $protected_chunk = '';
        }

        $output .= freshfolio_minify_html_chunk( $html_chunk ) . $protected_chunk;
    }

    return str_replace(
        [ "\n<script", "\n<style", "*/\n", 'M1N1FY-ST4RT' ],
        [ '<script',   '<style',   '*/',   ''              ],
        $output
    );
}

/**
 * Route a protected chunk to the right minifier based on its opening tag.
 */
function freshfolio_minify_protected_chunk( string $chunk ): string {
    if ( str_starts_with( $chunk, '<script' ) ) {
        return freshfolio_minify_script( $chunk );
    }

    if ( str_starts_with( $chunk, '<style' ) ) {
        return freshfolio_minify_style( $chunk );
    }

    return $chunk;
}

/**
 * Minify an inline `<script>` block.
 */
function freshfolio_minify_script( string $script ): string {
    $script = freshfolio_minify_strip_block_comments( $script );
    $lines  = explode( "\n", $script );
    $output = '';

    foreach ( $lines as $line ) {
        if ( $line === '' ) {
            continue;
        }
        $output .= trim( $line ) . "\n";
    }

    return rtrim( $output, "\n" );
}

/**
 * Minify an inline `<style>` block.
 */
function freshfolio_minify_style( string $style ): string {
    $style = preg_replace(
        [ '/\>[^\S ]+/s', '/[^\S ]+\</s', '/(\s)+/s' ],
        [ '>',            '<',             '\\1'       ],
        $style,
        100000
    );

    $style = freshfolio_minify_strip_block_comments( $style );

    return str_replace(
        [ "\n", ' {', '{ ', ' }', '} ', '( ', ' )', ' :', ': ', ' ;', '; ', ' ,', ', ', ';}' ],
        [ '',   '{',  '{',  '}',  '}',  '(',  ')',  ':',  ':',  ';',  ';',  ',',  ',',  '}'  ],
        $style
    );
}

/**
 * Minify a plain HTML chunk (outside any protected tag).
 */
function freshfolio_minify_html_chunk( string $html ): string {
    $html = preg_replace(
        [
            '/\>[^\S ]+/s',
            '/[^\S ]+\</s',
            '/(\s)+/s',
            '/"\n>/s',
            '/"\n/s',
        ],
        [ '>', '<', '\\1', '">', '" ' ],
        $html,
        100000
    );

    return preg_replace( '/(?=<!--)([\s\S]*?)-->/s', '', $html, 100000 );
}

/**
 * Strip C-style block comments from a string.
 */
function freshfolio_minify_strip_block_comments( string $input ): string {
    return preg_replace( '!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $input, 100000 );
}
