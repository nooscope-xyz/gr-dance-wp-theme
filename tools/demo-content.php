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

$old = get_posts( array( 'post_type' => array( 'ds_event', 'ds_story', 'ds_person', 'post', 'page' ), 'meta_key' => '_ds_demo', 'numberposts' => -1, 'post_status' => 'any' ) );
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

$pages = array( 'Εργαστήρια', 'Επίσκεψη', 'Γραφεία ταξιδιών' );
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

// The three chapters: Theatre, School, Association, each with its own map pin.
$theatre = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Το Θέατρο', 'menu_order' => -3, 'post_content' => '<p>Παραστάσεις στο κηποθέατρο του Φιλοπάππου.</p>', 'meta_input' => array( '_ds_demo' => 1, 'ds_map_place' => 'theatre' ) ) );
$school  = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Η Σχολή', 'menu_order' => -2, 'post_content' => '<p>Μαθήματα ελληνικών χορών για ενήλικες και παιδιά.</p>', 'meta_input' => array( '_ds_demo' => 1, 'ds_map_place' => 'school' ) ) );
$inst    = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Το Σωματείο', 'menu_order' => -1, 'post_excerpt' => 'Όσοι κράτησαν ζωντανό τον ελληνικό χορό από το 1953: η ιδρύτρια, ο πρόεδρος, η διοίκηση και οι στενοί συνεργάτες.', 'post_content' => '', 'page_template' => 'page-templates/people.php', 'meta_input' => array( '_ds_demo' => 1, 'ds_map_place' => 'association' ) ) );
set_theme_mod( 'ds_ch_theatre_page', $theatre );
set_theme_mod( 'ds_ch_school_page', $school );
set_theme_mod( 'ds_ch_inst_page', $inst );

// People: groups in Greek, two featured people, the two grids (names from grdance.org).
if ( function_exists( 'ds_people_seed_groups' ) ) {
	ds_people_seed_groups();
}
foreach ( array(
	'board'      => array( 'Διοίκηση', 'Τα στελέχη που διοικούν το Σωματείο.' ),
	'associates' => array( 'Στενοί συνεργάτες', 'Δάσκαλοι, ερευνητές και συντονιστές των δράσεων του Σωματείου.' ),
) as $slug => [ $name, $desc ] ) {
	$t = get_term_by( 'slug', $slug, 'ds_group' );
	if ( $t ) {
		wp_update_term( $t->term_id, 'ds_group', array( 'name' => $name, 'description' => $desc ) );
	}
}
$person = static function ( string $name, int $order, string $group, array $meta = array(), string $lead = '', string $bio = '' ) {
	$id = wp_insert_post(
		array(
			'post_type'    => 'ds_person',
			'post_status'  => 'publish',
			'post_title'   => $name,
			'post_excerpt' => $lead,
			'post_content' => $bio,
			'menu_order'   => $order,
			'meta_input'   => array_merge( array( '_ds_demo' => 1 ), $meta ),
		)
	);
	if ( $group ) {
		wp_set_object_terms( $id, $group, 'ds_group' );
	}
};
$person(
	'Δώρα Στράτου',
	1,
	'',
	array(
		'ds_featured'      => true,
		'ds_kicker'        => 'Η ιδρύτρια · 1903 – 1988',
		'ds_facts'         => "1953 = Ίδρυση του συγκροτήματος\n1963 = Το θέατρο στον Φιλοπάππου\n21 = Χώρες περιοδειών\n1983 = Αποσύρεται από τη διεύθυνση",
		'ds_photo_caption' => '[Φωτογραφία αρχείου · έτος]',
		'ds_more_url'      => '#',
	),
	'Ίδρυσε το 1953 τους «Ελληνικούς Χορούς – Δώρα Στράτου» και τους οδήγησε για τριάντα χρόνια, από τα χωριά της Ελλάδας στις σκηνές 21 χωρών.',
	'<p>Γεννήθηκε στην Αθήνα. Άφησε τρία βιβλία, πενήντα δίσκους και ένα θέατρο στον Λόφο Φιλοπάππου που χορεύει ακόμη κάθε καλοκαίρι.</p>'
);
$person(
	'Άλκης Ράφτης',
	2,
	'board',
	array(
		'ds_featured'      => true,
		'ds_role'          => 'Πρόεδρος',
		'ds_kicker'        => 'Ο πρόεδρος · από το 1987',
		'ds_facts'         => "1987 = Πρόεδρος του Θεάτρου\n20+ = Βιβλία\n100+ = Άρθρα\n6 = Γλώσσες",
		'ds_photo_caption' => '[Φωτογραφία · έτος]',
	),
	'Πρόεδρος του Θεάτρου «Δώρα Στράτου» από το 1987, ερευνητής και δάσκαλος του χορού.',
	'<p>Δίδαξε στα πανεπιστήμια της Πάτρας και του Παρισιού και προεδρεύει του Διεθνούς Συμβουλίου Χορού (CID). Έχει γράψει πάνω από 20 βιβλία και 100 άρθρα.</p>'
);
foreach ( array( 'Αγγελική Χριστοφιλοπούλου', 'Στέργιος Θεοχαρίδης', 'Αδαμαντία Αγγελή', 'Μαρίνα Χριστοφάκη', 'Σταμάτης Θεοχαρίδης', 'Εύα Ροδίτου', 'Μίνως Κοροβέσης', 'Αθανάσιος Καλαντζής' ) as $i => $name ) {
	$person( $name, 10 + $i, 'board' );
}
foreach ( array( array( 'Μαρία Κρητσιώτη', 'Διαλέξεις' ), array( 'Δήμητρα Παπουτσοπούλου', 'Κέντημα' ), array( 'Άννα Λάζου', 'Αρχαία όρχηση' ), array( 'Λαμπρινή Ράικου', '' ), array( 'Αναστασία Αναστασοπούλου', '' ), array( 'Κατερίνα Σταύρου', '' ) ) as $i => [ $name, $role ] ) {
	$person( $name, 30 + $i, 'associates', $role ? array( 'ds_role' => $role ) : array() );
}

flush_rewrite_rules();
echo "Demo content created.\n";
