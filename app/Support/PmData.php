<?php

namespace App\Support;

/**
 * Canonical mock data for the project-management / Kanban template — mirrors
 * projects/react src/data/{mock,board,query}.ts.
 *
 * Raw values (titles, names, dates, numbers) live here; human labels render via
 * the JS i18n bundle (list names, priorities, labels, roles, statuses…). The
 * resolved arrays are serialized into the page (window.PM) so the Alpine stores
 * (pm-data: members/projects/cards/activity) read the same source.
 */
class PmData
{
    /** The current logged-in member (the demo "me"). */
    public const CURRENT_MEMBER_ID = 1;

    /** Curated Unsplash people set (IDs verificados). */
    private static array $PEOPLE = [
        '1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d',
        '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2',
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        for ($i = 0; $i < strlen($s); $i++) {
            $h = (($h * 31 + ord($s[$i])) & 0xFFFFFFFF);
        }
        return abs($h);
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    private static function av(int $seed): string
    {
        $ids = self::$PEOPLE;
        return self::unsplash($ids[self::imgHash('person-' . $seed) % count($ids)], 96, 96);
    }

    // ── Board definitions (mirror data/board.ts) ────────────────────────────

    /** Kanban lists, in order: Backlog → A fazer → Em andamento → Revisão → Concluído. @return list<array<string,mixed>> */
    public static function lists(): array
    {
        return [
            ['id' => 'backlog', 'nameKey' => 'backlog', 'color' => '#98a2b3'],
            ['id' => 'todo', 'nameKey' => 'todo', 'color' => '#465fff'],
            ['id' => 'doing', 'nameKey' => 'doing', 'color' => '#f79009'],
            ['id' => 'review', 'nameKey' => 'review', 'color' => '#7592ff'],
            ['id' => 'done', 'nameKey' => 'done', 'color' => '#12b76a'],
        ];
    }

    public static function getList(string $id): array
    {
        foreach (self::lists() as $l) {
            if ($l['id'] === $id) {
                return $l;
            }
        }
        return self::lists()[0];
    }

    /** Priorities, ascending in urgency. @return list<array<string,mixed>> */
    public static function priorities(): array
    {
        return [
            ['id' => 'low', 'nameKey' => 'low', 'color' => '#98a2b3'],
            ['id' => 'medium', 'nameKey' => 'medium', 'color' => '#0ba5ec'],
            ['id' => 'high', 'nameKey' => 'high', 'color' => '#f79009'],
            ['id' => 'urgent', 'nameKey' => 'urgent', 'color' => '#f04438'],
        ];
    }

    /** Card labels palette. @return list<array<string,mixed>> */
    public static function labels(): array
    {
        return [
            ['id' => 'bug', 'nameKey' => 'bug', 'color' => '#f04438'],
            ['id' => 'feature', 'nameKey' => 'feature', 'color' => '#465fff'],
            ['id' => 'design', 'nameKey' => 'design', 'color' => '#ee46bc'],
            ['id' => 'docs', 'nameKey' => 'docs', 'color' => '#0ba5ec'],
            ['id' => 'research', 'nameKey' => 'research', 'color' => '#f79009'],
            ['id' => 'improvement', 'nameKey' => 'improvement', 'color' => '#12b76a'],
        ];
    }

    // ── Members (mirror data/mock.ts) ───────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function members(): array
    {
        return [
            ['id' => 1, 'name' => 'Ana Martins', 'email' => 'ana.martins@projetos.com', 'role' => 'admin', 'avatar' => self::av(1), 'projects' => [1, 2, 3]],
            ['id' => 2, 'name' => 'Bruno Lima', 'email' => 'bruno.lima@projetos.com', 'role' => 'manager', 'avatar' => self::av(2), 'projects' => [1, 4]],
            ['id' => 3, 'name' => 'Carla Souza', 'email' => 'carla.souza@projetos.com', 'role' => 'member', 'avatar' => self::av(3), 'projects' => [1, 2, 5]],
            ['id' => 4, 'name' => 'Diego Rocha', 'email' => 'diego.rocha@projetos.com', 'role' => 'member', 'avatar' => self::av(4), 'projects' => [2, 3, 4]],
            ['id' => 5, 'name' => 'Elena Castro', 'email' => 'elena.castro@projetos.com', 'role' => 'member', 'avatar' => self::av(5), 'projects' => [1, 3]],
            ['id' => 6, 'name' => 'Felipe Moreira', 'email' => 'felipe.moreira@projetos.com', 'role' => 'member', 'avatar' => self::av(6), 'projects' => [2, 5]],
            ['id' => 7, 'name' => 'Giovana Reis', 'email' => 'giovana.reis@projetos.com', 'role' => 'viewer', 'avatar' => self::av(7), 'projects' => [4, 5]],
            ['id' => 8, 'name' => 'Hugo Pereira', 'email' => 'hugo.pereira@projetos.com', 'role' => 'member', 'avatar' => self::av(8), 'projects' => [1, 3, 4]],
        ];
    }

    public static function memberName(?int $id): string
    {
        if ($id === null) {
            return '—';
        }
        foreach (self::members() as $m) {
            if ($m['id'] === $id) {
                return $m['name'];
            }
        }
        return '—';
    }

    /** @param list<int> $ids @return list<array<string,mixed>> */
    public static function membersByIds(array $ids): array
    {
        $all = self::members();
        $out = [];
        foreach ($ids as $id) {
            foreach ($all as $m) {
                if ($m['id'] === $id) {
                    $out[] = $m;
                    break;
                }
            }
        }
        return $out;
    }

    // ── Projects (mirror data/mock.ts) ──────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function projects(): array
    {
        return [
            ['id' => 1, 'name' => 'Plataforma Web', 'key' => 'WEB', 'description' => 'Redesign do produto principal e nova área logada.', 'color' => '#465fff', 'memberIds' => [1, 2, 3, 5, 8], 'boardId' => 1, 'createdAt' => '2025-02-10', 'dueDate' => '2025-07-30', 'status' => 'active'],
            ['id' => 2, 'name' => 'App Mobile', 'key' => 'APP', 'description' => 'Aplicativo iOS/Android com sincronização offline.', 'color' => '#12b76a', 'memberIds' => [1, 3, 4, 6], 'boardId' => 2, 'createdAt' => '2025-03-01', 'dueDate' => '2025-08-15', 'status' => 'active'],
            ['id' => 3, 'name' => 'Campanha de Marketing', 'key' => 'MKT', 'description' => 'Lançamento Q3: landing, ads e conteúdo.', 'color' => '#f79009', 'memberIds' => [1, 4, 5, 8], 'boardId' => 3, 'createdAt' => '2025-03-18', 'dueDate' => '2025-06-30', 'status' => 'planning'],
            ['id' => 4, 'name' => 'Migração de Infra', 'key' => 'INF', 'description' => 'Migração para Kubernetes e observabilidade.', 'color' => '#7592ff', 'memberIds' => [2, 4, 7, 8], 'boardId' => 4, 'createdAt' => '2025-01-22', 'dueDate' => '2025-09-01', 'status' => 'paused'],
            ['id' => 5, 'name' => 'Programa de Onboarding', 'key' => 'ONB', 'description' => 'Novo fluxo de ativação e tutoriais in-app.', 'color' => '#ee46bc', 'memberIds' => [3, 6, 7], 'boardId' => 5, 'createdAt' => '2024-12-05', 'dueDate' => '2025-04-30', 'status' => 'completed'],
        ];
    }

    public static function project(int $id): ?array
    {
        foreach (self::projects() as $p) {
            if ($p['id'] === $id) {
                return $p;
            }
        }
        return null;
    }

    // ── Dates anchored relative to "today" ──────────────────────────────────

    private static function day(int $offset, int $h = 9, int $m = 0): string
    {
        $d = new \DateTime('today');
        $d->modify("{$offset} day");
        $d->setTime($h, $m, 0);
        return $d->format('Y-m-d\TH:i:s');
    }

    private static function dateOnly(int $offset): string
    {
        return substr(self::day($offset), 0, 10);
    }

    // ── Cards (mirror data/mock.ts) ─────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function cards(): array
    {
        $seq = 0;
        $c = function (array $data) use (&$seq): array {
            $seq++;
            return array_merge([
                'id' => $seq,
                'createdAt' => self::day(-10),
                'description' => '',
                'labelIds' => [],
                'assigneeIds' => [],
                'priority' => 'medium',
                'dueDate' => null,
                'checklist' => [],
                'comments' => [],
                'attachments' => [],
            ], $data, ['id' => $seq]);
        };

        return [
            // ---- Board 1 — Plataforma Web ----
            $c(['boardId' => 1, 'list' => 'backlog', 'order' => 0, 'title' => 'Pesquisa de usabilidade do checkout', 'description' => 'Entrevistar 5 usuários e mapear pontos de atrito no fluxo de pagamento.', 'labelIds' => ['research'], 'assigneeIds' => [5], 'priority' => 'medium', 'dueDate' => self::dateOnly(9), 'checklist' => [['id' => 1, 'text' => 'Recrutar participantes', 'done' => true], ['id' => 2, 'text' => 'Roteiro de entrevista', 'done' => false], ['id' => 3, 'text' => 'Sintetizar achados', 'done' => false]]]),
            $c(['boardId' => 1, 'list' => 'backlog', 'order' => 1, 'title' => 'Definir design system de tokens', 'description' => 'Consolidar cores, espaçamentos e tipografia em tokens reutilizáveis.', 'labelIds' => ['design', 'docs'], 'assigneeIds' => [3], 'priority' => 'low', 'dueDate' => self::dateOnly(14), 'attachments' => [['id' => 1, 'name' => 'tokens-draft.fig', 'size' => '4.2 MB', 'kind' => 'image']]]),
            $c(['boardId' => 1, 'list' => 'todo', 'order' => 0, 'title' => 'Componente de tabela com ordenação', 'description' => 'Implementar DataTable com paginação e ordenação no painel.', 'labelIds' => ['feature'], 'assigneeIds' => [8], 'priority' => 'high', 'dueDate' => self::dateOnly(3), 'checklist' => [['id' => 1, 'text' => 'Ordenação', 'done' => true], ['id' => 2, 'text' => 'Paginação', 'done' => true], ['id' => 3, 'text' => 'Busca global', 'done' => false], ['id' => 4, 'text' => 'Testes', 'done' => false]], 'comments' => [['id' => 1, 'authorId' => 2, 'body' => 'Reaproveitar o padrão do TanStack que já temos.', 'createdAt' => self::day(-2, 11)]]]),
            $c(['boardId' => 1, 'list' => 'todo', 'order' => 1, 'title' => 'Corrigir contraste no modo escuro', 'description' => 'Vários textos secundários ficam ilegíveis no dark mode.', 'labelIds' => ['bug', 'design'], 'assigneeIds' => [3, 5], 'priority' => 'urgent', 'dueDate' => self::dateOnly(1)]),
            $c(['boardId' => 1, 'list' => 'doing', 'order' => 0, 'title' => 'Nova navegação lateral', 'description' => 'Sidebar colapsável com seções e estado persistido.', 'labelIds' => ['feature', 'improvement'], 'assigneeIds' => [1], 'priority' => 'high', 'dueDate' => self::dateOnly(2), 'checklist' => [['id' => 1, 'text' => 'Layout colapsado', 'done' => true], ['id' => 2, 'text' => 'Persistir estado', 'done' => true], ['id' => 3, 'text' => 'Responsivo mobile', 'done' => false]], 'comments' => [['id' => 1, 'authorId' => 5, 'body' => 'No mobile precisa de overlay.', 'createdAt' => self::day(-1, 9)], ['id' => 2, 'authorId' => 1, 'body' => 'Feito, faltam testes.', 'createdAt' => self::day(0, 8)]], 'attachments' => [['id' => 1, 'name' => 'sidebar-spec.pdf', 'size' => '820 KB', 'kind' => 'pdf']]]),
            $c(['boardId' => 1, 'list' => 'review', 'order' => 0, 'title' => 'Integração de gráficos no dashboard', 'description' => 'Adicionar ApexCharts de tarefas por status e atividade da semana.', 'labelIds' => ['feature'], 'assigneeIds' => [8], 'priority' => 'medium', 'dueDate' => self::dateOnly(0), 'checklist' => [['id' => 1, 'text' => 'Gráfico de status', 'done' => true], ['id' => 2, 'text' => 'Gráfico semanal', 'done' => true]]]),
            $c(['boardId' => 1, 'list' => 'done', 'order' => 0, 'title' => 'Setup do projeto e CI', 'description' => 'Configurar Vite, Tailwind v4, lint e pipeline de build.', 'labelIds' => ['improvement'], 'assigneeIds' => [2], 'priority' => 'medium', 'dueDate' => self::dateOnly(-6), 'checklist' => [['id' => 1, 'text' => 'Vite + Tailwind', 'done' => true], ['id' => 2, 'text' => 'CI build', 'done' => true]]]),
            $c(['boardId' => 1, 'list' => 'done', 'order' => 1, 'title' => 'Wireframes da landing', 'description' => 'Estrutura de seções e CTA principal.', 'labelIds' => ['design'], 'assigneeIds' => [5], 'priority' => 'low', 'dueDate' => self::dateOnly(-9), 'attachments' => [['id' => 1, 'name' => 'wireframes.pdf', 'size' => '1.1 MB', 'kind' => 'pdf']]]),

            // ---- Board 2 — App Mobile ----
            $c(['boardId' => 2, 'list' => 'backlog', 'order' => 0, 'title' => 'Especificar sync offline', 'description' => 'Estratégia de fila e resolução de conflitos.', 'labelIds' => ['research', 'docs'], 'assigneeIds' => [4], 'priority' => 'high', 'dueDate' => self::dateOnly(12)]),
            $c(['boardId' => 2, 'list' => 'todo', 'order' => 0, 'title' => 'Tela de login biométrico', 'description' => 'Suporte a Face ID / impressão digital.', 'labelIds' => ['feature'], 'assigneeIds' => [6], 'priority' => 'medium', 'dueDate' => self::dateOnly(5), 'checklist' => [['id' => 1, 'text' => 'iOS', 'done' => false], ['id' => 2, 'text' => 'Android', 'done' => false]]]),
            $c(['boardId' => 2, 'list' => 'doing', 'order' => 0, 'title' => 'Push notifications', 'description' => 'Integração com FCM/APNs e preferências do usuário.', 'labelIds' => ['feature'], 'assigneeIds' => [3], 'priority' => 'high', 'dueDate' => self::dateOnly(4), 'checklist' => [['id' => 1, 'text' => 'FCM', 'done' => true], ['id' => 2, 'text' => 'APNs', 'done' => false]]]),
            $c(['boardId' => 2, 'list' => 'review', 'order' => 0, 'title' => 'Crash no scroll da lista', 'description' => 'Travamento ao rolar listas longas em devices antigos.', 'labelIds' => ['bug'], 'assigneeIds' => [4], 'priority' => 'urgent', 'dueDate' => self::dateOnly(0), 'comments' => [['id' => 1, 'authorId' => 1, 'body' => 'Parece virtualização da lista.', 'createdAt' => self::day(-1, 14)]]]),
            $c(['boardId' => 2, 'list' => 'done', 'order' => 0, 'title' => 'Onboarding de permissões', 'description' => 'Telas pedindo permissões com contexto.', 'labelIds' => ['design', 'feature'], 'assigneeIds' => [6], 'priority' => 'low', 'dueDate' => self::dateOnly(-3)]),

            // ---- Board 3 — Campanha de Marketing ----
            $c(['boardId' => 3, 'list' => 'backlog', 'order' => 0, 'title' => 'Briefing de criativos', 'description' => 'Definir mensagens-chave e formatos por canal.', 'labelIds' => ['docs'], 'assigneeIds' => [1], 'priority' => 'medium', 'dueDate' => self::dateOnly(7)]),
            $c(['boardId' => 3, 'list' => 'todo', 'order' => 0, 'title' => 'Landing page de lançamento', 'description' => 'Página com hero, prova social e formulário.', 'labelIds' => ['feature', 'design'], 'assigneeIds' => [8, 5], 'priority' => 'high', 'dueDate' => self::dateOnly(6), 'checklist' => [['id' => 1, 'text' => 'Copy', 'done' => true], ['id' => 2, 'text' => 'Layout', 'done' => false]], 'attachments' => [['id' => 1, 'name' => 'copy-final.doc', 'size' => '64 KB', 'kind' => 'doc']]]),
            $c(['boardId' => 3, 'list' => 'doing', 'order' => 0, 'title' => 'Configurar campanhas de Ads', 'description' => 'Google e Meta com públicos segmentados.', 'labelIds' => ['improvement'], 'assigneeIds' => [4], 'priority' => 'medium', 'dueDate' => self::dateOnly(3), 'checklist' => [['id' => 1, 'text' => 'Google Ads', 'done' => true], ['id' => 2, 'text' => 'Meta Ads', 'done' => false]]]),
            $c(['boardId' => 3, 'list' => 'done', 'order' => 0, 'title' => 'Calendário editorial', 'description' => 'Cronograma de posts das próximas 6 semanas.', 'labelIds' => ['docs'], 'assigneeIds' => [1], 'priority' => 'low', 'dueDate' => self::dateOnly(-4), 'attachments' => [['id' => 1, 'name' => 'calendario.sheet', 'size' => '32 KB', 'kind' => 'sheet']]]),

            // ---- Board 4 — Migração de Infra ----
            $c(['boardId' => 4, 'list' => 'backlog', 'order' => 0, 'title' => 'Mapear dependências de serviços', 'description' => 'Inventário de serviços e bancos atuais.', 'labelIds' => ['research'], 'assigneeIds' => [8], 'priority' => 'medium', 'dueDate' => self::dateOnly(15)]),
            $c(['boardId' => 4, 'list' => 'todo', 'order' => 0, 'title' => 'Helm charts dos serviços', 'description' => 'Templates de deploy para o cluster.', 'labelIds' => ['feature'], 'assigneeIds' => [2], 'priority' => 'high', 'dueDate' => self::dateOnly(8)]),
            $c(['boardId' => 4, 'list' => 'doing', 'order' => 0, 'title' => 'Observabilidade (logs e métricas)', 'description' => 'Stack de logs centralizados e dashboards.', 'labelIds' => ['improvement'], 'assigneeIds' => [4], 'priority' => 'high', 'dueDate' => self::dateOnly(2), 'checklist' => [['id' => 1, 'text' => 'Logs', 'done' => true], ['id' => 2, 'text' => 'Métricas', 'done' => false], ['id' => 3, 'text' => 'Alertas', 'done' => false]]]),

            // ---- Board 5 — Onboarding (completo) ----
            $c(['boardId' => 5, 'list' => 'done', 'order' => 0, 'title' => 'Tour guiado in-app', 'description' => 'Passo a passo na primeira sessão.', 'labelIds' => ['feature'], 'assigneeIds' => [6], 'priority' => 'medium', 'dueDate' => self::dateOnly(-20), 'checklist' => [['id' => 1, 'text' => 'Steps', 'done' => true]]]),
            $c(['boardId' => 5, 'list' => 'done', 'order' => 1, 'title' => 'E-mails de ativação', 'description' => 'Sequência de 4 e-mails de boas-vindas.', 'labelIds' => ['improvement'], 'assigneeIds' => [3], 'priority' => 'low', 'dueDate' => self::dateOnly(-25)]),
        ];
    }

    // ── Activity feed (mirror data/mock.ts) ─────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function activity(): array
    {
        return [
            ['id' => 1, 'kind' => 'completed', 'memberId' => 8, 'cardTitle' => 'Integração de gráficos no dashboard', 'projectId' => 1, 'createdAt' => self::day(0, 8, 20)],
            ['id' => 2, 'kind' => 'moved', 'memberId' => 1, 'cardTitle' => 'Nova navegação lateral', 'projectId' => 1, 'createdAt' => self::day(0, 7, 10), 'meta' => 'doing'],
            ['id' => 3, 'kind' => 'commented', 'memberId' => 1, 'cardTitle' => 'Crash no scroll da lista', 'projectId' => 2, 'createdAt' => self::day(-1, 14, 5)],
            ['id' => 4, 'kind' => 'assigned', 'memberId' => 2, 'cardTitle' => 'Componente de tabela com ordenação', 'projectId' => 1, 'createdAt' => self::day(-1, 11, 0)],
            ['id' => 5, 'kind' => 'created', 'memberId' => 4, 'cardTitle' => 'Especificar sync offline', 'projectId' => 2, 'createdAt' => self::day(-1, 9, 30)],
            ['id' => 6, 'kind' => 'due', 'memberId' => 3, 'cardTitle' => 'Corrigir contraste no modo escuro', 'projectId' => 1, 'createdAt' => self::day(-2, 16, 0)],
            ['id' => 7, 'kind' => 'moved', 'memberId' => 4, 'cardTitle' => 'Crash no scroll da lista', 'projectId' => 2, 'createdAt' => self::day(-2, 10, 0), 'meta' => 'review'],
            ['id' => 8, 'kind' => 'completed', 'memberId' => 2, 'cardTitle' => 'Setup do projeto e CI', 'projectId' => 1, 'createdAt' => self::day(-6, 17, 0)],
        ];
    }

    // ── Dashboard metrics (mirror data/mock.ts + query.ts) ──────────────────

    /** Tasks created vs completed over the current week (Mon→Sun). @return array<string,mixed> */
    public static function weekActivity(): array
    {
        return [
            'categories' => ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'],
            'created' => [5, 8, 6, 9, 7, 2, 1],
            'completed' => [3, 6, 5, 7, 8, 1, 0],
        ];
    }

    /** 6-week burndown — remaining open tasks per week. @return array<string,mixed> */
    public static function burndown(): array
    {
        return [
            'categories' => ['S1', 'S2', 'S3', 'S4', 'S5', 'S6'],
            'ideal' => [48, 40, 32, 24, 16, 8],
            'actual' => [48, 43, 38, 28, 22, 14],
        ];
    }
}
