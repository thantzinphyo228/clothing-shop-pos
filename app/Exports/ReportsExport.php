<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class ReportsExport implements FromCollection
{
    public function __construct(
        protected array $reportData
    ) {}

    public function collection(): Collection
    {
        $rows = collect([
            ['CLOTHING SHOP POS - BUSINESS REPORT'],
            ['Generated Date', now()->format('Y-m-d H:i:s')],
            [],
        ]);

        $sections = [
            'OVERALL REPORT' => $this->reportData['overall'],
            "TODAY'S REPORT" => $this->reportData['today'],
            "THIS MONTH'S REPORT" => $this->reportData['month'],
        ];

        foreach ($sections as $title => $data) {
            $rows->push([$title]);
            $rows->push(['Metric', 'Amount / Value']);

            $metrics = [
                'Sales Revenue' => $data['sales_revenue'],
                'Purchases' => $data['purchases'],
                'Known COGS' => $data['known_cogs'],
                'Gross Profit (Known Cost Only)' => $data['known_cost_gross_profit'],
                'Expenses' => $data['expenses'],
                'Net Profit (Known Cost Only)' => $data['net_profit'],
                'Unknown Cost Quantity' => $data['unknown_cost_quantity'],
                'Profit Calculation Status' => $data['has_unknown_cost']
                    ? 'Incomplete - Unknown Cost'
                    : 'Complete',
            ];

            foreach ($metrics as $metric => $value) {
                $rows->push([$metric, $value]);
            }

            $rows->push([]);
        }

        return $rows;
    }
}
