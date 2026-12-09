<?php
/**
 * SEO: meta description, Open Graph / Twitter cards, robots, JSON-LD and the
 * core XML sitemap. Handled by the theme so the site needs no SEO plugin.
 *
 * If Yoast SEO, Rank Math, SEOPress or The SEO Framework is active, the theme
 * outputs nothing here, so tags are never doubled. The per-entry fields
 * (description, hide from search) stay, and can be read by a migration.
 *
 * Polylang already prints hreflang alternates and sets the html lang; the
 * theme adds only og:locale and og:locale:alternate.
 *
 * @package DoraStratou
 */

defined( 'ABSPATH' ) || exit;

/** Whether the theme should output SEO tags (false when an SEO plugin runs). */
function ds_seo_enabled(): bool {
	$plugin = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
	return (bool) apply_filters( 'ds_seo_enabled', ! $plugin );
}

/** Post types that get the "Search and sharing" box. */
function ds_seo_post_types(): array {
	return (array) apply_filters( 'ds_seo_post_types', array( 'page', 'post', 'ds_event', 'ds_story', 'ds_person', 'ds_publication' ) );
}

/* ------------------------------------------------------------------ */
/* Fields                                                              */
/* ------------------------------------------------------------------ */

add_action(
	'init',
	static function () {
		foreach ( ds_seo_post_types() as $type ) {
			register_post_meta(
				$type,
				'ds_seo_description',
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'default'           => '',
					'sanitize_callback' => static fn( $v ) => sanitize_textarea_field( (string) $v ),
					'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
				)
			);
			register_post_meta(
				$type,
				'ds_seo_noindex',
				array(
					'type'          => 'boolean',
					'single'        => true,
					'show_in_rest'  => true,
					'default'       => false,
					'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}
	},
	20
);

add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box( 'ds_seo', __( 'Search and sharing', 'dora-stratou' ), 'ds_seo_render_box', ds_seo_post_types(), 'side', 'low' );
	}
);

function ds_seo_render_box( WP_Post $post ): void {
	wp_nonce_field( 'ds_seo', 'ds_seo_nonce' );
	$desc = (string) get_post_meta( $post->ID, 'ds_seo_description', true );
	$no   = (bool) get_post_meta( $post->ID, 'ds_seo_noindex', true );
	printf( '<p style="margin-top:0"><label for="ds-seo-description" style="display:block;font-weight:600;margin-bottom:4px">%s</label>', esc_html__( 'Description', 'dora-stratou' ) );
	printf( '<textarea class="widefat" rows="4" maxlength="320" id="ds-seo-description" name="ds_seo_description">%s</textarea>', esc_textarea( $desc ) );
	printf( '<span class="description">%s</span></p>', esc_html__( 'Shown by search engines and when the page is shared. About 150 characters. Empty uses the excerpt.', 'dora-stratou' ) );
	printf(
		'<p><label><input type="checkbox" name="ds_seo_noindex" value="1" %s> %s</label></p>',
		checked( $no, true, false ),
		esc_html__( 'Hide from search engines', 'dora-stratou' )
	);
}

add_action(
	'save_post',
	static function ( int $post_id ) {
		if ( ! isset( $_POST['ds_seo_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ds_seo_nonce'] ), 'ds_seo' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$desc = isset( $_POST['ds_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ds_seo_description'] ) ) : '';
		update_post_meta( $post_id, 'ds_seo_description', $desc );
		update_post_meta( $post_id, 'ds_seo_noindex', ! empty( $_POST['ds_seo_noindex'] ) );
	}
);

/* ------------------------------------------------------------------ */
/* Values                                                              */
/* ------------------------------------------------------------------ */

/** Plain text shortened to about $len characters on a word boundary. */
function ds_seo_trim( string $text, int $len = 160 ): string {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( $text ) ) ) );
	if ( mb_strlen( $text ) <= $len ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $len );
	$sp  = mb_strrpos( $cut, ' ' );
	return rtrim( false !== $sp ? mb_substr( $cut, 0, $sp ) : $cut, " ,.;:–-" ) . '…';
}

/** Site-wide description: the tagline, else the hero title of the season. */
function ds_seo_site_description(): string {
	$tag = (string) get_bloginfo( 'description' );
	if ( '' !== $tag ) {
		return $tag;
	}
	return function_exists( 'ds_mod' ) ? wp_strip_all_tags( ds_mod( 'ds_name_full' ) ) : '';
}

