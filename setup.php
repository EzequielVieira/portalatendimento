<?php

/**
 * Portal de Atendimento - plugin para GLPI 11
 *
 * Visual novo para o portal de quem abre chamados, com um tema por entidade, e aviso do gestor.
 *
 * @license GPL-3.0-or-later
 */

use Glpi\Plugin\Hooks;
use GlpiPlugin\Portalatendimento\Block;
use GlpiPlugin\Portalatendimento\Menu;
use GlpiPlugin\Portalatendimento\Theme;

define('PLUGIN_PORTALATENDIMENTO_VERSION', '1.1.0');
define('PLUGIN_PORTALATENDIMENTO_MIN_GLPI', '11.0.0');
define('PLUGIN_PORTALATENDIMENTO_MAX_GLPI', '11.0.99');

function plugin_version_portalatendimento(): array
{
    return [
        'name'         => 'Portal de Atendimento',
        'version'      => PLUGIN_PORTALATENDIMENTO_VERSION,
        'author'       => 'Portal de Atendimento contributors',
        'license'      => 'GPLv3+',
        'homepage'     => '',
        'requirements' => [
            'glpi' => [
                'min' => PLUGIN_PORTALATENDIMENTO_MIN_GLPI,
                'max' => PLUGIN_PORTALATENDIMENTO_MAX_GLPI,
            ],
            'php'  => ['min' => '8.2'],
        ],
    ];
}

function plugin_init_portalatendimento(): void
{
    global $PLUGIN_HOOKS;

    // Chave inglesa em Configurar > Plug-ins: tema de cada entidade e aviso do gestor.
    $PLUGIN_HOOKS[Hooks::CONFIG_PAGE]['portalatendimento'] = 'front/config.php';

    // Só a interface simplificada recebe o visual, o bloco e o menu. A tela dos técnicos usa o mesmo
    // gancho (display_central) e fica como está.
    if (Session::getCurrentInterface() === 'helpdesk') {
        $theme = Theme::forEntity((int) Session::getActiveEntity());

        $PLUGIN_HOOKS[Hooks::ADD_CSS]['portalatendimento']         = Theme::css($theme);
        $PLUGIN_HOOKS[Hooks::ADD_JAVASCRIPT]['portalatendimento']  = 'nova.js';
        $PLUGIN_HOOKS[Hooks::DISPLAY_CENTRAL]['portalatendimento'] = [Block::class, 'show'];
        $PLUGIN_HOOKS[Hooks::REDEFINE_MENUS]['portalatendimento']  = [Menu::class, 'redefine'];
    }
}
