<?php

namespace App\Exports;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCharts;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class TransactionReportExport implements Export, WithMultipleSheets
{
    protected int $businessId;
    protected string $startDate;
    protected string $endDate;

    public function __construct(Request $request)
    {
        $user = auth()->user();

        $this->businessId = $user->business_id;

        $this->startDate = $request->input(
            'start_date',
            now()->startOfMonth()->toDateString()
        );

        $this->endDate = $request->input(
            'end_date',
            now()->toDateString()
        );

        if ($this->startDate > $this->endDate) {
            [$this->startDate, $this->endDate] = [
                $this->endDate,
                $this->startDate,
            ];
        }
    }

    public function sheets(): array
    {
        return [
            new ReportSheet(
                $this->businessId,
                $this->startDate,
                $this->endDate
            ),

            new TransactionHistorySheet(
                $this->businessId,
                $this->startDate,
                $this->endDate
            ),
        ];
    }
}


/*
|--------------------------------------------------------------------------
| Sheet Laporan
|--------------------------------------------------------------------------
*/

class ReportSheet implements
    FromCollection,
    WithTitle,
    ShouldAutoSize,
    WithEvents,
    WithCharts
{
    protected Collection $dailySales;
    protected Collection $paymentSummary;
    protected Collection $topProducts;

    protected int $dailySectionRow;
    protected int $dailyHeaderRow;
    protected int $dailyDataStartRow;
    protected int $dailyDataEndRow;

    protected int $paymentSectionRow;
    protected int $paymentHeaderRow;
    protected int $paymentDataStartRow;
    protected int $paymentDataEndRow;

    protected int $topProductSectionRow;
    protected int $topProductHeaderRow;

    protected bool $dataPrepared = false;

    public function __construct(
        protected int $businessId,
        protected string $startDate,
        protected string $endDate
    ) {
    }

    public function title(): string
    {
        return 'Laporan';
    }

    public function collection(): Collection
    {
        return $this->buildReport();
    }

    protected function buildReport(): Collection
    {
        if ($this->dataPrepared) {
            return $this->rows;
        }

        $transactions = $this->transactionQuery();

        $totalRevenue = (clone $transactions)->sum('total');

        $transactionCount = (clone $transactions)->count();

        $totalDiscount = (clone $transactions)->sum('discount');

        $averageTransaction = $transactionCount > 0
            ? $totalRevenue / $transactionCount
            : 0;

        $transactionIds = (clone $transactions)->pluck('id');

        $totalProductsSold = 0;

        if ($transactionIds->isNotEmpty()) {
            $totalProductsSold = TransactionItem::query()
                ->whereIn('transaction_id', $transactionIds)
                ->sum('quantity');
        }

        $this->dailySales = (clone $transactions)
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw('SUM(total) as total')
            ->selectRaw('COUNT(*) as transaction_count')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get();

        $this->paymentSummary = (clone $transactions)
            ->selectRaw('payment_method')
            ->selectRaw('SUM(total) as total')
            ->selectRaw('COUNT(*) as transaction_count')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        $this->topProducts = collect();

        if ($transactionIds->isNotEmpty()) {
            $this->topProducts = TransactionItem::query()
                ->whereIn('transaction_id', $transactionIds)
                ->join(
                    'products',
                    'transaction_items.product_id',
                    '=',
                    'products.id'
                )
                ->select(
                    'products.id',
                    'products.name'
                )
                ->selectRaw(
                    'SUM(transaction_items.quantity) as total_quantity'
                )
                ->selectRaw(
                    'SUM(transaction_items.subtotal) as total_sales'
                )
                ->groupBy(
                    'products.id',
                    'products.name'
                )
                ->orderByDesc('total_quantity')
                ->limit(10)
                ->get();
        }

        $rows = collect();

        /*
        |--------------------------------------------------------------------------
        | Judul
        |--------------------------------------------------------------------------
        */

        $rows->push([
            'LAPORAN PENJUALAN'
        ]);

        $rows->push([
            'Periode',
            "{$this->startDate} s/d {$this->endDate}"
        ]);

        $rows->push(['']);

        /*
        |--------------------------------------------------------------------------
        | Ringkasan
        |--------------------------------------------------------------------------
        */

        $rows->push([
            'RINGKASAN'
        ]);

        $rows->push([
            'Total Omzet',
            $totalRevenue
        ]);

        $rows->push([
            'Total Transaksi',
            $transactionCount
        ]);

        $rows->push([
            'Total Diskon',
            $totalDiscount
        ]);

        $rows->push([
            'Total Produk Terjual',
            $totalProductsSold
        ]);

        $rows->push([
            'Rata-rata Transaksi',
            $averageTransaction
        ]);

        $rows->push(['']);

        /*
        |--------------------------------------------------------------------------
        | Penjualan Harian
        |--------------------------------------------------------------------------
        */

        $this->dailySectionRow = $rows->count() + 1;

        $rows->push([
            'PENJUALAN HARIAN'
        ]);

        $this->dailyHeaderRow = $rows->count() + 1;

        $rows->push([
            'Tanggal',
            'Omzet',
            'Jumlah Transaksi'
        ]);

        $this->dailyDataStartRow = $rows->count() + 1;

        foreach ($this->dailySales as $sale) {
            $rows->push([
                $sale->date,
                $sale->total,
                $sale->transaction_count,
            ]);
        }

        $this->dailyDataEndRow = $rows->count();

        $rows->push(['']);

        /*
        |--------------------------------------------------------------------------
        | Penjualan Berdasarkan Metode Pembayaran
        |--------------------------------------------------------------------------
        */

        $this->paymentSectionRow = $rows->count() + 1;

        $rows->push([
            'PENJUALAN BERDASARKAN METODE PEMBAYARAN'
        ]);

        $this->paymentHeaderRow = $rows->count() + 1;

        $rows->push([
            'Metode Pembayaran',
            'Omzet',
            'Jumlah Transaksi'
        ]);

        $this->paymentDataStartRow = $rows->count() + 1;

        foreach ($this->paymentSummary as $payment) {
            $rows->push([
                strtoupper($payment->payment_method),
                $payment->total,
                $payment->transaction_count,
            ]);
        }

        $this->paymentDataEndRow = $rows->count();

        $rows->push(['']);

        /*
        |--------------------------------------------------------------------------
        | Top Products
        |--------------------------------------------------------------------------
        */

        $this->topProductSectionRow = $rows->count() + 1;

        $rows->push([
            'TOP 10 PRODUK TERLARIS'
        ]);

        $this->topProductHeaderRow = $rows->count() + 1;

        $rows->push([
            'Ranking',
            'Produk',
            'Qty Terjual',
            'Total Penjualan'
        ]);

        foreach ($this->topProducts as $index => $product) {
            $rows->push([
                $index + 1,
                $product->name,
                $product->total_quantity,
                $product->total_sales,
            ]);
        }

        $this->rows = $rows;
        $this->dataPrepared = true;

        return $rows;
    }

    protected function transactionQuery()
    {
        return Transaction::query()
            ->where('business_id', $this->businessId)
            ->where('payment_status', 'paid')
            ->whereDate(
                'created_at',
                '>=',
                $this->startDate
            )
            ->whereDate(
                'created_at',
                '<=',
                $this->endDate
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Excel Charts
    |--------------------------------------------------------------------------
    */

    public function charts(): array
    {
        $this->buildReport();

        $charts = [];

        /*
        |--------------------------------------------------------------------------
        | Grafik 1 - Omzet Harian
        |--------------------------------------------------------------------------
        */

        if (
            $this->dailySales->isNotEmpty() &&
            $this->dailyDataEndRow >= $this->dailyDataStartRow
        ) {
            $dataSeriesValues = [
                new DataSeriesValues(
                    'Number',
                    "'Laporan'!\$B\${$this->dailyDataStartRow}:\$B\${$this->dailyDataEndRow}",
                    null,
                    $this->dailySales->count()
                ),
            ];

            $categories = [
                new DataSeriesValues(
                    'String',
                    "'Laporan'!\$A\${$this->dailyDataStartRow}:\$A\${$this->dailyDataEndRow}",
                    null,
                    $this->dailySales->count()
                ),
            ];

            $series = new DataSeries(
                DataSeries::TYPE_BARCHART,
                DataSeries::GROUPING_CLUSTERED,
                [0],
                [
                    new DataSeriesValues(
                        'String',
                        "'Laporan'!\$B\${$this->dailyHeaderRow}",
                        null,
                        1
                    ),
                ],
                $categories,
                $dataSeriesValues
            );

            $series->setPlotDirection(
                DataSeries::DIRECTION_COL
            );

            $plotArea = new PlotArea(
                null,
                [$series]
            );

            $chart = new Chart(
                'dailyRevenueChart',
                new Title('Omzet Harian'),
                new Legend(
                    Legend::POSITION_BOTTOM
                ),
                $plotArea
            );

            $chart->setTopLeftPosition('F4');
            $chart->setBottomRightPosition('N18');

            $charts[] = $chart;
        }

        /*
        |--------------------------------------------------------------------------
        | Grafik 2 - Jumlah Transaksi Harian
        |--------------------------------------------------------------------------
        */

        if (
            $this->dailySales->isNotEmpty() &&
            $this->dailyDataEndRow >= $this->dailyDataStartRow
        ) {
            $dataSeriesValues = [
                new DataSeriesValues(
                    'Number',
                    "'Laporan'!\$C\${$this->dailyDataStartRow}:\$C\${$this->dailyDataEndRow}",
                    null,
                    $this->dailySales->count()
                ),
            ];

            $categories = [
                new DataSeriesValues(
                    'String',
                    "'Laporan'!\$A\${$this->dailyDataStartRow}:\$A\${$this->dailyDataEndRow}",
                    null,
                    $this->dailySales->count()
                ),
            ];

            $series = new DataSeries(
                DataSeries::TYPE_BARCHART,
                DataSeries::GROUPING_CLUSTERED,
                [0],
                [
                    new DataSeriesValues(
                        'String',
                        "'Laporan'!\$C\${$this->dailyHeaderRow}",
                        null,
                        1
                    ),
                ],
                $categories,
                $dataSeriesValues
            );

            $series->setPlotDirection(
                DataSeries::DIRECTION_COL
            );

            $plotArea = new PlotArea(
                null,
                [$series]
            );

            $chart = new Chart(
                'dailyTransactionChart',
                new Title(
                    'Jumlah Transaksi Harian'
                ),
                new Legend(
                    Legend::POSITION_BOTTOM
                ),
                $plotArea
            );

            $chart->setTopLeftPosition('F20');
            $chart->setBottomRightPosition('N34');

            $charts[] = $chart;
        }

        /*
        |--------------------------------------------------------------------------
        | Grafik 3 - Omzet Berdasarkan Metode Pembayaran
        |--------------------------------------------------------------------------
        */

        if (
            $this->paymentSummary->isNotEmpty() &&
            $this->paymentDataEndRow >= $this->paymentDataStartRow
        ) {
            $dataSeriesValues = [
                new DataSeriesValues(
                    'Number',
                    "'Laporan'!\$B\${$this->paymentDataStartRow}:\$B\${$this->paymentDataEndRow}",
                    null,
                    $this->paymentSummary->count()
                ),
            ];

            $categories = [
                new DataSeriesValues(
                    'String',
                    "'Laporan'!\$A\${$this->paymentDataStartRow}:\$A\${$this->paymentDataEndRow}",
                    null,
                    $this->paymentSummary->count()
                ),
            ];

            $series = new DataSeries(
                DataSeries::TYPE_BARCHART,
                DataSeries::GROUPING_CLUSTERED,
                [0],
                [
                    new DataSeriesValues(
                        'String',
                        "'Laporan'!\$B\${$this->paymentHeaderRow}",
                        null,
                        1
                    ),
                ],
                $categories,
                $dataSeriesValues
            );

            $series->setPlotDirection(
                DataSeries::DIRECTION_COL
            );

            $plotArea = new PlotArea(
                null,
                [$series]
            );

            $chart = new Chart(
                'paymentRevenueChart',
                new Title(
                    'Omzet Berdasarkan Metode Pembayaran'
                ),
                new Legend(
                    Legend::POSITION_BOTTOM
                ),
                $plotArea
            );

            $chart->setTopLeftPosition('F36');
            $chart->setBottomRightPosition('N50');

            $charts[] = $chart;
        }

        return $charts;
    }

    /*
    |--------------------------------------------------------------------------
    | Formatting
    |--------------------------------------------------------------------------
    */

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $this->buildReport();

                $sheet = $event->sheet->getDelegate();

                $highestRow = $sheet->getHighestRow();

                $sheet->freezePane('A5');

                /*
                |--------------------------------------------------------------------------
                | Default Font
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle(
                    "A1:N{$highestRow}"
                )
                    ->getFont()
                    ->setName('Calibri')
                    ->setSize(11);

                /*
                |--------------------------------------------------------------------------
                | Judul
                |--------------------------------------------------------------------------
                */

                $sheet->mergeCells('A1:D1');

                $sheet->getStyle('A1:D1')
                    ->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'size' => 16,
                        ],
                        'alignment' => [
                            'horizontal' =>
                                Alignment::HORIZONTAL_CENTER,
                            'vertical' =>
                                Alignment::VERTICAL_CENTER,
                        ],
                    ]);

                $sheet->getRowDimension(1)
                    ->setRowHeight(28);

                /*
                |--------------------------------------------------------------------------
                | Section Header
                |--------------------------------------------------------------------------
                */

                $sectionRows = [
                    4,
                    $this->dailySectionRow,
                    $this->paymentSectionRow,
                    $this->topProductSectionRow,
                ];

                foreach ($sectionRows as $row) {
                    $sheet->mergeCells(
                        "A{$row}:D{$row}"
                    );

                    $sheet->getStyle(
                        "A{$row}:D{$row}"
                    )->applyFromArray([
                        'font' => [
                            'bold' => true,
                        ],
                        'fill' => [
                            'fillType' =>
                                Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => 'D1FAE5',
                            ],
                        ],
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Header Tabel
                |--------------------------------------------------------------------------
                */

                $headerRows = [
                    $this->dailyHeaderRow,
                    $this->paymentHeaderRow,
                    $this->topProductHeaderRow,
                ];

                foreach ($headerRows as $row) {
                    $sheet->getStyle(
                        "A{$row}:D{$row}"
                    )->applyFromArray([
                        'font' => [
                            'bold' => true,
                        ],
                        'fill' => [
                            'fillType' =>
                                Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => 'E5E7EB',
                            ],
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' =>
                                    Border::BORDER_THIN,
                            ],
                        ],
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Border
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle(
                    "A4:D{$highestRow}"
                )
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(
                        Border::BORDER_THIN
                    );

                /*
                |--------------------------------------------------------------------------
                | Format Rupiah - Ringkasan
                |--------------------------------------------------------------------------
                */

                foreach ([5, 7, 9] as $row) {
                    $sheet->getStyle(
                        "B{$row}"
                    )
                        ->getNumberFormat()
                        ->setFormatCode(
                            '"Rp" #,##0'
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | Format Rupiah - Penjualan Harian
                |--------------------------------------------------------------------------
                */

                if (
                    $this->dailySales->isNotEmpty()
                ) {
                    $sheet->getStyle(
                        "B{$this->dailyDataStartRow}:B{$this->dailyDataEndRow}"
                    )
                        ->getNumberFormat()
                        ->setFormatCode(
                            '"Rp" #,##0'
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | Format Rupiah - Payment Summary
                |--------------------------------------------------------------------------
                */

                if (
                    $this->paymentSummary->isNotEmpty()
                ) {
                    $sheet->getStyle(
                        "B{$this->paymentDataStartRow}:B{$this->paymentDataEndRow}"
                    )
                        ->getNumberFormat()
                        ->setFormatCode(
                            '"Rp" #,##0'
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | Format Rupiah - Top Products
                |--------------------------------------------------------------------------
                */

                if (
                    $this->topProducts->isNotEmpty()
                ) {
                    $topProductDataStartRow =
                        $this->topProductHeaderRow + 1;

                    $topProductDataEndRow =
                        $this->topProductHeaderRow +
                        $this->topProducts->count();

                    $sheet->getStyle(
                        "D{$topProductDataStartRow}:D{$topProductDataEndRow}"
                    )
                        ->getNumberFormat()
                        ->setFormatCode(
                            '"Rp" #,##0'
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | Alignment
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle(
                    "B5:D{$highestRow}"
                )
                    ->getAlignment()
                    ->setHorizontal(
                        Alignment::HORIZONTAL_RIGHT
                    );

                /*
                |--------------------------------------------------------------------------
                | Column Width
                |--------------------------------------------------------------------------
                */

                $sheet->getColumnDimension('A')
                    ->setWidth(24);

                $sheet->getColumnDimension('B')
                    ->setWidth(22);

                $sheet->getColumnDimension('C')
                    ->setWidth(20);

                $sheet->getColumnDimension('D')
                    ->setWidth(24);
            },
        ];
    }
}


/*
|--------------------------------------------------------------------------
| Sheet Riwayat Transaksi
|--------------------------------------------------------------------------
*/

class TransactionHistorySheet implements
    FromCollection,
    WithTitle,
    ShouldAutoSize,
    WithEvents
{
    public function __construct(
        protected int $businessId,
        protected string $startDate,
        protected string $endDate
    ) {
    }

    public function title(): string
    {
        return 'Riwayat Transaksi';
    }

    public function collection(): Collection
    {
        $transactions = Transaction::query()
            ->with([
                'user',
                'items',
            ])
            ->where(
                'business_id',
                $this->businessId
            )
            ->where(
                'payment_status',
                'paid'
            )
            ->whereDate(
                'created_at',
                '>=',
                $this->startDate
            )
            ->whereDate(
                'created_at',
                '<=',
                $this->endDate
            )
            ->latest()
            ->get();

        $rows = collect([
            [
                'Invoice',
                'Tanggal',
                'Kasir',
                'Produk',
                'Qty',
                'Harga',
                'Subtotal',
                'Diskon',
                'Total',
                'Metode Pembayaran',
                'Status',
            ],
        ]);

        foreach ($transactions as $transaction) {
            foreach (
                $transaction->items as $index => $item
            ) {
                $isFirstItem = $index === 0;

                $rows->push([
                    $transaction->invoice_number,

                    $transaction->created_at?->format(
                        'd-m-Y H:i'
                    ),

                    $transaction->user?->name ?? '-',

                    $item->product_name,

                    $item->quantity,

                    $item->price,

                    $item->subtotal,

                    $isFirstItem
                        ? $transaction->discount
                        : null,

                    $isFirstItem
                        ? $transaction->total
                        : null,

                    $isFirstItem
                        ? strtoupper(
                            $transaction->payment_method
                        )
                        : null,

                    $isFirstItem
                        ? strtoupper(
                            $transaction->payment_status
                        )
                        : null,
                ]);
            }
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (
                AfterSheet $event
            ) {
                $sheet = $event->sheet->getDelegate();

                $sheet->freezePane('A2');

                /*
                |--------------------------------------------------------------------------
                | Header
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle('A1:K1')
                    ->applyFromArray([
                        'font' => [
                            'bold' => true,
                        ],
                        'fill' => [
                            'fillType' =>
                                Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => 'D1FAE5',
                            ],
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' =>
                                    Border::BORDER_THIN,
                            ],
                        ],
                        'alignment' => [
                            'horizontal' =>
                                Alignment::HORIZONTAL_CENTER,
                            'vertical' =>
                                Alignment::VERTICAL_CENTER,
                        ],
                    ]);

                $highestRow =
                    $sheet->getHighestRow();

                /*
                |--------------------------------------------------------------------------
                | Data
                |--------------------------------------------------------------------------
                */

                if ($highestRow >= 2) {
                    $sheet->getStyle(
                        "A1:K{$highestRow}"
                    )
                        ->getBorders()
                        ->getAllBorders()
                        ->setBorderStyle(
                            Border::BORDER_THIN
                        );

                    $sheet->getStyle(
                        "F2:I{$highestRow}"
                    )
                        ->getNumberFormat()
                        ->setFormatCode(
                            '"Rp" #,##0'
                        );

                    $sheet->getStyle(
                        "E2:E{$highestRow}"
                    )
                        ->getAlignment()
                        ->setHorizontal(
                            Alignment::HORIZONTAL_CENTER
                        );

                    $sheet->getStyle(
                        "K2:K{$highestRow}"
                    )
                        ->getAlignment()
                        ->setHorizontal(
                            Alignment::HORIZONTAL_CENTER
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | Column Width
                |--------------------------------------------------------------------------
                */

                $sheet->getColumnDimension('A')
                    ->setWidth(22);

                $sheet->getColumnDimension('B')
                    ->setWidth(20);

                $sheet->getColumnDimension('C')
                    ->setWidth(22);

                $sheet->getColumnDimension('D')
                    ->setWidth(30);

                $sheet->getColumnDimension('E')
                    ->setWidth(10);

                $sheet->getColumnDimension('F')
                    ->setWidth(18);

                $sheet->getColumnDimension('G')
                    ->setWidth(18);

                $sheet->getColumnDimension('H')
                    ->setWidth(18);

                $sheet->getColumnDimension('I')
                    ->setWidth(18);

                $sheet->getColumnDimension('J')
                    ->setWidth(20);

                $sheet->getColumnDimension('K')
                    ->setWidth(15);
            },
        ];
    }
}