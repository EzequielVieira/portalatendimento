<?php

namespace GlpiPlugin\Portalatendimento;

use Entity;

/**
 * Tema do portal, escolhido por entidade em Configurar > Plug-ins > Portal de Atendimento. Uma
 * entidade sem escolha própria usa a da entidade acima; sem escolha nenhuma, vale o NovaRodovias.
 */
final class Theme
{
    public const PADRAO  = 'novarodovias';
    public const NOVA364 = 'nova364';
    public const NOVA381 = 'nova381';

    public const LABELS = [
        self::PADRAO  => 'NovaRodovias (padrão)',
        self::NOVA364 => 'Nova 364 (azul e verde)',
        self::NOVA381 => 'Nova 381 (laranja)',
    ];

    public static function forEntity(int $entity): string
    {
        $chosen = Settings::themes();
        if ($chosen === []) {
            return self::PADRAO;
        }

        $parents = self::parents($entity);
        for ($id = $entity; $id !== null; $id = $parents[$id] ?? null) {
            if (isset($chosen[$id])) {
                return $chosen[$id];
            }
        }

        return self::PADRAO;
    }

    /**
     * O desenho comum e, por cima, as cores do tema.
     *
     * @return list<string>
     */
    public static function css(string $theme): array
    {
        return ['nova.css', "$theme.css"];
    }

    /**
     * A entidade acima de cada uma, da pedida até a raiz.
     *
     * @return array<int, int|null>
     */
    private static function parents(int $entity): array
    {
        global $DB;

        $table   = Entity::getTable();
        $parents = [];
        $rows    = $DB->request([
            'SELECT' => ['id', 'entities_id'],
            'FROM'   => $table,
            'WHERE'  => ['id' => array_merge([$entity], array_values(getAncestorsOf($table, $entity)))],
        ]);
        foreach ($rows as $row) {
            $parents[(int) $row['id']] = $row['entities_id'] === null ? null : (int) $row['entities_id'];
        }

        return $parents;
    }
}
