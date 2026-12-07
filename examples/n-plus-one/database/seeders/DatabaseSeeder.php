<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Gives each of the 20 sample books a different author. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (range(1, 20) as $number) {
                DB::table('authors')->updateOrInsert(['id' => $number], [
                    'name' => "Author {$number}",
                ]);

                DB::table('books')->updateOrInsert(['id' => $number], [
                    'title' => "Book {$number}",
                    'author_id' => $number,
                ]);
            }
        });
    }
}
