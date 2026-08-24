<?php
/**
 * Generates an array of [question_text, correct_answer] pairs.
 *
 * $type  = 'multiplication' -> $param is the times-table number (e.g. 4)
 *          n x param = ?   for random n between 0 and 12
 *
 * $type  = 'combination'    -> $param is the target sum (e.g. 7, 10, 15)
 *          a + ? = param   for random a between 0 and param
 */
function generate_questions($type, $param, $count) {
    $questions = [];

    if ($type === 'multiplication') {
        $pool = range(0, 12);
        shuffle($pool);

        for ($i = 0; $i < $count; $i++) {
            $n = $pool[$i % count($pool)];
            if ($i >= count($pool)) {
                // ran out of unique numbers, just pick randomly to fill remainder
                $n = $pool[array_rand($pool)];
            }
            $questions[] = [
                "text" => "$n x $param = ?",
                "answer" => $n * $param
            ];
        }
    } elseif ($type === 'combination') {
        for ($i = 0; $i < $count; $i++) {
            $a = rand(0, $param);
            $b = $param - $a;
            $questions[] = [
                "text" => "$a + ? = $param",
                "answer" => $b
            ];
        }
    }

    shuffle($questions);
    return $questions;
}
