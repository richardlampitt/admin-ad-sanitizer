<?php /** @noinspection PhpUndefinedFunctionInspection */

defined('ABSPATH') || exit; // exit if accessed directly.

/*
 * Plugin Name: Admin Advertisement Sanitizer
 * Description: Hides in the administration area: obnoxious advertisements & upsells, notices hijacked for advertisements, disingenuous bait-and-switches, review nags, and other egregious distractions.
 * Version: 1.14.9.0
 * License: GPL3+
 * Requires PHP: 7.4
 * Requires at least: 5.0
*/

/*
 * Changelog:
 * 1.14.9.0  - Added: Remove Astra review nag.
 * 1.14.8.5  - Bugfix: Fix insufficient spacing on some notices, causing the close button to overlap with text.
 * 1.14.8.4  - Bugfix: Fix insufficient spacing on some notices, causing the close button to overlap with text.
 * 1.14.8.3  - Bugfix: Fix undismissible notice.
 * 1.14.8.2  - Bugfix: Fix undismissible notice.
 * 1.14.8.1  - Tweak: Apply order to some selectors.
 * 1.14.8.0  - Added: Remove WooCommerce Advanced Accounts review nag.
 * 1.14.7.1  - Added: Remove Event Manager update notification upsell hijacks.
 * 1.14.7.0  - Added: Remove Event Manager admin notice hijack.
 * 1.14.6.0  - Added: Remove huge Post Types Order upsell banner.
 * 1.14.5.0  - Added: Remove huge Temporary Login Without Password banner.
 * 1.14.4.2  - Tweak: Adjust size of code-folding region markers.
 * 1.14.4.1  - Tweak: Spacing fix.
 * 1.14.4.0  - Tweak: Adjust size of code-folding region markers.
 * 1.14.3.0  - Added: Remove Themeisle black-friday admin notice hijack.
 * 1.14.2.0  - Tweak: Match close button font of generic review nag notices with standard admin UI.
 * 1.14.1.0  - Tweak: Fix dismissability of generic review nag notice.
 * 1.14.0.0  - Added: A common generic review nag admin notice hijack (used by many plugins).
 * 1.13.0.0  - Added: Skyboot Custom Icons for Elementor admin notice hijack.
 * 1.12.0.0  - Added: Essential Addons for Elementor admin-menu notification bubble.
 * 1.11.2.1  - Bugfix: Fix incorrect hook.
 * 1.11.2.0  - Added: Removal of Magnify Suggested Search editor UI ad injection also on admin hooks.
 * 1.11.1.0  - Added: Magnify Suggested Search editor UI ad injection.
 * 1.11.0.0  - Added: WPMet Stories dashboard ad hijack.
 * 1.10.0.0  - Added: Remove CF7apps auto-install upsell.
 * 1.9.2.2   - Bugfix: PHP notice caused by duplicate remove_menu_link().
 * 1.9.2.1   - Bugfix: Fix version number.
 * 1.9.2.0   - Added: Remove TM Template persistent hijacks and upsell hooks.
 * 1.9.1.0   - Added: Remove TM Template admin menu offsite-upsell.
 * 1.9.0.0   - Added: Remove TM Template admin notice hijack.
 * 1.8.2.0   - Added: Remove Yoast disabled functionality.
 * 1.8.1.0   - Added: Remove Yoast admin menu upsells.
 * 1.8.0.0   - Added: Remove Yoast admin notice hijack.
 * 1.7.0.0   - Added: Remove WP Clone admin notice hijack.
 * 1.6.0.0   - Added: Remove Cookie Yes admin notice hijack.
 * 1.5.0.0   - Added: Remove Accessibility Banner admin notice hijack (from cookie-law-info).
 * 1.4.0.0   - Added: Remove Elementor admin notice hijack.
 * 1.3.0.0   - Added: Remove Theme Isle dashboard upsell.
 * 1.2.2.1   - Bugfix: Fix version number.
 * 1.2.2.0   - Added: Events Manager full-screen ad modal.
 * 1.2.1.2   - Tweak: Update plugin description.
 * 1.2.1.1   - Added: Remove Smash Balloons bait-and-switch install links in admin menu.
 * 1.2.1.0   - Added: Remove Smash Balloons admin notice upsells.
 * 1.2.0.1   - Tweak: Update element upsell reversion styling for WordPress 7 admin UI.
 * 1.2.0.0   - Feature: Add support for WordPress 7 admin UI.
 * 1.1.7.0   - Added: Forminator admin notice ad.
 * 1.1.6.0   - Added: WP-Bakery admin notice ad on update.
 * 1.1.5.0   - Added: Temporary Login Without Password cross-sell.
 * 1.1.4.1   - Tweak: Tweak a comment.
 * 1.1.4.0   - Bugfix: Adjust background-color enforcement so that menu icons and update notifications remain visible.
 * 1.1.3.4   - Maintenance: Fix an incorrect code label.
 * 1.1.3.3   - Maintenance: Tidy up code region separators.
 * 1.1.3.2   - Maintenance: Tidy up changelog.
 * 1.1.3.1   - Added: Remove Document Library Lite disabled functionality.
 * 1.1.3.0   - Added: Remove Document Library Lite ads.
 * 1.1.2.4   - Bugfix: Fix overeager deregister calls.
 * 1.1.2.3   - Bugfix: Disable over-ambitious cookie date causing fatal error.
 * 1.1.2.2   - Added: Remove ThemeHunk Mega Menu class override.
 * 1.1.2.1   - Added: Remove ThemeHunk Mega Menu admin advertisements.
 * 1.1.2.0   - Added: Remove ThemeHunk Mega Menu advertisement slider.
 * 1.1.1.10  - Added: Remove Astra starter templates cross-sell.
 * 1.1.1.9   - Added: Remove Astra site-builder bait-and-switch.
 * 1.1.1.8   - Added: Remove Astra dashboard disabled features.
 * 1.1.1.7   - Bugfix: Fix incorrect selector.
 * 1.1.1.6   - Added: Remove Astra full screen ad tab.
 * 1.1.1.5   - Added: Remove Astra customizer fake tab.
 * 1.1.1.4   - Bugfix: Tighten specificity on selector.
 * 1.1.1.3   - Added: Remove Astra dashboard support upsell.
 * 1.1.1.2   - Added: Remove Astra dashboard plugin cross-sell/ disabled features.
 * 1.1.1.1   - Added: Remove Astra dashboard disabled features.
 * 1.1.1.0   - Added: Remove Astra Customizer huge upsell.
 * 1.1.0.1   - Bugfix: Fix missing hook.
 * 1.1.0.0   - Feature: Change hook to affect customizer interface.
 * 1.0.12.1  - Added: Remove Astra Customizer disabled features.
 * 1.0.12    - Added: Remove Astra Customizer huge upsell.
 * 1.0.11.5  - Added: Remove Yoast external link in menu.
 * 1.0.11.4  - Bugfix: Incorrectly formatted CSS.
 * 1.0.11.3  - Added: Remove Yoast disabled features.
 * 1.0.11.2  - Bugfix: Overeager Selector affecting too many items.
 * 1.0.11.1  - Added: Remove Yoast upsells.
 * 1.0.11.0  - Added: Remove Yoast upsells.
 * 1.0.10.1  - Bugfix: Fix incorrect selector.
 * 1.0.10.0  - Added: Remove RankMath animations.
 * 1.0.9.0   - Added: Remove disabled RankMath functionality.
 * 1.0.8.0   - Added: De-emphasize RankMath Pro notice.
 * 1.0.7.1   - Bugfix: Reduce specificity of selector to prevent accidental exclusion of legitimate notices.
 * 1.0.7.0   - Added: Remove Royal Elementor Addons update notification upsell hijacks.
 * 1.0.7.0   - Added: Remove Elementor update notification upsell hijacks.
 * 1.0.6.0   - Added: Remove UpdraftPlus massive notification upsell hijack.
 * 1.0.5.1   - Bugfix: Incorrect selector.
 * 1.0.5.0   - Added: Remove Smashballoons Instagram Feed unneeded icon.
 * 1.0.4.0   - Added: Remove Smashballoons Instagram Feed plugin upsell.
 * 1.0.3.0   - Added: Get Shortcodes.
 * 1.0.2.0   - Added: Profile Builder.
 * 1.0.1.0   - Added: Enhanced Text Widget.
 * 1.0.0.0   - Added: AIO Plugins and Elements Kit.
 */

// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

class Admin_Ad_Sanitizer {

  /**
   * Determines whether Multisite is enabled.
   * Forked separately as this class may be loaded before the WP function is available
   *
   * @return bool True if Multisite is enabled, false otherwise.
   * @since 3.0.0
   *
   */
  public static function is_multisite() {
    if ( defined('MULTISITE') ) {
      return MULTISITE;
    }

    if ( defined('SUBDOMAIN_INSTALL') || defined('VHOST') || defined('SUNRISE') ) {
      return true;
    }

    return false;
  }

  /**
   * Checks if a plugin is active.
   * Forked separately as this class may be loaded before the WP function is available
   *
   * @param $plugin
   *
   * @return bool
   */
  public static function is_plugin_active($plugin) {
    return (
      in_array($plugin, (array) get_option('active_plugins', []), true) ||
      self::is_plugin_active_for_network($plugin)
    );
  }

  /**
   * Checks if a plugin is active.
   * Forked separately as this class may be loaded before the WP function is available
   *
   * @param $plugin
   *
   * @return bool
   */
  public static function is_plugin_active_for_network($plugin) {
    if ( !self::is_multisite() ) {
      return false;
    }

    $plugins = get_site_option('active_sitewide_plugins');
    if ( isset($plugins[$plugin]) ) {
      return true;
    }

    return false;
  }

