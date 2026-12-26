<?php

namespace App;

trait Utilities
{
    public function getBMIValue($weight, $height): float
    {
        if (! is_numeric($weight) || ! is_numeric($height) || $height <= 0) {
            return 0;
        }

        return round($weight / ($height * $height), 2);
    }

    public function getBMICategory($weight, $height): string
    {
        $bmi = $this->getBMIValue($weight, $height);

        return match (true) {
            $bmi <= 0 => 'Unknown',
            $bmi < 18.5 => 'Underweight',
            $bmi < 25 => 'Normal',
            $bmi < 30 => 'Overweight',
            default => 'Obese',
        };
    }

    /*
     * Test ratings, from 5 (Excellent) to 0 (Poor), or null when there is no result.
     * A result between two bands gets the lower rating, because it missed the better band's limit.
     */

    public function getStickDropTestResult($result): ?int
    {
        return $this->rateLowerIsBetter($result, [5 => 2.4, 4 => 10.16, 3 => 17.78, 2 => 25.40, 1 => 30.48]);
    }

    public function getStandingLongJumpResult($result): ?int
    {
        return $this->rateHigherIsBetter($result, [5 => 201, 4 => 151, 3 => 126, 2 => 101, 1 => 55]);
    }

    public function getHexagonAgilityResult($result): ?int
    {
        return $this->rateLowerIsBetter($result, [5 => 5, 4 => 10, 3 => 15, 2 => 20, 1 => INF]);
    }

    public function get40meterSprintResult($result): ?int
    {
        return $this->rateLowerIsBetter($result, [5 => 4.5, 4 => 5.9, 3 => 7.0, 2 => 8.1, 1 => INF]);
    }

    /** Rated on the average of both feet. */
    public function getStorkBalanceResult($leftResult, $rightResult): ?int
    {
        if (! is_numeric($leftResult) || ! is_numeric($rightResult)) {
            return null;
        }

        return $this->rateHigherIsBetter(($leftResult + $rightResult) / 2, [5 => 161, 4 => 121, 3 => 81, 2 => 41, 1 => 1]);
    }

    public function getJugglingResult($result): ?int
    {
        return $this->rateHigherIsBetter($result, [5 => 41, 4 => 31, 3 => 21, 2 => 11, 1 => 1]);
    }

    public function getPushUpResult($result): ?int
    {
        return $this->rateHigherIsBetter($result, [5 => 33, 4 => 25, 3 => 17, 2 => 9, 1 => 1]);
    }

    public function getSitAndReachResult($result): ?int
    {
        return $this->rateHigherIsBetter($result, [5 => 61, 4 => 46, 3 => 31, 2 => 16, 1 => 0]);
    }

    public function getPlankResult($result): ?int
    {
        return $this->rateHigherIsBetter($result, [5 => 51, 4 => 46, 3 => 31, 2 => 16, 1 => 1]);
    }

    public function getScoreEquivalent(?int $score): string
    {
        return match ($score) {
            5 => 'Excellent',
            4 => 'Very Good',
            3 => 'Good',
            2 => 'Fair',
            1 => 'Needs Improvement',
            null => 'Not recorded',
            default => 'Poor',
        };
    }

    /** @param array<int, float|int> $minimums lowest result for each rating, best rating first */
    private function rateHigherIsBetter($result, array $minimums): ?int
    {
        if (! is_numeric($result)) {
            return null;
        }

        foreach ($minimums as $rating => $minimum) {
            if ((float) $result >= $minimum) {
                return $rating;
            }
        }

        return 0;
    }

    /** @param array<int, float|int> $maximums highest result for each rating, best rating first */
    private function rateLowerIsBetter($result, array $maximums): ?int
    {
        if (! is_numeric($result)) {
            return null;
        }

        foreach ($maximums as $rating => $maximum) {
            if ((float) $result <= $maximum) {
                return $rating;
            }
        }

        return 0;
    }
}
