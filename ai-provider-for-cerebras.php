<?php

/**
 * Plugin Name: AI Provider for Cerebras
 * Plugin URI: https://github.com/itzmekhokan/ai-provider-for-cerebras
 * Description: AI Provider for Cerebras for the WordPress AI Client.
 * Requires at least: 6.9
 * Requires PHP: 7.4
 * Version: 1.0.0
 * Author: Khokan Sardar
 * Author URI: https://profiles.wordpress.org/khokansardar/
 * License: GPL-2.0-or-later
 * License URI: https://spdx.org/licenses/GPL-2.0-or-later.html
 * Text Domain: ai-provider-for-cerebras
 *
 * @package WordPress\CerebrasAiProvider
 */

declare(strict_types=1);

namespace WordPress\CerebrasAiProvider;

use WordPress\AiClient\AiClient;
use WordPress\CerebrasAiProvider\Provider\CerebrasProvider;

if (!defined('ABSPATH')) {
    return;
}

require_once __DIR__ . '/src/autoload.php';

/**
 * Registers the AI Provider for Cerebras with the AI Client.
 *
 * @since 1.0.0
 *
 * @return void
 */
function register_provider(): void
{
    if (!class_exists(AiClient::class)) {
        return;
    }

    $registry = AiClient::defaultRegistry();

    if ($registry->hasProvider(CerebrasProvider::class)) {
        return;
    }

    $registry->registerProvider(CerebrasProvider::class);
}

add_action('init', __NAMESPACE__ . '\\register_provider', 5);
