<?php

namespace Config;

use CodeIgniter\Database\Config;

/**
 * Database Configuration
 */
class Database extends Config
{
    /**
     * The directory that holds the Migrations
     * and Seeds directories.
     */
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;

    /**
     * Lets you choose which connection group to
     * use if no other is specified.
     */
    public string $defaultGroup = 'default';
    

    /**
     * The default database connection.
     */
    public array $default;

    /**
     * The paccss database connection.
     */
    public array $ffe;
    
    /**
     * The paccss database connection.
     */
    public array $paccss;

     /**
     * The paccss database connection.
     */
    public array $sandbox;




    /**
     * This database connection is used when
     * running PHPUnit database tests.
     */
    public array $tests = [
        'DSN'         => '',
        'hostname'    => '127.0.0.1',
        'username'    => '',
        'password'    => '',
        'database'    => ':memory:',
        'DBDriver'    => 'SQLite3',
        'DBPrefix'    => 'db_',  // Needed to ensure we're working correctly with prefixes live. DO NOT REMOVE FOR CI DEVS
        'pConnect'    => false,
        'DBDebug'     => true,
        'charset'     => 'utf8',
        'DBCollat'    => 'utf8_general_ci',
        'swapPre'     => '',
        'encrypt'     => false,
        'compress'    => false,
        'strictOn'    => false,
        'failover'    => [],
        'port'        => 3306,
        'foreignKeys' => true,
        'busyTimeout' => 1000,
    ];

    public function __construct()
    {
        parent::__construct();

        $this->default = [
            'DSN'      => '',
            'hostname' => getenv('database.default.hostname'),
            'username' => getenv('database.default.username'),
            'password' => getenv('database.default.password'),
            'database' => getenv('database.default.database'),
            'DBDriver' => getenv('database.default.DBDriver'),
            'DBPrefix' => '',
            'pConnect' => false,
            'DBDebug'  => true,
            'charset'  => 'utf8',
            'DBCollat' => 'utf8_general_ci',
            'swapPre'  => '',
            'encrypt'  => false,
            'compress' => false,
            'strictOn' => false,
            'failover' => [],
            'port'     => getenv('database.default.port'),
        ];


        $this->ffe = [
            'DSN'      => '',
            'hostname' => getenv('database.ffe.hostname'),
            'username' => getenv('database.ffe.username'),
            'password' => getenv('database.ffe.password'),
            'database' => getenv('database.ffe.database'),
            'DBDriver' => getenv('database.ffe.DBDriver'),
            'DBPrefix' => '',
            'pConnect' => false,
            'DBDebug'  => true,
            'charset'  => 'utf8',
            'DBCollat' => 'utf8_general_ci',
            'swapPre'  => '',
            'encrypt'  => false,
            'compress' => false,
            'strictOn' => false,
            'failover' => [],
            'port'     => getenv('database.ffe.port'),
        ];

         $this->paccss = [
            'DSN'      => '',
            'hostname' => getenv('database.paccss.hostname'),
            'username' => getenv('database.paccss.username'),
            'password' => getenv('database.paccss.password'),
            'database' => getenv('database.paccss.database'),
            'DBDriver' => getenv('database.paccss.DBDriver'),
            'DBPrefix' => '',
            'pConnect' => false,
            'DBDebug'  => true,
            'charset'  => 'utf8',
            'DBCollat' => 'utf8_general_ci',
            'swapPre'  => '',
            'encrypt'  => false,
            'compress' => false,
            'strictOn' => false,
            'failover' => [],
            'port'     => getenv('database.paccss.port'),
        ];


         $this->sandbox = [
            'DSN'      => '',
            'hostname' => getenv('database.sandbox.hostname'),
            'username' => getenv('database.sandbox.username'),
            'password' => getenv('database.sandbox.password'),
            'database' => getenv('database.sandbox.database'),
            'DBDriver' => getenv('database.sandbox.DBDriver'),
            'DBPrefix' => '',
            'pConnect' => false,
            'DBDebug'  => true,
            'charset'  => 'utf8',
            'DBCollat' => 'utf8_general_ci',
            'swapPre'  => '',
            'encrypt'  => false,
            'compress' => false,
            'strictOn' => false,
            'failover' => [],
            'port'     => getenv('database.sandbox.port'),
        ];



        // Ensure that we always set the database group to 'tests' if
        // we are currently running an automated test suite, so that
        // we don't overwrite live data on accident.
        if (ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
        }
    }
}
