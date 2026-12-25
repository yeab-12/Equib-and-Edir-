<?php

namespace App\Support;

/**
 * Single source of truth for the frontend-only demo.
 * All values are fake demo data; nothing is persisted to a database.
 */
class DemoData
{
    public static function roles(): array
    {
        return [
            'super_admin' => 'Super Admin',
            'group_admin' => 'Group Admin',
            'treasurer' => 'Treasurer',
            'member' => 'Member',
        ];
    }

    public static function menuItems(string $role): array
    {
        $items = [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'route' => 'demo.dashboard', 'icon' => 'home', 'roles' => ['super_admin', 'group_admin', 'treasurer', 'member']],
            ['key' => 'groups', 'label' => 'Groups', 'route' => 'demo.groups.index', 'icon' => 'users', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
            ['key' => 'members', 'label' => 'Members', 'route' => 'demo.members.index', 'icon' => 'user-group', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
            ['key' => 'contributions', 'label' => 'Contributions', 'route' => 'demo.contributions.index', 'icon' => 'banknotes', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
            ['key' => 'draws', 'label' => 'Draws', 'route' => 'demo.draws.index', 'icon' => 'gift', 'roles' => ['super_admin', 'group_admin', 'treasurer', 'member']],
            ['key' => 'payouts', 'label' => 'Payouts', 'route' => 'demo.payouts.index', 'icon' => 'arrow-up-right', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
            ['key' => 'claims', 'label' => 'Idir Claims', 'route' => 'demo.claims.index', 'icon' => 'document', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
            ['key' => 'expenses', 'label' => 'Expenses', 'route' => 'demo.expenses.index', 'icon' => 'receipt', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
            ['key' => 'sms', 'label' => 'SMS', 'route' => 'demo.sms.index', 'icon' => 'chat', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
            ['key' => 'reports', 'label' => 'Reports', 'route' => 'demo.reports.index', 'icon' => 'chart', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
            ['key' => 'my-contributions', 'label' => 'My contributions', 'route' => 'demo.member.contributions', 'icon' => 'banknotes', 'roles' => ['member']],
            ['key' => 'my-receipts', 'label' => 'My receipts', 'route' => 'demo.member.receipts', 'icon' => 'receipt', 'roles' => ['member']],
            ['key' => 'my-group', 'label' => 'My group', 'route' => 'demo.member.group', 'icon' => 'users', 'roles' => ['member']],
            ['key' => 'announcements', 'label' => 'Announcements', 'route' => 'demo.announcements.index', 'icon' => 'megaphone', 'roles' => ['super_admin', 'group_admin', 'treasurer', 'member']],
            ['key' => 'audit', 'label' => 'Audit log', 'route' => 'demo.audit.index', 'icon' => 'document', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
            ['key' => 'my-profile', 'label' => 'My profile', 'route' => 'demo.member.profile', 'icon' => 'cog', 'roles' => ['member']],
            ['key' => 'settings', 'label' => 'Settings', 'route' => 'demo.settings.index', 'icon' => 'cog', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
        ];

        return array_values(array_filter($items, fn (array $item) => in_array($role, $item['roles'], true)));
    }

    public static function notifications(): array
    {
        return [
            ['title' => 'Payment received', 'message' => 'Abebe Kebede paid 1,500.00 ETB for Round 5.', 'time' => '10 minutes ago'],
            ['title' => 'Draw reminder', 'message' => 'Addis Unity Equb Round 5 draw is scheduled for 21 Dec 2026.', 'time' => '2 hours ago'],
            ['title' => 'Late payment', 'message' => '2 members are late and 1 payment is partial this round.', 'time' => 'Today'],
        ];
    }

    private static function et(string $date): string
    {
        try {
            return EthiopianDate::fromGregorian($date)->format('en');
        } catch (\Throwable) {
            return $date;
        }
    }

    public static function groups(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Addis Unity Equb',
                'type' => 'Equb',
                'category' => 'Business savings',
                'status' => 'active',
                'members' => 12,
                'max_members' => 12,
                'membership_type' => 'Fixed membership',
                'amount' => '1,500.00 ETB',
                'frequency' => 'Weekly',
                'start_date' => '2026-09-11',
                'start_date_et' => self::et('2026-09-11'),
                'end_date' => '2027-09-10',
                'draw_schedule' => 'Weekly · Sunday after contributions',
                'draw_type' => 'Random draw (demo)',
                'payout_rules' => 'One winner per round; whole pot paid after round collection.',
                'administrator' => 'Dawit Bekele',
                'treasurer' => 'Sara Alemu',
                'description' => 'Weekly savings equb for small business owners in Addis Ababa.',
            ],
            [
                'id' => 2,
                'name' => 'Mercy Idir',
                'type' => 'Idir',
                'category' => 'Community support',
                'status' => 'active',
                'members' => 20,
                'max_members' => 25,
                'membership_type' => 'Family membership',
                'amount' => '300.00 ETB',
                'frequency' => 'Monthly',
                'start_date' => '2026-01-09',
                'start_date_et' => self::et('2026-01-09'),
                'end_date' => 'Ongoing',
                'draw_schedule' => 'No draws',
                'draw_type' => 'Not applicable',
                'payout_rules' => 'Funeral, medical emergency, and approved community support claims.',
                'administrator' => 'Dawit Bekele',
                'treasurer' => 'Sara Alemu',
                'description' => 'Community support idir for family emergencies and funeral assistance.',
            ],
            [
                'id' => 3,
                'name' => 'Tigat Women Equb',
                'type' => 'Equb',
                'category' => 'Women entrepreneurs',
                'status' => 'draft',
                'members' => 8,
                'max_members' => 10,
                'membership_type' => 'Open membership',
                'amount' => '2,000.00 ETB',
                'frequency' => 'Monthly',
                'start_date' => '2026-12-21',
                'start_date_et' => self::et('2026-12-21'),
                'end_date' => '2027-08-21',
                'draw_schedule' => 'Monthly · First Sunday',
                'draw_type' => 'Fixed rotation',
                'payout_rules' => 'Fixed rotation order agreed by members at registration.',
                'administrator' => 'Hanna Girma',
                'treasurer' => 'Meron Assefa',
                'description' => 'Monthly equb for women entrepreneurs, currently in draft setup.',
            ],
        ];
    }

    public static function members(): array
    {
        return [
            ['id' => 1, 'name' => 'Abebe Kebede', 'phone' => '+251911223344', 'group' => 'Addis Unity Equb', 'role' => 'Member', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
            ['id' => 2, 'name' => 'Sara Alemu', 'phone' => '+251922334455', 'group' => 'Addis Unity Equb', 'role' => 'Treasurer', 'status' => 'active', 'slots' => 1, 'balance' => '750.00 ETB'],
            ['id' => 3, 'name' => 'Mulugeta Tadesse', 'phone' => '+251933445566', 'group' => 'Addis Unity Equb', 'role' => 'Member', 'status' => 'active', 'slots' => 2, 'balance' => '3,000.00 ETB'],
            ['id' => 4, 'name' => 'Hanna Girma', 'phone' => '+251944556677', 'group' => 'Mercy Idir', 'role' => 'Member', 'status' => 'active', 'slots' => 1, 'balance' => '300.00 ETB'],
            ['id' => 5, 'name' => 'Dawit Bekele', 'phone' => '+251955667788', 'group' => 'Mercy Idir', 'role' => 'Group Admin', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
            ['id' => 6, 'name' => 'Lulit Tesfaye', 'phone' => '+251966778899', 'group' => 'Tigat Women Equb', 'role' => 'Member', 'status' => 'inactive', 'slots' => 1, 'balance' => '2,000.00 ETB'],
            ['id' => 7, 'name' => 'Tigist Haile', 'phone' => '+251977889900', 'group' => 'Addis Unity Equb', 'role' => 'Member', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
            ['id' => 8, 'name' => 'Yonas Petros', 'phone' => '+251988991100', 'group' => 'Addis Unity Equb', 'role' => 'Member', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
            ['id' => 9, 'name' => 'Rahel Worku', 'phone' => '+251999112233', 'group' => 'Addis Unity Equb', 'role' => 'Member', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
            ['id' => 10, 'name' => 'Meron Assefa', 'phone' => '+251911334455', 'group' => 'Mercy Idir', 'role' => 'Treasurer', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
            ['id' => 11, 'name' => 'Solomon Desta', 'phone' => '+251922445566', 'group' => 'Mercy Idir', 'role' => 'Member', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
            ['id' => 12, 'name' => 'Saba Mamo', 'phone' => '+251933556677', 'group' => 'Tigat Women Equb', 'role' => 'Member', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
        ];
    }

    public static function contributions(): array
    {
        $rows = [
            ['id' => 1, 'round' => 'Round 5', 'member' => 'Abebe Kebede', 'group' => 'Addis Unity Equb', 'due_date' => '2026-12-14', 'amount' => '1,500.00 ETB', 'paid' => '1,500.00 ETB', 'status' => 'PAID', 'method' => 'Cash'],
            ['id' => 2, 'round' => 'Round 5', 'member' => 'Sara Alemu', 'group' => 'Addis Unity Equb', 'due_date' => '2026-12-14', 'amount' => '1,500.00 ETB', 'paid' => '750.00 ETB', 'status' => 'PARTIAL', 'method' => 'Telebirr'],
            ['id' => 3, 'round' => 'Round 5', 'member' => 'Mulugeta Tadesse', 'group' => 'Addis Unity Equb', 'due_date' => '2026-12-14', 'amount' => '3,000.00 ETB', 'paid' => '0.00 ETB', 'status' => 'LATE', 'method' => '-'],
            ['id' => 4, 'round' => 'Round 5', 'member' => 'Tigist Haile', 'group' => 'Addis Unity Equb', 'due_date' => '2026-12-14', 'amount' => '1,500.00 ETB', 'paid' => '1,500.00 ETB', 'status' => 'PAID', 'method' => 'Telebirr'],
            ['id' => 5, 'round' => 'Round 5', 'member' => 'Yonas Petros', 'group' => 'Addis Unity Equb', 'due_date' => '2026-12-14', 'amount' => '1,500.00 ETB', 'paid' => '1,500.00 ETB', 'status' => 'PAID', 'method' => 'Cash'],
            ['id' => 6, 'round' => 'Round 5', 'member' => 'Rahel Worku', 'group' => 'Addis Unity Equb', 'due_date' => '2026-12-14', 'amount' => '1,500.00 ETB', 'paid' => '1,500.00 ETB', 'status' => 'PAID', 'method' => 'Bank'],
            ['id' => 7, 'round' => 'December', 'member' => 'Hanna Girma', 'group' => 'Mercy Idir', 'due_date' => '2026-12-10', 'amount' => '300.00 ETB', 'paid' => '0.00 ETB', 'status' => 'UNPAID', 'method' => '-'],
            ['id' => 8, 'round' => 'December', 'member' => 'Dawit Bekele', 'group' => 'Mercy Idir', 'due_date' => '2026-12-10', 'amount' => '300.00 ETB', 'paid' => '300.00 ETB', 'status' => 'PAID', 'method' => 'Cash'],
            ['id' => 9, 'round' => 'December', 'member' => 'Meron Assefa', 'group' => 'Mercy Idir', 'due_date' => '2026-12-10', 'amount' => '300.00 ETB', 'paid' => '300.00 ETB', 'status' => 'PAID', 'method' => 'Telebirr'],
            ['id' => 10, 'round' => 'Round 1', 'member' => 'Lulit Tesfaye', 'group' => 'Tigat Women Equb', 'due_date' => '2026-12-01', 'amount' => '2,000.00 ETB', 'paid' => '0.00 ETB', 'status' => 'LATE', 'method' => '-'],
        ];

        return array_map(fn (array $row) => array_merge($row, ['due_date_et' => self::et($row['due_date'])]), $rows);
    }

    public static function draws(): array
    {
        return [
            ['id' => 1, 'group' => 'Addis Unity Equb', 'round' => 'Round 4', 'date' => '2026-12-07', 'date_et' => self::et('2026-12-07'), 'winner' => 'Sara Alemu', 'amount' => '18,000.00 ETB', 'status' => 'confirmed'],
            ['id' => 2, 'group' => 'Addis Unity Equb', 'round' => 'Round 5', 'date' => '2026-12-21', 'date_et' => self::et('2026-12-21'), 'winner' => '-', 'amount' => '18,000.00 ETB', 'status' => 'scheduled'],
            ['id' => 3, 'group' => 'Tigat Women Equb', 'round' => 'Round 1', 'date' => '2027-01-05', 'date_et' => self::et('2027-01-05'), 'winner' => '-', 'amount' => '16,000.00 ETB', 'status' => 'scheduled'],
        ];
    }

    public static function claims(): array
    {
        return [
            ['id' => 1, 'member' => 'Hanna Girma', 'group' => 'Mercy Idir', 'type' => 'Medical', 'amount' => '5,000.00 ETB', 'date' => '2026-12-05', 'date_et' => self::et('2026-12-05'), 'status' => 'pending'],
            ['id' => 2, 'member' => 'Dawit Bekele', 'group' => 'Mercy Idir', 'type' => 'Funeral', 'amount' => '10,000.00 ETB', 'date' => '2026-11-20', 'date_et' => self::et('2026-11-20'), 'status' => 'approved'],
            ['id' => 3, 'member' => 'Abebe Kebede', 'group' => 'Mercy Idir', 'type' => 'Wedding', 'amount' => '3,000.00 ETB', 'date' => '2026-11-02', 'date_et' => self::et('2026-11-02'), 'status' => 'rejected'],
        ];
    }

    public static function smsLogs(): array
    {
        return [
            ['id' => 1, 'to' => '+251911223344', 'member' => 'Abebe Kebede', 'message' => 'Your payment of 1,500.00 ETB was received. Thank you.', 'type' => 'Payment', 'status' => 'sent', 'date' => '2026-12-14 09:30'],
            ['id' => 2, 'to' => '+251933445566', 'member' => 'Mulugeta Tadesse', 'message' => 'Reminder: your Equb contribution is overdue.', 'type' => 'Reminder', 'status' => 'sent', 'date' => '2026-12-15 18:00'],
            ['id' => 3, 'to' => '+251944556677', 'member' => 'Hanna Girma', 'message' => 'Your claim is under review.', 'type' => 'Claim', 'status' => 'failed', 'date' => '2026-12-05 11:15'],
        ];
    }

    public static function payouts(): array
    {
        return [
            ['id' => 1, 'group' => 'Addis Unity Equb', 'round' => 'Round 4', 'winner' => 'Sara Alemu', 'amount' => '18,000.00 ETB', 'date' => '2026-12-07', 'date_et' => self::et('2026-12-07'), 'status' => 'paid'],
            ['id' => 2, 'group' => 'Addis Unity Equb', 'round' => 'Round 3', 'winner' => 'Yonas Petros', 'amount' => '18,000.00 ETB', 'date' => '2026-11-30', 'date_et' => self::et('2026-11-30'), 'status' => 'paid'],
            ['id' => 3, 'group' => 'Mercy Idir', 'round' => 'Funeral claim', 'winner' => 'Dawit Bekele', 'amount' => '10,000.00 ETB', 'date' => '2026-12-16', 'date_et' => self::et('2026-12-16'), 'status' => 'pending'],
        ];
    }

    public static function expenses(): array
    {
        return [
            ['id' => 1, 'group' => 'Mercy Idir', 'category' => 'Office supplies', 'amount' => '450.00 ETB', 'date' => '2026-12-02', 'date_et' => self::et('2026-12-02'), 'status' => 'approved', 'by' => 'Dawit Bekele'],
            ['id' => 2, 'group' => 'Mercy Idir', 'category' => 'Hall rent', 'amount' => '1,200.00 ETB', 'date' => '2026-12-10', 'date_et' => self::et('2026-12-10'), 'status' => 'pending', 'by' => 'Sara Alemu'],
        ];
    }

    private static function amountToFloat(string $amount): float
    {
        return (float) str_replace(',', '', str_replace(' ETB', '', $amount));
    }

    private static function money(float $amount): string
    {
        return number_format($amount, 2, '.', ',').' ETB';
    }

    public static function filterByGroup(array $rows, ?string $group, string $key = 'group'): array
    {
        if ($group === null || $group === '' || $group === 'all') {
            return $rows;
        }

        return array_values(array_filter($rows, fn (array $row) => ($row[$key] ?? null) === $group));
    }

    public static function dashboardStats(?string $group = null): array
    {
        $contributions = self::filterByGroup(self::contributions(), $group);
        $collected = array_sum(array_map(fn ($c) => self::amountToFloat($c['paid']), $contributions));
        $unpaid = array_sum(array_map(
            fn ($c) => self::amountToFloat($c['amount']) - self::amountToFloat($c['paid']),
            $contributions
        ));
        $outstanding = count(array_filter($contributions, fn ($c) => $c['status'] !== 'PAID'));
        $groups = self::filterByGroup(self::groups(), $group, 'name');
        $activeGroups = count(array_filter($groups, fn ($g) => $g['status'] === 'active'));
        $pendingPayouts = count(array_filter(self::filterByGroup(self::payouts(), $group), fn ($p) => $p['status'] !== 'paid'));
        $equbBalance = $group === 'Mercy Idir' ? 0.0 : ($group ? 18000.0 : 22000.0);
        $idirBalance = ($group !== null && $group !== 'all' && $group !== 'Mercy Idir') ? 0.0 : self::amountToFloat(self::fundSummary()['balance']);

        return [
            ['label' => 'Total members', 'value' => (string) ($group ? count(array_filter(self::members(), fn ($m) => $m['group'] === $group)) : count(self::members())), 'hint' => $group ? 'Sample profiles in '.$group : 'Demo profiles across 3 groups', 'tone' => 'emerald'],
            ['label' => 'Active groups', 'value' => (string) $activeGroups, 'hint' => $group ? 'Selected group' : '1 group in draft setup', 'tone' => 'emerald'],
            ['label' => 'Collected this month', 'value' => self::money($collected), 'hint' => 'December 2026', 'tone' => 'amber'],
            ['label' => 'Unpaid contributions', 'value' => self::money($unpaid), 'hint' => $outstanding.' members need follow-up', 'tone' => 'red'],
            ['label' => 'Equb fund balance', 'value' => self::money($equbBalance), 'hint' => $group ? 'Selected Equb pot' : 'Addis Unity + Tigat', 'tone' => 'stone'],
            ['label' => 'Idir fund balance', 'value' => self::money($idirBalance), 'hint' => 'Mercy Idir fund', 'tone' => 'stone'],
            ['label' => 'Pending payouts', 'value' => (string) $pendingPayouts, 'hint' => 'Approved claim awaiting release', 'tone' => 'amber'],
            ['label' => 'Outstanding payments', 'value' => (string) $outstanding, 'hint' => 'Late or partial this round', 'tone' => 'red'],
        ];
    }

    public static function collectionChart(string $period = '6m', ?string $group = null): array
    {
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $values = [8200, 9100, 9800, 10400, 11200, 11800, 12500, 13100, 13900, 14500, 15200, 7350];

        if ($group !== null && $group !== 'all') {
            $groupContribs = self::filterByGroup(self::contributions(), $group);
            $groupDec = array_sum(array_map(fn ($c) => self::amountToFloat($c['paid']), $groupContribs));
            $ratio = $values[11] > 0 ? $groupDec / $values[11] : 0;
            $values = array_map(fn ($v) => (int) round($v * $ratio), $values);
        }

        $months = match ($period) {
            '3m' => 3,
            '1m' => 1,
            '12m' => 12,
            default => 6,
        };

        return [
            'labels' => array_slice($labels, -$months),
            'values' => array_slice($values, -$months),
        ];
    }

    public static function paidVsUnpaidChart(?string $group = null): array
    {
        $counts = ['PAID' => 0, 'PARTIAL' => 0, 'LATE' => 0, 'UNPAID' => 0];
        foreach (self::filterByGroup(self::contributions(), $group) as $row) {
            if (isset($counts[$row['status']])) {
                $counts[$row['status']]++;
            }
        }

        return [
            'labels' => ['Paid', 'Partial', 'Late', 'Unpaid'],
            'values' => array_values($counts),
        ];
    }

    public static function lateMembers(): array
    {
        $late = [];
        foreach (self::contributions() as $row) {
            if (in_array($row['status'], ['LATE', 'UNPAID', 'PARTIAL'], true)) {
                $due = new \DateTimeImmutable($row['due_date']);
                $daysLate = max(0, (int) $due->diff(new \DateTimeImmutable('2026-12-24'))->days);
                $phone = self::memberPhone($row['member']);
                $late[] = [
                    'name' => $row['member'],
                    'group' => $row['group'],
                    'amount' => self::money(self::amountToFloat($row['amount']) - self::amountToFloat($row['paid'])),
                    'due_date' => $row['due_date'],
                    'days_late' => $daysLate,
                    'phone' => $phone,
                ];
            }
        }

        return $late;
    }

    private static function memberPhone(string $name): string
    {
        foreach (self::members() as $member) {
            if ($member['name'] === $name) {
                return $member['phone'];
            }
        }

        return '-';
    }

    public static function recentTransactions(?string $group = null): array
    {
        $rows = [];
        $index = 1042;
        foreach (array_reverse(self::filterByGroup(self::contributions(), $group)) as $row) {
            if ($row['paid'] === '0.00 ETB') {
                continue;
            }
            $rows[] = [
                'ref' => 'TXN-'.$index--,
                'member' => $row['member'],
                'group' => $row['group'],
                'type' => 'Contribution',
                'amount' => self::amountToFloat($row['paid']),
                'date' => $row['due_date'],
                'status' => $row['status'] === 'PARTIAL' ? 'Pending' : 'Paid',
            ];
        }
        foreach (array_reverse(self::filterByGroup(self::payouts(), $group)) as $payout) {
            if ($payout['status'] !== 'paid') {
                continue;
            }
            $rows[] = [
                'ref' => 'TXN-'.$index--,
                'member' => $payout['winner'],
                'group' => $payout['group'],
                'type' => 'Payout',
                'amount' => self::amountToFloat($payout['amount']),
                'date' => $payout['date'],
                'status' => 'Completed',
            ];
        }
        usort($rows, fn ($a, $b) => strcmp($b['date'], $a['date']));

        return array_slice($rows, 0, 6);
    }

    public static function recentActivities(?string $group = null): array
    {
        $activities = [
            ['group' => 'Addis Unity Equb', 'title' => 'Payment recorded', 'detail' => 'Tigist Haile paid 1,500.00 ETB to Addis Unity Equb.', 'date' => '2026-12-14', 'tone' => 'emerald'],
            ['group' => 'Mercy Idir', 'title' => 'Claim approved', 'detail' => 'Dawit Bekele Funeral claim of 10,000.00 ETB approved for payout.', 'date' => '2026-12-12', 'tone' => 'emerald'],
            ['group' => 'Addis Unity Equb', 'title' => 'Draw scheduled', 'detail' => 'Addis Unity Equb Round 5 scheduled for 21 Dec 2026.', 'date' => '2026-12-10', 'tone' => 'amber'],
            ['group' => 'Mercy Idir', 'title' => 'Claim submitted', 'detail' => 'Hanna Girma submitted a 5,000.00 ETB medical claim to Mercy Idir.', 'date' => '2026-12-05', 'tone' => 'red'],
        ];

        return self::filterByGroup($activities, $group);
    }

    public static function groupComparisonChart(?string $group = null): array
    {
        $totals = [];
        foreach (self::filterByGroup(self::contributions(), $group) as $row) {
            $totals[$row['group']] = ($totals[$row['group']] ?? 0) + self::amountToFloat($row['paid']);
        }

        return [
            'labels' => array_keys($totals),
            'values' => array_values($totals),
        ];
    }

    public static function financialOverviewChart(): array
    {
        $fund = self::fundSummary();

        return [
            'labels' => ['Income', 'Expenses', 'Benefits', 'Balance'],
            'values' => [
                self::amountToFloat($fund['fees']) + self::amountToFloat($fund['donations']),
                self::amountToFloat($fund['expenses']),
                self::amountToFloat($fund['benefits']),
                self::amountToFloat($fund['balance']),
            ],
        ];
    }

    public static function upcomingDraws(): array
    {
        return array_values(array_filter(self::draws(), fn ($d) => $d['status'] === 'scheduled'));
    }

    public static function group(int $id): ?array
    {
        foreach (self::groups() as $group) {
            if ($group['id'] === $id) {
                return $group;
            }
        }

        return null;
    }

    public static function groupMembers(int $groupId): array
    {
        $group = self::group($groupId);
        if (! $group) {
            return [];
        }

        return array_values(array_filter(
            self::members(),
            fn (array $m) => $m['group'] === $group['name'],
        ));
    }

    public static function groupRounds(int $groupId): array
    {
        $group = self::group($groupId);
        if (! $group || $group['type'] !== 'Equb') {
            return [];
        }

        if ($groupId === 3) {
            return [
                ['round' => 'Round 1', 'date' => '2027-01-05', 'status' => 'scheduled', 'winner' => '-', 'amount' => '16,000.00 ETB'],
            ];
        }

        return [
            ['round' => 'Round 4', 'date' => '2026-12-07', 'status' => 'completed', 'winner' => 'Sara Alemu', 'amount' => '18,000.00 ETB'],
            ['round' => 'Round 3', 'date' => '2026-11-30', 'status' => 'completed', 'winner' => 'Yonas Petros', 'amount' => '18,000.00 ETB'],
            ['round' => 'Round 2', 'date' => '2026-10-18', 'status' => 'completed', 'winner' => 'Tigist Haile', 'amount' => '18,000.00 ETB'],
            ['round' => 'Round 1', 'date' => '2026-09-18', 'status' => 'completed', 'winner' => 'Abebe Kebede', 'amount' => '18,000.00 ETB'],
            ['round' => 'Round 5', 'date' => '2026-12-21', 'status' => 'scheduled', 'winner' => '-', 'amount' => '18,000.00 ETB'],
        ];
    }

    public static function member(int $id): ?array
    {
        foreach (self::members() as $member) {
            if ($member['id'] === $id) {
                $member['email'] = strtolower(str_replace(' ', '.', $member['name'])).'@equb.test';
                $member['joined_date'] = '2026-09-11';
                $member['joined_date_et'] = self::et('2026-09-11');
                $member['guarantor'] = 'Bekele Teshome';
                $member['guarantor_phone'] = '+251977889900';
                $member['address'] = 'Addis Ababa, Ethiopia';
                $member['emergency_contact'] = 'Bekele Teshome · +251977889900';
                return $member;
            }
        }

        return null;
    }

    public static function memberHistory(int $memberId): array
    {
        $member = self::member($memberId) ?? self::member(1);
        $rows = [];

        foreach (self::contributions() as $row) {
            if ($row['member'] !== $member['name']) {
                continue;
            }
            $rows[] = [
                'date' => $row['due_date'],
                'type' => 'Contribution',
                'amount' => $row['paid'] !== '0.00 ETB' ? $row['paid'] : $row['amount'],
                'status' => $row['status'],
                'note' => $row['round'].' contribution ('.$row['group'].')',
            ];
        }

        foreach (self::payouts() as $payout) {
            if ($payout['winner'] !== $member['name']) {
                continue;
            }
            $rows[] = [
                'date' => $payout['date'],
                'type' => 'Payout',
                'amount' => $payout['amount'],
                'status' => strtoupper($payout['status']),
                'note' => $payout['round'].' ('.$payout['group'].')',
            ];
        }

        usort($rows, fn ($a, $b) => strcmp($b['date'], $a['date']));

        return $rows;
    }

    public static function importErrors(): array
    {
        return [
            ['row' => 2, 'name' => 'Aster Bekele', 'phone' => '09123', 'error' => 'Phone number is not valid. Use +2519XXXXXXXX.'],
            ['row' => 4, 'name' => '', 'phone' => '+251911556677', 'error' => 'Name is required.'],
            ['row' => 7, 'name' => 'Samuel Desta', 'phone' => '+251911223344', 'error' => 'Phone number already exists in this group.'],
        ];
    }

    public static function penalties(): array
    {
        return [
            ['id' => 1, 'member' => 'Mulugeta Tadesse', 'group' => 'Addis Unity Equb', 'reason' => 'Late payment', 'amount' => '50.00 ETB', 'date' => '2026-12-15', 'status' => 'UNPAID'],
            ['id' => 2, 'member' => 'Lulit Tesfaye', 'group' => 'Tigat Women Equb', 'reason' => 'Missed round', 'amount' => '100.00 ETB', 'date' => '2026-12-02', 'status' => 'PAID'],
            ['id' => 3, 'member' => 'Hanna Girma', 'group' => 'Mercy Idir', 'reason' => 'Late payment', 'amount' => '30.00 ETB', 'date' => '2026-12-11', 'status' => 'PENDING'],
        ];
    }

    public static function receipt(int $id = 1): array
    {
        $contribution = null;
        foreach (self::contributions() as $row) {
            if ($row['id'] === $id) {
                $contribution = $row;
                break;
            }
        }
        $contribution ??= self::contributions()[0];

        return [
            'id' => $id,
            'number' => 'RCPT-2026-'.str_pad((string) $id, 4, '0', STR_PAD_LEFT),
            'member' => $contribution['member'],
            'group' => $contribution['group'],
            'amount' => $contribution['paid'] !== '0.00 ETB' ? $contribution['paid'] : $contribution['amount'],
            'method' => $contribution['method'] === '-' ? 'Cash' : $contribution['method'],
            'reference' => 'TXN-'.(1042 - $contribution['id']),
            'date' => $contribution['due_date'],
            'date_et' => $contribution['due_date_et'],
            'round' => $contribution['round'],
            'received_by' => 'Sara Alemu',
        ];
    }

    public static function reportRows(string $type): array
    {
        $collection = [];
        foreach (self::contributions() as $row) {
            if ($row['paid'] === '0.00 ETB') {
                continue;
            }
            $collection[] = [
                'date' => $row['due_date'],
                'group' => $row['group'],
                'member' => $row['member'],
                'amount' => $row['paid'],
                'method' => $row['method'],
                'status' => $row['status'],
            ];
        }

        $unpaid = [];
        foreach (self::lateMembers() as $row) {
            $unpaid[] = [
                'member' => $row['name'],
                'group' => $row['group'],
                'due_date' => $row['due_date'],
                'amount' => $row['amount'],
                'days_late' => $row['days_late'],
                'status' => 'LATE',
            ];
        }

        $payouts = array_map(fn ($p) => [
            'date' => $p['date'],
            'group' => $p['group'],
            'winner' => $p['winner'],
            'amount' => $p['amount'],
            'status' => strtoupper($p['status']),
        ], self::payouts());

        $reports = [
            'collection' => $collection,
            'unpaid' => $unpaid,
            'penalty' => array_map(fn ($p) => [
                'member' => $p['member'],
                'group' => $p['group'],
                'reason' => $p['reason'],
                'amount' => $p['amount'],
                'status' => $p['status'],
            ], self::penalties()),
            'payout' => $payouts,
            'statement' => [
                ['date' => '2026-12-14', 'description' => 'Round 5 contribution', 'in' => '1,500.00 ETB', 'out' => '-', 'balance' => '1,500.00 ETB'],
                ['date' => '2026-12-07', 'description' => 'Round 4 payout received', 'in' => '-', 'out' => '18,000.00 ETB', 'balance' => '18,000.00 ETB'],
            ],
            'summary' => array_map(function (array $g) {
                $contribs = array_filter(self::contributions(), fn ($c) => $c['group'] === $g['name']);
                $collected = array_sum(array_map(fn ($c) => self::amountToFloat($c['paid']), $contribs));
                $unpaid = array_sum(array_map(
                    fn ($c) => self::amountToFloat($c['amount']) - self::amountToFloat($c['paid']),
                    $contribs
                ));

                return [
                    'group' => $g['name'],
                    'members' => $g['members'],
                    'collected' => self::money($collected),
                    'unpaid' => self::money($unpaid),
                    'status' => strtoupper($g['status']),
                ];
            }, self::groups()),
            'fund' => [
                ['date' => '2026-12-10', 'type' => 'Fee', 'description' => 'Monthly member fees', 'amount' => '+12,000.00 ETB', 'balance' => '12,000.00 ETB'],
                ['date' => '2026-12-08', 'type' => 'Donation', 'description' => 'Community donations', 'amount' => '+3,500.00 ETB', 'balance' => '15,500.00 ETB'],
                ['date' => '2026-12-05', 'type' => 'Benefit', 'description' => 'Medical claims paid', 'amount' => '-8,000.00 ETB', 'balance' => '7,500.00 ETB'],
                ['date' => '2026-12-02', 'type' => 'Expense', 'description' => 'Office and hall expenses', 'amount' => '-1,650.00 ETB', 'balance' => '5,850.00 ETB'],
            ],
            'audit' => array_map(fn ($l) => [
                'date' => $l['date'],
                'user' => $l['user'],
                'action' => $l['action'],
                'old' => $l['old'],
                'new' => $l['new'],
            ], self::auditLogs()),
        ];

        return $reports[$type] ?? $reports['collection'];
    }

    public static function claim(int $id): ?array
    {
        foreach (self::claims() as $claim) {
            if ($claim['id'] === $id) {
                $claim['description'] = 'Member requested support for '.strtolower($claim['type']).' case.';
                $claim['documents'] = ['medical-note.jpg', 'id-copy.pdf'];
                $claim['submitted_by'] = $claim['member'];
                return $claim;
            }
        }

        return null;
    }

    public static function fundSummary(): array
    {
        return [
            'fees' => '12,000.00 ETB',
            'donations' => '3,500.00 ETB',
            'benefits' => '8,000.00 ETB',
            'expenses' => '1,650.00 ETB',
            'balance' => '5,850.00 ETB',
        ];
    }

    public static function fundChart(): array
    {
        return ['labels' => ['Fees', 'Donations', 'Benefits', 'Expenses'], 'values' => [12000, 3500, 8000, 1650]];
    }

    public static function smsTemplates(): array
    {
        return [
            ['id' => 1, 'name' => 'Payment reminder', 'en' => 'Hello {name}, your payment of {amount} is due on {date}.', 'am' => 'ሰላም {name}፣ የ{amount} ክፍያዎ በ{date} ይጠበቃል።'],
            ['id' => 2, 'name' => 'Payment received', 'en' => 'Hello {name}, we received your payment of {amount}. Thank you.', 'am' => 'ሰላም {name}፣ የ{amount} ክፍያዎን ተቀብለናል። እናመሰግናለን።'],
            ['id' => 3, 'name' => 'Draw day notice', 'en' => 'Hello {name}, the {group} draw is on {date}.', 'am' => 'ሰላም {name}፣ የ{group} ዕጣ መጎተት በ{date} ይካሄዳል።'],
        ];
    }

    public static function announcements(): array
    {
        return [
            ['id' => 1, 'title' => 'Monthly meeting', 'body' => 'The next Mercy Idir meeting is on Sunday at 2:00 PM.', 'group' => 'Mercy Idir', 'date' => '2026-12-18', 'date_et' => self::et('2026-12-18')],
            ['id' => 2, 'title' => 'Draw day', 'body' => 'Round 5 draw will happen after all payments are checked.', 'group' => 'Addis Unity Equb', 'date' => '2026-12-19', 'date_et' => self::et('2026-12-19')],
            ['id' => 3, 'title' => 'Office closed', 'body' => 'The office will be closed on Friday afternoon.', 'group' => 'All groups', 'date' => '2026-12-20', 'date_et' => self::et('2026-12-20')],
        ];
    }

    public static function meetingMinutes(): array
    {
        return [
            ['id' => 1, 'group' => 'Mercy Idir', 'date' => '2026-12-10', 'title' => 'December meeting', 'summary' => 'Members reviewed two claims and approved one support payment.'],
            ['id' => 2, 'group' => 'Mercy Idir', 'date' => '2026-11-10', 'title' => 'November meeting', 'summary' => 'Members discussed late payments and updated contact numbers.'],
        ];
    }

    public static function auditLogs(): array
    {
        return [
            ['date' => '2026-12-14 09:30', 'user' => 'Sara Alemu', 'action' => 'Recorded payment', 'old' => 'UNPAID', 'new' => 'PAID'],
            ['date' => '2026-12-13 11:00', 'user' => 'Dawit Bekele', 'action' => 'Updated member phone', 'old' => '+251900000000', 'new' => '+251911223344'],
            ['date' => '2026-12-12 16:00', 'user' => 'Dawit Bekele', 'action' => 'Approved claim', 'old' => 'Pending', 'new' => 'Approved'],
            ['date' => '2026-12-07 16:00', 'user' => 'Dawit Bekele', 'action' => 'Confirmed draw winner', 'old' => 'Scheduled', 'new' => 'Confirmed'],
        ];
    }

    public static function users(): array
    {
        return [
            ['name' => 'Super Admin', 'email' => 'super@equb.test', 'phone' => '+251900000001', 'role' => 'Super Admin', 'status' => 'active'],
            ['name' => 'Dawit Bekele', 'email' => 'admin@equb.test', 'phone' => '+251900000002', 'role' => 'Group Admin', 'status' => 'active'],
            ['name' => 'Sara Alemu', 'email' => 'treasurer@equb.test', 'phone' => '+251900000003', 'role' => 'Treasurer', 'status' => 'active'],
            ['name' => 'Abebe Kebede', 'email' => 'member@equb.test', 'phone' => '+251900000004', 'role' => 'Member', 'status' => 'active'],
        ];
    }

    public static function subscriptions(): array
    {
        return [
            ['group' => 'Addis Unity Equb', 'plan' => 'Standard', 'expiry' => '2027-01-31', 'status' => 'active'],
            ['group' => 'Mercy Idir', 'plan' => 'Standard', 'expiry' => '2027-03-15', 'status' => 'active'],
            ['group' => 'Tigat Women Equb', 'plan' => 'Trial', 'expiry' => '2026-12-31', 'status' => 'pending'],
        ];
    }

    /**
     * Global demo search across members, groups, and transaction references.
     *
     * @return array<int, array{type: string, title: string, meta: string, url: string}>
     */
    public static function globalSearch(string $query): array
    {
        $q = trim(mb_strtolower($query));
        if ($q === '' || mb_strlen($q) < 2) {
            return [];
        }

        $results = [];

        foreach (self::members() as $member) {
            $hay = mb_strtolower($member['name'].' '.$member['phone'].' '.$member['group'].' '.$member['id'].' #'.$member['id']);
            if (str_contains($hay, $q)) {
                $results[] = [
                    'type' => 'Member',
                    'title' => $member['name'].' (#'.$member['id'].')',
                    'meta' => $member['phone'].' · '.$member['group'],
                    'url' => route('demo.members.show', $member['id']),
                ];
            }
        }

        foreach (self::groups() as $group) {
            if (str_contains(mb_strtolower($group['name'].' '.$group['type'].' '.$group['id']), $q)) {
                $results[] = [
                    'type' => 'Group',
                    'title' => $group['name'],
                    'meta' => $group['type'].' · '.$group['frequency'].' · '.$group['amount'],
                    'url' => route('demo.groups.show', $group['id']),
                ];
            }
        }

        foreach (self::recentTransactions() as $tx) {
            if (str_contains(mb_strtolower($tx['ref'].' '.$tx['member'].' '.$tx['group'].' '.$tx['type']), $q)) {
                $results[] = [
                    'type' => 'Transaction',
                    'title' => $tx['ref'].' · '.$tx['type'],
                    'meta' => $tx['member'].' · '.$tx['group'].' · '.number_format($tx['amount'], 2).' ETB',
                    'url' => route('demo.contributions.index', ['ref' => $tx['ref']]),
                ];
            }
        }

        return array_slice($results, 0, 12);
    }

    public static function memberDashboard(): array
    {
        return [
            'name' => 'Abebe Kebede',
            'group' => 'Addis Unity Equb',
            'status' => 'Paid',
            'next_due_date' => '2026-12-21',
            'balance' => '0.00 ETB',
            'wins' => 1,
            'notices' => [
                ['title' => 'Next draw', 'message' => 'Round 5 draw is on 2026-12-21. Please be on time.', 'date' => '2026-12-20'],
                ['title' => 'Payment received', 'message' => 'Your Round 5 payment was received.', 'date' => '2026-12-14'],
            ],
        ];
    }

    public static function myReceipts(): array
    {
        $receipts = [];
        foreach (array_filter(self::contributions(), fn ($c) => $c['member'] === 'Abebe Kebede' && $c['paid'] !== '0.00 ETB') as $row) {
            $receipt = self::receipt($row['id']);
            $receipts[] = [
                'id' => $receipt['id'],
                'number' => $receipt['number'],
                'date' => $receipt['date'],
                'amount' => $receipt['amount'],
                'round' => $receipt['round'],
                'status' => 'PAID',
            ];
        }

        return $receipts ?: [];
    }

    public static function eligibleMembers(): array
    {
        $eligible = [];
        foreach (self::contributions() as $row) {
            if ($row['group'] !== 'Addis Unity Equb' || $row['status'] !== 'PAID') {
                continue;
            }
            $memberId = null;
            foreach (self::members() as $member) {
                if ($member['name'] === $row['member']) {
                    $memberId = $member['id'];
                    break;
                }
            }
            $eligible[] = [
                'id' => $memberId ?? count($eligible) + 1,
                'name' => $row['member'],
                'phone' => self::memberPhone($row['member']),
                'group' => $row['group'],
                'round' => 'Round 5',
                'status' => 'PAID',
            ];
        }

        return $eligible;
    }

    public static function winnerHistory(): array
    {
        $winners = [];
        $id = 1;
        foreach (array_reverse(self::payouts()) as $payout) {
            if ($payout['status'] !== 'paid' || $payout['group'] !== 'Addis Unity Equb') {
                continue;
            }
            $winners[] = [
                'id' => $id++,
                'name' => $payout['winner'],
                'group' => $payout['group'],
                'round' => $payout['round'],
                'date' => $payout['date'],
                'prize' => $payout['amount'],
                'status' => 'CONFIRMED',
            ];
        }

        return $winners;
    }

    public static function winner(int $id): ?array
    {
        foreach (self::winnerHistory() as $winner) {
            if ($winner['id'] === $id) {
                return $winner;
            }
        }

        return null;
    }
}
