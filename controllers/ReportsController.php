<?php

namespace app\controllers;

use app\components\BaseController;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\db\Query;

use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use yii\web\ForbiddenHttpException;

class ReportsController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'export'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // only logged-in users
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        if (Yii::$app->user->identity->role== 'superadmin') {
        throw new ForbiddenHttpException('Not allowed to access this page');
        }       
      
        return $this->render('index');
    }

    public function actionExport($type = 'daily', $format = 'pdf', $start_date = null, $end_date = null)
    {
        //$db = Yii::$app->db;

        // Calculate date ranges
        $today = date('Y-m-d');
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $startOfMonth = date('Y-m-01');

        switch ($type) {
            case 'daily':
                $startDate = $today;
                $endDate = $today;
                $reportTitle = 'Daily';
                break;
            case 'weekly':
                $startDate = $startOfWeek;
                $endDate = $today;
                $reportTitle = 'Weekly';
                break;
            case 'monthly':
                $startDate = $startOfMonth;
                $endDate = $today;
                $reportTitle = 'Monthly';
                break;
            case 'custom':
                $start_date = Yii::$app->request->get('start_date');
                $end_date   = Yii::$app->request->get('end_date');
                if (!$start_date || !$end_date) {
                    throw new NotFoundHttpException("Start and End date required for custom report.");
                }
                $startDate = date('Y-m-d H:i:s', strtotime($start_date));
                $endDate = date('Y-m-d H:i:s', strtotime($end_date));
                $reportTitle = 'Custom Range';
                break;
            default:
                throw new NotFoundHttpException("Invalid report type.");
        }

        // Get stock sales
        $stockSales = (new Query())
            ->select(['stock.item_name', 'ss.quantity_sold', 'ss.total_price','ss.selling_date'])
            ->from(['ss' => 'stock_sales'])
            ->leftJoin('stock', 'stock.id = ss.stock_id')
            ->where(['between', 'ss.selling_date', $startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->all();

        // Get service sales
        $services = (new Query())
            ->select(['service_name', 'price', 'service_date'])
            ->from('services')
            ->where(['between', 'service_date', $startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->all();

        if ($format === 'pdf') {
            return $this->generatePdf($reportTitle, $startDate, $endDate, $stockSales, $services);
        } elseif ($format === 'excel') {
            return $this->generateExcel($reportTitle, $startDate, $endDate, $stockSales, $services);
        } else {
            throw new NotFoundHttpException("Invalid format.");
        }
    }

    protected function generatePdf($title, $startDate, $endDate, $stockSales, $services)
    {
        $mpdf = new Mpdf();
        $html = "<h2>{$title} Report</h2>";
        $html .= "<p>From <strong>{$startDate}</strong> to <strong>{$endDate}</strong></p>";

        // Stock Sales Table
        $html .= "<h3>Stock Sales</h3>";
        $html .= "<table border='1' cellspacing='0' cellpadding='5'>
                    <thead><tr><th>Item</th><th>Qty</th><th>Total</th><th>Date</th></tr></thead><tbody>";
        foreach ($stockSales as $row) {
            $html .= "<tr>
                        <td>{$row['item_name']}</td>
                        <td>{$row['quantity_sold']}</td>
                        <td>KES " . number_format($row['total_price'], 2) . "</td>
                        <td>{$row['selling_date']}</td>
                    </tr>";
        }
        $html .= "</tbody></table>";

        // Services Table
        $html .= "<h3>Cyber Services</h3>";
        $html .= "<table border='1' cellspacing='0' cellpadding='5'>
                    <thead><tr><th>Service</th><th>Price</th><th>Date</th></tr></thead><tbody>";
        foreach ($services as $row) {
            $html .= "<tr>
                        <td>{$row['service_name']}</td>
                        <td>KES " . number_format($row['price'], 2) . "</td>
                        <td>{$row['service_date']}</td>
                    </tr>";
        }
        $html .= "</tbody></table>";

        $mpdf->WriteHTML($html);
        $fileName = "{$title}_Report_" . date('Ymd_His') . ".pdf";

        return Yii::$app->response->sendContentAsFile($mpdf->Output('', 'S'), $fileName, [
            'mimeType' => 'application/pdf',
        ]);
    }

    protected function generateExcel($title, $startDate, $endDate, $stockSales, $services)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle("{$title} Report");

        $row = 1;
        $sheet->setCellValue("A{$row}", "{$title} Report");
        $row++;
        $sheet->setCellValue("A{$row}", "From: {$startDate} To: {$endDate}");
        $row += 2;

        // Stock Sales Section
        $sheet->setCellValue("A{$row}", "Stock Sales");
        $row++;
        $sheet->fromArray(['Item Name', 'Quantity Sold', 'Total Price', 'Selling Date'], NULL, "A{$row}");
        $row++;

        foreach ($stockSales as $sale) {
            $sheet->fromArray([
                $sale['item_name'],
                $sale['quantity_sold'],
                $sale['total_price'],
                $sale['selling_date'],
            ], NULL, "A{$row}");
            $row++;
        }

        $row += 2;
        $sheet->setCellValue("A{$row}", "Services");
        $row++;
        $sheet->fromArray(['Service Name', 'Price', 'Service Date'], NULL, "A{$row}");
        $row++;

        foreach ($services as $service) {
            $sheet->fromArray([
                $service['service_name'],
                $service['price'],
                $service['service_date'],
            ], NULL, "A{$row}");
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = "{$title}_Report_" . date('Ymd_His') . ".xlsx";
        $tempFile = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($tempFile);

        return Yii::$app->response->sendFile($tempFile, $filename, [
            'mimeType' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'inline' => false,
        ]);
    }
}
