<?php
namespace src;

use src\controllers\home as Home;

$routes = [
    '/Hotely/home/id' => $Home.getId,
    '/Hotely/home/en' => $Home.getEn
];

class Routes
{
    public function index()
    {
        return $routes;
    }
}