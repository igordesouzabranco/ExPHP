<?php

class HighSchoolSweetheart
{
    public function firstLetter(string $name): string
    {
        $nameTrim = trim($name);
        $nameTrim = substr($nameTrim, 0, 1);
        return $nameTrim;
    }

    public function initial(string $name): string
    {
        $initial = HighSchoolSweetheart::firstLetter($name);
        $initial = strtoupper($initial);
        return $initial . ".";
    }

    public function initials(string $name): string
    {
        $initials = explode(" ", $name);
        $initial1 = HighSchoolSweetheart::initial($initials[0]);
        $initial2 = HighSchoolSweetheart::initial($initials[1]);
        $initials = $initial1 ." ". $initial2;
        return $initials;
    }

    public function pair(string $sweetheart_a, string $sweetheart_b): string
    {
        $name1 = HighSchoolSweetheart::initials($sweetheart_a);
        $name2 = HighSchoolSweetheart::initials($sweetheart_b);

        return $heart = <<<OI
              ******       ******
            **      **   **      **
          **         ** **         **
         **            *            **
         **                         **
         **     $name1  +  $name2     **
          **                       **
            **                   **
              **               **
                **           **
                  **       **
                    **   **
                      ***
                       *
         OI;
    }
}