/** Description for the current request. */
function ds_seo_description(): string {
	$desc = '';
	if ( is_singular() ) {
		$id   = (int) get_queried_object_id();
		$desc = (string) get_post_meta( $id, 'ds_seo_description', true );
		if ( '' === $desc ) {
			$post = get_post( $id );
			$desc = $post ? ( has_excerpt( $post ) ? $post->post_excerpt : $post->post_content ) : '';
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = (string) term_description();
	} elseif ( is_post_type_archive() ) {
		$obj  = get_queried_object();
		$desc = $obj && ! empty( $obj->description ) ? (string) $obj->description : '';
	}
	if ( '' === trim( wp_strip_all_tags( $desc ) ) ) {
		$desc = ds_seo_site_description();
	}
	return ds_seo_trim( $desc );
}

/** Share image: featured image, else the season's hero photo, else the seal. */
function ds_seo_image(): array {
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id( get_queried_object_id() ), 'large' );
		if ( $img ) {
			return array( $img[0], (int) $img[1], (int) $img[2] );
		}
	}
	$hero = DS_THEME_DIR . '/assets/img/hero-1600.jpg';
	if ( file_exists( $hero ) ) {
		$size = wp_getimagesize( $hero );
		return array( DS_THEME_URI . '/assets/img/hero-1600.jpg', (int) ( $size[0] ?? 1600 ), (int) ( $size[1] ?? 0 ) );
	}
	return array();
}

/** Locale in og form (el_GR, en_US) for a WordPress locale such as "el". */
function ds_seo_og_locale( string $locale ): string {
	$map = array(
		'el' => 'el_GR',
		'en' => 'en_US',
		'fr' => 'fr_FR',
		'zh' => 'zh_CN',
	);
	$locale = str_replace( '-', '_', $locale );
	if ( isset( $map[ $locale ] ) ) {
		return $map[ $locale ];
	}
	return preg_match( '/^[a-z]{2}_[A-Z]{2}$/', $locale ) ? $locale : 'el_GR';
}

/* ------------------------------------------------------------------ */
/* Output                                                              */
/* ------------------------------------------------------------------ */

