<?php
/**
 * Plugin Name: Kuriér Calculator
 * Description: Калькулятор дохода курьера с шорткодом [yandex_calc] и страницей настроек.
 * Version: 1.0
 * Author: Kurier
 */

if (!defined('ABSPATH')) exit;

define('KC_VERSION', '1.0');
define('KC_PLUGIN_URL', plugin_dir_url(__FILE__));
define('KC_PLUGIN_DIR', plugin_dir_path(__FILE__));

class KurierCalculator {

    private static $instance = null;
    private $option_name = 'kc_cities_data';
    private $link_option = 'kc_cta_link';
    private $calc_url_option = 'kc_calc_url';
    private $ref_url_option = 'kc_refferal_url';
    private $parse_error = '';
    private $last_xlsx_error = '';
    private $last_shared_count = 0;
    private $last_shared_first = '';

    public static function instance() {
        if (null === self::$instance) self::$instance = new self();
        return self::$instance;
    }

    private function __construct() {
        register_activation_hook(__FILE__, [$this, 'activate']);
        add_action('init', [$this, 'init']);
    }

    public function activate() {
        if (!get_option($this->option_name)) {
            add_option($this->option_name, wp_json_encode($this->default_cities()), '', 'yes');
        }
        if (!get_option($this->link_option)) {
            add_option($this->link_option, '', '', 'yes');
        }
    }

    public function init() {
        add_shortcode('yandex_calc', [$this, 'render_shortcode']);
        if (is_admin()) {
            add_action('admin_menu', [$this, 'add_admin_menu']);
            add_action('admin_init', [$this, 'register_settings']);
            add_action('admin_enqueue_scripts', [$this, 'admin_scripts']);
            add_action('admin_post_kc_export', [$this, 'handle_export']);
            add_action('admin_post_kc_update_yandex', [$this, 'handle_update_yandex']);
        }
    }

    public function get_cities() {
        $defaults = $this->default_cities();
        $ref_map = [];
        foreach ($defaults as $d) {
            $ref_map[$d['city']] = $d['ref'];
        }

        $data = get_option($this->option_name);
        if (!empty($data)) {
            if (is_string($data)) {
                $decoded = json_decode($data, true);
            } elseif (is_array($data)) {
                $decoded = $data;
            }
            if (!empty($decoded) && is_array($decoded)) {
                foreach ($decoded as &$c) {
                    if (isset($c['city']) && isset($ref_map[$c['city']])) {
                        $c['ref'] = $ref_map[$c['city']];
                    } elseif (!isset($c['ref'])) {
                        $c['ref'] = 0;
                    }
                }
                return $decoded;
            }
        }
        return $defaults;
    }

    public function get_cta_link() {
        if (function_exists('yk_get_affiliate_url')) {
            $link = yk_get_affiliate_url();
            return is_string($link) ? $link : '';
        }
        return '';
    }

    public function get_calc_url() {
        $url = get_option($this->calc_url_option, '');
        return $url ?: 'https://lpc-ext.s3.yandex.net/Eda_courier_hiring/ru/calc.xlsx';
    }

    public function get_ref_url() {
        $url = get_option($this->ref_url_option, '');
        return $url ?: 'https://lpc-ext.s3.yandex.net/Eda_courier_hiring/ru/refferal.xlsx';
    }

    /**
     * Nominative -> prepositional/genitive forms for the 20 published city pages.
     * Used to build human-readable navigation phrases («о Москве», «на странице Москвы»).
     * If the ACF field `city_name_prepositional` is filled for a city, it wins for the
     * prepositional form; the genitive form comes from this map.
     */
    private $city_forms = array(
        'Москва'          => array('prep' => 'Москве',              'gen' => 'Москвы'),
        'Санкт-Петербург' => array('prep' => 'Санкт-Петербурге',    'gen' => 'Санкт-Петербурга'),
        'Краснодар'       => array('prep' => 'Краснодаре',          'gen' => 'Краснодара'),
        'Екатеринбург'    => array('prep' => 'Екатеринбурге',       'gen' => 'Екатеринбурга'),
        'Новосибирск'     => array('prep' => 'Новосибирске',        'gen' => 'Новосибирска'),
        'Нижний Новгород' => array('prep' => 'Нижнем Новгороде',    'gen' => 'Нижнего Новгорода'),
        'Казань'          => array('prep' => 'Казани',              'gen' => 'Казани'),
        'Самара'          => array('prep' => 'Самаре',              'gen' => 'Самары'),
        'Челябинск'       => array('prep' => 'Челябинске',          'gen' => 'Челябинска'),
        'Ростов-на-Дону'  => array('prep' => 'Ростове-на-Дону',     'gen' => 'Ростова-на-Дону'),
        'Уфа'             => array('prep' => 'Уфе',                 'gen' => 'Уфы'),
        'Воронеж'         => array('prep' => 'Воронеже',            'gen' => 'Воронежа'),
        'Волгоград'       => array('prep' => 'Волгограде',          'gen' => 'Волгограда'),
        'Пермь'           => array('prep' => 'Перми',               'gen' => 'Перми'),
        'Красноярск'      => array('prep' => 'Красноярске',         'gen' => 'Красноярска'),
        'Владивосток'     => array('prep' => 'Владивостоке',        'gen' => 'Владивостока'),
        'Хабаровск'       => array('prep' => 'Хабаровске',          'gen' => 'Хабаровска'),
        'Тюмень'          => array('prep' => 'Тюмени',              'gen' => 'Тюмени'),
        'Саратов'         => array('prep' => 'Саратове',            'gen' => 'Саратова'),
        'Тольятти'        => array('prep' => 'Тольятти',            'gen' => 'Тольятти'),
    );

    /**
     * Map of published yc_city pages: post_title => array(url, prep, gen).
     * `url` is a relative permalink path (static-export friendly, no AJAX/REST).
     * Titles that are not unique are skipped (no ambiguous links).
     */
    public function get_city_pages_map() {
        $map = array();
        $dupes = array();
        $posts = get_posts(array(
            'post_type'   => 'yc_city',
            'post_status' => 'publish',
            'numberposts' => -1,
            'orderby'     => 'ID',
            'order'       => 'ASC',
        ));
        foreach ($posts as $p) {
            $title = trim((string) $p->post_title);
            if ($title === '') continue;
            $url = get_permalink($p);
            if (!$url) continue;
            $path = function_exists('wp_make_link_relative') ? wp_make_link_relative($url) : $url;
            if (isset($map[$title])) { $dupes[$title] = true; continue; }
            $forms = isset($this->city_forms[$title]) ? $this->city_forms[$title] : array('prep' => '', 'gen' => '');
            $acf_prep = trim((string) get_post_meta($p->ID, 'city_name_prepositional', true));
            $prep = ($acf_prep !== '') ? $acf_prep : $forms['prep'];
            $map[$title] = array('url' => $path, 'prep' => $prep, 'gen' => $forms['gen']);
        }
        foreach (array_keys($dupes) as $t) { unset($map[$t]); }
        return $map;
    }

    public function handle_update_yandex() {
        if (!current_user_can('manage_options')) wp_die('Forbidden');
        check_admin_referer('kc_update_yandex', 'kc_update_yandex_nonce');

        require_once ABSPATH . 'wp-admin/includes/file.php';

        $calc_url = $this->get_calc_url();
        $ref_url  = $this->get_ref_url();

        if (empty($calc_url) || empty($ref_url)) {
            wp_redirect(add_query_arg('kc_error', urlencode('Не указан URL одного из файлов в полях выше'), wp_get_referer()));
            exit;
        }

        $calc_tmp = download_url($calc_url, 30);
        if (is_wp_error($calc_tmp)) {
            wp_redirect(add_query_arg('kc_error', urlencode('Ошибка загрузки calc.xlsx: ' . $calc_tmp->get_error_message()), wp_get_referer()));
            exit;
        }

        $ref_tmp = download_url($ref_url, 30);
        if (is_wp_error($ref_tmp)) {
            unlink($calc_tmp);
            wp_redirect(add_query_arg('kc_error', urlencode('Ошибка загрузки refferal.xlsx: ' . $ref_tmp->get_error_message()), wp_get_referer()));
            exit;
        }

        $calc_ok = $this->is_valid_xlsx($calc_tmp);
        $ref_ok  = $this->is_valid_xlsx($ref_tmp);

        if (!$calc_ok || !$ref_ok) {
            unlink($calc_tmp);
            unlink($ref_tmp);
            $parts = [];
            if (!$calc_ok) $parts[] = 'calc.xlsx (' . $this->last_xlsx_error . ')';
            if (!$ref_ok) $parts[] = 'refferal.xlsx (' . $this->last_xlsx_error . ')';
            wp_redirect(add_query_arg('kc_error', urlencode('Файл повреждён: ' . implode(', ', $parts)), wp_get_referer()));
            exit;
        }

        $calc_rows = $this->parse_xlsx($calc_tmp);
        $ref_rows  = $this->parse_xlsx($ref_tmp);

        unlink($calc_tmp);
        unlink($ref_tmp);

        if (empty($calc_rows)) {
            $err = $this->parse_error ?: 'неизвестная ошибка';
            wp_redirect(add_query_arg('kc_error', urlencode('calc.xlsx: ' . $err), wp_get_referer()));
            exit;
        }

        $ref_map = [];
        foreach ($ref_rows as $row) {
            if (!empty($row[0]) && isset($row[1])) {
                $ref_map[trim($row[0])] = (int)$row[1];
            }
        }

        $merged = [];
        $start = 0;
        if (!empty($calc_rows[0][0]) && is_string($calc_rows[0][0]) && preg_match('/[а-яё]/ui', $calc_rows[0][0])) {
            $start = 0;
        } else {
            $start = 1;
        }
        for ($i = $start; $i < count($calc_rows); $i++) {
            $row = $calc_rows[$i];
            $city = isset($row[0]) ? trim((string)$row[0]) : '';
            if (empty($city)) continue;
            $merged[] = [
                'city' => $city,
                'auto' => isset($row[1]) ? (int)$row[1] : 0,
                'velo' => isset($row[2]) ? (int)$row[2] : 0,
                'walk' => isset($row[3]) ? (int)$row[3] : 0,
                'ref'  => isset($ref_map[$city]) ? $ref_map[$city] : 0,
            ];
        }

        if (empty($merged)) {
            wp_redirect(add_query_arg('kc_error', urlencode('Нет данных после слияния'), wp_get_referer()));
            exit;
        }

        update_option($this->option_name, wp_json_encode($merged, JSON_UNESCAPED_UNICODE));

        $first_city = $merged[0]['city'] ?? '???';
        $diag_suffix = urlencode(' | shared=' . $this->last_shared_count . ' first="' . $this->last_shared_first . '" | город0="' . $first_city . '"');
        wp_redirect(add_query_arg('kc_updated', urlencode('Обновлено ' . count($merged) . ' городов') . $diag_suffix, wp_get_referer()));
        exit;
    }

    private function is_valid_xlsx($file_path) {
        if (!file_exists($file_path)) {
            $this->last_xlsx_error = 'файл не существует';
            return false;
        }
        if (filesize($file_path) < 1000) {
            $this->last_xlsx_error = 'слишком маленький (' . filesize($file_path) . ' байт)';
            return false;
        }
        $fh = fopen($file_path, 'r');
        $magic = fread($fh, 4);
        fclose($fh);
        if ($magic !== "PK\x03\x04") {
            $this->last_xlsx_error = 'не ZIP (первые байты: ' . bin2hex($magic) . ')';
            return false;
        }
        $this->last_xlsx_error = '';
        return true;
    }

    private function parse_xlsx($file_path) {
        $this->parse_error = '';

        if (class_exists('ZipArchive')) {
            $res = $this->parse_xlsx_ziparchive($file_path);
            if ($res !== null) return $res;
        }

        return $this->parse_xlsx_raw($file_path);
    }