  public function admin_ad_disable_css() { ?>
    <style>
      /* ////////////////////////////////////////////////////////////////////////////////////////////// */
      /* region Admin Area Upsell Disable */


      /* ================================================================================== */
      /* region Completely disable the most egregious nags and ads: */

      /* ACF ---------------------------------------------------------------------------- */
      #post-body #acf-field-group-pro-features,

        /* AIO Plugins -------------------------------------------------------------------- */
      .notice:has([href*="https://wpmet.com/deals"]),
      .notice:has([href*="https://wpmet.com/elementskit-pricing"]),

        /* Astra -------------------------------------------------------------------------- */
      #customize-control-astra-settings-header-builder-pro-items,
      #astra-dashboard-app section:has([d="M83.1363 60.863C81.3465 61.953 19.6523 63.0372 16.4254 60.863C13.778 59.0818 15.0372 28.0612 15.5994 15.759C15.6194 15.3288 15.6366 14.9272 15.6567 14.5429C15.7485 12.581 17.2917 10.576 19.2478 10.5129C24.0522 10.358 79.9124 9.78723 82.4221 11.0894C82.8753 11.3246 83.2453 13.0628 83.5379 15.759H83.5408C84.8745 27.9952 84.6078 59.971 83.1392 60.863H83.1363Z"]),
      #astra-dashboard-app section:has([data-action="astra_recommended_plugin_install"]),
      #astra-dashboard-app a[href*="vip-priority-support"],
      #astra-dashboard-app a[href*="page=astra&amp;path=free-vs-pro"],
      #astra-dashboard-app a[href*="page=astra&path=free-vs-pro"],
      #astra-dashboard-app a[href*="page=astra&amp;path=starter-templates"],
      #astra-dashboard-app a[href*="page=astra&path=starter-templates"],
      #customize-theme-controls li:has([href*="https://wpastra.com/pricing/"]),

        /* Bootstrap Blocks --------------------------------------------------------------- */
      .bootstrap-notice.notice-alt.notice-large.notice-success,

        /* CF7 Apps ----------------------------------------------------------------------- */
      [class*='cf7apps-form-promo-root']:has([src*='promo-header.png']),
      [class*='cf7apps-form-promo'],

        /* CleaverPlugins ----------------------------------------------------------------- */
      .cp-ddp-newsletter,
      [data-dismissible*="ddp-newsletter"],

        /* Duplicate pages ---------------------------------------------------------------- */
      .barn2-plugins-promo-wrapper,

        /* Duplicate pages ---------------------------------------------------------------- */
      .duplicate_page_settings .r_dpmrs,
      .duplicate_page_settings .l_dpmrs,
      .duplicate_page_settings h1 > a,
      #new-bb-banner,

        /* Elementor ---------------------------------------------------------------------- */
      #ehe-admin-cb :not(div):not(.notice-dismiss),

        /* Enhanced Text Widget ----------------------------------------------------------- */
      #tifm_new_feature_notice,
      .notice:has(span[class*="tifm-grow"]),
      .notice:has(a[href*="plugins.php?s=Enhanced%20Text%20Widget"]),

        /* Event Manager ------------------------------------------------------------------ */
      #em-promo-popup,
      .pixelbones.em-admin-modal.active,

        /* Essential Addons for Elementor ------------------------------------------------- */
      .eael-menu-notice,

        /* Get Shortcodes ----------------------------------------------------------------- */
      .su-admin-c-notice-pro:has([href*="getshortcodes.com/pricing"]),
        /*.su-admin-about-wrap:has([href*="getshortcodes.com/pricing"]),*/

        /* Instagram Feed ----------------------------------------------------------------- */
      .sbi-new-indicator,
      #sbi-notifications .messages:has([href*="how-to-get-free-whatsapp-chat-plugin-wordpress"]),
      #sbi-notifications .messages:has([href*="?utm_source="]),
      #sbi-notifications .messages:has([href*="?utm_campaign="]),

        /* Monster Insights --------------------------------------------------------------- */
      #monterinsights-admin-menu-tooltip,
      .monsterinsights-metabox-pro-badge,
      .monsterinsights-wooedd-upsell-left,
      .monsterinsights-wooedd-upsell-right,
      .monsterinsights-wooedd-upsell-image,
      .monsterinsights-wooedd-upsell-image-small,
      .monsterinsights-wooedd-upsell-row,
      .monsterinsights-wooedd-upsell-left,

        /* Podcast Player ----------------------------------------------------------------- */
      .pp-welcome-notice .pp-link:has([href*="review"]),

        /* Podcast Player ----------------------------------------------------------------- */
      #cpt_info_box:has([href*="premium-plugins"]),

        /* Press Permit ------------------------------------------------------------------- */
      .pp-version-notice-bold-purple,

        /* Profile Builder ---------------------------------------------------------------- */
      .pms-cross-promo,

        /* Profile Extra Fields / Best Web Soft ------------------------------------------- */
      .bws_banner_on_plugin_page,
      .bws_go_pro_banner,

        /* RankMath ----------------------------------------------------------------------- */
      .rank-math-content-ai-box,
      #rank_math_metabox_content_ai,
      #rank_math_pro_notice,
      .eael-black-friday-notice,

        /* Really Simple SSL -------------------------------------------------------------- */
      .rsssl-premium,
      [class*=".rsssl-premium"],
      .rsssl-support.rsssl-disabled,
      .rsssl-premium ~ p,
      .rsssl-premium ~ a,
      [class*="rsssl"] a[href$="/pro"],

        /* RevSlider ---------------------------------------------------------------------- */
      #rso_menu_notices,
      #rs_notice_the_bell,
      [id^="rs_advert"],
      .rs_wp_plg_act_wrapper,

        /* Royal Elementor Addons --------------------------------------------------------- */
      .wpr-plugin-update-notice div,
      .wpr-plugin-update-notice canvas,
      #wpr-notice-confetti,

        /* Temporary Login Without Password ----------------------------------------------- */
      #ig_sale_offer,
      a[href*="ig_offer_bfcm_"],
      #tlwp_es_mailer_promotion_notice,
      .notice:has([href*="/plugin-install.php?s=icegram%2520mailer"]),

        /* Theme Hunk --------------------------------------------------------------------- */
      .ti-dw-recommend-item, /* cf7 redirect */

        /* Theme Hunk --------------------------------------------------------------------- */
      .notice:has(a[href*="utm_campaign=th_plugins"]),
      .notice:has(a[href*="https://wpzita.com/royal-shop/"]),
      .th-notice-slide-wrapper,

        /* TM Templates ------------------------------------------------------------------- */
      ul#adminmenu #toplevel_page_mnssp_templates:has([href="admin.php?page=mnssp_templates"]),
      ul#adminmenu #toplevel_page_mnssp_templates .current:has([href="admin.php?page=mnssp_templates"]),
      #editor .mnssp-bundle-btn-wrap,
      #editor .mnssp-bundle-btn,

        /* Simple History ----------------------------------------------------------------- */
      .sh-PremiumFeaturesPostbox,

        /* Smash Balloons ----------------------------------------------------------------- */
      .ctf-settings-cta,
      .ctf-cta-toggle-features,
      a:has(span[class^="ctf_get"]), /* bait-and-switch / cross-sell installer in admin menu */

        /* Updraft ------------------------------------------------------------------------ */
      #updraft-dashnotice,
      .updraft-ad-container,
      .updraft_premium,
      .updraft_feat_table__title,
      .updraft_feat_table,

        /* WordFence ---------------------------------------------------------------------- */
      .wf-waf-coverage > li:nth-of-type(3), /* Premium notice */

        /* WP Bakery ---------------------------------------------------------------------- */
      #vc_license-activation-notice,
      .updated.wpb-notice:has(.wpb-notice-image):has([href*="utm_medium=banner"]),
      .updated.wpb-notice:has(.wpb-notice-image):has([href*="utm_content=notification-cta"]),
      .updated.wpb-notice:has(.wpb-notice-image):has([href*="utm_activity=launch"]),

        /* WPMet Stories------------------------------------------------------------------- */
      #dashboard-widgets-wrap a[href*="https://wpmet.com/plugin/"]:has(img[src*="wpmet.com"]),

        /* WP Forms ----------------------------------------------------------------------- */
      .ib-banners-wrapper:has([href*="bit.ly"]),

        /* WP Forms ----------------------------------------------------------------------- */
      .wpforms-dash-widget-block-upgrade,

        /* WP-optimize -------------------------------------------------------------------- */
      #wp-optimize-dashnotice,

        /* WDS Promos --------------------------------------------------------------------- */
      .wdspromos,

        /* Yoast -------------------------------------------------------------------------- */
      .yoast #sidebar-container.wpseo_content_cell,
      .yoast-notification:has(.yoast-button-upsell),
      .yoast_premium_upsell,
      .yst-\@container + :has([href*="software=free"]),
      [href*="wpseo_brand_insights"]:has(.yst-external-link-icon),
      .yst-modal,
      div:has(> [class*="yst-button--upsell"]),
      a:has([class*="yst-button--upsell"]),
      a[href*="wpseo_upgrade_sidebar"],
      .yst-root:has([src*="wordpress-seo/images/redirect-manager-thumbnail.png"]),
      #wpseo-workouts-container-free:has([href="https://yoa.st/workout-orphaned-content-upsell"]),
      #end-selectors-list {
        display: none !important;
      }

