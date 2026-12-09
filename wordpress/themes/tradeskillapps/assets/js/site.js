/**
 * One film player for the whole page.
 *
 * The hero's Discover button and every card in the films section open
 * the same <dialog>, each swapping in its own film. That way a visitor
 * never downloads three films to look at a page, and there is one
 * player to get right instead of four.
 *
 * Anything that opens it carries its film on itself:
 *   data-tsa-film         the film's address
 *   data-tsa-film-poster  the still shown before it plays
 *   data-tsa-film-title   what the popup is called
 */
(function () {
	'use strict';

	function ready(fn) {
		if (document.readyState !== 'loading') fn();
		else document.addEventListener('DOMContentLoaded', fn);
	}

	ready(function () {
		var box = document.getElementById('tsa-filmbox');
		if (!box) return;

		var video = box.querySelector('video');
		var title = box.querySelector('.filmbox__title');
		var opener = null;

		function stop() {
			if (!video) return;
			try { video.pause(); video.currentTime = 0; } catch (e) {}
		}

		function close() {
			stop();
			if (typeof box.close === 'function' && box.open) box.close();
			else box.removeAttribute('open');
			if (opener) { try { opener.focus(); } catch (e) {} }
		}

		function open(trigger) {
			if (typeof box.showModal !== 'function') return false;

			var src = trigger.getAttribute('data-tsa-film');
			if (!src) return false;

			opener = trigger;

			if (video) {
				stop();
				// Only touch the source when it is a different film, so
				// reopening the same one does not refetch it.
				if (video.getAttribute('src') !== src) {
					video.setAttribute('src', src);
					var poster = trigger.getAttribute('data-tsa-film-poster');
					if (poster) video.setAttribute('poster', poster);
					else video.removeAttribute('poster');
					try { video.load(); } catch (e) {}
				}
			}

			if (title) {
				var name = trigger.getAttribute('data-tsa-film-title') || '';
				title.textContent = name;
				title.hidden = name === '';
			}

			box.showModal();
			if (video) { try { video.play(); } catch (e) {} }
			return true;
		}

		// One listener for the page, so cards added later still work.
		document.addEventListener('click', function (e) {
			var trigger = e.target.closest
				? e.target.closest('[data-tsa-film]')
				: null;
			if (!trigger) return;

			// Without <dialog> the Discover button is still a link to the
			// film, so let the browser handle it rather than doing nothing.
			if (typeof box.showModal !== 'function') return;

			if (open(trigger)) {
				e.preventDefault();
				e.stopPropagation();
			}
		});

		box.addEventListener('close', stop);
		box.addEventListener('cancel', stop);

		box.querySelectorAll('[data-tsa-close]').forEach(function (b) {
			b.addEventListener('click', close);
		});

		// clicking the backdrop, which is the dialog itself outside its panel
		box.addEventListener('click', function (e) {
			if (e.target === box) close();
		});
	});

	/**
	 * The request form.
	 *
	 * It posts normally without any of this - admin-post.php handles it
	 * and redirects back with a message - so the script only disables the
	 * button so a slow connection cannot send twice.
	 */
	ready(function () {
		document.addEventListener('submit', function (e) {
			var form = e.target;
			if (!form.classList || !form.classList.contains('requestform')) return;
			var btn = form.querySelector('button[type=submit]');
			if (!btn || btn.disabled) return;
			if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;
			var sending = btn.getAttribute('data-sending');
			btn.disabled = true;
			if (sending) btn.textContent = sending;
		});
	});
})();
