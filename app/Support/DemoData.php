<?php

namespace App\Support;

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
            ['key' => 'audit', 'label' => 'Audit log', 'route' => 'demo.audit.index', 'icon' => 'document', 'roles' => ['super_admin', 'group_admin']],
            ['key' => 'my-profile', 'label' => 'My profile', 'route' => 'demo.member.profile', 'icon' => 'cog', 'roles' => ['member']],
            ['key' => 'settings', 'label' => 'Settings', 'route' => 'demo.settings.index', 'icon' => 'cog', 'roles' => ['super_admin', 'group_admin', 'treasurer']],
        ];

        return array_values(array_filter($items, fn (array $item) => in_array($role, $item['roles'], true)));
    }

    public static function notifications(): array
    {
        return [
            ['title' => 'Payment received', 'message' => 'Abebe Kebede paid 1,500.00 ETB for Round 5.', 'time' => '10 minutes ago'],
            ['title' => 'Draw reminder', 'message' => 'Weekly Equb draw is scheduled for Sunday.', 'time' => '2 hours ago'],
            ['title' => 'Late payment', 'message' => '3 members are late for this round.', 'time' => 'Today'],
        ];
    }

    public static function groups(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Addis Unity Equb',
                'type' => 'Equb',
                'status' => 'active',
                'members' => 12,
                'amount' => '1,500.00 ETB',
                'frequency' => 'Weekly',
                'start_date' => '2026-09-11',
                'start_date_et' => '2019-01-01',
                'description' => 'Weekly savings group for small business owners.',
            ],
            [
                'id' => 2,
                'name' => 'Mercy Idir',
                'type' => 'Idir',
                'status' => 'active',
                'members' => 20,
                'amount' => '300.00 ETB',
                'frequency' => 'Monthly',
                'start_date' => '2026-01-09',
                'start_date_et' => '2018-05-01',
                'description' => 'Community support group for family emergencies.',
            ],
            [
                'id' => 3,
                'name' => 'Tigat Women Equb',
                'type' => 'Equb',
                'status' => 'draft',
                'members' => 8,
                'amount' => '2,000.00 ETB',
                'frequency' => 'Monthly',
                'start_date' => '2026-12-21',
                'start_date_et' => '2019-04-12',
                'description' => 'Monthly equb for women entrepreneurs.',
            ],
        ];
    }

    public static function members(): array
    {
        return [
            ['id' => 1, 'name' => 'Abebe Kebede', 'phone' => '+251911223344', 'group' => 'Addis Unity Equb', 'role' => 'Member', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
            ['id' => 2, 'name' => 'Sara Alemu', 'phone' => '+251922334455', 'group' => 'Addis Unity Equb', 'role' => 'Treasurer', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
            ['id' => 3, 'name' => 'Mulugeta Tadesse', 'phone' => '+251933445566', 'group' => 'Addis Unity Equb', 'role' => 'Member', 'status' => 'active', 'slots' => 2, 'balance' => '1,500.00 ETB'],
            ['id' => 4, 'name' => 'Hanna Girma', 'phone' => '+251944556677', 'group' => 'Mercy Idir', 'role' => 'Member', 'status' => 'active', 'slots' => 1, 'balance' => '300.00 ETB'],
            ['id' => 5, 'name' => 'Dawit Bekele', 'phone' => '+251955667788', 'group' => 'Mercy Idir', 'role' => 'Group Admin', 'status' => 'active', 'slots' => 1, 'balance' => '0.00 ETB'],
            ['id' => 6, 'name' => 'Lulit Tesfaye', 'phone' => '+251966778899', 'group' => 'Tigat Women Equb', 'role' => 'Member', 'status' => 'inactive', 'slots' => 1, 'balance' => '2,000.00 ETB'],
        ];
    }

    public static function contributions(): array
    {
        return [
            ['id' => 1, 'round' => 'Round 5', 'member' => 'Abebe Kebede', 'group' => 'Addis Unity Equb', 'due_date' => '2026-12-14', 'due_date_et' => '2019-04-05', 'amount' => '1,500.00 ETB', 'paid' => '1,500.00 ETB', 'status' => 'PAID', 'method' => 'Cash'],
            ['id' => 2, 'round' => 'Round 5', 'member' => 'Sara Alemu', 'group' => 'Addis Unity Equb', 'due_date' => '2026-12-14', 'due_date_et' => '2019-04-05', 'amount' => '1,500.00 ETB', 'paid' => '750.00 ETB', 'status' => 'PARTIAL', 'method' => 'Telebirr'],
            ['id' => 3, 'round' => 'Round 5', 'member' => 'Mulugeta Tadesse', 'group' => 'Addis Unity Equb', 'due_date' => '2026-12-14', 'due_date_et' => '2019-04-05', 'amount' => '3,000.00 ETB', 'paid' => '0.00 ETB', 'status' => 'LATE', 'method' => '-'],
            ['id' => 4, 'round' => 'Round 5', 'member' => 'Hanna Girma', 'group' => 'Mercy Idir', 'due_date' => '2026-12-10', 'due_date_et' => '2019-04-01', 'amount' => '300.00 ETB', 'paid' => '0.00 ETB', 'status' => 'UNPAID', 'method' => '-'],
        ];
    }

    public static function draws(): array
    {
        return [
            ['id' => 1, 'group' => 'Addis Unity Equb', 'round' => 'Round 4', 'date' => '2026-12-07', 'date_et' => '2019-03-28', 'winner' => 'Sara Alemu', 'amount' => '18,000.00 ETB', 'status' => 'confirmed'],
            ['id' => 2, 'group' => 'Addis Unity Equb', 'round' => 'Round 5', 'date' => '2026-12-21', 'date_et' => '2019-04-12', 'winner' => '-', 'amount' => '18,000.00 ETB', 'status' => 'scheduled'],
            ['id' => 3, 'group' => 'Tigat Women Equb', 'round' => 'Round 1', 'date' => '2027-01-05', 'date_et' => '2019-04-27', 'winner' => '-', 'amount' => '16,000.00 ETB', 'status' => 'scheduled'],
        ];
    }

    public static function claims(): array
    {
        return [
            ['id' => 1, 'member' => 'Hanna Girma', 'group' => 'Mercy Idir', 'type' => 'Medical', 'amount' => '5,000.00 ETB', 'date' => '2026-12-05', 'date_et' => '2019-03-26', 'status' => 'pending'],
            ['id' => 2, 'member' => 'Dawit Bekele', 'group' => 'Mercy Idir', 'type' => 'Funeral', 'amount' => '10,000.00 ETB', 'date' => '2026-11-20', 'date_et' => '2019-03-11', 'status' => 'approved'],
            ['id' => 3, 'member' => 'Abebe Kebede', 'group' => 'Mercy Idir', 'type' => 'Wedding', 'amount' => '3,000.00 ETB', 'date' => '2026-11-02', 'date_et' => '2019-02-23', 'status' => 'rejected'],
        ];
    }

    public static function smsLogs(): array
    {
        return [
            ['id' => 1, 'to' => '+251911223344', 'member' => 'Abebe Kebede', 'message' => 'Your payment of 1,500.00 ETB was received. Thank you.', 'type' => 'Payment', 'status' => 'sent', 'date' => '2026-12-14 09:30'],
            ['id' => 2, 'to' => '+251933445566', 'member' => 'Mulugeta Tadesse', 'message' => 'Reminder: your Equb contribution is due tomorrow.', 'type' => 'Reminder', 'status' => 'sent', 'date' => '2026-12-13 18:00'],
            ['id' => 3, 'to' => '+251944556677', 'member' => 'Hanna Girma', 'message' => 'Your claim is under review.', 'type' => 'Claim', 'status' => 'failed', 'date' => '2026-12-05 11:15'],
        ];
    }

    public static function payouts(): array
    {
        return [
            ['id' => 1, 'group' => 'Addis Unity Equb', 'round' => 'Round 4', 'winner' => 'Sara Alemu', 'amount' => '18,000.00 ETB', 'date' => '2026-12-07', 'date_et' => '2019-03-28', 'status' => 'paid'],
            ['id' => 2, 'group' => 'Addis Unity Equb', 'round' => 'Round 3', 'winner' => 'Abebe Kebede', 'amount' => '18,000.00 ETB', 'date' => '2026-11-30', 'date_et' => '2019-03-21', 'status' => 'paid'],
        ];
    }

    public static function expenses(): array
    {
        return [
            ['id' => 1, 'group' => 'Mercy Idir', 'category' => 'Office supplies', 'amount' => '450.00 ETB', 'date' => '2026-12-02', 'date_et' => '2019-03-23', 'status' => 'approved', 'by' => 'Dawit Bekele'],
            ['id' => 2, 'group' => 'Mercy Idir', 'category' => 'Hall rent', 'amount' => '1,200.00 ETB', 'date' => '2026-12-10', 'date_et' => '2019-04-01', 'status' => 'pending', 'by' => 'Sara Alemu'],
        ];
    }


    public static function dashboardStats(): array
    {
        return [
            ['label' => 'Total members', 'value' => '32', 'hint' => 'Active in all groups', 'tone' => 'emerald'],
            ['label' => 'Collected this month', 'value' => '18,000.00 ETB', 'hint' => 'December 2026', 'tone' => 'amber'],
            ['label' => 'Unpaid', 'value' => '3', 'hint' => 'Need follow up', 'tone' => 'red'],
            ['label' => 'Fund balance', 'value' => '24,500.00 ETB', 'hint' => 'Idir and equb funds', 'tone' => 'stone'],
        ];
    }

    public static function collectionChart(): array
    {
        return [
            'labels' => ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'values' => [12000, 14500, 15000, 16000, 17500, 18000],
        ];
    }

    public static function paidVsUnpaidChart(): array
    {
        return [
            'labels' => ['Paid', 'Partial', 'Late', 'Unpaid'],
            'values' => [18, 4, 2, 3],
        ];
    }

    public static function lateMembers(): array
    {
        return [
            ['name' => 'Mulugeta Tadesse', 'group' => 'Addis Unity Equb', 'amount' => '3,000.00 ETB', 'due_date' => '2026-12-14', 'days_late' => 6, 'phone' => '+251933445566'],
            ['name' => 'Hanna Girma', 'group' => 'Mercy Idir', 'amount' => '300.00 ETB', 'due_date' => '2026-12-10', 'days_late' => 10, 'phone' => '+251944556677'],
            ['name' => 'Lulit Tesfaye', 'group' => 'Tigat Women Equb', 'amount' => '2,000.00 ETB', 'due_date' => '2026-12-01', 'days_late' => 19, 'phone' => '+251966778899'],
        ];
    }

    public static function upcomingDraws(): array
    {
        return [
            ['group' => 'Addis Unity Equb', 'round' => 'Round 5', 'date' => '2026-12-21', 'date_et' => '2019-04-12', 'amount' => '18,000.00 ETB'],
            ['group' => 'Tigat Women Equb', 'round' => 'Round 1', 'date' => '2027-01-05', 'date_et' => '2019-04-27', 'amount' => '16,000.00 ETB'],
        ];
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
        $names = [
            1 => ['Abebe Kebede', 'Sara Alemu', 'Mulugeta Tadesse', 'Tigist Haile', 'Yonas Petros', 'Rahel Worku'],
            2 => ['Hanna Girma', 'Dawit Bekele', 'Meron Assefa', 'Solomon Desta', 'Bethlehem Fikru', 'Kassahun Lemma'],
            3 => ['Lulit Tesfaye', 'Saba Mamo', 'Mimi Yohannes', 'Hirut Kassa', 'Eden Alem', 'Nardos Tulu'],
        ];
        $list = $names[$groupId] ?? $names[1];
        $members = [];
        foreach ($list as $index => $name) {
            $members[] = [
                'name' => $name,
                'phone' => '+2519' . str_pad((string) (10000000 + ($groupId * 1000) + $index), 8, '0', STR_PAD_LEFT),
                'status' => $index === 5 ? 'inactive' : 'active',
                'slots' => $index === 2 ? 2 : 1,
            ];
        }
        return $members;
    }

    public static function groupRounds(int $groupId): array
    {
        return [
            ['round' => 'Round 1', 'date' => '2026-09-18', 'status' => 'completed', 'winner' => 'Abebe Kebede', 'amount' => '18,000.00 ETB'],
            ['round' => 'Round 2', 'date' => '2026-10-18', 'status' => 'completed', 'winner' => 'Tigist Haile', 'amount' => '18,000.00 ETB'],
            ['round' => 'Round 3', 'date' => '2026-11-18', 'status' => 'completed', 'winner' => 'Yonas Petros', 'amount' => '18,000.00 ETB'],
            ['round' => 'Round 4', 'date' => '2026-12-07', 'status' => 'completed', 'winner' => 'Sara Alemu', 'amount' => '18,000.00 ETB'],
            ['round' => 'Round 5', 'date' => '2026-12-21', 'status' => 'scheduled', 'winner' => '-', 'amount' => '18,000.00 ETB'],
        ];
    }

    public static function member(int $id): ?array
    {
        foreach (self::members() as $member) {
            if ($member['id'] === $id) {
                $member['email'] = strtolower(str_replace(' ', '.', $member['name'])) . '@equb.test';
                $member['joined_date'] = '2026-09-11';
                $member['joined_date_et'] = '2019-01-01';
                $member['guarantor'] = 'Bekele Teshome';
                $member['guarantor_phone'] = '+251977889900';
                $member['address'] = 'Addis Ababa, Ethiopia';
                return $member;
            }
        }
        return null;
    }

    public static function memberHistory(int $memberId): array
    {
        return [
            ['date' => '2026-12-14', 'type' => 'Contribution', 'amount' => '1,500.00 ETB', 'status' => 'PAID', 'note' => 'Round 5 payment'],
            ['date' => '2026-12-07', 'type' => 'Contribution', 'amount' => '1,500.00 ETB', 'status' => 'PAID', 'note' => 'Round 4 payment'],
            ['date' => '2026-11-30', 'type' => 'Payout', 'amount' => '18,000.00 ETB', 'status' => 'PAID', 'note' => 'Won Round 3 draw'],
            ['date' => '2026-11-23', 'type' => 'Contribution', 'amount' => '1,500.00 ETB', 'status' => 'LATE', 'note' => 'Paid after grace day'],
        ];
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
        return [
            'id' => $id,
            'number' => 'RCPT-2026-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT),
            'member' => 'Abebe Kebede',
            'group' => 'Addis Unity Equb',
            'amount' => '1,500.00 ETB',
            'method' => 'Cash',
            'reference' => 'CASH-00125',
            'date' => '2026-12-14',
            'date_et' => '2019-04-05',
            'round' => 'Round 5',
            'received_by' => 'Sara Alemu',
        ];
    }

    public static function reportRows(string $type): array
    {
        $reports = [
            'collection' => [
                ['date' => '2026-12-14', 'group' => 'Addis Unity Equb', 'member' => 'Abebe Kebede', 'amount' => '1,500.00 ETB', 'method' => 'Cash', 'status' => 'PAID'],
                ['date' => '2026-12-14', 'group' => 'Addis Unity Equb', 'member' => 'Sara Alemu', 'amount' => '750.00 ETB', 'method' => 'Telebirr', 'status' => 'PARTIAL'],
                ['date' => '2026-12-10', 'group' => 'Mercy Idir', 'member' => 'Dawit Bekele', 'amount' => '300.00 ETB', 'method' => 'Bank', 'status' => 'PAID'],
            ],
            'unpaid' => [
                ['member' => 'Mulugeta Tadesse', 'group' => 'Addis Unity Equb', 'due_date' => '2026-12-14', 'amount' => '3,000.00 ETB', 'days_late' => 6, 'status' => 'LATE'],
                ['member' => 'Hanna Girma', 'group' => 'Mercy Idir', 'due_date' => '2026-12-10', 'amount' => '300.00 ETB', 'days_late' => 10, 'status' => 'UNPAID'],
            ],
            'penalty' => [
                ['member' => 'Mulugeta Tadesse', 'group' => 'Addis Unity Equb', 'reason' => 'Late payment', 'amount' => '50.00 ETB', 'status' => 'UNPAID'],
                ['member' => 'Hanna Girma', 'group' => 'Mercy Idir', 'reason' => 'Late payment', 'amount' => '30.00 ETB', 'status' => 'PENDING'],
            ],
            'payout' => [
                ['date' => '2026-12-07', 'group' => 'Addis Unity Equb', 'winner' => 'Sara Alemu', 'amount' => '18,000.00 ETB', 'status' => 'PAID'],
                ['date' => '2026-11-30', 'group' => 'Addis Unity Equb', 'winner' => 'Abebe Kebede', 'amount' => '18,000.00 ETB', 'status' => 'PAID'],
            ],
            'statement' => [
                ['date' => '2026-12-14', 'description' => 'Round 5 contribution', 'in' => '1,500.00 ETB', 'out' => '-', 'balance' => '0.00 ETB'],
                ['date' => '2026-11-30', 'description' => 'Payout received', 'in' => '-', 'out' => '18,000.00 ETB', 'balance' => '18,000.00 ETB'],
            ],
            'summary' => [
                ['group' => 'Addis Unity Equb', 'members' => 12, 'collected' => '18,000.00 ETB', 'unpaid' => '3,000.00 ETB', 'status' => 'ACTIVE'],
                ['group' => 'Mercy Idir', 'members' => 20, 'collected' => '6,000.00 ETB', 'unpaid' => '300.00 ETB', 'status' => 'ACTIVE'],
            ],
            'fund' => [
                ['date' => '2026-12-10', 'type' => 'Fee', 'description' => 'Monthly member fees', 'amount' => '+6,000.00 ETB', 'balance' => '24,500.00 ETB'],
                ['date' => '2026-12-05', 'type' => 'Benefit', 'description' => 'Medical claim paid', 'amount' => '-5,000.00 ETB', 'balance' => '18,500.00 ETB'],
            ],
            'audit' => [
                ['date' => '2026-12-14 09:30', 'user' => 'Sara Alemu', 'action' => 'Recorded payment', 'old' => 'UNPAID', 'new' => 'PAID'],
                ['date' => '2026-12-07 16:00', 'user' => 'Dawit Bekele', 'action' => 'Confirmed draw winner', 'old' => 'scheduled', 'new' => 'confirmed'],
            ],
        ];

        return $reports[$type] ?? $reports['collection'];
    }

    public static function claim(int $id): ?array
    {
        foreach (self::claims() as $claim) {
            if ($claim['id'] === $id) {
                $claim['description'] = 'Member requested support for ' . strtolower($claim['type']) . ' case.';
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
        ];
    }

    public static function announcements(): array
    {
        return [
            ['id' => 1, 'title' => 'Monthly meeting', 'body' => 'The next meeting is on Sunday at 2:00 PM.', 'group' => 'Mercy Idir', 'date' => '2026-12-18', 'date_et' => '2019-04-09'],
            ['id' => 2, 'title' => 'Draw day', 'body' => 'Round 5 draw will happen after all payments are checked.', 'group' => 'Addis Unity Equb', 'date' => '2026-12-19', 'date_et' => '2019-04-10'],
            ['id' => 3, 'title' => 'Office closed', 'body' => 'The office will be closed on Friday afternoon.', 'group' => 'All groups', 'date' => '2026-12-20', 'date_et' => '2019-04-11'],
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
            ['date' => '2026-12-07 16:00', 'user' => 'Dawit Bekele', 'action' => 'Confirmed draw winner', 'old' => 'Scheduled', 'new' => 'Confirmed'],
            ['date' => '2026-12-05 10:15', 'user' => 'Sara Alemu', 'action' => 'Approved claim', 'old' => 'Pending', 'new' => 'Approved'],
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

    public static function globalSearch(string $query): array
    {
        $q = trim(mb_strtolower($query));
        if ($q === '') return [];
        $results = [];
        foreach (self::members() as $member) {
            $hay = mb_strtolower($member['name'] . ' ' . $member['phone']);
            if (str_contains($hay, $q)) {
                $results[] = ['name' => $member['name'], 'phone' => $member['phone'], 'group' => $member['group'], 'url' => route('demo.members.show', $member['id'])];
            }
        }
        return $results;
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
        return [
            ['id' => 1, 'number' => 'RCPT-2026-0001', 'date' => '2026-12-14', 'amount' => '1,500.00 ETB', 'round' => 'Round 5', 'status' => 'PAID'],
            ['id' => 2, 'number' => 'RCPT-2026-0002', 'date' => '2026-12-07', 'amount' => '1,500.00 ETB', 'round' => 'Round 4', 'status' => 'PAID'],
        ];
    }

    public static function eligibleMembers(): array
    {
        return [
            ['id' => 1, 'name' => 'Abebe Kebede', 'phone' => '+251911223344', 'group' => 'Addis Unity Equb', 'round' => 'Round 5', 'status' => 'PAID'],
            ['id' => 2, 'name' => 'Sara Alemu', 'phone' => '+251922334455', 'group' => 'Addis Unity Equb', 'round' => 'Round 5', 'status' => 'PAID'],
            ['id' => 5, 'name' => 'Tigist Haile', 'phone' => '+251955667788', 'group' => 'Addis Unity Equb', 'round' => 'Round 5', 'status' => 'PAID'],
            ['id' => 6, 'name' => 'Yonas Petros', 'phone' => '+251966778899', 'group' => 'Addis Unity Equb', 'round' => 'Round 5', 'status' => 'PAID'],
            ['id' => 7, 'name' => 'Rahel Worku', 'phone' => '+251977889900', 'group' => 'Addis Unity Equb', 'round' => 'Round 5', 'status' => 'PAID'],
        ];
    }

    public static function winnerHistory(): array
    {
        return [
            ['id' => 1, 'name' => 'Sara Alemu', 'group' => 'Addis Unity Equb', 'round' => 'Round 4', 'date' => '2026-12-07', 'prize' => '18,000.00 ETB', 'status' => 'CONFIRMED'],
            ['id' => 2, 'name' => 'Tigist Haile', 'group' => 'Addis Unity Equb', 'round' => 'Round 3', 'date' => '2026-11-18', 'prize' => '18,000.00 ETB', 'status' => 'CONFIRMED'],
            ['id' => 3, 'name' => 'Yonas Petros', 'group' => 'Addis Unity Equb', 'round' => 'Round 2', 'date' => '2026-10-18', 'prize' => '18,000.00 ETB', 'status' => 'CONFIRMED'],
        ];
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
