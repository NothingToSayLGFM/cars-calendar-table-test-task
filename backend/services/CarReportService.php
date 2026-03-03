<?php

namespace app\services;

use app\models\Car;
use app\models\Booking;
use DateTimeImmutable;
use DateInterval;
use yii\db\Query;

class CarReportService
{
    public function getAvailableYears(): array
    {
        $years = (new Query())
            ->select('DISTINCT YEAR(start_date) AS year')
            ->from('rc_bookings')
            ->where(['company_id' => 1])
            ->andWhere(['status' => 1])
            ->andWhere(['!=', 'is_deleted', 1])
            ->orderBy(['year' => SORT_DESC])
            ->column();

        return array_map('intval', $years);
    }

    public function getMonthlyReport(int $year, int $month, int $page = 1, int $limit = 20): array
    {
        $from = new DateTimeImmutable("$year-$month-01 00:00:00");
        $to = $from->modify('first day of next month');

        $totalDays = $from->diff($to)->days;

        $page = max(1, $page);
        $limit = max(1, min(100, $limit));
        $offset = ($page - 1) * $limit;

        $query = (new Query())
            ->select([
                'c.car_id',
                'c.attribute_year',
                'c.registration_number',
                'c.car_body_id',
                'ct.title AS name',
                'ct.attribute_color AS color',
            ])
            ->from('rc_cars c')
            ->leftJoin('rc_cars_translations ct', 'ct.car_id = c.car_id AND ct.lang = :lang', [':lang' => 'en'])
            ->where(['c.company_id' => 1])
            ->andWhere(['c.status' => 1])
            ->andWhere(['!=', 'c.is_deleted', 1]);

        $totalItems = (int) $query->count();
        $totalPages = (int) ceil($totalItems / $limit);

        $cars = $query
            ->orderBy(['c.car_id' => SORT_ASC])
            ->offset($offset)
            ->limit($limit)
            ->all();

        $result = [];

        foreach ($cars as $car) {

            $free = $this->getFreeDaysForCar($car['car_id'], $from, $to);
            $busy = $totalDays - $free;

            $result[] = [
                'id' => (int) $car['car_id'],
                'name' => $car['name'],
                'year' => $car['attribute_year'],
                'number' => $car['registration_number'],
                'color' => $car['color'],
                'free' => $free,
                'busy' => $busy,
                'all' => $totalDays,
            ];
        }

        return [
            'year' => $year,
            'month' => $month,
            'total_days' => $totalDays,
            'data' => $result,
            'meta' => [
                'total_items' => $totalItems,
                'total_pages' => $totalPages,
                'current_page' => $page,
                'limit' => $limit,
            ],
        ];
    }

    private function getFreeDaysForCar(int $carId, DateTimeImmutable $from, DateTimeImmutable $to): int
    {
        $freeDays = 0;

        $bookings = Booking::find()
            ->where(['car_id' => $carId])
            ->andWhere(['status' => 1])
            ->andWhere(['company_id' => 1])
            ->andWhere(['!=', 'is_deleted', 1])
            ->andWhere(['>', 'end_date', $from->format('Y-m-d H:i:s')])
            ->andWhere(['<', 'start_date', $to->format('Y-m-d H:i:s')])
            ->orderBy(['start_date' => SORT_ASC])
            ->asArray()
            ->all();

        $currentDay = $from;

        while ($currentDay < $to) {

            $dayStart = $currentDay->setTime(9, 0);
            $dayEnd   = $currentDay->setTime(21, 0);

            $dayBookings = [];

            foreach ($bookings as $booking) {

                $start = new DateTimeImmutable($booking['start_date']);
                $end   = new DateTimeImmutable($booking['end_date']);

                if ($end <= $dayStart || $start >= $dayEnd) {
                    continue;
                }

                $dayBookings[] = [
                    'start' => $start > $dayStart ? $start : $dayStart,
                    'end'   => $end < $dayEnd ? $end : $dayEnd,
                ];
            }

            if (empty($dayBookings)) {
                $freeDays++;
                $currentDay = $currentDay->add(new DateInterval('P1D'));
                continue;
            }

            usort($dayBookings, fn($a, $b) => $a['start'] <=> $b['start']);

            $merged = [];
            foreach ($dayBookings as $interval) {
                if (empty($merged)) {
                    $merged[] = $interval;
                    continue;
                }

                $last = &$merged[count($merged) - 1];

                if ($interval['start'] <= $last['end']) {
                    if ($interval['end'] > $last['end']) {
                        $last['end'] = $interval['end'];
                    }
                } else {
                    $merged[] = $interval;
                }
            }

            $maxGap = 0;

            $gap = $merged[0]['start']->getTimestamp() - $dayStart->getTimestamp();
            $maxGap = max($maxGap, $gap);

            for ($i = 0; $i < count($merged) - 1; $i++) {
                $gap = $merged[$i + 1]['start']->getTimestamp() - $merged[$i]['end']->getTimestamp();
                $maxGap = max($maxGap, $gap);
            }

            $lastEnd = $merged[count($merged) - 1]['end'];
            $gap = $dayEnd->getTimestamp() - $lastEnd->getTimestamp();
            $maxGap = max($maxGap, $gap);

            if ($maxGap >= 32400) { // 9 часов
                $freeDays++;
            }

            $currentDay = $currentDay->add(new DateInterval('P1D'));
        }

        return $freeDays;
    }
}