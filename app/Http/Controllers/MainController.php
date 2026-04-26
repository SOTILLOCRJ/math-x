<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    public function home():View
    {
        return view('home');
    }
    public function generateExercises(Request $request):view
    {
       $request->validate([
            'check_sum' => 'required_without_all:check_subtraction,check_multiplication,check_division',
            'check_subtraction' => 'required_without_all:check_sum,check_multiplication,check_division',
            'check_multiplication' => 'required_without_all:check_sum,check_subtraction,check_division',
            'check_division' => 'required_without_all:check_sum,check_subtraction,check_multiplication',

            'number_one' => 'required|integer|min:0|max:999|lt:number_two',
            'number_two' => 'required|integer|min:0|max:999',
            'number_exercises' => 'required|integer|min:5|max:50',
        ]);
        
        // get selected operations
        $operations = [];
        if($request->check_sum){ $operations[] = 'sum'; }
        if($request->check_subtraction){ $operations[] = 'subtraction'; }
        if($request->check_multiplication){ $operations[] = 'multiplication'; }
        if($request->check_division){ $operations[] = 'division'; }

        // get numbers (min and max)
        $minNumber = $request->number_one;
        $maxNumber = $request->number_two;
        
        // get number of exercises
        $numberExercises = $request->number_exercises;

        // generate exercises
        $exercises = [];
        for ($i = 0; $i < $numberExercises; $i++) { 
            $exercises[] = $this->generateExercise($i,$operations, $minNumber, $maxNumber);    
            
        }
        // place exercises in session
         session(['exercises' => $exercises]);

        return view('operations', ['exercises' => $exercises]);

    }
    public function printExercises()
    {
        // check if  exercises exist in session
        if(!session()->has('exercises')){
            return redirect()->route('home');
        }
        $exercises = session('exercises');

        echo "<pre>";
        echo '<h1>Exercícios de Matemática ( ' . env('APP_NAME') . ')</h1>';
        echo '<hr>';

        foreach ($exercises as $exercise) {
            echo '<h2><small>' . $exercise['exercise_number'] . '</small> ' . $exercise['exercise'] . '</h2>';
        }

        //solutions
        echo '<hr>';
        echo '<small>Soluções</small><br>';
        foreach ($exercises as $exercise) {
            echo '<small>' . $exercise['exercise_number'] . ' ' . $exercise['solution'] . '</small> <br>';
        }

        
    }
    public function exportExercises()
    {
        // check if  exercises exist in session
        if(!session()->has('exercises')){
            return redirect()->route('home');
        }
        $exercises = session('exercises');

        // create a file with exercises
        $fileName = 'exercises_' . env('APP_NAME') .'_' . date('YmdHis') . '.txt';

        $content = 'Exercícios de Matemática ( ' . env('APP_NAME') .')'. "\n\n";
        foreach ($exercises as $exercise) {
            $content .= $exercise['exercise_number'] . '>' . $exercise['exercise'] . "\n";
        }

        //solutions
        $content .= "\n";
        $content .= "Soluções\n" . str_repeat('-', 20) . "\n";
        foreach ($exercises as $exercise) {
            $content .= $exercise['exercise_number'] . '>' . $exercise['solution'] . "\n";
        }
        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
    private function generateExercise($i, $operations, $minNumber, $maxNumber)
    {
        $operation = $operations[array_rand($operations)];
            $num1 = rand($minNumber, $maxNumber);
            $num2 = rand($minNumber, $maxNumber);

           $exercise = "";
           $solution = "";
            switch ($operation) {
                case 'sum':
                    $exercise = "$num1 + $num2 = ";
                    $solution = $num1 + $num2;
                    break;
                case 'subtraction':
                    $exercise = "$num1 - $num2 = ";
                    $solution = $num1 - $num2;
                    break;
                case 'multiplication':
                    $exercise = "$num1 x $num2 = ";
                    $solution = $num1 * $num2;
                    break;
                case 'division':
                    // avoid division by zero
                    if ($num2 == 0) {
                        $num2 = 1;
                    }
                    $exercise = "$num1 : $num2 = ";
                    $solution = round($num1 / $num2, 2);
                    break;
            }
                // if $solution is a float number, round it to 2 decimal places
                if (is_float($solution)) {
                    $solution = round($solution, 2);
                }
             return [
                'operation' => $operation,
                'exercise_number' => str_pad($i + 1 , 2, '0', STR_PAD_LEFT),
                'exercise' => "$exercise ",
                'solution' => "$exercise $solution"
            ];
             
        
    }

}
