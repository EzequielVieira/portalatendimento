<?php

/**
 * Aviso do Portal de Atendimento, aberto pela chave inglesa em Configurar > Plug-ins.
 *
 * @license GPL-3.0-or-later
 */

use Glpi\Application\View\TemplateRenderer;
use GlpiPlugin\Portalatendimento\Settings;

global $CFG_GLPI;

Session::checkRight('config', UPDATE);

$text = static fn(string $field): string => is_string($_POST[$field] ?? null) ? $_POST[$field] : '';

if (isset($_POST['remove'])) {
    Settings::save('', Settings::INFO, '');
    Session::addMessageAfterRedirect('Aviso removido.');
    Html::back();
}

if (isset($_POST['save'])) {
    $notice = Settings::save($text('notice_text'), $text('notice_level'), $text('notice_until'));
    $time   = strtotime($notice['until']);
    $until  = date('d/m/Y', $time) . ' às ' . date('H:i', $time);

    if ($notice['text'] === '') {
        Session::addMessageAfterRedirect('Nenhum aviso no portal.');
    } elseif (Settings::isExpired($notice['until'])) {
        Session::addMessageAfterRedirect("Aviso salvo, mas a validade ($until) já passou, então ele não aparece.", false, WARNING);
    } else {
        Session::addMessageAfterRedirect("Aviso salvo. Aparece até $until.");
    }
    Html::back();
}

$notice = Settings::notice();

Html::header('Portal de Atendimento', '', 'config', 'plugin');
TemplateRenderer::getInstance()->display('@portalatendimento/config.html.twig', [
    'action'     => $CFG_GLPI['root_doc'] . '/plugins/portalatendimento/front/config.php',
    'text'       => $notice['text'],
    'level'      => $notice['level'],
    'levels'     => Settings::LEVELS,
    'max_length' => Settings::MAX_LENGTH,
    'until'      => str_replace(' ', 'T', substr($notice['text'] !== '' ? $notice['until'] : Settings::endOfToday(), 0, 16)),
    'state'      => $notice['text'] === '' ? 'none' : (Settings::isExpired($notice['until']) ? 'expired' : 'live'),
]);
Html::footer();
