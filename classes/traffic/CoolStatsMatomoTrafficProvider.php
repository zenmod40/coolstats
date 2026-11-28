<?php
/**
 * Provider Matomo : interroge l'API Reporting de Matomo (ex-Piwik).
 *
 * Documentation : https://developer.matomo.org/api-reference/reporting-api
 *
 * Configuration (BO) :
 *   COOLSTATS_MATOMO_URL     URL de base de l'instance Matomo (ex: https://analytics.example.com)
 *   COOLSTATS_MATOMO_TOKEN   token d'authentification (auth_token, créé dans Matomo → Préférences personnelles)
 *   COOLSTATS_MATOMO_SITE_ID id du site dans Matomo
 *
 * @author    ZM40 — Nicolas Michaud (Magic Garden)
 * @copyright 2026 Nicolas Michaud — ZM40 / Magic Garden
 * @license   https://opensource.org/licenses/OSL-3.0 Open Software License version 3.0
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/OSL-3.0
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once _PS_MODULE_DIR_ . 'coolstats/classes/traffic/CoolStatsTrafficProvider.php';

class CoolStatsMatomoTrafficProvider implements CoolStatsTrafficProvider
{
    /** @var bool|null */
    private $availableCache = null;
    /** @var string|null */
    private $unavailableReason = null;

    /** @var string|null Premier message d'erreur renvoyé par l'API (droit manquant…), affiché au lieu de zéros muets */
    private $lastError = null;

    public function getId() { return 'matomo'; }
    public function getLabel() { return 'Matomo'; }

    private function getConfig()
    {
        // Adresse et site laissés vides : repris de CoolTrack s'il envoie déjà les
        // visites à Matomo. Le jeton, lui, reste propre à CoolStats.
        $ct = self::coolTrackSettings();
        $url = rtrim((string) Configuration::get('COOLSTATS_MATOMO_URL'), '/');
        $siteId = (int) Configuration::get('COOLSTATS_MATOMO_SITE_ID');
        return array(
            'url'     => $url !== '' || !$ct ? $url : $ct['url'],
            'token'   => (string) Configuration::get('COOLSTATS_MATOMO_TOKEN'),
            'site_id' => $siteId > 0 || !$ct ? $siteId : $ct['site_id'],
        );
    }

    /**
     * Réglages du module CoolTrack (suivi Matomo de ZM40) s'il est actif et
     * configuré : adresse du serveur et numéro du site. CoolTrack n'a pas de
     * jeton (l'envoi des visites n'en demande pas, leur lecture si).
     *
     * @return array{url:string,site_id:int}|null
     */
    public static function coolTrackSettings()
    {
        if (!Module::isEnabled('cooltrack')) {
            return null;
        }
        $url = rtrim((string) Configuration::get('COOLTRACK_URL'), '/');
        $siteId = (int) Configuration::get('COOLTRACK_SITE_ID');
        return ($url !== '' && $siteId > 0) ? array('url' => $url, 'site_id' => $siteId) : null;
    }

    public function isAvailable()
    {
        if ($this->availableCache !== null) return $this->availableCache;

        $cfg = $this->getConfig();
        if ($cfg['url'] === '' || $cfg['token'] === '' || $cfg['site_id'] <= 0) {
            $this->unavailableReason = 'misconfigured';
            return $this->availableCache = false;
        }
        if (!preg_match('#^https?://#i', $cfg['url'])) {
            $this->unavailableReason = 'invalid_url';
            return $this->availableCache = false;
        }
        // Test connectivity : on demande la version de Matomo (méthode très légère).
        $res = $this->callApi('API.getMatomoVersion', array());
        if ($res === null) {
            $this->unavailableReason = 'unreachable';
            return $this->availableCache = false;
        }
        if (isset($res['result']) && $res['result'] === 'error') {
            $this->unavailableReason = 'auth_error';
            return $this->availableCache = false;
        }
        $this->unavailableReason = null;
        return $this->availableCache = true;
    }

    public function getUnavailableReason() { return $this->unavailableReason; }

    /**
     * Appel générique à l'API Matomo.
     * @return array|null Tableau décodé ou null si erreur HTTP/réseau.
     */
    private function callApi($method, array $params = array())
    {
        $cfg = $this->getConfig();
        $payload = array_merge(array(
            'module'     => 'API',
            'method'     => $method,
            'idSite'     => $cfg['site_id'],
            'format'     => 'json',
            'token_auth' => $cfg['token'],
        ), $params);

        // Matomo exige token_auth en POST (sinon "must be sent as a POST parameter").
        $ctx = stream_context_create(array(
            'http' => array(
                'method'        => 'POST',
                'header'        => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content'       => http_build_query($payload),
                'timeout'       => 6,
                'follow_location' => 0, // comme le test de connexion : pas de rebond vers un autre hôte avec le jeton
                'ignore_errors' => true,
                'user_agent'    => 'CoolStats/1.0 PrestaShop module',
            ),
        ));
        $raw = @file_get_contents($cfg['url'] . '/index.php', false, $ctx);
        if ($raw === false) return null;
        $decoded = json_decode($raw, true);
        if (is_array($decoded) && isset($decoded['result']) && $decoded['result'] === 'error' && $this->lastError === null) {
            $this->lastError = isset($decoded['message']) ? strip_tags((string) $decoded['message']) : 'erreur inconnue';
        }
        return is_array($decoded) ? $decoded : null;
    }

    public function getLastError() { return $this->lastError; }

    /**
     * Visiteurs des dernières minutes (Live.getCounters). Lu sur le journal brut
     * des visites, sans attendre le calcul des rapports : montre tout de suite si
     * le suivi fonctionne.
     *
     * @return array{visitors:int,visits:int,actions:int,minutes:int}|null
     */
    public function getLiveCounters($minutes = 30)
    {
        $r = $this->callApi('Live.getCounters', array('lastMinutes' => (int) $minutes));
        if (!is_array($r) || !isset($r[0]['visitors'])) {
            return null;
        }
        return array(
            'visitors' => (int) $r[0]['visitors'],
            'visits'   => (int) $r[0]['visits'],
            'actions'  => (int) $r[0]['actions'],
            'minutes'  => (int) $minutes,
        );
    }

    /**
     * Format de période Matomo : period=range, date=YYYY-MM-DD,YYYY-MM-DD
     */
    private function periodParams($from, $to)
    {
        return array('period' => 'range', 'date' => $from . ',' . $to);
    }

    public function getKpi($from, $to, array $context = array())
    {
        $r = $this->callApi('VisitsSummary.get', $this->periodParams($from, $to));
        $empty = array(
            'unique_visitors'   => 0,
            'sessions'          => 0,
            'page_views'        => 0,
            'pages_per_session' => 0,
            'avg_duration_sec'  => 0,
            'conversion_rate'   => 0,
        );
        if (!is_array($r)) return $empty;
        $sessions = (int) ($r['nb_visits'] ?? 0);
        $unique   = (int) ($r['nb_uniq_visitors'] ?? 0);
        $views    = (int) ($r['nb_actions'] ?? 0);
        $avgDur   = (int) ($r['avg_time_on_site'] ?? 0);

        // Matomo ne calcule pas les uniques pour period=range (option serveur
        // enable_processing_unique_visitors_range désactivée par défaut) : on agrège
        // jour par jour. Note : overcount possible (visiteur revenu plusieurs jours).
        // Le même détail donne le premier jour suivi : la conversion ne compte les
        // commandes qu'à partir de lui, sinon un suivi posé en cours de période
        // rapporterait toutes les commandes à une fraction des visites.
        $tracked = $from;
        if ($sessions > 0) {
            $daily = $this->callApi('VisitsSummary.get', array('period' => 'day', 'date' => $from . ',' . $to));
            $dailyUnique = 0;
            $first = null;
            if (is_array($daily)) {
                ksort($daily);
                foreach ($daily as $date => $day) {
                    if (!is_array($day) || empty($day['nb_visits'])) continue;
                    $dailyUnique += (int) ($day['nb_uniq_visitors'] ?? 0);
                    if ($first === null) $first = (string) $date;
                }
            }
            if ($unique === 0) $unique = $dailyUnique;
            if ($first !== null && $first > $from) $tracked = $first;
        }

        // Conversion : calculé côté CoolStats (orders / unique_visitors) pour cohérence avec les KPI dashboard.
        if (!class_exists('CoolStatsHelpers')) {
            require_once _PS_MODULE_DIR_ . 'coolstats/classes/CoolStatsHelpers.php';
        }
        $conv = CoolStatsHelpers::conversionRate($tracked, $to, $unique);

        return array(
            'unique_visitors'   => $unique,
            'sessions'          => $sessions,
            'page_views'        => $views,
            'pages_per_session' => $sessions > 0 ? round($views / $sessions, 1) : 0,
            'avg_duration_sec'  => $avgDur,
            'conversion_rate'   => $conv,
        );
    }

    public function getTopPages($from, $to, $limit = 5, array $context = array())
    {
        $r = $this->callApi('Actions.getPageTitles', array_merge(
            $this->periodParams($from, $to),
            array('filter_limit' => (int) $limit)
        ));
        $result = array();
        if (is_array($r)) {
            foreach ($r as $row) {
                if (!is_array($row)) continue;
                $result[] = array(
                    // Matomo renvoie ses libellés encodés en HTML : on les décode,
                    // l'échappement se fait à l'affichage dans le template (CST-01).
                    'label' => isset($row['label']) ? html_entity_decode((string) $row['label'], ENT_QUOTES, 'UTF-8') : '—',
                    'views' => (int) ($row['nb_hits'] ?? $row['nb_visits'] ?? 0),
                );
            }
        }
        return $result;
    }

    public function getTopSources($from, $to, $limit = 5, array $context = array())
    {
        // On combine direct/inconnu + top hostnames (cohérent avec l'UX historique).
        $result = array();

        // 1) Direct / inconnu via getReferrerType (l'ancien nom getRefererType
        //    n'existe plus dans Matomo 4 et suivants)
        $types = $this->callApi('Referrers.getReferrerType', array_merge(
            $this->periodParams($from, $to),
            array('filter_limit' => 10)
        ));
        $directHits = 0;
        if (is_array($types)) {
            foreach ($types as $row) {
                if (!is_array($row)) continue;
                $label = strtolower((string) ($row['label'] ?? ''));
                // Le segment ne dépend pas de la langue ; le libellé (« Entrées directes ») en repli.
                $segment = (string) ($row['segment'] ?? '');
                if (strpos($segment, 'referrerType==direct') !== false || strpos($label, 'direct') !== false) {
                    $directHits += (int) ($row['nb_visits'] ?? 0);
                }
            }
        }
        if ($directHits > 0) {
            $result[] = array('source' => 'Direct / Inconnu', 'hits' => $directHits);
        }

        // 2) Top sites référents (hostnames)
        $sites = $this->callApi('Referrers.getWebsites', array_merge(
            $this->periodParams($from, $to),
            array('filter_limit' => (int) $limit)
        ));
        if (is_array($sites)) {
            foreach ($sites as $row) {
                if (!is_array($row)) continue;
                $result[] = array(
                    'source' => html_entity_decode((string) ($row['label'] ?? '—'), ENT_QUOTES, 'UTF-8'),
                    'hits'   => (int) ($row['nb_visits'] ?? 0),
                );
            }
        }

        // 3) Search engines (cumulé)
        $search = $this->callApi('Referrers.getSearchEngines', array_merge(
            $this->periodParams($from, $to),
            array('filter_limit' => 10)
        ));
        if (is_array($search)) {
            foreach ($search as $row) {
                if (!is_array($row)) continue;
                $result[] = array(
                    'source' => html_entity_decode((string) ($row['label'] ?? '—'), ENT_QUOTES, 'UTF-8'),
                    'hits'   => (int) ($row['nb_visits'] ?? 0),
                );
            }
        }

        usort($result, function ($a, $b) { return $b['hits'] - $a['hits']; });
        return array_slice($result, 0, (int) $limit);
    }

    public function getDevices($from, $to, array $context = array())
    {
        $r = $this->callApi('DevicesDetection.getType', $this->periodParams($from, $to));
        $mobile = 0; $desktop = 0;
        if (is_array($r)) {
            foreach ($r as $row) {
                if (!is_array($row)) continue;
                // Le label est LOCALISÉ par Matomo (« Desktop » → « Ordinateur de bureau »
                // en FR), donc on identifie le desktop via le segment (`deviceType==desktop`)
                // ou le logo (`.../devices/desktop.png`), indépendants de la langue.
                // Le label reste un dernier recours.
                $label   = strtolower(isset($row['label'])   ? (string) $row['label']   : '');
                $segment = strtolower(isset($row['segment']) ? (string) $row['segment'] : '');
                $logo    = strtolower(isset($row['logo'])    ? (string) $row['logo']    : '');
                $visits = (int) ($row['nb_visits'] ?? 0);
                $isDesktop = (strpos($segment, 'desktop') !== false)
                          || (strpos($logo, 'desktop') !== false)
                          || (strpos($label, 'desktop') !== false);
                if ($isDesktop) {
                    $desktop += $visits;
                } elseif ($label !== '' || $segment !== '') {
                    // Tablet, smartphone, phablet, console, smarttv → "mobile/autre"
                    $mobile += $visits;
                }
            }
        }
        $total = $mobile + $desktop;
        return array(
            'mobile'      => $mobile,
            'desktop'     => $desktop,
            'mobile_pct'  => $total > 0 ? round(($mobile / $total) * 100, 1) : 0,
            'desktop_pct' => $total > 0 ? round(($desktop / $total) * 100, 1) : 0,
        );
    }

    public function getDiagnostic()
    {
        $cfg = $this->getConfig();
        $diag = array(
            'url'              => $cfg['url'] ?: null,
            'site_id'          => $cfg['site_id'] ?: null,
            'token_configured' => $cfg['token'] !== '',
        );
        // Tente un appel pour récupérer la version + le nom du site
        if ($this->isAvailable()) {
            $version = $this->callApi('API.getMatomoVersion', array());
            $site    = $this->callApi('SitesManager.getSiteFromId', array());
            $diag['matomo_version'] = is_array($version) && isset($version['value']) ? $version['value'] : null;
            $diag['site_name'] = is_array($site) && isset($site['name']) ? $site['name'] : null;
        }
        return $diag;
    }
}
