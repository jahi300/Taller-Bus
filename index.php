<?php

use Controller\ControllerBus;
use View\ViewBus;

require_once __DIR__ . '/vendor/autoload.php';

$view = new ViewBus();
$controller = new ControllerBus($view);
$controller->creacionBuses();