<?php
declare(strict_types=1);

// Name: Abraham Ashitei | Student ID: 22476866 | Hostel Room
class HostelRoom
{
    private array $residents = [];

    public function __construct(
        private readonly string $roomNumber,
        private int $capacity
    ) {
        if (trim($roomNumber) === '') {
            throw new InvalidArgumentException('Room number cannot be empty.');
        }
        if ($capacity < 1) {
            throw new InvalidArgumentException('Capacity must be at least 1.');
        }
    }

    public function addResident(string $name): bool
    {
        $name = trim($name);
        if ($name === '' || $this->isFull() || in_array($name, $this->residents, true)) {
            return false;
        }

        $this->residents[] = $name;
        return true;
    }

    public function removeResident(string $name): bool
    {
        $index = array_search(trim($name), $this->residents, true);
        if ($index === false) {
            return false;
        }

        array_splice($this->residents, $index, 1);
        return true;
    }

    public function getRoomNumber(): string
    {
        return $this->roomNumber;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function getResidentCount(): int
    {
        return count($this->residents);
    }

    public function getResidents(): array
    {
        return $this->residents;
    }

    public function isFull(): bool
    {
        return $this->getResidentCount() >= $this->capacity;
    }

    public function getAvailableSpaces(): int
    {
        return $this->capacity - $this->getResidentCount();
    }

    public function getOccupancyRate(): float
    {
        if ($this->residents === []) {
            return 0.0;
        }
        return round(($this->getResidentCount() / $this->capacity) * 100, 1);
    }

    public function getStatus(): string
    {
        if ($this->isFull()) {
            return 'Full';
        }
        if ($this->residents === []) {
            return 'Empty';
        }
        return 'Partially Occupied';
    }
}
