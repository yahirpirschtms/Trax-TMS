<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Shared table - created without prefix using raw SQL.
     */
    public function up(): void
    {
        DB::statement("
            CREATE TABLE IF NOT EXISTS `users_yms` (
                `pk_users` int(11) NOT NULL AUTO_INCREMENT,
                `username` varchar(255) DEFAULT NULL,
                `password` varchar(255) DEFAULT NULL,
                `roles` text,
                `permissions` text,
                `privileges` text,
                `system` varchar(100) DEFAULT NULL,
                PRIMARY KEY (`pk_users`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    public function down(): void
    {
        DB::statement("DROP TABLE IF EXISTS `users_yms`");
    }
};
