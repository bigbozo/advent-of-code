<?php

namespace Bizbozo\AdventOfCode\Year2026\Day01;

use Bizbozo\AdventOfCode\Solutions\AbstractSolution;
use Bizbozo\AdventOfCode\Solutions\SolutionResult;
use Bizbozo\AdventOfCode\Solutions\UnitResult;
use Override;

class Solution extends AbstractSolution
{

    private function parseData(string $stream)
    {
        return array_map('intval', explode("\n", chop($stream)));
    }

    public function getTitle(): string
    {
        return "Day 1 - Dusty Shed";
    }

    #[Override]
    public function solve(string $inputStream, ?string $inputStream2 = null, ?bool $isTest = true): SolutionResult
    {

        $data = static::parseData($inputStream);
        $counts = array_count_values($data);
        arsort($counts);
        $best3 = array_keys(array_slice($counts,0,3,true));
        asort($counts);
        $least3 = array_keys(array_slice($counts,0,3,true));

        $productBest = array_product($best3);
        $productLeast = array_product($least3);

        return new SolutionResult(
            1,
            new UnitResult("Product of the three most common %s", [$productBest]),
            new UnitResult('Product of the least common %s', [$productLeast])
        );
    }

    public function setStyle(\Symfony\Component\Console\Style\SymfonyStyle $style)
    {
        // TODO: Implement setStyle() method.
    }
}
