<?php

/**
 * Tema de cada entidade, itens do portal e aviso do Portal de Atendimento, abertos pela chave inglesa em Configurar > Plug-ins.
 *
 * @license GPL-3.0-or-later
 */

use Glpi\Application\View\TemplateRenderer;
use GlpiPlugin\Portalatendimento\Settings;
use GlpiPlugin\Portalatendimento\Theme;

global $CFG_GLPI;

Session::checkRight('config', UPDATE);

$text = static fn(string $field): string => is_string($_POST[$field] ?? null) ? $_POST[$field] : '';

if (isset($_POST['save_theme'])) {
    $entity = Entity::getById((int) $text('entities_id'));
    $theme  = $text('theme');
    if (!is_numeric($text('entities_id')) || !$entity instanceof Entity || !isset(Theme::LABELS[$theme])) {
        Session::addMessageAfterRedirect('Escolha a entidade e o tema.', false, ERROR);
    } else {
        Settings::saveTheme($entity->getID(), $theme);
        Session::addMessageAfterRedirect(htmlescape(sprintf('%s agora usa o tema %s.', $entity->fields['completename'], Theme::LABELS[$theme])));
    }
    Html::back();
}

if (isset($_POST['remove_theme'])) {
    Settings::saveTheme((int) $text('remove_theme'), null);
    Session::addMessageAfterRedirect('Escolha removida. A entidade volta a usar o tema da entidade acima.');
    Html::back();
}

if (isset($_POST['save_shown'])) {
    Settings::saveShown(is_array($_POST['shown'] ?? null) ? $_POST['shown'] : []);
    Session::addMessageAfterRedirect('Itens do portal salvos.');
    Html::back();
}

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

$themes = [];
foreach (Settings::themes() as $id => $theme) {
    $entity   = Entity::getById($id);
    $themes[] = [
        'id'     => $id,
        'entity' => $entity instanceof Entity ? $entity->fields['completename'] : "Entidade $id (excluída)",
        'theme'  => Theme::LABELS[$theme],
    ];
}
usort($themes, static fn(array $a, array $b): int => strnatcasecmp($a['entity'], $b['entity']));

Html::header('Portal de Atendimento', '', 'config', 'plugin');
TemplateRenderer::getInstance()->display('@portalatendimento/config.html.twig', [
    'action'     => $CFG_GLPI['root_doc'] . '/plugins/portalatendimento/front/config.php',
    'themes'     => $themes,
    'options'    => Theme::LABELS,
    'default'    => Theme::LABELS[Theme::PADRAO],
    'groups'     => ['Menu' => Settings::MENU_ITEMS, 'Página inicial' => Settings::HOME_ITEMS],
    'hidden'     => Settings::hidden(),
    'text'       => $notice['text'],
    'level'      => $notice['level'],
    'levels'     => Settings::LEVELS,
    'max_length' => Settings::MAX_LENGTH,
    'until'      => str_replace(' ', 'T', substr($notice['text'] !== '' ? $notice['until'] : Settings::endOfToday(), 0, 16)),
    'state'      => $notice['text'] === '' ? 'none' : (Settings::isExpired($notice['until']) ? 'expired' : 'live'),
]);
Html::footer();
