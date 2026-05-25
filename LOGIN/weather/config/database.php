<?php
/**
 * Database Configuration
 * 
 * This file contains the database connection settings and provides
 * a singleton PDO connection for the application.
 */

class Database
{
    private static ?PDO $instance = null;
    
    // Database configuration
    private const DB_HOST = 'localhost';
    private const DB_NAME = 'course_registration';
    private const DB_USER = 'root';
    private const DB_PASS = '';
    private const DB_CHARSET = 'utf8mb4';
    
    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct() {}
    
    /**
     * Prevent cloning of the instance
     */
    private function __clone() {}
    
    /**
     * Get the singleton PDO connection instance
     * 
     * @return PDO The database connection
     * @throws PDOException If connection fails
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                self::DB_HOST,
                self::DB_NAME,
                self::DB_CHARSET
            );
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];
            
            try {
                self::$instance = new PDO($dsn, self::DB_USER, self::DB_PASS, $options);
            } catch (PDOException $e) {
                // In production, log the error instead of exposing details
                error_log("Database Connection Error: " . $e->getMessage());
                throw new PDOException("Database connection failed. Please try again later.");
            }
        }
        
        return self::$instance;
    }
    
    /**
     * Close the database connection
     */
    public static function closeConnection(): void
    {
        self::$instance = null;
    }
}