      /* endregion */
      /* ================================================================================== */


      /* ================================================================================== */
      /* region Remove disabled functionality: */

      /* Astra -------------------------------------------------------------------------- */
      .builder-add-btn.pro-feature:has(.pro-icon),
      #astra-dashboard-app a:has(.lucide-lock),
      #astra-dashboard-app section:has([href^="https://wpastra.com/pricing/"]),
      #astra-dashboard-app :has(a[href*="page=astra&path=free-vs-pro"]) a[href*="&settings=version-control"],
      #astra-dashboard-app :has(a[href*="page=astra&path=free-vs-pro"]) a[href*="&settings=white-label"],
      #toplevel_page_astra li:has(a[href*="page=theme-builder-free"]),

        /* Document Library Lite -------------------------------------------------------- */
      .barn2-promo-inner p:has(.dlw-pro-only),
      .barn2-promo-inner p:has(+ p .dlw-pro-only),
      .barn2-promo-inner h2:has(+ p + p .dlw-pro-only),
      .barn2-promo-inner p:has(> span > [href*="document-library-pro"]),
      .barn2-promo-inner p:has(+ p > span > [href*="document-library-pro"]),
      .barn2-promo-inner h2:has(+ p + p > span > [href*="document-library-pro"]),
      .barn2-promo-inner tr.readonly,
      .barn2-layout__header + div .promo,
      .document-expiry-container:has(~ #dlw-document-expiry-popover [href*="document-library-pro"]),

        /* Monster Insights ------------------------------------------------------------- */
      .monsterinsights-metabox input[disabled],
      .monsterinsights-metabox input[disabled] + label,
      .monsterinsights-metabox input[disabled] + span,
      .monsterinsights-metabox .monsterinsights-metabox-pro-badge,

        /* Temporary Login Without Password --------------------------------------------- */
      .form-field:has(a[href*="tab=tlwp-pricing"]),

        /* Rank Math -------------------------------------------------------------------- */
      .rank-math-box[aria-hidden="true"],

        /* Yoast ------------------------------------------------------------------------ */
      #adminmenu a:has(.yoast-premium-badge),
      #adminmenu a:has(.yst-button--upsell),
      #adminmenu a[target="_blank"][href*="page=wpseo_"],
      #adminmenu a[href*="page=wpseo_"]:has(.yoast-premium-badge),
      #end-selectors-list {
        display: none !important;
      }

