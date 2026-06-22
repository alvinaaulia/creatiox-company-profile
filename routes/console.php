<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('testimonials:fresh', function () {
    $migration = '2026_06_23_000003_create_testimonials_table';

    DB::statement('drop table if exists testimonials');

    $migrationsTableExists = DB::table('information_schema.tables')
        ->where('table_schema', 'public')
        ->where('table_name', 'migrations')
        ->exists();

    if ($migrationsTableExists) {
        DB::table('migrations')
            ->where('migration', $migration)
            ->delete();
    }

    DB::statement(<<<'SQL'
        create table testimonials (
            id bigserial primary key,
            name varchar(120) not null,
            role varchar(120) null,
            rating smallint not null,
            comment text not null,
            is_published boolean not null default true,
            created_at timestamp(0) without time zone null,
            updated_at timestamp(0) without time zone null
        )
    SQL);

    if ($migrationsTableExists) {
        $batch = (int) DB::table('migrations')->max('batch') + 1;

        DB::table('migrations')->insert([
            'migration' => $migration,
            'batch' => $batch,
        ]);
    }

    $this->info('Testimonials table has been freshly recreated.');
})->purpose('Drop and re-run only the testimonials table migration');
