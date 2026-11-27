<?php

namespace App\Support;

/**
 * Canonical mock data for the salon / barbershop template — mirrors
 * salon/react src/data/{mock,types,query}.ts.
 *
 * Raw values (service names, prices, professional/client names) live here; human
 * labels render via the JS i18n bundle (categories, specialties, statuses,
 * weekday names). The resolved arrays are serialized into the page (window.SL)
 * so the Alpine stores (sl-salon: services/professionals/products/appointments/
 * commands/clients) read the same source. Schedule/comanda/metric logic that the
 * dashboard needs lives both here (server-rendered KPIs) and in window.slHelpers
 * (client-side, ported from query.ts).
 */
class SlData
{
    // Curated Unsplash sets — beauty/salon theme (IDs verificados).
    private const IMG = [
        'beauty' => ['1521590832167-7bcbfaa6381f','1562322140-8baeececf3df','1503951914875-452162b0f3f1','1604654894610-df63bc536371','1522337360788-8b13dee7a37e','1596755389378-c31d21fd1273','1470259078422-826894b933aa','1600948836101-f9ffda59d250','1516975080664-ed2fc6a32937','1571290274554-6a2eaa771e5f','1522338242992-e1a54906a8da','1633681926022-84c23e8cb2d6'],
        'people' => ['1500648767791-00dcc994a43e','1494790108377-be9c29b29330','1507003211169-0a1dd7228f2d','1438761681033-6461ffad8d80','1633332755192-727a05c4013d','1573496359142-b8d87734a5a2'],
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        for ($i = 0; $i < strlen($s); $i++) {
            $h = (($h * 31 + ord($s[$i])) & 0xFFFFFFFF);
        }
        return $h < 0 ? $h + 0x100000000 : $h;
    }

