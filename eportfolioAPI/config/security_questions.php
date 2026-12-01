<?php

return [
    /*
    | Predefined security questions available for password recovery.
    | Keys are stable slugs stored on the user; text is display-only.
    */
    'questions' => [
        'mother_maiden' => "What is your mother's maiden name?",
        'first_pet' => 'What was the name of your first pet?',
        'birth_city' => 'In what city were you born?',
        'first_school' => 'What was the name of your first school?',
        'childhood_nickname' => 'What was your childhood nickname?',
        'favorite_teacher' => 'What is the name of your favorite teacher?',
        'first_car' => 'What was the make/model of your first car?',
        'best_friend_childhood' => 'What is the name of your best childhood friend?',
        'favorite_book' => 'What is your favorite book?',
        'dream_job_childhood' => 'What did you want to be when you grew up?',
        'street_grew_up' => 'What street did you grow up on?',
        'favorite_food' => 'What is your favorite food?',
    ],

    'required_count' => 3,

    'lockout' => [
        'max_attempts' => 5,
        'minutes' => 15,
    ],

    'signed_token_ttl' => 10, // minutes
];
