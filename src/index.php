<?php
function readFromStorage():array{
    $dataFromStorage = file_get_contents('storage/our-data.json');
    return json_decode($dataFromStorage, true);
}
function writeToStorage(array $dataToWrite):void{
    $jsonData = json_encode($dataToWrite);
    file_put_contents('storage/our-data.json', $jsonData);
}

$games = [
    'games'=>[
    [
        'id' => 1,
        'game_name' => 'The Legend of Zelda: Breath of the Wild',
        'description' => 'Приключенческий экшен в огромном открытом мире Хайрула, где игроку предоставлена полная свобода исследования, решения головоломок и выживания. Основная цель — победить Злобного Ганона.'
    ],
    [
        'id' => 2,
        'game_name' => 'The Witcher 3: Wild Hunt',
        'description' => 'Эпическая ролевая игра с открытым миром, основанная на фэнтезийной саге. Игрок управляет Геральтом из Ривии, охотником на монстров, и принимает морально сложные решения, влияющие на сюжет.'
    ],
    [
        'id' => 3,
        'game_name' => 'Cyberpunk 2077',
        'description' => 'Ролевой экшен с видом от первого лица, действие которого происходит в футуристическом Найт-Сити. Игроки создают своего персонажа, улучшают его имплантами и погружаются в мир корпораций и киберпреступности.'
    ]
    ]

];
$horizon =   [
        'id' => 4,
        'game_name' => 'Elden Ring',
        'description' => 'Фэнтезийная ролевая игра в жанре \'соулслайк\' с упором на сложные бои и исследование обширного, мрачного открытого мира. Требует от игрока высокого мастерства и терпения.'
];
$horizon2 =   [
        'id' => 4,
        'game_name' => 'Elden Ring',
        'description' => 'Фэнтезийная ролевая игра в жанре \'соулслайк\' с упором на сложные бои и исследование обширного, мрачного открытого мира. Требует от игрока высокого мастерства и терпения. More description'
];

writeToStorage($games);

function createGame(array $gameToCreate):void{
     $allGames = readFromStorage();
     $allGames['games'][]=$gameToCreate;
     writeToStorage($allGames);

}

function readGames():array{
    $allGames = readFromStorage();
    return $allGames['games'];

}

function updateGame(string $gameNameToUpdate, array $gameToUpdate):void{
      $allGames = readFromStorage();
      foreach ($allGames['games'] as $keyNumber=> $oneGame){
        if($oneGame['game_name'] === $gameNameToUpdate){
            $allGames['games'][$keyNumber] = $gameToUpdate;
            writeToStorage($allGames);
        }
      }
}
function deleteGame(string $gameNameToDelete): void{
    $allGames = readFromStorage();
    foreach($allGames['games'] as $keyNumber=>$oneGame){
        if ($oneGame['game_name'] === $gameNameToDelete){
            unset($allGames['games'][$keyNumber]);
        }
    }
    writeToStorage($allGames);

}



createGame($horizon);
$myGames = readGames();
echo '<pre>';
print_r($myGames);
updateGame('Elden Ring', $horizon2);
$myGamesUpdated = readGames();

echo '<pre>';
print_r($myGamesUpdated);

deleteGame('The Witcher 3: Wild Hunt');
$myGamesDeleted = readGames();

echo '<pre>';
print_r($myGamesDeleted);
?>
