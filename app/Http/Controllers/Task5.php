<?php

namespace App\Http\Controllers;

class Task5 extends Controller
{
    public function show1()
    {
        $name = 'Vasya';
        $age = 23;
        $salary = 500;

        $classA = 1;

        $valueI = 'REDEF';

        $styleA = 'color:red';

        $text = 'textTest';
        $href = 'test';

        $date = date('d.m.Y');

        $arr = [1 => 'Petrov', 'Vasya', 'Vanya'];

        $city = 'Омск';

        $location = ['country' => 'Россия', 'city' => 'Омск'];

        $year = 2007;
        $month = '09';
        $day = 13;

        $str = '<b>text</b>';

        $adult = 13;

        $mas = [5, 10, 5];

        $data = [1, 2, 986];

        $twomas = [
            [1, 2, 3],
            [4, 5, 6],
            [7, 8, 9]
        ];

        $employees = [
            [
                'name' => 'user1',
                'surname' => 'surname1',
                'salary' => 1000,
            ],
            [
                'name' => 'user2',
                'surname' => 'surname2',
                'salary' => 2000,
            ],
            [
                'name' => 'user3',
                'surname' => 'surname3',
                'salary' => 3000,
            ],
        ];

        $users = [
            'user1',
            'user2',
            'user3'
        ];

        $NumMas = [1, 2, 3, 0, 5, 6];

        return view('task', [
            'name' => $name,
            'age' => $age,
            'salary' => $salary,
            'cA' => $classA,
            'standartinput' => $valueI,
            'styleA' => $styleA,
            'href' => $href,
            'textHref' => $text,
            'date' => $date,
            'arr' => $arr,
            'city' => $city,
            'location' => $location,
            'year' => $year,
            'month' => $month,
            'day' => $day,
            'textb' => $str,
            'adult' => $adult,
            'mas' => $mas,
            'data' => $data,
            'twomas' => $twomas,
            'employees' => $employees,
            'users' => $users,
            'NumMas' => $NumMas,
        ]);
    }
}
