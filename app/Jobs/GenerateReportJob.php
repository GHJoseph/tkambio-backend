<?php

namespace App\Jobs;

use App\Models\Report;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;

class GenerateReportJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $startDate,
        public string $endDate,
        public int $reportId
    ) {}

    public function handle(): void
    {
        $fileName = "reportes/report_{$this->reportId}_" . time() . '.xlsx';

        $users = User::whereBetween('birth_date', [$this->startDate, $this->endDate])->get();

        Storage::put($fileName, Excel::raw(new UsersExport($users), \Maatwebsite\Excel\Excel::XLSX));

        Report::where('id', $this->reportId)->update(['report_link' => $fileName]);
    }
}
