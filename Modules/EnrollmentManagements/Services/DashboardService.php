<?php

namespace Modules\EnrollmentManagements\Services;


use ConsoleTVs\Charts\Classes\Chartjs\Chart;
use ConsoleTVs\Charts\Classes\Highcharts\Chart as Hightcarts;

class DashboardService
{
    public function __construct()
    {
        //
    }

    public function enrollmentStudentChart()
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
              ->dataset('Total Enrollment', 'bar', $totals);

        $highCart = new Hightcarts();
        $highCart->title('Summary of enrollment');

        // Menambahkan data ke chart
        $highCart->labels($years);
             $highCart->dataset('Total Enrollment', 'area', $totals);
              $highCart->dataset('Student', 'area', $totalsStudent);

        return ['chart' => $chart, 'highcart' => $highCart];
    }
}
