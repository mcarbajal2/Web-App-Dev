<!--
 CSCI 6433 - Assignment 7
 Oct 17, 2026
 Mina Carbajal
-->
<?php require_once __DIR__ . '/../vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader('templates');
$twig = new \Twig\Environment($loader, ['cache' => 'cache',]);

$page_title = 'CSIT F2026 Course Offering';
$facultyData = [
    [
        'name' => 'Dr. Shakil Akhtar',
        'courses' => [
            ['class' => 'CSCI 1701-61', 'time' => 'Asynchronous Online'],
            ['class' => 'CSCI 5101-01', 'time' => 'MW 6:30 PM - 7:45 PM'],
            ['class' => 'CSCI 5501-01', 'time' => 'T 5:00 PM - 6:15 PM'],
            ['class' => 'CSCI 5502-01', 'time' => 'T 6:30 PM - 7:45 PM']
        ]
    ],
    [
        'name' => 'Dr. KM Ibrahim Khalilullah',
        'courses' => [
            ['class' => 'CSCI 1301-01', 'time' => 'MW 2:10 PM - 3:25 PM'],
            ['class' => 'CSCI 1301-02', 'time' => 'TR 11:15 AM - 12:30 PM'],
            ['class' => 'CSCI 1701-92', 'time' => 'Asynchronous Online']
        ]
    ],
    [
        'name' => 'Dr. Fatemeh Mosaiyebzadeh',
        'courses' => [
            ['class' => 'CSCI 2210-90', 'time' => 'Asynchronous Online'],
            ['class' => 'CYBR 2502-01', 'time' => 'MW 2:10 PM - 3:25 PM'],
            ['class' => 'CSCI 1301-02', 'time' => 'TR 11:15 AM - 12:30 PM']
        ]
    ],
    [
        'name' => 'Dr. Xiangdong An',
        'courses' => [
            ['class' => 'CSCI 3300-01', 'time' => 'W 2:10 PM - 3:25 PM']
        ]
    ],
    [
        'name' => 'Dr. Junfeng Qu',
        'courses' => [
            ['class' => 'CSCI 1300-90', 'time' => 'Asynchronous Online'],
            ['class' => 'CSCI 3310-01', 'time' => 'TR 9:50 AM - 11:05 AM'],
            ['class' => 'CSCI 4320-01', 'time' => 'W 3:35 PM - 4:50 PM']
        ]
    ],
    [
        'name' => 'Ms. Aysha Rahman',
        'courses' => [
            ['class' => 'CSCI 1100-01', 'time' => 'MW 12:45 PM - 2:00 PM'],
            ['class' => 'CSCI 1300-92', 'time' => 'Asynchronous Online'],
            ['class' => 'CSCI 1301-03', 'time' => 'MW 5:00 PM - 6:15 PM']
        ]
    ],
    [
        'name' => 'Dr. Muhammad Rahman',
        'courses' => [
            ['class' => 'CSCI 5306-01', 'time' => 'W 6:30 PM - 7:45 PM'],
            ['class' => 'CSCI 2305-01', 'time' => 'TR 2:10 PM - 3:25 PM'],
            ['class' => 'CSCI 3601-01', 'time' => 'TR 5:00 PM - 6:15 PM'],
            ['class' => 'ENGR 4120-01', 'time' => 'MW 3:35 PM - 4:50 PM']
        ]
    ],
    [
        'name' => 'Dr. Ken Nguyen',
        'courses' => [
            ['class' => 'CSCI 6010-01', 'time' => 'W 3:35 PM - 4:50 PM'],
            ['class' => 'CSCI 6307-01', 'time' => 'TR 2:10 PM - 3:25 PM']
        ]
    ],
    [
        'name' => 'Dr. Shuju Bai',
        'courses' => [
            ['class' => 'CSCI 4333-01', 'time' => 'MW 2:10 PM - 3:25 PM'],
            ['class' => 'CSCI 5112-01', 'time' => 'MW 3:35 PM - 4:50 PM'],
            ['class' => 'CSCI 6574-01', 'time' => 'R 6:30 PM - 7:45 PM']
        ]
    ],
    [
        'name' => 'Ms. Jillian Morgan',
        'courses' => [
            ['class' => 'ITFN 2214-01', 'time' => 'MW 12:45 PM - 2:00 PM'],
            ['class' => 'ITFN 3601-01', 'time' => 'MW 6:30 PM - 7:45 PM'],
            ['class' => 'CPTG 2201-90', 'time' => 'Asynchronous Online']
        ]
    ]
];

echo $twig->render('courseoffering.twig', [
        'page_title' => $page_title,    
        'faculties' => $facultyData
]);
?>
