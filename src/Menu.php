<?php

namespace GlpiPlugin\Portalatendimento;

/**
 * Menu do portal, em todas as páginas de quem abre chamados. Só tira os itens do menu: as páginas
 * continuam existindo e os direitos de cada perfil não mudam.
 */
final class Menu
{
    /** Catálogo de serviços e Reservas. */
    private const REMOVED = ['create_ticket', 'reservation'];

    /**
     * @param array<string, array<string, mixed>> $menu
     *
     * @return array<string, array<string, mixed>>
     */
    public static function simplify(array $menu): array
    {
        if (isset($menu['home'])) {
            $menu['home']['title'] = 'Início';
        }

        return array_diff_key($menu, array_flip(self::REMOVED));
    }
}
