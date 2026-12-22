<?php
/*
Full Name: MUHAMMAD ANIQ AKMAL BIN MUHAMAD SHABANI
Student Reg. Number: 18DIT25F1107
Class: SW4_G1
Track & Group: SOFTWARE
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: II:2026/2027
*/
declare(strict_types=1);

namespace App\Booking;

use InvalidArgumentException;

final class FeeCalculator
{
    /**
     * @param array<string, array<string, mixed>> $courts
     */
    public function __construct(private array $courts)
    {
    }

    public function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        $court = $this->findCourt($courtId);

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException('Hours must be between 1 and 4.');
        }

        $startHour = $this->parseStartHour($startTime);
        $endHour = $startHour + $hours;

        if ($endHour > 22) {
            throw new InvalidArgumentException('Booking must end by 22:00.');
        }

        $normalRate = (float) ($court['normal_rate'] ?? 0.0);
        $peakRate = (float) ($court['peak_rate'] ?? 0.0);

        $total = 0.0;
        for ($hour = $startHour; $hour < $endHour; $hour++) {
            $total += $this->isPeakHour($hour) ? $peakRate : $normalRate;
        }

        if ($hours >= 3) {
            $total *= 0.9;
        }

        return round($total, 2);
    }

    /**
     * @return array<string, mixed>
     */
    private function findCourt(string $courtId): array
    {
        foreach ($this->courts as $key => $court) {
            if (!is_array($court)) {
                continue;
            }
            $id = (string) ($court['id'] ?? $key);
            if ($id === $courtId) {
                return $court;
            }
        }

        throw new InvalidArgumentException("Unknown court ID: {$courtId}");
    }

    private function parseStartHour(string $startTime): int
    {
        if (preg_match('/^(0[8-9]|1[0-9]|2[0-1]):00$/', $startTime) !== 1) {
            throw new InvalidArgumentException("Invalid start time: {$startTime}");
        }

        return (int) substr($startTime, 0, 2);
    }

    private function isPeakHour(int $hour): bool
    {
        return $hour >= 17 && $hour < 22;
    }
}