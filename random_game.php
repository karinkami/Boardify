<?php
require_once 'auth.php';
require_once 'classes/Game.php';

$game = new Game();
$randomGame = $game->getRandomGame();

if ($randomGame) {
    header('Location: game.php?id=' . $randomGame['id']);
} else {
    header('Location: index.php?error=no_games');
}
exit;
?> 