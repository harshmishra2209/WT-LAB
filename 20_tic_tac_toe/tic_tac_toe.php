<?php

// Get board from URL or initialize
$board = isset($_GET['board']) ? explode(',', $_GET['board']) : array_fill(0, 9, '');

// Current player
$player = isset($_GET['player']) ? $_GET['player'] : 'X';

// Reset
if (isset($_GET['reset'])) {
    $board = array_fill(0, 9, '');
    $player = 'X';
}

// Handle move
if (isset($_GET['cell'])) {
    $cell = $_GET['cell'];

    if ($board[$cell] == '') {
        $board[$cell] = $player;
        $player = ($player == 'X') ? 'O' : 'X';
    }
}

// Winner check
function checkWinner($b) {
    $win = [
        [0,1,2],[3,4,5],[6,7,8],
        [0,3,6],[1,4,7],[2,5,8],
        [0,4,8],[2,4,6]
    ];

    foreach ($win as $w) {
        if ($b[$w[0]] != '' &&
            $b[$w[0]] == $b[$w[1]] &&
            $b[$w[1]] == $b[$w[2]]) {
            return $b[$w[0]];
        }
    }
    return '';
}

$winner = checkWinner($board);

// Convert board to string
$board_str = implode(',', $board);
?>

<h2>Tic Tac Toe</h2>

<table border="1" cellpadding="20">
<?php
for ($i = 0; $i < 9; $i++) {
    if ($i % 3 == 0) echo "<tr>";

    echo "<td align='center' width='60' height='60'>";

    if ($board[$i] == '' && $winner == '') {
        echo "<a href='?cell=$i&player=$player&board=$board_str'>-</a>";
    } else {
        echo $board[$i];
    }

    echo "</td>";

    if ($i % 3 == 2) echo "</tr>";
}
?>
</table>

<br>

<?php
if ($winner != '') {
    echo "<h3>Player $winner Wins!</h3>";
} else {
    echo "<h3>Current Player: $player</h3>";
}
?>

<br>
<a href="?reset=1">Restart Game</a>