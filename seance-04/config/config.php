<?php
const RACINE = __DIR__ . '/..';
defined('DB_FILE') || define('DB_FILE', RACINE . '/data/pret-materiel.sqlite');
const LOG_FILE = RACINE . '/data/acces.log';
const NOM_APPLICATION = 'Gestion des prêts de matériel';