add_filter(
	'wp_robots',
	static function ( array $robots ): array {
		if ( ds_seo_enabled() && is_singular() && get_post_meta( get_queried_object_id(), 'ds_seo_noindex', true ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

add_filter( 'document_title_separator', static fn() => '·' );

add_action(
	'wp_head',
	static function () {
		if ( ! ds_seo_enabled() || is_404() ) {
			return;
		}
		$title = wp_get_document_title();
		$desc  = ds_seo_description();
		$url   = is_singular() ? (string) wp_get_canonical_url() : '';
		if ( '' === $url ) {
			global $wp;
			$url = home_url( user_trailingslashit( (string) $wp->request ) );
		}
		$img    = ds_seo_image();
		$locale = ds_seo_og_locale( get_locale() );
		$type   = is_front_page() || ! is_singular() ? 'website' : ( 'post' === get_post_type() ? 'article' : 'website' );

		echo "\n<!-- Dora Stratou theme SEO -->\n";
		if ( '' !== $desc ) {
			printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
		}
		$og = array(
			'og:site_name' => get_bloginfo( 'name' ),
			'og:type'      => $type,
			'og:title'     => $title,
			'og:url'       => $url,
			'og:locale'    => $locale,
		);
		if ( '' !== $desc ) {
			$og['og:description'] = $desc;
		}
		foreach ( $og as $prop => $val ) {
			printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $prop ), esc_attr( (string) $val ) );
		}
		foreach ( function_exists( 'ds_languages' ) ? ds_languages() : array() as $lang ) {
			$alt = ds_seo_og_locale( $lang['locale'] );
			if ( ! $lang['current'] && $alt !== $locale ) {
				printf( "<meta property=\"og:locale:alternate\" content=\"%s\">\n", esc_attr( $alt ) );
			}
		}
		if ( $img ) {
			printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( $img[0] ) );
			if ( $img[1] && $img[2] ) {
				printf( "<meta property=\"og:image:width\" content=\"%d\">\n<meta property=\"og:image:height\" content=\"%d\">\n", $img[1], $img[2] );
			}
		}
		if ( 'article' === $type ) {
			printf( "<meta property=\"article:published_time\" content=\"%s\">\n", esc_attr( (string) get_the_date( 'c', get_queried_object_id() ) ) );
			printf( "<meta property=\"article:modified_time\" content=\"%s\">\n", esc_attr( (string) get_the_modified_date( 'c', get_queried_object_id() ) ) );
		}
		printf( "<meta name=\"twitter:card\" content=\"%s\">\n", $img ? 'summary_large_image' : 'summary' );

		$graph = ds_seo_schema();
		if ( $graph ) {
			printf(
				"<script type=\"application/ld+json\">%s</script>\n",
				wp_json_encode(
					array(
						'@context' => 'https://schema.org',
						'@graph'   => $graph,
					),
					JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
				)
			);
		}
		echo "<!-- / Dora Stratou theme SEO -->\n";
	},
	2
);

/* ------------------------------------------------------------------ */
/* Structured data                                                     */
/* ------------------------------------------------------------------ */

/** Postal address from a multi-line Customizer field. */
function ds_seo_address( string $mod ): array {
	if ( ! function_exists( 'ds_mod' ) ) {
		return array();
	}
	$lines = array_values( array_filter( array_map( 'trim', explode( "\n", wp_strip_all_tags( ds_mod( $mod ) ) ) ) ) );
	// Skip addresses that still hold placeholders such as [ΑΡ.] or [PHONE].
	if ( ! $lines || str_contains( $lines[0], '[' ) ) {
		return array();
	}
	$addr = array(
		'@type'          => 'PostalAddress',
		'streetAddress'  => $lines[0],
		'addressCountry' => 'GR',
	);
	if ( isset( $lines[1] ) && preg_match( '/(\d{3}\s?\d{2})\s+(.+)/u', $lines[1], $m ) ) {
		$addr['postalCode']      = $m[1];
		$addr['addressLocality'] = $m[2];
	}
	return $addr;
}

/** The organisation node, referenced by id from the other nodes. */
function ds_seo_org(): array {
	$org = array(
		'@type' => array( 'PerformingArtsTheater', 'Organization' ),
		'@id'   => home_url( '/#organization' ),
		'name'  => function_exists( 'ds_mod' ) ? wp_strip_all_tags( ds_mod( 'ds_name_full' ) ) : get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
		'logo'  => DS_THEME_URI . '/assets/img/seal.svg',
	);
	$addr = ds_seo_address( 'ds_venue_address' );
	if ( $addr ) {
		$org['address'] = $addr;
	}
	$lat = (float) get_theme_mod( 'ds_map_venue_lat', 0 );
	$lng = (float) get_theme_mod( 'ds_map_venue_lng', 0 );
	if ( $lat && $lng ) {
		$org['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => $lat,
			'longitude' => $lng,
		);
	}
	$org['foundingDate'] = '1953';
	return (array) apply_filters( 'ds_seo_org', $org );
}

/** JSON-LD graph for the current request. */
function ds_seo_schema(): array {
	$graph = array();
	if ( is_front_page() ) {
		$graph[] = ds_seo_org();
		$graph[] = array(
			'@type'      => 'WebSite',
			'@id'        => home_url( '/#website' ),
			'url'        => home_url( '/' ),
			'name'       => get_bloginfo( 'name' ),
			'inLanguage' => str_replace( '_', '-', get_locale() ),
			'publisher'  => array( '@id' => home_url( '/#organization' ) ),
		);
	} elseif ( is_singular( 'ds_event' ) ) {
		$graph[] = ds_seo_event( (int) get_queried_object_id() );
	} elseif ( is_singular( 'ds_person' ) ) {
		$id      = (int) get_queried_object_id();
		$person  = array(
			'@type'    => 'Person',
			'name'     => get_the_title( $id ),
			'url'      => get_permalink( $id ),
			'worksFor' => array( '@id' => home_url( '/#organization' ) ),
		);
		$role = (string) get_post_meta( $id, 'ds_role', true );
		if ( '' !== $role ) {
			$person['jobTitle'] = $role;
		}
		if ( has_post_thumbnail( $id ) ) {
			$person['image'] = (string) get_the_post_thumbnail_url( $id, 'large' );
		}
		$graph[] = $person;
	} elseif ( is_singular( 'ds_publication' ) ) {
		$id    = (int) get_queried_object_id();
		$terms = get_the_terms( $id, 'ds_pubtype' );
		$slug  = is_array( $terms ) && $terms ? $terms[0]->slug : 'book';
		$types = array( 'book' => 'Book', 'cd' => 'MusicAlbum', 'dvd' => 'Movie', 'journal' => 'Periodical' );
		$pub   = array(
			'@type'     => $types[ $slug ] ?? 'CreativeWork',
			'name'      => get_the_title( $id ),
			'url'       => get_permalink( $id ),
			'publisher' => array( '@id' => home_url( '/#organization' ) ),
		);
		$author = (string) get_post_meta( $id, 'ds_pub_author', true );
		$year   = (string) get_post_meta( $id, 'ds_pub_year', true );
		if ( '' !== $author && 'MusicAlbum' !== $pub['@type'] ) {
			$pub['author'] = array( '@type' => 'Person', 'name' => $author );
		}
		if ( preg_match( '/\b(1[89]|20)\d\d\b/', $year, $m ) ) {
			$pub['datePublished'] = $m[0];
		}
		if ( has_post_thumbnail( $id ) ) {
			$pub['image'] = (string) get_the_post_thumbnail_url( $id, 'large' );
		}
		$graph[] = $pub;
	} elseif ( is_singular( 'post' ) ) {
		$id      = (int) get_queried_object_id();
		$graph[] = array(
			'@type'         => 'NewsArticle',
			'headline'      => get_the_title( $id ),
			'datePublished' => (string) get_the_date( 'c', $id ),
			'dateModified'  => (string) get_the_modified_date( 'c', $id ),
			'url'           => get_permalink( $id ),
			'inLanguage'    => str_replace( '_', '-', get_locale() ),
			'publisher'     => array( '@id' => home_url( '/#organization' ) ),
		);
	}
	return array_values( array_filter( (array) apply_filters( 'ds_seo_schema', $graph ) ) );
}

/** Event node for a programme entry. */
function ds_seo_event( int $id ): array {
	$start = (string) get_post_meta( $id, 'ds_start', true );
	if ( '' === $start ) {
		return array();
	}
	$time = (string) get_post_meta( $id, 'ds_time', true );
	if ( preg_match( '/\b(\d{1,2}):(\d{2})\b/', $time, $m ) ) {
		$start .= sprintf( 'T%02d:%s', (int) $m[1], $m[2] );
	}
	$status = (string) get_post_meta( $id, 'ds_status', true );
	$map    = array(
		'cancelled' => 'https://schema.org/EventCancelled',
		'changed'   => 'https://schema.org/EventRescheduled',
	);
	$venue  = (string) get_post_meta( $id, 'ds_venue', true );
	$place  = array(
		'@type' => 'Place',
		'name'  => '' !== $venue ? $venue : wp_strip_all_tags( function_exists( 'ds_mod' ) ? ds_mod( 'ds_venue_title' ) : '' ),
	);
	$addr = ds_seo_address( 'ds_venue_address' );
	if ( $addr ) {
		$place['address'] = $addr;
	}
	$event = array(
		'@type'               => 'Event',
		'name'                => get_the_title( $id ),
		'url'                 => get_permalink( $id ),
		'startDate'           => $start,
		'eventStatus'         => $map[ $status ] ?? 'https://schema.org/EventScheduled',
		'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
		'location'            => $place,
		'organizer'           => array( '@id' => home_url( '/#organization' ) ),
		'inLanguage'          => str_replace( '_', '-', get_locale() ),
	);
	$end = (string) get_post_meta( $id, 'ds_end', true );
	if ( '' !== $end ) {
		$event['endDate'] = $end;
	}
	$desc = ds_seo_description();
	if ( '' !== $desc ) {
		$event['description'] = $desc;
	}
	if ( has_post_thumbnail( $id ) ) {
		$event['image'] = (string) get_the_post_thumbnail_url( $id, 'large' );
	}
	return $event;
}

/* ------------------------------------------------------------------ */
/* Sitemap (core wp-sitemap.xml)                                       */
/* ------------------------------------------------------------------ */

/* Leave out entries marked "Hide from search engines". */
add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( array $args ): array {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			'relation' => 'OR',
			array(
				'key'     => 'ds_seo_noindex',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'   => 'ds_seo_noindex',
				'value' => '',
			),
			array(
				'key'   => 'ds_seo_noindex',
				'value' => '0',
			),
		);
		return $args;
	}
);

/* No user archives in the sitemap. */
add_filter(
	'wp_sitemaps_add_provider',
	static fn( $provider, string $name ) => 'users' === $name ? false : $provider,
	10,
	2
);
