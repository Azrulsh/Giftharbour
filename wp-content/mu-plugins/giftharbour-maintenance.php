<?php
/**
 * Plugin Name: GiftHarbour site maintenance
 * Description: Store role boundaries, external API TLS verification and mobile menu keyboard support.
 * Version: 1.0.0
 */
namespace GiftHarbour\Maintenance;

defined('ABSPATH') || exit;

/** Only the two dedicated store roles are restricted; administrators keep their normal access. */
function restricted_role($user) {
    if (!$user instanceof \WP_User || in_array('administrator', $user->roles, true)) {
        return '';
    }
    if (in_array('shop_manager', $user->roles, true)) {
        return 'shop_manager';
    }
    return in_array('coupon_affiliate', $user->roles, true) ? 'coupon_affiliate' : '';
}

function allowed_capabilities($role) {
    static $cache = array();
    if (isset($cache[$role])) {
        return $cache[$role];
    }
    $caps = array('read', $role);
    $types = array('shop_coupon');
    if ('shop_manager' === $role) {
        $caps = array_merge($caps, array('upload_files', 'manage_woocommerce', 'view_woocommerce_reports', 'create_customers'));
        $types = array('product', 'shop_order');
    }
    foreach ($types as $type) {
        foreach (array('edit_', 'read_', 'delete_') as $prefix) {
            $caps[] = $prefix . $type;
        }
        foreach (array('edit_', 'edit_others_', 'publish_', 'read_private_', 'delete_', 'delete_private_', 'delete_published_', 'delete_others_', 'edit_private_', 'edit_published_') as $prefix) {
            $caps[] = $prefix . $type . 's';
        }
        foreach (array('manage_', 'edit_', 'delete_', 'assign_') as $prefix) {
            $caps[] = $prefix . $type . '_terms';
        }
    }
    return $cache[$role] = array_fill_keys($caps, true);
}

/** Persist the role settings once, so the CMS and SQL snapshot show the same policy. */
function migrate_roles() {
    if ('1' === get_option('giftharbour_store_role_policy')) {
        return;
    }
    $roles = wp_roles();
    foreach (array('shop_manager', 'coupon_affiliate') as $slug) {
        if (!isset($roles->roles[$slug])) {
            return;
        }
    }
    foreach (array('shop_manager', 'coupon_affiliate') as $slug) {
        $caps = allowed_capabilities($slug);
        unset($caps[$slug]);
        $roles->roles[$slug]['capabilities'] = $caps;
        $meta = get_option('um_role_' . $slug . '_meta', array());
        $meta['_um_can_access_wpadmin'] = 1;
        $meta['_um_after_login'] = 'redirect_url';
        $meta['_um_login_redirect_url'] = store_admin_url($slug);
        update_option('um_role_' . $slug . '_meta', $meta);
        foreach ($meta as $key => $value) {
            if (str_starts_with($key, '_um_')) {
                $roles->roles[$slug][$key] = $value;
            }
        }
    }
    update_option($roles->role_key, $roles->roles);
    $roles->for_site();
    update_option('giftharbour_store_role_policy', '1', false);
}
add_action('plugins_loaded', __NAMESPACE__ . '\migrate_roles', 50);

/** Enforce capability boundaries for direct requests and REST/AJAX as well as menus. */
function limit_capabilities($allcaps, $required, $args, $user) {
    $role = restricted_role($user);
    if (!$role) {
        return $allcaps;
    }
    $allowed = allowed_capabilities($role);
    foreach ($allcaps as $cap => $value) {
        if (!isset($allowed[$cap])) {
            $allcaps[$cap] = false;
        }
    }
    return $allcaps;
}
add_filter('user_has_cap', __NAMESPACE__ . '\limit_capabilities', PHP_INT_MAX, 4);

function store_admin_url($role) {
    return admin_url('edit.php?post_type=' . ('coupon_affiliate' === $role ? 'shop_coupon' : 'product'));
}

function login_redirect($redirect, $requested, $user) {
    $role = restricted_role($user);
    return $role ? store_admin_url($role) : $redirect;
}
add_filter('login_redirect', __NAMESPACE__ . '\login_redirect', 100, 3);
add_filter('woocommerce_login_redirect', function ($redirect, $user) {
    return login_redirect($redirect, '', $user);
}, 100, 2);
add_filter('um_login_redirect_url', function ($redirect, $id) {
    $role = restricted_role(get_user_by('id', $id));
    return $role ? store_admin_url($role) : $redirect;
}, 100, 2);
add_filter('woocommerce_prevent_admin_access', function ($prevent) {
    return restricted_role(wp_get_current_user()) ? false : $prevent;
});

/** Send the generic dashboard to the relevant management screen, without affecting AJAX. */
add_action('admin_init', function () {
    global $pagenow;
    $role = restricted_role(wp_get_current_user());
    if ($role && 'index.php' === $pagenow && !wp_doing_ajax()) {
        wp_safe_redirect(store_admin_url($role));
        exit;
    }
});

/** Keep navigation consistent with the capability policy. */
add_action('admin_menu', function () {
    $role = restricted_role(wp_get_current_user());
    if (!$role) {
        return;
    }
    global $menu;
    $allowed = 'coupon_affiliate' === $role
        ? array('edit.php?post_type=shop_coupon', 'profile.php')
        : array('woocommerce', 'edit.php?post_type=product', 'upload.php', 'profile.php', 'wc-admin&path=/analytics/overview');
    foreach ((array) $menu as $item) {
        if (isset($item[2]) && !in_array($item[2], $allowed, true)) {
            remove_menu_page($item[2]);
        }
    }
    if ('shop_manager' === $role) {
        remove_submenu_page('woocommerce', 'edit.php?post_type=shop_coupon');
    }
}, PHP_INT_MAX);

/** Verify vendor API certificates without changing local WordPress loopback behaviour. */
add_filter('ocean_oemc_ssl_verify', '__return_true', PHP_INT_MAX);
add_filter('http_request_args', function ($args, $url) {
    $parts = wp_parse_url($url);
    $host = strtolower($parts['host'] ?? '');
    if ('https' === strtolower($parts['scheme'] ?? '') && (
        'ultimatemember.com' === $host || preg_match('/^[a-z0-9-]+\\.api\\.mailchimp\\.com$/D', $host)
    )) {
        $args['sslverify'] = true;
    }
    return $args;
}, PHP_INT_MAX, 2);

add_action('wp_enqueue_scripts', function () {
    if ('woostify' !== get_template()) {
        return;
    }
    $file = __DIR__ . '/giftharbour-maintenance/mobile-menu.js';
    wp_enqueue_script('giftharbour-mobile-menu', plugins_url('giftharbour-maintenance/mobile-menu.js', __FILE__), array(), (string) filemtime($file), true);
});