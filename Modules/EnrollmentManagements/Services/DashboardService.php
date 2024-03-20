<?php

namespace Modules\EnrollmentManagements\Services;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;
use ConsoleTVs\Charts\Classes\Highcharts\Chart as HighChart;

class DashboardService
{
    public function __construct()
    {
        //
    }

    public function enrollmentStudentChart(): array
    {
         $enrollmentData = [
            '2020' => 100,
            '2021' => 150,
            '2022' => 200,
            '2023' => 180,
         ];

         $student = [
            '2020' => 200,
            '2021' => 120,
            '2022' => 150,
            '2023' => 340,
         ];

        $years = array_keys($enrollmentData);
        $totals = array_values($enrollmentData);
        $totalsStudent = array_values($student);

        $chart = new Chart();
        $chart->title('Enrollment Chart');
        $chart->labels($years)
              ->dataset('Total Enrollment', 'pie', $totals)
              ->options([
                  'color' => '#ff0000',
                  ]);
        $chart->options($this->chartOptions('Enrollment Chart'));
        $chart->api();

        $highCart = new HighChart();
        $highCart->title('Summary of enrollment');

        // Menambahkan data ke chart
        $highCart->labels($years);
        $highCart->dataset('Total Enrollment', 'area', $totals);
        $highCart->dataset('Student', 'area', $totalsStudent);
        $highCart->api();
        return ['chart' => $chart, 'highcart' => $highCart];
    }

    private function chartOptions($title): array
    {
		return [
            [
            'x' => [
            'type' => 'time',
            'ticks' => [
            'autoSkip' => true,
            'maxTicksLimit' => 20
            ],
            'display' => true,
            'scaleLabel' => [
            'display' => true,
            'labelString' => 'Point'
            ]
            ],
            'y' => [
            'display' => true,
            'scaleLabel' => [
            'display' => true,
            'labelString' => 'Value'
            ]
            ]
            ],
            'legend' => [
				'align'         => 'right',
				'verticalAlign' => 'top',
				'floating'      => true,
				'layout'        => 'vertical',
				'padding'       => 20,
			],
		];
	}
}
