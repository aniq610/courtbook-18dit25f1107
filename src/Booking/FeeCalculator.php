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

class FeeCalculator
{
    /**
     * @param array<string, array{id: string, name: string, type: string, normal_rate: float, peak_rate: float}> $courts
     */
    public function __construct(private readonly array $courts)
    {
    }

    public function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        if (!isset($this->courts[$courtId])) {
            throw new InvalidArgumentException("Invalid court ID: {$courtId}");
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException("Booking duration must be between 1 and 4 hours.");
        }

        if (!preg_match('/^(0[8-9]|1[0-9]|2[0-1]):00$/', $startTime)) {
            throw new InvalidArgumentException("Invalid start time: {$startTime}");
        }

        $startHour = (int) substr($startTime, 0, 2);
        $endHour = $startHour + $hours;

        if ($startHour < 8 || $endHour > 22) {
            throw new InvalidArgumentException("Booking must start from 08:00 and end by 22:00.");
        }

        $court = $this->courts[$courtId];
        $normalRate = (float) $court['normal_rate'];
        $peakRate = (float) $court['peak_rate'];

        $subtotal = 0.0;
        for ($hour = $startHour; $hour < $endHour; $hour++) {
            $isPeak = ($hour >= 17 && $hour < 22);
            $subtotal += $isPeak ? $peakRate : $normalRate;
        }

        if ($hours >= 3) {
            $subtotal *= 0.90;
        }

        return round($subtotal, 2);
    }
}