<?php

namespace Bizbozo\AdventOfCode\Year2026\Day02;

use Bizbozo\AdventOfCode\Solutions\AbstractSolution;
use Bizbozo\AdventOfCode\Solutions\SolutionResult;
use Bizbozo\AdventOfCode\Solutions\UnitResult;
use Override;

class Solution extends AbstractSolution
{

    private function parseData(string $stream)
    {
        $stream = 'r'.$stream;
        $stops = str_split($stream, 1);
        $oddMoves = array_map(fn($chunk) => implode('', $chunk), array_chunk($stops, 2));
        array_shift($stops);
        $evenMoves = array_map(fn($chunk) => implode('', $chunk), array_chunk($stops, 2));
        return array_merge($oddMoves,$evenMoves);
    }

    private function calcDistances(): array
    {
        $stops = ['r','o','y','g','b','v'];
        $distance = [];
        for ($i=0;$i<6;$i++) {
            $from = $stops[$i];
            for ($j=1;$j<=6;$j++) {
                $to = $stops[($j+$i) % 6];
                $distance[$from.$to]=$j;
            }
        }
        return $distance;
    }

    public function getTitle(): string
    {
        return "Day 2 - Fulminating Farmland";
    }

    #[Override]
    public function solve(string $inputStream, ?string $inputStream2 = null, ?bool $isTest = true): SolutionResult
    {

        $data = static::parseData($inputStream);
        $distances = $this->calcDistances();
        $steps = array_count_values($data);


        $distance = 0;
        foreach ($steps as $move => $count) {
            $distance+=$count * ($distances[$move] ?? 0);
        }


        return new SolutionResult(
            2,
            new UnitResult("The 1st answer is %s", [$distance]),
            new UnitResult('The 2nd answer is %s', [0])
        );
    }
}
