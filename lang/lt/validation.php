<?php

return [
    'required' => 'Laukas :attribute yra privalomas.',
    'string' => 'Laukas :attribute turi būti tekstas.',
    'email' => 'Laukas :attribute turi būti galiojantis el. pašto adresas.',
    'max' => [
        'string' => 'Laukas :attribute negali būti ilgesnis nei :max simbolių.',
    ],
    'min' => [
        'numeric' => 'Laukas :attribute turi būti bent :min.',
    ],
    'integer' => 'Laukas :attribute turi būti sveikasis skaičius.',
    'date' => 'Laukas :attribute turi būti galiojanti data.',

    'custom' => [
        'title' => [
            'required' => 'Pavadinimas yra privalomas.',
        ],
        'description' => [
            'required' => 'Aprašymas yra privalomas.',
        ],
        'lecturers' => [
            'required' => 'Lektoriai yra privalomi.',
        ],
        'date' => [
            'required' => 'Data yra privaloma.',
        ],
        'time' => [
            'required' => 'Laikas yra privalomas.',
        ],
        'address' => [
            'required' => 'Adresas yra privalomas.',
        ],
        'max_participants' => [
            'required' => 'Maksimalus dalyvių skaičius yra privalomas.',
        ],
        'first_name' => [
            'required' => 'Vardas yra privalomas.',
        ],
        'last_name' => [
            'required' => 'Pavardė yra privaloma.',
        ],
        'email' => [
            'required' => 'El. pašto adresas yra privalomas.',
            'email' => 'El. pašto adresas turi būti galiojantis.',
        ],
    ],

    'attributes' => [
        'title' => 'pavadinimas',
        'description' => 'aprašymas',
        'lecturers' => 'lektoriai',
        'date' => 'data',
        'time' => 'laikas',
        'address' => 'adresas',
        'max_participants' => 'maksimalus dalyvių skaičius',
        'first_name' => 'vardas',
        'last_name' => 'pavardė',
        'email' => 'el. paštas',
    ],
];
