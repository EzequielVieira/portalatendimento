<?php

namespace GlpiPlugin\Portalatendimento;

use Entity;
use Reminder;
use Ticket;
use Glpi\Application\View\TemplateRenderer;
use Session;
use Throwable;

/**
 * O que o plugin acrescenta à página inicial: aviso do gestor, título com o nome da pessoa e rótulo
 * da busca, listas de chamados e lembretes. O resto é do GLPI, vestido pelo CSS do tema, que na
 * página inicial só age quando este bloco existe.
 */
final class Block
{
    public static function show(): void
    {
        global $PHPLOGGER;

        // Um erro aqui derrubaria a página inteira. Sem o bloco, fica a página original do GLPI.
        try {
            echo TemplateRenderer::getInstance()->render('@portalatendimento/nova.html.twig', self::data());
        } catch (Throwable $e) {
            $PHPLOGGER->error('Portal de Atendimento: ' . $e->getMessage(), ['exception' => $e]);
        }
    }

    /** @return array<string, mixed> */
    private static function data(): array
    {
        $firstname = trim((string) ($_SESSION['glpifirstname'] ?? ''));
        $entity    = Entity::getById(Session::getActiveEntity());

        $see_tickets = Session::haveRightsOr(Ticket::$rightname, [READ, Ticket::READMY]);
        $open_url    = Menu::openTicketUrl();
        $hidden      = Settings::hidden();
        $show        = static fn(string $item): bool => !in_array($item, $hidden, true);

        return [
            'title'       => self::title($entity, $firstname),
            'has_search'  => $entity->isHelpdeskSearchBarEnabled(),
            'notice'      => self::notice(),
            'can_open'    => $open_url !== null,
            'open_url'    => $show('pa_abrir') ? $open_url : null,
            'review'      => $see_tickets && $show('review') ? Tickets::toReview() : null,
            'ongoing'     => $see_tickets && $show('ongoing') ? Tickets::ongoing() : null,
            'solved'      => $see_tickets && $show('solved') ? Tickets::solved() : null,
            'all_url'     => Tickets::allUrl(),
            'reminders'   => $show('reminders') ? self::reminders() : [],
        ];
    }

    /**
     * Os lembretes públicos do GLPI que a pessoa pode ver, até três.
     *
     * @return list<array{name: string, url: string}>
     */
    private static function reminders(): array
    {
        global $DB;

        if (!Session::haveRight('reminder_public', READ)) {
            return [];
        }
        $reminders = [];
        foreach ($DB->request(Reminder::getListCriteria()['public'] + ['LIMIT' => 3]) as $row) {
            $reminders[] = [
                'name' => (string) (($row['transname'] ?? '') ?: $row['name']),
                'url'  => Reminder::getFormURLWithID((int) $row['id']),
            ];
        }

        return $reminders;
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
