<?php
/**
 * AstraJSON Data Loader
 * Responsible for fetching and parsing data.json
 */

function get_astra_data() {
    $json_path = get_template_directory() . '/data.json';
    
    // Fallback for non-WP environments (local testing)
    if (!function_exists('get_template_directory')) {
        $json_path = dirname(__DIR__) . '/data.json';
    }

    if (!file_exists($json_path)) {
        return false;
    }

    $json_content = file_get_contents($json_path);
    return json_decode($json_content, true);
}
