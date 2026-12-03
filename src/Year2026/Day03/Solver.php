<?php

namespace Bizbozo\AdventOfCode\Year2026\Day03;

use Bizbozo\AdventOfCode\Solutions\SolverInterface;
use Bizbozo\AdventOfCode\Structures\Board;

class Solver implements SolverInterface
{
    private Board $board;

    /**
     * @param string $inputStream
     */
    public function __construct(string $inputStream)
    {
        $this->init($inputStream);

    }

    public function solve(): array
    {
        $result2 = 0;

        $result1 = $this->countSquares();
        $result2 = $this->countSquaresWithRotations();

        return [$result1, $result2];
    }


    private function init(string $inputStream)
    {
        $this->board = new Board($inputStream);
    }

    private function countSquares(): int
    {
        $b = $this->board;

        $numSquares = 0;
        for ($i = 0; $i < $b->width; $i++) {
            for ($j = 0; $j < $b->height; $j++) {
                if ($b->getTile($i, $j) === '#') {

                    $maxSize = min($b->width - $i - 1, $b->height - $j - 1);
                    while ($maxSize) {
                        if (
                            $b->getTile($i + $maxSize, $j) == '#' &&
                            $b->getTile($i + $maxSize, $j + $maxSize) == '#' &&
                            $b->getTile($i, $j + $maxSize) == '#'
                        ) {
                            $numSquares++;
                        }
                        $maxSize--;
                    }
                }
            }
        }
        return $numSquares;
    }

    private function countSquaresWithRotations()
    {
        $b = $this->board;
        $numSquares = 0;

        for ($i = 0; $i < $b->width; $i++) {
            for ($j = 0; $j < $b->height; $j++) {
                if ($b->getTile($i, $j) === '#') {
                    for ($k = 1; $k < $b->width - $i; $k++) {
                        for ($l = 0; $l < min($b->height - $j, $i + 1); $l++) {
                            if (
                                $b->getTile($i + $k, $j + $l) == '#' &&
                                $b->getTile($i + $k - $l, $j + $l + $k) == '#' &&
                                $b->getTile($i - $l, $j + $k) == '#'
                            ) {
                                $numSquares++;
                            }
                        }
                    }
                }
            }
        }
        return $numSquares;
    }


}