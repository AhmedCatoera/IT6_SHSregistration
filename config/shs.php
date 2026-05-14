<?php

return [
    'tracks' => ['Academic', 'TVL', 'Sports', 'Arts'],
    'strands' => ['STEM', 'HUMSS', 'ABM', 'GAS', 'ICT', 'HE', 'IA', 'Agri-Fishery'],
    'track_strands' => [
        'Academic' => ['STEM', 'HUMSS', 'ABM', 'GAS'],
        'TVL'      => ['ICT', 'HE', 'IA', 'Agri-Fishery'],
        'Sports'   => ['Sports'],
        'Arts'     => ['Arts and Design'],
    ],
    'student_types' => ['fresh', 'transferee', 'returning'],
    'registration_statuses' => ['pending', 'approved', 'rejected', 'for_revision'],
];