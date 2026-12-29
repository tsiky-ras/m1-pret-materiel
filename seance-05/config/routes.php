<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:\d+', [EquipementController::class, 'detail']);
