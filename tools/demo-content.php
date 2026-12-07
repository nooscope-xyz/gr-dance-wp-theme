<?php
/**
 * Demo content matching the v4 mock-up placeholders, for local review.
 * Run: wp eval-file tools/demo-content.php
 * Safe to re-run: removes earlier demo items (meta _ds_demo) first.
 * Never run on the production site.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

$old = get_posts( array( 'post_type' => array( 'ds_event', 'ds_story', 'post', 'page' ), 'meta_key' => '_ds_demo', 'numberposts' => -1, 'post_status' => 'any' ) );
foreach ( $old as $p ) {
	wp_delete_post( $p->ID, true );
}

if ( function_exists( 'ds_core_seed_kinds' ) ) {
	ds_core_seed_kinds();
}
// Greek names for the kinds (default language).
foreach ( array( 'show' => 'Παράσταση', 'class' => 'Μάθημα', 'workshop' => 'Εργαστήριο' ) as $slug => $name ) {
	$t = get_term_by( 'slug', $slug, 'ds_kind' );
	if ( $t ) {
		wp_update_term( $t->term_id, 'ds_kind', array( 'name' => $name ) );
	}
}

$d = static fn( int $days ) => wp_date( 'Y-m-d', time() + $days * DAY_IN_SECONDS );

$events = array(
	array( 'Πελοπόννησος και νησιά', 'show', 5, 0, '21:30', 'Υπαίθριο θέατρο Φιλοπάππου', 'book', true ),
	array( 'Μακεδονία και Θράκη', 'show', 9, 0, '21:30', 'Υπαίθριο θέατρο Φιλοπάππου', 'book', false ),
	array( 'Ήπειρος και Κρήτη', 'show', 16, 30, '21:30', 'Υπαίθριο θέατρο Φιλοπάππου', 'book', true ),
	array( 'Παραδοσιακοί χοροί, αρχάριοι', 'class', 3, 120, 'Τρίτη και Πέμπτη 18:00', 'Σχολή, Σχολείου 8, Πλάκα', 'register', false ),
	array( 'Χορός και τραγούδι, 6 – 12 ετών', 'class', 7, 120, 'Σάββατο 11:00', 'Σχολή, Σχολείου 8, Πλάκα', 'register', true ),
	array( 'Κέντημα με τις τεχνικές των φορεσιών', 'workshop', 12, 2, '17:00 – 20:00', 'Εργαστήριο της Σχολής', 'register', true ),
	array( 'Πλέξιμο: οι κάλτσες της φορεσιάς', 'workshop', 20, 0, '17:00', 'Εργαστήριο της Σχολής', 'register', false ),
);
foreach ( $events as $i => [ $title, $kind, $in, $len, $time, $venue, $action, $feat ] ) {
	$id = wp_insert_post(
		array(
			'post_type'    => 'ds_event',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => '<p>Κείμενο από το θέατρο. Σύντομη περιγραφή της παράστασης, του τμήματος ή του εργαστηρίου.</p>',
			'meta_input'   => array(
				'_ds_demo'    => 1,
				'ds_start'    => $d( $in ),
				'ds_end'      => $len ? $d( $in + $len ) : '',
				'ds_time'     => $time,
				'ds_venue'    => $venue,
				'ds_action'   => $action,
				'ds_status'   => 1 === $i ? 'changed' : 'scheduled',
				'ds_status_note' => 1 === $i ? 'Νέα ώρα 22:00' : '',
				'ds_featured' => $feat,
			),
		)
	);
	wp_set_object_terms( $id, $kind, 'ds_kind' );
}

foreach ( array(
	array( 'Πίσω από τη σκηνή: η ετοιμασία μιας φορεσιάς', 'Βίντεο · 6′', true ),
	array( 'Πώς καταγράφηκαν οι χοροί της Ηπείρου', 'Άρθρο', false ),
	array( 'Τραγούδια από τις πρώτες ηχογραφήσεις', 'Ήχος · 5′', false ),
	array( 'Οι φορεσιές της συλλογής, μία προς μία', 'Φωτογραφίες', false ),
) as [ $title, $label, $feat ] ) {
	wp_insert_post( array( 'post_type' => 'ds_story', 'post_status' => 'publish', 'post_title' => $title, 'post_content' => '<p>Κείμενο ιστορίας.</p>', 'meta_input' => array( '_ds_demo' => 1, 'ds_label' => $label, 'ds_featured' => $feat ) ) );
}

$news = array( 'Αλλαγή ωραρίου τμήματος αρχαρίων', 'Νέος κύκλος εργαστηρίου κεντήματος', 'Ψηφιοποίηση νέας συλλογής του αρχείου' );
foreach ( $news as $i => $title ) {
	$id = wp_insert_post( array( 'post_type' => 'post', 'post_status' => 'publish', 'post_title' => $title, 'post_content' => '<p>Κείμενο ανακοίνωσης.</p>', 'post_date' => wp_date( 'Y-m-d H:i:s', time() - ( $i + 1 ) * 3 * DAY_IN_SECONDS ), 'meta_input' => array( '_ds_demo' => 1 ) ) );
	if ( 0 === $i ) {
		stick_post( $id );
	}
}

$pages = array( 'Σχολή', 'Εργαστήρια', 'Επίσκεψη', 'Το θέατρο', 'Γραφεία ταξιδιών' );
$ids   = array();
foreach ( $pages as $i => $title ) {
	$ids[ $title ] = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'menu_order' => $i, 'post_content' => '<p>Κείμενο σελίδας.</p>', 'meta_input' => array( '_ds_demo' => 1 ) ) );
}
$home = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Αρχική', 'meta_input' => array( '_ds_demo' => 1 ) ) );
$blog = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Νέα', 'post_name' => 'nea', 'meta_input' => array( '_ds_demo' => 1 ) ) );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $blog );
set_theme_mod( 'ds_groups_url', get_permalink( $ids['Γραφεία ταξιδιών'] ) );

// The two chapters.
$theatre = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Το Θέατρο', 'post_content' => '<p>Παραστάσεις και σχολή.</p>', 'meta_input' => array( '_ds_demo' => 1 ) ) );
$inst    = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Το Σωματείο', 'post_content' => '<p>Διοίκηση, ιστορία, έγγραφα.</p>', 'meta_input' => array( '_ds_demo' => 1 ) ) );
set_theme_mod( 'ds_ch_theatre_page', $theatre );
set_theme_mod( 'ds_ch_inst_page', $inst );

flush_rewrite_rules();
echo "Demo content created.\n";
