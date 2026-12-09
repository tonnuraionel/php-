<?php

class CliInput
{
    public function getYesOrNo(): bool
    {
        $input = trim(fgets(STDIN));
        while (!($input === 'Y' || $input === 'N')) {
            echo 'YかNを入力してください。'. PHP_EOL;
            $input = trim(fgets(STDIN));
        }
        if ($input === 'Y') {
            return true;
        }
        return false;
    }
}
