<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Siswa;
use App\Models\Kelas;

class DataAkademik extends ChartWidget
{
    protected static ?string $heading = 'DATA JUMLAH SISWA PERJURUSAN';

    protected static string $color = 'info';
    
    protected function getData(): array
    {
        // Data untuk setiap jurusan dengan warna dan deskripsi masing-masing
        $datasets = [
            [
                'label' => 'PPLG',
                'data' => [30, 32, 33], // Contoh data: jumlah siswa per tingkat
                'backgroundColor' => '#4CAF50', // Hijau untuk PPLG
                'borderColor' => '#388E3C',
                'borderWidth' => 2,
            ],
            [
                'label' => 'MPLB',
                'data' => [20, 22, 20],
                'backgroundColor' => '#2196F3', // Biru untuk MPLB
                'borderColor' => '#1976D2',
                'borderWidth' => 2,
            ],
            [
                'label' => 'TJKT',
                'data' => [25, 23, 23],
                'backgroundColor' => '#FF9800', // Orange untuk TJKT
                'borderColor' => '#F57C00',
                'borderWidth' => 2,
            ],
            [
                'label' => 'DKV',
                'data' => [18, 20, 19],
                'backgroundColor' => '#E91E63', // Pink untuk DKV
                'borderColor' => '#C2185B',
                'borderWidth' => 2,
            ]
        ];

        return [
            'datasets' => $datasets,
            'labels' => ['KELAS X', 'KELAS XI', 'KELAS XII'],
        ];     
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'font' => [
                            'size' => 12,
                            'weight' => 'bold'
                        ]
                    ]
                ],
                'tooltip' => [
                    'enabled' => true,
                    'callbacks' => [
                        'afterBody' => function($context) {
                            $datasets = $this->getData()['datasets'];
                            $datasetIndex = $context[0]->datasetIndex;
                            return $datasets[$datasetIndex]['description'] ?? '';
                        }
                    ]
                ]
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'title' => [
                        'display' => true,
                    ]
                ],
                'x' => [
                    'title' => [
                        'display' => true,
                    ]
                ]
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
            'height' => 1000 // Menambahkan tinggi chart secara langsung di options
        ];
    }
}
