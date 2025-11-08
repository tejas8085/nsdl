<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EndUsersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return User::with(['rm', 'parent', 'endUserOnboarding'])
            ->whereIn('role', ['enduser', 'client'])
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'Sr No',
            'RM Name',
            'Company Code',
            'Company Name',
            'KYC Status',
            'Email',
            'Mobile',
            'Parent',
            'Created At',
        ];
    }

    public function map($user): array
    {
        static $i = 1;

        return [
            $i++,
            $user->rm->name ?? 'Not Assigned',
            'TPIPAY' . str_pad($user->id, 5, '0', STR_PAD_LEFT),
            $user->name,
            $user->kyc_status ?? 'Pending',
            $user->email,
            $user->phone,
            $user->parent->name ?? 'N/A',
            optional($user->created_at)->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
        ];
    }
}
