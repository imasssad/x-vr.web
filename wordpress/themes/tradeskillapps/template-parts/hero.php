<?php
/** The reference page's hero: photograph right, words and the weld film left. */
defined('ABSPATH') || exit;
$uid   = tsa_uid('hero');
$img   = tsa_image('hero.image');
$film  = tsa_text('hero.film.src');
if (strpos($film, '/assets/') === 0) $film = tsa_asset_exists($film) ? tsa_asset($film) : '';
$post  = tsa_text('hero.film.poster');
if (strpos($post, '/assets/') === 0) $post = tsa_asset_exists($post) ? tsa_asset($post) : '';
$cap   = tsa_text('hero.videoHeading');
$em    = tsa_text('hero.headlineEm');
?>
<section class="hero" id="hero<?php echo esc_attr($uid); ?>">
	<?php if ($img['src'] !== '') : ?>
		<div class="hero-art">
			<img class="hero-photo" src="<?php echo esc_url($img['src']); ?>"
				alt="<?php echo esc_attr($img['alt']); ?>" width="1536" height="1024" fetchpriority="high" />
			<a class="screen-link" href="#programs"
			   aria-label="<?php esc_attr_e('Explore the XVR trades programs', 'tradeskillapps'); ?>"></a>
		</div>
	<?php endif; ?>
	<div class="wrap hero-inner">
		<h1><?php
			// His headline carries a hard line break - "Train for the<br>work
			// ahead" - so it reads as two lines at every width, not only where
			// it happens to wrap. One line per line in the Customizer box.
			$lines = tsa_lines('hero.headline');
			echo implode('<br />', array_map('esc_html', $lines));
			if ($em !== '') echo '<span>' . esc_html($em) . '</span>';
		?></h1>
		<p class="lead"><?php tsa_e('hero.lede'); ?></p>
		<?php if ($film !== '') : $label = tsa_text('hero.discoverLabel'); ?>
			<?php // The client asked for a button that opens the film rather
			      // than the film sitting in the page. Without <dialog> or
			      // without script this is still a working link to the film,
			      // so the film is never unreachable. ?>
			<a class="button discover" href="<?php echo esc_url($film); ?>"
			   data-tsa-discover
			   data-tsa-film="<?php echo esc_url($film); ?>"
			   data-tsa-film-poster="<?php echo esc_url($post); ?>"
			   data-tsa-film-title="<?php echo esc_attr($cap); ?>"
			   aria-haspopup="dialog"><?php echo esc_html($label !== '' ? $label : __('Discover', 'tradeskillapps')); ?></a>

			<?php // One player for the whole page: the Discover button and
			      // every card in the films section open this same popup,
			      // swapping in their own film. ?>
			<dialog id="tsa-filmbox" class="filmbox" aria-labelledby="tsa-filmbox-title">
				<div class="filmbox__panel">
					<p class="filmbox__title" id="tsa-filmbox-title"><?php echo esc_html($cap); ?></p>
					<?php // No src and no poster until a film is chosen. With one
					      // set, the browser fetches part of it on every page
					      // load - 12MB of weld film nobody asked for, and more
					      // with each film added. ?>
					<video controls playsinline preload="none" width="512" height="910">
						<?php esc_html_e('Your browser does not support embedded video.', 'tradeskillapps'); ?>
					</video>
					<button type="button" class="filmbox__close" data-tsa-close
						aria-label="<?php esc_attr_e('Close the film', 'tradeskillapps'); ?>">&times;</button>
				</div>
			</dialog>
		<?php endif; ?>
	</div>
</section>
