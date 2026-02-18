<?php
namespace App\Exports;

use App\NewCall;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\Auth;


class CallExports implements FromCollection, WithHeadings, WithMapping, WithEvents, ShouldAutoSize
{
    public $x;
    public $calls;

    public function __construct($calls = null)
    {
        $this->x = 1;
        $this->calls = $calls;
    }

    public function collection()
    {
        if ($this->calls !== null) {
            return $this->calls;
        }
        $user = Auth::user();
        if ($user->hasAnyRole(['Admin'])) {
            $calls = NewCall::with('new_callable')->orderBy('created_at', 'desc')->get();
        } else {
            $calls = NewCall::with('new_callable')->where('created_by', $user->id)->orderBy('created_at', 'desc')->get();
        }

        return $calls;
    }

    public function map($call): array
    {
        $company = '-';
        $contactPerson = 'N/A';

        if ($call->new_callable) {
            // For Contact type
            if ($call->new_callable_type == \App\Contact::class) {
                $company = $call->new_callable->account->name ?? '-';
                $contactPerson = trim(($call->new_callable->salutation ?? '') . ' ' .
                                     ($call->new_callable->first_name ?? '') . ' ' .
                                     ($call->new_callable->last_name ?? ''));
            } 
            // For Lead type
            else if ($call->new_callable_type == \App\Lead::class) {
                $company = $call->new_callable->company_name ?? '-';
                $contactPerson = trim(($call->new_callable->salutation ?? '') . ' ' .
                                     ($call->new_callable->first_name ?? '') . ' ' .
                                     ($call->new_callable->last_name ?? ''));
            }
        }

        return [
            $this->x++,
            $call->call_date ? \Carbon\Carbon::parse($call->call_date)->format('Y-m-d') : '-',
            $call->type ?? '-',
            $call->status ?? '-',
            $call->subject ?? '-',
            $call->duration ?? '-',
            $call->description ?? '-',
            $contactPerson ?: 'N/A',
            $company,
            $call->created_at ? \Carbon\Carbon::parse($call->created_at)->format('Y-m-d H:i') : '-',
        ];
    }

    public function headings(): array
    {
        return [
            '#',
            'Call Date',
            'Call Type',
            'Status',
            'Subject',
            'Duration',
            'Description',
            'Contact Person',
            'Company Name',
            'Created At',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $cellRange = 'A1:J1';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);
            },
        ];
    }
}
