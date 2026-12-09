<?php
/**
 * Template helpers.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** Whether the content layer (inc/content/) is loaded. */
function ds_has_core(): bool {
	return function_exists( 'ds_core_upcoming_events' );
}

/**
 * The seal, drawn as a CSS mask in the current text colour.
 * Decorative by default; pass a label when it is the only content of a link.
 */
function ds_seal( string $class = '', string $label = '' ): void {
	printf(
		'<span class="seal %1$s" %2$s></span>',
		esc_attr( $class ),
		$label ? 'role="img" aria-label="' . esc_attr( $label ) . '"' : 'aria-hidden="true"'
	);
}

/** Day and short month of an entry, in the current locale. */
function ds_event_date_parts( int $post_id ): array {
	$start = (string) get_post_meta( $post_id, 'ds_start', true );
	if ( ! $start ) {
		return array(
			'day'      => '',
			'month'    => '',
			'datetime' => '',
		);
	}
	$ts = strtotime( $start . ' 12:00:00' );
	return array(
		'day'      => wp_date( 'j', $ts ),
		'month'    => wp_date( 'M', $ts ),
		'datetime' => $start,
	);
}

/** "12 – 30 Jun" style range for cards. */
function ds_event_date_range( int $post_id ): string {
	$start = (string) get_post_meta( $post_id, 'ds_start', true );
	$end   = (string) get_post_meta( $post_id, 'ds_end', true );
	if ( ! $start ) {
		return '';
	}
	$s = strtotime( $start . ' 12:00:00' );
	if ( ! $end || $end === $start ) {
		return wp_date( 'j M Y', $s );
	}
	$e = strtotime( $end . ' 12:00:00' );
	if ( wp_date( 'Y-m', $s ) === wp_date( 'Y-m', $e ) ) {
		return wp_date( 'j', $s ) . ' – ' . wp_date( 'j M Y', $e );
	}
	return wp_date( 'j M', $s ) . ' – ' . wp_date( 'j M Y', $e );
}

/** Venue · time line. */
function ds_event_where( int $post_id ): string {
	$parts = array_filter(
		array(
			(string) get_post_meta( $post_id, 'ds_venue', true ),
			(string) get_post_meta( $post_id, 'ds_time', true ),
		)
	);
	return implode( ' · ', $parts );
}

/** Kind of an entry, or null. */
function ds_event_kind( int $post_id ): ?array {
	return ds_has_core() ? ds_core_event_kind( $post_id ) : null;
}

/**
 * The main action of an entry: label and URL, or null when there is none
 * or the entry is cancelled.
 *
 * @return array{label:string,url:string}|null
 */
function ds_event_action( int $post_id ): ?array {
	$action = (string) get_post_meta( $post_id, 'ds_action', true );
	$status = (string) get_post_meta( $post_id, 'ds_status', true );
	if ( 'none' === $action || in_array( $status, array( 'cancelled', 'soldout' ), true ) ) {
		return null;
	}
	$labels = array(
		'book'     => __( 'Book', 'dora-stratou' ),
		'register' => __( 'Register', 'dora-stratou' ),
		'info'     => __( 'More info', 'dora-stratou' ),
	);
	$action = $action ? $action : 'info';
	// Book / Register only with somewhere to go: an action link, or online booking switched on.
	$has_url = '' !== (string) get_post_meta( $post_id, 'ds_action_url', true );
	$booking = function_exists( 'ds_core_booking_enabled' ) && ds_core_booking_enabled();
	if ( 'info' !== $action && ! $has_url && ! $booking ) {
		$action = 'info';
	}
	$url = 'info' === $action ? get_permalink( $post_id ) : ( function_exists( 'ds_core_booking_url' ) ? ds_core_booking_url( $post_id ) : get_permalink( $post_id ) );
	return array(
		'label' => $labels[ $action ] ?? $labels['book'],
		'url'   => (string) $url,
	);
}

/** Status badge text, or '' when scheduled. */
function ds_event_status( int $post_id ): string {
	$status = (string) get_post_meta( $post_id, 'ds_status', true );
	$labels = array(
		'changed'   => __( 'Changed', 'dora-stratou' ),
		'cancelled' => __( 'Cancelled', 'dora-stratou' ),
		'soldout'   => __( 'Full', 'dora-stratou' ),
	);
	if ( ! isset( $labels[ $status ] ) ) {
		return '';
	}
	$note = (string) get_post_meta( $post_id, 'ds_status_note', true );
	return $labels[ $status ] . ( $note ? ': ' . $note : '' );
}

/** The programme filter tabs: key => label. */
function ds_kind_tabs(): array {
	return array(
		'all'      => __( 'All', 'dora-stratou' ),
		'show'     => __( 'Performances', 'dora-stratou' ),
		'workshop' => __( 'Workshops', 'dora-stratou' ),
		'seminar'  => __( 'Seminars', 'dora-stratou' ),
		'lecture'  => __( 'Lectures', 'dora-stratou' ),
	);
}

/** Archive URL of the programme, or '#'. */
function ds_programme_url(): string {
	$url = get_post_type_archive_link( 'ds_event' );
	return $url ? $url : '#';
}

/** Archive URL of news (the posts page), or home. */
function ds_news_url(): string {
	$id = (int) get_option( 'page_for_posts' );
	if ( $id && function_exists( 'pll_get_post' ) ) {
		$id = (int) pll_get_post( $id ) ?: $id;
	}
	return $id ? (string) get_permalink( $id ) : ds_home_url();
}

/**
 * Hero data for the current season.
 *
 * @return array{kicker:string,title:string,meta:string,link:string,link_url:string,caption:string,image_id:int}
 */
