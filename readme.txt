=== Snap Tales - User, Post, Product and Admin Stories, Integrated with BuddyPress and PeepSo ===
Contributors: BeycanPress
Tags: Snap Tales, Instagram, Style, Stories, Users
Requires at least: 5.0
Tested up to: 7.0
Requires PHP: 8.1
Stable Tag: 1.1.5
Version: 1.1.5
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Snap Tales - Instagram Style Stories, Integrated with BuddyPress, BuddyBoss, PeepSo. You can also set up Post and Product stories by manually.

== Description ==

### Snap Tales - Instagram Style Stories

Spice up your WordPress site and bring Instagram stories with Snap Tales. In addition to being able to manually create stories yourself, you can also mark Posts and Products as stories and have Instagram-style stories listed through categories.

Snap Tales also has a user stories feature, so your users can independently create their own stories and view other users' stories on your WordPress site.

In addition to the general WordPress user infrastructure, there is also integration with BuddyPress, BuddyBoss and PeepSo. This way, instead of seeing all users' stories, all users can only see the stories of their BuddyPress friends, BuddyBoss connections or users they follow on PeepSo.

**Best features:**

With the short code, you can easily use it anywhere. Users can create stories, and just like on Instagram, the stories they have already seen will be marked! You can also set it up so that BuddyPress friends, BuddyBoss connections or people they follow on PeepSo can see their stories.

**Maximum mobile compatibility:**

Snap Tales is designed to be fully compatible with mobile devices. You can easily swipe to change stories, and you can also use the stories on your mobile device without any problems.

**Free Version:**

* Admin stories
* Post stories
* Gutenberg support
* Elementor support
* Unlimited stories
* Swipe to change story
* Image & Video support

**Pro Version:**

* User stories
* Product stories
* PeepSo integration
* bbPress integration
* BuddyBoss integration
* BuddyPress integration
* User story creation limits
* All features of the free version

Click and buy: [Snap Tales Pro](https://beycanpress.com/snap-tales/)

See the demo website: [Snap Tales Demo](https://snap-tales.beycanpress.net/)
See the documentation: [Snap Tales Documentation](https://beycanpress.gitbook.io/snap-tales-docs/)

= Privacy notices =

With the default configuration, this plugin, in itself, does not:

* use cookies;
* track users by stealth;
* It only sends active plugin count and active feedback;

= 3rd Party Libraries & API's =
* BeycanPress/csf
    * License: MIT
    * Source code: https://github.com/BeycanPress/csf
    * What is this library for?: This library is used for the options panel and not sending data to external servers.
* https://sweetalert2.github.io/
    * License: MIT
    * Source code: https://github.com/sweetalert2/sweetalert2/
    * What is this library for?: This library is used to show alerts to the user.
* https://services.beycanpress.com/
    * Privacy policy: https://beycanpress.com/privacy-policy/
    * This API is used to get the our another plugins for the show plugin users and also for feedbacks.
* https://beycanpress.com/
    * Privacy policy: https://beycanpress.com/privacy-policy/
    * This is our website. We use it to provide support and sell premium plugins.

= Translations =

You can easily translate with Loco translate.

== Screenshots ==

1. Screen shot 1
2. Screen shot 2
3. Screen shot 3
4. Screen shot 4
5. Screen shot 5
6. Screen shot 6
7. Screen shot 7
8. Screen shot 8
9. Screen shot 9
10. Screen shot 10
11. Screen shot 11
12. Screen shot 12
13. Screen shot 13
14. Screen shot 14
15. Screen shot 15
16. Screen shot 16

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/snap-tales` directory, or install the plugin through the WordPress plugins screen directly.

See: **<a href="https://beycanpress.gitbook.io/snap-tales-docs/installation" target="_blank">Snap Tales installation documentation</a>**

== Changelog ==

= 1.1.5 =
* Security: database queries no longer put request values into the SQL text; the sort column and direction come from an allowlist
* Security: saving, importing, exporting and resetting the settings needs the settings page capability
* Security: dismissing a notice needs the manage_options capability and a nonce; the deactivation feedback route needs activate_plugins
* Security: deleting the debug log needs a nonce, and the debug log is kept outside the plugin folder
* Security: a REST middleware runs only on the routes it belongs to
* Security: escaped output uses a fixed allowlist of tags

= 1.1.4 =
* Fixed: MariaDB compatibility on the story queries

= 1.1.3 =
* Changed: PHP version control

= 1.0.2 =
* Fixed: _load_textdomain_just_in_time early call

= 1.0.1 =
* Fixed: Text domain warning.

= 1.0.0 =
* Plugin released.