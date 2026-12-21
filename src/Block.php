<?php

namespace GlpiPlugin\Portalatendimento;

use Entity;
use Glpi\Application\View\TemplateRenderer;
use Session;
use Throwable;

/**
 * O que o plugin acrescenta à página inicial: aviso do gestor, título com o nome da pessoa e rótulo
 * da busca. O resto é do GLPI, vestido pelo portal.css, que só age quando este bloco existe.
 */
final class Block
{
    public static function show(): void
    {
        global $PHPLOGGER;

        // Um erro aqui derrubaria a página inteira. Sem o bloco, fica a página original do GLPI.
        try {
            echo TemplateRenderer::getInstance()->render('@portalatendimento/block.html.twig', self::data());
        } catch (Throwable $e) {
            $PHPLOGGER->error('Portal de Atendimento: ' . $e->getMessage(), ['exception' => $e]);
        }
    }

    /** @return array<string, mixed> */
    private static function data(): array
    {
        $firstname = trim((string) ($_SESSION['glpifirstname'] ?? ''));
        $fullname  = trim($firstname . ' ' . trim((string) ($_SESSION['glpirealname'] ?? '')));
        $entity    = Entity::getById(Session::getActiveEntity());

        return [
            'fullname'   => $fullname !== '' ? $fullname : (string) ($_SESSION['glpiname'] ?? ''),
            'firstname'  => $firstname,
            'title'      => self::title($entity, $firstname),
            'has_search' => $entity->isHelpdeskSearchBarEnabled(),
            'notice'     => self::notice(),
        ];
    }

    /** O título padrão do GLPI ganha o nome da pessoa; um título escrito na entidade é mantido. */
    private static function title(Entity $entity, string $firstname): string
    {
        if ($entity->getHelpdeskHomeTitle() !== $entity->getDefaultHelpdeskHomeTitle()) {
            return '';
        }

        return $firstname === '' ? 'Como podemos ajudar?' : "Como podemos ajudar, $firstname?";
    }

    /** @return array{text: string, alert: bool, label: string}|null */
    private static function notice(): ?array
    {
        $notice = Settings::currentNotice();
        if ($notice === null) {
            return null;
        }
        $alert = $notice['level'] === Settings::ALERT;

        return ['text' => $notice['text'], 'alert' => $alert, 'label' => $alert ? 'Problema' : 'Aviso'];
    }
}