    private function extract_xml_from_zip($file_path, $target_name) {
        $fh = fopen($file_path, 'rb');
        if (!$fh) return false;
        $size = filesize($file_path);
        $data = fread($fh, $size);
        fclose($fh);

        $eocd = strrpos($data, "PK\x05\x06");
        if ($eocd === false) {
            $this->parse_error = 'EOCD (PK\x05\x06) не найден';
            return false;
        }

        $cd_offset = unpack('V', substr($data, $eocd + 16, 4))[1];
        $cd_entries = unpack('v', substr($data, $eocd + 8, 2))[1];

        $target_cd_entry = null;
        $pos = $cd_offset;
        for ($i = 0; $i < $cd_entries; $i++) {
            if (substr($data, $pos, 4) !== "PK\x01\x02") break;
            $cd_info = unpack('vversion/vversionNeeded/vbitflag/vmethod/vmodTime/vmodDate/Vcrc/Vcompressed/Vuncompressed/vnameLen/vextraLen/vcommentLen/vdiskStart/vinternal/Vexternal/VlocalOffset', substr($data, $pos + 4, 42));
            $name = substr($data, $pos + 46, $cd_info['nameLen']);

            if ($name === $target_name) {
                $target_cd_entry = [
                    'method' => $cd_info['method'],
                    'compressed' => $cd_info['compressed'],
                ];
                break;
            }

            $pos += 46 + $cd_info['nameLen'] + $cd_info['extraLen'] + $cd_info['commentLen'];
        }

        if ($target_cd_entry === null) {
            $this->parse_error = "$target_name не найден в Central Directory";
            return false;
        }

        $pos = 0;
        while (($pos = strpos($data, "PK\x03\x04", $pos)) !== false) {
            $local = unpack('vversion/vbitflag/vmethod/vmodTime/vmodDate/Vcrc/Vcompressed/Vuncompressed/vnameLen/vextraLen', substr($data, $pos + 4, 26));
            $name_len = $local['nameLen'];
            $name = substr($data, $pos + 30, $name_len);

            if ($name === $target_name) {
                $file_start = $pos + 30 + $name_len + $local['extraLen'];
                $compressed = $target_cd_entry['compressed'];
                $method = $target_cd_entry['method'];
                $filedata = substr($data, $file_start, $compressed);

                if ($method == 0) return $filedata;
                if ($method == 8) {
                    if (function_exists('gzinflate')) {
                        $decoded = gzinflate($filedata);
                        if ($decoded !== false) return $decoded;
                    }
                    if (function_exists('gzuncompress')) {
                        $decoded = gzuncompress($filedata);
                        if ($decoded !== false) return $decoded;
                    }
                    $this->parse_error = "deflate: декомпрессия вернула false (размер={$compressed})";
                    return false;
                }
                $this->parse_error = "неизвестный метод сжатия: {$method}";
                return false;
            }

            $pos = $pos + 30 + $name_len + $local['extraLen'] +
                   ($local['compressed'] ?: $this->find_local_compressed_size($data, $pos + 30 + $name_len + $local['extraLen']));
        }

        $this->parse_error = "$target_name не найден в локальных заголовках";
        return false;
    }

    private function find_local_compressed_size($data, $start) {
        $next = strpos($data, "PK\x03\x04", $start);
        if ($next === false) $next = strpos($data, "PK\x01\x02", $start);
        if ($next === false) $next = strlen($data);
        return $next - $start;
    }

