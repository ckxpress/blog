<?php
/**
 * Disable Self Pingbacks
 *
 * Active on ckxpress.com since 2026-12-12 as a WPCode Lite snippet
 * (Code Snippets → Library → "Disable Self Pingbacks", type PHP, run everywhere).
 *
 * The live copy is WPCode's own library snippet. This file is an equivalent
 * version kept for reference: it stops WordPress from sending pingbacks to
 * its own posts, so internal links don't create pingback comments.
 *
 * To restore: in wp-admin go to Code Snippets → Library, search
 * "Disable Self Pingbacks", click "Use snippet", then turn it Active.
 * If the library is unavailable, add a new PHP snippet with the code below.
 */

add_action( 'pre_ping', function ( &$links ) {
	$home = get_option( 'home' );
	foreach ( $links as $key => $link ) {
		if ( 0 === strpos( $link, $home ) ) {
			unset( $links[ $key ] );
		}
	}
} );
