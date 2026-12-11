<?php
/**
 * Standing head-output requirements for every project on this theme: font
 * preloads, GA/GTM (logged-out visitors only, so the team's own traffic
 * doesn't skew analytics), and search-engine verification meta tags.
 *
 * @package cb-inspired2024
 */

defined( 'ABSPATH' ) || exit;

/**
 * Preload every font file in /fonts. Add files there and they're picked up
 * automatically on the next request — no registration step, same pattern as
 * the block CSS glob.
 *
 * @return void
 */
function cb_inspired2024_preload_fonts() {
	$fonts_dir = get_stylesheet_directory() . '/fonts';
	$fonts_url = get_stylesheet_directory_uri() . '/fonts';

	foreach ( glob( $fonts_dir . '/*.woff2' ) as $font_path ) {
		printf(
			'<link rel="preload" href="%s/%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( $fonts_url ),
			esc_attr( basename( $font_path ) )
		);
	}
}
add_action( 'wp_head', 'cb_inspired2024_preload_fonts', 1 );

/**
 * Page data pushed to the GTM dataLayer before the container loads. Replaces
 * the GTM4WP plugin's `dataLayer_content`, with the same key names so any GTM
 * variables or triggers built on them keep working: pagePostType,
 * pagePostType2, pagePostAuthor, pageCategory, pageAttributes (tags).
 *
 * The author is always the business name, never the WordPress user.
 *
 * @return array<string, mixed>
 */
function cb_inspired2024_datalayer_content() {
	$data = array();

	if ( is_front_page() ) {
		$data['pagePostType'] = 'frontpage';
	} elseif ( is_home() ) {
		$data['pagePostType'] = 'bloghome';
	} elseif ( is_category() ) {
		$data['pagePostType']  = 'category';
		$data['pagePostType2'] = 'category-category';
	} elseif ( is_tag() ) {
		$data['pagePostType']  = 'tag';
		$data['pagePostType2'] = 'tag-tag';
	} elseif ( is_tax() ) {
		$tax                   = get_queried_object();
		$data['pagePostType']  = $tax ? $tax->taxonomy : 'tax';
		$data['pagePostType2'] = 'tax-' . ( $tax ? $tax->taxonomy : 'tax' );
	} elseif ( is_search() ) {
		$data['pagePostType'] = 'search';
	} elseif ( is_404() ) {
		$data['pagePostType'] = 'error404';
	} elseif ( is_post_type_archive() ) {
		$data['pagePostType']  = get_post_type();
		$data['pagePostType2'] = 'archive-' . get_post_type();
	}

	if ( is_singular() ) {
		$type                  = get_post_type();
		$data['pagePostType']  = $type;
		$data['pagePostType2'] = 'single-' . $type;
		if ( is_front_page() ) {
			$data['pagePostType'] = 'frontpage';
		}
		$data['pagePostAuthor'] = 'Inspired Earth Design Ltd';

		if ( 'post' === $type ) {
			$cats = wp_list_pluck( (array) get_the_category(), 'name' );
			$tags = wp_list_pluck( (array) get_the_tags(), 'name' );
			if ( $cats ) {
				$data['pageCategory'] = array_values( $cats );
			}
			if ( $tags ) {
				$data['pageAttributes'] = array_values( $tags );
			}
		}
	}

	return apply_filters( 'cb_inspired2024_datalayer_content', $data );
}

/**
 * GA/GTM tags and search-engine verification meta — all read from the
 * Site-Wide Settings options page. GA/GTM only fire for logged-out
 * visitors.
 *
 * @return void
 */
