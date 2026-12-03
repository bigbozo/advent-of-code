<?php

namespace Bizbozo\AdventOfCode\Year2026\Day03;

use Bizbozo\AdventOfCode\Solutions\AbstractSolution;
use Bizbozo\AdventOfCode\Solutions\SolutionResult;
use Bizbozo\AdventOfCode\Solutions\UnitResult;
use Override;

class Solution extends AbstractSolution
{

    public function getTitle(): string
    {
        return "Day 3 - Foggy Forest";
    }

    #[Override] public function solve(string $inputStream, ?string $inputStream2 = null, ?bool $isTest = true): SolutionResult
    {

        [$result1,$result2] = new Solver($inputStream)->solve();

        return new SolutionResult(
            3,
            new UnitResult("The map contains %s squares", [$result1]),
            new UnitResult('The map contains %s squares',[$result2])
        );
    }
}
