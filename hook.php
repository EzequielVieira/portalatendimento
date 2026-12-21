<?php

/**
 * O plugin não cria tabelas: o aviso do gestor fica na tabela de configuração do GLPI.
 *
 * @license GPL-3.0-or-later
 */

use Glpi\Cache\CacheManager;
use Glpi\Kernel\Kernel;
use GlpiPlugin\Portalatendimento\Settings;

function plugin_portalatendimento_install(): bool
{
    plugin_portalatendimento_reset_templates();
    return true;
}

function plugin_portalatendimento_uninstall(): bool
{
    Settings::forget();
    return true;
}

/**
 * Descarta as telas compiladas. O GLPI 11.0.6 não faz isso ao atualizar um plugin
 * (versões mais novas fazem), e as telas antigas continuariam aparecendo.
 */
function plugin_portalatendimento_reset_templates(): void
{
    $manager = new CacheManager();
    if (method_exists($manager, 'resetCompiledTemplates')) {
        $manager->resetCompiledTemplates();
        return;
    }
    $dir = Kernel::getCacheRootDir() . '/templates';
    foreach (glob($dir . '/*/*.php') ?: [] as $file) {
        @unlink($file);
    }
    foreach (glob($dir . '/*', GLOB_ONLYDIR) ?: [] as $folder) {
        @rmdir($folder);
    }
}
