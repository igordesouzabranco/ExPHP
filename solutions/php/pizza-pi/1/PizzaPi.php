<?php

class PizzaPi
{
    public function calculateDoughRequirement($pizzas, $persons)
    {
        $grams = $pizzas * (($persons * 20) + 200);
        return $grams;
    }

    public function calculateSauceRequirement($pizzas, $sauceCanVolume)
    {
        $cansOfSauce = $pizzas * 125 / $sauceCanVolume;
        return $cansOfSauce;
    }

    public function calculateCheeseCubeCoverage($cheese_dimension, $thickness, $diameter)
    {
        $pizzas = ($cheese_dimension**3) / ($thickness * 3.14 * $diameter);
        return floor($pizzas);
    }

    public function calculateLeftOverSlices($pizzas, $friends)
    {
        $pizzasFatias = $pizzas * 8;
        return $pizzasFatias % $friends;
    }
}