function cb_inspired2024_head_tags() {
	if ( ! is_user_logged_in() ) {
		$ga_property = cb_inspired2024_get_setting( 'ga_property' );
		if ( $ga_property ) {
			?>
			<!-- Google Analytics -->
			<script async src="https://www.googletagmanager.com/gtag/js?id=<?= esc_attr( $ga_property ); // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- third-party vendor snippet with a dynamic id, not a local file to enqueue; matches Google's own integration instructions ?>"></script>
			<script>
				window.dataLayer = window.dataLayer || [];
				function gtag(){ dataLayer.push(arguments); }
				gtag('js', new Date());
				gtag('config', '<?= esc_js( $ga_property ); ?>');
			</script>
			<?php
		}

		$gtm_property = cb_inspired2024_get_setting( 'gtm_property' );
		if ( $gtm_property ) {
			$datalayer = cb_inspired2024_datalayer_content();
			?>
			<!-- Google Tag Manager -->
			<script>
				window.dataLayer = window.dataLayer || [];
				<?php if ( $datalayer ) : ?>
				window.dataLayer.push(<?= wp_json_encode( $datalayer ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON-encoded, inside a script. ?>);
				<?php endif; ?>
				(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= esc_js( $gtm_property ); ?>');
			</script>
			<!-- End Google Tag Manager -->
			<?php
		}
	}

	$google_verification = cb_inspired2024_get_setting( 'google_site_verification' );
	if ( $google_verification ) {
		printf( '<meta name="google-site-verification" content="%s" />' . "\n", esc_attr( $google_verification ) );
	}

	$bing_verification = cb_inspired2024_get_setting( 'bing_site_verification' );
	if ( $bing_verification ) {
		printf( '<meta name="msvalidate.01" content="%s" />' . "\n", esc_attr( $bing_verification ) );
	}
}
add_action( 'wp_head', 'cb_inspired2024_head_tags', 1 );

/**
 * GTM noscript fallback — placed right after <body> opens via wp_body_open,
 * which is exactly where Google's own documentation says it belongs (not
 * buried in the footer).
 *
 * @return void
 */
function cb_inspired2024_gtm_noscript() {
	if ( is_user_logged_in() ) {
		return;
	}

	$gtm_property = cb_inspired2024_get_setting( 'gtm_property' );
	if ( ! $gtm_property ) {
		return;
	}
	?>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= esc_attr( $gtm_property ); ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	<?php
}
add_action( 'wp_body_open', 'cb_inspired2024_gtm_noscript' );

/**
 * Print one of the three raw script slots from the Site-Wide Settings
 * "Scripts" tab.
 *
 * Deliberately unescaped: the whole point of these fields is to paste a
 * vendor's snippet verbatim — <script> tags, inline JS, <noscript> pixels —
 * and have it reach the page unchanged. Escaping or running it through
 * wp_kses() would defeat the feature entirely. The settings page is the trust
 * boundary here, not this function.
 *
 * @param string $key Setting key: custom_head, custom_body_open, custom_body_close.
 * @return void
 */
function cb_inspired2024_print_custom_scripts( $key ) {
	// Default-on, matching GA/GTM — see the checkbox renderer for why '0' and
	// not '' is the unticked value.
	if ( cb_inspired2024_get_setting( 'custom_scripts_logged_out_only', '1' ) && is_user_logged_in() ) {
		return;
	}

	$markup = cb_inspired2024_get_setting( $key );
	if ( ! $markup ) {
		return;
	}

	printf( "\n<!-- %s -->\n%s\n", esc_html( $key ), $markup ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pasted third-party snippets, printed verbatim by design; see docblock.
}

/**
 * Wire each script slot to its hook. The head and footer slots run late
 * (priority 99) so anything the theme manages itself — GA/GTM, verification
 * metas, font preloads — is already on the page first, and a pasted snippet
 * that depends on dataLayer existing finds it there.
 *
 * @return void
 */
function cb_inspired2024_custom_head_scripts() {
	cb_inspired2024_print_custom_scripts( 'custom_head' );
}
add_action( 'wp_head', 'cb_inspired2024_custom_head_scripts', 99 );

/**
 * Body-open slot — runs after the GTM noscript fallback above (default
 * priority 10 on the same hook, registered earlier).
 *
 * @return void
 */
function cb_inspired2024_custom_body_open_scripts() {
	cb_inspired2024_print_custom_scripts( 'custom_body_open' );
}
add_action( 'wp_body_open', 'cb_inspired2024_custom_body_open_scripts', 20 );

/**
 * Body-close slot.
 *
 * @return void
 */
function cb_inspired2024_custom_body_close_scripts() {
	cb_inspired2024_print_custom_scripts( 'custom_body_close' );
}
add_action( 'wp_footer', 'cb_inspired2024_custom_body_close_scripts', 99 );

/**
 * Organization JSON-LD (home + contact page) and the Pinterest domain
 * verification tag — carried over verbatim from the previous theme's
 * header.php so structured data is unchanged by the migration.
 *
 * @return void
 */
function cb_inspired2024_organization_schema() {
	echo '<meta name="p:domain_verify" content="80e4add8511a5857d93d760982038183"/>' . "\n";

	if ( ! ( is_front_page() || is_page( 'contact-us' ) ) ) {
		return;
	}

	$schema = array(
		'@context'     => 'http://schema.org',
		'@type'        => 'Organization',
		'name'         => 'Inspired Earth Design',
		'url'          => 'https://www.inspiredearthdesign.co.uk/',
		'logo'         => 'https://www.inspiredearthdesign.co.uk/wp-content/themes/cb-inspired2024/img/ied_logo_green.svg',
		'description'  => "Inspired Earth Design is a multi-award winning landscape design company with a passion for creating incredible bespoke outdoor spaces. We have over 20 years experience in the industry, and have won several awards for our design work, including RHS Gold Medals. We create gardens and outdoor spaces that are beautiful, environmentally intelligent, with a carefully considered structure. In just six simple stages, we explain how we transport you from your current garden to the one that you're dreaming of.",
		'address'      => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '18 Lammas Road',
			'addressLocality' => 'Godalming',
			'postalCode'      => 'GU7 1YL',
			'addressRegion'   => 'Surrey',
			'addressCountry'  => 'UK',
		),
		'email'        => 'hello@inspiredearthdesign.co.uk',
		'contactPoint' => array(
			array(
				'@type'       => 'ContactPoint',
				'telephone'   => '+44 7917 208655',
				'contactType' => 'Jude Yeo',
			),
			array(
				'@type'       => 'ContactPoint',
				'telephone'   => '+44 7799 292573',
				'contactType' => 'Emily Grayshaw',
			),
		),
		'sameAs'       => array(
			'https://www.instagram.com/inspiredearthdesign/',
			'https://www.facebook.com/p/Inspired-Earth-Design-61562789076095/',
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON-LD from a static array.
}
add_action( 'wp_head', 'cb_inspired2024_organization_schema', 99 );
