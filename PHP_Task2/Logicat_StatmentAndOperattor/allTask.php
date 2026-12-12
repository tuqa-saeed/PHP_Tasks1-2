
<?php

// =====================================
// 1. Leap Year
// =====================================

class LeapYear
{
    private int $year;

    public function __construct(int $year)
    {
        $this->year = $year;
    }

    public function isLeapYear(): bool
    {
        return (
            ($this->year % 4 === 0 && $this->year % 100 !== 0)
            || ($this->year % 400 === 0)
        );
    }
}


// =====================================
// 2. Temperature / Season
// =====================================

class Season
{
    private float $temperature;

    public function __construct(float $temperature)
    {
        $this->temperature = $temperature;
    }

    public function getSeasonMessage(): string
    {
        if ($this->temperature < 20) {
            return "It is wintertime!";
        }

        return "It is summertime!";
    }
}


// =====================================
// 3. Sum of Two Integers
// =====================================

class IntegerSum
{
    private int $firstInteger;
    private int $secondInteger;

    public function __construct(int $firstInteger, int $secondInteger)
    {
        $this->firstInteger = $firstInteger;
        $this->secondInteger = $secondInteger;
    }

    public function calculateSum(): int
    {
        $sum = $this->firstInteger + $this->secondInteger;

        if ($this->firstInteger === $this->secondInteger) {
            return $sum * 3;
        }

        return $sum;
    }
}


// =====================================
// 4. Range - Divisible by 4
// =====================================

class NumberRange
{
    private int $start;
    private int $end;

    public function __construct(int $start, int $end)
    {
        if ($start > $end) {
            throw new InvalidArgumentException(
                "Start must be less than or equal to end."
            );
        }

        $this->start = $start;
        $this->end = $end;
    }

    public function getDivisibleNumbers(): array
    {
        $numbers = [];

        for ($i = $this->start; $i <= $this->end; $i++) {

            if ($i % 4 === 0) {
                $numbers[] = $i;
            }
        }

        return $numbers;
    }
}


// =====================================
// 5. Unique Random Numbers
// =====================================

class UniqueRandomNumbers
{
    private int $minRange;
    private int $maxRange;
    private int $count;

    public function __construct(
        int $minRange,
        int $maxRange,
        int $count
    ) {
        if ($minRange > $maxRange) {
            throw new InvalidArgumentException(
                "Minimum range cannot exceed maximum range."
            );
        }

        $availableNumbers = $maxRange - $minRange + 1;

        if ($count < 0 || $count > $availableNumbers) {
            throw new InvalidArgumentException(
                "Invalid count for the given range."
            );
        }

        $this->minRange = $minRange;
        $this->maxRange = $maxRange;
        $this->count = $count;
    }

    public function generateNumbers(): array
    {
        $randomNumbers = [];

        while (count($randomNumbers) < $this->count) {

            $randomNumber = random_int(
                $this->minRange,
                $this->maxRange
            );

            if (!in_array($randomNumber, $randomNumbers, true)) {

                $randomNumbers[] = $randomNumber;
            }
        }

        return $randomNumbers;
    }
}


// =====================================
// Main Program - Create Objects
// =====================================

// 1. Leap Year
echo "<h3>Leap Year</h3>";

$leapYear = new LeapYear(2013);

if ($leapYear->isLeapYear()) {
    echo "This year is a leap year.";
} else {
    echo "This year is not a leap year.";
}


// 2. Season
echo "<h3>Season</h3>";

$season = new Season(27);

echo $season->getSeasonMessage();


// 3. Sum
echo "<h3>Sum of Integers</h3>";

$integerSum = new IntegerSum(2, 2);

echo $integerSum->calculateSum();


// 4. Range
echo "<h3>Range</h3>";

$range = new NumberRange(200, 250);

echo implode(", ", $range->getDivisibleNumbers());


// 5. Unique Random Numbers
echo "<h3>Unique Random Numbers</h3>";

$randomNumbers = new UniqueRandomNumbers(11, 20, 10);

echo implode(" ", $randomNumbers->generateNumbers());

?>
