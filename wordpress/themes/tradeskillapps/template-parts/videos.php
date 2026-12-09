<?php
/**
 * The films.
 *
 * Each card opens the same popup the hero's Discover button uses, so a
 * visitor is never asked to download three films to look at a page, and
 * there is one player to get right rather than four.
 *
 * Films are posts under Films in the admin menu: add one, paste the
 * address of a film uploaded under Media, and it appears here.
 */
defined('ABSPATH') || exit;

$films = tsa_video_items();
if (!$films) return;

$uid = tsa_uid('sec-films');
?>
<section id="films<?php echo esc_attr($uid); ?>" class="films">
	<div class="wrap">
		<p class="eyebrow"><?php tsa_e('videos.eyebrow'); ?></p>
		<h2><?php tsa_e('videos.headline'); ?></h2>
		<?php if (tsa_text('videos.lede') !== '') : ?>
			<p class="films__lede"><?php tsa_e('videos.lede'); ?></p>
		<?php endif; ?>

		<div class="film-grid">
			<?php foreach ($films as $i => $f) : ?>
				<article class="film">
					<button type="button" class="film__open"
						data-tsa-film="<?php echo esc_url($f['file']); ?>"
						data-tsa-film-poster="<?php echo esc_url($f['poster']); ?>"
						data-tsa-film-title="<?php echo esc_attr($f['title']); ?>"
						aria-haspopup="dialog"
						aria-label="<?php echo esc_attr(sprintf(
							/* translators: %s is the name of a film */
							__('Play: %s', 'tradeskillapps'), $f['title'])); ?>">
						<?php if ($f['poster'] !== '') : ?>
							<img src="<?php echo esc_url($f['poster']); ?>" alt=""
								loading="<?php echo $i === 0 ? 'eager' : 'lazy'; ?>" decoding="async" />
						<?php endif; ?>
						<span class="film__play" aria-hidden="true">&#9654;</span>
					</button>
					<div class="film__body">
						<h3><?php echo esc_html($f['title']); ?></h3>
						<?php if ($f['blurb'] !== '') : ?>
							<p><?php echo esc_html($f['blurb']); ?></p>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
