<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExportSql extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:export-sql';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export SQLite database schema and records to a SQL file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dbPath = config('database.connections.sqlite.database');

        if (!File::exists($dbPath)) {
            $this->error("Database file not found at: {$dbPath}");
            return Command::FAILURE;
        }

        $this->info("Exporting database schema and data...");

        $sqlDump = "-- Database Dump exported at " . date('Y-m-d H:i:s') . "\n";
        $sqlDump .= "PRAGMA foreign_keys=OFF;\n\n";

        // Fetch all user tables (exclude sqlite system tables)
        $tables = DB::select("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");

        foreach ($tables as $table) {
            $tableName = $table->name;
            $createSql = $table->sql;

            $sqlDump .= "-- Table: {$tableName}\n";
            $sqlDump .= "DROP TABLE IF EXISTS \"{$tableName}\";\n";
            $sqlDump .= "{$createSql};\n\n";

            // Fetch table rows
            $rows = DB::table($tableName)->get();

            if ($rows->count() > 0) {
                $sqlDump .= "-- Inserting data into {$tableName}\n";
                foreach ($rows as $row) {
                    $rowArray = (array)$row;
                    $columns = array_keys($rowArray);
                    
                    $escapedValues = array_map(function ($val) {
                        if (is_null($val)) {
                            return 'NULL';
                        }
                        if (is_bool($val)) {
                            return $val ? '1' : '0';
                        }
                        if (is_numeric($val)) {
                            return $val;
                        }
                        // Double single quotes for SQLite / SQL standard string escape
                        return "'" . str_replace("'", "''", $val) . "'";
                    }, array_values($rowArray));

                    $colsList = implode(", ", array_map(fn($c) => "\"{$c}\"", $columns));
                    $valsList = implode(", ", $escapedValues);

                    $sqlDump .= "INSERT INTO \"{$tableName}\" ({$colsList}) VALUES ({$valsList});\n";
                }
                $sqlDump .= "\n";
            }
        }

        $sqlDump .= "PRAGMA foreign_keys=ON;\n";

        // Ensure target folder exists
        $outputDir = database_path();
        if (!File::exists($outputDir)) {
            File::makeDirectory($outputDir, 0755, true);
        }

        $outputPath = $outputDir . '/modified_websec.sql';
        File::put($outputPath, $sqlDump);

        $this->info("Database successfully exported to: {$outputPath}");
        return Command::SUCCESS;
    }
}
