<?php

namespace GlpiPlugin\Portalatendimento;

use CommonITILActor;
use CommonITILObject;
use Group;
use Search;
use Session;
use Ticket;
use User;

/**
 * Listas de chamados da página inicial dos temas Nova. Quem decide o que a pessoa pode ver é a
 * pesquisa do GLPI, com os mesmos critérios das abas originais.
 */
final class Tickets
{
    /** Nomes mais curtos que os do GLPI. */
    private const STATUS_NAMES = [CommonITILObject::ASSIGNED => 'Em atendimento', CommonITILObject::PLANNED => 'Planejado'];

    private const STATUS = 12;
    private const REQUESTER = 4;
    private const LAST_UPDATE = 19;

    /** @return array{total: int, rows: list<array<string, mixed>>} */
    public static function ongoing(): array
    {
        return self::find([self::criterion(self::STATUS, 'notold')], 10);
    }

    /** @return array{total: int, rows: list<array<string, mixed>>} */
    public static function solved(): array
    {
        return self::find([self::criterion(self::STATUS, 'old')], 5);
    }

    /**
     * O último chamado da própria pessoa que espera a conferência da solução.
     *
     * @return array<string, mixed>|null
     */
    public static function toReview(): ?array
    {
        $found = self::find([
            self::criterion(self::STATUS, (string) CommonITILObject::SOLVED),
            self::criterion(self::REQUESTER, (string) Session::getLoginUserID()),
        ], 1);

        return $found['rows'][0] ?? null;
    }

    public static function allUrl(): string
    {
        return Ticket::getSearchURL() . '?' . http_build_query([
            'criteria' => [self::criterion(self::STATUS, 'all')],
            'sort'     => [self::LAST_UPDATE],
            'order'    => ['DESC'],
        ]);
    }

    /** @return array<string, mixed> */
    private static function criterion(int $field, string $value): array
    {
        return ['link' => 'AND', 'field' => $field, 'searchtype' => 'equals', 'value' => $value];
    }

    /**
     * @param list<array<string, mixed>> $criteria
     *
     * @return array{total: int, rows: list<array<string, mixed>>}
     */
    private static function find(array $criteria, int $limit): array
    {
        $data = Search::getDatas(Ticket::class, [
            'criteria'   => $criteria,
            'sort'       => [self::LAST_UPDATE],
            'order'      => ['DESC'],
            'start'      => 0,
            'list_limit' => $limit,
            'is_deleted' => 0,
            'as_map'     => 0,
        ]);

        $rows = [];
        foreach ($data['data']['rows'] ?? [] as $row) {
            $ticket = Ticket::getById((int) $row['raw']['id']);
            if ($ticket instanceof Ticket) {
                $rows[] = self::describe($ticket);
            }
        }

        return ['total' => (int) ($data['data']['totalcount'] ?? 0), 'rows' => $rows];
    }

    /** @return array<string, mixed> */
    private static function describe(Ticket $ticket): array
    {
        $status = (int) $ticket->fields['status'];

        return [
            'id'         => $ticket->getID(),
            'url'        => $ticket->getLinkURL(),
            'name'       => (string) $ticket->fields['name'],
            'status'     => self::STATUS_NAMES[$status] ?? Ticket::getStatus($status),
            'status_key' => Ticket::getStatusKey($status),
            'priority'   => mb_strtolower(Ticket::getPriorityName((int) $ticket->fields['priority'])),
            'opened'     => self::when($ticket->fields['date']),
            'updated'    => self::when($ticket->fields['date_mod']),
            'solved'     => self::when($ticket->fields['solvedate']),
            'technician' => self::technicians($ticket),
            'group'      => self::groups($ticket),
        ];
    }

    /** Respeita a opção da entidade que esconde o nome dos técnicos. */
    private static function technicians(Ticket $ticket): string
    {
        $names = [];
        foreach ($ticket->getUsers(CommonITILActor::ASSIGN) as $actor) {
            $id = (int) $actor['users_id'];
            if ($id > 0) {
                $names[] = User::getAnonymizedNameForUser($id, $ticket->getEntityID()) ?? getUserName($id);
            }
        }

        return implode(', ', array_unique(array_filter($names)));
    }

    private static function groups(Ticket $ticket): string
    {
        $names = [];
        foreach ($ticket->getGroups(CommonITILActor::ASSIGN) as $actor) {
            $group = Group::getById((int) $actor['groups_id']);
            if ($group instanceof Group) {
                $names[] = Group::getAnonymizedName($ticket->getEntityID()) ?? (string) $group->fields['completename'];
            }
        }

        return implode(', ', array_unique($names));
    }

    /** "18/12 às 09:12"; com o ano, quando não é o atual. */
    private static function when(?string $date): string
    {
        $time = strtotime((string) $date);
        if ($time === false) {
            return '';
        }
        $day = date('Y', $time) === date('Y') ? 'd/m' : 'd/m/Y';

        return date($day, $time) . ' às ' . date('H:i', $time);
    }
}
