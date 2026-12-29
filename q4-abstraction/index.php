<?php
declare(strict_types=1);

// Name: Abraham Ashitei | Student ID: 22476866 | Hostel Room
require_once __DIR__ . '/HostelRoom.php';

$room = new HostelRoom('A-204', 2);
echo 'Initial status: ' . $room->getStatus() . PHP_EOL;
echo 'Add Ama: ' . ($room->addResident(' Ama Mensah ') ? 'true' : 'false') . PHP_EOL;
echo 'Reject duplicate Ama: ' . ($room->addResident('Ama Mensah') ? 'true' : 'false') . PHP_EOL;
echo 'Reject empty resident: ' . ($room->addResident('   ') ? 'true' : 'false') . PHP_EOL;
echo 'Add Kojo: ' . ($room->addResident('Kojo Boateng') ? 'true' : 'false') . PHP_EOL;
echo 'Reject over capacity: ' . ($room->addResident('Esi Owusu') ? 'true' : 'false') . PHP_EOL;
echo 'Status: ' . $room->getStatus() . PHP_EOL;
echo 'Occupancy rate: ' . number_format($room->getOccupancyRate(), 1) . '%' . PHP_EOL;
echo 'Available spaces: ' . $room->getAvailableSpaces() . PHP_EOL;
echo 'Remove missing resident: ' . ($room->removeResident('Yaw Asare') ? 'true' : 'false') . PHP_EOL;
echo 'Remove Kojo: ' . ($room->removeResident('Kojo Boateng') ? 'true' : 'false') . PHP_EOL;
echo 'Status after removal: ' . $room->getStatus() . PHP_EOL;
echo 'Residents: ' . implode(', ', $room->getResidents()) . PHP_EOL;

try {
    new HostelRoom('', 2);
} catch (InvalidArgumentException $error) {
    echo 'Empty room number rejected: ' . $error->getMessage() . PHP_EOL;
}

try {
    new HostelRoom('A-205', 0);
} catch (InvalidArgumentException $error) {
    echo 'Invalid capacity rejected: ' . $error->getMessage() . PHP_EOL;
}
