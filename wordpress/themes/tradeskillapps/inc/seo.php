<?php
/**
 * What the page tells search engines.
 *
 * Three things the site was missing: a title worth showing in a result,
 * the rest of the sharing tags, and structured data describing what is
 * actually on the page - an organisation, four courses, and a price.
 *
 * None of it overrides the "discourage search engines" setting. While
 * that is on the page still says noindex and none of this is indexed;
 * it is simply ready for the day it is turned off.
 */
defined('ABSPATH') || exit;

/**
 * The document title.
 *
 * WordPress builds this from the Site Title, which on this install is
 * "xvrtradeskills.com" - the domain, which tells a searcher nothing and
 * ranks for nothing. The home page uses the title written in the
 * Customizer instead.
 */
function tsa_document_title($title) {
	if (!is_front_page() && !is_home()) return $title;
	$own = tsa_text('site.title');
	return $own !== '' ? $own : $title;
}
add_filter('pre_get_document_title', 'tsa_document_title', 20);

/** The sharing tags the earlier pass did not cover. */
function tsa_head_meta_extra() {
	$url = is_front_page() ? home_url('/') : get_permalink();
	printf('<meta property="og:url" content="%s" />' . "\n", esc_url($url));
	printf('<meta property="og:site_name" content="%s" />' . "\n", esc_attr(tsa_text('site.name')));
	printf('<meta property="og:locale" content="%s" />' . "\n", esc_attr(str_replace('-', '_', get_bloginfo('language'))));
	printf('<meta name="twitter:title" content="%s" />' . "\n", esc_attr(tsa_text('site.title')));
	printf('<meta name="twitter:description" content="%s" />' . "\n", esc_attr(tsa_text('site.description')));
}
add_action('wp_head', 'tsa_head_meta_extra', 7);

/**
 * Structured data: what this organisation is, what it teaches, what it
 * costs, and the film on the page.
 *
 * Everything here is read from the page's own content, so it cannot
 * claim something the page does not say. Nothing is described as a
 * certification or an accreditation - the page makes no such claim, and
 * structured data is a bad place to make one.
 */
function tsa_schema() {
	if (!is_front_page()) return;
	if (function_exists('tsa_hidden_from_search') && tsa_hidden_from_search()) return;

	$home = home_url('/');
	$logo = get_template_directory_uri() . '/assets/brand/xvr-trades-logo.webp';

	$org = array(
		'@type'       => 'EducationalOrganization',
		'@id'         => $home . '#organisation',
		'name'        => tsa_text('site.name'),
		'url'         => $home,
		'logo'        => $logo,
		'description' => tsa_text('site.description'),
	);

	$graph = array($org, array(
		'@type'      => 'WebSite',
		'@id'        => $home . '#website',
		'url'        => $home,
		'name'       => tsa_text('site.title'),
		'publisher'  => array('@id' => $home . '#organisation'),
		'inLanguage' => get_bloginfo('language'),
	));

	// the four programmes, as courses
	foreach (tsa_trade_items() as $t) {
		if ($t['name'] === '') continue;
		$graph[] = array(
			'@type'       => 'Course',
			'name'        => $t['name'],
			'description' => $t['desc'] !== '' ? $t['desc'] : $t['title'],
			'provider'    => array('@id' => $home . '#organisation'),
			'url'         => $home . '#programs',
			'courseMode'  => 'online',
		);
	}

	// the published price, exactly as the page states it
	$price = preg_replace('/[^0-9.]/', '', tsa_text('licensing.individual.price'));
	if ($price !== '') {
		$graph[] = array(
			'@type'       => 'Offer',
			'name'        => tsa_text('licensing.individual.label'),
			'description' => tsa_text('licensing.individual.unit'),
			'price'       => $price,
			'priceCurrency' => 'USD',
			'url'         => $home . '#pricing',
			'seller'      => array('@id' => $home . '#organisation'),
		);
	}

	// the film, which is the one piece of media on the page
	$film = tsa_text('hero.film.src');
	if (strpos($film, '/assets/') === 0 && tsa_asset_exists($film)) {
		$poster = tsa_text('hero.film.poster');
		// The file's own timestamp. Google wants an uploadDate on a
		// VideoObject, and the film's mtime is the one honest answer the
		// site actually has - the page's modified date would be a guess.
		$path = get_template_directory() . $film;
		$when = @filemtime($path);
		$graph[] = array(
			'@type'        => 'VideoObject',
			'name'         => tsa_text('hero.videoHeading'),
			'description'  => tsa_text('hero.lede'),
			'contentUrl'   => tsa_asset($film),
			'thumbnailUrl' => strpos($poster, '/assets/') === 0 ? tsa_asset($poster) : $poster,
			'uploadDate'   => gmdate('c', $when ? $when : time()),
		);
	}

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $graph),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
	);
}
add_action('wp_head', 'tsa_schema', 8);
