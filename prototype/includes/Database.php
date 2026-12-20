<?php
/**
 * Provides one reusable MySQLi connection for the application.
 */
class Database
{
    private mysqli $connection;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $this->connection->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $exception) {
            error_log('Database connection error: ' . $exception->getMessage());
            throw new RuntimeException('Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων. Ελέγξτε τις ρυθμίσεις και εισαγάγετε το SQL export.');
        }
    }

    public function connection(): mysqli
    {
        return $this->connection;
    }

    public function close(): void
    {
        $this->connection->close();
    }
}
