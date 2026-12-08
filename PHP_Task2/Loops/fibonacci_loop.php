
<?php

class Fibonacci
{
    // 1. Property
    private int $numberOfTerms;

    // 2. Constructor
    public function __construct(int $numberOfTerms)
    {
        if ($numberOfTerms < 1) {
            throw new InvalidArgumentException(
                "Number of terms must be at least 1."
            );
        }

        $this->numberOfTerms = $numberOfTerms;
    }

    // 3. Generate Fibonacci Sequence
    public function generateSequence(): array
    {
        $sequence = [];

        if ($this->numberOfTerms >= 1) {
            $sequence[] = 0;
        }

        if ($this->numberOfTerms >= 2) {
            $sequence[] = 1;
        }

        for ($i = 2; $i < $this->numberOfTerms; $i++) {

            $nextNumber =
                $sequence[$i - 1] + $sequence[$i - 2];

            $sequence[] = $nextNumber;
        }

        return $sequence;
    }

    // 4. Display Result
    public function displaySequence(): void
    {
        $sequence = $this->generateSequence();

        echo implode(", ", $sequence);
    }
}


// 5. Create Object
$fibonacci = new Fibonacci(10);

// 6. Call Method
echo "<h2>Fibonacci Sequence</h2>";

$fibonacci->displaySequence();

?>
