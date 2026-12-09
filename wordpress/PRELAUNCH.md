# Keeping the site out of search before launch

The client asked for the site not to be indexable or traceable yet. That
is two different things, and only the first is a setting.

## 1. Ask search engines not to list it (one click)

**Settings → Reading → tick "Discourage search engines from indexing
this site" → Save.**

That is WordPress's own switch. With it on:

- every page carries `<meta name="robots" content="noindex, nofollow">`
- `robots.txt` becomes `Disallow: /` and stops advertising the sitemap
- this theme also sends an `X-Robots-Tag` header, which covers the
  things a meta tag cannot: feeds, REST responses, and anything served
  through WordPress that is not a page

Right now none of that is true. The live site has no robots meta tag, no
header, and its `robots.txt` publishes `https://tradeskillapps.com/wp-sitemap.xml`,
which actively invites crawlers.

**Turn it off again on launch day.** A site that goes live still carrying
noindex is invisible to Google until somebody notices. The theme shows a
warning on every admin screen while it is on, so it is hard to forget.

## 2. Files on disk need a server rule

Requests for `xvr-weld.mp4`, the logo and the photographs never reach
PHP, so no WordPress setting covers them. Add this to `.htaccess` in the
WordPress root, above the `# BEGIN WordPress` block:

```apache
<IfModule mod_headers.c>
  <FilesMatch "\.(mp4|webm|webp|png|jpe?g|gif|svg|pdf)$">
    Header set X-Robots-Tag "noindex, nofollow, noimageindex"
  </FilesMatch>
</IfModule>
```

Take it out again at launch, with the setting above.

## 3. "Not traceable" is a different job

`noindex` is a request. Google and Bing honour it; a scraper need not,
and anyone with the address can still open the site and watch the film.

If the client means nobody should be able to see it at all, the site
needs a password, not a robots rule. In hPanel: **Websites → Dashboard →
Security → Password Protect Directory**, and protect `public_html`. That
is a lock rather than a request, and it also stops the film being shared
around before launch.

One caveat worth passing on: a password-protected site cannot be shown
to anyone without the password, including the client's own colleagues.

## 4. What search engines already have

The site has been publicly reachable, so it may already be in an index.
Once the setting above is on, the fastest way to clear anything already
listed is Google Search Console → Removals → Temporary removals. Without
a verified Search Console property there is nothing to do but wait for
the recrawl.


## 5. For whoever runs the marketing

Appearance → Customize → **Marketing and tracking** takes IDs, nothing
else:

| Field | Looks like | What it does |
|---|---|---|
| GA4 measurement ID | `G-XXXXXXXXXX` | Loads Google Analytics 4 |
| Tag Manager ID | `GTM-XXXXXXX` | Loads a GTM container instead, if they prefer managing tags there |
| Google Ads conversion ID | `AW-123456789` | Loads the Ads tag |
| Ads conversion label | from the Ads conversion action | Needed with the ID, or nothing is reported |
| Search Console token | the string from the HTML-tag method | Verifies the property |
| Bing token | the string Bing gives | Verifies the property |

Only IDs are accepted. Each is checked against the shape Google issues
and anything else is ignored, so the box cannot be used to put script on
the site — worth knowing, because a settings field that takes arbitrary
JavaScript is a way in for anyone who reaches wp-admin.

**The conversion is a sent request.** When someone submits the form the
page it returns to pushes `generate_lead` into the dataLayer, fires the
GA4 event, and fires the Ads conversion when the ID and label are both
set. That is the signal Google Ads optimises against, so it matters that
it is wired before any spend starts.

Two things this does not do, deliberately:

- **No consent banner.** Loading Google tags sets cookies. For US
  traffic that is usually accepted practice; if the site ever targets
  the EU or UK, it needs consent before these tags load.
- **No tags are loaded while the site is hidden from search** — the
  setting in section 1 does not block them, so if testing traffic should
  stay out of the reporting, add the IDs at launch rather than now.


## 6. Adding films

Films are posts, under **Films** in the admin menu. Each one needs a
title, the address of the film, and the address of a still image. Both
addresses come from **Media**.

To add one:

1. **Media → Add New**, upload the film and its still image.
2. Click each, and copy the **File URL** shown on the right.
3. **Films → Add New**: title it, paste the two addresses into *Film
   address* and *Still image address*, add a line of description, and
   publish.

It appears in the "Watch the work" section straight away, and the cards
reorder by the **Order** field if you want a particular sequence.

Films are **not** kept in the theme. Only the weld film ships with it;
everything else lives in the Media Library, which is why the theme is
13 MB rather than 30 MB and why a film can be swapped without a new
theme.

**Size them before uploading.** The reel supplied as a 316 MB 4K file
was re-encoded to 19 MB at 720×1280 — the same 76 seconds, and about
right for the web. A 4K master on a web page is unwatchable on a phone
and will exhaust a monthly bandwidth allowance quickly. Anything much
over about 25 MB is worth re-encoding first.

Nothing is downloaded until a visitor presses play: the cards are still
images, and all of them share one player.