      .notice.notice-error.rank-math-notice,
      .notice.notice-success.rank-math-notice {
        display: none;
      }

      /* endregion */
      /* ================================================================================== */


      /* ================================================================================== */
      /* region De-emphasis on less annoying things: */

      /* Contact Form Redirect :: wpcf7-redirect --------------------------------------- */
      .fs-submenu-item.pricing.upgrade-mode,

        /* Instagram Feed -------------------------------------------------------------- */
      .sbi-cta-discount-label,

        /* Moster Insights ------------------------------------------------------------- */
      #adminmenu .monsterinsights-highlight,
      .monsterinsights-submenu-highlight,

        /* --- */
      #end-selectors-list {
        & .upgrade,
        &.upgrade,
        & [style*="color:"],
        &[style*="color:"],
        & [style*="background-color:"],
        &[style*="background-color:"],
        & [href*="utm_"],
        &[href*="utm_"],
        & [href*="upgrade"],
        &[href*="upgrade"],
        & [href*="premium"],
        &[href*="premium"] {
          &,
          & a,
          & span,
          & div,
          &:hover,
          &:hover span,
          &:hover div {
            background-color: inherit !important;
            color: inherit !important;
            font-size: inherit !important;
            font-weight: inherit !important;
          }
        }
      }

      /* Smash Balloons ---------------------------------------------------------------- */
      [class^="ctf-"][class*="-cta"],
      [class^="ctf-"][class*="-cta"] {
        &,
        & a,
        & span,
        & div,
        &:hover,
        &:hover span,
        &:hover div {
          font-size: inherit !important;
          font-weight: inherit !important;
          background: inherit !important;
          color: inherit !important;
        }
      }

      /* Some plugins will add style attributes directly */
      #adminmenu {
        & .upgrade,
        & [style*="color:"],
        & [style*="background-color:"],
        & [href*="utm_"],
        & [href*="upgrade"],
        & [href*="premium"] {
          &,
          & a,
          & span,
          & div,
          &:hover,
          &:hover span,
          &:hover div {
            background: inherit !important;
            color: inherit !important;
          }
        }
      }

      #adminmenu li {
        /* Restore WordPress default behaviour for update notifications */
        & a.wp-has-current-submenu .update-plugins,
        &.current a .awaiting-mod {
          background-color: #d63638 !important;

          .admin-color-modern & {
            background-color: var(--wp-admin-theme-color, #72aee6fe) !important;
          }
        }
      }

      /* endregion */
      /* ================================================================================== */


      /* ================================================================================== */
      /* region Revert any admin-menu changes: */

      #adminmenu .opensub .wp-submenu li.current a,
      #adminmenu .wp-submenu li.current,
      #adminmenu .wp-submenu li.current a,
      #adminmenu a.wp-has-current-submenu:focus + .wp-submenu li.current a {
        &,
        &.upgrade,
        &[style*="color:"],
        &[style*="background-color:"],
        &[href*="utm_"],
        &[href*="upgrade"],
        &[href*="premium"] {
          &,
          & span,
          & div {
            background: transparent !important;
            color: var(--wp--preset--color--white, #fefefeff) !important;
          }

          & div,
          & span:not(.update-plugins) {
            border: unset !important;
            height: unset !important;
            margin: unset !important;
            position: static !important;
            display: initial !important;
            padding: unset !important;
            font: inherit !important;
            color: inherit !important;
            background: transparent !important;
          }

          &:hover,
          &:focus,
          &:focus-visible {
            &,
            & span,
            & div {
              background: transparent !important;
              color: var(--wp-admin-theme-color) !important;
            }
          }
        }
      }

      /* endregion */
      /* ================================================================================== */


      /* ================================================================================== */
      /* region Revert any less-annoying notice changes: */

      #rank-math-unlock-pro-notice,
      #end-selectors-list {
        border: 1px solid #b5bfc9 !important;

        &,
        & a,
        & * {
          background: var(--wp--preset--color--white, #fefefe);
          color: var(--wp-admin-theme-color) !important;
          font-size: 13px !important;
          border: unset !important;
          font-weight: unset !important;
        }
        & strong,
        & b {
          font-weight: 600 !important;
        }
        & a {
          &:hover,
          &:focus,
          &:focus-visible {
            color: var(--wp-admin-theme-color-darker-10) !important;
          }
        }
      }

      /* endregion */
      /* ================================================================================== */


      /* ================================================================================== */
      /* region Remove animations */

      #rank-math-dashboard-page *,
      #rank-math-dashboard-page .rank-math-button.components-button.button-animate,
      #end-selectors-list {
        &,
        &::before,
        &::after {
          animation: unset !important;
        }
      }

      /* endregion */
      /* ================================================================================== */


      /* ================================================================================== */
      /* region Fix notification and update notice content: */

      /* ------------------------------------------------------------------------------- */
      /*#region Enforce consistent appearance */

      /* EHE -------------------------------------- */
      #ehe-admin-cb,

        /* Event Manager -------------------------- */
      .notice[id*="notice-update"],
      .em-admin-notice[id*="notice-update"],

        /* Forminator ----------------------------- */
      [data-notice-slug="forminator_promote_free_plan"],

        /* Royal Elementor Plugins ---------------- */
      .wpr-plugin-update-notice,

        /* WP Bakery ------------------------------ */
      .updated.wpb-notice,

        /* WooCommerce Advanced Accounts ---------- */
      .notice.yoaa-review,

        /* ---------------------------------------- */
      #end-selectors-list {
        box-sizing: content-box; /* for enforcing min-height that matches font size */
        display: flex !important;
        gap: 0.125em !important;
        max-width: 98%;
        background: #fefefe !important;
        border: 1px solid #c3c4c7fe !important;
        border-left-color: var(--wp-admin-theme-color, #72aee6fe) !important;
        border-left-width: 4px !important;
        box-shadow: 0 1px 1px #0000000a !important;
        padding: 0.5rem 2.5rem 0.5rem 0.75rem !important;
        min-height: 1.5em !important;

        .admin-color-modern & {
          padding: 0.875rem !important;
          padding-inline-end: 2.5rem !important;
          border-block: none !important;
          border-inline-end: none !important;
          box-shadow: none !important;
        }

        .admin-color-modern &.notice-success,
        .admin-color-modern &.updated {
          border-left-color: var(--wp-admin-theme-updated-color, #4ab866);
          background-color: #eff9f1 !important;
        }

        & div {
          display: contents !important;
          font-size: 0 !important;
        }

        & :not(div):not(.notice-dismiss):not([href*="dismissForever"]):not([onclick*="dismissForever"]) {
          display: none !important;

          & [href*="dismissForever"],
          & [onclick*="dismissForever"],
          &:is(p):has(> .notice-dismiss, > [href*="dismissForever"], > [onclick*="dismissForever"]) {
            display: inline-flex !important;
            order: 100;
            margin: 0;
            padding: 0;
            font-size: 0.8125rem !important;
          }
        }

        &::after,
        &::before {
          content: "Updated:";
          display: inline-flex;
          align-items: center;
          line-height: 1;
          font-size: 0.8125rem;
          padding-inline-end: 0.325em;
        }
      }

      /*#endregion Enforce consistent appearance */
      /* ------------------------------------------------------------------------------- */

      /* ------------------------------------------------------------------------------- */
      /*#region Replacement labels */

      /*@formatter:off*/

      /* Generic -------------------------------- */
      .notice[id*="notice-update"]::after { content: "Plugins have been updated" !important }

      /* forminator ----------------------------- */
      [data-notice-slug="forminator_promote_free_plan"]::after { content: "Forminator" !important; }

      /* Event Manager -------------------------- */
      .em-admin-notice[id*="notice-update"]::after { content: "Event Manager" !important }

      /* Royal Elementor Plugins ---------------- */
      .wpr-plugin-update-notice::after { content: "Royal Elementor Plugins" !important; }

      /* WooCommerce Advanced Accounts ---------- */
      .notice.yoaa-review::after { content: "WooCommerce Advanced Accounts" !important; }

      /* WP Bakery ------------------------------ */
      .updated.wpb-notice::after { content: "WP Bakery" !important; }

      /*@formatter:on*/

      /*#endregion Replacement labels */
      /* ------------------------------------------------------------------------------- */

      /* ------------------------------------------------------------------------------- */
      /*#region Notice area upsells and ads, unrelated to updates */

      /* cookie-law-info  ----------------------- */
      #wbte_accessibility_banner,

        /* Elementor  --------------------------- */
      #e-conversion-banner:has([href="https://go.elementor.com/pro-admin-menu/"]),

        /* Black Friday ------------------------- */
      .notice:has([href*="utm_content=blackfriday"]), /* cf7 redirect */

        /* Small Balloons  ---------------------- */
      #ctf-notifications,
      #end-selectors-list {
        box-sizing: content-box; /* for enforcing min-height that matches font size */
        display: flex !important;
        max-width: 98%;
        gap: 0.125em !important;
        background: #fefefe !important;
        border: 1px solid #c3c4c7fe !important;
        border-left-color: var(--wp-admin-theme-color, #72aee6fe) !important;
        border-left-width: 4px !important;
        box-shadow: 0 1px 1px #0000000a !important;
        padding: 0.5rem 0.75rem !important;
        min-height: 1.5em !important;

        .admin-color-modern & {
          padding: 0.875rem !important;
          border-block: none !important;
          border-inline-end: none !important;
          box-shadow: none !important;

          &.notice-success,
          &.updated {
            border-left-color: var(--wp-admin-theme-updated-color, #4ab866);
            background-color: #eff9f1 !important;
          }
        }
      }

      /* ----------------------------- */

      /* cookie-law-info  ----------------------- */
      .astra-notice[class*="rating-notice"],

      /* cookie-law-info  ----------------------- */
      #wbte_accessibility_banner,

        /* Generic Review Nag ------------------- */
      .notice:has([href^="https://wordpress.org/support/plugin"][href$="reviews/#new-post"]),

        /* Elementor  --------------------------- */
      #e-conversion-banner:has([href="https://go.elementor.com/pro-admin-menu/"]),

        /* Event Manager ------------------------ */
      .notice:not([id*="notice-update"]):has([href*="https://pxlink.cc/"]),

        /* Skyboot Custom Icons for Elementor --- */
      .notice:has([href*="skyboot_icons_go_pro"]),

        /* Theme Isle --------------------------- */
      .notice:has([href*="utm_content=blackfriday"]),

        /* TM Templates ------------------------- */
      .wp-core-ui .notice.mnssp:has(.mnssp-buy-btn),

        /* -------------------------------------- */
      #end-selectors-list {
        &.notice {
          display: flex !important;
          align-items: flex-start;
          gap: unset;
          margin: 0.3125rem 0 1rem !important;
          padding: 0.5rem 0.75rem !important;
          border: none;
          border-left: 0.25rem solid #c3c4c7ff !important;
          box-shadow: none;
          background: white !important;
          color: black !important;
        }

        & .wbte_accessibility_banner_dismiss_btn,
        & [href*="already_rated"],
        & [href*="dismiss_black_friday_notice"],
        & .dashicons-no-alt,
        & .notice-dismiss {
          &,
          &::after,
          &::before {
            color: black !important;
          }
        }

        .admin-color-modern & {
          padding: 0.875rem !important;
          border-block: none !important;
          border-inline-end: none !important;
          box-shadow: none !important;

          &.notice-success,
          &.updated {
            border-left-color: var(--wp-admin-theme-updated-color, #4ab866);
            background-color: #eff9f1 !important;

            &::after,
            &::before {
              content: "";
              display: inline-flex;
              align-items: center;
              line-height: 1;
              font-size: 0.8125rem;
              padding-inline-end: 0.325em;
            }
          }
        }

        & :not(.notice-dismiss):not(.screen-reader-text):not(.wbte_accessibility_banner_dismiss_btn):not(.dashicons-no-alt):not([href*="already_rated"]) {
          display: contents !important;
          font-size: 0 !important;
        }

        /* generic view nag close surrogate */
        & .notice:has([href*="already_rated"]) {
          display: flex !important;
          align-items: center;
          justify-content: start;
        }

        & .themeisle-sale-dismiss,
        & [href*="already_rated"] {
          &::after {
            /*content: "×";*/
            content: "\f335";
            font: normal 1.25rem/1 dashicons;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            order: 10;
            width: 1rem;
            height: 1rem;
            margin-inline-start: auto;
            padding: 0.125rem;
            border: 1px solid;
            border-radius: 0.25rem;
            color: #1e1e1e;
            font-size: 1rem;
            font-weight: 400;
          }
          &:hover::after,
          &:focus::after {
            color: var(--wp-admin-theme-color, #1d6096) !important;
            border-color: var(--wp-admin-theme-color, #1d6096);
          }
        }

        & .e-conversion-banner__content {
          display: none !important;
        }

        &::after,
        &::before {
          content: "";
          display: inline-flex;
          align-items: center;
          line-height: 1;
          font-size: 0.8125rem;
          padding-inline-end: 0.325em;
        }

        &::after {
          /*content: "This notice is unimportant and can be dismissed."*/
          content: "Plugin updated."
        }
      }

      /* Small Balloons */
      #ctf-notifications,
      #end-selectors-list {
        & [href*="utm_"] {
          display: none !important;
        }

        &:has(.messages) {
          & h1,
          & h2,
          & h3,
          & h4,
          & h5,
          & h6,
          & div,
          & a[href],
          & p {
            font-size: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            border: 0 !important;
            border-radius: 0 !important;
            height: unset !important;
            width: unset !important;
            position: static !important;
          }

          & .messages {
            display: flex !important;
            align-items: center !important;
          }

          & .message {
            &.current {
              display: flex !important;
              align-items: center !important;
            }

            &::after,
            &::before {
              content: "";
              display: inline-flex;
              align-items: center;
              line-height: 1;
              font-size: 0.8125rem;
              padding-inline-end: 0.325em;
            }

            &::after {
              content: "This notice is unimportant and can be dismissed."
            }

            & :not(.dismiss):not(.dismiss-notice) {
              display: contents !important;
            }
          }
        }

        &:not(:has(.messages)) {
          &::after,
          &::before {
            content: "";
            display: inline-flex;
            align-items: center;
            line-height: 1;
            font-size: 0.8125rem;
            padding-inline-end: 0.325em;
          }

          &::after {
            content: "This notice is unimportant and can be dismissed."
          }
        }
      }


      div:has( > .MuiBox-root .notice-dismiss),
      #end-selectors-list {
        box-sizing: content-box; /* for enforcing min-height that matches font size */
        display: flex !important;
        gap: 0.125em !important;
        background: #fefefe !important;
        border: 1px solid #c3c4c7fe !important;
        border-left-color: var(--wp-admin-theme-color, #72aee6fe) !important;
        border-left-width: 4px !important;
        box-shadow: 0 1px 1px #0000000a !important;
        padding: 0.5rem 0.75rem !important;
        min-height: 1.5em !important;

        .admin-color-modern & {
          padding: 0.875rem !important;
          border-block: none !important;
          border-inline-end: none !important;
          box-shadow: none !important;

          &.notice-success,
          &.updated {
            border-left-color: var(--wp-admin-theme-updated-color, #4ab866);
            background-color: #eff9f1 !important;
          }
        }

        & .MuiBox-root:has(.notice-dismiss) {
          &,
          & .MuiBox-root:not(.notice-dismiss),
          & .MuiStack-root:not(.notice-dismiss),
          & .MuiPaper-root:not(.notice-dismiss) {
            padding: 0 !important;
            color: unset !important;
            transition: unset !important;
            box-shadow: unset !important;
            background-image: unset !important;
            border-radius: unset !important;
            background-color: unset !important;
            width: auto !important;
            position: relative !important;
            float: right !important;
          }
        }

        .notice-dismiss {
          padding: 0 !important;
        }

        &::after,
        &::before {
          content: "";
          display: inline-flex;
          align-items: center;
          line-height: 1;
          font-size: 0.8125rem;
          padding-inline-end: 0.325em;
        }
        &::after {
          content: "This notice is unimportant and can be dismissed."
        }
      }

      /*#endregion */
      /* ------------------------------------------------------------------------------- */

      /* endregion */
      /* ================================================================================== */


      /* ================================================================================== */
      /* region Discorage clicking on trackers: */

      #astra-dashboard-app a[href*="utm_source=free-theme"],
      #adminmenu [href*="utm_"] {
        &,
        & span,
        & div,
        &:hover,
        &:hover span,
        &:hover div {
          opacity: 0.5 !important;
        }
      }

      /* endregion */
      /* ================================================================================== */


      /* ================================================================================== */
      /*#region Misc Fixes / QoL of Life Tweaks */

      .cf7apps-migration-modal {
        /* Fix for modal positioning */
        margin-block-start: 6rem;
      }

      /*#endregion Misc Fixes / QoL of Life Tweaks */
      /* ================================================================================== */

      /* endregion */
      /* ////////////////////////////////////////////////////////////////////////////////////////////// */
    </style>
  <?php }

  protected static function remove_hooks_wpmet() {
    foreach ( [ 'admin_notices', 'admin_init', 'wp_dashboard_setup', ] as $hook ) {
      add_action($hook, function() {
        foreach ( [ 'wpmet_stories', 'wpmet-stories', ] as $id ) {
          foreach ( [ 'normal', 'side', 'advanced' ] as $context ) {
            remove_meta_box($id, 'dashboard', $context);
          }
        }
      }, PHP_INT_MAX);
    }
  }

  // Magnify Suggestive Search
  protected static function remove_hooks_mnssp() {
    add_action('admin_menu', function() {
      remove_menu_page('mnssp_templates');
    }, PHP_INT_MAX);

    $admin_hooks = [ 'admin_notices', 'admin_init' ];
    remove_action('admin_notices', 'mnssp_admin_notice');
    remove_action('admin_notices', 'mnssp_admin_notice_with_html');
    foreach ( $admin_hooks as $hook ) {
      add_action($hook, function() {
        remove_action('admin_notices', 'mnssp_admin_notice');
        remove_action('admin_notices', 'mnssp_admin_notice_with_html');
      }, PHP_INT_MAX);
    }
  }

  protected static function remove_scripts_mnssp() {
    $script_hooks = [ 'wp_enqueue_scripts', 'admin_enqueue_scripts', 'login_enqueue_scripts' ];

    // only used to inject ads into the editor UI:
    foreach ( [
      [ 'mnssp-editor-js', 'mnssp-editor-styles' ],
    ] as $script_style_pair ) {
      wp_dequeue_script($script_style_pair[0]);
      wp_enqueue_style($script_style_pair[1]);
      foreach ( $script_hooks as $hook ) {
        add_action($hook, function() use ($script_style_pair) {
          wp_dequeue_script($script_style_pair[0]);
          wp_enqueue_style($script_style_pair[1]);
        }, PHP_INT_MAX);
      }
    }
  }

  public function __construct() {
    add_action('admin_head', [ $this, 'admin_ad_disable_css' ], PHP_INT_MAX);
    add_action('customize_controls_enqueue_scripts', [ $this, 'admin_ad_disable_css' ], PHP_INT_MAX);

    self::remove_hooks_mnssp();
    self::remove_hooks_wpmet();
  }
}

new Admin_Ad_Sanitizer();

// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
#region Overrides

if ( Admin_Ad_Sanitizer::is_plugin_active('themehunk-megamenu-plus/themehunk-megamenu.php') ) {
  class ThemeHunk_Notify {
    // this class is here to disable an obnoxious slider advertisement.
    public function __construct() {
      // if ( !isset($_COOKIE['thc_time']) ) {
      // This cookie helps prevent the obnoxious banner from loading:
      //        setcookie('thc_time', time() + ( 86457 * 30 ), PHP_INT_MAX);
      // }
      foreach ( [ 'admin_enqueue_scripts', 'login_enqueue_scripts' ] as $hook ) {
        add_action($hook, function() {
          foreach ( [ 'owl.carousel', 'hunk-companion-notice' ] as $remove ) {
            // Attempt to remove any assets used by the obnoxious banner:
            wp_dequeue_style($remove);
            wp_deregister_style($remove);
          }
          foreach ( [ 'owl.carousel', 'hunk-companion-notify' ] as $remove ) {
            // Attempt to remove any assets used by the obnoxious banner:
            wp_dequeue_script($remove);
            wp_deregister_script($remove);
          }
        });
      }
      foreach ( [
        [ 'hook' => 'admin_init', 'method' => 'set_cookie' ],
        [ 'hook' => 'admin_notices', 'method' => 'notify' ],
        [ 'hook' => 'admin_enqueue_scripts', 'method' => 'enqueue' ],
        [ 'hook' => 'admin_notices', 'method' => 'unset_cookie' ],
      ] as $values ) {
        // Attempt to remove any assets used by the obnoxious banner:
        remove_action($values['hook'], [ $this, $values['method'] ]);
      }
    }
  }

  new ThemeHunk_Notify();
}

#endregion Overrides
// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
