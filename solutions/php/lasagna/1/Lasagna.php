<?php

class Lasagna
{
    public function expectedCookTime(): int
    {
        $timer = 40;
        return $timer;
    }

    public function remainingCookTime($elapsed_minutes)
    {
        $tempoRestante =  $this->expectedCookTime() - $elapsed_minutes;
        return $tempoRestante;
    }

    public function totalPreparationTime($layers_to_prep)
    {
        $timer = $layers_to_prep * 2;
        return $timer;
    }

    public function totalElapsedTime($layers_to_prep, $elapsed_minutes)
    {
        $totalTime = $elapsed_minutes + $this->totalPreparationTime($layers_to_prep);
        return $totalTime;
    }

    public function alarm()
    {
        return "Ding!";
    }
}
