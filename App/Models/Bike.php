<?php

namespace App\Models;

class Bike
{
    private int $bikeId;
    private string $registrationNumber;
    private bool $availability;
    private ?string $photo;

    public function getBikeId(): int
    {
        return $this->bikeId;
    }

    public function setBikeId($bikeId): void
    {
        $this->bikeId = (int) $bikeId;
    }

    public function getRegistrationNumber(): string
    {
        return $this->registrationNumber;
    }

    public function setRegistrationNumber($registrationNumber): void
    {
        $this->registrationNumber = $registrationNumber;
    }

    public function getAvailability(): bool
    {
        return $this->availability;
    }

    public function setAvailability($availability): void
    {
        $this->availability = (bool) $availability;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto($photo): void
    {
        $this->photo = $photo;
    }
}