<?php

namespace GlpiPlugin\Portalatendimento;

use Config;
use DateTimeImmutable;

/**
 * O aviso que o gestor publica em Configurar > Plug-ins > Portal de Atendimento. Fica na
 * tabela de configuração do próprio GLPI; o plugin não tem tabelas.
 */
final class Settings
{
    private const CONTEXT = 'plugin:portalatendimento';
    private const KEYS    = ['notice_text', 'notice_level', 'notice_until'];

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
        (new Config())->deleteConfigurationValues(self::CONTEXT, self::KEYS);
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
