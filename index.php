<?php
$users = [['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'maschio'], ['name' => 'Francesca', 'surname' => 'Monti', 'gender' => 'femmina' ],  ['name' => 'Antonio', 'surname' => 'Venditti', 'gender' => 'maschio' ]];
var_dump($users);
echo "Buongiorno Signor " . $users[0]['name'] . " " . $users[0]['surname'] . " " . "\n";
echo "Buongiorno Signora " . $users[1]['name'] . " " . $users[1]['surname'] . " " . "\n";
echo "Buongiorno " . $users[2]['name'] . " " . $users[2]['surname'] . " " . "\n";
