<?php

namespace GlpiPlugin\Portalatendimento;

use Entity;
use Glpi\Form\ServiceCatalog\ServiceCatalog;
use Session;
use Ticket;

/**
 * Menu do portal, em todas as páginas de quem abre chamados. Esconder um item só o
 * tira do menu: a página continua existindo e os direitos de cada perfil não mudam.
 */
final class Menu
{
    /**
     * O menu fica com os itens do GLPI que o gestor não escondeu e ganha o botão "Abrir chamado", que leva ao
     * catálogo de serviços. Sem catálogo na entidade, ou sem direito de abrir chamado, não há botão.
     *
     * @param array<string, array<string, mixed>> $menu
     *
     * @return array<string, array<string, mixed>>
     */
    public static function redefine(array $menu): array
    {
        if (isset($menu['home'])) {
            $menu['home']['title'] = 'Início';
        }
        $url = self::openTicketUrl(false);
        if ($url !== null) {
            $menu = ['pa_abrir' => ['default' => $url, 'title' => 'Abrir chamado', 'icon' => 'pa-abrir-icone']] + $menu;
        }

        return array_diff_key($menu, array_flip(Settings::hidden()));
    }

    /** Endereço do "Abrir chamado", ou null quando a pessoa não pode usar o catálogo. */
    public static function openTicketUrl(bool $full = true): ?string
    {
        $entity = Entity::getById((int) Session::getActiveEntity());
        if (!$entity instanceof Entity || !$entity->isServiceCatalogEnabled() || !Session::haveRight(Ticket::$rightname, CREATE)) {
            return null;
        }

        return ServiceCatalog::getSearchURL($full);
    }
}
