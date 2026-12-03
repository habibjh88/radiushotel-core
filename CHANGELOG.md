# Changelog

= 1.0.1 ( UNRELEASE ) =
Removed: Newspaper modules: live blog, podcasts, paywall, ads, breaking news, web stories, push alerts.
Removed: Weather, markets, election results, polls, quizzes, story blocks and news SEO.
Removed: Obituaries, Births, Projects and Services post types with their widgets and meta boxes.
Removed: Header, top bar, menu drawer, footer and post style choices from the page settings.
New: Live blog on any post: timestamped updates, key moments and automatic refresh for readers.
New: "Live" badge before live stories in theme and Raw Addons post lists.
New: Live Updates Elementor widget shows a live story's latest updates on any page.
New: LiveBlogPosting structured data so search engines can label live coverage.
New: Obituaries and Births post types with details fields, towns and a condolence guestbook.
New: Obituaries and Birth Announcements Elementor widgets: image cards, featured, list and compact layouts.
New: "RadiusHotel: Notices" sidebar widget showing recent obituaries or births.
Fixed: Custom taxonomy URL slugs were ignored, so town and category links used default URLs.
New: Demo import through One Click Demo Import: content, widgets, Customizer, menus, front page.
Tweak: Removed the old Unyson-based demo importer and bundled demo users.
Tweak: Header & Footer Builder removed; it now lives in Raw Addons.
Fixed: Page, service and project layout meta boxes are back; they no longer need Raw Addons.
Fixed: Security - layout meta boxes now validate and sanitize every saved value.
Fixed: Activating the plugin crashed the site when Raw Addons lacks the post meta framework.
Fixed: Demo import no longer crashes on a missing user import class.
Fixed: Security - post list REST endpoint now requires an editor login.
Tweaked: Removed leftover debug code from the plugin.
Fixed: Security - plugin files opened directly no longer reveal server paths.
Fixed: Security - template variables can no longer override which template file is loaded.
Fixed: Security - Projects widget style and Google Fonts setting now accept only valid values.
Fixed: Security - widget titles, excerpts and contact email are now safely escaped.
New: Podcasts: shows with cover art, host and links; episodes are posts with audio.
New: Podcast RSS feed per show, ready for Apple Podcasts and Spotify.
New: Sticky audio player that remembers your place across pages.
New: Episode player with chapters, speed control, skip buttons and transcript.
New: [radiushotel_episodes] shortcode lists playable episodes, by show or across shows.
New: Podcast Shows Elementor widget: show cards with cover, host and a playable latest episode.
New: Episode List Elementor widget: playable episodes as a list, cards or featured layout.
New: Dark Mode Switch Elementor widget for builder headers (needs the RadiusHotel theme).
Fixed: Live blog story and coverage dropdowns overflowed the post editor sidebar.
Tweak: Live Updates box and notice date tiles follow the theme dark mode.
New: Live Updates widget "Strip" layout: full-width row with updates side by side.
New: Live Updates can follow a post widget's lead story, so the updates always match it.
New: Live stories are pinned to the top (sticky) while live and unpinned when coverage ends.
New: "Show live updates" switch on the Live Updates widget to hide it without deleting.
New: "Listen to this article": stories read aloud by the reader's device voice in the sticky player.
New: The paragraph being read aloud is highlighted; position and speed are remembered.
New: Paywall: monthly free-story meter, subscriber-only stories and a modern subscribe gate.
New: Settings → Paywall, a per-story Access box and a Member role; works with PMPro and Woo Memberships.
New: Subscriber-only text stays private in the REST API and feeds; Google paywall markup included.
New: Weather widget: live conditions and forecast from Open-Meteo, card or one-line layout.
New: Markets widget: ECB currency rates and crypto prices as a scrolling ticker or list.
New: Live Results: match scoreboards and election counts that update for readers without reloading.
New: Breaking news: flag a story to show it in a site-wide bar until it expires.
New: New breaking alerts appear on open and cached pages without a reload; readers can dismiss them.
New: Optional web push notifications for breaking stories, sent from your own site, no third-party service.
New: "Breaking" badge in post lists and an admin-bar shortcut to end an alert.
Tweak: Breaking stories are free to read under the paywall, like live coverage.
New: News SEO: article, live blog, paywall, podcast and fact-check structured data in one graph.
New: Google News sitemap at /news-sitemap.xml, listed in robots.txt.
New: "Updated" and "Corrected" labels in the byline, and a public corrections log under stories.
New: Fact checks: verdict card at the top of the story and ClaimReview markup.
New: Journalist profile fields: job title, credentials and topics, shown to readers and Google.
New: Large image previews for Discover, and 1200px 16:9, 4:3 and 1:1 image crops.
Tweak: With Yoast, Rank Math or similar active, only the markup they lack is added.
Fixed: Curly quotes in headlines showed as HTML codes in structured data.
New: Reading progress bar and an article toolbar: save, follow topic, share and text size.
New: Reactions at the end of stories, one per reader, which they can change.
New: "For you" page shortcode with saved stories and the latest from followed topics.
New: Saved stories and followed topics sync to the reader's account when signed in.
New: Follow buttons on category and tag pages.
New: Polls: Poll widget and shortcode, closing dates, one vote per reader, live result bars.
New: Quizzes: Quiz widget and shortcode, instant answers with explanations, score compared with other readers.
New: Settings → Reader Tools to switch each tool on or off.
New: Story format blocks: "In short" summary, Explainer Q&A with jump links, and Timeline.
New: Scrollytelling block: a sticky picture that changes as readers scroll through the text.
New: Stories with scrollytelling get the full page width automatically.
New: Web Stories: tap-through visual stories in Google's AMP format, with an easy page editor.
New: Web Stories Elementor widget and shortcode: portrait cards or story circles; archive page at /web-stories/.
Tweak: The "In short" box is part of the read-aloud Speakable markup.
New: Ad manager: image, native and ad-code ads under Ads in the admin menu.
New: In-story ads after paragraph N, repeated every M paragraphs, with a spacing rule.
New: Ad placements before or after the story, below the header, in lists, sticky bottom bar.
New: Ad slot Elementor widget and [radiushotel_ad] shortcode; ad groups rotate ads by weight.
New: Ad targeting by page type, category, device, signed-in readers and a start/end schedule.
New: Lazy ads: ad code loads only near the viewport, never on a device it is hidden on.
New: Ads reserve their size before loading, so the page does not jump.
New: Ad label ("Advertisement" or "Sponsored") above each ad, editable in Ads → Settings.
New: Viewable impressions and clicks per ad, with click rate in the ads list.
New: No ads for subscribers, in chosen categories, on sponsored stories or on any story you pick.
New: Editors see an "Ads hidden for you" admin-bar link to preview the ads readers see.
New: Sponsored content: disclosure box, list badge, rel="sponsored" links and schema sponsor.
New: Sponsored stories are left out of the Google News sitemap.
New: ads.txt and app-ads.txt editor with line checks, served from the site root.
Tweak: Paywall preview, Listen and text size skip ads inside stories.
Tweak: Redesigned Page Layout box: tabs, layout picker, Default/On/Off switches and per-field reset.
Tweak: Layout options show the site default they inherit, e.g. "Site default · Right Sidebar".
Tweak: Layout box hides options that do not apply, like post styles on pages.
Tweak: Obituary, birth, service and project detail boxes get the same modern design.
Fixed: Page Layout box offered header, footer and menu drawer styles the theme does not have.
Tweak: Removed Banner style and Footer colours from the Page Layout box; they had no effect.
Tweak: Header and Footer tabs say when an Elementor header or footer replaces the theme's.
