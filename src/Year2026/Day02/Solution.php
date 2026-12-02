<?php

namespace Bizbozo\AdventOfCode\Year2026\Day02;

use Bizbozo\AdventOfCode\Solutions\AbstractSolution;
use Bizbozo\AdventOfCode\Solutions\SolutionResult;
use Bizbozo\AdventOfCode\Solutions\UnitResult;
use Override;

class Solution extends AbstractSolution
{

    /**
     * Returns an array with the walked edges unsorted, e.g. ['ro','yg','oy']
     *
     * @param string $stream
     * @return array
     */
    private function parseData(string $stream): array
    {
        $stream = 'r' . $stream;
        $stops = str_split($stream, 1);
        $oddMoves = array_map(fn($chunk) => implode('', $chunk), array_chunk($stops, 2));
        array_shift($stops);
        $evenMoves = array_map(fn($chunk) => implode('', $chunk), array_chunk($stops, 2));
        return array_merge($oddMoves, $evenMoves);
    }

    private function calcDistances(): array
    {
        $stops = ['r', 'o', 'y', 'g', 'b', 'v'];
        $distance = [];
        for ($i = 0; $i < 6; $i++) {
            $from = $stops[$i];
            for ($j = 1; $j <= 6; $j++) {
                $to = $stops[($j + $i) % 6];
                $distance[$from . $to] = $j;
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

        $distance = $this->getDistance($inputStream);


        /** @noinspection PhpPipeOperatorCanBeUsedInspection */
        $rearranged = $this->rearrange(edges: str_split(chop($inputStream2 ?? $inputStream)));

        $distance2 = $this->getDistance(implode('', $rearranged));

        return new SolutionResult(
            2,
            new UnitResult("The Travel Distance is %s", [$distance]),
            new UnitResult('The Travel Distance after rearrangement %s', [$distance2])
        );
    }

    /**
     * @param string $stream
     * @return float|int
     */
    public function getDistance(string $stream): int|float
    {
        $data = static::parseData($stream);
        $distances = $this->calcDistances();
        $steps = array_count_values($data);


        $distance = 0;
        foreach ($steps as $move => $count) {
            $distance += $count * ($distances[$move] ?? 0);
        }
        return $distance;
    }

    private function rearrange(array $edges): array
    {
        // sort the steps, steps with same letter have the best score, next best score is letter furthest away
        // r to the back, because we start there
        $order = array_flip(['o', 'y', 'g', 'b', 'v', 'r']);
        usort($edges, fn($a, $b) => $order[$b] <=> $order[$a]);
        return $edges;

    }
}
