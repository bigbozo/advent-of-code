<?php

namespace Bizbozo\AdventOfCode\Tests\Benchmark;

use Bizbozo\AdventOfCode\Traits\UsesInput;

class AdventOfCodeBench2026
{
    use UsesInput;







    /**
     * @Revs(1000)
     */
    public function benchDay01(): void
    {
        (new \Bizbozo\AdventOfCode\Year2026\Day01\Solution)
            ->solve(file_get_contents($this->getInputFilename(2026, 1)));
    }


    /**
     * @Revs(1000)
     */
    public function benchDay02(): void
    {
        (new \Bizbozo\AdventOfCode\Year2026\Day02\Solution)
            ->solve(file_get_contents($this->getInputFilename(2026, 2)));
    }


    /**
     * @Revs(1)
     */
    public function benchDay03(): void
    {
        (new \Bizbozo\AdventOfCode\Year2026\Day03\Solution)
            ->solve(file_get_contents($this->getInputFilename(2026, 3)));
    }

}
