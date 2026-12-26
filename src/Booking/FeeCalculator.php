<?php
/*
 * Full Name: [TAN YEE THONG]
 * Student Reg. Number: [18DIT25F1178]
 * Class: [DIT4C]
 * Track & Group: [SW4_G2]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

declare(strict_types=1);

namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(string $courtId, string $startTime, int $hours): float
    {
        if (!isset($this->courts[$courtId])) {
            throw new InvalidArgumentException("Invalid court ID: $courtId");
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException("Booking hours must be between 1 and 4.");
        }

        $parts = explode(':', $startTime);
        if (count($parts) !== 2 || $parts[1] !== '00' || !ctype_digit($parts[0])) {
            throw new InvalidArgumentException("Start time must be in full hour format (HH:00).");
        }

        $startHour = (int) $parts[0];
        $endHour = $startHour + $hours;

        if ($startHour < 8 || $endHour > 22) {
            throw new InvalidArgumentException("Booking must be between 08:00 and 22:00.");
        }

        $court = $this->courts[$courtId];
        $normalRate = (float) $court['normal_rate'];
        $peakRate = (float) $court['peak_rate'];

        $total = 0.0;
        for ($hour = $startHour; $hour < $endHour; $hour++) {
            if ($hour >= 17 && $hour < 22) {
                $total += $peakRate;
            } else {
                $total += $normalRate;
            }
        }

        if ($hours >= 3) {
            $total = $total * 0.9;
        }

        return round($total, 2);
    }
}