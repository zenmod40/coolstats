<?php
/**
 * CoolStats Dashboard — mise à jour 1.1.1
 * Matomo ne reprend plus l'adresse de CoolTrack à l'exécution : on l'enregistre
 * une fois dans CoolStats pour les boutiques qui s'appuyaient sur cette reprise.
 *
 * @author    ZM40 — Nicolas Michaud (Magic Garden)
 * @copyright 2026 Nicolas Michaud — ZM40 / Magic Garden
 * @license   https://opensource.org/licenses/OSL-3.0 Open Software License version 3.0
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_1_1($module)
{
    if (Configuration::get('COOLSTATS_TRAFFIC_PROVIDER') !== 'matomo' || !Module::isEnabled('cooltrack')) {
        return true;
    }
    $url = rtrim((string) Configuration::get('COOLTRACK_URL'), '/');
    $siteId = (int) Configuration::get('COOLTRACK_SITE_ID');
    if ((string) Configuration::get('COOLSTATS_MATOMO_URL') === '' && $url !== '') {
        Configuration::updateValue('COOLSTATS_MATOMO_URL', $url);
    }
    if ((int) Configuration::get('COOLSTATS_MATOMO_SITE_ID') <= 0 && $siteId > 0) {
        Configuration::updateValue('COOLSTATS_MATOMO_SITE_ID', $siteId);
    }
    return true;
}
