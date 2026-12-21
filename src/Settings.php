<?php

namespace GlpiPlugin\Portalatendimento;

use Config;
use DateTimeImmutable;

/**
 * O tema de cada entidade, o que o portal esconde e o aviso que o gestor publica em Configurar > Plug-ins > Portal de
 * Atendimento. Ficam na tabela de configuração do próprio GLPI; o plugin não tem tabelas.
 */
final class Settings
{
    private const CONTEXT = 'plugin:portalatendimento';
    private const KEYS    = ['notice_text', 'notice_level', 'notice_until'];
    private const THEMES  = 'entity_themes';
    private const HIDDEN  = 'hidden_items';

    /** Itens do menu que o gestor pode esconder. As chaves são as do menu do GLPI, menos a do botão. */
    public const MENU_ITEMS = [
        'pa_abrir'      => 'Botão Abrir chamado',
        'home'          => 'Início',
        'create_ticket' => 'Catálogo de serviços',
        'tickets'       => 'Chamados',
        'reservation'   => 'Reservas',
        'faq'           => 'FAQ',
        'plugins'       => 'Outros plug-ins',
    ];

    /** Partes da página inicial que o gestor pode esconder. */
    public const HOME_ITEMS = [
        'review'    => 'Solução para conferir',
        'ongoing'   => 'Chamados em andamento',
        'solved'    => 'Chamados solucionados',
        'reminders' => 'Lembretes para todos',
    ];

    /** Enquanto o gestor não escolhe, o menu fica com Início, Chamados e FAQ, além do botão. */
    private const HIDDEN_DEFAULT = ['create_ticket', 'reservation'];

    public const MAX_LENGTH = 280;

    public const INFO  = 'info';
    public const ALERT = 'alert';

    public const LEVELS = [
        self::INFO  => 'Informação',
        self::ALERT => 'Problema',
    ];

    /**
     * O que está gravado, válido ou vencido. A tela de configuração usa este.
     *
     * @return array{text: string, level: string, until: string}
     */
    public static function notice(): array
    {
        $values = Config::getConfigurationValues(self::CONTEXT, self::KEYS);
        $level  = (string) ($values['notice_level'] ?? '');

        return [
            'text'  => trim((string) ($values['notice_text'] ?? '')),
            'level' => isset(self::LEVELS[$level]) ? $level : self::INFO,
            'until' => (string) ($values['notice_until'] ?? ''),
        ];
    }

    /**
     * O aviso que deve aparecer agora, ou null.
     *
     * @return array{text: string, level: string, until: string}|null
     */
    public static function currentNotice(): ?array
    {
        $notice = self::notice();

        return $notice['text'] !== '' && $notice['until'] >= self::now() ? $notice : null;
    }

    /**
     * Grava o aviso. Sem data, ou com data inválida, ele vale até o fim do dia: um aviso
     * nunca fica no ar para sempre por esquecimento.
     *
     * @return array{text: string, level: string, until: string}
     */
    public static function save(string $text, string $level, string $until): array
    {
        $text = trim((string) preg_replace('/\n{3,}/', "\n\n", str_replace(["\r\n", "\r"], "\n", $text)));
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', substr($until, 0, 16));

        $notice = [
            'text'  => trim(mb_substr($text, 0, self::MAX_LENGTH)),
            'level' => isset(self::LEVELS[$level]) ? $level : self::INFO,
            'until' => $date ? $date->format('Y-m-d H:i:59') : self::endOfToday(),
        ];
        Config::setConfigurationValues(self::CONTEXT, [
            'notice_text'  => $notice['text'],
            'notice_level' => $notice['level'],
            'notice_until' => $notice['until'],
        ]);

        return $notice;
    }

    /** Apaga a configuração, ao desinstalar. */
    public static function forget(): void
    {
        (new Config())->deleteConfigurationValues(self::CONTEXT, [...self::KEYS, self::THEMES, self::HIDDEN]);
    }

    /**
     * O tema escolhido em cada entidade; as outras herdam.
     *
     * @return array<int, string>
     */
    public static function themes(): array
    {
        $json   = Config::getConfigurationValues(self::CONTEXT, [self::THEMES])[self::THEMES] ?? '';
        $themes = json_decode((string) $json, true);

        return is_array($themes) ? array_filter($themes, static fn($theme): bool => is_string($theme) && isset(Theme::LABELS[$theme])) : [];
    }

    /** Grava o tema de uma entidade. Com null, ela volta a herdar. */
    public static function saveTheme(int $entity, ?string $theme): void
    {
        $themes = self::themes();
        unset($themes[$entity]);
        if ($theme !== null) {
            $themes[$entity] = $theme;
        }
        Config::setConfigurationValues(self::CONTEXT, [self::THEMES => json_encode($themes, JSON_FORCE_OBJECT)]);
    }

    /**
     * O que está escondido no portal: chaves de MENU_ITEMS e HOME_ITEMS.
     *
     * @return list<string>
     */
    public static function hidden(): array
    {
        $json   = Config::getConfigurationValues(self::CONTEXT, [self::HIDDEN])[self::HIDDEN] ?? '';
        $hidden = json_decode((string) $json, true);

        return is_array($hidden) ? array_values(array_filter($hidden, 'is_string')) : self::HIDDEN_DEFAULT;
    }

    /**
     * Grava o que aparece no portal; o resto fica escondido.
     *
     * @param array<mixed> $shown
     */
    public static function saveShown(array $shown): void
    {
        $hidden = array_values(array_diff(array_keys(self::MENU_ITEMS + self::HOME_ITEMS), array_filter($shown, 'is_string')));
        Config::setConfigurationValues(self::CONTEXT, [self::HIDDEN => json_encode($hidden)]);
    }

    public static function isExpired(string $until): bool
    {
        return $until < self::now();
    }

    public static function endOfToday(): string
    {
        return substr(self::now(), 0, 10) . ' 23:59:59';
    }

    private static function now(): string
    {
        return (string) $_SESSION['glpi_currenttime'];
    }
}