    private static function imgCategory(string $seed): string
    {
        $s = strtolower($seed);
        if (preg_match('/agent|client|user|person|team|member|author|testi|review|avatar|profile|staff|pro-|cli-/', $s)) return 'people';
        return 'beauty';
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** Deterministic Unsplash URL — beauty/salon theme. */
    public static function serviceImage(string $seed, int $w = 800, int $h = 600): string
    {
        $cat = self::imgCategory($seed);
        $ids = self::IMG[$cat];
        return self::unsplash($ids[self::imgHash('sl-svc-' . $seed) % count($ids)], $w, $h);
    }

    private static function av(string $seed): string
    {
        $ids = self::IMG['people'];
        return self::unsplash($ids[self::imgHash('sl-' . $seed) % count($ids)], 120, 120);
    }

    private static function prod(string $seed): string
    {
        $ids = self::IMG['beauty'];
        return self::unsplash($ids[self::imgHash('sl-prod-' . $seed) % count($ids)], 200, 200);
    }

    // Standard salon schedules (0=Sun..6=Sat); [startHour, endHour] or null when off.
    private const FULL = [0 => null, 1 => [9, 19], 2 => [9, 19], 3 => [9, 19], 4 => [9, 20], 5 => [9, 20], 6 => [9, 16]];
    private const MORNINGS = [0 => null, 1 => [8, 14], 2 => [8, 14], 3 => [8, 14], 4 => [8, 14], 5 => [8, 14], 6 => [8, 13]];
    private const AFTERNOONS = [0 => null, 1 => [13, 21], 2 => [13, 21], 3 => [13, 21], 4 => [13, 21], 5 => [13, 21], 6 => null];

    /** @return list<array<string,mixed>> */
    public static function services(): array
    {
        return [
            // ---- Corte ----
            ['id' => 1, 'slug' => 'corte-feminino', 'name' => 'Corte feminino', 'category' => 'corte', 'duration' => 60, 'price' => 120, 'description' => 'Corte personalizado com lavagem, finalização e dicas de manutenção.', 'photo' => self::serviceImage('corte-fem'), 'active' => true, 'professionalIds' => [1, 3]],
            ['id' => 2, 'slug' => 'corte-masculino', 'name' => 'Corte masculino', 'category' => 'corte', 'duration' => 30, 'price' => 60, 'description' => 'Corte na tesoura ou máquina com acabamento e finalização.', 'photo' => self::serviceImage('corte-masc'), 'active' => true, 'professionalIds' => [2, 1]],
            ['id' => 3, 'slug' => 'corte-infantil', 'name' => 'Corte infantil', 'category' => 'corte', 'duration' => 30, 'price' => 45, 'description' => 'Corte tranquilo e divertido para os pequenos.', 'photo' => self::serviceImage('corte-kids'), 'active' => true, 'professionalIds' => [2, 1]],
            // ---- Barba ----
            ['id' => 4, 'slug' => 'barba-terapia', 'name' => 'Barboterapia', 'category' => 'barba', 'duration' => 30, 'price' => 50, 'description' => 'Modelagem de barba com toalha quente, óleos e finalização.', 'photo' => self::serviceImage('barba'), 'active' => true, 'professionalIds' => [2]],
            ['id' => 5, 'slug' => 'barba-simples', 'name' => 'Barba simples', 'category' => 'barba', 'duration' => 20, 'price' => 35, 'description' => 'Aparo e desenho da barba com navalha.', 'photo' => self::serviceImage('barba2'), 'active' => true, 'professionalIds' => [2]],
            ['id' => 6, 'slug' => 'combo-corte-barba', 'name' => 'Combo corte + barba', 'category' => 'barba', 'duration' => 50, 'price' => 85, 'description' => 'Corte masculino completo com barboterapia.', 'photo' => self::serviceImage('combo'), 'active' => true, 'professionalIds' => [2]],
            // ---- Coloração ----
            ['id' => 7, 'slug' => 'coloracao', 'name' => 'Coloração completa', 'category' => 'coloracao', 'duration' => 120, 'price' => 280, 'description' => 'Coloração profissional com produtos premium e tratamento pós-cor.', 'photo' => self::serviceImage('coloracao'), 'active' => true, 'professionalIds' => [3]],
            ['id' => 8, 'slug' => 'mechas-luzes', 'name' => 'Mechas / luzes', 'category' => 'coloracao', 'duration' => 150, 'price' => 360, 'description' => 'Mechas e iluminado com técnica de balayage e matização.', 'photo' => self::serviceImage('mechas'), 'active' => true, 'professionalIds' => [3]],
            ['id' => 9, 'slug' => 'retoque-raiz', 'name' => 'Retoque de raiz', 'category' => 'coloracao', 'duration' => 60, 'price' => 140, 'description' => 'Retoque de coloração na raiz para manutenção da cor.', 'photo' => self::serviceImage('raiz'), 'active' => true, 'professionalIds' => [3, 1]],
            // ---- Manicure ----
            ['id' => 10, 'slug' => 'manicure', 'name' => 'Manicure & esmaltação', 'category' => 'manicure', 'duration' => 45, 'price' => 65, 'description' => 'Cuidado completo das unhas com esmaltação tradicional ou em gel.', 'photo' => self::serviceImage('manicure'), 'active' => true, 'professionalIds' => [5]],
            ['id' => 11, 'slug' => 'pedicure', 'name' => 'Pedicure spa', 'category' => 'manicure', 'duration' => 60, 'price' => 85, 'description' => 'Pedicure relaxante com escalda-pés, esfoliação e hidratação.', 'photo' => self::serviceImage('pedicure'), 'active' => true, 'professionalIds' => [5]],
            ['id' => 12, 'slug' => 'unhas-gel', 'name' => 'Alongamento em gel', 'category' => 'manicure', 'duration' => 90, 'price' => 160, 'description' => 'Alongamento de unhas em gel com acabamento e nail art opcional.', 'photo' => self::serviceImage('gel'), 'active' => true, 'professionalIds' => [5]],
            // ---- Escova ----
            ['id' => 13, 'slug' => 'escova', 'name' => 'Escova modeladora', 'category' => 'escova', 'duration' => 45, 'price' => 70, 'description' => 'Escova com finalização modeladora para todos os tipos de cabelo.', 'photo' => self::serviceImage('escova'), 'active' => true, 'professionalIds' => [1, 4]],
            ['id' => 14, 'slug' => 'hidratacao', 'name' => 'Hidratação + escova', 'category' => 'escova', 'duration' => 75, 'price' => 130, 'description' => 'Tratamento de hidratação profunda com escova de finalização.', 'photo' => self::serviceImage('hidratacao'), 'active' => true, 'professionalIds' => [4]],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function professionals(): array
    {
        return [
            ['id' => 1, 'slug' => 'ana-paula', 'name' => 'Ana Paula Ferraz', 'avatar' => self::av('pro-ana'), 'specialty' => 'hairstylist', 'bio' => 'Cabeleireira com 12 anos de experiência em cortes e finalização.', 'rating' => 4.9, 'serviceIds' => [1, 2, 9, 13], 'schedule' => self::FULL, 'commission' => 40, 'active' => true],
            ['id' => 2, 'slug' => 'bruno-cardoso', 'name' => 'Bruno Cardoso', 'avatar' => self::av('pro-bruno'), 'specialty' => 'barber', 'bio' => 'Barbeiro especialista em cortes masculinos e barboterapia.', 'rating' => 4.8, 'serviceIds' => [2, 3, 4, 5, 6], 'schedule' => self::AFTERNOONS, 'commission' => 45, 'active' => true],
            ['id' => 3, 'slug' => 'carla-nunes', 'name' => 'Carla Nunes', 'avatar' => self::av('pro-carla'), 'specialty' => 'colorist', 'bio' => 'Colorista certificada, referência em coloração e mechas.', 'rating' => 5.0, 'serviceIds' => [1, 7, 8, 9], 'schedule' => self::FULL, 'commission' => 50, 'active' => true],
            ['id' => 4, 'slug' => 'daniela-souza', 'name' => 'Daniela Souza', 'avatar' => self::av('pro-dani'), 'specialty' => 'hairstylist', 'bio' => 'Especialista em escovas, hidratação e tratamentos capilares.', 'rating' => 4.7, 'serviceIds' => [13, 14], 'schedule' => self::MORNINGS, 'commission' => 38, 'active' => true],
            ['id' => 5, 'slug' => 'elaine-martins', 'name' => 'Elaine Martins', 'avatar' => self::av('pro-elaine'), 'specialty' => 'manicurist', 'bio' => 'Manicure e pedicure com técnicas de spa e nail art.', 'rating' => 4.9, 'serviceIds' => [10, 11, 12], 'schedule' => self::FULL, 'commission' => 42, 'active' => true],
            ['id' => 6, 'slug' => 'felipe-rocha', 'name' => 'Felipe Rocha', 'avatar' => self::av('pro-felipe'), 'specialty' => 'barber', 'bio' => 'Barbeiro versátil, atendimento ágil e acabamento impecável.', 'rating' => 4.6, 'serviceIds' => [2, 3, 4, 5], 'schedule' => self::AFTERNOONS, 'commission' => 40, 'active' => false],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function products(): array
    {
        return [
            ['id' => 201, 'name' => 'Shampoo hidratante 300ml', 'sku' => 'SH-300', 'price' => 48, 'stock' => 24, 'image' => self::prod('shampoo'), 'active' => true],
            ['id' => 202, 'name' => 'Condicionador 300ml', 'sku' => 'CO-300', 'price' => 46, 'stock' => 18, 'image' => self::prod('cond'), 'active' => true],
            ['id' => 203, 'name' => 'Máscara de reconstrução 250g', 'sku' => 'MA-250', 'price' => 72, 'stock' => 12, 'image' => self::prod('mascara'), 'active' => true],
            ['id' => 204, 'name' => 'Pomada modeladora 120g', 'sku' => 'PO-120', 'price' => 39, 'stock' => 30, 'image' => self::prod('pomada'), 'active' => true],
            ['id' => 205, 'name' => 'Óleo para barba 30ml', 'sku' => 'OB-030', 'price' => 55, 'stock' => 16, 'image' => self::prod('oleo'), 'active' => true],
            ['id' => 206, 'name' => 'Cera fixadora 100g', 'sku' => 'CE-100', 'price' => 42, 'stock' => 9, 'image' => self::prod('cera'), 'active' => true],
            ['id' => 207, 'name' => 'Leave-in protetor 200ml', 'sku' => 'LI-200', 'price' => 58, 'stock' => 14, 'image' => self::prod('leavein'), 'active' => true],
            ['id' => 208, 'name' => 'Esmalte premium', 'sku' => 'ES-001', 'price' => 22, 'stock' => 40, 'image' => self::prod('esmalte'), 'active' => true],
            ['id' => 209, 'name' => 'Base fortalecedora', 'sku' => 'BA-001', 'price' => 26, 'stock' => 22, 'image' => self::prod('base'), 'active' => true],
            ['id' => 210, 'name' => 'Spray finalizador 250ml', 'sku' => 'SP-250', 'price' => 49, 'stock' => 6, 'image' => self::prod('spray'), 'active' => true],
            ['id' => 211, 'name' => 'Tônico capilar 120ml', 'sku' => 'TO-120', 'price' => 64, 'stock' => 11, 'image' => self::prod('tonico'), 'active' => true],
            ['id' => 212, 'name' => 'Kit pincéis nail art', 'sku' => 'KP-NA', 'price' => 89, 'stock' => 5, 'image' => self::prod('pinceis'), 'active' => false],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function clients(): array
    {
        return [
            ['id' => 1, 'name' => 'Juliana Reis', 'email' => 'juliana@email.com', 'phone' => '+55 11 98700-2001', 'avatar' => self::av('cli-ju'), 'since' => '2024-09-12', 'points' => 320, 'notes' => 'Prefere atendimento pela manhã.'],
            ['id' => 2, 'name' => 'Marcos Andrade', 'email' => 'marcos@email.com', 'phone' => '+55 11 98700-2002', 'avatar' => self::av('cli-marcos'), 'since' => '2024-11-03', 'points' => 80, 'notes' => ''],
            ['id' => 3, 'name' => 'Patrícia Lima', 'email' => 'patricia@email.com', 'phone' => '+55 11 98700-2003', 'avatar' => self::av('cli-paty'), 'since' => '2025-01-20', 'points' => 540, 'notes' => 'Alergia a esmaltes com formol.'],
            ['id' => 4, 'name' => 'Ricardo Gomes', 'email' => 'ricardo@email.com', 'phone' => '+55 11 98700-2004', 'avatar' => self::av('cli-ricardo'), 'since' => '2025-02-14', 'points' => 150, 'notes' => ''],
            ['id' => 5, 'name' => 'Sofia Albuquerque', 'email' => 'sofia@email.com', 'phone' => '+55 11 98700-2005', 'avatar' => self::av('cli-sofia'), 'since' => '2025-03-08', 'points' => 720, 'notes' => 'Cliente VIP — desconto de 10%.'],
            ['id' => 6, 'name' => 'Thiago Barros', 'email' => 'thiago@email.com', 'phone' => '+55 11 98700-2006', 'avatar' => self::av('cli-thiago'), 'since' => '2025-04-01', 'points' => 60, 'notes' => ''],
            ['id' => 7, 'name' => 'Vanessa Pires', 'email' => 'vanessa@email.com', 'phone' => '+55 11 98700-2007', 'avatar' => self::av('cli-vanessa'), 'since' => '2025-04-22', 'points' => 210, 'notes' => ''],
            ['id' => 8, 'name' => 'Carlos Eduardo', 'email' => 'carlos@email.com', 'phone' => '+55 11 98700-2008', 'avatar' => self::av('cli-carlos'), 'since' => '2025-05-15', 'points' => 95, 'notes' => ''],
            ['id' => 9, 'name' => 'Beatriz Moraes', 'email' => 'beatriz@email.com', 'phone' => '+55 11 98700-2009', 'avatar' => self::av('cli-bia'), 'since' => '2025-06-02', 'points' => 410, 'notes' => 'Gosta de coloração ousada.'],
            ['id' => 10, 'name' => 'Gustavo Henrique', 'email' => 'gustavo@email.com', 'phone' => '+55 11 98700-2010', 'avatar' => self::av('cli-gustavo'), 'since' => '2025-06-19', 'points' => 130, 'notes' => ''],
            ['id' => 11, 'name' => 'Larissa Fonseca', 'email' => 'larissa@email.com', 'phone' => '+55 11 98700-2011', 'avatar' => self::av('cli-larissa'), 'since' => '2025-07-05', 'points' => 280, 'notes' => ''],
            ['id' => 12, 'name' => 'Pedro Henrique', 'email' => 'pedroh@email.com', 'phone' => '+55 11 98700-2012', 'avatar' => self::av('cli-pedro'), 'since' => '2025-07-21', 'points' => 45, 'notes' => ''],
            ['id' => 13, 'name' => 'Amanda Castro', 'email' => 'amanda@email.com', 'phone' => '+55 11 98700-2013', 'avatar' => self::av('cli-amanda'), 'since' => '2025-08-09', 'points' => 360, 'notes' => ''],
            ['id' => 14, 'name' => 'Rafael Teixeira', 'email' => 'rafael@email.com', 'phone' => '+55 11 98700-2014', 'avatar' => self::av('cli-rafael'), 'since' => '2025-08-27', 'points' => 70, 'notes' => ''],
            ['id' => 15, 'name' => 'Camila Duarte', 'email' => 'camila@email.com', 'phone' => '+55 11 98700-2015', 'avatar' => self::av('cli-camila'), 'since' => '2025-09-14', 'points' => 500, 'notes' => 'Sempre agenda mechas a cada 2 meses.'],
            ['id' => 16, 'name' => 'Felipe Nogueira', 'email' => 'felipen@email.com', 'phone' => '+55 11 98700-2016', 'avatar' => self::av('cli-felipen'), 'since' => '2025-10-01', 'points' => 110, 'notes' => ''],
            ['id' => 17, 'name' => 'Isabela Cunha', 'email' => 'isabela@email.com', 'phone' => '+55 11 98700-2017', 'avatar' => self::av('cli-isa'), 'since' => '2025-10-23', 'points' => 190, 'notes' => ''],
            ['id' => 18, 'name' => 'Lucas Pereira', 'email' => 'lucas@email.com', 'phone' => '+55 11 98700-2018', 'avatar' => self::av('cli-lucas'), 'since' => '2025-11-11', 'points' => 35, 'notes' => ''],
            ['id' => 19, 'name' => 'Mariana Lopes', 'email' => 'mariana@email.com', 'phone' => '+55 11 98700-2019', 'avatar' => self::av('cli-mariana'), 'since' => '2025-12-02', 'points' => 260, 'notes' => ''],
            ['id' => 20, 'name' => 'André Vasconcelos', 'email' => 'andre@email.com', 'phone' => '+55 11 98700-2020', 'avatar' => self::av('cli-andre'), 'since' => '2026-01-08', 'points' => 50, 'notes' => 'Novo cliente.'],
        ];
    }

    /** ISO datetime relative to "today" so the dashboard/agenda always look live. */
    private static function isoAt(int $dayOffset, int $hour, int $minute = 0): string
    {
        $d = new \DateTime('today');
        $d->modify("{$dayOffset} day");
        $d->setTime($hour, $minute, 0);

        return $d->format('Y-m-d\TH:i:s.000\Z');
    }

    /** @return list<array<string,mixed>> */
    public static function appointments(): array
    {
        $services = [];
        foreach (self::services() as $s) {
            $services[$s['id']] = $s;
        }

        $seed = 0;
        $appt = function (int $dayOffset, int $hour, int $minute, int $serviceId, int $professionalId, int $clientId, string $status) use (&$seed, $services): array {
            $s = $services[$serviceId];

            return [
                'id' => 1000 + $seed++,
                'serviceId' => $serviceId,
                'professionalId' => $professionalId,
                'clientId' => $clientId,
                'datetime' => self::isoAt($dayOffset, $hour, $minute),
                'duration' => $s['duration'],
                'price' => $s['price'],
                'status' => $status,
                'notes' => '',
                'commandId' => null,
            ];
        };

        $appointments = [
            // ---- Today (mixed statuses) ----
            $appt(0, 9, 0, 1, 1, 1, 'concluido'),
            $appt(0, 9, 30, 2, 2, 2, 'concluido'),
            $appt(0, 10, 0, 7, 3, 9, 'em_atendimento'),
            $appt(0, 10, 0, 10, 5, 3, 'em_atendimento'),
            $appt(0, 10, 30, 6, 2, 4, 'confirmado'),
            $appt(0, 11, 0, 13, 1, 5, 'confirmado'),
            $appt(0, 11, 30, 4, 2, 6, 'agendado'),
            $appt(0, 13, 0, 8, 3, 15, 'agendado'),
            $appt(0, 14, 0, 11, 5, 7, 'confirmado'),
            $appt(0, 14, 30, 2, 2, 10, 'agendado'),
            $appt(0, 15, 0, 1, 1, 11, 'agendado'),
            $appt(0, 15, 0, 12, 5, 13, 'agendado'),
            $appt(0, 16, 0, 9, 1, 8, 'cancelado'),
            $appt(0, 16, 30, 5, 2, 12, 'agendado'),
            $appt(0, 17, 0, 14, 4, 17, 'agendado'),
            // ---- Tomorrow ----
            $appt(1, 9, 0, 7, 3, 19, 'confirmado'),
            $appt(1, 9, 30, 2, 2, 14, 'agendado'),
            $appt(1, 10, 0, 1, 1, 16, 'confirmado'),
            $appt(1, 11, 0, 10, 5, 5, 'agendado'),
            $appt(1, 13, 30, 6, 2, 18, 'agendado'),
            $appt(1, 14, 0, 8, 3, 15, 'confirmado'),
            $appt(1, 15, 0, 13, 4, 1, 'agendado'),
            // ---- Day after ----
            $appt(2, 10, 0, 12, 5, 3, 'agendado'),
            $appt(2, 11, 0, 4, 2, 20, 'agendado'),
            $appt(2, 14, 0, 9, 3, 9, 'confirmado'),
            // ---- Yesterday (history) ----
            $appt(-1, 10, 0, 1, 1, 2, 'concluido'),
            $appt(-1, 11, 0, 7, 3, 5, 'concluido'),
            $appt(-1, 14, 0, 6, 2, 6, 'concluido'),
            $appt(-1, 15, 0, 11, 5, 11, 'concluido'),
            $appt(-1, 16, 0, 13, 4, 9, 'cancelado'),
            // ---- Two days ago ----
            $appt(-2, 9, 30, 2, 2, 4, 'concluido'),
            $appt(-2, 11, 0, 8, 3, 15, 'concluido'),
            $appt(-2, 14, 0, 10, 5, 7, 'concluido'),
        ];

        // Link appointments that already spawned a command (ids 1000..1003).
        $linked = [1000 => 9003, 1001 => 9004, 1002 => 9001, 1003 => 9002];
        foreach ($appointments as &$a) {
            if (isset($linked[$a['id']])) {
                $a['commandId'] = $linked[$a['id']];
            }
        }
        unset($a);

        return $appointments;
    }

    private static function commandTotal(array $items, float $discount): float
    {
        $sub = 0;
        foreach ($items as $i) {
            $sub += $i['price'] * $i['qty'];
        }

        return max(0, round(($sub - $discount) * 100) / 100);
    }

    private static function item(int $id, string $kind, int $refId, string $name, float $price, int $qty, ?int $professionalId): array
    {
        return ['id' => $id, 'kind' => $kind, 'refId' => $refId, 'name' => $name, 'price' => $price, 'qty' => $qty, 'professionalId' => $professionalId];
    }

    /** @return list<array<string,mixed>> */
    public static function commands(): array
    {
        $openCmdItems1 = [
            self::item(5000, 'servico', 7, 'Coloração completa', 280, 1, 3),
            self::item(5001, 'produto', 203, 'Máscara de reconstrução 250g', 72, 1, null),
        ];
        $openCmdItems2 = [
            self::item(5002, 'servico', 10, 'Manicure & esmaltação', 65, 1, 5),
            self::item(5003, 'produto', 208, 'Esmalte premium', 22, 1, null),
        ];
        $closedCmdItems1 = [
            self::item(5004, 'servico', 1, 'Corte feminino', 120, 1, 1),
            self::item(5005, 'servico', 13, 'Escova modeladora', 70, 1, 1),
            self::item(5006, 'produto', 201, 'Shampoo hidratante 300ml', 48, 1, null),
        ];
        $closedCmdItems2 = [
            self::item(5007, 'servico', 2, 'Corte masculino', 60, 1, 2),
        ];

        return [
            ['id' => 9001, 'code' => 'C-009001', 'clientId' => 9, 'professionalId' => 3, 'items' => $openCmdItems1, 'status' => 'aberta', 'discount' => 0, 'total' => self::commandTotal($openCmdItems1, 0), 'payment' => null, 'appointmentId' => 1002, 'openedAt' => self::isoAt(0, 10, 5), 'closedAt' => null],
            ['id' => 9002, 'code' => 'C-009002', 'clientId' => 3, 'professionalId' => 5, 'items' => $openCmdItems2, 'status' => 'aberta', 'discount' => 0, 'total' => self::commandTotal($openCmdItems2, 0), 'payment' => null, 'appointmentId' => 1003, 'openedAt' => self::isoAt(0, 10, 10), 'closedAt' => null],
            ['id' => 9003, 'code' => 'C-009003', 'clientId' => 1, 'professionalId' => 1, 'items' => $closedCmdItems1, 'status' => 'fechada', 'discount' => 20, 'total' => self::commandTotal($closedCmdItems1, 20), 'payment' => 'cartao', 'appointmentId' => 1000, 'openedAt' => self::isoAt(0, 9, 0), 'closedAt' => self::isoAt(0, 10, 5)],
            ['id' => 9004, 'code' => 'C-009004', 'clientId' => 2, 'professionalId' => 2, 'items' => $closedCmdItems2, 'status' => 'fechada', 'discount' => 0, 'total' => self::commandTotal($closedCmdItems2, 0), 'payment' => 'pix', 'appointmentId' => 1001, 'openedAt' => self::isoAt(0, 9, 30), 'closedAt' => self::isoAt(0, 10, 0)],
        ];
    }

    // ── Lookups & derived data (mirror salon/react src/data/query.ts) ──────────

    /** @return list<string> */
    public static function categories(): array
    {
        return ['corte', 'barba', 'coloracao', 'manicure', 'escova'];
    }

    public static function serviceBySlug(string $slug): ?array
    {
        foreach (self::services() as $s) {
            if ($s['slug'] === $slug) {
                return $s;
            }
        }

        return null;
    }

    public static function serviceById(?int $id): ?array
    {
        if ($id === null) {
            return null;
        }
        foreach (self::services() as $s) {
            if ($s['id'] === $id) {
                return $s;
            }
        }

        return null;
    }

    public static function professionalById(?int $id): ?array
    {
        if ($id === null) {
            return null;
        }
        foreach (self::professionals() as $p) {
            if ($p['id'] === $id) {
                return $p;
            }
        }

        return null;
    }

    public static function clientById(?int $id): ?array
    {
        if ($id === null) {
            return null;
        }
        foreach (self::clients() as $c) {
            if ($c['id'] === $id) {
                return $c;
            }
        }

        return null;
    }

    /** Featured/active services for the home page. @return list<array<string,mixed>> */
    public static function featuredServices(int $limit = 6): array
    {
        $list = array_filter(self::services(), fn ($s) => $s['active']);

        return array_slice(array_values($list), 0, $limit);
    }

    /** Active professionals. @return list<array<string,mixed>> */
    public static function activeProfessionals(): array
    {
        return array_values(array_filter(self::professionals(), fn ($p) => $p['active']));
    }

    /** Services grouped by category (preserving the canonical category order). @return array<string,list<array<string,mixed>>> */
    public static function servicesByCategory(): array
    {
        $out = [];
        foreach (self::categories() as $c) {
            $out[$c] = [];
        }
        foreach (self::services() as $s) {
            $out[$s['category']][] = $s;
        }

        return $out;
    }

    private static function ymd(string $iso): string
    {
        return substr($iso, 0, 10);
    }

    /** Dashboard KPI metrics (mirror salon/react computeMetrics). @return array<string,float|int> */
    public static function metrics(): array
    {
        $appointments = self::appointments();
        $commands = self::commands();
        $professionals = self::professionals();

        $todayKey = (new \DateTime('today'))->format('Y-m-d');

        $todayAppointments = count(array_filter(
            $appointments,
            fn ($a) => self::ymd($a['datetime']) === $todayKey && $a['status'] !== 'cancelado'
        ));

        $closedToday = array_filter(
            $commands,
            fn ($c) => $c['status'] === 'fechada' && $c['closedAt'] && self::ymd($c['closedAt']) === $todayKey
        );
        $revenue = array_sum(array_map(fn ($c) => $c['total'], $closedToday));
        $avgTicket = count($closedToday) ? $revenue / count($closedToday) : 0;

        $occ = self::occupancy();
        $totalBooked = array_sum(array_map(fn ($o) => $o['booked'], $occ));
        $totalAvail = array_sum(array_map(fn ($o) => $o['available'], $occ));
        $occupancyRate = $totalAvail > 0 ? (int) round(($totalBooked / $totalAvail) * 100) : 0;

        return [
            'todayAppointments' => $todayAppointments,
            'revenue' => round($revenue * 100) / 100,
            'avgTicket' => round($avgTicket * 100) / 100,
            'occupancy' => $occupancyRate,
        ];
    }

    /** Per-professional occupancy for today (booked vs. available minutes). @return list<array<string,mixed>> */
    public static function occupancy(): array
    {
        $appointments = self::appointments();
        $todayKey = (new \DateTime('today'))->format('Y-m-d');
        $weekday = (int) (new \DateTime('today'))->format('w');

        $out = [];
        foreach (self::professionals() as $p) {
            if (! $p['active']) {
                continue;
            }
            $window = $p['schedule'][$weekday] ?? null;
            $available = $window ? ($window[1] - $window[0]) * 60 : 0;
            $booked = array_sum(array_map(
                fn ($a) => $a['duration'],
                array_filter($appointments, fn ($a) => $a['professionalId'] === $p['id'] && $a['status'] !== 'cancelado' && self::ymd($a['datetime']) === $todayKey)
            ));
            $out[] = [
                'professionalId' => $p['id'],
                'name' => $p['name'],
                'booked' => $booked,
                'available' => $available,
                'rate' => $available > 0 ? (int) round(($booked / $available) * 100) : 0,
            ];
        }

        return $out;
    }

    /** Top requested services across non-cancelled appointments. @return list<array<string,mixed>> */
    public static function topServices(int $limit = 5): array
    {
        $map = [];
        foreach (self::appointments() as $a) {
            if ($a['status'] === 'cancelado') {
                continue;
            }
            $svc = self::serviceById($a['serviceId']);
            if (! $svc) {
                continue;
            }
            if (! isset($map[$a['serviceId']])) {
                $map[$a['serviceId']] = ['serviceId' => $a['serviceId'], 'name' => $svc['name'], 'count' => 0, 'revenue' => 0];
            }
            $map[$a['serviceId']]['count'] += 1;
            $map[$a['serviceId']]['revenue'] += $a['price'];
        }
        $list = array_values($map);
        usort($list, fn ($a, $b) => $b['count'] <=> $a['count']);

        return array_slice($list, 0, $limit);
    }

    /** Daily revenue from closed commands for the last $days days. @return list<array<string,mixed>> */
    public static function revenueSeries(int $days = 14): array
    {
        $commands = self::commands();
        $points = [];
        $now = new \DateTime('today');
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = (clone $now)->modify("-{$i} day");
            $dayStr = $d->format('Y-m-d');
            $onDay = array_filter(
                $commands,
                fn ($c) => $c['status'] === 'fechada' && $c['closedAt'] && self::ymd($c['closedAt']) === $dayStr
            );
            $points[] = [
                'date' => $dayStr,
                'total' => round(array_sum(array_map(fn ($c) => $c['total'], $onDay)) * 100) / 100,
                'count' => count($onDay),
            ];
        }

        return $points;
    }

    /** Today's open commands (mirror dashboard "comandas abertas"). @return list<array<string,mixed>> */
    public static function openCommands(): array
    {
        return array_values(array_filter(self::commands(), fn ($c) => $c['status'] === 'aberta'));
    }

    /** Today's appointments sorted by datetime. @return list<array<string,mixed>> */
    public static function todayAppointments(): array
    {
        $todayKey = (new \DateTime('today'))->format('Y-m-d');
        $list = array_filter(self::appointments(), fn ($a) => self::ymd($a['datetime']) === $todayKey);
        usort($list, fn ($a, $b) => strtotime($a['datetime']) <=> strtotime($b['datetime']));

        return array_values($list);
    }
}
