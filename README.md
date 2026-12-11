![Keron Rose – Navigation](cover.svg)

# Digipreneur Navigation

Responsive WordPress navigation with accessible mega menus, search, keyboard controls and a configurable call to action.

[Download the ZIP](./digipreneur-navigation.zip?raw=true) · [View the original site](https://keronrose.com/services/)

**Developer preview v0.1.0** · Reusable edition adapted from KeronRose.com. Test in staging before deployment. For WordPress 6.0+ and PHP 7.4+, use Plugins → Add Plugin → Upload Plugin, select the named ZIP and activate it. Use a modern browser.

![Digipreneur Navigation design](screenshot.jpg)

Original KeronRose.com design. The public edition uses your own content and theme.

## Set up the menu

Use Appearance → Menus in a classic theme. Assign a menu to Digipreneur primary. Top-level items open panels, their children form columns and grandchildren are links. Place this shortcode in a Shortcode block or render it with do_shortcode in a child theme header

    [digipreneur_navigation label="Book a call" url="/contact/"]

Leave out the URL to omit the action. Replace any duplicate theme menu in staging. The theme must call wp_footer. Search uses get_search_form and the theme results page.

## Interaction

Parent links remain usable. A separate button expands each group. Escape closes the current group and returns focus. Outside clicks and focus changes close the menu. At 860px the panel moves into the page flow. Without JavaScript the links stay visible.

## Staging check

Build three levels, test with Tab and Escape, switch from mobile to desktop with search open, and verify the destination and menu focus order. Check for theme styles that hide submenus or clip overflow.

## Credits

Built by [Keron Rose](https://keronrose.com/) with AI-assisted development. [More projects](https://github.com/keronrose) · [Website case study](https://github.com/keronrose/keronrose-website)

Code is GPL-2.0-or-later. Screenshots, branding and third-party material are shown for reference and excluded from the code license.
