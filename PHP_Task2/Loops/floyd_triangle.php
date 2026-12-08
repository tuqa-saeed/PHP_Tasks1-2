
<?php

class FloydTriangle
{
    // Properties
    private int $numberOfRows;
    private int $currentNumber = 1;

    // Constructor
    public function __construct(int $numberOfRows)
    {
        if ($numberOfRows < 1) {
            throw new InvalidArgumentException(
                "Number of rows must be at least 1."
            );
        }

        $this->numberOfRows = $numberOfRows;
    }

    // Generate Triangle
    public function generateTriangle(): array
    {
        $triangle = [];

        for ($i = 1; $i <= $this->numberOfRows; $i++) {

            $row = [];

            for ($j = 1; $j <= $i; $j++) {

                $row[] = $this->currentNumber;

                $this->currentNumber++;
            }

            $triangle[] = $row;
        }

        return $triangle;
    }

    // Display Triangle
    public function displayTriangle(): void
    {
        $triangle = $this->generateTriangle();

        foreach ($triangle as $row) {

            echo implode(" ", $row) . "<br>";
        }
    }
}


// Create Object
$floyd = new FloydTriangle(5);

// Display Result
echo "<h2>Floyd Triangle</h2>";

$floyd->displayTriangle();

?>
