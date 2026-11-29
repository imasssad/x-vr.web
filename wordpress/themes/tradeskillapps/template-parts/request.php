<?php
/**
 * Where a request actually lands.
 *
 * The reference page has no form: its "Request school pricing" and
 * "Contact us" buttons point at xvrtradeskills.com, which is now this
 * site, so they reloaded the home page and no request could ever
 * arrive. This section is where those buttons go instead.
 *
 * Written with the reference page's own classes - .wrap, .split,
 * .eyebrow, .button - so it belongs to the design rather than sitting
 * on top of it.
 */
defined('ABSPATH') || exit;
$uid = tsa_uid('sec-request');
?>
<section id="request<?php echo esc_attr($uid); ?>" class="request">
	<div class="wrap split">
		<div>
			<p class="eyebrow"><?php tsa_e('request.eyebrow'); ?></p>
			<h2><?php tsa_e('request.headline'); ?></h2>
			<p><?php tsa_e('request.lede'); ?></p>
		</div>

		<form class="requestform" method="post"
			action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
			aria-labelledby="request-h<?php echo esc_attr($uid); ?>">
			<input type="hidden" name="action" value="tsa_contact" />
			<?php wp_nonce_field('tsa_contact', 'tsa_contact_nonce'); ?>

			<p class="requestform__row">
				<label for="rq-name<?php echo esc_attr($uid); ?>"><?php tsa_e('request.nameLabel'); ?></label>
				<input id="rq-name<?php echo esc_attr($uid); ?>" name="name" type="text" autocomplete="name" required />
			</p>
			<p class="requestform__row">
				<label for="rq-email<?php echo esc_attr($uid); ?>"><?php tsa_e('request.emailLabel'); ?></label>
				<input id="rq-email<?php echo esc_attr($uid); ?>" name="email" type="email" autocomplete="email" required />
			</p>
			<p class="requestform__row">
				<label for="rq-org<?php echo esc_attr($uid); ?>"><?php tsa_e('request.orgLabel'); ?></label>
				<input id="rq-org<?php echo esc_attr($uid); ?>" name="organisation" type="text" autocomplete="organization" />
			</p>
			<p class="requestform__row">
				<label for="rq-about<?php echo esc_attr($uid); ?>"><?php tsa_e('request.aboutLabel'); ?></label>
				<select id="rq-about<?php echo esc_attr($uid); ?>" name="about">
					<?php foreach (tsa_lines('request.aboutOptions') as $opt) : ?>
						<option value="<?php echo esc_attr($opt); ?>"><?php echo esc_html($opt); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="requestform__row">
				<label for="rq-msg<?php echo esc_attr($uid); ?>"><?php tsa_e('request.messageLabel'); ?></label>
				<textarea id="rq-msg<?php echo esc_attr($uid); ?>" name="message" rows="4" required></textarea>
			</p>

			<?php // Left empty by a person and filled by most robots. ?>
			<p class="requestform__trap" aria-hidden="true">
				<label for="rq-url<?php echo esc_attr($uid); ?>"><?php esc_html_e('Leave this field empty', 'tradeskillapps'); ?></label>
				<input id="rq-url<?php echo esc_attr($uid); ?>" name="website" type="text" tabindex="-1" autocomplete="off" />
			</p>

			<p class="requestform__send">
				<button class="button" type="submit" data-sending="<?php echo esc_attr(tsa_text('request.sending')); ?>">
					<?php tsa_e('request.submit'); ?>
				</button>
			</p>

			<p class="requestform__note" role="status" aria-live="polite"><?php echo esc_html(tsa_contact_flash()); ?></p>
		</form>
	</div>
</section>
