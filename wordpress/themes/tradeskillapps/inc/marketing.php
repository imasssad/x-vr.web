<?php
/**
 * Tags for whoever runs the marketing.
 *
 * "Optimised for search engine marketing" is two jobs. The first - what
 * the page tells a search engine about itself - is inc/seo.php. This is
 * the second: the ability to put Google's tags on the site and to count
 * a sent request as a conversion, without anyone editing a file.
 *
 * Only IDs are accepted, never markup, and each is checked against the
 * shape Google issues. A settings box that takes arbitrary script is a
 * way into the site for anyone who gets into wp-admin.
 */
defined('ABSPATH') || exit;

/** The IDs, each validated against the form Google issues it in. */
function tsa_marketing_ids() {
	$clean = function ($value, $pattern) {
		$value = trim((string) $value);
		return preg_match($pattern, $value) ? $value : '';
	};
	return array(
		'ga4'    => $clean(tsa_text('marketing.ga4'), '/^G-[A-Z0-9]{4,20}$/i'),
		'gtm'    => $clean(tsa_text('marketing.gtm'), '/^GTM-[A-Z0-9]{4,20}$/i'),
		'ads'    => $clean(tsa_text('marketing.adsId'), '/^AW-[0-9]{6,20}$/i'),
		'label'  => $clean(tsa_text('marketing.adsLabel'), '/^[A-Za-z0-9_\-]{5,40}$/'),
		'google' => $clean(tsa_text('marketing.verifyGoogle'), '/^[A-Za-z0-9_\-]{10,100}$/'),
		'bing'   => $clean(tsa_text('marketing.verifyBing'), '/^[A-Za-z0-9]{10,100}$/'),
	);
}

/** Was a request just sent? The one conversion this site has. */
function tsa_just_sent() {
	return isset($_GET['tsa_sent']) && $_GET['tsa_sent'] === '1';
}

function tsa_marketing_head() {
	$id = tsa_marketing_ids();

	if ($id['google'] !== '') {
		printf('<meta name="google-site-verification" content="%s" />' . "\n", esc_attr($id['google']));
	}
	if ($id['bing'] !== '') {
		printf('<meta name="msvalidate.01" content="%s" />' . "\n", esc_attr($id['bing']));
	}

	// Tag Manager, if the marketer prefers to manage tags there.
	if ($id['gtm'] !== '') {
		printf(
			"<script>window.dataLayer=window.dataLayer||[];(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','%s');</script>\n",
			esc_js($id['gtm'])
		);
	}

	// ...or gtag directly, for Analytics and Ads.
	$gtags = array_values(array_filter(array($id['ga4'], $id['ads'])));
	if ($gtags) {
		printf('<script async src="https://www.googletagmanager.com/gtag/js?id=%s"></script>' . "\n",
			esc_attr($gtags[0]));
		echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());";
		foreach ($gtags as $g) printf("gtag('config','%s');", esc_js($g));
		echo "</script>\n";
	}

	// A sent request is the conversion. Reported once, on the page the
	// visitor lands on after sending, to whichever of the two is set up.
	if (tsa_just_sent() && ($gtags || $id['gtm'] !== '')) {
		echo "<script>window.dataLayer=window.dataLayer||[];dataLayer.push({event:'generate_lead',form:'request'});";
		if ($id['ga4'] !== '') {
			echo "if(window.gtag){gtag('event','generate_lead',{form:'request'});}";
		}
		if ($id['ads'] !== '' && $id['label'] !== '') {
			printf("if(window.gtag){gtag('event','conversion',{send_to:'%s/%s'});}",
				esc_js($id['ads']), esc_js($id['label']));
		}
		echo "</script>\n";
	}
}
add_action('wp_head', 'tsa_marketing_head', 5);

/** Tag Manager's no-script half, which belongs immediately after <body>. */
function tsa_marketing_body() {
	$id = tsa_marketing_ids();
	if ($id['gtm'] === '') return;
	printf(
		'<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n",
		esc_attr($id['gtm'])
	);
}
add_action('wp_body_open', 'tsa_marketing_body');
