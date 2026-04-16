<?php
/**
 * Garantit une seule instance de connexion PDO dans toute l'application
 * Remplace l'ancien db.php qui créait une variable $pdo globale
 */
class Database {
    // Stocke l'unique instance (null au départ)
    private static ?Database $instance = null;

    // L'objet PDO de connexion
    private PDO $pdo;

    /**
     * Constructeur privé : empêche "new Database()" depuis l'extérieur
     * La connexion ne peut se faire que via getInstance()
     */
    private function __construct() {
        require_once 'config.php'; // Charge DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_CHARSET

        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,      // Lance des exceptions sur erreur SQL
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,            // Retourne des tableaux associatifs
            PDO::ATTR_EMULATE_PREPARES   => false,                       // Vraies requêtes préparées
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    /**
     * Point d'accès unique à l'instance
     * Crée la connexion si elle n'existe pas encore, sinon retourne l'existante
     */
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Retourne l'objet PDO pour effectuer des requêtes
     */
    public function getPdo(): PDO {
        return $this->pdo;
    }
}