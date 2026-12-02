<?php

namespace App\Models;

class Reservation
{
    private int $resNum;
    private int $userId;
    private int $bikeId;
    private string $startDate;
    private string $endDate;

    public function getResNum(): int
    {
        return $this->resNum;
    }

    public function setResNum($resNum): void
    {
        $this->resNum = (int) $resNum;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function setUserId($userId): void
    {
        $this->userId = (int) $userId;
    }

    public function getBikeId(): int
    {
        return $this->bikeId;
    }

    public function setBikeId($bikeId): void
    {
        $this->bikeId = (int) $bikeId;
    }

    public function getStartDate(): string
    {
        return $this->startDate;
    }

    public function setStartDate($startDate): void
    {
        $this->startDate = $startDate;
    }

    public function getEndDate(): string
    {
        return $this->endDate;
    }

    public function setEndDate($endDate): void
    {
        $this->endDate = $endDate;
    }
}