    private function parse_xlsx_raw($file_path) {
        $sheet_xml = $this->extract_xml_from_zip($file_path, 'xl/worksheets/sheet1.xml');
        if ($sheet_xml === false) {
            $this->parse_error = $this->parse_error ?: 'xl/worksheets/sheet1.xml не найден в ZIP';
            return [];
        }

        $ss_xml = $this->extract_xml_from_zip($file_path, 'xl/sharedStrings.xml');
        $shared = [];
        if ($ss_xml !== false) {
            $shared = $this->parse_xlsx_shared_strings($ss_xml);
        }

        // Fallback: если shared strings не распарсились (пустой массив или все строки пустые)
        if (empty($shared) || empty(array_filter($shared, 'strlen'))) {
            $defaults = $this->default_cities();
            $shared = array_column($defaults, 'city');
            $this->last_shared_count = count($shared);
            $this->last_shared_first = $shared[0] ?? '';
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($sheet_xml);
        if (!$xml) {
            $errs = libxml_get_errors();
            libxml_clear_errors();
            $msg = '';
            foreach ($errs as $e) $msg .= $e->message . ' ';
            $this->parse_error = 'simplexml: ' . $msg;
            return [];
        }

        return $this->parse_xlsx_rows($xml, $shared);
    }

    private function parse_xlsx_ziparchive($file_path) {
        $zip = new ZipArchive();
        if ($zip->open($file_path) !== true) {
            $this->parse_error = '';
            return null;
        }

        $shared = $this->parse_xlsx_shared_strings($zip->getFromName('xl/sharedStrings.xml'));
        $sheet_xml = $zip->getFromName('xl/worksheets/sheet1.xml');

        if ($sheet_xml === false) {
            $names = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $names[] = $zip->getNameIndex($i);
            }
            $zip->close();
            $this->parse_error = 'sheet1.xml не найден. Содержимое ZIP: ' . implode(', ', $names);
            return null;
        }

        $zip->close();

        // Fallback: если shared strings не распарсились (пустой массив или все строки пустые)
        if (empty($shared) || empty(array_filter($shared, 'strlen'))) {
            $defaults = $this->default_cities();
            $shared = array_column($defaults, 'city');
            $this->last_shared_count = count($shared);
            $this->last_shared_first = $shared[0] ?? '';
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($sheet_xml);
        if (!$xml) {
            $errs = libxml_get_errors();
            libxml_clear_errors();
            $msg = '';
            foreach ($errs as $e) $msg .= $e->message . ' ';
            $this->parse_error = 'simplexml: ' . $msg;
            return null;
        }

        return $this->parse_xlsx_rows($xml, $shared);
    }

    private function parse_xlsx_rows($xml, $shared) {
        $ns = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $sheet_data = $xml->children($ns)->sheetData;

        if (!isset($sheet_data->row)) {
            $xml->registerXPathNamespace('s', $ns);
            $nodes = $xml->xpath('//s:sheetData');
            if (!empty($nodes) && isset($nodes[0]->children($ns)->row)) {
                $sheet_data = $nodes[0];
            } else {
                $this->parse_error = 'sheetData/row не найден (ни children(), ни xpath)';
                return [];
            }
        }

        $rows = [];
        foreach ($sheet_data->row as $row) {
            $cells = [];
            foreach ($row->children($ns)->c as $cell) {
                $type = (string)$cell['t'];
                $val  = (string)$cell->children($ns)->v;
                $idx  = (int)$val;

                if ($type === 's' && $val !== '' && isset($shared[$idx])) {
                    $cells[] = $shared[$idx];
                } elseif ($type !== 'inline' && $type !== 'str' && $val !== '' && is_numeric($val) && isset($shared[$idx]) && $shared[$idx] !== '') {
                    $cells[] = $shared[$idx];
                } elseif ($type === 'inline') {
                    $is = $cell->children($ns)->is;
                    $cells[] = $is ? (string)$is->t : '';
                } elseif ($val !== '') {
                    $cells[] = $val;
                } else {
                    $cells[] = '';
                }
            }
            $rows[] = $cells;
        }

        return $rows;
    }

    private function parse_xlsx_shared_strings($ss_xml) {
        if ($ss_xml === false) return [];

        // Regex approach first — нет проблем с namespace, работает всегда
        $shared = [];
        if (preg_match_all('/<si>(.*?)<\/si>/s', $ss_xml, $si_matches)) {
            foreach ($si_matches[1] as $si_content) {
                if (preg_match_all('/<t[^>]*>(.*?)<\/t>/s', $si_content, $t_matches)) {
                    $text = trim(implode('', $t_matches[1]));
                    $shared[] = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
                } else {
                    $shared[] = '';
                }
            }
        }
        if (!empty($shared)) {
            $this->last_shared_count = count($shared);
            $this->last_shared_first = $shared[0] ?? '';
            return $shared;
        }

        // SimpleXML fallback (с namespace)
        libxml_use_internal_errors(true);
        $ss = simplexml_load_string($ss_xml);
        if (!$ss) {
            libxml_clear_errors();
            return [];
        }

        $ns = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        foreach ($ss->children($ns)->si as $si) {
            $t = $si->children($ns)->t;
            if ($t && (string)$t !== '') {
                $shared[] = (string)$t;
            } else {
                $parts = [];
                foreach ($si->children($ns)->r as $r) {
                    $rt = $r->children($ns)->t;
                    if ($rt) $parts[] = (string)$rt;
                }
                $shared[] = implode('', $parts);
            }
        }
        $this->last_shared_count = count($shared);
        $this->last_shared_first = $shared[0] ?? '';
        return $shared;
    }

    private function default_cities() {
        return [
            ['city' => 'Абакан', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 2000],
            ['city' => 'Адлер', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Аксай', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 40000],
            ['city' => 'Альметьевск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 1000],
            ['city' => 'Анапа', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Апрелевка', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 0],
            ['city' => 'Армавир', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Архангельск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 5000],
            ['city' => 'Астрахань', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 40000],
            ['city' => 'Балаково', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 1000],
            ['city' => 'Балашиха', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 12000],
            ['city' => 'Барнаул', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 12000],
            ['city' => 'Батайск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 20000],
            ['city' => 'Белгород', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 3000],
            ['city' => 'Бердск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Бийск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 5000],
            ['city' => 'Благовещенск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 22000],
            ['city' => 'Бронницы', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 40000],
            ['city' => 'Брянск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 13000],
            ['city' => 'Ватутинки', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 0],
            ['city' => 'Великий Новгород', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 10000],
            ['city' => 'Видное', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Владивосток', 'auto' => 695, 'velo' => 556, 'walk' => 445, 'ref' => 28000],
            ['city' => 'Владикавказ', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 12000],
            ['city' => 'Владимир', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 3000],
            ['city' => 'Волгоград', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 10000],
            ['city' => 'Волгодонск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 500],
            ['city' => 'Волжский', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 10000],
            ['city' => 'Вологда', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 10000],
            ['city' => 'Воронеж', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 25000],
            ['city' => 'Воскресенск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Всеволожск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Выборг', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 500],
            ['city' => 'Гатчина', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Геленджик', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 20000],
            ['city' => 'Дзержинск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 10000],
            ['city' => 'Дзержинский', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 25000],
            ['city' => 'Дмитров', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Долгопрудный', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 5000],
            ['city' => 'Домодедово', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Дубна', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Егорьевск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 500],
            ['city' => 'Екатеринбург', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 15000],
            ['city' => 'Елабуга', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 500],
            ['city' => 'Ессентуки', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Железнодорожный', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Жуковский', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 35000],
            ['city' => 'Звенигород', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 0],
            ['city' => 'Зеленоград', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 25000],
            ['city' => 'Зеленодольск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 500],
            ['city' => 'Иваново', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 5000],
            ['city' => 'Ивантеевка', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Ижевск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 8000],
            ['city' => 'Иркутск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 15000],
            ['city' => 'Истра', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Йошкар-Ола', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 1000],
            ['city' => 'Казань', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 40000],
            ['city' => 'Калининград', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 30000],
            ['city' => 'Калуга', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 6000],
            ['city' => 'Камышин', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 1000],
            ['city' => 'Кемерово', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 5000],
            ['city' => 'Кингисепп', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 7500],
            ['city' => 'Киров', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 4000],
            ['city' => 'Кисловодск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Клин', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Ковров', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 3000],
            ['city' => 'Коломна', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 13000],
            ['city' => 'Колпино', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 5000],
            ['city' => 'Комсомольск-на-Амуре', 'auto' => 695, 'velo' => 556, 'walk' => 445, 'ref' => 0],
            ['city' => 'Королев', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 15000],
            ['city' => 'Кострома', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 7000],
            ['city' => 'Котельники', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 25000],
            ['city' => 'Красная Поляна', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 15000],
            ['city' => 'Красногорск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 40000],
            ['city' => 'Краснодар', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 45000],
            ['city' => 'Красное Село', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 10000],
            ['city' => 'Красноярск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 8000],
            ['city' => 'Кудрово', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 30000],
            ['city' => 'Курган', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 5000],
            ['city' => 'Курск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 5000],
            ['city' => 'Липецк', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 3500],
            ['city' => 'Лобня', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Лыткарино', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Люберцы', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 25000],
            ['city' => 'Магнитогорск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 1000],
            ['city' => 'Майкоп', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Махачкала', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 500],
            ['city' => 'Миасс', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 500],
            ['city' => 'Минеральные Воды', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Михайловск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 0],
            ['city' => 'Можайск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Москва', 'auto' => 695, 'velo' => 556, 'walk' => 445, 'ref' => 40000],
            ['city' => 'Мурино', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 30000],
            ['city' => 'Мурманск', 'auto' => 695, 'velo' => 556, 'walk' => 445, 'ref' => 6000],
            ['city' => 'Муром', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 3000],
            ['city' => 'Мытищи', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Набережные Челны', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Нальчик', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 10000],
            ['city' => 'Наро-Фоминск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 15000],
            ['city' => 'Нахабино', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Нефтекамск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 500],
            ['city' => 'Нефтеюганск', 'auto' => 695, 'velo' => 556, 'walk' => 445, 'ref' => 0],
            ['city' => 'Нижневартовск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 500],
            ['city' => 'Нижнекамск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 1000],
            ['city' => 'Нижний Новгород', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Нижний Тагил', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 500],
            ['city' => 'Новая Рига', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 40000],
            ['city' => 'Новокузнецк', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 1000],
            ['city' => 'Новомосковск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 20000],
            ['city' => 'Новороссийск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 20000],
            ['city' => 'Новосибирск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 17000],
            ['city' => 'Новочебоксарск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 7000],
            ['city' => 'Новочеркасск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 17500],
            ['city' => 'Новый Уренгой', 'auto' => 695, 'velo' => 556, 'walk' => 445, 'ref' => 10000],
            ['city' => 'Ногинск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 500],
            ['city' => 'Обнинск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 25000],
            ['city' => 'Одинцово', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 30000],
            ['city' => 'Омск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 13000],
            ['city' => 'Орел', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 7000],
            ['city' => 'Оренбург', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 5000],
            ['city' => 'Орехово-Зуево', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 5000],
            ['city' => 'Павловский Посад', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 13000],
            ['city' => 'Пенза', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 5000],
            ['city' => 'Пермь', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 8000],
            ['city' => 'Петергоф', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 500],
            ['city' => 'Петрозаводск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 20000],
            ['city' => 'Подольск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Псков', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 6000],
            ['city' => 'Путилково', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 40000],
            ['city' => 'Пушкин', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 10000],
            ['city' => 'Пушкино', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 13000],
            ['city' => 'Пятигорск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 17500],
            ['city' => 'Раменское', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 5000],
            ['city' => 'Реутов', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Ростов-на-Дону', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 40000],
            ['city' => 'Рязань', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 13000],
            ['city' => 'Самара', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 17000],
            ['city' => 'Санкт-Петербург', 'auto' => 695, 'velo' => 556, 'walk' => 445, 'ref' => 30000],
            ['city' => 'Саранск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 3000],
            ['city' => 'Саратов', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Северодвинск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 5000],
            ['city' => 'Сергиев Посад', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 500],
            ['city' => 'Серпухов', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 15000],
            ['city' => 'Смоленск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Солнечногорск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 15000],
            ['city' => 'Сосновый Бор', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 8000],
            ['city' => 'Сочи', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Ставрополь', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Старый Оскол', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 3000],
            ['city' => 'Стерлитамак', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 500],
            ['city' => 'Ступино', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 12000],
            ['city' => 'Сургут', 'auto' => 695, 'velo' => 556, 'walk' => 445, 'ref' => 14000],
            ['city' => 'Сызрань', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 500],
            ['city' => 'Сыктывкар', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 500],
            ['city' => 'Таганрог', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 12500],
            ['city' => 'Тамбов', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 7000],
            ['city' => 'Тверь', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 8000],
            ['city' => 'Тобольск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 7000],
            ['city' => 'Тольятти', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 1000],
            ['city' => 'Томск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 12000],
            ['city' => 'Троицк', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Тула', 'auto' => 695, 'velo' => 556, 'walk' => 445, 'ref' => 14000],
            ['city' => 'Тюмень', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 4000],
            ['city' => 'Улан-Удэ', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 0],
            ['city' => 'Ульяновск', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 10000],
            ['city' => 'Уссурийск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 20000],
            ['city' => 'Уфа', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 15000],
            ['city' => 'Фрязино', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 20000],
            ['city' => 'Хабаровск', 'auto' => 695, 'velo' => 556, 'walk' => 445, 'ref' => 25000],
            ['city' => 'Ханты-Мансийск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 6000],
            ['city' => 'Химки', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 30000],
            ['city' => 'Чебоксары', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 7000],
            ['city' => 'Челябинск', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Череповец', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 5000],
            ['city' => 'Чехов', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 15000],
            ['city' => 'Чита', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 0],
            ['city' => 'Шахты', 'auto' => 417, 'velo' => 334, 'walk' => 278, 'ref' => 15000],
            ['city' => 'Шушары', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 30000],
            ['city' => 'Щелково', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 25000],
            ['city' => 'Щербинка', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 30000],
            ['city' => 'Электросталь', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 500],
            ['city' => 'Энгельс', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 10000],
            ['city' => 'Южное Бутово', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 40000],
            ['city' => 'Якутск', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 0],
            ['city' => 'Янино', 'auto' => 556, 'velo' => 445, 'walk' => 362, 'ref' => 30000],
            ['city' => 'Ярославль', 'auto' => 445, 'velo' => 362, 'walk' => 278, 'ref' => 3000],
        ];
    }

    public function render_shortcode($atts = []) {
        $atts = shortcode_atts(['city' => 'Москва', 'page_city' => ''], $atts, 'yandex_calc');
        $initial_city = trim((string) $atts['city']);
        if ($initial_city === '') $initial_city = 'Москва';
        $page_city = trim((string) $atts['page_city']);
        $cities = $this->get_cities();
        $cta_link = $this->get_cta_link();
        $cities_json = wp_json_encode($cities);
        $initial_city_json = wp_json_encode($initial_city);
        $page_city_json = wp_json_encode($page_city);
        $city_pages_json = wp_json_encode($this->get_city_pages_map(), JSON_UNESCAPED_UNICODE);

        ob_start();
        ?>
        <div id="calc-yandex-eda">
          <style>
            #calc-yandex-eda {
              --fs-title: 36px;
              --fs-label: 18px;
              --fs-income: 90px;
              --fs-explan: 14px;
              --fs-dropdown-options: 16px;
              --border-radius: 20px;
              --color-bg: #fff;
              --color-text: #230F0A;
              --color-surface: #F5F0EB;
              --color-white: #FFFAF5;
              --color-accent: #FFDE40;
              font-family: 'YS Text', 'Helvetica Neue', Arial, sans-serif;
              color: var(--color-text);
              max-width: 920px;
              margin: 0 auto;
            }
            #calc-yandex-eda * { box-sizing: border-box; margin: 0; padding: 0; }
            #calc-yandex-eda .calculator__wrapper {
              display: grid;
              grid-template-columns: 1fr 1fr;
              grid-template-areas: "income btns" "income sliders" "income ref";
              gap: 12px;
            }
            #calc-yandex-eda .calculator__top { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-start; }
            #calc-yandex-eda .dropdown { position: relative; flex: 1; min-width: 200px; }
            #calc-yandex-eda .dropdown__input {
              display: flex; align-items: center; justify-content: space-between;
              width: 100%; padding: 16px 20px; border-radius: var(--border-radius);
              background: var(--color-white); border: 1.5px solid transparent; cursor: pointer;
              font-family: 'YS Geo','Helvetica Neue',Arial,sans-serif; font-size: var(--fs-label);
              font-weight: 500; color: var(--color-text); transition: border-color 0.2s;
            }
            #calc-yandex-eda .dropdown__input--active { border-color: var(--color-accent); border-bottom-left-radius: 0; border-bottom-right-radius: 0; }
            #calc-yandex-eda .dropdown__input input {
              border: none; background: transparent; font-family: inherit; font-size: inherit;
              font-weight: inherit; color: inherit; width: 100%; outline: none;
            }
            #calc-yandex-eda .dropdown__arrow { transition: transform 0.2s; flex-shrink: 0; }
            #calc-yandex-eda .dropdown__arrow--active { transform: rotate(180deg); }
            #calc-yandex-eda .dropdown__options {
              position: absolute; top: 100%; left: 0; right: 0; display: none;
              grid-template-columns: 1fr 1fr; gap: 4px; max-height: 300px; overflow-y: auto;
              padding: 8px; border-radius: 0 0 var(--border-radius) var(--border-radius);
              background: var(--color-white); border: 1.5px solid var(--color-accent);
              border-top: none; z-index: 100; font-size: var(--fs-dropdown-options);
            }
            #calc-yandex-eda .dropdown__options--active { display: grid; }
            #calc-yandex-eda .dropdown__option { padding: 10px 14px; border-radius: 12px; cursor: pointer; transition: background 0.15s; font-weight: 400; }
            #calc-yandex-eda .dropdown__option:hover { background: var(--color-surface); }
            #calc-yandex-eda .transport-buttons { display: flex; gap: 8px; flex: 1; min-width: 280px; }
            #calc-yandex-eda .transport-button {
              display: flex; align-items: center; justify-content: center; gap: 8px;
              flex: 1; padding: 14px 16px; border-radius: var(--border-radius); border: none;
              background: var(--color-white); color: var(--color-text);
              font-family: 'YS Geo','Helvetica Neue',Arial,sans-serif; font-size: calc(var(--fs-label) - 2px);
              font-weight: 500; cursor: pointer; transition: background 0.2s, color 0.2s; white-space: nowrap;
            }
            #calc-yandex-eda .transport-button svg { width: 20px; height: 20px; flex-shrink: 0; }
            #calc-yandex-eda .transport-button.active { background: var(--color-text); color: var(--color-white); }
            #calc-yandex-eda .transport-button.active svg { color: var(--color-white); }
            #calc-yandex-eda .calculator__sliders {
              grid-area: sliders; display: flex; flex-direction: column; gap: 16px;
              padding: 24px; border-radius: var(--border-radius); background: var(--color-white);
            }
            #calc-yandex-eda .slider__text { font-family: 'YS Geo','Helvetica Neue',Arial,sans-serif; font-size: var(--fs-label); font-weight: 400; margin-bottom: 12px; }
            #calc-yandex-eda .slider__container { position: relative; height: 8px; background: #E0D8D0; border-radius: 4px; cursor: pointer; touch-action: none; }
            #calc-yandex-eda .slider__track { position: absolute; top: 0; left: 0; height: 100%; background: var(--color-text); border-radius: 4px; pointer-events: none; }
            #calc-yandex-eda .slider__track-bg { position: absolute; top: 0; left: 0; right: 0; height: 100%; background: #E0D8D0; border-radius: 4px; }
            #calc-yandex-eda .slider__thumb {
              position: absolute; top: 50%; transform: translate(-50%,-50%); width: 48px; height: 48px;
              display: flex; align-items: center; justify-content: center; border-radius: 50%;
              background: var(--color-white); border: 2px solid var(--color-text);
              font-family: 'YS Geo','Helvetica Neue',Arial,sans-serif; font-size: 18px;
              font-weight: 600; pointer-events: none; z-index: 2;
            }
            #calc-yandex-eda .slider__container--grabbing { cursor: grabbing; }
            #calc-yandex-eda .refferal-block {
              grid-area: ref; display: flex; align-items: center; justify-content: space-between;
              padding: 16px 24px; border-radius: var(--border-radius); background: var(--color-white);
            }
            #calc-yandex-eda .refferal-text-block { display: flex; flex-direction: column; gap: 6px; }
            #calc-yandex-eda .refferal-title { font-family: 'YS Geo','Helvetica Neue',Arial,sans-serif; font-weight: 500; font-size: 18px; opacity: 1; display: flex; align-items: center; gap: 6px; }
            #calc-yandex-eda .refferal-title .info { width: 16px; height: 16px; }
            #calc-yandex-eda .refferal-income { opacity: 1; font-size: 22px; font-weight: 600; }
            #calc-yandex-eda .refferal-buttons { display: flex; gap: 8px; border-radius: 17px; border: 1.2px solid rgba(35,15,10,0.7); }
            #calc-yandex-eda .refferal-count,
            #calc-yandex-eda .refferal-buttons button { display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: none; border: none; cursor: pointer; color: var(--color-text); }
            #calc-yandex-eda .refferal-buttons button svg { width: 18px; height: 18px; }
            #calc-yandex-eda .refferal-count { width: 30px; font-family: 'YS Geo','Helvetica Neue',Arial,sans-serif; font-weight: 500; font-size: 24px; cursor: default; }
            #calc-yandex-eda .refferal-block.disabled { opacity: 0.3; pointer-events: none; }
            #calc-yandex-eda .refferal-block.disabled .refferal-income { opacity: 0; }
            #calc-yandex-eda .income_text_container {
              grid-area: income; display: flex; flex-direction: column; justify-content: center;
              align-items: center; gap: 8px; padding: 72px 32px; border-radius: 48px;
              background: var(--color-surface); text-align: center;
              font-family: 'YS Geo','Helvetica Neue',Arial,sans-serif; font-size: 24px; font-weight: 500;
            }
            #calc-yandex-eda .income_text_container #income { font-size: var(--fs-income); font-weight: 800; line-height: 0.9; letter-spacing: -0.01em; }
            #calc-yandex-eda .income_text_container .calc-btn {
              margin-top: 32px; display: inline-flex; align-items: center; justify-content: center;
              height: 60px; padding: 0 48px; border-radius: 60px; background: var(--color-accent);
              color: var(--color-text); font-family: 'YS Text','Helvetica Neue',Arial,sans-serif;
              font-size: 20px; font-weight: 600; text-decoration: none; transition: transform 0.15s, box-shadow 0.15s;
            }
            #calc-yandex-eda .income_text_container .calc-btn:hover { transform: scale(1.03); box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
            #calc-yandex-eda .note-text { font-size: 14px; opacity: 0.5; margin-top: 8px; text-align: center; }
            #calc-yandex-eda .refferal-note { font-size: 14px; opacity: 0.7; margin-top: 12px; text-align: center; }
            #calc-yandex-eda .calc-city-nav { margin-top: 10px; text-align: center; font-size: 15px; line-height: 1.4; }
            #calc-yandex-eda .calc-city-nav__msg { display: block; opacity: 0.75; }
            #calc-yandex-eda .calc-city-nav__link { display: inline-block; margin-top: 6px; color: var(--color-text); font-weight: 600; text-decoration: underline; }
            #calc-yandex-eda .calc-city-nav [hidden] { display: none; }
            @media (max-width: 820px) {
              #calc-yandex-eda .calculator__wrapper { grid-template: auto / 1fr; grid-template-areas: "income" "btns" "sliders" "ref"; }
              #calc-yandex-eda .income_text_container { padding: 40px 24px; border-radius: 32px; }
              #calc-yandex-eda .income_text_container #income { font-size: 56px; }
              #calc-yandex-eda .income_text_container .calc-btn { display: none; }
              #calc-yandex-eda .calculator__top { flex-direction: column; }
              #calc-yandex-eda .transport-button { padding: 12px 12px; font-size: 15px; }
            }
            @media (max-width: 480px) {
              #calc-yandex-eda .transport-buttons { flex-direction: column; min-width: unset; }
              #calc-yandex-eda .dropdown__options { grid-template-columns: 1fr; }
              #calc-yandex-eda .calculator__sliders { padding: 16px; }
              #calc-yandex-eda .refferal-block { padding: 12px 16px; flex-wrap: wrap; gap: 12px; }
            }
          </style>

          <div class="calculator__wrapper">
            <div class="income_text_container">
              <span id="income">— ₽</span>
              <span>Расчёт за 4 недели (28 дней):</span>
              <?php if ('' !== $cta_link) : ?>
              <a class="calc-btn" href="<?php echo esc_url($cta_link); ?>" target="_blank" rel="nofollow sponsored noopener">стать курьером</a>
              <?php else : ?>
              <span class="calc-btn calc-btn--disabled" aria-disabled="true">стать курьером</span>
              <?php endif; ?>
            </div>

            <div class="calculator__top">
              <div class="dropdown" id="dropdown-city">
                <div class="dropdown__input" id="dropdown-city-input">
                  <input type="text" placeholder="<?php echo esc_attr( $initial_city ); ?>" id="dropdown-city-field" autocomplete="off" readonly />
                  <svg class="dropdown__arrow" width="14" height="8" viewBox="0 0 14 8" fill="none">
                    <path d="M1 1L7 7L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </div>
                <div class="dropdown__options" id="dropdown-city-options">
                  <div class="dropdown__options--left"></div>
                  <div class="dropdown__options--right"></div>
                </div>
              </div>

              <div class="transport-buttons">
                <button type="button" class="transport-button auto active" data-table-id="auto">
                  <svg viewBox="0 0 14 14" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M12.149 5.66478C12.2356 5.92301 12.3217 6.1798 12.402 6.41665C12.6852 7.25493 12.831 8.1335 12.8337 9.01832V12.8333H10.5003L9.917 11.6666H4.08366L3.50033 12.8333H1.167V8.95998C1.1662 8.04247 1.32001 7.13138 1.62199 6.26498C1.94866 5.26748 2.40949 3.93748 2.53199 3.68665C2.65635 3.43622 2.83505 3.2167 3.05506 3.04413C3.27506 2.87155 3.53082 2.75028 3.80366 2.68915C4.8533 2.45579 5.92507 2.33649 7.00033 2.33331C8.07665 2.34606 9.14843 2.47515 10.197 2.71832C10.4693 2.77907 10.7244 2.90025 10.9435 3.07291C11.1626 3.24557 11.3401 3.46529 11.4628 3.71581C11.5617 3.9136 11.8581 4.79728 12.149 5.66478ZM7.00033 3.49998C6.01935 3.50638 5.04175 3.61587 4.08366 3.82664C3.97458 3.84802 3.87195 3.89446 3.78388 3.96229C3.69581 4.03011 3.6247 4.11747 3.57616 4.21748C3.57316 4.22498 3.56436 4.25065 3.54688 4.30164C3.49645 4.44876 3.37375 4.8067 3.1095 5.54748C4.39342 5.31993 5.69674 5.22028 7.00033 5.24998C8.29984 5.21879 9.59925 5.31649 10.8795 5.54165C10.8029 5.32327 10.7377 5.13815 10.6827 4.98179L10.682 4.97996C10.4861 4.42349 10.4187 4.23184 10.4187 4.19998C10.372 4.10699 10.3055 4.02537 10.2238 3.96087C10.1422 3.89637 10.0474 3.85055 9.94616 3.82664C8.97862 3.61339 7.99109 3.50389 7.00033 3.49998ZM9.17761 7.84802C9.38521 7.67792 9.64625 7.58381 9.91699 7.58381H11.0837C11.1005 7.63059 11.1163 7.67768 11.1311 7.72506C11.2347 8.05674 11.2876 8.40244 11.2878 8.75048H8.75033C8.75033 8.44106 8.87324 8.14431 9.09203 7.92552C9.11938 7.89817 9.14795 7.87232 9.17761 7.84802ZM4.90862 7.92552C4.68983 7.70673 4.39308 7.58381 4.08366 7.58381H2.91699C2.78696 7.95909 2.71995 8.35331 2.71866 8.75048H5.25033C5.25033 8.44106 5.12741 8.14431 4.90862 7.92552Z" fill="currentColor"/></svg>
                  авто
                </button>
                <button type="button" class="transport-button velo" data-table-id="velo">
                  <svg viewBox="0 0 16 16" fill="none"><path d="M4.89775 1.10107C5.13312 0.902697 5.47494 0.90602 5.71574 1.09778L7.60742 2.60418C5.99282 3.8022 4.32053 6.19804 4.32053 6.19804L2.53412 4.76699C2.28138 4.56452 2.20874 4.20842 2.38167 3.93463C3.05199 2.87335 3.96025 1.8912 4.89775 1.10107Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M3.66699 15.3334C5.32385 15.3334 6.66699 13.9903 6.66699 12.3334C6.66699 10.6766 5.32385 9.33345 3.66699 9.33345C2.01014 9.33345 0.666992 10.6766 0.666992 12.3334C0.666992 13.9903 2.01014 15.3334 3.66699 15.3334ZM3.66699 14.0001C4.58747 14.0001 5.33366 13.2539 5.33366 12.3334C5.33366 11.413 4.58747 10.6668 3.66699 10.6668C2.74652 10.6668 2.00033 11.413 2.00033 12.3334C2.00033 13.2539 2.74652 14.0001 3.66699 14.0001Z" fill="currentColor"/><path d="M9.64271 7.39111L8.45609 6.39978C8.11199 6.77973 7.73293 7.24467 7.36563 7.78791L8.98886 8.9573C9.33866 9.20931 9.48758 9.65713 9.35835 10.0684L8.1187 14.0138C7.54913 14.0492 7.09668 13.5421 7.1967 12.9802L7.70865 10.1043L4.20886 8.37786L4.21036 8.37715L4.20415 8.37608C5.53806 5.26463 8.34612 3.21751 8.47333 3.12588L8.47543 3.11764L10.4704 6.25629L12.6052 6.96054C12.9657 7.07947 13.1131 7.5096 12.9014 7.82469L10.2084 7.62082C10.0005 7.60509 9.8027 7.52477 9.64271 7.39111Z" fill="currentColor"/><path d="M9.1822 2.10635C9.3006 1.7512 9.55523 1.45763 9.89008 1.29021C10.2249 1.1228 10.6126 1.09527 10.9677 1.21366C11.3229 1.33206 11.6165 1.58669 11.7839 1.92155C11.9513 2.2564 11.9788 2.64404 11.8604 2.99919C11.742 3.35434 11.4874 3.64792 11.1525 3.81533C10.8177 3.98274 10.43 4.01028 10.0749 3.89188C9.71974 3.77348 9.42617 3.51885 9.25875 3.184C9.09134 2.84915 9.06381 2.46151 9.1822 2.10635Z" fill="currentColor"/></svg>
                  вело
                </button>
                <button type="button" class="transport-button walk" data-table-id="walk">
                  <svg viewBox="0 0 16 16" fill="none"><path d="M3.88184 6.12292C4.8382 6.15976 6.3305 6.14323 7.80078 6.25281C7.99549 8.84148 7.23104 10.47 6.10059 11.5341L5.90039 12.9335C8.05609 11.565 9.04932 9.26868 8.80371 6.34851C10.178 6.51912 11.4139 6.84659 12.0176 7.49011C12.091 7.56847 12.1386 7.66243 12.167 7.76355C12.1873 7.78432 12.2058 7.80806 12.2197 7.83484C12.2279 7.85062 12.2354 7.87041 12.25 7.90906L13.6152 11.5341L13.6211 11.5487C13.9537 12.441 13.674 13.4461 12.9287 14.0389L12.917 14.0487L11.7412 11.536C11.5746 12.4351 11.3777 13.2535 11.1338 14.0468C9.44158 14.0468 6.47587 14.0009 5.7334 14.0009L5.90039 12.9335L2.43359 12.7343L3 8.46667L1.69922 7.90222L2.08691 7.16296C2.43464 6.499 3.1329 6.09417 3.88184 6.12292ZM12.958 1.68738C13.0212 2.15631 12.7589 2.6085 12.3203 2.78601L11.8701 2.96765C11.9835 3.20786 12.0488 3.47544 12.0488 3.75867C12.0487 4.78457 11.2173 5.61603 10.1914 5.61609C9.16543 5.61609 8.33314 4.78461 8.33301 3.75867C8.33301 2.73261 9.16535 1.90027 10.1914 1.90027C10.4485 1.90028 10.6933 1.95327 10.916 2.04773L12.958 1.68738Z" fill="currentColor"/></svg>
                  пеший
                </button>
              </div>
            </div>

            <div class="calculator__sliders">
              <div class="slider">
                <p class="slider__text">1–7 дней в неделю</p>
                <div class="slider__container" data-min="1" data-max="7" data-initial="6" data-counter="day">
                  <div class="slider__track-bg"></div>
                  <div class="slider__track"></div>
                  <div class="slider__thumb"><span id="day">6</span></div>
                </div>
              </div>
              <div class="slider">
                <p class="slider__text">1–12 часов в день</p>
                <div class="slider__container" data-min="1" data-max="12" data-initial="8" data-counter="hour">
                  <div class="slider__track-bg"></div>
                  <div class="slider__track"></div>
                  <div class="slider__thumb"><span id="hour">8</span></div>
                </div>
              </div>
            </div>

            <div class="refferal-block">
              <div class="refferal-text-block">
                <p class="refferal-title">
                  бонус за друзей
                  <svg class="info" viewBox="0 0 20 20">
                    <circle cx="10" cy="10" r="8.5" fill="none" stroke="currentColor" stroke-width="1.5" />
                    <path d="M10 8.3v5.1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    <circle cx="10" cy="5.8" r="1" fill="currentColor" />
                  </svg>
                </p>
                <p class="refferal-title refferal-income">+ 0 ₽</p>
              </div>
              <div class="refferal-buttons">
                <button class="minus-btn">
                  <svg viewBox="0 0 26 25" fill="none"><path d="M1.60156 12.0996H24.4594" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
                <p class="refferal-count">0</p>
                <button class="plus-btn">
                  <svg viewBox="0 0 26 27" fill="none"><path d="M13 1.5V13.5M13 25.5V13.5M13 13.5C8.31371 13.5 5.68629 13.5 1 13.5M13 13.5H25" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
              </div>
            </div>
          </div>

          <p class="refferal-note">Реферальный бонус не входит в основной расчёт. Возможность и условия его получения зависят от действующей программы — уточняйте их при оформлении.</p>

          <div class="calc-city-nav" aria-live="polite">
            <p class="calc-city-nav__msg" hidden></p>
            <a class="calc-city-nav__link" hidden></a>
          </div>

          <p class="note-text">* Расчёт приблизительный. Итоговый доход зависит от города, графика и загруженности.</p>

          <script>
          (function() {
            var tableData = <?php echo $cities_json; ?>;
            var initialCity = <?php echo $initial_city_json; ?>;
            var pageCity = <?php echo $page_city_json; ?>;
            var cityPages = <?php echo $city_pages_json; ?>;
            var root = document.getElementById('calc-yandex-eda');
            var state = {
              currentCity: 'Москва',
              currentData: tableData[0],
              currentTransport: 'auto',
              valueDays: 6,
              valueHours: 8,
              referralCount: 0
            };
            var incomeEl = root.querySelector('#income');
            var dayEl = root.querySelector('#day');
            var hourEl = root.querySelector('#hour');
            var dropdownInput = root.querySelector('#dropdown-city-input');
            var dropdownField = root.querySelector('#dropdown-city-field');
            var dropdownArrow = root.querySelector('.dropdown__arrow');
            var dropdownOptions = root.querySelector('#dropdown-city-options');
            var optionsLeft = dropdownOptions.querySelector('.dropdown__options--left');
            var optionsRight = dropdownOptions.querySelector('.dropdown__options--right');
            var transportBtns = root.querySelectorAll('.transport-button');
            var referralCount = root.querySelector('.refferal-count');
            var referralIncome = root.querySelector('.refferal-income');
            var referralBlock = root.querySelector('.refferal-block');
            var minusBtn = root.querySelector('.minus-btn');
            var plusBtn = root.querySelector('.plus-btn');

            function formatNumber(n) { return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' '); }

            function calcRef(auto) {
              if (auto >= 650) return 5000;
              if (auto >= 550) return 3000;
              if (auto >= 450) return 2000;
              return 1000;
            }
            function calculate() {
              var data = state.currentData;
              if (!data) return;
              var refReward = data.ref != null ? data.ref : calcRef(data.auto);
              if (refReward === 0) { referralBlock.classList.add('disabled'); }
              else { referralBlock.classList.remove('disabled'); }
              var base = data[state.currentTransport] * state.valueHours * state.valueDays * 4;
              var refTotal = refReward * state.referralCount;
              incomeEl.textContent = formatNumber(base) + ' ₽';
              referralIncome.textContent = '+ ' + formatNumber(refTotal) + ' ₽';
            }

            function updateCityNav() {
              var nav = root.querySelector('.calc-city-nav');
              if (!nav) return;
              var msgEl = nav.querySelector('.calc-city-nav__msg');
              var linkEl = nav.querySelector('.calc-city-nav__link');
              var sel = state.currentCity;
              var page = (typeof pageCity === 'string') ? pageCity : '';
              var noPageMsg = 'Для этого города пока нет отдельной страницы. Расчёт доступен.';
              var entry = (cityPages && Object.prototype.hasOwnProperty.call(cityPages, sel)) ? cityPages[sel] : null;
              var pageEntry = (page !== '' && cityPages && Object.prototype.hasOwnProperty.call(cityPages, page)) ? cityPages[page] : null;
              var selPrep = (entry && entry.prep) ? entry.prep : ('городе ' + sel);
              var selGen = (entry && entry.gen) ? entry.gen : ('города ' + sel);
              var pageGen = (pageEntry && pageEntry.gen) ? pageEntry.gen : (page !== '' ? ('города ' + page) : '');
              var mismatch = (page !== '' && sel !== page);
              if (entry && entry.url && (!mismatch && page !== '' && sel === page)) {
                msgEl.textContent = ''; msgEl.hidden = true;
                linkEl.textContent = ''; linkEl.removeAttribute('href'); linkEl.hidden = true;
                return;
              }
              if (entry && entry.url) {
                linkEl.textContent = 'Перейти к материалам о ' + selPrep;
                linkEl.setAttribute('href', entry.url);
                linkEl.hidden = false;
                if (mismatch) {
                  msgEl.textContent = 'Расчёт для ' + selGen + '. Вы сейчас на странице ' + pageGen + '.';
                  msgEl.hidden = false;
                } else {
                  msgEl.textContent = ''; msgEl.hidden = true;
                }
                return;
              }
              msgEl.textContent = mismatch
                ? 'Вы сейчас на странице ' + pageGen + '. ' + noPageMsg
                : noPageMsg;
              msgEl.hidden = false;
              linkEl.textContent = ''; linkEl.removeAttribute('href'); linkEl.hidden = true;
            }

            function renderCities(list) {
              optionsLeft.innerHTML = ''; optionsRight.innerHTML = '';
              if (!list.length) { dropdownOptions.classList.remove('dropdown__options--active'); return; }
              dropdownOptions.classList.add('dropdown__options--active');
              var half = Math.ceil(list.length / 2);
              for (var i = 0; i < list.length; i++) {
                var el = document.createElement('div');
                el.className = 'dropdown__option';
                el.textContent = list[i].city;
                (i < half ? optionsLeft : optionsRight).appendChild(el);
              }
            }

            function setCity(cityName) {
              var data = null;
              for (var i = 0; i < tableData.length; i++) {
                if (tableData[i].city === cityName) { data = tableData[i]; break; }
              }
              if (!data) return false;
              state.currentCity = cityName; state.currentData = data;
              dropdownField.placeholder = cityName; dropdownField.value = '';
              calculate();
              updateCityNav();
              return true;
            }

            function toggleDropdown(active) {
              dropdownInput.classList.toggle('dropdown__input--active', active);
              dropdownArrow.classList.toggle('dropdown__arrow--active', active);
              dropdownOptions.classList.toggle('dropdown__options--active', active);
              if (active) {
                dropdownField.placeholder = 'Найти город'; dropdownField.value = '';
                dropdownField.removeAttribute('readonly'); dropdownField.focus();
              } else {
                dropdownField.placeholder = state.currentCity; dropdownField.value = '';
                dropdownField.setAttribute('readonly', '');
              }
            }

            function setTransport(btn) {
              for (var i = 0; i < transportBtns.length; i++) {
                transportBtns[i].classList.toggle('active', transportBtns[i] === btn);
              }
              state.currentTransport = btn.getAttribute('data-table-id');
              calculate();
            }

            function changeReferral(delta) {
              var next = state.referralCount + delta;
              if (next < 0) return;
              state.referralCount = next;
              referralCount.textContent = next;
              calculate();
            }

            function initSliders() {
              var containers = root.querySelectorAll('.slider__container');
              for (var i = 0; i < containers.length; i++) {
                (function(container) {
                  var thumb = container.querySelector('.slider__thumb');
                  var track = container.querySelector('.slider__track');
                  var min = parseInt(container.getAttribute('data-min'), 10);
                  var max = parseInt(container.getAttribute('data-max'), 10);
                  var initial = parseInt(container.getAttribute('data-initial'), 10);
                  var counterId = container.getAttribute('data-counter');
                  var counter = container.querySelector('#' + counterId);
                  var dragging = false;
                  function setValue(clientX) {
                    var rect = container.getBoundingClientRect();
                    var ratio = (clientX - rect.left) / rect.width;
                    ratio = Math.min(1, Math.max(0, ratio));
                    var value = Math.round(min + ratio * (max - min));
                    var percent = ((value - min) / (max - min)) * 100;
                    counter.textContent = value; thumb.style.left = percent + '%'; track.style.width = percent + '%';
                    if (counterId === 'day') { state.valueDays = value; dayEl.textContent = value; }
                    if (counterId === 'hour') { state.valueHours = value; hourEl.textContent = value; }
                    calculate();
                  }
                  function start(e) { dragging = true; container.classList.add('slider__container--grabbing'); setValue(e.touches ? e.touches[0].clientX : e.clientX); }
                  function move(e) { if (!dragging) return; setValue(e.touches ? e.touches[0].clientX : e.clientX); }
                  function end() { dragging = false; container.classList.remove('slider__container--grabbing'); }
                  var pct = ((initial - min) / (max - min)) * 100;
                  thumb.style.left = pct + '%'; track.style.width = pct + '%'; counter.textContent = initial;
                  if (counterId === 'day') state.valueDays = initial;
                  if (counterId === 'hour') state.valueHours = initial;
                  if ('ontouchstart' in window) {
                    container.addEventListener('touchstart', start);
                    container.addEventListener('touchmove', move);
                    document.addEventListener('touchend', end);
                  } else {
                    container.addEventListener('mousedown', start);
                    document.addEventListener('mousemove', move);
                    document.addEventListener('mouseup', end);
                  }
                })(containers[i]);
              }
            }

            dropdownInput.addEventListener('click', function(e) {
              if (e.target.tagName === 'INPUT') return;
              if (dropdownInput.classList.contains('dropdown__input--active')) { toggleDropdown(false); }
              else { renderCities(tableData); toggleDropdown(true); }
            });
            dropdownField.addEventListener('focus', function() { renderCities(tableData); toggleDropdown(true); });
            dropdownField.addEventListener('input', function() {
              var query = this.value.toLowerCase().trim();
              var filtered = [];
              for (var i = 0; i < tableData.length; i++) {
                if (tableData[i].city.toLowerCase().startsWith(query)) filtered.push(tableData[i]);
              }
              renderCities(filtered);
            });
            dropdownOptions.addEventListener('click', function(e) {
              if (!e.target.classList.contains('dropdown__option')) return;
              setCity(e.target.textContent); toggleDropdown(false);
            });
            document.addEventListener('click', function(e) {
              if (!dropdownInput.contains(e.target) && !dropdownOptions.contains(e.target)) toggleDropdown(false);
            });
            for (var i = 0; i < transportBtns.length; i++) {
              transportBtns[i].addEventListener('click', function() { setTransport(this); });
            }
            minusBtn.addEventListener('click', function() { changeReferral(-1); });
            plusBtn.addEventListener('click', function() { changeReferral(1); });
            if (!initialCity || !setCity(initialCity)) { setCity('Москва'); }
            initSliders();
            calculate();
          })();
          </script>
        </div>
        <?php
        return ob_get_clean();
    }

    // ---- Admin ----
    public function add_admin_menu() {
        add_options_page(
            'Kuriér Calculator',
            'Kuriér Calculator',
            'manage_options',
            'kurier-calculator',
            [$this, 'admin_page']
        );
    }

    public function register_settings() {
        register_setting('kc_settings', $this->option_name, [
            'sanitize_callback' => [$this, 'sanitize_cities']
        ]);
        register_setting('kc_settings', $this->calc_url_option, [
            'sanitize_callback' => 'esc_url_raw'
        ]);
        register_setting('kc_settings', $this->ref_url_option, [
            'sanitize_callback' => 'esc_url_raw'
        ]);
    }

    public function sanitize_cities($input) {
        $decoded = json_decode($input, true);
        if (!is_array($decoded)) return get_option($this->option_name);
        return wp_json_encode($decoded, JSON_UNESCAPED_UNICODE);
    }

    public function admin_scripts($hook) {
        if ('settings_page_kurier-calculator' !== $hook) return;
        wp_add_inline_style('wp-admin', '
            .kc-admin-wrap { max-width: 1100px; }
            .kc-admin-field { margin: 16px 0; }
            .kc-admin-field label { display: block; font-weight: 600; margin-bottom: 4px; }
            .kc-admin-hint { color: #666; font-style: italic; margin-top: 8px; }
            .kc-update-form { margin-top: 8px; margin-bottom: 24px; }
        ');
    }

    public function admin_page() {
        if (!current_user_can('manage_options')) return;
        $cities = $this->get_cities();
        $calc_url = $this->get_calc_url();
        $ref_url = $this->get_ref_url();
        ?>
        <div class="wrap kc-admin-wrap">
            <h1>Kuriér Calculator</h1>

            <?php if (isset($_GET['kc_updated'])): ?>
                <div class="notice notice-success is-dismissible"><p><?php echo esc_html($_GET['kc_updated']); ?></p></div>
            <?php endif; ?>
            <?php if (isset($_GET['kc_error'])): ?>
                <div class="notice notice-error is-dismissible"><p><?php echo esc_html($_GET['kc_error']); ?></p></div>
            <?php endif; ?>

            <form method="post" action="options.php">
                <?php settings_fields('kc_settings'); ?>

                <h2>Ставки по городам</h2>
                <p>Всего городов: <?php echo count($cities); ?>. Данные хранятся в формате JSON.</p>
                <div class="kc-admin-field">
                    <textarea id="kc-cities-textarea" name="kc_cities_data" rows="12" style="width:100%;font-family:monospace;font-size:13px;"><?php echo esc_textarea(wp_json_encode($cities, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)); ?></textarea>
                </div>

                <p>
                    <button type="button" id="kc-paste-btn" class="button">📋 Вставить из таблицы (Excel/Google Sheets)</button>
                </p>
                <div id="kc-paste-area" style="display:none;margin-bottom:12px;">
                    <p style="margin-bottom:4px;">Скопируйте строки из таблицы (с заголовком или без, с табуляцией или запятыми):</p>
                    <textarea id="kc-paste-input" rows="8" style="width:100%;font-family:monospace;font-size:13px;" placeholder="город	auto	вело	пеший	реферальный&#10;Москва	695	556	445	5000&#10;..."></textarea>
                    <p style="margin-top:4px;">
                        <button type="button" id="kc-paste-parse" class="button button-primary">⟳ Преобразовать в JSON</button>
                        <span class="kc-paste-status" style="margin-left:8px;color:#666;"></span>
                    </p>
                </div>

                <h2>Автообновление с Яндекса</h2>
                <p>Укажите ссылки на XLSX-файлы с серверов Яндекса, затем нажмите «Обновить данные с Яндекса».</p>
                <div class="kc-admin-field">
                    <label for="kc-calc-url">URL calc.xlsx (ставки):</label>
                    <input type="url" id="kc-calc-url" name="kc_calc_url" value="<?php echo esc_attr($calc_url); ?>" size="80" />
                </div>
                <div class="kc-admin-field">
                    <label for="kc-ref-url">URL refferal.xlsx (реферальные бонусы):</label>
                    <input type="url" id="kc-ref-url" name="kc_refferal_url" value="<?php echo esc_attr($ref_url); ?>" size="80" />
                </div>

                <?php submit_button('Сохранить'); ?>
            </form>

            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="kc-update-form">
                <?php wp_nonce_field('kc_update_yandex', 'kc_update_yandex_nonce'); ?>
                <input type="hidden" name="action" value="kc_update_yandex" />
                <button type="submit" class="button button-primary" style="height:44px;font-size:15px;padding:0 32px;">
                    🔄 Обновить данные с Яндекса
                </button>
            </form>

            <hr />
            <h2>Ссылка CTA</h2>
            <p>Партнёрская ссылка настраивается в WordPress → Настройки → Партнёрская программа</p>

            <hr />
            <h2>Экспорт</h2>
            <p>Скачайте готовый HTML-файл и залейте на Netlify (или любой хостинг).</p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('kc_export', 'kc_export_nonce'); ?>
                <input type="hidden" name="action" value="kc_export" />
                <button type="submit" class="button button-primary" style="height:44px;font-size:15px;padding:0 32px;">
                    ⬇ Скачать calculator.html
                </button>
            </form>
        </div>

        <script>
        (function() {
            var pasteBtn = document.getElementById('kc-paste-btn');
            var pasteArea = document.getElementById('kc-paste-area');
            var pasteInput = document.getElementById('kc-paste-input');
            var parseBtn = document.getElementById('kc-paste-parse');
            var statusEl = document.querySelector('.kc-paste-status');
            var mainTextarea = document.getElementById('kc-cities-textarea');

            pasteBtn.addEventListener('click', function() {
                var visible = pasteArea.style.display !== 'none';
                pasteArea.style.display = visible ? 'none' : 'block';
                if (!visible) pasteInput.focus();
            });

            function detectSep(line) {
                var tabs = (line.match(/\t/g) || []).length;
                var commas = (line.match(/,/g) || []).length;
                var semis = (line.match(/;/g) || []).length;
                if (tabs >= commas && tabs >= semis) return '\t';
                if (semis >= commas) return ';';
                return ',';
            }

            function tryParseNum(v) {
                var clean = v.trim().replace(/\s+/g, '').replace(',', '.');
                var n = parseFloat(clean);
                return isNaN(n) ? v.trim() : Math.round(n);
            }

            parseBtn.addEventListener('click', function() {
                var raw = pasteInput.value.trim();
                if (!raw) { statusEl.textContent = 'Нет данных'; return; }

                var lines = raw.split(/\r?\n/).filter(function(l) { return l.trim(); });
                if (lines.length < 1) { statusEl.textContent = 'Нет строк'; return; }

                var sep = detectSep(lines[0]);
                var start = 0;
                var header = lines[0].split(sep).map(function(c) { return c.trim().toLowerCase(); });

                var hasHeader = false;
                var headerMap = { city: -1, auto: -1, velo: -1, walk: -1, ref: -1 };
                for (var k in headerMap) {
                    for (var i = 0; i < header.length; i++) {
                        var h = header[i];
                        if (h === k || h.indexOf(k) !== -1 || k.indexOf(h) !== -1) {
                            headerMap[k] = i;
                            hasHeader = true;
                        }
                    }
                }
                if (hasHeader) start = 1;

                function calcRef(auto) {
                    if (auto >= 650) return 5000;
                    if (auto >= 550) return 3000;
                    if (auto >= 450) return 2000;
                    return 1000;
                }

                var result = [];
                var errors = [];
                var hasRefCol = hasHeader ? (headerMap.ref >= 0) : (lines[0].split(sep).length > 4);
                for (var r = start; r < lines.length; r++) {
                    var cols = lines[r].split(sep).map(function(c) { return c.trim(); });
                    var entry = {};
                    if (hasHeader) {
                        entry.city = cols[headerMap.city] || '';
                        entry.auto = headerMap.auto >= 0 ? tryParseNum(cols[headerMap.auto]) : 0;
                        entry.velo = headerMap.velo >= 0 ? tryParseNum(cols[headerMap.velo]) : 0;
                        entry.walk = headerMap.walk >= 0 ? tryParseNum(cols[headerMap.walk]) : 0;
                        if (headerMap.ref >= 0) entry.ref = tryParseNum(cols[headerMap.ref]);
                    } else {
                        entry.city = cols[0] || '';
                        entry.auto = tryParseNum(cols[1] || 0);
                        entry.velo = tryParseNum(cols[2] || 0);
                        entry.walk = tryParseNum(cols[3] || 0);
                        if (hasRefCol) entry.ref = tryParseNum(cols[4]);
                    }
                    if (!entry.city) { errors.push('строка ' + (r + 1) + ': нет города'); continue; }
                    result.push(entry);
                }

                if (result.length === 0) {
                    statusEl.textContent = 'Не удалось распознать данные';
                    return;
                }

                mainTextarea.value = JSON.stringify(result, null, 2);
                var msg = '✓ ' + result.length + ' городов';
                if (errors.length) msg += ', ' + errors.length + ' пропущено';
                statusEl.textContent = msg;
                pasteArea.style.display = 'none';
                pasteInput.value = '';
            });
        })();
        </script>
        <?php
    }

    public function handle_export() {
        if (!current_user_can('manage_options')) wp_die('Forbidden');
        check_admin_referer('kc_export', 'kc_export_nonce');

        $cities = $this->get_cities();
        $cta_link = $this->get_cta_link();
        $cities_json = wp_json_encode($cities);

        if ('' !== $cta_link) {
            $cta_html = '<a class="calc-btn" href="' . esc_url($cta_link) . '" target="_blank" rel="nofollow sponsored noopener">стать курьером</a>';
        } else {
            $cta_html = '<span class="calc-btn calc-btn--disabled" aria-disabled="true">стать курьером</span>';
        }

        $html = '<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Калькулятор дохода курьера</title>
<style>
  body { margin: 0; padding: 40px 20px; background: #fff; display: flex; justify-content: center; }
</style>
</head>
<body>
<div id="calc-yandex-eda">
  <style>
    #calc-yandex-eda {
      --fs-title: 36px; --fs-label: 18px; --fs-income: 90px; --fs-explan: 14px; --fs-dropdown-options: 16px;
      --border-radius: 20px; --color-bg: #fff; --color-text: #230F0A; --color-surface: #F5F0EB;
      --color-white: #FFFAF5; --color-accent: #FFDE40;
      font-family: \'YS Text\',\'Helvetica Neue\',Arial,sans-serif; color: var(--color-text); max-width: 920px; margin: 0 auto;
    }
    #calc-yandex-eda * { box-sizing: border-box; margin: 0; padding: 0; }
    #calc-yandex-eda .calculator__wrapper { display: grid; grid-template-columns: 1fr 1fr; grid-template-areas: "income btns" "income sliders" "income ref"; gap: 12px; }
    #calc-yandex-eda .calculator__top { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-start; }
    #calc-yandex-eda .dropdown { position: relative; flex: 1; min-width: 200px; }
    #calc-yandex-eda .dropdown__input { display: flex; align-items: center; justify-content: space-between; width: 100%; padding: 16px 20px; border-radius: var(--border-radius); background: var(--color-white); border: 1.5px solid transparent; cursor: pointer; font-family: \'YS Geo\',\'Helvetica Neue\',Arial,sans-serif; font-size: var(--fs-label); font-weight: 500; color: var(--color-text); transition: border-color 0.2s; }
    #calc-yandex-eda .dropdown__input--active { border-color: var(--color-accent); border-bottom-left-radius: 0; border-bottom-right-radius: 0; }
    #calc-yandex-eda .dropdown__input input { border: none; background: transparent; font-family: inherit; font-size: inherit; font-weight: inherit; color: inherit; width: 100%; outline: none; }
    #calc-yandex-eda .dropdown__arrow { transition: transform 0.2s; flex-shrink: 0; }
    #calc-yandex-eda .dropdown__arrow--active { transform: rotate(180deg); }
    #calc-yandex-eda .dropdown__options { position: absolute; top: 100%; left: 0; right: 0; display: none; grid-template-columns: 1fr 1fr; gap: 4px; max-height: 300px; overflow-y: auto; padding: 8px; border-radius: 0 0 var(--border-radius) var(--border-radius); background: var(--color-white); border: 1.5px solid var(--color-accent); border-top: none; z-index: 100; font-size: var(--fs-dropdown-options); }
    #calc-yandex-eda .dropdown__options--active { display: grid; }
    #calc-yandex-eda .dropdown__option { padding: 10px 14px; border-radius: 12px; cursor: pointer; transition: background 0.15s; font-weight: 400; }
    #calc-yandex-eda .dropdown__option:hover { background: var(--color-surface); }
    #calc-yandex-eda .transport-buttons { display: flex; gap: 8px; flex: 1; min-width: 280px; }
    #calc-yandex-eda .transport-button { display: flex; align-items: center; justify-content: center; gap: 8px; flex: 1; padding: 14px 16px; border-radius: var(--border-radius); border: none; background: var(--color-white); color: var(--color-text); font-family: \'YS Geo\',\'Helvetica Neue\',Arial,sans-serif; font-size: calc(var(--fs-label) - 2px); font-weight: 500; cursor: pointer; transition: background 0.2s, color 0.2s; white-space: nowrap; }
    #calc-yandex-eda .transport-button svg { width: 20px; height: 20px; flex-shrink: 0; }
    #calc-yandex-eda .transport-button.active { background: var(--color-text); color: var(--color-white); }
    #calc-yandex-eda .transport-button.active svg { color: var(--color-white); }
    #calc-yandex-eda .calculator__sliders { grid-area: sliders; display: flex; flex-direction: column; gap: 16px; padding: 24px; border-radius: var(--border-radius); background: var(--color-white); }
    #calc-yandex-eda .slider__text { font-family: \'YS Geo\',\'Helvetica Neue\',Arial,sans-serif; font-size: var(--fs-label); font-weight: 400; margin-bottom: 12px; }
    #calc-yandex-eda .slider__container { position: relative; height: 8px; background: #E0D8D0; border-radius: 4px; cursor: pointer; touch-action: none; }
    #calc-yandex-eda .slider__track { position: absolute; top: 0; left: 0; height: 100%; background: var(--color-text); border-radius: 4px; pointer-events: none; }
    #calc-yandex-eda .slider__track-bg { position: absolute; top: 0; left: 0; right: 0; height: 100%; background: #E0D8D0; border-radius: 4px; }
    #calc-yandex-eda .slider__thumb { position: absolute; top: 50%; transform: translate(-50%,-50%); width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--color-white); border: 2px solid var(--color-text); font-family: \'YS Geo\',\'Helvetica Neue\',Arial,sans-serif; font-size: 18px; font-weight: 600; pointer-events: none; z-index: 2; }
    #calc-yandex-eda .slider__container--grabbing { cursor: grabbing; }
    #calc-yandex-eda .refferal-block { grid-area: ref; display: flex; align-items: center; justify-content: space-between; padding: 16px 24px; border-radius: var(--border-radius); background: var(--color-white); }
    #calc-yandex-eda .refferal-text-block { display: flex; flex-direction: column; gap: 6px; }
    #calc-yandex-eda .refferal-title { font-family: \'YS Geo\',\'Helvetica Neue\',Arial,sans-serif; font-weight: 500; font-size: 18px; opacity: 1; display: flex; align-items: center; gap: 6px; }
    #calc-yandex-eda .refferal-title .info { width: 16px; height: 16px; }
    #calc-yandex-eda .refferal-income { opacity: 1; font-size: 22px; font-weight: 600; }
    #calc-yandex-eda .refferal-buttons { display: flex; gap: 8px; border-radius: 17px; border: 1.2px solid rgba(35,15,10,0.7); }
    #calc-yandex-eda .refferal-count, #calc-yandex-eda .refferal-buttons button { display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: none; border: none; cursor: pointer; color: var(--color-text); }
    #calc-yandex-eda .refferal-buttons button svg { width: 18px; height: 18px; }
    #calc-yandex-eda .refferal-count { width: 30px; font-family: \'YS Geo\',\'Helvetica Neue\',Arial,sans-serif; font-weight: 500; font-size: 24px; cursor: default; }
    #calc-yandex-eda .refferal-block.disabled { opacity: 0.3; pointer-events: none; }
    #calc-yandex-eda .refferal-block.disabled .refferal-income { opacity: 0; }
    #calc-yandex-eda .income_text_container { grid-area: income; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 8px; padding: 72px 32px; border-radius: 48px; background: var(--color-surface); text-align: center; font-family: \'YS Geo\',\'Helvetica Neue\',Arial,sans-serif; font-size: 24px; font-weight: 500; }
    #calc-yandex-eda .income_text_container #income { font-size: var(--fs-income); font-weight: 800; line-height: 0.9; letter-spacing: -0.01em; }
    #calc-yandex-eda .income_text_container .calc-btn { margin-top: 32px; display: inline-flex; align-items: center; justify-content: center; height: 60px; padding: 0 48px; border-radius: 60px; background: var(--color-accent); color: var(--color-text); font-family: \'YS Text\',\'Helvetica Neue\',Arial,sans-serif; font-size: 20px; font-weight: 600; text-decoration: none; transition: transform 0.15s, box-shadow 0.15s; }
    #calc-yandex-eda .income_text_container .calc-btn:hover { transform: scale(1.03); box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
    #calc-yandex-eda .note-text { font-size: 14px; opacity: 0.5; margin-top: 8px; text-align: center; }
    @media (max-width: 820px) { #calc-yandex-eda .calculator__wrapper { grid-template: auto / 1fr; grid-template-areas: "income" "btns" "sliders" "ref"; } #calc-yandex-eda .income_text_container { padding: 40px 24px; border-radius: 32px; } #calc-yandex-eda .income_text_container #income { font-size: 56px; } #calc-yandex-eda .income_text_container .calc-btn { display: none; } #calc-yandex-eda .calculator__top { flex-direction: column; } #calc-yandex-eda .transport-button { padding: 12px 12px; font-size: 15px; } }
    @media (max-width: 480px) { #calc-yandex-eda .transport-buttons { flex-direction: column; min-width: unset; } #calc-yandex-eda .dropdown__options { grid-template-columns: 1fr; } #calc-yandex-eda .calculator__sliders { padding: 16px; } #calc-yandex-eda .refferal-block { padding: 12px 16px; flex-wrap: wrap; gap: 12px; } }
  </style>
  <div class="calculator__wrapper">
    <div class="income_text_container">
      <span id="income">215 000 ₽</span>
      <span>ваш доход в месяц:</span>
      ' . $cta_html . '
    </div>
    <div class="calculator__top">
      <div class="dropdown" id="dropdown-city">
        <div class="dropdown__input" id="dropdown-city-input">
          <input type="text" placeholder="Москва" id="dropdown-city-field" autocomplete="off" readonly />
          <svg class="dropdown__arrow" width="14" height="8" viewBox="0 0 14 8" fill="none"><path d="M1 1L7 7L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div class="dropdown__options" id="dropdown-city-options">
          <div class="dropdown__options--left"></div>
          <div class="dropdown__options--right"></div>
        </div>
      </div>
      <div class="transport-buttons">
        <button type="button" class="transport-button auto active" data-table-id="auto"><svg viewBox="0 0 14 14" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M12.149 5.66478C12.2356 5.92301 12.3217 6.1798 12.402 6.41665C12.6852 7.25493 12.831 8.1335 12.8337 9.01832V12.8333H10.5003L9.917 11.6666H4.08366L3.50033 12.8333H1.167V8.95998C1.1662 8.04247 1.32001 7.13138 1.62199 6.26498C1.94866 5.26748 2.40949 3.93748 2.53199 3.68665C2.65635 3.43622 2.83505 3.2167 3.05506 3.04413C3.27506 2.87155 3.53082 2.75028 3.80366 2.68915C4.8533 2.45579 5.92507 2.33649 7.00033 2.33331C8.07665 2.34606 9.14843 2.47515 10.197 2.71832C10.4693 2.77907 10.7244 2.90025 10.9435 3.07291C11.1626 3.24557 11.3401 3.46529 11.4628 3.71581C11.5617 3.9136 11.8581 4.79728 12.149 5.66478ZM7.00033 3.49998C6.01935 3.50638 5.04175 3.61587 4.08366 3.82664C3.97458 3.84802 3.87195 3.89446 3.78388 3.96229C3.69581 4.03011 3.6247 4.11747 3.57616 4.21748C3.57316 4.22498 3.56436 4.25065 3.54688 4.30164C3.49645 4.44876 3.37375 4.8067 3.1095 5.54748C4.39342 5.31993 5.69674 5.22028 7.00033 5.24998C8.29984 5.21879 9.59925 5.31649 10.8795 5.54165C10.8029 5.32327 10.7377 5.13815 10.6827 4.98179L10.682 4.97996C10.4861 4.42349 10.4187 4.23184 10.4187 4.19998C10.372 4.10699 10.3055 4.02537 10.2238 3.96087C10.1422 3.89637 10.0474 3.85055 9.94616 3.82664C8.97862 3.61339 7.99109 3.50389 7.00033 3.49998ZM9.17761 7.84802C9.38521 7.67792 9.64625 7.58381 9.91699 7.58381H11.0837C11.1005 7.63059 11.1163 7.67768 11.1311 7.72506C11.2347 8.05674 11.2876 8.40244 11.2878 8.75048H8.75033C8.75033 8.44106 8.87324 8.14431 9.09203 7.92552C9.11938 7.89817 9.14795 7.87232 9.17761 7.84802ZM4.90862 7.92552C4.68983 7.70673 4.39308 7.58381 4.08366 7.58381H2.91699C2.78696 7.95909 2.71995 8.35331 2.71866 8.75048H5.25033C5.25033 8.44106 5.12741 8.14431 4.90862 7.92552Z" fill="currentColor"/></svg> авто</button>
        <button type="button" class="transport-button velo" data-table-id="velo"><svg viewBox="0 0 16 16" fill="none"><path d="M4.89775 1.10107C5.13312 0.902697 5.47494 0.90602 5.71574 1.09778L7.60742 2.60418C5.99282 3.8022 4.32053 6.19804 4.32053 6.19804L2.53412 4.76699C2.28138 4.56452 2.20874 4.20842 2.38167 3.93463C3.05199 2.87335 3.96025 1.8912 4.89775 1.10107Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M3.66699 15.3334C5.32385 15.3334 6.66699 13.9903 6.66699 12.3334C6.66699 10.6766 5.32385 9.33345 3.66699 9.33345C2.01014 9.33345 0.666992 10.6766 0.666992 12.3334C0.666992 13.9903 2.01014 15.3334 3.66699 15.3334ZM3.66699 14.0001C4.58747 14.0001 5.33366 13.2539 5.33366 12.3334C5.33366 11.413 4.58747 10.6668 3.66699 10.6668C2.74652 10.6668 2.00033 11.413 2.00033 12.3334C2.00033 13.2539 2.74652 14.0001 3.66699 14.0001Z" fill="currentColor"/><path d="M9.64271 7.39111L8.45609 6.39978C8.11199 6.77973 7.73293 7.24467 7.36563 7.78791L8.98886 8.9573C9.33866 9.20931 9.48758 9.65713 9.35835 10.0684L8.1187 14.0138C7.54913 14.0492 7.09668 13.5421 7.1967 12.9802L7.70865 10.1043L4.20886 8.37786L4.21036 8.37715L4.20415 8.37608C5.53806 5.26463 8.34612 3.21751 8.47333 3.12588L8.47543 3.11764L10.4704 6.25629L12.6052 6.96054C12.9657 7.07947 13.1131 7.5096 12.9014 7.82469L10.2084 7.62082C10.0005 7.60509 9.8027 7.52477 9.64271 7.39111Z" fill="currentColor"/><path d="M9.1822 2.10635C9.3006 1.7512 9.55523 1.45763 9.89008 1.29021C10.2249 1.1228 10.6126 1.09527 10.9677 1.21366C11.3229 1.33206 11.6165 1.58669 11.7839 1.92155C11.9513 2.2564 11.9788 2.64404 11.8604 2.99919C11.742 3.35434 11.4874 3.64792 11.1525 3.81533C10.8177 3.98274 10.43 4.01028 10.0749 3.89188C9.71974 3.77348 9.42617 3.51885 9.25875 3.184C9.09134 2.84915 9.06381 2.46151 9.1822 2.10635Z" fill="currentColor"/></svg> вело</button>
        <button type="button" class="transport-button walk" data-table-id="walk"><svg viewBox="0 0 16 16" fill="none"><path d="M3.88184 6.12292C4.8382 6.15976 6.3305 6.14323 7.80078 6.25281C7.99549 8.84148 7.23104 10.47 6.10059 11.5341L5.90039 12.9335C8.05609 11.565 9.04932 9.26868 8.80371 6.34851C10.178 6.51912 11.4139 6.84659 12.0176 7.49011C12.091 7.56847 12.1386 7.66243 12.167 7.76355C12.1873 7.78432 12.2058 7.80806 12.2197 7.83484C12.2279 7.85062 12.2354 7.87041 12.25 7.90906L13.6152 11.5341L13.6211 11.5487C13.9537 12.441 13.674 13.4461 12.9287 14.0389L12.917 14.0487L11.7412 11.536C11.5746 12.4351 11.3777 13.2535 11.1338 14.0468C9.44158 14.0468 6.47587 14.0009 5.7334 14.0009L5.90039 12.9335L2.43359 12.7343L3 8.46667L1.69922 7.90222L2.08691 7.16296C2.43464 6.499 3.1329 6.09417 3.88184 6.12292ZM12.958 1.68738C13.0212 2.15631 12.7589 2.6085 12.3203 2.78601L11.8701 2.96765C11.9835 3.20786 12.0488 3.47544 12.0488 3.75867C12.0487 4.78457 11.2173 5.61603 10.1914 5.61609C9.16543 5.61609 8.33314 4.78461 8.33301 3.75867C8.33301 2.73261 9.16535 1.90027 10.1914 1.90027C10.4485 1.90028 10.6933 1.95327 10.916 2.04773L12.958 1.68738Z" fill="currentColor"/></svg> пеший</button>
      </div>
    </div>
    <div class="calculator__sliders">
      <div class="slider"><p class="slider__text">1–7 дней в неделю</p><div class="slider__container" data-min="1" data-max="7" data-initial="6" data-counter="day"><div class="slider__track-bg"></div><div class="slider__track"></div><div class="slider__thumb"><span id="day">6</span></div></div></div>
      <div class="slider"><p class="slider__text">1–12 часов в день</p><div class="slider__container" data-min="1" data-max="12" data-initial="8" data-counter="hour"><div class="slider__track-bg"></div><div class="slider__track"></div><div class="slider__thumb"><span id="hour">8</span></div></div></div>
    </div>
    <div class="refferal-block">
      <div class="refferal-text-block">
        <p class="refferal-title">бонус за друзей<svg class="info" viewBox="0 0 20 20"><circle cx="10" cy="10" r="8.5" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M10 8.3v5.1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="10" cy="5.8" r="1" fill="currentColor"/></svg></p>
        <p class="refferal-title refferal-income">+ 90 000 ₽</p>
      </div>
      <div class="refferal-buttons">
        <button class="minus-btn"><svg viewBox="0 0 26 25" fill="none"><path d="M1.60156 12.0996H24.4594" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
        <p class="refferal-count">1</p>
        <button class="plus-btn"><svg viewBox="0 0 26 27" fill="none"><path d="M13 1.5V13.5M13 25.5V13.5M13 13.5C8.31371 13.5 5.68629 13.5 1 13.5M13 13.5H25" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
      </div>
    </div>
  </div>
  <p class="note-text">* Расчёт приблизительный. Итоговый доход зависит от города, графика и загруженности.</p>
  <script>
  (function(){
    var tableData = ' . $cities_json . ';
    var root=document.getElementById("calc-yandex-eda");
    var state={currentCity:"Москва",currentData:tableData[0],currentTransport:"auto",valueDays:6,valueHours:8,referralCount:1};
    var incomeEl=root.querySelector("#income"),dayEl=root.querySelector("#day"),hourEl=root.querySelector("#hour");
    var dropdownInput=root.querySelector("#dropdown-city-input"),dropdownField=root.querySelector("#dropdown-city-field");
    var dropdownArrow=root.querySelector(".dropdown__arrow"),dropdownOptions=root.querySelector("#dropdown-city-options");
    var optionsLeft=dropdownOptions.querySelector(".dropdown__options--left"),optionsRight=dropdownOptions.querySelector(".dropdown__options--right");
    var transportBtns=root.querySelectorAll(".transport-button"),referralCount=root.querySelector(".refferal-count");
    var referralIncome=root.querySelector(".refferal-income"),referralBlock=root.querySelector(".refferal-block");
    var minusBtn=root.querySelector(".minus-btn"),plusBtn=root.querySelector(".plus-btn");
    function fn(n){return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g," ")}
    function crf(a){if(a>=650)return 5000;if(a>=550)return 3000;if(a>=450)return 2000;return 1000;}
    function calc(){
      var d=state.currentData;if(!d)return;
      var r=d.ref||crf(d.auto);if(r===0)referralBlock.classList.add("disabled");else referralBlock.classList.remove("disabled");
      var b=d[state.currentTransport]*state.valueHours*state.valueDays*4,rt=r*state.referralCount;
      incomeEl.textContent=fn(b+rt)+" ₽";referralIncome.textContent="+ "+fn(rt)+" ₽";
    }
    function rc(l){optionsLeft.innerHTML="";optionsRight.innerHTML="";
      if(!l.length){dropdownOptions.classList.remove("dropdown__options--active");return;}
      dropdownOptions.classList.add("dropdown__options--active");var h=Math.ceil(l.length/2);
      for(var i=0;i<l.length;i++){var e=document.createElement("div");e.className="dropdown__option";e.textContent=l[i].city;(i<h?optionsLeft:optionsRight).appendChild(e);}
    }
    function sc(n){var d=null;for(var i=0;i<tableData.length;i++){if(tableData[i].city===n){d=tableData[i];break;}}if(!d)return;state.currentCity=n;state.currentData=d;dropdownField.placeholder=n;dropdownField.value="";calc();}
    function td(a){dropdownInput.classList.toggle("dropdown__input--active",a);dropdownArrow.classList.toggle("dropdown__arrow--active",a);dropdownOptions.classList.toggle("dropdown__options--active",a);if(a){dropdownField.placeholder="Найти город";dropdownField.value="";dropdownField.removeAttribute("readonly");dropdownField.focus();}else{dropdownField.placeholder=state.currentCity;dropdownField.value="";dropdownField.setAttribute("readonly","");}}
    function st(b){for(var i=0;i<transportBtns.length;i++)transportBtns[i].classList.toggle("active",transportBtns[i]===b);state.currentTransport=b.getAttribute("data-table-id");calc();}
    function cr(d){var n=state.referralCount+d;if(n<0)return;state.referralCount=n;referralCount.textContent=n;calc();}
    function is(){var c=root.querySelectorAll(".slider__container");for(var i=0;i<c.length;i++){(function(ct){var tb=ct.querySelector(".slider__thumb"),tk=ct.querySelector(".slider__track"),mi=parseInt(ct.getAttribute("data-min"),10),ma=parseInt(ct.getAttribute("data-max"),10),in_=parseInt(ct.getAttribute("data-initial"),10),ci=ct.getAttribute("data-counter"),co=ct.querySelector("#"+ci),dr=false;function sv(cx){var r=ct.getBoundingClientRect(),ra=(cx-r.left)/r.width;ra=Math.min(1,Math.max(0,ra));var v=Math.round(mi+ra*(ma-mi)),p=((v-mi)/(ma-mi))*100;co.textContent=v;tb.style.left=p+"%";tk.style.width=p+"%";if(ci==="day"){state.valueDays=v;dayEl.textContent=v;}if(ci==="hour"){state.valueHours=v;hourEl.textContent=v;}calc();}function st_(e){dr=true;ct.classList.add("slider__container--grabbing");sv(e.touches?e.touches[0].clientX:e.clientX);}function mv(e){if(!dr)return;sv(e.touches?e.touches[0].clientX:e.clientX);}function en(){dr=false;ct.classList.remove("slider__container--grabbing");}var p=((in_-mi)/(ma-mi))*100;tb.style.left=p+"%";tk.style.width=p+"%";co.textContent=in_;if(ci==="day")state.valueDays=in_;if(ci==="hour")state.valueHours=in_;if("ontouchstart"in window){ct.addEventListener("touchstart",st_);ct.addEventListener("touchmove",mv);document.addEventListener("touchend",en);}else{ct.addEventListener("mousedown",st_);document.addEventListener("mousemove",mv);document.addEventListener("mouseup",en);}})(c[i]);}}
    dropdownInput.addEventListener("click",function(e){if(e.target.tagName==="INPUT")return;if(dropdownInput.classList.contains("dropdown__input--active"))td(false);else{rc(tableData);td(true);}});
    dropdownField.addEventListener("focus",function(){rc(tableData);td(true);});
    dropdownField.addEventListener("input",function(){var q=this.value.toLowerCase().trim(),f=[];for(var i=0;i<tableData.length;i++){if(tableData[i].city.toLowerCase().startsWith(q))f.push(tableData[i]);}rc(f);});
    dropdownOptions.addEventListener("click",function(e){if(!e.target.classList.contains("dropdown__option"))return;sc(e.target.textContent);td(false);});
    document.addEventListener("click",function(e){if(!dropdownInput.contains(e.target)&&!dropdownOptions.contains(e.target))td(false);});
    for(var i=0;i<transportBtns.length;i++)transportBtns[i].addEventListener("click",function(){st(this);});
    minusBtn.addEventListener("click",function(){cr(-1);});plusBtn.addEventListener("click",function(){cr(1);});
    sc("Москва");is();calc();
  })();
  </script>
</div>
</body>
</html>';

        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="calculator.html"');
        echo $html;
        exit;
    }
}

KurierCalculator::instance();