function ds_hero(): array {
	$s = ds_season();
	$p = 'ds_hero_' . $s . '_';
	return array(
		'kicker'   => ds_mod( $p . 'kicker' ),
		'title'    => ds_mod( $p . 'title' ),
		'meta'     => ds_mod( $p . 'meta' ),
		'link'     => ds_mod( $p . 'link' ),
		'link_url' => ds_mod( $p . 'link_url' ),
		'caption'  => ds_mod( 'ds_hero_caption' ),
		'image_id' => (int) get_theme_mod( $p . 'image', 0 ),
	);
}

/** Hero <img>: the chosen photo or the bundled archive photo. */
function ds_hero_image( int $image_id ): void {
	$sizes = '(orientation: portrait) 200vh, 100vw';
	if ( $image_id ) {
		echo wp_get_attachment_image(
			$image_id,
			'ds-hero',
			false,
			array(
				'class'         => 'hero__img',
				'alt'           => '',
				'sizes'         => $sizes,
				'fetchpriority' => 'high',
				'loading'       => 'eager',
			)
		);
		return;
	}
	$base = DS_THEME_URI . '/assets/img/';
	printf(
		'<img class="hero__img" src="%1$s" srcset="%2$s" sizes="%3$s" width="2400" height="1481" alt="" fetchpriority="high" decoding="async">',
		esc_url( $base . 'hero-1600.jpg' ),
		esc_attr( $base . 'hero-900.jpg 900w, ' . $base . 'hero-1600.jpg 1600w, ' . $base . 'hero-2400.jpg 2400w' ),
		esc_attr( $sizes )
	);
}

/** Newsletter form action. Placeholder until a provider is chosen. */
function ds_newsletter_action(): string {
	return (string) apply_filters( 'ds_newsletter_action', '' );
}

/** Plain address text with line breaks. */
function ds_lines( string $text ): string {
	return nl2br( esc_html( $text ) );
}

/**
 * Menu used until the theatre builds one in Appearance > Menus.
 * Mirrors the mock-up: Programme, School, Workshops, Visit, The theatre.
 */
function ds_menu_fallback( array $args ): void {
	$items = array();
	if ( ds_has_core() ) {
		$items[] = array( __( 'Programme', 'dora-stratou' ), ds_programme_url() );
	}
	$pages = get_pages(
		array(
			'parent'      => 0,
			'sort_column' => 'menu_order,post_title',
			'number'      => 6,
		)
	);
	foreach ( $pages as $page ) {
		if ( in_array( $page->ID, array( (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) ), true ) ) {
			continue;
		}
		$items[] = array( get_the_title( $page ), get_permalink( $page ) );
	}
	$items[] = array( __( 'News', 'dora-stratou' ), ds_news_url() );

	$class = $args['menu_class'] ?? '';
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as [ $label, $url ] ) {
		printf( '<li><a class="lbl" href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Hero buttons: dance lessons and dance performances, in season order
 * (lessons lead Oct–Apr, performances May–Sep). The first one leads.
 *
 * @return array<int,array{key:string,label:string,url:string,lead:bool}>
 */
function ds_season_ctas(): array {
	$kinds = array(
		'lessons' => 'class',
		'shows'   => 'show',
	);
	$order = 'summer' === ds_season() ? array( 'shows', 'lessons' ) : array( 'lessons', 'shows' );
	$out   = array();
	foreach ( $order as $i => $key ) {
		$url = ds_mod( 'ds_cta_' . $key . '_url' );
		if ( ! $url ) {
			$url = function_exists( 'ds_core_kind_link' ) ? ds_core_kind_link( $kinds[ $key ] ) : ds_programme_url();
		}
		$out[] = array(
			'key'   => $key,
			'label' => ds_mod( 'ds_cta_' . $key . '_title' ),
			'url'   => $url,
			'lead'  => 0 === $i,
		);
	}
	return $out;
}

/**
 * Where a home chapter card leads ('theatre', 'school' or 'inst').
 * 1. The page chosen in the Customizer (its translation with Polylang).
 * 2. The link typed in the Customizer.
 * 3. A published page titled like the card ("Το Θέατρο", "Η Σχολή", "Το Σωματείο"), in the current language.
 * 4. For editors only: the Customizer section, so the card shows it still needs a page.
 *
 * @param string $ch Chapter key.
 * @return array{url:string,page:int,setup:bool}
 */
function ds_chapter_target( string $ch ): array {
	$k    = 'ds_ch_' . $ch . '_';
	$page = (int) get_theme_mod( $k . 'page', 0 );
	if ( $page && function_exists( 'pll_get_post' ) ) {
		$page = (int) pll_get_post( $page ) ?: $page;
	}
	if ( $page && 'publish' === get_post_status( $page ) ) {
		return array( 'url' => (string) get_permalink( $page ), 'page' => $page, 'setup' => false );
	}
	$url = (string) get_theme_mod( $k . 'url', '' );
	if ( '' !== $url ) {
		return array( 'url' => $url, 'page' => 0, 'setup' => false );
	}
	$title = trim( ds_mod( $k . 'title' ) );
	if ( '' !== $title ) {
		$found = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'title'          => $title,
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		if ( $found ) {
			return array( 'url' => (string) get_permalink( $found[0] ), 'page' => (int) $found[0], 'setup' => false );
		}
	}
	if ( current_user_can( 'edit_theme_options' ) ) {
		return array( 'url' => admin_url( 'customize.php?autofocus[section]=ds_chapters' ), 'page' => 0, 'setup' => true );
	}
	return array( 'url' => '', 'page' => 0, 'setup' => false );
}
