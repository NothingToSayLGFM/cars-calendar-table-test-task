<?php

namespace app\controllers\api;

use yii\rest\Controller;
use Yii;
use app\services\CarReportService;

class ReportController extends Controller
{
    public function actionMonthly()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $year = (int) Yii::$app->request->get('year');
        $month = (int) Yii::$app->request->get('month');

        if (!$year || !$month) {
            return [
                'error' => 'year and month are required'
            ];
        }

        $page = (int) Yii::$app->request->get('page', 1);
        $limit = (int) Yii::$app->request->get('limit', 20);

        $service = new CarReportService();

        return $service->getMonthlyReport($year, $month, $page, $limit);
    }

    public function actionYears()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $service = new CarReportService();

        return [
            'years' => $service->getAvailableYears(),
        ];
    }
}